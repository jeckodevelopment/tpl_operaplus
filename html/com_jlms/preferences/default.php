<?php

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
require_once dirname(__DIR__) . '/routing.php';
?>
<section id="jlms-preferences-view" class="jlms-dashboard jlms-preferences-view op-jdlearn-page op-jdlearn-page--preferences">
 <?php $currentView = 'preferences';
    require __DIR__ . '/../dashboard/_personal_navigation.php'; ?>
 <header><h1><?= Text::_('COM_JLMS_PREFERENCES') ?></h1></header>
 <?php require __DIR__ . '/../dashboard/_preferences.php'; ?>
 <a href="<?= opJdlearnRoute('index.php?option=com_jlms&view=mycourses') ?>"><?= Text::_('COM_JLMS_MY_COURSES') ?></a>
</section>
