# Opera+ security review — 2026-12-11

Scope: tpl_operaplus and operaplus-extensions, with integration boundaries only for Joomla core, JD Learn and Atlas. First static review and hardening, not a penetration test or a security certification. The final review PR remains subject to CI and merge.

| Area | Evidence (template / extensions) | Residual acceptance |
|---|---|---|
| SEC-ACL, SEC-CSRF, SEC-FILE | #172 / extensions #47; classroom and quiz contracts | Real role matrix; direct file URLs |
| SEC-XSS, SEC-SQL | #173 / extensions #48; URL and attribute fixtures | Core filtering, real database and browser inputs |
| SEC-PRIV, SEC-RCE, SEC-SSRF | #174 / extensions #49; private-view SEO, cache checks | Installed cache, filesystem and outbound controls |
| SEC-DOS, SEC-HTTP | #175 / extensions #50; native asset API | Load, headers and CSP policy |
| SEC-JOO, SEC-OVR | #176 / extensions #51; native fallback and field ACL | Real Joomla and JD Learn integration |
| SEC-DEP, SEC-CI, SEC-PKG | #177 / extensions #52; pins, SHA-256, package lifecycle | Branch protection, transitive tools, host updates |
| SEC-LOG, SEC-TEST | This change / corresponding extensions change | Actual log access, debug/error settings and runtime acceptance |

## Final increment

Public error layout displays only a normalized HTTP-style error code (400–599 or generic 500), not database/exception codes, exception messages or stack traces. This does not change the actual HTTP status owned by Joomla. Offline layout retains its native message/component placeholders; Joomla error-display and message policy remain separate. Regression fixture exercises ordinary and non-HTTP exception codes and verifies sensitive exception text is not emitted by the template itself.

CI evidence covers SEO, private route metadata, native layout fallbacks, classroom form and quiz review contracts, URL validation, reproducible package and native install/upgrade. Verify all applicable workflows, not only syntax checks. No change to release versions or stable feed.

## Residual acceptance

No critical vulnerability demonstrated in reviewed paths; absence of demonstrated vulnerabilities is not proof of security. Verify staging with guests, editors, administrators and two independent students, including protected courses, lesson material and quiz feedback. Check actual Joomla errors and debug disabled, logs outside web access with restrictive permissions and retention, HTTP status, private caches and headers. Test CSP in report-only mode before enforcement; verify player and editorial functionality. Public gallery files remain a known design limitation in the extensions repository. Verify installed package versions, update feeds, hosting patching and repository branch protections. No production tests or deployment have been performed by this review.
