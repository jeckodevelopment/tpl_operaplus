<?php

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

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
?>
<section id="jlms-dashboard" class="jlms-dashboard jlms-learner-overview op-jdlearn-page op-jdlearn-page--dashboard">
 <?php $currentView = 'dashboard';
    require __DIR__ . '/../dashboard/_personal_navigation.php'; ?>
 <header id="jlms-dashboard-header">
  <h1><?= $this->escape($opJlmsDashboardTitle) ?></h1>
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
  <section class="jlms-card jlms-dashboard-stat" aria-labelledby="jlms-summary-certificates-title">
   <h2 id="jlms-summary-certificates-title"><?= Text::_('COM_JLMS_MY_CERTIFICATES') ?></h2>
   <strong class="jlms-dashboard-stat__value"><?= (int) $this->certificateCount ?></strong>
   <a href="<?= Route::_('index.php?option=com_jlms&view=mycertificates') ?>"><?= Text::_('COM_JLMS_MY_CERTIFICATES') ?></a>
  </section>
 </div>
 <div id="jlms-dashboard-feature-grid">
 <?php if ($this->summary['latest'] !== null) : ?>
        <?php $recent = $this->summary['latest']; ?>
  <section id="jlms-dashboard-latest" class="jlms-dashboard-group" aria-labelledby="jlms-dashboard-latest-title">
   <h2 id="jlms-dashboard-latest-title"><?= Text::_('COM_JLMS_MY_TRAINING_CONTINUE') ?></h2>
   <p><?= $this->escape($recent['title'] !== '' ? $recent['title']
       : Text::_('COM_JLMS_DASHBOARD_HISTORICAL_COURSE')) ?></p>
        <?php if ($recent['percent'] !== null) : ?>
    <p><?= Text::_('COM_JLMS_LEARNING_PROGRESS') ?>: <?= (int) $recent['percent'] ?>%</p>
        <?php endif; ?>
   <a id="jlms-dashboard-resume" href="<?=
        Route::_('index.php?option=com_jlms&task=enrollment.resume&id=' . (int) $recent['id']) ?>"><?=
        Text::_('COM_JLMS_DASHBOARD_RESUME') ?></a>
  </section>
 <?php endif; ?>

  <section id="jlms-dashboard-certificates" class="jlms-dashboard-group" aria-labelledby="jlms-dashboard-certificates-title">
   <h2 id="jlms-dashboard-certificates-title"><?= Text::_('COM_JLMS_MY_CERTIFICATES') ?></h2>
   <p><?= Text::sprintf('COM_JLMS_MY_CERTIFICATES_COUNT', (int) $this->certificateCount) ?></p>
   <a id="jlms-dashboard-certificates-link" href="<?= Route::_('index.php?option=com_jlms&view=mycertificates') ?>"><?= Text::_('COM_JLMS_MY_CERTIFICATES') ?></a>
  </section>
 </div>
 <?php if (
    (int) $this->summary['not_started'] + (int) $this->summary['in_progress'] + (int) $this
     ->summary['completed'] === 0
) : ?>
  <p id="jlms-dashboard-empty"><?= Text::_('COM_JLMS_MY_TRAINING_EMPTY') ?></p>
 <?php endif; ?>
 <a id="jlms-dashboard-catalog"
    href="<?= Route::_('index.php?option=com_jlms&view=courses') ?>"><?= Text::_('COM_JLMS_ALL_COURSES') ?></a>
</section>
