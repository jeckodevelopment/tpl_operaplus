<?php
\defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Factory;
use Joomla\CMS\Uri\Uri;
use Joomla\Database\DatabaseInterface;
use Jlms\Component\Jlms\Administrator\Application\CoursePresentation;
$fields = array_values(array_filter(
    (array) ($this->profile->fields ?? []),
    static fn (object $field): bool => trim(strip_tags((string) ($field->value ?? ''))) !== ''
));
$bio = trim((string) ($this->profile->bio ?? ''));
$bioText = trim(html_entity_decode(strip_tags($bio), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
$bioSummary = mb_strlen($bioText) > 180
    ? rtrim(mb_substr($bioText, 0, 177)) . '…'
    : $bioText;
$hasProfileDetails = $bio !== '' || $fields !== [];
$courseCovers = [];
try {
    $courseVersionIds = array_values(array_unique(array_filter(
        array_map(
            static fn (object $course): int => (int) ($course->current_version_id ?? 0),
            (array) ($this->items ?? [])
        ),
        static fn (int $id): bool => $id > 0
    )));
    if ($courseVersionIds) {
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $query = $db->createQuery()
            ->select('id, presentation_json')
            ->from('#__jlms_course_versions')
            ->whereIn('id', $courseVersionIds)
            ->where('status = :teacherCourseCoverStatus')
            ->bind(':teacherCourseCoverStatus', 'published');
        foreach ($db->setQuery($query, 0, count($courseVersionIds))->loadObjectList() as $version) {
            try {
                $presentation = CoursePresentation::fromSnapshot((string) $version->presentation_json);
                $courseCovers[(int) $version->id] = (string) ($presentation['image'] ?? '');
            } catch (\InvalidArgumentException | \JsonException) {
                // Invalid historical snapshots retain the visible gradient fallback.
            }
        }
    }
} catch (\Throwable) {
    // A thumbnail lookup must never prevent access to the teacher profile.
    $courseCovers = [];
}
$imageParams = json_decode((string) ($this->profile->params_json ?? '{}'), true) ?: [];
$imageDecorative = (bool) ($imageParams['image_decorative'] ?? false);
$imageAlt = $imageDecorative ? '' : (string) ($imageParams['image_alt'] ?? $this->profile->title);
$nameParts = preg_split('/\s+/u', trim((string) $this->profile->title), -1, PREG_SPLIT_NO_EMPTY) ?: [];
$initials = $nameParts
    ? mb_strtoupper(mb_substr($nameParts[0], 0, 1)
        . (count($nameParts) > 1 ? mb_substr($nameParts[count($nameParts) - 1], 0, 1) : ''))
    : '';
require_once dirname(__DIR__) . '/routing.php';
?>
<section id="jlms-teacher-profile" class="op-jdlearn-page op-jdlearn-page--teacher">
 <?php if ($this->getLayout() !== 'courses') : ?>
 <header class="jlms-teacher-profile__hero">
  <div class="jlms-teacher-profile__portrait">
   <?php if (!empty($this->profile->image)) : ?>
    <img src="<?= $this->escape(\Joomla\CMS\Uri\Uri::root(true) . '/' . $this->profile->image) ?>"
         alt="<?= $this->escape($imageAlt) ?>" loading="lazy">
   <?php else : ?>
    <span aria-hidden="true"><?= $this->escape($initials) ?></span>
   <?php endif; ?>
  </div>
  <div class="jlms-teacher-profile__identity">
   <p class="jlms-teacher-profile__eyebrow"><?= Text::_('TPL_OPERAPLUS_JLMS_TEACHER_PROFILE_LABEL') ?></p>
   <h1><?= $this->escape($this->profile->title) ?></h1>
   <?php if ($bioSummary !== '') : ?>
    <p id="jlms-teacher-presentation"><?= $this->escape($bioSummary) ?></p>
   <?php endif; ?>
  </div>
  <nav class="jlms-teacher-profile__actions" aria-label="<?= $this->escape(Text::_('COM_JLMS_TEACHERS')) ?>">
   <a class="btn secondary" href="<?= opJdlearnRoute('index.php?option=com_jlms&view=teachers') ?>">
    <?= Text::_('TPL_OPERAPLUS_JLMS_ALL_TEACHERS') ?>
   </a>
   <?php if ($this->canEditProfile) : ?>
    <a class="jlms-teacher-profile__edit"
       href="<?= opJdlearnRoute('index.php?option=com_jlms&task=teacher.edit&id=' . (int) $this->profile->id) ?>">
     <?= Text::_('COM_JLMS_TEACHER_EDIT_PROFILE') ?>
    </a>
   <?php endif; ?>
  </nav>
 </header>
 <div class="jlms-teacher-profile__content<?= $hasProfileDetails ? ' jlms-teacher-profile__content--with-fields' : '' ?>">
  <?php if ($hasProfileDetails) : ?>
  <section id="jlms-teacher-fields-panel" class="jlms-teacher-profile__panel">
   <h2><?= Text::_('TPL_OPERAPLUS_JLMS_TEACHER_PROFILE_DETAILS') ?></h2>
   <?php if ($bio !== '') : ?>
    <div id="jlms-teacher-bio" class="jlms-teacher-profile__bio"><?= $bio /* Filtered by JD Learn before and after content preparation. */ ?></div>
   <?php endif; ?>
   <?php if ($fields) : ?>
   <dl id="jlms-teacher-fields">
    <?php foreach ($fields as $field) : ?>
     <div>
      <dt><?= $this->escape($field->label) ?></dt>
      <dd><?= CoursePresentation::html((string) $field->value) ?></dd>
     </div>
    <?php endforeach; ?>
   </dl>
   <?php endif; ?>
  </section>
  <?php endif; ?>
  <section class="jlms-teacher-profile__courses">
   <h2><?= Text::_('COM_JLMS_TEACHER_COURSES') ?></h2>
   <?php if ($this->items) : ?>
   <ul id="jlms-teacher-courses">
    <?php foreach ($this->items as $course) :
        $courseUrl = opJdlearnRoute('index.php?option=com_jlms&view=course&id=' . (int) $course->id);
        $lessonCount = (int) ($course->lesson_count ?? 0);
        ?>
     <li class="jlms-teacher-profile__course">
<?php $courseCover = $courseCovers[(int) ($course->current_version_id ?? 0)] ?? ''; ?>
      <span class="jlms-teacher-profile__course-art" aria-hidden="true"><?php if ($courseCover !== '') : ?>
       <img src="<?= $this->escape(Uri::root() . implode('/', array_map('rawurlencode', explode('/', $courseCover)))) ?>"
            alt="" loading="lazy" decoding="async">
       <?php endif; ?></span>
      <div class="jlms-teacher-profile__course-copy">
       <a class="jlms-teacher-profile__course-title" href="<?= $courseUrl ?>"><?= $this->escape($course->title) ?></a>
       <p class="jlms-teacher-profile__course-meta">
        <?php if (!empty($course->category_title)) : ?>
         <span><?= $this->escape($course->category_title) ?></span>
        <?php endif; ?>
        <span><?= Text::plural('COM_JLMS_COURSE_LESSONS', $lessonCount) ?></span>
       </p>
      </div>
      <a class="jlms-teacher-profile__course-action" href="<?= $courseUrl ?>">
       <?= Text::_('COM_JLMS_CATALOG_VIEW_COURSE') ?><span aria-hidden="true">→</span>
      </a>
     </li>
    <?php endforeach; ?>
   </ul>
   <?php else : ?>
    <p id="jlms-teacher-no-courses"><?= Text::_('COM_JLMS_TEACHER_NO_COURSES') ?></p>
   <?php endif; ?>
  </section>
 </div>
 <?php else : ?>
 <header class="jlms-teacher-profile__courses-heading">
  <h1><?= $this->escape($this->profile->title) ?></h1>
 </header>
 <section class="jlms-teacher-profile__courses">
  <h2><?= Text::_('COM_JLMS_TEACHER_COURSES') ?></h2>
  <?php if ($this->items) : ?>
  <ul id="jlms-teacher-courses">
   <?php foreach ($this->items as $course) :
       $courseUrl = opJdlearnRoute('index.php?option=com_jlms&view=course&id=' . (int) $course->id);
       $lessonCount = (int) ($course->lesson_count ?? 0);
       ?>
    <li class="jlms-teacher-profile__course">
<?php $courseCover = $courseCovers[(int) ($course->current_version_id ?? 0)] ?? ''; ?>
     <span class="jlms-teacher-profile__course-art" aria-hidden="true"><?php if ($courseCover !== '') : ?>
      <img src="<?= $this->escape(Uri::root() . implode('/', array_map('rawurlencode', explode('/', $courseCover)))) ?>"
           alt="" loading="lazy" decoding="async">
      <?php endif; ?></span>
     <div class="jlms-teacher-profile__course-copy">
      <a class="jlms-teacher-profile__course-title" href="<?= $courseUrl ?>"><?= $this->escape($course->title) ?></a>
      <p class="jlms-teacher-profile__course-meta">
       <?php if (!empty($course->category_title)) : ?>
        <span><?= $this->escape($course->category_title) ?></span>
       <?php endif; ?>
       <span><?= Text::plural('COM_JLMS_COURSE_LESSONS', $lessonCount) ?></span>
      </p>
     </div>
     <a class="jlms-teacher-profile__course-action" href="<?= $courseUrl ?>">
      <?= Text::_('COM_JLMS_CATALOG_VIEW_COURSE') ?><span aria-hidden="true">→</span>
     </a>
    </li>
   <?php endforeach; ?>
  </ul>
  <?php else : ?>
   <p id="jlms-teacher-no-courses"><?= Text::_('COM_JLMS_TEACHER_NO_COURSES') ?></p>
  <?php endif; ?>
 </section>
 <?php endif; ?>
 <?= $this->pagination->getPagesLinks() ?>
</section>
