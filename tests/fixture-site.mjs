// Copies the site to a temp folder with its private folder beside the web root, as on the server.
import { mkdtemp, cp, mkdir, writeFile, rm } from 'node:fs/promises';
import { tmpdir } from 'node:os';
import { join,resolve,sep } from 'node:path';
import { spawn } from 'node:child_process';
import assert from 'node:assert/strict';

export const php=process.env.PHP_BINARY || 'php';
const root=resolve(import.meta.dirname,'..');
const skip=['.git','tests','dist','docs','prompts','logs','config.php'];

export async function fixtureSite(port,settings) {
  const temp=await mkdtemp(join(tmpdir(),'electricidad-form-'));
  const web=join(temp,'public_html');const priv=join(temp,'private');
  await cp(root,web,{recursive:true,filter:src=>!skip.includes(src.slice(root.length+1).split(sep)[0])});
  await mkdir(priv);
  const configure=async values=>writeFile(join(priv,'config.php'),'<?php return ['
    +Object.entries(values).map(([k,v])=>`'${k}'=>'${v}'`).join(',')+'];');
  await configure(settings);
  const env={...process.env};delete env.SITE_PRIVATE_DIR;
  const child=spawn(php,['-S','127.0.0.1:'+port,'router.php'],{cwd:web,env,stdio:'ignore',windowsHide:true});
  const base='http://127.0.0.1:'+port;
  let up=false;
  for(let i=0;i<80&&!up;i++){try{const r=await fetch(base+'/version.txt');await r.arrayBuffer();up=r.ok;}catch{}if(!up)await new Promise(r=>setTimeout(r,100));}
  assert.ok(up,'the test site did not start on '+port);
  return {base,web,priv,configure,async close(){
    child.kill();await new Promise(r=>child.exitCode!==null||child.signalCode?r():child.once('exit',r));
    // Remove only the folder mkdtemp made for this run.
    assert.ok(temp.startsWith(join(tmpdir(),'electricidad-form-')));
    await rm(temp,{recursive:true,force:true});
  }};
}
