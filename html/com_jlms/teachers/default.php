<?php

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;
require_once dirname(__DIR__) . '/routing.php';
?>
<section id="jlms-teachers" class="jlms-catalog jlms-teachers-catalog op-jdlearn-page op-jdlearn-page--teachers">
 <header id="jlms-teachers-header"><h1><?= Text::_('COM_JLMS_TEACHERS') ?></h1></header>
 <div id="jlms-teacher-grid" class="jlms-course-grid">
 <?php foreach ($this->items as $teacher) :
        $params = json_decode((string) ($teacher->params_json ?? '{}'), true);
        $params = is_array($params) ? $params : [];
        $image = (string) ($teacher->image ?? '');
     // Only local media paths can be emitted by public templates.
        $validImage = $image !== '' && !str_starts_with($image, '/') && !str_contains($image, '..')
         && !preg_match('/[\\\\:\\x00-\\x1f?#]/', $image);
        $summary = trim((string) ($teacher->bio ?? ''));
        ?>
  <article class="jlms-card jlms-course-card jlms-teacher-card">
   <div class="jlms-teacher-card__cover" aria-hidden="true"></div>
   <div class="jlms-teacher-card__content">
    <div class="jlms-teacher-card__identity<?= $validImage ? ' jlms-teacher-card__identity--with-portrait' : '' ?>">
        <?php if ($validImage) : ?>
     <img class="jlms-teacher-card__portrait" src="<?= $this->escape(Uri::root()
       . implode('/', array_map('rawurlencode', explode('/', $image)))) ?>"
       alt="<?= !empty($params['image_decorative']) ? '' : $this->escape((string) ($params['image_alt'] ?? '')) ?>"
       loading="lazy" decoding="async">
        <?php endif; ?>
     <h2 class="jlms-teacher-card__title"><a href="<?= opJdlearnRoute('index.php?option=com_jlms&view=teacher&id='
        . (int) $teacher->id) ?>"><?= $this->escape($teacher->title) ?></a></h2>
    </div>
        <?php if ($summary !== '') : ?>
     <p class="jlms-teacher-card__summary"><?= $this
       ->escape(\Joomla\String\StringHelper::substr(strip_tags($summary), 0, 180)) ?></p>
        <?php endif; ?>
    <a class="jlms-teacher-card__profile" href="<?= opJdlearnRoute('index.php?option=com_jlms&view=teacher&id='
        . (int) $teacher->id) ?>" aria-label="<?= $this->escape($teacher->title) ?>">→</a>
   </div>
  </article>
 <?php endforeach; ?>
 <?php if (!$this->items) :
        ?><p id="jlms-teachers-empty"><?= Text::_('COM_JLMS_TEACHERS_EMPTY') ?></p><?php
 endif; ?>
 </div>
 <nav id="jlms-teachers-pagination" aria-label="<?= Text::_('COM_JLMS_PAGINATION') ?>"><?= $this->pagination
     ->getPagesLinks() ?></nav>
</section>
