<?php

declare(strict_types=1);

namespace Joomla\CMS\Language {
    final class Text
    {
        public static function _($key): string { return $key; }
        public static function sprintf($key, ...$args): string { return $key . ' ' . implode(' ', $args); }
    }
}

namespace Joomla\CMS\Router {
    final class Route
    {
        public static function _(string $url): string
        {
            parse_str(parse_url($url, PHP_URL_QUERY) ?? '', $query);
            if (($query['view'] ?? '') === 'classroom') {
                return '/ci-course/classroom/' . $query['id'] . '?lesson_id=' . $query['lesson_id'];
            }
            return htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
        }
    }
}

namespace Joomla\CMS\HTML {
    final class HTMLHelper
    {
        public static function _(string $key): string
        {
            if ($key !== 'form.token') {
                throw new \RuntimeException('Expected Joomla form token helper');
            }
            return '<input type="hidden" name="test-csrf-token" value="1">';
        }
    }
}

namespace {
    define('_JEXEC', 1);

    set_error_handler(static function (int $severity, string $message, string $file, int $line): never {
        throw new \ErrorException($message, 0, $severity, $file, $line);
    });

    final class ClassroomFixture
    {
        public array $item;
        public string $mutationKey = 'fixture-command';
        public array $materials;

        public function __construct(string $kind, string $rule, bool $progress, bool $blocked)
        {
            $lesson = (object) [
                'id' => 29,
                'module_id' => 1,
                'module_title' => 'Module',
                'title' => 'Lesson',
                'state' => 'started',
                'kind' => $kind,
                'completion_rule' => $rule,
                'body' => '<p>Lesson body</p>',
                'provider_key' => 'youtube',
                'schedule_state' => $blocked ? 'closed' : 'available',
                'schedule_blocked' => $blocked,
                'audio_attachment' => $kind === 'audio' ? ['id' => 4, 'mime' => 'audio/mpeg'] : null,
            ];
            $this->item = [
                'lesson' => $lesson,
                'outline' => [$lesson],
                'enrollment_id' => 10,
                'course_id' => 2,
                'title' => 'Course',
                'progress_applicable' => $progress,
                'completed_at' => null,
                'percent' => 0,
            ];
            $this->materials = array_fill_keys(['lesson', 'course'], ['items' => [], 'page' => 0, 'total' => 0]);
        }

        public function escape(string $value): string
        {
            return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
        }

        public function render(): string
        {
            ob_start();
            try {
                require dirname(__DIR__) . '/html/com_jlms/classroom/default.php';
                return (string) ob_get_contents();
            } finally {
                ob_end_clean();
            }
        }
    }

    function check(bool $ok, string $message): void
    {
        if (!$ok) {
            throw new \RuntimeException($message);
        }
    }

    foreach ([
        ['video', 'manual', true, false, 1],
        ['video', 'video_coverage', true, false, 0],
        ['audio', 'manual', true, false, 1],
        ['text', 'manual', true, false, 1],
        ['quiz', 'quiz_pass', true, false, 0],
        ['text', 'manual', false, false, 0],
        ['video', 'manual', true, true, 0],
    ] as [$kind, $rule, $progress, $blocked, $expected]) {
        $html = (new ClassroomFixture($kind, $rule, $progress, $blocked))->render();
        $context = "$kind / $rule / progress=" . (int) $progress . ' / blocked=' . (int) $blocked;
        check(substr_count($html, 'id="jlms-complete-form"') === $expected, "Wrong number of forms: $context");
        if ($expected === 1) {
            check(preg_match('~<form id="jlms-complete-form" method="post" action="/ci-course/classroom/10\?lesson_id=29">(.*?)</form>~s', $html, $form) === 1, "Wrong classroom POST: $context");
            foreach (['name="task" value="lesson.complete"', 'name="jform[enrollment_id]" value="10"',
                'name="jform[lesson_id]" value="29"', 'name="jform[idempotency_key]" value="fixture-command"',
                'name="test-csrf-token" value="1"'] as $field) {
                check(str_contains($form[1], $field), "Missing field $field: $context");
            }
        }
        check(str_contains($html, 'id="jlms-classroom-lesson-position"'), 'Missing Opera+ position');
        check(str_contains($html, 'class="jlms-classroom-module__number">1.'), 'Missing Opera+ module number');
        check(str_contains($html, 'id="jlms-classroom-syllabus"'), 'Missing Opera+ programme');
        check(!str_contains($html, 'id="jlms-classroom-outline-toggle"'), 'Unexpected native programme toggle');
        if (!$blocked) {
            $navigation = strpos($html, 'id="jlms-lesson-navigation"');
            $materials = strpos($html, 'id="jlms-material-groups"');
            check($navigation !== false && $materials !== false && $navigation < $materials, 'Navigation must precede materials');
        }
    }
    echo "Opera+ classroom presentation and native completion form contract OK\n";
}
