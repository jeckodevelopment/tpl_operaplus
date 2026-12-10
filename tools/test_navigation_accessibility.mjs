import assert from 'node:assert/strict';
import {chromium} from 'playwright';
import {pathToFileURL} from 'node:url';
import {resolve} from 'node:path';
const url=pathToFileURL(resolve('dist/magazine/detail.html')).href;
const browser=await chromium.launch();
try {
 const page=await browser.newPage({viewport:{width:375,height:760}});
 for (const theme of ['light','dark']){
  await page.goto(url);
  await page.evaluate(t=>{document.documentElement.lang='en';document.body.classList.toggle('theme-light',t==='light');document.body.classList.toggle('theme-dark',t==='dark')},theme);
  const trigger=page.locator('.op-menu-toggle'),nav=page.locator('#op-navigation');
  await trigger.click();
  const toggle=nav.locator('.op-submenu-toggle').last();
  await toggle.focus();await page.keyboard.press('Enter');
  assert.equal(await toggle.getAttribute('aria-expanded'),'true');
  await nav.getByText('Lezione',{exact:true}).focus();
  await page.keyboard.press('Escape');
  assert.equal(await toggle.getAttribute('aria-expanded'),'false');
  assert.equal(await toggle.evaluate(e=>e===document.activeElement),true);
  assert.equal(await nav.getByText('Lezione',{exact:true}).isVisible(),false);
  await page.keyboard.press('Escape');
  assert.equal(await trigger.getAttribute('aria-expanded'),'false');
  assert.equal(await trigger.evaluate(e=>e===document.activeElement),true);
  const input=page.locator('.mod-login input[type=text]');
  await input.focus();await page.keyboard.press('Escape');
  assert.equal(await input.evaluate(e=>e===document.activeElement),true,'Escape stole form focus');
  const side=page.locator('.op-side-toggle').first();
  if(await side.getAttribute('aria-expanded')==='false')await side.click();
  await side.focus();await page.keyboard.press('Escape');
  assert.equal(await side.getAttribute('aria-expanded'),'false');
  assert.equal(await side.evaluate(e=>e===document.activeElement),true);
  assert.equal(await page.evaluate(()=>document.documentElement.scrollWidth>innerWidth),false);
 }
 await page.setViewportSize({width:375,height:760});
 await page.goto(url);
 const resizeTrigger=page.locator('.op-menu-toggle');
 await resizeTrigger.click();
 assert.equal(await resizeTrigger.getAttribute('aria-expanded'),'true');
 await page.setViewportSize({width:1200,height:760});
 await page.waitForFunction(()=>document.querySelector('.op-menu-toggle').getAttribute('aria-expanded')==='false');
 await page.setViewportSize({width:375,height:760});
 assert.equal(await page.locator('#op-navigation').isVisible(),false);
 // Delay the deferred script and examine the first-render mobile header.
 const delayed=await browser.newPage({viewport:{width:375,height:760}});
 const fs=await import('node:fs/promises');
 const html=await fs.readFile(resolve('dist/magazine/detail.html'),'utf8');
 const script=await fs.readFile(resolve('media/js/template.js'),'utf8');
 let release;
 const gate=new Promise(resolve=>{release=resolve});
 await delayed.route('https://fixture.invalid/**',async route=>{
   if(route.request().url().endsWith('/nav.js')){
     await gate;
     await route.fulfill({contentType:'application/javascript',body:script});
   }else{
     await route.fulfill({contentType:'text/html',body:html.replace(/<script>[\s\S]*?<\/script>/,'<script defer src="/nav.js"></script>')});
   }
 });
 const loading=delayed.goto('https://fixture.invalid/',{waitUntil:'domcontentloaded'});
 try{
   await delayed.locator('#main-content').waitFor({state:'visible'});
   assert.equal(await delayed.locator('body').evaluate(el=>el.classList.contains('op-nav-ready')),false);
   assert.equal(await delayed.locator('#op-navigation').isVisible(),false);
   assert.equal(await delayed.locator('.op-menu-toggle').isVisible(),true);
 }finally{release()}
 await loading;
 assert.equal(await delayed.locator('#op-navigation').isVisible(),false);
 await delayed.locator('.op-menu-toggle').click();
 assert.equal(await delayed.locator('#op-navigation').isVisible(),true);
 await delayed.close();
 const nojs=await browser.newPage({javaScriptEnabled:false,viewport:{width:320,height:760}});
 await nojs.goto(url);
 assert.equal(await nojs.locator('#op-navigation').isVisible(),true);
 assert.equal(await nojs.locator('#op-navigation').getByText('Lezione',{exact:true}).isVisible(),true);
 assert.equal(await nojs.locator('.op-menu-toggle').isVisible(),false);
 console.log('Keyboard Escape scope, focus restoration, sidebar and no-JS mobile navigation passed.');
 // Check the completed-video CTA against the actual template link and button styles.
 const styles = ['template', 'elearning', 'elearning-fidelity', 'elearning-presentation'];
 const css = await Promise.all(styles.map(name => fs.readFile(resolve('media/css', name + '.css'), 'utf8')));
 const luminance = (color) => {
  const values = color.match(/\d+/g).slice(0, 3).map(n => Number(n) / 255)
   .map(n => n <= .04045 ? n / 12.92 : ((n + .055) / 1.055) ** 2.4);
  return .2126 * values[0] + .7152 * values[1] + .0722 * values[2];
 };
 for (const theme of ['light', 'dark']) {
  await page.setContent(`<body class="operaplus theme-${theme} is-internal">
   <main class="op-main"><div class="op-content">
    <section id="jlms-classroom" class="op-jdlearn-page">
     <div id="jlms-video-region">
      <div id="jlms-youtube-finish" class="jlms-youtube-finish" role="status">
       <a class="btn btn-primary jlms-youtube-finish__next" href="#next">Lezione successiva</a>
      </div>
     </div>
    </section>
   </div></main></body>`);
  for (const content of css) await page.addStyleTag({content});
  const next = page.getByRole('link', {name: 'Lezione successiva'});
  const checkContrast = async (state) => {
   const [fg, bg] = (await next.evaluate(el => {
    const css = getComputedStyle(el);
    return [css.color, css.backgroundColor];
   })).map(luminance);
   const ratio = (Math.max(fg, bg) + .05) / (Math.min(fg, bg) + .05);
   assert.ok(ratio >= 4.5, `${theme} ${state}: next-lesson contrast ${ratio.toFixed(2)}:1`);
  };
  await page.mouse.move(0, 0);
  await checkContrast('default');
  await page.keyboard.press('Tab');
  assert.equal(await next.evaluate(el => el.matches(':focus-visible')), true);
  await checkContrast('keyboard focus');
  await next.hover();
  await checkContrast('hover');
 }
 console.log('Next-lesson button contrast passed in light and dark themes.');
} finally {await browser.close();}
