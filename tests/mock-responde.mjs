// A loopback stand-in for Responde's lead endpoint. No real recipient, no real key.
import { createServer } from 'node:http';

export const KEY='synthetic-only';
export async function mockResponde(port) {
  const state={force:null,received:[],attempts:0,seen:new Map()};
  const server=createServer(async(req,res)=>{
    let raw='';for await(const chunk of req)raw+=chunk;
    state.attempts++;
    const send=(status,data)=>{res.writeHead(status,{'Content-Type':'application/json'});res.end(JSON.stringify(data));};
    if(req.method!=='POST'||req.url!=='/api/public/v1/businesses/biz_test/leads')return send(404,{error:'business_not_found'});
    if(req.headers.origin)return send(403,{error:'api_server_to_server_only'});
    if(req.headers.authorization!=='Bearer '+KEY)return send(401,{error:'invalid_api_key'});
    const key=req.headers['idempotency-key']||'';
    if(!/^[A-Za-z0-9._:-]{8,128}$/.test(key))return send(422,{error:'invalid_idempotency_key'});
    if(state.force){const next=Array.isArray(state.force)?state.force.shift():state.force;if(next&&next!==201)return send(next,{error:next===422?'invalid_phone':'server_error'});}
    const body=JSON.parse(raw);
    const limits={name:120,phone:40,email:200,source:120,pageUrl:500,message:3500};
    for(const [field,max] of Object.entries(limits))if(body[field]!==undefined&&(typeof body[field]!=='string'||[...body[field]].length>max))return send(422,{error:'invalid_input',fields:[field]});
    if(!body.phone&&!body.email)return send(422,{error:'contact_identifier_required'});
    if(req.headers['x-responde-test'])return send(200,{test:true,lead:body,idempotency:{key,wouldReplay:false}});
    if(state.seen.has(key)){
      if(state.seen.get(key)!==raw)return send(409,{error:'idempotency_key_reused'});
      return send(201,{contactId:'c1',created:false,leadId:'l1'});
    }
    state.seen.set(key,raw);state.received.push({key,body});
    send(201,{contactId:'c1',created:true,leadId:'l'+state.received.length});
  });
  await new Promise((ok,fail)=>{server.once('error',fail);server.listen(port,'127.0.0.1',ok);});
  state.close=()=>new Promise(r=>{server.closeAllConnections?.();server.close(r);});
  return state;
}
