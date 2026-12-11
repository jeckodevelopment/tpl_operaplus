# HTTP headers and CSP compatibility

The validated dynamic theme CSS now uses Joomla Web Asset Manager (addInlineStyle) instead of a raw style element. This allows native Joomla CSP nonce/hash handling when configured. Theme values and existing CSS defaults remain unchanged.

## Deployment acceptance (not automatically applied)

Use Joomla System – HTTP Headers as the single policy owner, coordinated with the webserver. Test CSP in report-only mode before enforcement. Verify native styles, navigation, Magazine, Atlas, account forms, JD Learn classroom, quizzes, media playback and external video providers. Audit any remaining inline attributes and dynamically inserted assets. Inspect actual HTTP responses for duplicate/conflicting headers and for X-Content-Type-Options, Referrer-Policy, frame-ancestors, HSTS (only on fully HTTPS deployments), and private-page cache policy. Do not blanket-enable unsafe-inline or impose a fixed allowlist before testing actual dependencies.

No global CSP, HSTS, framing or proxy cache configuration is changed by this PR. No production deployment. The existing CI does not certify the site's CSP policy.
