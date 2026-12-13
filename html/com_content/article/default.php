<?php
/** Opera+ — Single course article override, Joomla 6. */
defined('_JEXEC') or die;
use Joomla\CMS\Router\Route;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
$item = $this->item;
$isCourse = strtolower((string) ($item->category_alias ?? '')) === 'corsi';
if (!$isCourse && \Joomla\CMS\Factory::getApplication()->getTemplate(true)->params->get('presentationMode', 'standard') === 'magazine') {
    $opContentMode = 'article';
    require __DIR__ . '/_magazine.php';
    return;
}
require_once __DIR__ . '/../../seo.php';
opSeoArticle($this->getDocument(), $item, \Joomla\CMS\Uri\Uri::root());
$styleParams = \Joomla\CMS\Factory::getApplication()->getTemplate(true)->params;
$operaTvCategory = (int) $styleParams->get('operaTvCategory', 0);
if (!$isCourse && $operaTvCategory > 0 && (int) ($item->catid ?? 0) === $operaTvCategory && $item->params->get('access-view', false) && is_string($item->text ?? null)) {
    require __DIR__ . '/opera-tv-article.php';
    return;
}
// Never reconstruct full article HTML from raw fields if Joomla has not prepared it.
if (!$isCourse || !$item->params->get('access-view', false) || !is_string($item->text ?? null)) {
    $core = JPATH_SITE . '/components/com_content/tmpl/article/default.php';
    require $core;
    return;
}
$escape = static fn($value) => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$images = json_decode((string) ($item->images ?? '{}')) ?: new stdClass();
$cover = opSeoUrl(($images->image_fulltext ?? '') ?: ($images->image_intro ?? ''), \Joomla\CMS\Uri\Uri::root());
$alt = (string) (($images->image_fulltext_alt ?? '') ?: ($images->image_intro_alt ?? $item->title));
$author = trim((string) ($item->created_by_alias ?? ''));
if ($author === '') { $author = trim((string) ($item->author ?? '')); }
$tags = $item->tags->itemTags ?? [];
?>
<article class="op-course-detail" itemscope itemtype="https://schema.org/Article">
 <header class="op-course-detail__header">
  <?php if (!empty($item->category_title) && (bool) $this->params->get('show_category', 1)) : ?>
  <p class="op-eyebrow op-course-detail__category"><?php echo $escape($item->category_title); ?></p>
  <?php endif; ?>
  <?php if ($author !== '') : ?><p class="op-course-detail__composer"><?php echo $escape($author); ?></p><?php endif; ?>
  <h1 class="op-course-detail__title" itemprop="headline"><?php echo $escape($item->title); ?></h1>
  <?php if ($tags) : ?><div class="op-course-detail__tags" aria-label="Tag">
   <?php foreach ($tags as $tag) : ?><span class="op-course-tag"><?php echo $escape($tag->title ?? ''); ?></span><?php endforeach; ?>
  </div><?php endif; ?>
 </header>
 <?php if ($cover !== '') : ?><img class="op-course-detail__image" src="<?php echo $escape($cover); ?>" alt="<?php echo $escape($alt); ?>" itemprop="image" /><?php endif; ?>
 <div class="op-course-detail__body" itemprop="articleBody">
  <?php echo $item->text; ?>
 </div>
</article>