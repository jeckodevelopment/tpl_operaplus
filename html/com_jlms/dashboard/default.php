<?php

declare(strict_types=1);

\\defined('_JEXEC') or die;

use Joomla\\CMS\\Factory;
use Joomla\\CMS\\Language\\Text;
use Joomla\\CMS\\Router\\Route;
use Joomla\\CMS\\Uri\\Uri;
use Joomla\\Database\\DatabaseInterface;
use Joomla\\Database\\ParameterType;
use Jlms\\Component\\Jlms\\Administrator\\Application\\CourseArtwork;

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
    try {
        $app = Factory::getApplication();
        $identity = $app->getIdentity();
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $enrollmentQuery = $db->createQuery()
            ->select('e.course_id')
            ->from('#__jlms_enrollments AS e')
            ->where('e.id = :enrollmentId')
            ->where('e.user_id = :userId')
            ->bind(':enrollmentId', (int) $recent['id'], ParameterType::INTEGER)
            ->bind(':userId', (int) $identity->id, ParameterType::INTEGER);
        $courseId = (int) $db->setQuery($enrollmentQuery)->loadResult();

        if ($courseId > 0) {
            $teacherQuery = $db->createQuery()
                ->select('t.id, t.title, t.image')
                ->from('#__jlms_course_teachers AS ct')
                ->innerJoin('#__jlms_teachers AS t ON t.id = ct.teacher_id')
                ->where('ct.course_id = :courseId')
                ->where('t.state = 1')
                ->bind(':courseId', $courseId, ParameterType::INTEGER)
                ->order('ct.ordering, t.title, t.id');
            $teacherRows = $db->setQuery($teacherQuery, 0, 20)->loadObjectList();

            $teacherIds = array_values(array_unique(array_filter(
                array_map(static fn(object $teacher): int => (int) $teacher->id, $teacherRows ?: []),
                static fn(int $id): bool => $id > 0
            )));
            $contactTeacherImages = [];
            $viewLevels = array_map('intval', $identity->getAuthorisedViewLevels());

            if ($teacherIds && $viewLevels) {
                $language = $app->getLanguage()->getTag();
                $levelList = implode(',', $viewLevels);
                $contactQuery = $db->createQuery()
                    ->select('t.id AS teacher_id, c.image')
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

                foreach ($db->setQuery($contactQuery, 0, 100)->loadObjectList() as $contact) {
                    $teacherId = (int) $contact->teacher_id;
                    if (!isset($contactTeacherImages[$teacherId]) && trim((string) $contact->image) !== '') {
                        $contactTeacherImages[$teacherId] = (string) $contact->image;
                    }
                }
            }

            foreach ($teacherRows ?: [] as $teacher) {
                $imagePath = trim((string) ($contactTeacherImages[(int) $teacher->id] ?? ''));
                if ($imagePath === '') {
                    $imagePath = trim((string) ($teacher->image ?? ''));
                }
                try {
                    $imagePath = $imagePath !== '' ? CourseArtwork::path($imagePath) : '';
                } catch (\\InvalidArgumentException) {
                    $imagePath = '';
                }
                $opJlmsLatestTeachers[] = [
                    'id' => (int) $teacher->id,
                    'title' => (string) $teacher->title,
                    'image' => $imagePath,
                ];
            }
        }
    } catch (\\Throwable) {
        $opJlmsLatestTeachers = [];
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
            <?php foreach ($opJlmsLatestTeachers as $teacher) : ?>
     <a class="jlms-course-card__teacher" href="<?= Route::_(
        'index.php?option=com_jlms&view=teacher&id=' . (int) $teacher['id']
     ) ?>">
                <?php if ($teacher['image'] !== '') : ?>
      <img src="<?= $this->escape(Uri::root() . implode(
        '/', array_map('rawurlencode', explode('/', $teacher['image']))
      )) ?>" alt="" loading="lazy" decoding="async">
                <?php endif; ?>
      <span><?= $this->escape($teacher['title']) ?></span>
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
