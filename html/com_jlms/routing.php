<?php

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Router\Route;

if (!function_exists('opJdlearnCurrentItemid')) {
    function opJdlearnCurrentItemid(): int
    {
        $app = Factory::getApplication();
        $itemId = $app->input->getInt('Itemid');

        if ($itemId > 0) {
            return $itemId;
        }

        $activeMenuItem = $app->getMenu()->getActive();

        return $activeMenuItem ? (int) $activeMenuItem->id : 0;
    }
}

if (!function_exists('opJdlearnRoute')) {
    function opJdlearnRoute(string $url, bool $xhtml = true): string
    {
        $itemId = opJdlearnCurrentItemid();
        $scheme = parse_url($url, PHP_URL_SCHEME);
        $host = parse_url($url, PHP_URL_HOST);

        if (
            $itemId > 0
            && $scheme === null
            && $host === null
            && !preg_match('/(?:^|[?&])Itemid=/i', $url)
        ) {
            $fragment = '';
            $fragmentPosition = strpos($url, '#');

            if ($fragmentPosition !== false) {
                $fragment = substr($url, $fragmentPosition);
                $url = substr($url, 0, $fragmentPosition);
            }

            $url .= (str_contains($url, '?') ? '&' : '?') . 'Itemid=' . $itemId . $fragment;
        }

        return Route::_($url, $xhtml);
    }
}
