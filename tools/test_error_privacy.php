<?php
declare(strict_types=1);

namespace Joomla\CMS\Uri {
    final class Uri {
        public static function root(): string { return 'https://example.invalid/'; }
    }
}
namespace {
    define('_JEXEC', 1);
    final class ErrorFixture {
        public \Throwable $error;
        public function __construct(int $code) {
            $this->error = new \RuntimeException('PRIVATE_DIAGNOSTIC_FIXTURE /private/path SQL statement', $code);
        }
        public function render(string $layout): string {
            ob_start();
            try {
                require dirname(__DIR__) . '/' . $layout;
                return (string) ob_get_contents();
            } finally { ob_end_clean(); }
        }
    }
    function check(bool $ok): void {
        if (!$ok) throw new \RuntimeException('Error view privacy assertion failed');
    }
    foreach ([403=>403,404=>404,503=>503,0=>500,1064=>500,-1=>500] as $input=>$expected) {
        $html = (new ErrorFixture($input))->render('error.php');
        check(str_contains($html, '<h1>' . $expected . '</h1>'));
        check(!str_contains($html, 'PRIVATE_DIAGNOSTIC_FIXTURE'));
        check(!str_contains($html, '/private/path'));
        check(!str_contains($html, 'SQL statement'));
        check(str_contains($html, 'https://example.invalid/'));
    }
    $offline = (new ErrorFixture(503))->render('offline.php');
    check(!str_contains($offline, 'PRIVATE_DIAGNOSTIC_FIXTURE'));
    check(!str_contains($offline, '/private/path'));
    echo "Error and offline layout privacy checks passed.\n";
}
