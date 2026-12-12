---
name: dependency-audit
description: Audit Composer manifests and lock data for PHP and Laravel compatibility, package maintenance and security-audit limitations in this Laravel 9 e-commerce project.
---

# Dependency Audit

Review `composer.json` and `composer.lock` for this Laravel 9 e-commerce project, including its PHP constraint and packages supporting Voyager administration, shopping cart, checkout/Stripe integration, social login, search, and GeoIP. Treat declared constraints, resolved versions, and installed runtime as separate facts.

## Workflow

1. Read repository guidance, `composer.json`, and the relevant `composer.lock` entries. Check direct requirements, development requirements, PHP/platform constraints, Laravel framework version, package versions, and Composer configuration.
2. Compare the declared Laravel and PHP requirements with locked packages' requirements where lock data is available. Identify constraint conflicts, missing/stale lock data, and any PHP platform setting that changes Composer's resolution assumptions.
3. Assess outdated, abandoned, or security-advisory status only with adequate current evidence. Browse authoritative package or advisory sources when available and needed; otherwise clearly state that online/current status was not verified. Do not equate old versions or lack of recent activity alone with a confirmed vulnerability or abandonment.
4. Explain limitations: a source-only review is not a Composer resolution, installed-platform check, or security audit. Do not claim `composer audit` output unless it was actually run under separately authorized conditions.
5. Relate concrete compatibility concerns to this project's Laravel 9 and PHP constraints, without recommending unverified upgrades as safe.

## Evidence and certainty

- Cite repository-relative file paths and line numbers or narrow ranges for manifest constraints and lock entries. For external status claims, link directly to the authoritative advisory/package source and include the verification date.
- Label manifest/lock inconsistencies **Confirmed** only when the files establish them. Label external package risk **Potential** unless a current advisory directly matches the resolved package/version. Distinguish supported-version constraints from the PHP version actually installed, which source inspection does not prove.
- Mark **False positive** only when lock constraints or authoritative evidence clearly resolves the concern. Never infer a vulnerability, abandonment, or audit result from age alone.

## Report format

State files and checks reviewed, and whether live advisory status or any Composer audit was verified. List findings with severity, certainty label, package and resolved version (if known), evidence paths/lines or source links, compatibility/security impact, and cautious remediation direction. Include potential issues, false positives checked, and explicit audit limitations. If no issues are established, say which checks were source-only.

## Review boundaries

Do not modify manifests, lock files, or application files; install packages; update dependencies; run migrations; change the database; execute destructive commands; or automatically fix findings. Do not represent a proposed dependency change as applied or verified.
