<?php
/** Opera+ TV category layout. */
defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\Component\Content\Site\Helper\RouteHelper;
use Joomla\Component\Fields\Administrator\Helper\FieldsHelper;

$category = $this->category ?? null;
require_once __DIR__ . '/../../seo.php';
$items = array_merge((array) ($this->lead_items ?? []), (array) ($this->intro_items ?? []), (array) ($this->link_items ?? []));
$app = Factory::getApplication();
$doc = $this->getDocument();
$wa = $doc->getWebAssetManager();
$wa->useStyle('template.operaplus.opera-tv')->useScript('template.operaplus.opera-tv-script');
$escape = static fn($value) => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$styleParams = $app->getTemplate(true)->params;
$columnCount = (int) ($this->params->get('num_columns', 2) ?? 2);
$columnCount = max(1, min(6, $columnCount ?: 2));
$configuredTags = array_filter(array_map('intval', (array) $styleParams->get('operaTvFilterTags', [])));
$tagIdFor = static fn($tag): int => (int) ($tag->tag_id ?? $tag->id ?? 0);
$getVideoId = static function ($url) {
    $parts = parse_url(trim((string) $url));
    if (!$parts || strtolower((string) ($parts['scheme'] ?? '')) !== 'https') return '';
    $host = strtolower((string) ($parts['host'] ?? ''));
    if (isset($parts['user']) || isset($parts['pass'])) return '';
    $id = '';
    if ($host === 'youtu.be') $id = trim((string) ($parts['path'] ?? ''), '/');
    elseif (in_array($host, ['youtube.com','www.youtube.com','m.youtube.com'], true)) {
        $path = trim((string) ($parts['path'] ?? ''), '/');
        if ($path === 'watch') { parse_str((string) ($parts['query'] ?? ''), $query); $id = $query['v'] ?? ''; }
        if (preg_match('~^(?:embed|shorts|live)/([A-Za-z0-9_-]{11})~', $path, $m)) $id = $m[1];
    }
    return preg_match('/^[A-Za-z0-9_-]{11}$/', (string) $id) ? $id : '';
};
?>
<section class="op-tv" aria-label="<?php echo $escape($category->title ?? ''); ?>">
  <header class="op-tv__header">
    <h1><?php echo $escape($category->title ?? ''); ?></h1>
    <?php if (!empty($category->description)) : ?><div class="op-tv__description"><?php echo $category->description; ?></div><?php endif; ?>
  </header>
  <?php
  $availableTags = [];
  foreach ($items as $item) foreach (($item->tags->itemTags ?? []) as $tag) {
      $tagId = $tagIdFor($tag);
      if ($tagId > 0 && in_array($tagId, $configuredTags, true)) $availableTags[$tagId] = (string) ($tag->title ?? '');
  }
  asort($availableTags, SORT_NATURAL | SORT_FLAG_CASE);
  ?>
  <?php if ($availableTags) : ?>
  <nav class="op-tv__filters" aria-label="<?php echo $escape(Text::_('TPL_OPERAPLUS_TV_FILTER_LABEL')); ?>">
    <button type="button" class="op-tv__filter is-active" data-tv-filter="all" aria-pressed="true"><?php echo $escape(Text::_('TPL_OPERAPLUS_TV_FILTER_ALL')); ?></button>
    <?php foreach ($availableTags as $tagId => $title) : ?><button type="button" class="op-tv__filter" data-tv-filter="<?php echo (int) $tagId; ?>" aria-pressed="false"><?php echo $escape($title); ?></button><?php endforeach; ?>
  </nav>
  <?php endif; ?>
  <div class="op-tv__grid op-tv__grid--columns-<?php echo $columnCount; ?>">
  <?php foreach ($items as $item) :
      if (empty($item->params) || !$item->params->get('access-view', false)) continue;
      $fields = FieldsHelper::getFields('com_content.article', $item, false);
      $youtubeUrl = '';
      foreach ($fields as $field) if (($field->name ?? '') === 'opera-tv-youtube') { $youtubeUrl = (string) ($field->value ?? ''); break; }
      $videoId = $getVideoId($youtubeUrl);
      $images = json_decode((string) ($item->images ?? '{}')) ?: new stdClass();
      $thumb = $videoId ? 'https://i.ytimg.com/vi/' . $videoId . '/hqdefault.jpg' : opSeoUrl($images->image_intro ?? '', \Joomla\CMS\Uri\Uri::root());
      $tags = $item->tags->itemTags ?? [];
      $ids = [];
      foreach ($tags as $tag) {
          $tagId = $tagIdFor($tag);
          if ($tagId > 0 && in_array($tagId, $configuredTags, true)) $ids[] = $tagId;
      }
      $url = Route::_(RouteHelper::getArticleRoute((int) $item->id, (int) $item->catid, (string) ($item->language ?? '*')));
      $until = !empty($item->publish_down) && $item->publish_down !== '0000-00-00 00:00:00' ? HTMLHelper::_('date', $item->publish_down, Text::_('DATE_FORMAT_LC4')) : '';
  ?>
    <article class="op-tv-card" data-tv-tags="<?php echo $escape(implode(',', $ids)); ?>">
      <a class="op-tv-card__cover" href="<?php echo $escape($url); ?>" aria-label="<?php echo $escape(Text::sprintf('TPL_OPERAPLUS_TV_OPEN_VIDEO', $item->title)); ?>">
        <?php if ($thumb !== '') : ?><img src="<?php echo $escape($thumb); ?>" alt="" loading="lazy" /><?php endif; ?>
        <span class="op-tv-card__play" aria-hidden="true">▶</span>
      </a>
      <div class="op-tv-card__body">
        <h2 class="op-tv-card__title"><a href="<?php echo $escape($url); ?>"><?php echo $escape($item->title); ?></a></h2>
        <?php if ($tags) : ?><ul class="op-tv-card__tags" aria-label="<?php echo $escape(Text::_('TPL_OPERAPLUS_TV_FILTER_LABEL')); ?>"><?php foreach ($tags as $tag) : $tagId = $tagIdFor($tag); if ($configuredTags && !in_array($tagId, $configuredTags, true)) continue; ?><li><?php echo $escape($tag->title ?? ''); ?></li><?php endforeach; ?></ul><?php endif; ?>
        <?php if ($until !== '') : ?><p class="op-tv-card__until"><?php echo $escape(Text::sprintf('TPL_OPERAPLUS_TV_AVAILABLE_UNTIL', $until)); ?></p><?php endif; ?>
      </div>
    </article>
  <?php endforeach; ?>
  </div>
  <p class="op-tv__empty" hidden><?php echo $escape(Text::_('TPL_OPERAPLUS_TV_EMPTY')); ?></p>
  <?php if (!empty($this->pagination) && $this->pagination->pagesTotal > 1) : ?><nav class="op-tv__pagination" aria-label="<?php echo $escape(Text::_('TPL_OPERAPLUS_COURSE_PAGES')); ?>"><?php echo $this->pagination->getPagesLinks(); ?></nav><?php endif; ?>
</section>