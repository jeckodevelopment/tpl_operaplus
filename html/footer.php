<?php
defined('_JEXEC') or die;

/** Empty and missing settings both mean no published association information. */
function opFooterValues($params): array
{
    $values = [];
    foreach (['footerHeading','footerTaxId','footerAddress','footerEmail','footerPec','footerText'] as $key) {
        $values[$key] = trim((string) $params->get($key, ''));
    }
    foreach (['footerEmail','footerPec'] as $key) {
        if (!filter_var($values[$key], FILTER_VALIDATE_EMAIL)) {
            $values[$key] = '';
        }
    }
    return $values;
}

function opFooterHasDetails(array $values): bool
{
    foreach (['footerHeading','footerTaxId','footerAddress','footerEmail','footerPec'] as $key) {
        if ($values[$key] !== '') {
            return true;
        }
    }
    return false;
}

function opFooterDetailsHtml(array $values): string
{
    $e = static fn ($v): string => htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $html = '';
    if ($values['footerHeading'] !== '') {
        $html .= '<strong>' . $e($values['footerHeading']) . '</strong>';
    }
    foreach (['footerTaxId' => 'C.F. ', 'footerAddress' => 'Sede legale: '] as $key => $label) {
        if ($values[$key] !== '') {
            $html .= '<p>' . $label . $e($values[$key]) . '</p>';
        }
    }
    foreach (['footerEmail' => '', 'footerPec' => 'PEC: '] as $key => $label) {
        if ($values[$key] !== '') {
            $html .= '<p>' . $label . '<a href="mailto:' . $e($values[$key]) . '">' . $e($values[$key]) . '</a></p>';
        }
    }
    return $html;
}
