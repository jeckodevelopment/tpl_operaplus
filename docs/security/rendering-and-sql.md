# Rendering and SQL review

Static review of template output and database access. No exploitable XSS or SQL injection demonstrated in reviewed paths.

- Catalog retry URLs are validated as local request paths, with a routed fallback.
- Numeric catalog category identifiers are explicitly cast in HTML.
- Offline/error template root URLs are escaped at attribute boundaries.
- Added negative and positive retry URL cases to existing SEO CI tests.

Course and teacher queries already use bound parameters, integer lists and typed identifiers. Joomla content/plugin HTML and JD Learn sanitized HTML are explicit trust boundaries; do not blindly escape formatted content. Verify core filtering, user roles, template overrides and deployment headers on staging. No production deployment.
