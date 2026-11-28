import { chromium } from 'playwright';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
const browser=await chromium.launch({headless:true});
try {
  const page=await browser.newPage();
  const base='https://opera-font.test';
  const requests=[];
  const errors=[];
  page.on('request',r=>requests.push(r.url()));
  page.on('console',m=>{if(m.type()==='error'||m.type()==='warning') errors.push(m.text());});
  await page.route('**/*',async r=>{
    const u=new URL(r.request().url());
    if(u.origin!==base) return r.abort();
    if(u.pathname==='/') return r.fulfill({contentType:'text/html',body:'<!doctype html><meta charset="utf-8"><link rel="stylesheet" href="/media/css/manrope.css"><p style="font:400 20px Manrope">Opera lirica, perché, più</p><p style="font:700 20px Manrope">Magazine</p>'});
    if(u.pathname==='/media/css/manrope.css') return r.fulfill({contentType:'text/css',body:readFileSync('media/css/manrope.css')});
    if(u.pathname==='/media/fonts/manrope-variable.woff2') return r.fulfill({contentType:'font/woff2',body:readFileSync('media/fonts/manrope-variable.woff2')});
    return r.fulfill({status:404});
  });
  await page.goto(base+'/');
  const faces=await page.evaluate(async()=>{
    await document.fonts.ready;
    const result=[];
    for(const weight of [400,500,600,700]){
      const fonts=await document.fonts.load(weight+' 20px Manrope','Opera lirica, perché, più');
      result.push(fonts.length>0&&fonts.every(f=>f.status==='loaded'));
    }
    return result;
  });
  assert.deepEqual(faces,[true,true,true,true]);
  assert.ok(requests.includes(base+'/media/fonts/manrope-variable.woff2'));
  assert.ok(requests.every(u=>u.startsWith(base+'/')));
  assert.ok(!errors.some(s=>/font|OTS parsing/i.test(s)),errors.join('\n'));
  console.log('Local variable Manrope loads all four weights, including Italian accents; same-origin requests only.');
} finally {await browser.close();}
