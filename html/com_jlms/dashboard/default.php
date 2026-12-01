<?php

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;
use Jlms\Component\Jlms\Administrator\Application\CourseArtwork;
use Jlms\Component\Jlms\Administrator\Application\TeacherProfiles;

$opJlmsMenuItem = Factory::getApplication()->getMenu()->getActive();
$opJlmsMenuParams = is_object($opJlmsMenuItem) && method_exists($opJlmsMenuItem, 'getParams')
    ? $opJlmsMenuItem->getParams() : null;
$opJlmsMenuHeadingEnabled = is_object($opJlmsMenuParams)
    && (bool) $opJlmsMenuParams->get('show_page_heading', 0);
$opJlmsPageHeading = $opJlmsMenuHeadingEnabled
    ? trim((string) $opJlmsMenuParams->get('page_heading', '')) : '';
$opJlmsMenuTitle = trim((string) ($opJlmsMenuItem->title ?? ''));
$opJlmsDashboardTitle = $opJlmsPageHeading !== ''
    ? $opJlmsPageHeading
    : ($opJlmsMenuTitle !== '' ? $opJlmsMenuTitle : Text::_('COM_JLMS_MY_TRAINING'));

$recent = $this->summary['latest'] ?? null;
$opJlmsLatestTeachers = [];
if (is_array($recent) && (int) ($recent['id'] ?? 0) > 0) {
    $app = Factory::getApplication();
    $identity = $app->getIdentity();
    $db = Factory::getContainer()->get(DatabaseInterface::class);
    $language = $app->getLanguage()->getTag();

    try {
        $enrollmentQuery = $db->createQuery()
            ->select('e.course_id, v.presentation_json')
            ->from('#__jlms_enrollments AS e')
            ->leftJoin('#__jlms_course_versions AS v ON v.id = e.course_version_id AND v.course_id = e.course_id')
            ->where('e.id = :enrollmentId')
            ->where('e.user_id = :userId')
            ->bind(':enrollmentId', (int) $recent['id'], ParameterType::INTEGER)
            ->bind(':userId', (int) $identity->id, ParameterType::INTEGER);
        $enrollment = $db->setQuery($enrollmentQuery)->loadObject();
    } catch (\\Throwable) {
        $enrollment = null;
    }

    if ($enrollment && (int) $enrollment->course_id > 0) {
        $courseId = (int) $enrollment->course_id;

        // Prefer the same published snapshot used by the public course catalogue.
        try {
            $currentQuery = $db->createQuery()
                ->select('current_version.presentation_json')
                ->from('#__jlms_courses AS c')
                ->innerJoin(
                    '#__jlms_course_versions AS current_version ON current_version.id = c.current_version_id ' .
                    'AND current_version.course_id = c.id'
                )
                ->where('c.id = :courseId')
                ->where('current_version.status = :publishedStatus')
                ->bind(':courseId', $courseId, ParameterType::INTEGER)
                ->bind(':publishedStatus', 'published');
            $presentationJson = (string) $db->setQuery($currentQuery)->loadResult();
            if ($presentationJson !== '') {
                $opJlmsLatestTeachers = TeacherProfiles::visible($db, $identity, $language, $presentationJson);
            }
        } catch (\\Throwable) {
            $opJlmsLatestTeachers = [];
        }

        // If that snapshot is unavailable, try the immutable version attached to this enrollment.
        if (!$opJlmsLatestTeachers) {
            try {
                $presentationJson = (string) ($enrollment->presentation_json ?? '');
                if ($presentationJson !== '') {
                    $opJlmsLatestTeachers = TeacherProfiles::visible($db, $identity, $language, $presentationJson);
                }
            } catch (\\Throwable) {
                $opJlmsLatestTeachers = [];
            }
        }

        // Older courses can have no teacher snapshot. Use the same public profile
        // visibility rules to render the course's currently assigned teachers.
        if (!$opJlmsLatestTeachers) {
            try {
                $opJlmsLatestTeachers = TeacherProfiles::current($db, $identity, $language, $courseId);
            } catch (\\Throwable) {
                $opJlmsLatestTeachers = [];
            }
        }
    }
}
?>
<section id="jlms-dashboard" class="jlms-dashboard jlms-learner-overview op-jdlearn-page op-jdlearn-page--dashboard">
 <?php $currentView = 'dashboard';
    require __DIR__ . '/../dashboard/_personal_navigation.php'; ?>
 <header id="jlms-dashboard-header">
  <h1><?= $this->escape($opJlmsDashboardTitle) ?></h1>
  <nav id="jlms-dashboard-actions" aria-label="<?= Text::_('COM_JLMS_PERSONAL_NAV_LABEL') ?>">
   <a id="jlms-dashboard-certificates-link" href="<?= Route::_('index.php?option=com_jlms&view=mycertificates') ?>">
    <span><?= Text::_('COM_JLMS_MY_CERTIFICATES') ?></span>
    <span class="jlms-dashboard-count"><?= (int) $this->certificateCount ?></span>
   </a>
   <a id="jlms-dashboard-catalog" href="<?= Route::_('index.php?option=com_jlms&view=courses') ?>">
    <?= Text::_('COM_JLMS_ALL_COURSES') ?>
   </a>
  </nav>
 </header>
 <div id="jlms-dashboard-summary">
  <section class="jlms-card jlms-dashboard-stat" aria-labelledby="jlms-summary-in-progress-title">
   <h2 id="jlms-summary-in-progress-title"><?= Text::_('COM_JLMS_DASHBOARD_IN_PROGRESS') ?></h2>
   <strong class="jlms-dashboard-stat__value"><?= (int) $this->summary['in_progress'] ?></strong>
  </section>
  <section class="jlms-card jlms-dashboard-stat" aria-labelledby="jlms-summary-completed-title">
   <h2 id="jlms-summary-completed-title"><?= Text::_('COM_JLMS_DASHBOARD_COMPLETED') ?></h2>
   <strong class="jlms-dashboard-stat__value"><?= (int) $this->summary['completed'] ?></strong>
  </section>
  <section class="jlms-card jlms-dashboard-stat" aria-labelledby="jlms-summary-not-started-title">
   <h2 id="jlms-summary-not-started-title"><?= Text::_('COM_JLMS_DASHBOARD_NOT_STARTED') ?></h2>
   <strong class="jlms-dashboard-stat__value"><?= (int) $this->summary['not_started'] ?></strong>
  </section>
 </div>
 <div id="jlms-dashboard-feature-grid">
 <?php if (is_array($recent)) : ?>
  <section id="jlms-dashboard-latest" class="jlms-dashboard-group" aria-labelledby="jlms-dashboard-latest-title">
   <h2 id="jlms-dashboard-latest-title"><?= Text::_('COM_JLMS_MY_TRAINING_CONTINUE') ?></h2>
   <div class="jlms-dashboard-latest__course">
    <h3 class="jlms-dashboard-latest__title"><?= $this->escape(
        $recent['title'] !== '' ? $recent['title'] : Text::_('COM_JLMS_DASHBOARD_HISTORICAL_COURSE')
    ) ?></h3>
        <?php if ($opJlmsLatestTeachers) : ?>
    <div class="jlms-course-card__teachers" aria-label="<?= Text::_('COM_JLMS_TEACHERS') ?>">
            <?php foreach ($opJlmsLatestTeachers as $teacher) :
                $teacherImage = '';
                foreach (['contact_image', 'image'] as $imageField) {
                    $candidateImage = trim((string) ($teacher[$imageField] ?? ''));
                    if ($candidateImage === '') {
                        continue;
                    }
                    try {
                        $teacherImage = CourseArtwork::path($candidateImage);
                    } catch (\InvalidArgumentException) {
                        $teacherImage = '';
                    }
                    if ($teacherImage !== '') {
                        break;
                    }
                } ?>
     <a class="jlms-course-card__teacher" href="<?= Route::_(
        'index.php?option=com_jlms&view=teacher&id=' . (int) $teacher['id']
     ) ?>">
                <?php if ($teacherImage !== '') : ?>
      <img src="<?= $this->escape(Uri::root() . implode(
        '/', array_map('rawurlencode', explode('/', $teacherImage))
      )) ?>" alt="" loading="lazy" decoding="async">
                <?php endif; ?>
      <span><?= $this->escape((string) $teacher['title']) ?></span>
     </a>
            <?php endforeach; ?>
    </div>
        <?php endif; ?>
   </div>
   <div id="jlms-dashboard-progress" class="<?= $recent['percent'] === null ? 'jlms-dashboard-progress--unavailable' : '' ?>">
        <?php if ($recent['percent'] !== null) : ?>
    <label for="jlms-dashboard-latest-progress"><?= Text::_('COM_JLMS_LEARNING_PROGRESS') ?>:
     <?= (int) $recent['percent'] ?>%</label>
    <progress id="jlms-dashboard-latest-progress" max="100" value="<?= (int) $recent['percent'] ?>">
     <?= (int) $recent['percent'] ?>%</progress>
        <?php endif; ?>
    <a id="jlms-dashboard-resume" href="<?= Route::_(
        'index.php?option=com_jlms&task=enrollment.resume&id=' . (int) $recent['id']
    ) ?>"><?= Text::_('COM_JLMS_DASHBOARD_RESUME') ?></a>
   </div>
  </section>
 <?php endif; ?>
 </div>
 <a id="jlms-dashboard-my-courses-link" href="<?= Route::_('index.php?option=com_jlms&view=mycourses') ?>">
  <?= Text::_('COM_JLMS_MY_COURSES') ?>
 </a>
 <?php if (
    (int) $this->summary['not_started'] + (int) $this->summary['in_progress'] + (int) $this->summary['completed'] === 0
) : ?>
  <p id="jlms-dashboard-empty"><?= Text::_('COM_JLMS_MY_TRAINING_EMPTY') ?></p>
 <?php endif; ?>
</section>
