# Learning override security controls

First review: template forms and quiz feedback. Backend authorization and mutations are owned by JD Learn; template checks are defense in depth, not a substitute.

| Control | Implementation | Verification |
|---|---|---|
| Classroom completion POST and Joomla CSRF helper | Present | Existing fixture added to main CI |
| Quiz review rendering only for closed attempts with available feedback | Hardened | New fixture covers allowed and denied rendering |
| Teacher profile and mail consent POST forms with Joomla CSRF | Present | Static review; runtime negative tests pending |
| Enrollment ownership, protected attachments, video and quiz endpoints | Delegated to component | Role and cross-enrollment runtime checks pending |

Acceptance: run template CI and installation lifecycle; verify open, closed and unavailable quiz feedback states and normal classroom completion. Separately test component-side ACL with two student accounts on staging. No changes to the component or production deployment.
