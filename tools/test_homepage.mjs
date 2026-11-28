import { pathToFileURL } from 'node:url';
import { chromium } from 'playwright';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
const browser=await chromium.launch({headless:true});
try{
  const page=await browser.newPage({viewport:{width:1280,height:900}});
  const css=['template','homepage'].map(n=>readFileSync('media/css/'+n+'.css','utf8')).join('\n');
  await page.setContent('<style>'+css+'</style><body class="operaplus is-home theme-light"><section class="op-section op-highlights"><div class="op-container"><p class="op-eyebrow">Servizi</p><a class="op-button op-button--outline" href="#x">Atlas</a></div></section><section class="op-section op-mission"><p class="op-number">01</p></section><section class="op-section op-schools"><div class="op-grid-3">'+['education','creativity','collaboration'].map(n=>'<div class="op-card op-icon-'+n+'"><h3>'+n+'</h3></div>').join('')+'</div></section><section class="op-section op-association"><h2>Associazione</h2><div class="op-panel-bordeaux"><h3>Opera+</h3></div></section></body>');
  const prop=(sel,key)=>page.locator(sel).first().evaluate((e,k)=>getComputedStyle(e)[k],key);
  const contrast=(a,b)=>{
    const lum=c=>{const v=c.match(/[\d.]+/g).slice(0,3).map(Number).map(n=>{n/=255;return n<=.04045?n/12.92:((n+.055)/1.055)**2.4});return .2126*v[0]+.7152*v[1]+.0722*v[2]};
    const x=lum(a),y=lum(b);return (Math.max(x,y)+.05)/(Math.min(x,y)+.05);
  };
  for(const theme of ['theme-light','theme-dark']){
    await page.locator('body').evaluate((e,t)=>{e.className='operaplus is-home '+t},theme);
    const bg=await prop('.op-highlights','backgroundColor');
    assert.notEqual(bg,await prop('.op-mission','backgroundColor'));
    assert.notEqual(bg,await prop('.op-association','backgroundColor'));
    assert.ok(contrast(await prop('.op-eyebrow','color'),bg)>=4.5);
    assert.ok(contrast(await prop('.op-button--outline','color'),bg)>=4.5);
    assert.ok(contrast(await prop('.op-number','color'),await prop('.op-mission','backgroundColor'))>=4.5);
    assert.ok(contrast(await prop('.op-association h2','color'),await prop('.op-association','backgroundColor'))>=4.5);
    assert.ok(contrast(await prop('.op-panel-bordeaux h3','color'),await prop('.op-panel-bordeaux','backgroundColor'))>=4.5);
    for(const n of ['education','creativity','collaboration']){
      const p=await page.locator('.op-icon-'+n).evaluate(e=>{const s=getComputedStyle(e,'::before');return [s.content,s.maskImage,s.width]});
      assert.notEqual(p[0],'none');assert.notEqual(p[1],'none');assert.notEqual(p[2],'0px');
    }
  }
  assert.ok(parseFloat(await prop('.op-highlights','paddingTop'))<=52);
  await page.setViewportSize({width:375,height:800});
  assert.ok(parseFloat(await prop('.op-highlights','paddingTop'))<40);
  assert.equal((await prop('.op-grid-3','gridTemplateColumns')).split(' ').length,1);
  await page.locator('body').evaluate(e=>e.className='operaplus is-internal theme-light');
  assert.equal(await prop('.op-association','backgroundColor'),await prop('.op-highlights','backgroundColor'));
  await page.locator('body').evaluate(e=>e.className='operaplus is-home op-magazine theme-light');
  assert.equal(await prop('.op-association','backgroundColor'),await prop('.op-highlights','backgroundColor'));
  await page.setViewportSize({width:1280,height:900});
  await page.goto(pathToFileURL(process.cwd()+'/dist/magazine/home-articles.html').href);
  assert.equal(await page.locator('.op-home-featured .moduletable>h2').textContent(),'Dal Magazine');
  assert.ok(await page.locator('.op-home-featured .moduletable>h2').isVisible());
  assert.equal(await prop('.op-home-featured','backgroundColor'),'rgb(245, 232, 232)');
  assert.equal(await prop('.op-home-featured','borderTopWidth'),'4px');
  assert.equal(await prop('.op-home-featured','borderTopColor'),'rgb(99, 43, 58)');
  assert.ok(contrast(await prop('.op-home-featured h2','color'),await prop('.op-home-featured','backgroundColor'))>=4.5);
  assert.equal(await page.locator('.op-home-featured h2').evaluate(e=>getComputedStyle(e,'::before').height),'3px');
  assert.equal(await page.locator('.op-home-articles>.op-mag-card').count(),3);
  assert.equal((await prop('.op-home-articles','gridTemplateColumns')).split(' ').length,3);
  assert.equal(await prop('.op-mag-card__visual','aspectRatio'),'16 / 10');
  assert.equal(await prop('.op-mag-card__visual img','objectFit'),'cover');
  assert.equal(await prop('.op-mag-card__title a','color'),await prop('.op-mag-card__title','color'));
  for(const cls of ['operaplus is-home theme-light','operaplus op-magazine theme-light']){
    await page.locator('body').evaluate((e,c)=>e.className=c,cls);
    assert.ok(parseFloat(await prop('.op-footer-details strong','fontSize'))<=16);
    assert.ok(parseFloat(await prop('.op-footer-details p','fontSize'))<15);
    assert.ok(parseFloat(await prop('.op-footer-extras a','fontSize'))<15);
  }
  await page.locator('body').evaluate(e=>e.className='operaplus is-home theme-light');
  await page.setViewportSize({width:375,height:800});
  assert.equal((await prop('.op-home-articles','gridTemplateColumns')).split(' ').length,1);
  assert.ok(await page.locator('body').evaluate(e=>e.scrollWidth<=window.innerWidth));
  console.log('Standard homepage rhythm, contrast, icons, editorial grid, footer and scope OK');
}finally{await browser.close()}
