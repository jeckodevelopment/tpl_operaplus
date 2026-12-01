<?php

declare(strict_types=1);

\defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
$i = $this->item;
$attempt = $i['attempt'];
$open = $attempt && $attempt['state'] === 'open';
$reviewFeedbackAvailable = $attempt && !$open && $i['feedback_available'];
$rulesLabel = Text::_('COM_JLMS_QUIZ_RULES') . ': ' . (int) $i['question_count']
    . ' · ' . Text::_('COM_JLMS_QUIZ_THRESHOLD') . ' '
    . $this->escape((string) ($i['threshold'] / 100)) . '% · '
    . Text::_('COM_JLMS_QUIZ_RUNTIME_TIME');
$attemptQuota = $i['remaining_attempts'] === null
    ? Text::_('COM_JLMS_QUIZ_UNLIMITED')
    : (int) ($i['used_attempts'] + $i['remaining_attempts']);
$attemptSummary = Text::_('COM_JLMS_QUIZ_ATTEMPTS') . ': '
    . (int) $i['used_attempts'] . ' / ' . $attemptQuota;
$feedbackLabel = Text::_(match ($i['feedback_policy']) {
    'never' => 'COM_JLMS_QUIZ_FEEDBACK_NEVER',
    'after_submit' => 'COM_JLMS_QUIZ_FEEDBACK_PRACTICE',
    default => 'COM_JLMS_QUIZ_FEEDBACK_DEFAULT',
});
$availabilitySummary = Text::_('COM_JLMS_QUIZ_NEXT') . ': '
    . $this->escape(gmdate('Y-m-d H:i:s', $i['next_attempt_at'])) . ' UTC · '
    . Text::_('COM_JLMS_QUIZ_FEEDBACK') . ': ' . $feedbackLabel;
$timeAllowanceSummary = Text::_('COM_JLMS_QUIZ_TIME_EXTRA') . ': '
    . (int) $i['extra_time_seconds'] . ' s · '
    . Text::_('COM_JLMS_QUIZ_TIME_NEXT') . ': '
    . (int) $i['next_time_seconds'] . ' s';
$windowEndSummary = '';
if (!$open && $i['start_window_close_at'] !== null) {
    $windowEndSummary = Text::_('COM_JLMS_QUIZ_WINDOW_END') . ': '
        . $this->escape(gmdate('Y-m-d H:i:s', (int) $i['start_window_close_at'])) . ' UTC';
}
$attemptResultSummary = '';
if ($attempt && !$open) {
    $attemptResultKey = $attempt['state'] === 'invalidated'
        ? 'COM_JLMS_QUIZ_CANCELLED'
        : ($attempt['passed'] ? 'COM_JLMS_QUIZ_PASSED' : 'COM_JLMS_QUIZ_FAILED');
    $attemptResultSummary = Text::_($attemptResultKey) . ': '
        . ($attempt['score_points'] === null ? '—' : (int) $attempt['score_points'])
        . '/' . (int) $attempt['max_points'];
}
$insufficientWindowSummary = !empty($i['start_window_insufficient'])
    ? Text::sprintf(
        'COM_JLMS_QUIZ_WINDOW_INSUFFICIENT',
        (int) $i['next_time_seconds'],
        (int) $i['remaining_window_seconds']
    )
    : '';
$bestScoreSummary = $i['best']
    ? Text::_('COM_JLMS_QUIZ_BEST') . ': '
        . (int) $i['best']['score_points'] . '/' . (int) $i['best']['max_points']
    : '';
require_once dirname(__DIR__) . '/routing.php';
?>
<section id="jlms-quiz" class="jlms-quiz op-jdlearn-page op-jdlearn-page--quiz" data-enrollment-id="<?= (int)$i['enrollment_id'] ?>">
 <header id="jlms-quiz-header">
  <h1><?= $this->escape($i['title']) ?></h1>
  <?php if ($open) : ?>
   <span class="jlms-quiz-state"><?= Text::_('TPL_OPERAPLUS_QUIZ_ATTEMPT_OPEN') ?></span>
  <?php endif; ?>
 </header>
 <div id="jlms-quiz-layout"><aside id="jlms-quiz-sidebar">
 <section id="jlms-quiz-timing">
  <p class="jlms-quiz-timing__label"><?= Text::_('TPL_OPERAPLUS_QUIZ_REMAINING_TIME') ?></p>
  <p id="jlms-quiz-timer" role="timer" aria-live="off"></p>
  <p id="jlms-quiz-availability"><?= $availabilitySummary ?></p>
  <p id="jlms-quiz-time-allowance"><?= $timeAllowanceSummary ?></p>
  <p id="jlms-quiz-extension"
    role="status"
    aria-live="polite"><?= Text::_('COM_JLMS_QUIZ_EXTEND_NOTICE') ?>: <?= (int) $i['extension_seconds'] ?></p>
  <?php if (!$open && $i['start_window_close_at'] !== null) :
      ?><p id="jlms-quiz-window-end"><?= $windowEndSummary ?></p><?php
  endif; ?>
  <p id="jlms-quiz-warning" role="alert" aria-live="assertive"></p>
  <p id="jlms-quiz-status" role="status" aria-live="polite"></p>
  <noscript><p><?= Text::_('COM_JLMS_QUIZ_JS_REQUIRED') ?></p></noscript>
 </section>
 <section id="jlms-quiz-rules">
  <p><?= $rulesLabel ?> <span id="jlms-quiz-duration"><?= (int)$i['time_seconds'] ?></span> s</p>
  <p><?= $attemptSummary ?></p>
  <p><?= Text::_('COM_JLMS_QUIZ_SAVE_NOTICE') ?></p>
 </section>
 <?php if ($attempt && !$open) : ?>
 <section id="jlms-quiz-result"><h2><?= Text::_('COM_JLMS_QUIZ_RESULT') ?></h2>
  <p><?= $attemptResultSummary ?></p>
  <?php if ($attempt['state'] === 'invalidated') :
      ?><p id="jlms-quiz-invalidated"><?= Text::_('COM_JLMS_QUIZ_CANCELLED_NOTICE') ?></p><?php
  endif; ?>
  <?php if (!$i['feedback_available']) :
      ?><p><?= Text::_('COM_JLMS_QUIZ_FEEDBACK_LOCKED') ?></p><?php
  endif; ?>
 </section>
 <?php endif; ?>
 </aside><div id="jlms-quiz-main">
 <form id="jlms-quiz-form">
 <div id="jlms-quiz-questions">
 <?php foreach ($i['questions'] as $index => $q) : ?>
 <fieldset id="jlms-quiz-question-<?= (int)$q['id'] ?>"
    class="jlms-quiz-question"
    data-question-id="<?= (int)$q['id'] ?>"<?= $open ? '' : ' disabled' ?>>
  <legend><?= Text::_('COM_JLMS_QUIZ_QUESTION') ?> <?= (int)($index + 1) ?> (<?= (int)$q['max_points'] ?>)</legend>
  <div class="jlms-quiz-question__prompt"><?= $q['prompt'] /* Sanitised core HTML at attempt creation. */ ?></div>
        <?php foreach ($q['options'] as $o) :
            $control = 'jlms-quiz-option-' . (int)$q['id'] . '-' . $o['id'];
            $selectedOptionIds = array_map('strval', $q['selected'] ?? []);
            $correctOptionIds = $reviewFeedbackAvailable ? array_map('strval', $q['correct'] ?? []) : [];
            $optionId = (string) $o['id'];
            $optionIsSelected = in_array($optionId, $selectedOptionIds, true);
            $optionFeedbackClass = $reviewFeedbackAvailable && $optionIsSelected
                ? (in_array($optionId, $correctOptionIds, true)
                    ? ' op-jdlearn-quiz-answer--correct alert alert-success'
                    : ' op-jdlearn-quiz-answer--incorrect alert alert-danger')
                : ''; ?>
  <div class="jlms-quiz-question__option<?= $optionFeedbackClass ?>"><input id="<?= $this->escape($control) ?>"
  type="<?= $q['kind'] === 'multiple' ? 'checkbox' : 'radio' ?>" name="answer_<?= (int)$q['id'] ?>[]"
  value="<?= $this->escape($o['id']) ?>"<?= in_array($o['id'], $q['selected'], true) ? ' checked' : '' ?>><label
  for="<?= $this->escape($control) ?>"><?= $this->escape($o['label']) ?></label></div>
        <?php endforeach; ?>
        <?php if ($open) :
            ?><button type="button"
    class="btn btn-link jlms-quiz-clear"><?= Text::_('COM_JLMS_QUIZ_CLEAR') ?></button><?php
        endif; ?>
        <?php if ($i['feedback_available']) :
            ?><div class="jlms-quiz-question__feedback">
<p><?= Text::_('COM_JLMS_QUIZ_CORRECT') ?>: <?php $correctLabels = [];
foreach ($q['options'] as $o) {
    if (in_array($o['id'], $q['correct'], true)) {
        $correctLabels[] = $o['label'];
    }
}
echo $this->escape(implode(', ', $correctLabels)); ?></p><?= $q['explanation'] /* Sanitised core HTML. */ ?></div><?php
        endif; ?>
 </fieldset>
 <?php endforeach; ?>
 </div>
 <div id="jlms-quiz-actions">
 <?php if ($open) :
        ?><button id="jlms-quiz-save"
    class="btn btn-secondary"
    type="button"><?= Text::_('COM_JLMS_QUIZ_SAVE') ?></button><button id="jlms-quiz-submit"
    class="btn btn-primary"
    type="submit"><?= Text::_('COM_JLMS_QUIZ_SUBMIT') ?></button>
 <?php elseif ($i['can_start']) :
        ?><button id="jlms-quiz-start"
    class="btn btn-primary"
    type="button"><?= Text::_('COM_JLMS_QUIZ_START') ?></button>
 <?php elseif (!empty($i['start_window_insufficient'])) : ?>
 <p id="jlms-quiz-window-insufficient"
 role="status"><?= $insufficientWindowSummary ?></p>
 <?php else :
        ?><p><?= Text::_('COM_JLMS_QUIZ_UNAVAILABLE') ?></p><?php
 endif; ?>
 <?php if ($i['active_attempt_id'] && (!$attempt || $i['active_attempt_id'] !== $attempt['id'])) :
        ?><a href="<?= opJdlearnRoute('index.php?option=com_jlms&view=quiz&id=' . (int)$i['enrollment_id'] .
    '&lesson_id=' . (int)$i['lesson_id'] . '&attempt_id=' .
    (int)$i['active_attempt_id']) ?>"><?= Text::_('COM_JLMS_QUIZ_RESUME') ?></a><?php
 endif; ?>
 </div></form>

 </div></div>
 <?php if (!empty($i['history']) || !empty($i['best'])) : ?>
 <section id="jlms-quiz-history"><h2><?= Text::_('COM_JLMS_QUIZ_HISTORY') ?></h2>
 <?php if ($i['best']) :
        ?><p><?= $bestScoreSummary ?></p><?php
 endif; ?>
 <ol><?php foreach ($i['history'] as $entry) :
        $historyAttemptLabel = Text::_('COM_JLMS_QUIZ_ATTEMPT');
        $entryIsInvalidated = $entry['status'] === 'invalidated';
        $historyEntryLabel = $historyAttemptLabel . ' ' . (int) $entry['attempt_no'];
        $historyEntryUrl = opJdlearnRoute(
            'index.php?option=com_jlms&view=quiz&id=' . (int)$i['enrollment_id']
                . '&lesson_id=' . (int)$i['lesson_id'] . '&attempt_id=' . (int)$entry['id']
        );
        ?><li><a href="<?= $historyEntryUrl ?>"><?= $historyEntryLabel ?></a><?php if ($entryIsInvalidated) :
    ?> · <?= Text::_('COM_JLMS_QUIZ_CANCELLED') ?><?php
        endif; ?></li><?php
     endforeach; ?></ol></section>
 <?php endif; ?>
 <a id="jlms-quiz-back"
 href="<?= opJdlearnRoute('index.php?option=com_jlms&view=classroom&id=' . (int)$i['enrollment_id'] .
    '&lesson_id=' . (int)$i['lesson_id']) ?>"><?= Text::_('COM_JLMS_QUIZ_CLASSROOM') ?></a>
</section>
