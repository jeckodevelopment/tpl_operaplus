<?php

declare(strict_types=1);

\defined('_JEXEC') or die;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Uri\Uri;
use Jlms\Component\Jlms\Administrator\Application\CourseArtwork;
use Jlms\Component\Jlms\Administrator\Domain\TeachingRules;
use Joomla\Database\DatabaseInterface;
require_once dirname(__DIR__) . '/routing.php';
$course = $this->item['course'];
$db = Factory::getContainer()->get(DatabaseInterface::class);
$publicationCourseId = (int) $course->id;
$publicationQuery = $db->createQuery()
    ->select('publish_up, publish_down')
    ->from('#__jlms_courses')
    ->where('id = :publicationCourseId')
    ->bind(':publicationCourseId', $publicationCourseId);
$publicationDates = $db->setQuery($publicationQuery)->loadAssoc() ?: [];
$publishUp = trim((string) ($publicationDates['publish_up'] ?? ''));
$publishDown = trim((string) ($publicationDates['publish_down'] ?? ''));
$availableFrom = $publishUp !== '' && !str_starts_with($publishUp, '0000-00-00')
    ? HTMLHelper::_('date', $publishUp, 'd/m/Y')
    : '';
$availableUntil = $publishDown !== '' && !str_starts_with($publishDown, '0000-00-00')
    ? HTMLHelper::_('date', $publishDown, 'd/m/Y')
    : '';
$courseTeachers = $this->item['teachers'] ?? [];
$teacherIds = array_values(array_unique(array_filter(
    array_map(static fn(array $teacher): int => (int) ($teacher['id'] ?? 0), $courseTeachers),
    static fn(int $id): bool => $id > 0
)));
$contactTeacherImages = [];
if ($teacherIds) {
    $app = Factory::getApplication();
    $viewLevels = array_map('intval', $app->getIdentity()->getAuthorisedViewLevels());
    if ($viewLevels) {
        $language = $app->getLanguage()->getTag();
        $levelList = implode(',', $viewLevels);
        $contactQuery = $db->createQuery()
            ->select('t.id AS teacher_id, c.id AS contact_id, c.image')
            ->from('#__jlms_teachers AS t')
            ->innerJoin('#__contact_details AS c ON c.user_id = t.user_id')
            ->innerJoin('#__categories AS cat ON cat.id = c.catid')
            ->whereIn('t.id', $teacherIds)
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
                // Ignore invalid contact media and retain the JD Learn profile image fallback.
            }
        }
    }
}
$lessonGroups = $this->item['lessons'] ?? [];
$lessonIds = [];
foreach ($lessonGroups as $lessonGroup) {
    if (!is_iterable($lessonGroup)) {
        continue;
    }
    foreach ($lessonGroup as $lesson) {
        $lessonId = (int) ($lesson->id ?? 0);
        if ($lessonId > 0) {
            $lessonIds[$lessonId] = $lessonId;
        }
    }
}
$lessonDurations = [];
if ($lessonIds && !empty($course->current_version_id)) {
    $durationVersionId = (int) $course->current_version_id;
    $durationQuery = $db->createQuery()
        ->select('id, duration_ms')
        ->from('#__jlms_lessons')
        ->where('course_version_id = :durationVersionId')
        ->whereIn('id', array_values($lessonIds))
        ->bind(':durationVersionId', $durationVersionId);
    foreach ($db->setQuery($durationQuery, 0, 5000)->loadObjectList() as $durationRow) {
        $lessonDurations[(int) $durationRow->id] = (int) $durationRow->duration_ms;
    }
}
$lessonCount = 0;
foreach ($lessonGroups as $lessonGroup) {
    if (is_countable($lessonGroup)) {
        $lessonCount += count($lessonGroup);
    }
}
$presentation = $this->item['presentation'] ?? [];
$fieldOutput = [];
$presentationSections = [
    'objectives' => 'COM_JLMS_COURSE_OBJECTIVES',
    'audience' => 'COM_JLMS_COURSE_AUDIENCE',
    'prerequisite_text' => 'COM_JLMS_COURSE_PREREQUISITE_TEXT',
];
$difficultyLabels = [
    'beginner' => 'COM_JLMS_COURSE_BEGINNER',
    'intermediate' => 'COM_JLMS_COURSE_INTERMEDIATE',
    'advanced' => 'COM_JLMS_COURSE_ADVANCED',
];
$accessLabel = $this->hasContentAccess
    ? 'COM_JLMS_CONTENT_ACCESS_ALLOWED'
    : 'COM_JLMS_CONTENT_ACCESS_REQUIRED';
$canResume = $this->enrollmentState !== null
    && $this->enrollmentState['access'] === 'available'
    && (int) $course->delivery_enabled === 1;
$canAutoStart = $this->hasContentAccess && $this->canStartWindow
    && $course->enrollment_mode === 'auto';
$canRequestApproval = $this->hasContentAccess && $this->canStartWindow
    && $course->enrollment_mode === 'approval';
$isWindowClosed = $this->hasContentAccess && !$this->canStartWindow;
$pendingLabel = Text::_('COM_JLMS_ENROLLMENT_MODE_PENDING');
$accessText = Text::_($accessLabel);
$previewActionLabel = Text::_('COM_JLMS_OPEN_PUBLIC_PREVIEW');
$materialActionLabel = Text::_('COM_JLMS_MATERIAL_PREVIEW_DOWNLOAD');
$materialPaging = $this->item['public_materials'] ?? [];
$hasPreviousMaterialPage = !empty($materialPaging['page']);
$hasNextMaterialPage = isset(
    $materialPaging['page'],
    $materialPaging['limit'],
    $materialPaging['total']
) && ($materialPaging['page'] + 1) * $materialPaging['limit'] < $materialPaging['total'];
$coverImageSrc = '';
if (!empty($presentation['image'])) {
    $coverImageSrc = $this->escape(Uri::root() . implode(
        '/',
        array_map('rawurlencode', explode('/', $presentation['image']))
    ));
}
$resumeUrl = '';
$resumeLabel = '';
if ($canResume) {
    $resumeUrl = opJdlearnRoute(
        'index.php?option=com_jlms&task=enrollment.resume&id=' . (int) $this->enrollmentState['id']
    );
    $resumeLabel = $this->enrollmentState['completed']
        ? 'COM_JLMS_DASHBOARD_REVIEW'
        : ($this->enrollmentState['learning_state'] === 'not_started'
            ? 'COM_JLMS_COURSE_BEGIN'
            : 'COM_JLMS_DASHBOARD_RESUME');
}
$completionDetails = $this->item['completion'] ?? null;
$sequenceLabel = !empty($completionDetails) && $completionDetails['sequence_mode'] === 'sequential'
    ? 'COM_JLMS_COURSE_COMPLETION_SEQUENTIAL'
    : 'COM_JLMS_COURSE_COMPLETION_FREE';
$certificateLabel = !empty($completionDetails) && $completionDetails['certificate_planned']
    ? 'COM_JLMS_COURSE_CERTIFICATE_PLANNED'
    : 'COM_JLMS_COURSE_CERTIFICATE_NOT_PLANNED';
$completionThreshold = empty($completionDetails)
    ? 0
    : TeachingRules::percent((int) $completionDetails['video_threshold_basis_points']);
$completionVideoLabel = Text::sprintf('COM_JLMS_COURSE_COMPLETION_VIDEO_THRESHOLD', $completionThreshold);
foreach ([1, 2, 3] as $position) {
    $fieldOutput[$position] =
        \Joomla\Component\Fields\Administrator\Helper\FieldsHelper::render('com_jlms.course', 'fields.render', [
        'item' => $course, 'context' => 'com_jlms.course', 'fields' => $this->item['fields'][$position] ?? [],
    ]);
}
?>
<article id="jlms-course" class="jlms-course op-jdlearn-page op-jdlearn-page--course" data-course-id="<?= (int) $course->id ?>">
 <section class="op-jdlearn-course-hero<?= empty($presentation['image']) ? ' op-jdlearn-course-hero--no-art' : '' ?>" aria-labelledby="jlms-course-title">
  <div class="op-jdlearn-course-hero__copy">
 <header id="jlms-course-header">
  <a id="jlms-course-category" href="<?=
      opJdlearnRoute('index.php?option=com_jlms&view=category&id=' . (int) $course->catid) ?>"><?=
      $this->escape($course->category_title) ?></a>
  <h1 id="jlms-course-title"><?= $this->escape($course->title) ?></h1>
 </header>
 <?php if (trim($fieldOutput[1]) !== '') :
        ?><div id="jlms-course-fields-after-title" class="jlms-course-fields"><?=
            $fieldOutput[1] /* Prepared and rendered by native com_fields layouts. */ ?></div><?php
 endif; ?>
 <?php if (trim($fieldOutput[2]) !== '') :
        ?><div id="jlms-course-fields-before-content" class="jlms-course-fields"><?= $fieldOutput[2] ?></div><?php
 endif; ?>
 <?php if (trim((string) $course->summary) !== "") : ?>
 <section id="jlms-course-summary"><h2><?=
     Text::_('COM_JLMS_COURSE_PRESENTATION') ?></h2><p><?=
     nl2br($this->escape((string) $course->summary)) ?></p></section>
 <?php endif; ?>
  </div>
  <?php if (!empty($presentation['image'])) : ?>
 <div id="jlms-course-cover" class="jlms-course-cover"><img src="<?= $coverImageSrc ?>"
    alt="<?= $this->escape($presentation['image_alt']) ?>" loading="lazy" decoding="async"></div>
 <?php endif; ?>
 </section>
 <div id="jlms-course-layout" class="jlms-course-layout">

 <div id="jlms-course-main" class="jlms-course-main">
 <?php if (!empty($presentation['description'])) : ?>
 <section id="jlms-course-description" class="jlms-course-description"><h2><?=
     Text::_('COM_JLMS_COURSE_DESCRIPTION') ?></h2><div><?=
     $presentation['description'] /* Strictly allowlisted by CoursePresentation::fromSnapshot. */ ?></div></section>
 <?php endif; ?>
<section id="jlms-course-outline"><h2><?= Text::_('COM_JLMS_CURRICULUM') ?></h2>
 <?php $lessonIndex = 0; foreach ($this->item['modules'] as $module) :
        $moduleLessons = $lessonGroups[(int) $module->id] ?? [];
        if (!is_iterable($moduleLessons)) {
            continue;
        }
        ?>
  <section id="jlms-module-<?=
      (int) $module->id ?>" class="jlms-module" aria-labelledby="jlms-module-title-<?=
      (int) $module->id ?>">
   <h3 id="jlms-module-title-<?=
      (int) $module->id ?>" class="jlms-module__title"><?= $this->escape($module->title) ?></h3>
   <ol class="jlms-module__lessons"><?php foreach ($moduleLessons as $lesson) :
        $lessonIndex++;
        $durationMs = (int) ($lessonDurations[(int) $lesson->id] ?? 0);
        $durationMinutes = $durationMs > 0 ? max(1, (int) round($durationMs / 60000)) : 0;
        $durationLabel = '';
        if ($durationMinutes > 0) {
            $durationHours = intdiv($durationMinutes, 60);
            $remainingMinutes = $durationMinutes % 60;
            $durationLabel = $durationHours > 0
                ? Text::sprintf('COM_JLMS_COURSE_CARD_DURATION_HOURS_MINUTES', $durationHours, $remainingMinutes)
                : Text::sprintf('COM_JLMS_COURSE_CARD_DURATION_MINUTES', $durationMinutes);
        }
        $canPreviewLesson = !empty($this->item['public_previews'])
            && (string) $lesson->kind === 'text'
            && (int) $lesson->preview === 1;
        $lessonPreviewUrl = opJdlearnRoute(
            'index.php?option=com_jlms&view=lessonpreview&course_id=' . (int) $course->id
                . '&lesson_id=' . (int) $lesson->id
        );
        ?>
    <li id="jlms-lesson-<?= (int) $lesson->id ?>" class="jlms-lesson">
     <span class="jlms-lesson__number" aria-hidden="true"><?= sprintf('%02d', $lessonIndex) ?></span>
     <span class="jlms-lesson__title"><?= $this->escape($lesson->title) ?></span>
     <?php if ($durationLabel !== '') : ?><span class="jlms-lesson__duration"><?= $this->escape($durationLabel) ?></span><?php endif; ?>
     <?php if (!(bool) $lesson->required) : ?><span class="jlms-lesson__requirement"><?= Text::_('TPL_OPERAPLUS_JDLEARN_OPTIONAL') ?></span><?php endif; ?>
     <?php if ($canPreviewLesson) : ?><a class="jlms-lesson__public-preview" href="<?= $lessonPreviewUrl ?>"><?= $previewActionLabel ?></a><?php endif; ?>
    </li>
   <?php endforeach; ?></ol>
  </section>
 <?php endforeach; ?></section>
<?php foreach ($presentationSections as $field => $label) : ?>
        <?php if (!empty($presentation[$field])) : ?>
 <section id="jlms-course-<?=
     str_replace('_', '-', $field) ?>" class="jlms-course-presentation-section"><h2><?=
     Text::_($label) ?></h2><p><?=
     nl2br($this->escape($presentation[$field])) ?></p></section>
        <?php endif; ?>
 <?php endforeach; ?>
 <?php if (trim($fieldOutput[3]) !== '') :
        ?><div id="jlms-course-fields-after-content" class="jlms-course-fields"><?= $fieldOutput[3] ?></div><?php
 endif; ?>
<?php if (!empty($this->item['public_materials']['items'])) :
    ?><section id="jlms-course-materials"><h2><?= Text::_('COM_JLMS_COURSE_MATERIALS') ?></h2>
 <ul class="jlms-material-list"><?php foreach ($this->item['public_materials']['items'] as $material) :
        $materialPreviewUrl = opJdlearnRoute(
            'index.php?option=com_jlms&task=attachment.publicpreview&format=raw&course_id='
            . (int) $course->id . '&id=' . (int) $material->id
        );
        $materialByteSize = max(0, (int) $material->byte_size);
        $materialSizeLabel = $materialByteSize >= 1048576
            ? number_format($materialByteSize / 1048576, 1) . ' MiB'
            : number_format($materialByteSize / 1024, 0) . ' KiB';
        $materialTypeLabel = strtoupper(pathinfo((string) $material->original_name, PATHINFO_EXTENSION));
        if ($materialTypeLabel === '') {
            $materialTypeLabel = strtoupper(substr(strrchr((string) $material->mime_type, '/') ?: '', 1));
        }
        ?><li id="jlms-material-<?= (int) $material->id ?>" class="jlms-material jlms-material--compact">
  <div class="jlms-material__content">
   <h3 class="jlms-material__title"><?= $this->escape($material->title) ?></h3>
        <?php if (trim((string) $material->description) !== '') : ?>
   <p class="jlms-material__description"><?= nl2br($this->escape($material->description)) ?></p>
        <?php endif; ?>
   <p class="jlms-material__meta"><?=
       $this->escape($materialTypeLabel) ?> · <?= $this->escape($materialSizeLabel) ?></p>
  </div>
  <a class="jlms-material__action" href="<?= $materialPreviewUrl ?>"><?= $materialActionLabel ?></a>
 </li>
                                <?php endforeach; ?></ul>
    <?php if ($hasPreviousMaterialPage || $hasNextMaterialPage) :
        ?><nav aria-label="<?= Text::_('COM_JLMS_PAGINATION') ?>">
        <?php if ($hasPreviousMaterialPage) :
            ?><a href="<?= opJdlearnRoute('index.php?option=com_jlms&view=course&id=' . (int) $course->id .
    '&course_material_page=' . ($this->item['public_materials']['page'] - 1)) ?>"><?= Text::_('JPREV') ?></a><?php
        endif; ?>
        <?php if ($hasNextMaterialPage) :
            ?><a href="<?= opJdlearnRoute('index.php?option=com_jlms&view=course&id=' . (int) $course->id .
    '&course_material_page=' . ($this->item['public_materials']['page'] + 1)) ?>"><?= Text::_('JNEXT') ?></a><?php
        endif; ?>
 </nav>
    <?php endif; ?></section><?php
endif; ?>

 <?php if (!empty($this->item['completion'])) :
        $completion = $this->item['completion']; ?>
 <details id="jlms-course-completion" class="jlms-course-completion">
  <summary id="jlms-course-completion-title"><?= Text::_('COM_JLMS_COURSE_COMPLETION_TITLE') ?></summary>
        <?php if ($completion['mode'] === 'consultation') : ?>
   <p id="jlms-course-completion-policy"><?= Text::_('COM_JLMS_CONSULTATION_COMPLETION_UNAVAILABLE') ?></p>
        <?php else : ?>
   <p id="jlms-course-completion-policy"><?= Text::_('COM_JLMS_COURSE_COMPLETION_ALL_REQUIRED') ?></p>
   <p id="jlms-course-completion-sequence"><?= Text::_($sequenceLabel) ?></p>
   <p id="jlms-course-completion-video"><?= $completionVideoLabel ?></p>
   <p id="jlms-course-completion-certificate"><?= Text::_($certificateLabel) ?></p>
            <?php if ($completion['certificate_planned']) :
                ?>
<p class="small" id="jlms-course-certificate-caveat"><?= Text::_('COM_JLMS_COURSE_CERTIFICATE_CONDITIONAL') ?></p><?php
            endif; ?>
        <?php endif; ?>
 </details>
 <?php endif; ?>

 </div>
 <div id="jlms-course-sidebar" class="jlms-course-sidebar"><div class="jlms-course-sidebar__inner">
 <?php if (!empty($presentation['difficulty']) || !empty($presentation['estimated_minutes']) || $lessonCount > 0 || !empty($courseTeachers)) : ?>
 <section id="jlms-course-facts"><h2><?= Text::_('COM_JLMS_COURSE_FACTS') ?></h2>
  <dl>
        <?php if ($lessonCount > 0) :
            ?><div class="jlms-course-facts__pair"><dt><?= Text::_('TPL_OPERAPLUS_JDLEARN_LESSONS') ?></dt><dd id="jlms-course-lesson-count"><?=
                Text::plural('COM_JLMS_COURSE_LESSONS', $lessonCount) ?></dd></div><?php
        endif; ?>
        <?php if (!empty($presentation['difficulty'])) :
            ?><div class="jlms-course-facts__pair"><dt><?= Text::_('COM_JLMS_COURSE_DIFFICULTY') ?></dt>
            <dd id="jlms-course-difficulty"><?= Text::_($difficultyLabels[$presentation['difficulty']]) ?></dd></div><?php
        endif; ?>
        <?php if ($availableFrom !== '') :
            ?><div class="jlms-course-facts__pair"><dt><?= Text::_('TPL_OPERAPLUS_JDLEARN_AVAILABLE_FROM') ?></dt>
            <dd id="jlms-course-available-from"><?= $this->escape($availableFrom) ?></dd></div><?php
        endif; ?>
        <?php if ($availableUntil !== '') :
            ?><div class="jlms-course-facts__pair"><dt><?= Text::_('TPL_OPERAPLUS_JDLEARN_AVAILABLE_UNTIL') ?></dt>
            <dd id="jlms-course-available-until"><?= $this->escape($availableUntil) ?></dd></div><?php
        endif; ?>
        <?php if (!empty($presentation['estimated_minutes'])) :
            ?><div class="jlms-course-facts__pair"><dt><?=
                Text::_('COM_JLMS_COURSE_ESTIMATED_MINUTES') ?></dt><dd id="jlms-course-estimated-duration"><?=
                Text::sprintf('COM_JLMS_COURSE_DURATION_VALUE', (int) $presentation['estimated_minutes']) ?></dd></div><?php
        endif; ?>
  </dl>
        <?php foreach ($courseTeachers as $teacher) :
            $teacherImage = $contactTeacherImages[(int) $teacher['id']] ?? '';
            if ($teacherImage === '' && trim((string) ($teacher['image'] ?? '')) !== '') {
                try {
                    $teacherImage = CourseArtwork::path((string) $teacher['image']);
                } catch (\InvalidArgumentException) {
                    $teacherImage = '';
                }
            }
            ?>
  <div id="jlms-course-teacher-<?=
      (int) $teacher['id'] ?>" class="jlms-course-facts__teacher"><?php if ($teacherImage !== '') :
            ?><img src="<?= $this->escape(Uri::root() .
                implode('/', array_map('rawurlencode', explode('/', $teacherImage)))) ?>"
                alt="" loading="lazy" decoding="async"><?php
            endif; ?>
   <div><span class="jlms-course-facts__teacher-label"><?= Text::_('COM_JLMS_TEACHER') ?></span>
    <a href="<?= opJdlearnRoute('index.php?option=com_jlms&view=teacher&id=' . (int) $teacher['id']) ?>"><?=
        $this->escape($teacher['title']) ?></a>
   </div>
  </div>
        <?php endforeach; ?>
 </section>
 <?php endif; ?>

 <aside id="jlms-course-access" class="jlms-course-access"><p><?= $accessText ?></p><?php if ($this->isGuest) : ?>
  <a id="jlms-course-login" href="<?= opJdlearnRoute('index.php?option=com_users&view=login&return=' .
    base64_encode('index.php?option=com_jlms&view=course&id=' .
    (int) $course->id . (opJdlearnCurrentItemid() > 0 ? '&Itemid=' . opJdlearnCurrentItemid() : ''))) ?>"><?= Text::_('COM_JLMS_LOGIN_TO_LEARN') ?></a>
                                                              <?php elseif ($this->enrollmentState !== null) : ?>
                                                                  <?php if ($canResume) : ?>
   <a id="jlms-course-resume" class="btn btn-primary" href="<?= $resumeUrl ?>"><?= Text::_($resumeLabel) ?></a>
                                                                  <?php else :
                                                                        ?>
<p id="jlms-course-existing-unavailable"><?= Text::_('COM_JLMS_COURSE_EXISTING_UNAVAILABLE') ?></p><?php
                                                                  endif; ?>
                                                              <?php elseif ($this->pendingApproval) : ?>
  <p id="jlms-course-approval-pending"><?= Text::_('COM_JLMS_COURSE_APPROVAL_PENDING') ?></p>
                                                              <?php elseif ($canAutoStart) : ?>
  <form id="jlms-start-form" method="post" action="<?= opJdlearnRoute('index.php?option=com_jlms') ?>">
   <input type="hidden" name="task" value="enrollment.start">
   <input type="hidden" name="jform[course_id]" value="<?= (int) $course->id ?>">
   <input type="hidden" name="jform[idempotency_key]" value="<?= $this->escape($this->mutationKey) ?>">
   <label class="jlms-course-consent"><input type="checkbox"
    name="jform[course_announcement_consent]"
    value="1"> <?= Text::_('COM_JLMS_MAIL_CONSENT_ENROLLMENT_CHECKBOX') ?></label>
                                                                  <?php // Distinct enrollment action. ?>
                                                                  <?= HTMLHelper::_('form.token') ?>
   <button type="submit" class="btn btn-primary"><?= Text::_('COM_JLMS_COURSE_ENROLL_START') ?></button>
  </form>
                                                              <?php elseif ($canRequestApproval) : ?>
  <form id="jlms-enrollment-request-form" method="post" action="<?= opJdlearnRoute('index.php?option=com_jlms') ?>">
   <input type="hidden" name="task" value="enrollment.request">
   <input type="hidden" name="jform[course_id]" value="<?= (int) $course->id ?>">
   <input type="hidden" name="jform[idempotency_key]" value="<?= $this->escape($this->mutationKey) ?>">
                                                                  <?= HTMLHelper::_('form.token') ?>
   <button type="submit" class="btn btn-primary"><?= Text::_('COM_JLMS_ENROLLMENT_REQUEST_SUBMIT') ?></button>
  </form>
  <p><?= Text::_('COM_JLMS_ENROLLMENT_REQUEST_EXPLANATION') ?></p>
                                                              <?php elseif ($isWindowClosed) :
                                                                    ?><p id="jlms-course-window-closed"><?=
                                                                        Text::_('COM_JLMS_CALENDAR_CLOSED') ?></p>
                                                              <?php elseif ($this->hasContentAccess) :
                                                                    ?><p><?= $pendingLabel ?></p><?php
                                                              endif; ?></aside>

 
 </div></div>

 </div>
 <a id="jlms-course-back"
    href="<?= opJdlearnRoute('index.php?option=com_jlms&view=courses') ?>"><?= Text::_('COM_JLMS_ALL_COURSES') ?></a>
</article>
