<?php
\defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Jlms\Component\Jlms\Administrator\Application\CoursePresentation;
?>
<section id="jlms-teacher-profile" class="op-jdlearn-page op-jdlearn-page--teacher">
 <?php if ($this->getLayout() !== 'courses') : ?>
 <header class="jlms-teacher-profile__hero<?= empty($this->profile->image) ? ' jlms-teacher-profile__hero--no-image' : '' ?>">
  <div class="jlms-teacher-profile__identity">
   <h1><?= $this->escape($this->profile->title) ?></h1>
   <?php if ($this->canEditProfile) : ?>
   <p class="jlms-teacher-profile__edit"><a href="<?= Route::_('index.php?option=com_jlms&task=teacher.edit&id='
       . (int) $this->profile->id) ?>"><?= Text::_('COM_JLMS_TEACHER_EDIT_PROFILE') ?></a></p>
   <?php endif; ?>
   <div id="jlms-teacher-presentation"><?=
       $this->profile->bio /* Filtered before and after native content preparation. */ ?></div>
  </div>
  <?php if ($this->profile->image) :
      $imageParams = json_decode($this->profile->params_json, true); ?>
   <img src="<?= $this->escape(\Joomla\CMS\Uri\Uri::root(true) . '/' . $this->profile->image) ?>"
        alt="<?= $this->escape($imageParams['image_alt'] ?? '') ?>" loading="lazy">
  <?php endif; ?>
 </header>
 <dl id="jlms-teacher-fields">
  <?php foreach ($this->profile->fields as $field) : ?>
   <?php if ((string) $field->value === '') { continue; } ?>
   <div><dt><?= $this->escape($field->label) ?></dt><dd><?=
       CoursePresentation::html((string) $field->value) ?></dd></div>
  <?php endforeach; ?>
 </dl>
 <?php else : ?>
  <h1><?= $this->escape($this->profile->title) ?></h1>
 <?php endif; ?>
 <section class="jlms-teacher-profile__courses">
  <h2><?= Text::_('COM_JLMS_TEACHER_COURSES') ?></h2>
  <?php if ($this->items) : ?>
  <ul id="jlms-teacher-courses">
   <?php foreach ($this->items as $course) : ?>
    <li><a href="<?= Route::_('index.php?option=com_jlms&view=course&id=' . (int) $course->id) ?>"><?=
        $this->escape($course->title) ?></a></li>
   <?php endforeach; ?>
  </ul>
  <?php else : ?>
   <p><?= Text::_('COM_JLMS_TEACHER_NO_COURSES') ?></p>
  <?php endif; ?>
 </section>
 <?= $this->pagination->getPagesLinks() ?>
</section>
