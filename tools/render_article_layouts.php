<?php
declare(strict_types=1);
namespace Joomla\CMS\HTML { final class HTMLHelper { public static function cleanImageURL($url){return (object)['url'=>explode('#',$url)[0]];} } }
namespace Joomla\CMS\Uri { final class Uri { public static function root(){return 'https://example.invalid/';} } }
namespace Joomla\CMS\Language { final class Text { public static function _($key){return $key;} } }
namespace {
define('_JEXEC',1);
define('JPATH_ROOT',__DIR__.'/../dist/fixture-core');
@mkdir(JPATH_ROOT.'/modules/mod_articles/tmpl',0777,true);
file_put_contents(JPATH_ROOT.'/modules/mod_articles/tmpl/default.php','<?php echo "NATIVE-DEFAULT";');
final class Params {
 public function __construct(private array $p){}
 public function get($k,$d=null){return $this->p[$k]??$d;}
 public function set($k,$v){$this->p[$k]=$v;}
}
final class App {
 public function __construct(private string $mode, private bool $home = false){}
 public function getMenu(){return new class($this->home){public function __construct(private bool $home){} public function getActive(){return (object)['id'=>$this->home?1:2,'query'=>['option'=>'com_content','view'=>'featured']];} public function getDefault(){return (object)['id'=>1];}};}
 public function getInput(){return new class{public function getCmd($key){return ['option'=>'com_content','view'=>'featured'][$key]??'';} public function getInt($key){return 0;}};}
 public function getTemplate($full){return (object)['params'=>new Params(['presentationMode'=>$this->mode])];}
}
function render($layout,$list,$mode='magazine',$overrides=[],$grouped=false,$home=false){
 $app=new App($mode,$home);
 $params=new Params(array_replace(['item_title'=>1,'link_titles'=>1,'item_heading'=>'h3','img_intro_full'=>'intro','show_introtext'=>1,'layout_columns'=>3],$overrides));
 ob_start();require __DIR__.'/../html/mod_articles/'.($layout==='homepage-grid'?$layout:'magazine-'.$layout).'.php';return ob_get_clean();
}
function check($ok,$msg){if(!$ok)throw new \RuntimeException($msg);}
@mkdir(__DIR__.'/../dist/magazine',0777,true);
file_put_contents(__DIR__.'/../dist/magazine/fixture.svg','<svg xmlns="http://www.w3.org/2000/svg" width="800" height="500"><rect width="800" height="500" fill="#eee8e1"/><path d="M0 500L400 70 800 500Z" fill="#9b6d64"/></svg>');
$list=[];
foreach(['Una serata a teatro','La musica e la città','Intervista al direttore'] as $i=>$title){
 $list[]=(object)['title'=>$title,'link'=>'#article-'.$i,'imageSrc'=>'/fixture.svg','images'=>json_encode(['image_intro_alt'=>'Teatro']),'displayCategoryTitle'=>'Recensioni','displayCategoryLink'=>'#category','displayDate'=>'25 novembre 2026','displayAuthorName'=>'Redazione','displayIntrotext'=>'<p>Un approfondimento sul mondo dell’opera.</p>','event'=>(object)[]];
}
require_once __DIR__.'/../html/magazine/options.php';
check(opMagazineClasses(new Params([]))==='op-mag-ratio-classic op-mag-overlay-classic','Default style changed');
check(opMagazineClasses(new Params(['magazineImageRatio'=>'wide','magazineOverlay'=>'strong','magazineSeparators'=>0]))==='op-mag-ratio-wide op-mag-overlay-strong op-mag-no-separators','Configured style classes');
check(opMagazineClasses(new Params(['magazineImageRatio'=>'<script>','magazineOverlay'=>'bad']))==='op-mag-ratio-classic op-mag-overlay-classic','Invalid style enums');
$layouts=['cover','sidebar','grid','latest','list','portraits','dossier','ranked','topics','related-sidebar','related-horizontal','related-compact','carousel','mosaic'];
$html='';
foreach($layouts as $layout){
 $out=render($layout,$list,'magazine',$layout==='carousel'?['layout_columns'=>2]:[]);
 check(substr_count($out,'itemscope')===($layout==='cover'?1:3),'Card count '.$layout);
 check(str_contains($out,'25 novembre 2026'),'Metadata absent '.$layout);
 check(render($layout,$list,'standard')==='NATIVE-DEFAULT','Standard fallback');
 check(render($layout,$list,'magazine',[],true)==='NATIVE-DEFAULT','Grouped fallback');
 check(render($layout,[])==='','Empty layout');
 if($layout==='carousel'){check(str_contains($out,'data-op-mag-prev')&&str_contains($out,'tabindex="0"'),'Carousel controls missing');}
 $html.='<section data-case="'.$layout.'"><h2>'.$layout.'</h2>'.$out.'</section>';
}
$homeGrid=render('homepage-grid',$list,'standard',[],false,true);
check(substr_count($homeGrid,'itemscope')===3&&str_contains($homeGrid,'op-home-articles'),'Homepage editorial cards missing');
check(render('homepage-grid',$list,'standard')==='NATIVE-DEFAULT','Internal fallback');
check(render('homepage-grid',$list,'magazine',[],false,true)==='NATIVE-DEFAULT','Magazine fallback');
check(render('homepage-grid',$list,'standard',[],true,true)==='NATIVE-DEFAULT','Grouped home fallback');
check(render('homepage-grid',[],'standard',[],false,true)==='','Empty home layout');
$homeCss=file_get_contents(__DIR__.'/../media/css/template.css').file_get_contents(__DIR__.'/../media/css/homepage.css');
$homeGrid=str_replace('src="https://example.invalid/fixture.svg"','src="fixture.svg"',$homeGrid);
file_put_contents(__DIR__.'/../dist/magazine/home-articles.html','<!doctype html><html lang="it"><meta charset="utf-8"><meta name="viewport" content="width=device-width"><style>'.$homeCss.'</style><body class="operaplus is-home theme-light"><section class="op-section op-section-alt op-home-featured"><div class="op-container"><div class="moduletable"><h2>Dal Magazine</h2>'.$homeGrid.'</div></div></section><footer class="op-footer"><div class="op-container op-footer-inner"><div>Opera+</div><div class="op-footer-details"><strong>Associazione</strong><p>Contatti</p></div><div class="op-footer-extras"><a href="#x">Privacy</a></div></div></footer></body></html>');
$unsafe=clone $list[0];$unsafe->title='<script>unsafe</script> & title';$unsafe->link='javascript:alert(1)';$unsafe->imageSrc='https://example.invalid@evil.invalid/x';$unsafe->displayCategoryLink='//evil.invalid/x';
$bad=render('cover',[$unsafe]);check(!str_contains($bad,'javascript:')&&!str_contains($bad,'<script>')&&!str_contains($bad,'evil.invalid')&&!str_contains($bad,'<img'),'Unsafe fields emitted');
check(str_contains($bad,'op-mag-card--no-image'),'No-image fallback');
check(!str_contains(render('grid',$list,'magazine',['link_titles'=>0]),'href="#article-'),'Disabled title links ignored');
check(!str_contains(render('grid',$list,'magazine',['img_intro_full'=>'none']),'<img'),'Disabled images ignored');
$html.='<section data-case="no-image">'.$bad.'</section>';
$css=file_get_contents(__DIR__.'/../media/css/template.css').file_get_contents(__DIR__.'/../media/css/magazine.css');
$html=str_replace('src="https://example.invalid/fixture.svg"','src="fixture.svg"',$html);
file_put_contents(__DIR__.'/../dist/magazine/articles.html','<!doctype html><html lang="it"><meta charset="utf-8"><meta name="viewport" content="width=device-width"><style>'.$css.'section[data-case]{max-width:900px;margin:20px auto;padding:0 16px}section[data-case="sidebar"]{max-width:360px}</style><body class="operaplus op-magazine theme-light"><main class="op-mag-main">'.$html.'</main><script>'.file_get_contents(__DIR__.'/../media/js/template.js').'</script></body></html>');
echo "Native article layouts: rendering, fallback, options and URL escaping passed.\n";
}
