<?php

declare(strict_types=1);

\defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Uri\Uri;
use Joomla\Database\DatabaseInterface;
use Jlms\Component\Jlms\Administrator\Application\CourseArtwork;
require_once dirname(__DIR__) . '/routing.php';
$item = $this->item;
$selected = $item['lesson'];

$classroomTeachers = $item['teachers'] ?? [];
$classroomTeacherIds = array_values(array_unique(array_filter(
    array_map(static fn(array $teacher): int => (int) ($teacher['id'] ?? 0), $classroomTeachers),
    static fn(int $id): bool => $id > 0
)));
$contactTeacherImages = [];
if ($classroomTeacherIds) {
    $db = Factory::getContainer()->get(DatabaseInterface::class);
    $app = Factory::getApplication();
    $viewLevels = array_map('intval', $app->getIdentity()->getAuthorisedViewLevels());
    if ($viewLevels) {
        $language = $app->getLanguage()->getTag();
        $levelList = implode(',', $viewLevels);
        $contactQuery = $db->createQuery()
            ->select('t.id AS teacher_id, c.image')
            ->from('#__jlms_teachers AS t')
            ->innerJoin('#__contact_details AS c ON c.user_id = t.user_id')
            ->innerJoin('#__categories AS cat ON cat.id = c.catid')
            ->whereIn('t.id', $classroomTeacherIds)
            ->where('t.user_id > 0')
            ->where('t.state = 1')
            ->where('c.published = 1')
            ->where('c.access IN (' . $levelList . ')')
            ->where('cat.published = 1')
            ->where("cat.extension = 'com_contact'")
            ->where(
                'NOT EXISTS (SELECT 1 FROM #__categories AS ancestor WHERE ' .
                'ancestor.lft <= cat.lft AND ancestor.rgt >= cat.rgt AND ancestor.level > 0 AND ' .
                '(ancestor.published <> 1 OR ancestor.access NOT IN (' . $levelList . ')))'
            )
            ->where("(c.language = '*' OR c.language = :contactLanguage)")
            ->bind(':contactLanguage', $language)
            ->where(
                "NOT EXISTS (SELECT 1 FROM #__categories AS ancestor WHERE " .
                "ancestor.lft <= cat.lft AND ancestor.rgt >= cat.rgt AND ancestor.level > 0 AND " .
                "ancestor.language <> '*' AND ancestor.language <> :contactCategoryLanguage)"
            )
            ->bind(':contactCategoryLanguage', $language)
            ->order('t.id, c.id');
        foreach ($db->setQuery($contactQuery, 0, 500)->loadObjectList() as $contact) {
            $teacherId = (int) $contact->teacher_id;
            if (isset($contactTeacherImages[$teacherId]) || trim((string) $contact->image) === '') {
                continue;
            }
            try {
                $contactTeacherImages[$teacherId] = CourseArtwork::path((string) $contact->image);
            } catch (\InvalidArgumentException) {
                // Invalid contact media falls back to the JD Learn teacher profile image.
            }
        }
    }
}

$completionRule = (string) ($selected->completion_rule
    ?? ((string) ($selected->kind ?? '') === 'video' ? 'video_coverage' : 'manual'));
$materialRegions = [
    'lesson' => 'jlms-lesson-resources',
    'course' => 'jlms-classroom-course-materials',
];
$inlineMimeTypes = ['application/pdf', 'image/jpeg', 'image/png', 'image/webp'];
$orderedLessons = array_values($item['outline']);
$previousLesson = null;
$nextLesson = null;
$selectedLessonNumber = 0;
// Navigation is strictly editorial and does not mutate learning progress.
// Adjacent locked lessons remain visible but are not linked.
foreach ($orderedLessons as $position => $outlineLesson) {
    if ((int) $outlineLesson->id !== (int) $selected->id) {
        continue;
    }
    $previousLesson = $orderedLessons[$position - 1] ?? null;
    $nextLesson = $orderedLessons[$position + 1] ?? null;
    $selectedLessonNumber = $position + 1;
    break;
}
$moduleLessonCounts = [];
$totalLessonCount = count($item['outline']);
$completedLessonCount = 0;
foreach ($item['outline'] as $outlineEntry) {
    if ($outlineEntry->state === 'completed') {
        $completedLessonCount++;
    }
    $moduleId = (int) $outlineEntry->module_id;
    $moduleLessonCounts[$moduleId] = ($moduleLessonCounts[$moduleId] ?? 0) + 1;
}
$currentModule = 0;
$moduleNumber = 0;
$selectedModule = 0;
foreach ($item['outline'] as $entry) {
    if ((int) $entry->id === (int) $selected->id) {
        $selectedModule = (int) $entry->module_id;
        break;
    }
}
?>
<section id="jlms-classroom" class="jlms-classroom op-jdlearn-page op-jdlearn-page--classroom" data-enrollment-id="<?= (int) $item['enrollment_id'] ?>">
 <header id="jlms-classroom-header">
  <div class="jlms-classroom-header__heading">
   <div class="jlms-classroom-header__title-row">
    <h1><?= $this->escape($item['title']) ?></h1>
    <span aria-hidden="true">/</span>
    <p id="jlms-classroom-lesson-position"><?=
        Text::sprintf(
            'TPL_OPERAPLUS_CLASSROOM_LESSON_POSITION',
            $selectedLessonNumber,
            count($orderedLessons)
        ) ?></p>
   </div>

  </div>
  <?php if ($item['progress_applicable']) : ?>
   <section id="jlms-learning-progress" aria-label="<?= Text::_('COM_JLMS_LEARNING_PROGRESS') ?>">
    <label for="jlms-progress-meter"><?= Text::_('TPL_OPERAPLUS_CLASSROOM_PROGRESS_LABEL') ?></label>
    <progress id="jlms-progress-meter"
      max="100"
      value="<?= (int) $item['percent'] ?>"><?= (int) $item['percent'] ?>%</progress>
    <strong id="jlms-progress-percent"><?= (int) $item['percent'] ?>%</strong>
    <?php if ($item['completed_at']) :
        ?><p id="jlms-course-completed" role="status"><?= Text::_('COM_JLMS_LEARNING_COMPLETED') ?></p><?php
    endif; ?>
   </section>
  <?php else : ?>
   <p id="jlms-consultation-mode" role="status"><?= Text::_('COM_JLMS_CONSULTATION_MODE_NOTICE') ?></p>
  <?php endif; ?>
 </header>
 <div id="jlms-classroom-layout" class="jlms-classroom-layout">
 <aside id="jlms-classroom-syllabus" class="jlms-classroom-syllabus">
  <header class="jlms-classroom-syllabus__header">
   <h2><?= Text::_('TPL_OPERAPLUS_CLASSROOM_SYLLABUS_TITLE') ?></h2>
   <button id="jlms-classroom-outline-toggle"
     class="jlms-classroom-outline-toggle"
     type="button"
     aria-controls="jlms-classroom-outline"
     aria-expanded="true"
     data-show-label="<?= $this->escape(Text::_('COM_JLMS_SHOW_CURRICULUM')) ?>"
     data-hide-label="<?= $this->escape(Text::_('COM_JLMS_HIDE_CURRICULUM')) ?>" hidden><?=
          Text::_('COM_JLMS_SHOW_CURRICULUM') ?></button>
  </header>
 <nav id="jlms-classroom-outline" aria-label="<?= Text::_('COM_JLMS_CURRICULUM') ?>">
  <p class="jlms-classroom-syllabus__summary"><?=
        Text::sprintf(
            $totalLessonCount === 1
                ? 'TPL_OPERAPLUS_CLASSROOM_PROGRESS_SUMMARY_ONE'
                : 'TPL_OPERAPLUS_CLASSROOM_PROGRESS_SUMMARY_MANY',
            $completedLessonCount,
            $totalLessonCount
        ) ?></p>
 <?php foreach ($item['outline'] as $entry) :
        $entryIsCurrent = (int) $selected->id === (int) $entry->id;
        $entryStatusIsNotice = in_array($entry->schedule_state, ['upcoming', 'awaiting_start', 'closed'], true)
            || !empty($entry->prerequisite_blocked);
        ?>
        <?php if ((int) $entry->module_id !== $currentModule) : ?>
            <?php if ($currentModule) :
                ?></ol></details><?php
            endif;
            $currentModule = (int) $entry->module_id;
            $moduleNumber++; ?>
   <details id="jlms-classroom-module-<?= $currentModule ?>"
     class="jlms-classroom-module"<?= $selectedModule === $currentModule ? ' open' : '' ?>>
       <summary class="jlms-classroom-module__summary">
        <span class="jlms-classroom-module__number"><?= $moduleNumber ?>.</span>
        <span class="jlms-classroom-module__title"><?= $this->escape($entry->module_title) ?></span>
        <?php $moduleLessonCount = (int) ($moduleLessonCounts[$currentModule] ?? 0); ?>
        <small><?= $moduleLessonCount === 1
            ? Text::_('TPL_OPERAPLUS_CLASSROOM_LESSON_COUNT_ONE')
            : Text::sprintf('TPL_OPERAPLUS_CLASSROOM_LESSON_COUNT_MANY', $moduleLessonCount) ?></small>
       </summary><ol>
        <?php endif; ?>
  <li id="jlms-classroom-lesson-<?= (int) $entry->id ?>"
    class="jlms-classroom-lesson<?= $entryIsCurrent ? ' jlms-classroom-lesson--current' : '' ?>">
   <span class="jlms-classroom-lesson__status<?= $entryStatusIsNotice ? ' jlms-classroom-lesson__status--notice' : '' ?><?=
        $entry->state === 'completed' ? ' jlms-classroom-lesson__status--completed' : '' ?><?= 
        $entryIsCurrent ? ' jlms-classroom-lesson__status--current' : '' ?><?= 
        $entry->state === 'started' && !$entryIsCurrent ? ' jlms-classroom-lesson__status--started' : '' ?>"<?=
        !$entryStatusIsNotice && ($entryIsCurrent || $entry->state === 'completed' || $entry->state === 'started')
            ? ' role="img" aria-label="' . $this->escape(Text::_(
                $entry->state === 'completed' && !$entryIsCurrent
                    ? 'COM_JLMS_LESSON_COMPLETED'
                    : 'COM_JLMS_LESSON_IN_PROGRESS'
            )) . '"'
            : '' ?>>
    <?php if ($entryStatusIsNotice) :
        if ($entry->schedule_state === 'upcoming') :
            ?><?= Text::sprintf('COM_JLMS_LESSON_UPCOMING', $this->escape($entry->schedule_available_at)) ?><?php
        elseif ($entry->schedule_state === 'awaiting_start') :
            ?><?= Text::sprintf('COM_JLMS_LESSON_AWAITING_START', (int) $entry->schedule_after_days) ?><?php
        elseif ($entry->schedule_state === 'closed') :
            ?><?= Text::_('COM_JLMS_LESSON_CLOSED') ?><?php
        else :
            ?><?= Text::_('COM_JLMS_PREREQUISITES_INCOMPLETE') ?><?php
        endif;
    elseif (!$entryIsCurrent && $entry->state !== 'completed' && $entry->state !== 'started') : ?>
     <span aria-hidden="true">○</span>
    <?php endif; ?>
   </span>
   <a href="<?= opJdlearnRoute('index.php?option=com_jlms&view=classroom&id=' . (int) $item['enrollment_id'] .
    '&lesson_id=' . (int) $entry->id) ?>"<?=
        $entryIsCurrent ? ' aria-current="page"' : '' ?>><?=
        $this->escape($entry->title) ?></a>
   <?php if ($entryIsCurrent && $entry->state === 'completed' && !$entryStatusIsNotice) : ?>
    <span class="jlms-classroom-lesson__completion" role="img"
      aria-label="<?= $this->escape(Text::_('COM_JLMS_LESSON_COMPLETED')) ?>">✓</span>
   <?php endif; ?>
  </li>
 <?php endforeach; ?>
 <?php if ($currentModule) :
        ?></ol></details><?php
 endif; ?>
 </nav>
 </aside>
 <article id="jlms-lesson-content"
    class="jlms-lesson-content">
      <?php if ($selected->kind === 'video' && empty($selected->schedule_blocked) && empty($selected->prerequisite_blocked)) : ?>
  <section id="jlms-video-region" aria-labelledby="jlms-lesson-title">
            <?php if (!empty($item['video_alternative'])) : ?>
   <aside id="jlms-video-alternative" class="alert alert-info">
    <p><?= Text::_('COM_JLMS_VIDEO_ALTERNATIVE_AVAILABLE') ?></p>
    <a class="btn btn-outline-primary" href="<?= opJdlearnRoute('index.php?option=com_jlms&view=classroom&id=' .
        (int) $item['enrollment_id'] . '&lesson_id=' . (int) $item['video_alternative']['id']) ?>"><?=
        $this->escape($item['video_alternative']['title']) ?></a>
    <p class="small"><?= Text::_('COM_JLMS_VIDEO_ALTERNATIVE_NO_CREDIT') ?></p>
   </aside>
            <?php endif; ?>
   <p id="jlms-player-status" role="status" aria-live="polite"></p>
   <div id="jlms-player" class="jlms-player" data-title="<?= $this->escape($selected->title) ?>"></div>
            <?php if ($selected->provider_key === 'youtube' && $completionRule === 'video_coverage') : ?>
                <?php $nextVideoLessonAvailable = $nextLesson !== null
                    && $nextLesson->schedule_state === 'available'
                    && empty($nextLesson->prerequisite_blocked); ?>
    <div id="jlms-youtube-finish" class="jlms-youtube-finish" role="status" aria-live="polite" hidden>
     <p class="jlms-youtube-finish__message"><?= Text::_('COM_JLMS_VIDEO_COMPLETED') ?></p>
                <?php if ($nextVideoLessonAvailable) : ?>
      <a class="btn btn-primary jlms-youtube-finish__next"
        href="<?= opJdlearnRoute('index.php?option=com_jlms&view=classroom&id=' .
        (int) $item['enrollment_id'] . '&lesson_id=' . (int) $nextLesson->id) ?>"><?=
             Text::_('COM_JLMS_NEXT_LESSON') ?>: <?=
             $this->escape($nextLesson->title) ?></a>
                <?php endif; ?>
    </div>
            <?php endif; ?>
            <?php if (!empty($selected->video_transcript)) :
                ?><details id="jlms-video-transcript">
                  <summary><?= Text::_('COM_JLMS_LESSON_TRANSCRIPT') ?></summary>
                  <div class="jlms-lesson-transcript__content"><?= $selected->video_transcript ?></div>
                  </details><?php
            endif; ?>

   <div id="jlms-video-speed-control" hidden>
    <label for="jlms-video-speed"><?= Text::_('COM_JLMS_VIDEO_SPEED') ?></label>
    <select id="jlms-video-speed" aria-label="<?= $this->escape(Text::_('COM_JLMS_VIDEO_SPEED')) ?>">
            <?php foreach ([0.5, 0.75, 1, 1.25, 1.5, 1.75, 2] as $speed) : ?>
      <option value="<?= $speed ?>"<?= $speed === 1 ? ' selected' : '' ?>><?= $speed ?>×</option>
            <?php endforeach; ?>
    </select>
   </div>
   <div id="jlms-video-language-control" hidden>
    <label for="jlms-video-language"><?= Text::_('COM_JLMS_VIDEO_CAPTIONS_LANGUAGE') ?></label>
    <select id="jlms-video-language"
    aria-label="<?= $this->escape(Text::_('COM_JLMS_VIDEO_CAPTIONS_LANGUAGE')) ?>"></select>
   </div>
  </section>
      <?php endif; ?>
  <h2 id="jlms-lesson-title"><?= $this->escape($selected->title) ?></h2>
   <?php if ($classroomTeachers) : ?>
    <div class="jlms-lesson-content__teachers">
     <?php foreach ($classroomTeachers as $teacher) :
         $teacherImage = $contactTeacherImages[(int) $teacher['id']] ?? '';
         if ($teacherImage === '' && trim((string) ($teacher['image'] ?? '')) !== '') {
             try {
                 $teacherImage = CourseArtwork::path((string) $teacher['image']);
             } catch (\InvalidArgumentException) {
                 $teacherImage = '';
             }
         } ?>
     <a class="jlms-classroom-teacher" href="<?= opJdlearnRoute('index.php?option=com_jlms&view=teacher&id=' . (int) $teacher['id']) ?>">
      <?php if ($teacherImage !== '') : ?>
       <img src="<?= $this->escape(Uri::root() . implode('/', array_map('rawurlencode', explode('/', $teacherImage)))) ?>"
         alt="" loading="lazy" decoding="async">
      <?php endif; ?>
      <span><?= $this->escape($teacher['title']) ?></span>
     </a>
     <?php endforeach; ?>
    </div>
   <?php endif; ?>
  <p id="jlms-lesson-progress-status" role="status" aria-live="polite"></p>
  <?php if (!empty($selected->schedule_blocked)) : ?>
  <div id="jlms-lesson-schedule-notice" class="alert alert-info" role="status">
        <?php if ($selected->schedule_state === 'upcoming') :
            ?><p><?=
    Text::sprintf('COM_JLMS_LESSON_UPCOMING', $this->escape($selected->schedule_available_at)) ?></p><?php
        elseif ($selected->schedule_state === 'awaiting_start') :
            ?><p><?= Text::sprintf('COM_JLMS_LESSON_AWAITING_START', (int) $selected->schedule_after_days) ?></p><?php
        else :
            ?><p><?= Text::_('COM_JLMS_LESSON_CLOSED') ?></p><?php
        endif; ?>
  </div>
  <?php elseif (!empty($selected->prerequisite_blocked)) : ?>
  <div id="jlms-lesson-prerequisite-notice" class="alert alert-info" role="status">
   <p><?= Text::_('COM_JLMS_PREREQUISITES_INCOMPLETE') ?></p>
   <a href="<?= opJdlearnRoute('index.php?option=com_jlms&view=classroom&id=' . (int) $item['enrollment_id'] .
    '&lesson_id=' . (int) $selected->blocked_by_id) ?>"><?=
        $this->escape($selected->blocked_by_title) ?></a>
  </div>
  <?php else : ?>
  <div id="jlms-lesson-body"><?= $selected->body /* HTML cleaned by the server-side core InputFilter. */ ?></div>
      <?php if (!empty($selected->custom_fields)) :
            ?><dl id="jlms-lesson-custom-fields" class="jlms-custom-fields">
            <?php foreach ($selected->custom_fields as $field) :
                if (!$field['values']) {
                    continue;
                } ?>
    <dt><?= $this->escape($field['label']) ?></dt>
    <dd><?= ($field['type'] ?? '') === 'editor'
        ? implode('', $field['values'])
        : $this->escape(implode(', ', $field['values'])) ?></dd>
            <?php endforeach; ?>
  </dl>
      <?php endif; ?>
            <?php if ($selected->kind === 'video' && $item['progress_applicable'] && $completionRule === 'manual') : ?>
   <form id="jlms-complete-form" method="post" action="<?= opJdlearnRoute('index.php?option=com_jlms') ?>">
    <input type="hidden" name="task" value="lesson.complete">
    <input type="hidden" name="jform[enrollment_id]" value="<?= (int) $item['enrollment_id'] ?>">
    <input type="hidden" name="jform[lesson_id]" value="<?= (int) $selected->id ?>">
    <input type="hidden" name="jform[idempotency_key]" value="<?= $this->escape($this->mutationKey) ?>">
                <?= HTMLHelper::_('form.token') ?>
    <button class="btn btn-primary" type="submit"><?= Text::_('COM_JLMS_MARK_COMPLETE') ?></button>
   </form>
            <?php endif; ?>
      <?php if ($selected->kind === 'audio' && !empty($selected->audio_attachment)) : ?>
  <section id="jlms-audio-region" aria-labelledby="jlms-lesson-title">
   <audio id="jlms-audio-player" controls preload="metadata"
    data-resume-ms="<?= (int) ($selected->resume_ms ?? 0) ?>"
    aria-label="<?= $this->escape($selected->title) ?>">
    <source src="<?= opJdlearnRoute('index.php?option=com_jlms&task=attachment.audio&format=raw&id=' .
    (int) $selected->audio_attachment['id'] . '&lesson_id=' . (int) $selected->id . '&enrollment_id=' .
    (int) $item['enrollment_id']) ?>"
      type="<?= $this->escape($selected->audio_attachment['mime']) ?>">
   </audio>
   <p id="jlms-audio-progress-status" role="status" aria-live="polite"></p>
          <?php if (!empty($selected->audio_transcript)) :
                ?><details id="jlms-audio-transcript">
                  <summary><?= Text::_('COM_JLMS_AUDIO_TRANSCRIPT') ?></summary>
                  <div class="jlms-audio-transcript__content"><?= $selected->audio_transcript ?></div>
                  </details><?php
          endif; ?>
          <?php if ($item['progress_applicable']) :
                ?><form id="jlms-complete-form" method="post" action="<?= opJdlearnRoute('index.php?option=com_jlms') ?>">
    <input type="hidden" name="task" value="lesson.complete">
    <input type="hidden" name="jform[enrollment_id]" value="<?= (int) $item['enrollment_id'] ?>">
    <input type="hidden" name="jform[lesson_id]" value="<?= (int) $selected->id ?>">
    <input type="hidden" name="jform[idempotency_key]" value="<?= $this->escape($this->mutationKey) ?>">
                <?= HTMLHelper::_('form.token') ?><button class="btn btn-primary"
                  type="submit"><?= Text::_('COM_JLMS_MARK_COMPLETE') ?></button>
   </form>
          <?php endif; ?>
  </section>
      <?php elseif ($selected->kind === 'quiz') : ?>
  <a id="jlms-lesson-quiz" class="btn btn-primary"
    href="<?= opJdlearnRoute('index.php?option=com_jlms&view=quiz&id=' . (int)$item['enrollment_id'] .
    '&lesson_id=' . (int)$selected->id) ?>"><?=
         Text::_('COM_JLMS_QUIZ_OPEN') ?></a>
      <?php else : ?>
          <?php if ($item['progress_applicable']) :
                ?><form id="jlms-complete-form" method="post" action="<?= opJdlearnRoute('index.php?option=com_jlms') ?>">
   <input type="hidden" name="task" value="lesson.complete">
   <input type="hidden" name="jform[enrollment_id]" value="<?= (int) $item['enrollment_id'] ?>">
   <input type="hidden" name="jform[lesson_id]" value="<?= (int) $selected->id ?>">
   <input type="hidden" name="jform[idempotency_key]" value="<?= $this->escape($this->mutationKey) ?>">
                <?= HTMLHelper::_('form.token') ?><button class="btn btn-primary"
                  type="submit"><?= Text::_('COM_JLMS_MARK_COMPLETE') ?></button>
  </form>
          <?php endif; ?>
      <?php endif; ?>
 <div id="jlms-material-groups">
      <?php foreach ($materialRegions as $scope => $region) :
            $files = $this->materials[$scope]; ?>
 <section id="<?= $region ?>"
   class="jlms-material-list">
     <h3><?= Text::_($scope === 'course' ? 'COM_JLMS_COURSE_MATERIALS' : 'COM_JLMS_LESSON_MATERIALS') ?></h3>
            <?php foreach ($files['items'] as $file) :
                $materialByteSize = max(0, (int) $file->byte_size);
                $materialSizeLabel = $materialByteSize >= 1048576
                    ? number_format($materialByteSize / 1048576, 1) . ' MiB'
                    : number_format($materialByteSize / 1024, 0) . ' KiB';
                $materialTypeLabel = strtoupper(pathinfo((string) ($file->original_name ?? ''), PATHINFO_EXTENSION));
                if ($materialTypeLabel === '') {
                    $materialTypeLabel = strtoupper(substr(strrchr((string) $file->mime_type, '/') ?: '', 1));
                } ?>
  <article id="jlms-material-<?= (int) $file->id ?>" class="jlms-material jlms-material--compact">
   <div class="jlms-material__content">
    <h4 class="jlms-material__title"><?= $this->escape($file->title) ?></h4>
                <?php if (trim((string) ($file->description ?? '')) !== '') : ?>
    <p class="jlms-material__description"><?= $this->escape($file->description) ?></p>
                <?php endif; ?>
    <p class="jlms-material__meta"><?=
        $this->escape($materialTypeLabel) ?> · <?= $this->escape($materialSizeLabel) ?></p>
   </div>
   <div class="jlms-material__actions">
                <?php if (in_array($file->mime_type, $inlineMimeTypes, true)) : ?>
                    <?php $inlineUrl = 'index.php?option=com_jlms&task=attachment.inline&format=raw&id='
                        . (int) $file->id . '&enrollment_id=' . (int) $item['enrollment_id']; ?>
    <a class="jlms-material__preview"
    target="_blank"
    rel="noopener"
    href="<?= opJdlearnRoute($inlineUrl) ?>"><?= Text::_('COM_JLMS_VIEW_INLINE') ?></a>
                <?php endif; ?>
    <a class="jlms-material__action"
     href="<?= opJdlearnRoute('index.php?option=com_jlms&task=attachment.download&format=raw&id=' .
        (int) $file->id . '&enrollment_id=' . (int) $item['enrollment_id']) ?>"><?=
          Text::_('COM_JLMS_DOWNLOAD') ?></a>
   </div>
  </article>
            <?php endforeach; ?>
            <?php if (!$files['items']) :
                ?><p><?= Text::_('COM_JLMS_NO_MATERIALS') ?></p><?php
            endif; ?>
            <?php $materialsBase = 'index.php?option=com_jlms&view=classroom&id='
                . (int) $item['enrollment_id'] . '&lesson_id=' . (int) $selected->id
                . '&' . $scope . '_material_page='; ?>
 <nav aria-label="<?= Text::_('COM_JLMS_PAGINATION') ?>">
            <?php if ($files['page'] > 0) :
                ?><a href="<?= opJdlearnRoute($materialsBase . ($files['page'] - 1)) ?>"><?= Text::_('JPREV') ?></a><?php
            endif; ?>
            <?php if (($files['page'] + 1) * 20 < $files['total']) :
                ?><a href="<?= opJdlearnRoute($materialsBase . ($files['page'] + 1)) ?>"><?= Text::_('JNEXT') ?></a><?php
            endif; ?>
 </nav></section>
      <?php endforeach; ?></div>
  <?php endif; ?>
  <nav id="jlms-lesson-navigation"
    class="jlms-lesson-navigation"
    aria-label="<?= $this->escape(Text::_('COM_JLMS_LESSON_NAVIGATION')) ?>">
   <?php foreach (['previous' => $previousLesson, 'next' => $nextLesson] as $direction => $adjacent) : ?>
    <div class="jlms-lesson-navigation__item jlms-lesson-navigation__item--<?= $direction ?>">
        <?php if ($adjacent !== null) :
            $label = Text::_($direction === 'previous' ? 'COM_JLMS_PREVIOUS_LESSON' : 'COM_JLMS_NEXT_LESSON');
            $available = $adjacent->schedule_state === 'available' && empty($adjacent->prerequisite_blocked);
            $adjacentReasonKey = !empty($adjacent->prerequisite_blocked)
                ? 'COM_JLMS_PREREQUISITES_INCOMPLETE'
                : ($adjacent->schedule_state === 'closed'
                    ? 'COM_JLMS_LESSON_CLOSED'
                    : 'COM_JLMS_LESSON_NOT_YET_AVAILABLE');
            ?>
            <?php if ($available) : ?>
       <a class="jlms-lesson-navigation__link"
         rel="<?= $direction === 'previous' ? 'prev' : 'next' ?>"
         href="<?= opJdlearnRoute('index.php?option=com_jlms&view=classroom&id=' .
            (int) $item['enrollment_id'] . '&lesson_id=' . (int) $adjacent->id) ?>">
        <span class="jlms-lesson-navigation__label"><?= $this->escape($label) ?></span>
        <span class="jlms-lesson-navigation__title"><?= $this->escape($adjacent->title) ?></span>
       </a>
            <?php else : ?>
       <span class="jlms-lesson-navigation__unavailable">
        <span class="jlms-lesson-navigation__label"><?= $this->escape($label) ?></span>
        <span class="jlms-lesson-navigation__title"><?= $this->escape($adjacent->title) ?></span>
        <span class="jlms-lesson-navigation__reason"><?=
             Text::_($adjacentReasonKey) ?></span>
       </span>
            <?php endif; ?>
        <?php endif; ?>
    </div>
   <?php endforeach; ?>
  </nav>
 </article></div>
 <a id="jlms-classroom-back"
   href="<?= opJdlearnRoute('index.php?option=com_jlms&view=course&id=' . (int) $item['course_id']) ?>"><?=
        Text::_('COM_JLMS_COURSE_PRESENTATION') ?></a>
</section>
