<?php
declare(strict_types=1);

namespace Joomla\CMS\Language {
    final class Text {
        public static function _($key): string { return $key; }
    }
}
namespace Joomla\CMS {
    final class Factory {
        public static function getApplication(): object {
            return new class {
                public function getIdentity(): object {
                    return new class { public function getParam($key): string { return 'UTC'; } };
                }
            };
        }
    }
}
namespace Joomla\CMS\HTML {
    final class HTMLHelper {
        public static function _($key, ...$args): string { return (string) $args[0]; }
    }
}
namespace Joomla\CMS\Router {
    final class Route {
        public static function _(string $url): string {
            return htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
        }
    }
}
namespace {
    define('_JEXEC', 1);
    set_error_handler(static function (int $severity, string $message, string $file, int $line): never {
        throw new \ErrorException($message, 0, $severity, $file, $line);
    });
    final class QuizFixture {
        public array $item;
        public function __construct(?string $state, bool $feedback) {
            $this->item = [
                'attempt' => $state === null ? null : ['id' => 1, 'state' => $state,
                    'passed' => true, 'score_points' => 1, 'max_points' => 1],
                'feedback_available' => $feedback, 'feedback_policy' => 'after_submit',
                'question_count' => 1, 'threshold' => 5000, 'remaining_attempts' => 1,
                'used_attempts' => 1, 'next_attempt_at' => 0, 'extra_time_seconds' => 0,
                'next_time_seconds' => 60, 'start_window_close_at' => null, 'best' => null,
                'enrollment_id' => 1, 'lesson_id' => 2, 'title' => 'Quiz',
                'extension_seconds' => 0, 'time_seconds' => 60, 'can_start' => true,
                'active_attempt_id' => 0, 'history' => [],
                'questions' => [['id' => 1, 'max_points' => 1, 'kind' => 'single',
                    'prompt' => '<p>Question</p>',
                    'options' => [['id' => 'a', 'label' => 'Option A']],
                    'selected' => ['a'], 'correct' => ['a'],
                    'explanation' => '<p>PRIVATE-FEEDBACK-FIXTURE</p>']],
            ];
        }
        public function escape(string $value): string {
            return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        }
        public function render(): string {
            ob_start();
            try {
                require dirname(__DIR__) . '/html/com_jlms/quiz/default.php';
                return (string) ob_get_contents();
            } finally { ob_end_clean(); }
        }
    }
    foreach ([
        ['open', true, false], ['open', false, false], [null, true, false],
        ['submitted', false, false], ['submitted', true, true],
    ] as [$state, $feedback, $expected]) {
        $html = (new QuizFixture($state, $feedback))->render();
        foreach (['PRIVATE-FEEDBACK-FIXTURE', 'jlms-quiz-question__feedback',
            'op-jdlearn-quiz-answer--correct'] as $marker) {
            if (str_contains($html, $marker) !== $expected) {
                throw new \RuntimeException('Unexpected review rendering: ' . ($state ?? 'no attempt') . ' / ' . $marker);
            }
        }
    }
    echo "Quiz review visibility regression passed.\n";
}
