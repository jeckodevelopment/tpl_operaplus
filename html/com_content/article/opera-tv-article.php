<?php
/** Opera+ TV article layout. */
defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;

$item = $this->item ?? null;
if (!$item) {
    return;
}

$escape = static fn($value) => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$this->getDocument()->getWebAssetManager()->useStyle('template.operaplus.opera-tv');
$tags = $item->tags->itemTags ?? [];
$until = !empty($item->publish_down) && $item->publish_down !== '0000-00-00 00:00:00' ? HTMLHelper::_('date', $item->publish_down, Text::_('DATE_FORMAT_LC4')) : '';
?>
<article class="op-tv-article">
  <header class="op-tv-article__header">
    <h1><?php echo $escape($item->title); ?></h1>
    <?php if ($tags) : ?><ul class="op-tv-article__tags" aria-label="<?php echo $escape(Text::_('TPL_OPERAPLUS_TV_FILTER_LABEL')); ?>"><?php foreach ($tags as $tag) : ?><li><?php echo $escape($tag->title ?? ''); ?></li><?php endforeach; ?></ul><?php endif; ?>
    <?php if ($until !== '') : ?><p class="op-tv-article__until"><?php echo $escape(Text::sprintf('TPL_OPERAPLUS_TV_AVAILABLE_UNTIL', $until)); ?></p><?php endif; ?>
  </header>
  <div class="op-tv-article__body"><?php echo $item->text; ?></div>
</article>