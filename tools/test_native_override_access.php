<?php
declare(strict_types=1);

namespace Joomla\CMS {
    final class Factory {
        public static function getApplication(): object {
            return new class {
                public function getTemplate($full): object {
                    return (object) ['params'=>new class {
                        public function get($key, $default = null): string { return 'magazine'; }
                    }];
                }
            };
        }
    }
}
namespace Joomla\CMS\Uri {
    final class Uri { public static function root(): string { return 'https://example.invalid/'; } }
}
namespace {
    define('_JEXEC', 1);
    $fixture = sys_get_temp_dir() . '/op-native-layout-' . bin2hex(random_bytes(8));
    define('JPATH_SITE', $fixture);
    $base = $fixture . '/components/com_content/tmpl';
    mkdir($base . '/article', 0700, true);
    mkdir($base . '/category', 0700, true);
    file_put_contents($base . '/article/default.php', '<?php echo "NATIVE_ARTICLE_FIXTURE";');
    file_put_contents($base . '/category/blog_item.php', '<?php echo "NATIVE_CATEGORY_FIXTURE";');
    final class OverrideFixture {
        public object $item;
        public object $category;
        public object $params;
        public function __construct(bool $access, bool $prepared) {
            $this->params = new class($access) {
                public function __construct(private bool $access) {}
                public function get($key, $default = null) { return $key === 'access-view' ? $this->access : $default; }
            };
            $this->item = (object) ['params'=>$this->params,'category_alias'=>'corsi','state'=>0,
                'introtext'=>'RAW_INTRO_FIXTURE','fulltext'=>'RAW_FULL_FIXTURE','title'=>'Title'];
            if ($prepared) $this->item->text = '<p>PREPARED_FIXTURE</p>';
            $this->category = (object) ['alias'=>'magazine'];
        }
        public function getDocument(): object { return new \stdClass(); }
        public function render(string $path): string {
            ob_start();
            try {
                require dirname(__DIR__) . '/html/com_content/' . $path;
                return (string) ob_get_contents();
            } finally { ob_end_clean(); }
        }
    }
    try {
        foreach ([[false,true],[true,false]] as [$access,$prepared]) {
            $html = (new OverrideFixture($access,$prepared))->render('article/default.php');
            if ($html !== 'NATIVE_ARTICLE_FIXTURE') throw new \RuntimeException('Expected native article fallback');
        }
        $html = (new OverrideFixture(false,true))->render('category/blog_item.php');
        if ($html !== 'NATIVE_CATEGORY_FIXTURE') throw new \RuntimeException('Expected native restricted category item fallback');
        $html = (new OverrideFixture(true,true))->render('article/default.php');
        if (!str_contains($html,'PREPARED_FIXTURE') || str_contains($html,'RAW_FULL_FIXTURE')) {
            throw new \RuntimeException('Expected prepared article output');
        }
        echo "Native restricted and prepared article override boundaries passed.\n";
    } finally {
        unlink($base . '/article/default.php');
        unlink($base . '/category/blog_item.php');
        rmdir($base . '/article');
        rmdir($base . '/category');
        rmdir($base);
        rmdir(dirname($base));
        rmdir(dirname(dirname($base)));
        rmdir($fixture);
    }
}
