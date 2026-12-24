// The site with the form open, first with our numbers shown and then hidden (HIDE_PHONE).
import { execFileSync } from 'node:child_process';
import { resolve } from 'node:path';
import assert from 'node:assert/strict';
import { chromium } from 'playwright';
import { mockResponde, KEY } from './mock-responde.mjs';
import { fixtureSite, php } from './fixture-site.mjs';

const root=resolve(import.meta.dirname,'..');
const pages=execFileSync(php,[resolve(root,'deploy/routes.php')],{encoding:'utf8'}).trim().split(/\r?\n/).map(x=>x.split('\t'))
  .filter(([path,status])=>status==='200'&&!/robots|sitemap|version/.test(path)).map(([path])=>path);
const open={LEADS_ENABLED:'1',OPERATOR_NAME:'Operador Sintético',RESPONDE_URL:'http://127.0.0.1:8879/api/public/v1',RESPONDE_BUSINESS_ID:'biz_test',RESPONDE_API_KEY:KEY};
let crm,site,browser,checks=0;
const ok=(value,message)=>{assert.ok(value,message);checks++;};
try {
  crm=await mockResponde(8879);site=await fixtureSite(open);
  const get=async path=>(await fetch(site.base+path,{headers:{Connection:'close'}})).text();

  // Form open, not proven yet: the numbers are still there.
  let html=await get('/contacto/');
  ok(html.includes('wa.me/595992279599'),'numbers stay until HIDE_PHONE; got '+html.length+' characters: '+html.replace(/\s+/g,' ').slice(0,300));ok(html.includes('action="/enviar.php"'));

  await site.configure({...open,HIDE_PHONE:'1'});
  for(const path of [...pages,'/esta-pagina-no-existe/']) {
    html=await get(path);
    ok(!/wa\.me\/\d/.test(html),path+' links our WhatsApp');
    ok(!/href="tel:/.test(html),path+' has a tel: link');
    ok(!/279\s?599/.test(html),path+' shows our number');
    ok(!/"telephone"/.test(html),path+' has our number in structured data');
    ok(!/data-wa-trigger|wa-menu|btn--whatsapp|class="wa-fab"/.test(html),path+' keeps a WhatsApp control');
    ok(!html.includes(KEY)&&!html.includes('biz_test'),path+' leaks the Responde setup');
    ok(/href="\/contacto\/#formulario"/.test(html),path+' has no way to the form');
    ok(!/Escribir por WhatsApp|[Ee]scríbanos por WhatsApp/.test(html),path+' still invites to WhatsApp');
    if(path!=='/profesionales/')ok(!/no se envía|todavía no recibe|todavía no está habilitada|queda en su navegador/.test(html),path+' says the form does not send');
  }
  html=await get('/profesionales/');ok(!html.includes('action="/enviar.php"'),'/profesionales/ does not send');
  html=await get('/privacidad/');ok(html.includes('Operador Sintético'));ok(html.includes('responde.com.py'));ok(html.includes('Mis datos'));

  // NO_BROWSER=1 runs only the page crawl.
  if(!process.env.NO_BROWSER)browser=await chromium.launch();
  for(const width of browser?[1440,390,320]:[]) {
    const page=await browser.newPage({viewport:{width,height:900}});
    const errors=[];page.on('pageerror',e=>errors.push(e.message));
    for(const path of ['/','/contacto/','/servicios/tablero-electrico-disyuntores/','/herramientas/cuanto-solar-necesito/','/privacidad/']) {
      await page.goto(site.base+path);
      ok(await page.evaluate(()=>document.documentElement.scrollWidth<=document.documentElement.clientWidth),path+' overflow at '+width);
      if(width<=768)ok(await page.locator('.quote-fab').evaluate(el=>el.getBoundingClientRect().width>=window.innerWidth-1),path+' form bar spans the screen');
    }
    const count=crm.received.length;
    await page.goto(site.base+'/');
    await page.locator('.quote-fab, .site-header__actions .btn--primary').locator('visible=true').first().click();
    if(width>768)await page.waitForURL('**/contacto/#formulario');
    await page.goto(site.base+'/contacto/#formulario');
    // Scrolling is smooth, so wait for it: the form must end up in view and clear of the sticky header.
    const place=()=>page.evaluate(()=>({top:Math.round(document.querySelector('#formulario').getBoundingClientRect().top),header:Math.round(document.querySelector('[data-header]').getBoundingClientRect().bottom),height:window.innerHeight}));
    let at=await place();
    for(let i=0;i<50&&!(at.top>=at.header-1&&at.top<at.height*.6);i++){await page.waitForTimeout(100);at=await place();}
    ok(at.top>=at.header-1&&at.top<at.height*.6,'the link lands on the form at '+width+': '+JSON.stringify(at));
    const form=page.locator('#formulario form');
    await form.locator('label.chip',{hasText:'Tablero o disyuntores'}).click();
    await form.locator('select[name=ciudad]').selectOption('Luque');
    await form.locator('[data-step-next]').click();
    await form.locator('[name=name]').fill('Prueba sintética');
    await form.locator('[name=phone]').fill('123');
    await form.locator('[name=message]').fill('Caso '+width);
    // The handler ignores a form sent within three seconds of loading.
    await form.locator('[name=rendered_at]').evaluate(el=>{el.value=String(Number(el.value)-60);});
    await form.locator('[data-submit]').click();
    await form.locator('[data-form-error]').waitFor();
    ok(/teléfono o WhatsApp válido/.test(await form.locator('[data-form-error]').textContent()));
    assert.equal(await form.locator('[name=message]').inputValue(),'Caso '+width);checks++;
    await form.locator('[name=phone]').fill('0981000'+width.toString().padStart(4,'0').slice(-3));
    await form.locator('[data-submit]').click();
    await form.locator('.thanks').waitFor();
    assert.equal(crm.received.length,count+1);checks++;
    ok(crm.received.at(-1).body.message.startsWith('Caso '+width));
    ok(crm.received.at(-1).body.message.includes('Necesita: Tablero'));
    assert.equal(await form.locator('.thanks a[href*="wa.me"]').count(),0);checks++;
    assert.deepEqual(errors,[]);checks++;
    await page.close();
  }

  // Lost settings close the form, and then the numbers must be back.
  await site.configure({...open,HIDE_PHONE:'1',RESPONDE_API_KEY:''});
  html=await get('/contacto/');ok(html.includes('wa.me/595992279599'),'numbers return when the form closes');ok(!html.includes('action="/enviar.php"'));
  console.log(`PASS form-only: ${checks} assertions; ${pages.length+1} pages without our number, ${browser?'delivery to the mock at 1440/390/320':'browser part SKIPPED'}, and the fallback when the form closes`);
} finally {
  if(browser)await browser.close();
  if(site)await site.close();
  if(crm)await crm.close();
}
