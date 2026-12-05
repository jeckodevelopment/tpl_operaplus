import { chromium } from 'playwright';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
const browser = await chromium.launch({headless:true});
try {
  const page = await browser.newPage({viewport:{width:1200,height:900}});
  const css = readFileSync('media/css/magazine.css','utf8') + readFileSync('media/css/editorial-boxes.css','utf8');
  const words = 'Opera and theatre history continue through many generations of artists. '.repeat(20);
  await page.setContent('<!doctype html><html><head><style>'+css+'</style></head><body class="operaplus op-magazine theme-light"><main class="op-mag-article"><div class="com-content-article__body" style="width:800px"><aside class="op-editorial-box" aria-label="Context"><p class="op-editorial-box__type">Contesto</p><h3 class="op-editorial-box__title">Titolo</h3><div class="op-editorial-box__body"><p>Testo <a href="#test">link</a>.</p><figure><img alt="Wide image" width="2400" height="1600"><figcaption>Long caption AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA</figcaption></figure><p><img alt="Small image" width="80" height="60"></p></div></aside><p>'+words+'</p><section class="op-photo-gallery">gallery</section></div></main></body></html>');
  // Real intrinsic dimensions without network or image dependencies.
  await page.locator('.op-editorial-box__body img').evaluateAll(nodes=>nodes.forEach((img,i)=>{
    const canvas=document.createElement('canvas');
    canvas.width=i?80:2400; canvas.height=i?60:1600;
    img.src=canvas.toDataURL('image/png');
  }));
  await page.locator('.op-editorial-box__body img').evaluateAll(nodes=>Promise.all(nodes.map(img=>img.decode())));
  const assertImages = async () => {
    const bounds=await page.locator('.op-editorial-box__body').evaluate(body=>{
      const r=body.getBoundingClientRect();
      return {width:r.width, left:r.left, right:r.right, scroll:body.scrollWidth, images:[...body.querySelectorAll('img')].map(img=>{
        const i=img.getBoundingClientRect();
        return {width:i.width,height:i.height,left:i.left,right:i.right,ratio:img.naturalWidth/img.naturalHeight};
      }),figure:body.querySelector('figure').getBoundingClientRect().width};
    });
    assert.ok(bounds.scroll<=Math.ceil(bounds.width),'Box body overflows');
    assert.ok(bounds.figure<=bounds.width+.5,'Figure overflows');
    for (const img of bounds.images) {
      assert.ok(img.left>=bounds.left-.5 && img.right<=bounds.right+.5,'Image overflows');
      assert.ok(Math.abs(img.width/img.height-img.ratio)<.02,'Image distorted');
    }
    assert.ok(Math.abs(bounds.images[1].width-80)<1,'Small image upscaled');
  };
  const read = () => page.locator('.op-editorial-box').evaluate(e => {
    const s = getComputedStyle(e), r = e.getBoundingClientRect(), p = e.parentElement.getBoundingClientRect();
    return {float:s.cssFloat,width:r.width,parent:p.width,right:r.right,parentRight:p.right,bg:s.backgroundColor,color:s.color};
  });
  let box = await read();
  assert.equal(box.float,'right');
  assert.ok(Math.abs(box.width / box.parent - .36) < .01);
  assert.ok(Math.abs(box.right-box.parentRight) < 1);
  await assertImages();
  assert.equal(box.bg,'rgb(245, 232, 232)');
  assert.equal(box.color,'rgb(66, 37, 44)');
  assert.equal(await page.locator('.op-photo-gallery').evaluate(e=>getComputedStyle(e).clear),'both');
  await page.locator('body').evaluate(e=>e.classList.replace('theme-light','theme-dark'));
  assert.equal((await read()).bg,'rgb(245, 232, 232)');
  await assertImages();
  await page.locator('.com-content-article__body').evaluate(e=>e.style.width='520px');
  box = await read();
  assert.equal(box.float,'none');
  assert.ok(Math.abs(box.width-box.parent)<1);
  await assertImages();
  await page.setViewportSize({width:375,height:800});
  await page.locator('.com-content-article__body').evaluate(e=>e.style.width='340px');
  box = await read();
  assert.equal(box.float,'none');
  assert.ok(Math.abs(box.width-box.parent)<1);
  await assertImages();
  console.log('Editorial box responsive layout OK');
} finally { await browser.close(); }
