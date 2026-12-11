# Supply chain and package controls

External GitHub Actions use full commit SHAs resolved from the previously used major tags. Quality CI checks for mutable references and Dependabot proposes weekly updates. Read-only checkout jobs disable persisted credentials. Release jobs retain their existing approval, permissions and immutable-asset checks. The official Joomla 6.2.1 ZIP is verified against the SHA-256 digest published on its GitHub release asset.

The existing deterministic template packager now validates paths before traversing directories and rejects symlinks (including ancestors), hidden/development paths and duplicate archive entries. Existing CRC, file inventory, manifest version, checksum and repeated-build verification remain intact. No existing release asset or stable feed is modified; no release or deployment is triggered.

Residual risks: runner images, mysql:8.0, transitive tool dependencies and upstream installers are not fully hermetic; verify host patch management, branch/ruleset protection, release authority and public distribution separately. Check fresh installation, upgrades and pinned historical baselines in CI.
