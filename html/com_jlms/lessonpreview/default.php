<?php

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
require_once dirname(__DIR__) . '/routing.php';

$course = $this->item['course'];
$lesson = $this->item['lesson'];
$materials = $this->item['materials']['items'] ?? [];
?>
<article id="jlms-public-lesson-preview" class="jlms-course op-jdlearn-page op-jdlearn-page--lesson-preview" data-course-id="<?= (int) $course->id ?>">
 <p class="alert alert-info"><?= Text::_('COM_JLMS_PUBLIC_PREVIEW_NOTICE') ?></p>
 <div id="jlms-public-preview-content">
  <h1><?= $this->escape($lesson->title) ?></h1>
  <div class="jlms-lesson__body"><?= $lesson->body /* Filtered when saved by the authoring service. */ ?></div>
 </div>
 <aside id="jlms-public-preview-sidebar">
  <h2><?= $this->escape($course->title) ?></h2>
  <?php if ($materials !== []) : ?>
  <section class="jlms-public-preview-materials"><h3><?= Text::_('COM_JLMS_PUBLIC_PREVIEW_MATERIALS') ?></h3>
   <ul><?php foreach ($materials as $material) :
        ?><li><a href="<?=
             opJdlearnRoute('index.php?option=com_jlms&task=attachment.publiclessonpreview&format=raw&course_id='
            . (int) $course->id . '&lesson_id=' . (int) $lesson->id . '&id=' . (int) $material->id) ?>"><?= $this
            ->escape($material->title) ?></a><?php if ($material->description !== '') :
    ?> — <?= $this->escape($material->description) ?><?php
            endif; ?></li><?php
      endforeach; ?></ul>
  </section>
  <?php endif; ?>
  <a href="<?= opJdlearnRoute('index.php?option=com_jlms&view=course&id=' . (int) $course->id) ?>"><?= Text::_('COM_JLMS_BACK_TO_COURSE') ?></a>
 </aside>

</article>
