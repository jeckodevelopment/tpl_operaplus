# Native Joomla override security contracts

Course article overrides require the native prepared article text; do not concatenate raw intro/full text as a fallback. Restricted Magazine category items delegate to Joomla's original item layout (including native teaser and login behavior). The existing native layout, menu, article model and JD Learn controller remain responsible for authorization, publication and mutation checks.

Regression fixtures verify restricted and missing-preparation fallback and authorized prepared rendering. These fixtures are not a replacement for live Joomla acceptance. Check Magazine cards, restricted articles, course pages, menu routing, editor/admin preview, and native plugin events. No modifications to Joomla core, JD Learn or production.
