<?php

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
require_once dirname(__DIR__) . '/routing.php';
?>
<section id="jlms-my-certificates-view" class="jlms-dashboard jlms-my-certificates-view op-jdlearn-page op-jdlearn-page--my-certificates">
 <?php $currentView = 'mycertificates';
    require __DIR__ . '/../dashboard/_personal_navigation.php'; ?>
 <header><h1><?= Text::_('COM_JLMS_MY_CERTIFICATES') ?></h1>
  <p><?= Text::sprintf('COM_JLMS_MY_CERTIFICATES_COUNT', count($this->items)) ?></p>
 </header>
 <?php if ($this->items) : ?>
        <?php $certificates = $this->items;
        require __DIR__ . '/../dashboard/_certificates.php'; ?>
 <?php else : ?>
  <p><?= Text::_('COM_JLMS_MY_CERTIFICATES_EMPTY') ?></p>
 <?php endif; ?>
 <a href="<?= opJdlearnRoute('index.php?option=com_jlms&view=mycourses') ?>"><?= Text::_('COM_JLMS_MY_COURSES') ?></a>
</section>
