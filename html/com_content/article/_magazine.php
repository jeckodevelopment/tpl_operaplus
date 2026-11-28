<?php
defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;

$opStyle = Factory::getApplication()->getTemplate(true)->params;
$opOriginalLayout = $this->getLayout();
$opMode = in_array($opContentMode, ['article', 'longform', 'interview', 'review'], true) ? $opContentMode : 'article';
$opEnabled = $opStyle->get('presentationMode', 'standard') === 'magazine'
    && strtolower((string) ($this->item->category_alias ?? '')) !== 'corsi';
$this->setLayout('default');
try {
    if (!$opEnabled) {
        require __DIR__ . '/default.php';
        return;
    }
    require_once __DIR__ . '/../../seo.php';
    opSeoArticle($this->getDocument(), $this->item, \Joomla\CMS\Uri\Uri::root());
    require_once __DIR__ . '/../../magazine/content.php';
    $opEvent = $this->item->event;
    $opAfterTitle = $opEvent->afterDisplayTitle ?? '';
    $opArticleText = $this->item->text;
    if ($this->item->params->get('access-view') && str_contains((string) $opArticleText, 'class="op-editorial-box"')) {
        $this->getDocument()->getWebAssetManager()->useStyle('template.operaplus.editorial-boxes');
    }
    $opOriginalMinutes = $this->item->opMagazineReadingMinutes ?? null;
    $opOriginalByline = $this->item->opMagazineArticleByline ?? null;
    $this->item->opMagazineArticleByline = true;
    $opMinutes = 0;
    if ($this->item->params->get('access-view') && $opStyle->get('magazineReadingTime', 1)) {
        $opMinutes = opMagazineReadingMinutes((string) ($this->item->text ?? ''), (int) $opStyle->get('magazineReadingSpeed', 200));
        if ($opMinutes > 0) {
            $p = $this->item->params;
            $hasInfo = $p->get('show_modify_date') || $p->get('show_publish_date') || $p->get('show_create_date') || $p->get('show_hits') || $p->get('show_category') || $p->get('show_parent_category') || $p->get('show_author') || (\Joomla\CMS\Language\Associations::isEnabled() && $p->get('show_associations'));
            if ($hasInfo) {
                $this->item->opMagazineReadingMinutes = $opMinutes;
            } else {
                $opEvent->afterDisplayTitle = $opAfterTitle . '<p class="op-mag-reading-time op-mag-byline--standalone">' . htmlspecialchars(Text::plural('TPL_OPERAPLUS_MAG_READING_MINUTES', $opMinutes), ENT_QUOTES, 'UTF-8') . '</p>';
            }
        }
    }
    if ($opMode === 'review' && $this->item->params->get('access-view')) {
        require_once __DIR__ . '/../../magazine/review.php';
        $fields = \Joomla\Component\Fields\Administrator\Helper\FieldsHelper::getFields('com_content.article', $this->item, false);
        $levels = Factory::getApplication()->getIdentity()->getAuthorisedViewLevels();
        $rows = opMagazineReviewRows(array_values(array_filter($fields ?: [], static fn ($field) => in_array((int) ($field->access ?? 0), $levels, true))));
        if ($rows) {
            $e = static fn ($v): string => htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $panel = '<section class="op-mag-review" aria-label="' . $e(Text::_('TPL_OPERAPLUS_MAG_REVIEW_FACTS')) . '"><h2>' . $e(Text::_('TPL_OPERAPLUS_MAG_REVIEW_FACTS')) . '</h2><dl>';
            foreach ($rows as $name => $value) {
                $panel .= '<dt>' . $e(Text::_('TPL_OPERAPLUS_MAG_REVIEW_' . strtoupper($name))) . '</dt><dd>';
                $panel .= $name === 'date' ? '<time datetime="' . $e($value) . '">' . $e($value) . '</time>' : nl2br($e($value), false);
                $panel .= '</dd>';
            }
            // Append to the authorised body, before native after-content events and related modules.
            $this->item->text = $opArticleText . $panel . '</dl></section>';
        }
    }
    require_once __DIR__ . '/../../magazine/context.php';
    $opMasthead = opMagazineRegisterMasthead(Factory::getApplication());
    $opOriginalViewParams = $this->params;
    $opOriginalItemParams = $this->item->params;
    // Joomla's native article layout uses H2 when show_page_heading is enabled.
    // A category Itemid may inherit that option even without an internal masthead.
    // The article owns the H1; a directly assigned menu banner is contextual only.
    $this->params = clone $this->params;
    $this->params->set('show_page_heading', 0);
    $this->item->params = clone $this->item->params;
    $this->item->params->set('show_title', 1);
    if ($opMasthead) {
        $opMasthead['articleContext'] = true;
        if (trim((string) $this->item->title) === $opMasthead['title']) {
            $opMasthead['title'] = '';
        }
        Factory::getApplication()->set('operaplus.menuMasthead', $opMasthead);
    }
    echo '<div class="op-mag-article op-mag-article--' . $opMode . '">';
    $opOriginalImages = $this->item->images;
    try {
        $this->item->images = opMagazineArticleImages(
            (string) $opOriginalImages,
            (bool) $opStyle->get('magazineIntroImageFallback', 1),
            (bool) $this->item->params->get('access-view', false),
            \Joomla\CMS\Uri\Uri::root()
        );
        require JPATH_SITE . '/components/com_content/tmpl/article/default.php';
    } finally {
        $this->item->images = $opOriginalImages;
        $opEvent->afterDisplayTitle = $opAfterTitle;
        $this->item->text = $opArticleText;
        if ($opOriginalMinutes === null) { unset($this->item->opMagazineReadingMinutes); }
        else { $this->item->opMagazineReadingMinutes = $opOriginalMinutes; }
        if ($opOriginalByline === null) { unset($this->item->opMagazineArticleByline); }
        else { $this->item->opMagazineArticleByline = $opOriginalByline; }
        $this->params = $opOriginalViewParams;
        $this->item->params = $opOriginalItemParams;
    }
    echo '</div>';
} finally {
    $this->setLayout($opOriginalLayout);
}
