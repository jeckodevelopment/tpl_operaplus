<?php

declare(strict_types=1);

\defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;
use Jlms\Component\Jlms\Administrator\Application\CourseArtwork;
use Jlms\Component\Jlms\Administrator\Application\CoursePresentation;
use Jlms\Component\Jlms\Site\Helper\CatalogOptions;
require_once dirname(__DIR__) . '/routing.php';
$gridListClass = $this->layout === 'list' ? ' jlms-course-grid--list' : '';
$anyTeacherLabel = Text::_('COM_JLMS_CATALOG_ANY_TEACHER');
$anyPathwayLabel = Text::_('COM_JLMS_CATALOG_ANY_PATHWAY');
$categoryShowCover = CatalogOptions::enabled('catalog_show_cover');
$categoryShowSummary = CatalogOptions::enabled('catalog_show_summary');
$categoryCardTeachers = [];
$categoryCardEnrollmentStates = [];
$categoryCardPendingApprovals = [];
try {
    $categoryModel = $this->getModel();
    $categoryCardTeachers = $categoryModel->getCardTeachers($this->items);
    $categoryCardEnrollmentStates = $categoryModel->getCardEnrollmentStates($this->items);
    $categoryCardPendingApprovals = $categoryModel->getCardPendingApprovals(
        $this->items,
        $categoryCardEnrollmentStates
    );
} catch (\Throwable $exception) {
    // Keep the public category view available if optional card metadata cannot be loaded.
}
$hasActiveCategoryFilters = $this->search !== ''
    || $this->tagId > 0
    || $this->difficulty !== ''
    || $this->duration !== ''
    || $this->available === '1'
    || $this->teacherId > 0
    || $this->pathwayId > 0;
?>
<section id="jlms-category" class="jlms-category op-jdlearn-page op-jdlearn-page--category" data-category-id="<?= (int) $this->category->id ?>">
 <header id="jlms-category-header">
   <h1 id="jlms-category-title"><?= $this->escape($this->category->title) ?></h1></header>
 <div id="jlms-category-description"><?= (string) ($this->category->description ?? '') ?></div>
 <?php if ($this->showSubcategories) : ?>
 <section id="jlms-subcategories"><h2><?= Text::_('COM_JLMS_SUBCATEGORIES') ?></h2>
  <ul id="jlms-subcategories-list" class="jlms-category-grid"><?php foreach ($this->children as $child) : ?>
   <li id="jlms-subcategory-<?=
       (int) $child->id ?>" class="jlms-card jlms-category-card jlms-subcategory"><a href="<?=
       opJdlearnRoute('index.php?option=com_jlms&view=category&id=' . (int) $child->id) ?>"><?=
       $this->escape($child->title) ?></a></li>
                                                              <?php endforeach; ?></ul>
        <?php if (!$this->children) :
            ?><p id="jlms-subcategories-empty"><?= Text::_('COM_JLMS_NO_VISIBLE_CATEGORIES') ?></p><?php
        endif; ?>
  <nav id="jlms-subcategories-pagination" aria-label="<?=
      Text::_('COM_JLMS_SUBCATEGORIES') ?>"><?=
      $this->childrenPagination->getPagesLinks() ?></nav>
 </section>
 <?php endif; ?>
 <?php if ($this->showCourses) : ?>
 <section id="jlms-category-courses"><h2><?= Text::_('COM_JLMS_COURSES') ?></h2>
   <p><?= Text::_('COM_JLMS_CATEGORY_DESCENDANT_COURSES') ?></p>
        <?php if ($this->showFilters) : ?>
  <details id="op-jlms-category-filter-panel" class="op-jdlearn-filters"<?= $hasActiveCategoryFilters ? ' open' : '' ?>>
   <summary class="op-jdlearn-filters__summary"><span class="op-jdlearn-filters__label"><?= Text::_('TPL_OPERAPLUS_JDLEARN_FILTERS') ?></span></summary>
  <form id="jlms-category-catalog-filters" method="get" action="<?=
      opJdlearnRoute('index.php?option=com_jlms&view=category&id=' . (int) $this->category->id) ?>">
   <input type="hidden" name="option"
value="com_jlms"><input type="hidden"
name="view"
value="category"><input type="hidden"
name="id"
value="<?= (int) $this->category->id ?>">
   <?php if (opJdlearnCurrentItemid() > 0) : ?><input type="hidden" name="Itemid" value="<?= opJdlearnCurrentItemid() ?>"><?php endif; ?>
   <label for="jlms-category-catalog-search"><?= Text::_('COM_JLMS_CATALOG_SEARCH') ?></label>
   <input id="jlms-category-catalog-search" type="search" name="filter[search]" value="<?=
       $this->escape($this->search) ?>" maxlength="100">
            <?php if ($this->showOrder) : ?>
   <label for="jlms-category-catalog-order"><?= Text::_('COM_JLMS_CATALOG_ORDER') ?></label>
   <select id="jlms-category-catalog-order" name="filter[order]"><option value="editorial"<?=
       $this->order === 'editorial' ? ' selected' : '' ?>><?=
       Text::_('COM_JLMS_CATALOG_ORDER_EDITORIAL') ?></option><option value="recent"<?=
       $this->order === 'recent' ? ' selected' : '' ?>><?=
       Text::_('COM_JLMS_CATALOG_ORDER_RECENT') ?></option><option value="title"<?=
       $this->order === 'title' ? ' selected' : '' ?>><?=
       Text::_('COM_JLMS_CATALOG_ORDER_TITLE') ?></option><option value="duration"<?=
       $this->order === 'duration' ? ' selected' : '' ?>><?=
       Text::_('COM_JLMS_CATALOG_ORDER_DURATION') ?></option><option value="published"<?=
       $this->order === 'published' ? ' selected' : '' ?>><?=
       Text::_('COM_JLMS_CATALOG_ORDER_PUBLISHED') ?></option></select>
            <?php endif; ?>
   <label for="jlms-category-catalog-tag"><?= Text::_('COM_JLMS_CATALOG_TAG') ?></label>
   <select id="jlms-category-catalog-tag" name="filter[tag_id]">
   <option value="0"><?= Text::_('COM_JLMS_CATALOG_ALL_TAGS') ?></option><?php foreach ($this->tags as $tag) :
        $selectedTag = $this->tagId === (int) $tag->id ? ' selected' : '';
        ?><option value="<?= (int) $tag->id ?>"<?= $selectedTag ?>><?= $this->escape($tag->title) ?></option><?php
                     endforeach; ?></select>
<label for="jlms-category-catalog-difficulty"><?= Text::_('COM_JLMS_CATALOG_DIFFICULTY') ?></label>
   <select id="jlms-category-catalog-difficulty" name="filter[difficulty]"><option value=""><?=
       Text::_('COM_JLMS_CATALOG_ANY_DIFFICULTY') ?></option><option value="beginner"<?=
       $this->difficulty === 'beginner' ? ' selected' : '' ?>><?=
       Text::_('COM_JLMS_CATALOG_DIFFICULTY_BEGINNER') ?></option><option value="intermediate"<?=
       $this->difficulty === 'intermediate' ? ' selected' : '' ?>><?=
       Text::_('COM_JLMS_CATALOG_DIFFICULTY_INTERMEDIATE') ?></option><option value="advanced"<?=
       $this->difficulty === 'advanced' ? ' selected' : '' ?>><?=
       Text::_('COM_JLMS_CATALOG_DIFFICULTY_ADVANCED') ?></option></select>
   <label for="jlms-category-catalog-duration"><?= Text::_('COM_JLMS_CATALOG_DURATION') ?></label>
   <select id="jlms-category-catalog-duration" name="filter[duration]"><option value=""><?=
       Text::_('COM_JLMS_CATALOG_ANY_DURATION') ?></option><option value="under-30"<?=
       $this->duration === 'under-30' ? ' selected' : '' ?>><?=
       Text::_('COM_JLMS_CATALOG_DURATION_UNDER_30') ?></option><option value="30-60"<?=
       $this->duration === '30-60' ? ' selected' : '' ?>><?=
       Text::_('COM_JLMS_CATALOG_DURATION_30_60') ?></option><option value="61-120"<?=
       $this->duration === '61-120' ? ' selected' : '' ?>><?=
       Text::_('COM_JLMS_CATALOG_DURATION_61_120') ?></option><option value="over-120"<?=
       $this->duration === 'over-120' ? ' selected' : '' ?>><?=
       Text::_('COM_JLMS_CATALOG_DURATION_OVER_120') ?></option></select>
   <label for="jlms-category-catalog-available"><?= Text::_('COM_JLMS_CATALOG_AVAILABLE_ONLY') ?></label>
   <input id="jlms-category-catalog-available" type="checkbox" name="filter[available]" value="1"<?=
       $this->available === '1' ? ' checked' : '' ?>>
   <label for="jlms-category-catalog-layout"><?= Text::_('COM_JLMS_CATALOG_LAYOUT') ?></label>
   <select id="jlms-category-catalog-layout" name="filter[layout]"><option value="grid"<?=
       $this->layout === 'grid' ? ' selected' : '' ?>><?=
       Text::_('COM_JLMS_CATALOG_LAYOUT_GRID') ?></option><option value="list"<?=
       $this->layout === 'list' ? ' selected' : '' ?>><?=
       Text::_('COM_JLMS_CATALOG_LAYOUT_LIST') ?></option></select>
   <label for="jlms-category-catalog-teacher"><?= Text::_('COM_JLMS_CATALOG_TEACHER') ?></label>
   <select id="jlms-category-catalog-teacher" name="filter[teacher_id]">
   <option value="0"><?= $anyTeacherLabel ?></option><?php foreach ($this->teachers as $teacher) :
        $selectedTeacher = $this->teacherId === (int) $teacher->id ? ' selected' : '';
        $teacherTitle = $this->escape($teacher->title);
        ?><option value="<?= (int) $teacher->id ?>"<?= $selectedTeacher ?>><?= $teacherTitle ?></option><?php
                     endforeach; ?></select>
   <label for="jlms-category-catalog-pathway"><?= Text::_('COM_JLMS_CATALOG_PATHWAY') ?></label>
   <select id="jlms-category-catalog-pathway" name="filter[pathway_id]">
   <option value="0"><?= $anyPathwayLabel ?></option><?php foreach ($this->pathways as $pathway) :
        $selectedPathway = $this->pathwayId === (int) $pathway->id ? ' selected' : '';
        $pathwayTitle = $this->escape($pathway->title);
        ?><option value="<?= (int) $pathway->id ?>"<?= $selectedPathway ?>><?= $pathwayTitle ?></option><?php
                     endforeach; ?></select>
   <button type="submit"><?= Text::_('COM_JLMS_CATALOG_APPLY') ?></button>
  </form>
  </details>
        <?php endif; ?>
  <div id="jlms-category-course-grid" class="jlms-course-grid<?= $gridListClass ?>"
   data-layout="<?= $this->escape($this->layout) ?>"><?php foreach ($this->items as $item) :
       $presentation = [];
       try {
           $presentation = CoursePresentation::fromSnapshot((string) ($item->catalog_presentation_json ?? ''));
       } catch (\InvalidArgumentException | \JsonException $exception) {
           // An invalid historical snapshot cannot break the category page.
       }
       $cover = (string) ($presentation['image'] ?? '');
       $duration = (int) ($presentation['estimated_minutes'] ?? 0);
       $lessonCount = max(0, (int) ($item->lesson_count ?? 0));
       $enrollment = $categoryCardEnrollmentStates[(int) $item->id] ?? null;
       ?>
   <article id="jlms-course-card-<?= (int) $item->id ?>" class="jlms-card jlms-course-card" data-course-id="<?= (int) $item->id ?>">
        <?php if ($categoryShowCover) : ?>
    <div class="jlms-course-card__cover">
             <?php if ($cover !== '') : ?>
     <img src="<?= $this->escape(Uri::root() . implode('/', array_map('rawurlencode', explode('/', $cover)))) ?>"
      alt="<?= $this->escape((string) ($presentation['image_alt'] ?? '')) ?>" loading="lazy" decoding="async">
             <?php else : ?><span class="jlms-course-card__cover-placeholder" aria-hidden="true"></span><?php endif; ?>
     <a class="jlms-course-card__category" href="<?= opJdlearnRoute('index.php?option=com_jlms&view=category&id=' . (int) $item->catid) ?>"><?= $this->escape((string) ($item->category_title ?? $this->category->title)) ?></a>
    </div>
        <?php endif; ?>
    <div class="jlms-course-card__content">
        <?php if (!$categoryShowCover) : ?>
     <a class="jlms-course-card__category" href="<?= opJdlearnRoute('index.php?option=com_jlms&view=category&id=' . (int) $item->catid) ?>"><?= $this->escape((string) ($item->category_title ?? $this->category->title)) ?></a>
        <?php endif; ?>
     <h3 class="jlms-course-card__title"><a href="<?= opJdlearnRoute('index.php?option=com_jlms&view=course&id=' . (int) $item->id) ?>"><?= $this->escape($item->title) ?></a></h3>
        <?php if ($categoryShowSummary && trim((string) ($item->summary ?? '')) !== '') : ?>
     <p class="jlms-course-card__summary"><?= $this->escape(\Joomla\String\StringHelper::substr((string) $item->summary, 0, 300)) ?></p>
        <?php endif; ?>
        <?php if (!empty($categoryCardTeachers[(int) $item->id])) : ?>
     <p class="jlms-course-card__teachers"><span><?= Text::_('COM_JLMS_TEACHERS') ?>:</span>
           <?php foreach ($categoryCardTeachers[(int) $item->id] as $teacher) :
               $teacherImage = '';
               foreach (['contact_image', 'image'] as $imageField) {
                   $candidateImage = trim((string) ($teacher[$imageField] ?? ''));
                   if ($candidateImage === '') {
                       continue;
                   }
                   try {
                       $teacherImage = CourseArtwork::path($candidateImage);
                   } catch (\InvalidArgumentException $exception) {
                       $teacherImage = '';
                   }
                   if ($teacherImage !== '') {
                       break;
                   }
               }
               ?>
      <a class="jlms-course-card__teacher" href="<?= opJdlearnRoute('index.php?option=com_jlms&view=teacher&id=' . (int) $teacher['id']) ?>"><?php if ($teacherImage !== '') : ?><img src="<?= $this->escape(Uri::root() . implode('/', array_map('rawurlencode', explode('/', $teacherImage)))) ?>" alt="" loading="lazy" decoding="async"><?php endif; ?><?= $this->escape((string) $teacher['title']) ?></a>
           <?php endforeach; ?>
     </p>
        <?php endif; ?>
        <?php if ($enrollment !== null) :
           $learningLabel = [
               'not_started' => 'COM_JLMS_DASHBOARD_NOT_STARTED',
               'in_progress' => 'COM_JLMS_DASHBOARD_IN_PROGRESS',
               'completed' => 'COM_JLMS_DASHBOARD_COMPLETED',
           ][$enrollment['learning_state']] ?? 'COM_JLMS_DASHBOARD_NOT_STARTED';
           $accessLabel = [
               'language' => 'COM_JLMS_DASHBOARD_ACCESS_LANGUAGE',
               'unavailable' => 'COM_JLMS_DASHBOARD_ACCESS_UNAVAILABLE',
               'access' => 'COM_JLMS_DASHBOARD_ACCESS_ACCESS',
               'suspended' => 'COM_JLMS_DASHBOARD_ACCESS_SUSPENDED',
               'expired' => 'COM_JLMS_DASHBOARD_ACCESS_EXPIRED',
               'cancelled' => 'COM_JLMS_DASHBOARD_ACCESS_CANCELLED',
               'pending' => 'COM_JLMS_DASHBOARD_ACCESS_PENDING',
               'not_open' => 'COM_JLMS_DASHBOARD_ACCESS_NOT_OPEN',
           ][$enrollment['access']] ?? 'COM_JLMS_DASHBOARD_ACCESS_UNAVAILABLE';
           ?>
     <p class="jlms-course-card__learning-state"><?= Text::_($learningLabel) ?><?php if ($enrollment['access'] !== 'available') : ?> · <?= Text::_($accessLabel) ?><?php endif; ?></p>
        <?php endif; ?>
        <?php if ($enrollment === null && !empty($categoryCardPendingApprovals[(int) $item->id])) : ?>
     <p class="jlms-course-card__pending" role="status"><?= Text::_('COM_JLMS_COURSE_APPROVAL_PENDING') ?></p>
        <?php endif; ?>
        <?php $canEnroll = $enrollment === null
           && empty($categoryCardPendingApprovals[(int) $item->id])
           && (int) ($item->admissions_open ?? 0) === 1
           && (int) ($item->delivery_enabled ?? 0) === 1
           && in_array((string) ($item->enrollment_mode ?? ''), ['auto', 'approval'], true); ?>
        <?php if ($canEnroll) : ?>
     <p class="jlms-course-card__admission"><?= Text::_($item->enrollment_mode === 'approval' ? 'COM_JLMS_CATALOG_APPROVAL_REQUIRED' : 'COM_JLMS_CATALOG_AUTO_ENROLLMENT') ?></p>
        <?php endif; ?>
        <?php if ($lessonCount > 0 || $duration > 0) : ?>
     <p class="jlms-course-card__meta"><?php if ($lessonCount > 0) : ?><?= Text::plural('COM_JLMS_COURSE_LESSONS', $lessonCount) ?><?php endif; ?><?php if ($lessonCount > 0 && $duration > 0) : ?> · <?php endif; ?><?php if ($duration > 0) : $durationHours = intdiv($duration, 60); $durationMinutes = $duration % 60; if ($durationHours > 0) : ?><?= Text::sprintf('COM_JLMS_COURSE_CARD_DURATION_HOURS_MINUTES', $durationHours, $durationMinutes) ?><?php else : ?><?= Text::sprintf('COM_JLMS_COURSE_CARD_DURATION_MINUTES', $duration) ?><?php endif; endif; ?></p>
        <?php endif; ?>
        <?php if ($enrollment !== null && $enrollment['access'] === 'available' && (int) ($item->delivery_enabled ?? 0) === 1) : ?>
     <a class="jlms-course-card__action jlms-course-card__resume" href="<?= opJdlearnRoute('index.php?option=com_jlms&task=enrollment.resume&id=' . (int) $enrollment['id']) ?>"><?= Text::_($enrollment['completed'] ? 'COM_JLMS_DASHBOARD_REVIEW' : 'COM_JLMS_DASHBOARD_RESUME') ?></a>
        <?php else : ?>
     <a class="jlms-course-card__action" href="<?= opJdlearnRoute('index.php?option=com_jlms&view=course&id=' . (int) $item->id) ?>"><?= Text::_('COM_JLMS_CATALOG_VIEW_COURSE') ?></a>
        <?php endif; ?>
    </div>
   </article>
                <?php endforeach; ?></div>
        <?php if (!$this->items) :
            ?><p id="jlms-category-courses-empty"><?= Text::_('COM_JLMS_NO_PUBLISHED_COURSES') ?></p>
            <?php if ($this->showFilters && $hasActiveCategoryFilters) : ?>
    <p id="jlms-category-clear-filters"><a href="<?=
        opJdlearnRoute('index.php?option=com_jlms&view=category&id=' . (int) $this->category->id) ?>"><?=
        Text::_('COM_JLMS_CATALOG_CLEAR_FILTERS') ?></a></p>
            <?php endif; ?>
        <?php endif; ?>
  <nav id="jlms-category-courses-pagination" aria-label="<?=
      Text::_('COM_JLMS_PAGINATION') ?>"><?=
      $this->pagination->getPagesLinks() ?></nav>
 </section>
 <?php endif; ?>
 <a id="jlms-category-back" href="<?=
     opJdlearnRoute('index.php?option=com_jlms&view=categories') ?>"><?=
     Text::_('COM_JLMS_CATEGORIES') ?></a>
</section>
