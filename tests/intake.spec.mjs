// The lead handler against a synthetic Responde on loopback; nothing real is contacted.
import { readFile, access, rm } from 'node:fs/promises';
import { join } from 'node:path';
import { execFile } from 'node:child_process';
import { promisify } from 'node:util';
import assert from 'node:assert/strict';
import { mockResponde, KEY } from './mock-responde.mjs';
import { fixtureSite, php } from './fixture-site.mjs';

const settings={LEADS_ENABLED:'1',OPERATOR_NAME:'Synthetic test operator',RESPONDE_URL:'http://127.0.0.1:8877/api/public/v1',RESPONDE_BUSINESS_ID:'biz_test',RESPONDE_API_KEY:KEY};
// Read every body: Node's fetch can crash when php -S closes a connection with unread data.
const drained=async pending=>{const r=await pending;const text=await r.text();return {ok:r.ok,status:r.status,headers:r.headers,json:async()=>JSON.parse(text)};};
let crm,site,checks=0;
const ok=(value,message)=>{assert.ok(value,message);checks++;};
const is=(a,b,message)=>{assert.equal(a,b,message);checks++;};
try {
  crm=await mockResponde(8877);site=await fixtureSite(8876,settings);
  const base=site.base;const log=join(site.priv,'logs','leads.log');
  const post=(extra={},headers={})=>drained(fetch(base+'/enviar.php',{method:'POST',headers:{Accept:'application/json',Origin:base,'Content-Type':'application/x-www-form-urlencoded',...headers},body:new URLSearchParams({name:'Synthetic fixture',phone:'0981000999',message:'Caso sintético',service:'paneles-solares',value_tier:'C',ciudad:'Luque',urgencia:'hoy',inmueble:'comercio',source_page:'/servicios/paneles-solares/',idempotency_key:'fixture-unique',...extra}),redirect:'manual'}));
  const refused=async(extra,headers)=>(await (await post(extra,headers)).json()).error;
  const freshRate=()=>rm(join(site.priv,'logs','rate'),{recursive:true,force:true});

  let response=await post({phone:'123'});is(response.status,422);is((await response.json()).error,'phone');
  is(await refused({name:''}),'name');is(await refused({email:'invalid'}),'email');
  is(await refused({},{Origin:'https://wrong.invalid'}),'origin');is(await refused({},{Origin:'http://127.0.0.1:9999'}),'origin');
  is((await (await post({website:'bot'})).json()).ok,true);is(crm.received.length,0);

  const data=await (await post()).json();
  is(data.ok,true);is(data.value_tier,'A');is(data.score,95);is(crm.received.length,1);
  const {key,body}=crm.received[0];
  is(body.source,'electricidad.com.py');is(body.phone,'0981000999');assert.deepEqual(body.tags,['web']);checks++;
  is(body.pageUrl,base+'/servicios/paneles-solares/');
  ok(/^Caso sintético\n\n/.test(body.message));ok(/Ciudad: Luque/.test(body.message));ok(/Para cuándo: Hoy/.test(body.message));
  ok(/^electricidad-[0-9a-f]{48}$/.test(key));
  ok(!/puntaje|Tier|etiqueta/i.test(JSON.stringify(body)),'internal scoring stays out of the inbox');

  // The same enquiry replays; a corrected one is a new key, not a 409.
  is((await (await post()).json()).ok,true);is(crm.received.length,1);
  is((await (await post({phone:'0981000998'})).json()).ok,true);is(crm.received.length,2);ok(crm.received[1].key!==key);

  // Long text and a foreign page address stay inside Responde's limits.
  await freshRate();
  is((await (await post({message:'á'.repeat(5000),tool_result:'x'.repeat(500),source_page:'https://evil.invalid/x',idempotency_key:'fixture-long'})).json()).ok,true);
  const long=crm.received.at(-1).body;ok([...long.message].length<=3500);ok(/Ciudad: Luque/.test(long.message));is(long.pageUrl,base+'/');

  // One hiccup is retried with the same key; a lasting failure is reported and logged.
  await freshRate();crm.force=[503];crm.attempts=0;
  is((await (await post({idempotency_key:'fixture-hiccup'})).json()).ok,true);is(crm.attempts,2);
  crm.force=500;crm.attempts=0;response=await post({idempotency_key:'fixture-failure'});
  is(response.status,422);is((await response.json()).error,'delivery');is(crm.attempts,2);
  crm.force=422;crm.attempts=0;is(await refused({idempotency_key:'fixture-phone'}),'phone');is(crm.attempts,1,'a refused lead is not retried');
  crm.force=401;crm.attempts=0;is(await refused({idempotency_key:'fixture-key'}),'delivery');is(crm.attempts,1);
  // 200 is a test-mode answer, never a stored lead.
  await freshRate();crm.force=200;is(await refused({idempotency_key:'fixture-200'}),'delivery');
  crm.force=500;response=await post({idempotency_key:'fixture-nojs'},{Accept:'text/html'});is(response.status,303);ok(/error=1/.test(response.headers.get('location')));
  crm.force=null;response=await post({idempotency_key:'fixture-nojs-success'},{Accept:'text/html'});is(response.status,303);ok(/enviado=1&s=paneles-solares/.test(response.headers.get('location')));

  await freshRate();for(let i=0;i<5;i++)is((await (await post({idempotency_key:'fixture-rate-'+i})).json()).ok,true);
  is(await refused({idempotency_key:'fixture-rate-block'},{'X-Real-IP':'192.0.2.10','CF-Connecting-IP':'192.0.2.11'}),'rate');

  const logged=await readFile(log,'utf8');
  for(const outcome of ['responde:201','degraded:responde-500','degraded:responde-422-invalid_phone','degraded:responde-401'])ok(logged.includes(outcome),outcome);
  ok(!logged.includes(KEY),'the key is never logged');
  await assert.rejects(access(join(site.web,'logs','leads.log')));checks++;

  // The server-side connection check uses test mode and stores nothing.
  const before=crm.received.length;
  const report=(await promisify(execFile)(php,['deploy/responde-check.php'],{cwd:site.web})).stdout;
  ok(/test-mode lead: +accepted \(HTTP 200\)/.test(report),report);is(crm.received.length,before);ok(!report.includes(KEY));

  // Any missing part closes the form.
  await freshRate();
  for(const change of [{LEADS_ENABLED:'0'},{OPERATOR_NAME:''},{RESPONDE_API_KEY:''},{RESPONDE_BUSINESS_ID:''},{RESPONDE_URL:'http://127.0.0.1:8877/api/v1'},{RESPONDE_URL:'http://responde.invalid/api/public/v1'}]) {
    await site.configure({...settings,...change});is((await post()).status,503,JSON.stringify(change));
  }
  console.log('PASS intake: '+checks+' assertions; validation, origin, spam, server-resolved tier, Responde mapping, replay, retry, failure, no-JS, rate limit, private log and closed states');
} finally {
  if(site)await site.close();
  if(crm)await crm.close();
}
