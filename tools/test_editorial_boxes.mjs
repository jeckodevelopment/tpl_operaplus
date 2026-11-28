import { chromium } from 'playwright';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
const browser = await chromium.launch({headless:true});
try {
  const page = await browser.newPage({viewport:{width:1200,height:900}});
  const css = readFileSync('media/css/magazine.css','utf8') + readFileSync('media/css/editorial-boxes.css','utf8');
  const words = 'Opera and theatre history continue through many generations of artists. '.repeat(20);
  await page.setContent('<!doctype html><html><head><style>'+css+'</style></head><body class="operaplus op-magazine theme-light"><main class="op-mag-article"><div class="com-content-article__body" style="width:800px"><aside class="op-editorial-box" aria-label="Context"><p class="op-editorial-box__type">Contesto</p><h3 class="op-editorial-box__title">Titolo</h3><div class="op-editorial-box__body"><p>Testo <a href="#test">link</a>.</p></div></aside><p>'+words+'</p><section class="op-photo-gallery">gallery</section></div></main></body></html>');
  const read = () => page.locator('.op-editorial-box').evaluate(e => {
    const s = getComputedStyle(e), r = e.getBoundingClientRect(), p = e.parentElement.getBoundingClientRect();
    return {float:s.cssFloat,width:r.width,parent:p.width,right:r.right,parentRight:p.right,bg:s.backgroundColor,color:s.color};
  });
  let box = await read();
  assert.equal(box.float,'right');
  assert.ok(Math.abs(box.width / box.parent - .36) < .01);
  assert.ok(Math.abs(box.right-box.parentRight) < 1);
  assert.equal(box.bg,'rgb(245, 232, 232)');
  assert.equal(box.color,'rgb(66, 37, 44)');
  assert.equal(await page.locator('.op-photo-gallery').evaluate(e=>getComputedStyle(e).clear),'both');
  await page.locator('body').evaluate(e=>e.classList.replace('theme-light','theme-dark'));
  assert.equal((await read()).bg,'rgb(245, 232, 232)');
  await page.locator('.com-content-article__body').evaluate(e=>e.style.width='520px');
  box = await read();
  assert.equal(box.float,'none');
  assert.ok(Math.abs(box.width-box.parent)<1);
  await page.setViewportSize({width:375,height:800});
  await page.locator('.com-content-article__body').evaluate(e=>e.style.width='340px');
  box = await read();
  assert.equal(box.float,'none');
  assert.ok(Math.abs(box.width-box.parent)<1);
  console.log('Editorial box responsive layout OK');
} finally { await browser.close(); }
