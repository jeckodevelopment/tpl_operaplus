<?php

declare(strict_types=1);

\defined('_JEXEC') or die;

// Replace the old copied layout during template upgrades. JD Learn owns all
// classroom markup and actions; Opera+ only styles the native DOM.
require JPATH_SITE . '/components/com_jlms/tmpl/classroom/default.php';
