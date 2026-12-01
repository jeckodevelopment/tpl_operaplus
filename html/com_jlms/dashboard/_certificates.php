<?php

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
require_once dirname(__DIR__) . '/routing.php';
?>
<div id="jlms-my-certificates-list" class="jlms-my-course-grid">
 <?php foreach ($certificates as $certificate) : ?>
 <article class="jlms-card jlms-my-course jlms-certificate-card">
   <div class="jlms-certificate-card__info">
   <h3><?= $this->escape($certificate['title']) ?></h3>
   <p class="jlms-certificate-card__detail"><?= Text::_('COM_JLMS_CERTIFICATE_ISSUED') ?>: <?= $this->escape($certificate['issued_at']) ?></p>
   <p class="jlms-certificate-card__detail"><?= Text::_('COM_JLMS_CERTIFICATE_CODE') ?>: <?= $this->escape($certificate['serial']) ?></p>
  </div>
  <span class="jlms-certificate-card__mark" aria-hidden="true">✓</span>
        <?php if ($certificate['status'] === 'ready' || $certificate['status'] === 'pending_render') : ?>
   <a class="jlms-my-course__action jlms-certificate-card__download" href="<?=
        opJdlearnRoute('index.php?option=com_jlms&task=certificate.download&enrollment_id='
       . (int) $certificate['enrollment_id']) ?>"><?= Text::_('COM_JLMS_CERTIFICATE_DOWNLOAD') ?></a>
        <?php endif; ?>
 </article>
 <?php endforeach; ?>
</div>
