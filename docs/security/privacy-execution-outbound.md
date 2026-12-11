# Privacy, execution and outbound HTTP — review increment

- Do not generate template SEO/Open Graph metadata on Joomla account views and JD Learn private/non-indexable views; mark those views noindex/nofollow.
- Public request-derived canonical URLs retain only explicitly known scalar routing and archive parameters. Existing canonical links supplied by Joomla/SEO plugins remain owned by those providers.
- Core JD Learn controller already marks private views no-store and noindex; mail consent revocation uses no-referrer. Template changes do not replace those server protections.
- PHP includes reviewed are fixed native layout paths or local template helpers; native Joomla extension/layout configuration and filesystem permissions remain trust boundaries. No arbitrary code execution demonstrated.
- Browser URLs are not server-side HTTP fetches. External embeds and image referrer behavior, cache configuration, restricted user pages and headers require runtime verification.

Acceptance: public editorial/courses SEO continues to work, private learning/account pages do not receive template-generated canonical/OG tags, unknown query parameters omitted. Verify on installed Joomla with core components, SEO plugins and page cache enabled where applicable. No production deployment.
