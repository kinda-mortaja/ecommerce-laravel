---
name: security-audit
description: Perform a read-only security review of authentication, authorization, validation, data handling, and trust boundaries in this Laravel 9 e-commerce project.
---

# Security Audit

Audit this Laravel 9 e-commerce application in context: storefront and product search, session cart, checkout and payment-related flows, coupons, social login, user accounts, visit tracking, and Voyager administration. Inspect routes, middleware, controllers, request validation, models, Blade templates, configuration, and relevant dependencies.

## Workflow

1. Establish scope and read repository guidance. Map relevant public and authenticated routes in `routes/` through middleware to controllers, models, and rendered templates.
2. Trace trust boundaries for guest versus signed-in users, customer versus administrator, client-supplied IDs/prices/quantities/coupons, session state, external login providers, and payment or email integrations.
3. Check authentication and authorization separately; examine validation, mass assignment and guarded/fillable fields, output escaping and raw Blade output, CSRF, query construction, sensitive data in responses/logs, and access to other users' records.
4. Follow data from untrusted input to persistence, queries, templates, logs, and outbound services. Confirm mitigations in the actual relevant path before concluding.
5. Record environmental or runtime assumptions that cannot be verified from repository files. Do not treat a missing visible control as proof if a framework or middleware control may cover the path; trace it.

## Evidence and certainty

- Provide repository-relative paths and line numbers or narrow ranges for every finding where possible; cite both source and sink or route and guard when relevant.
- Describe attacker preconditions, affected data or action, and concrete security impact. Distinguish observed code from inferred exploitability.
- Use **Confirmed** only when the evidence demonstrates a reachable vulnerability and impact. Use **Potential** for a plausible risk with an unverified precondition or missing runtime/environment evidence. Mark **False positive** only where code clearly demonstrates an effective mitigating control. Do not overstate severity or invent vulnerabilities.
- Report security test or scanner results only if such tools were actually run and their scope is stated.

## Report format

State audit scope and limitations, then findings ordered by severity. Each finding must include severity, certainty label, affected path and line numbers, vulnerability class, preconditions, evidence and impact, and a remediation direction. Summarize potential issues, false positives checked, and areas not verifiable from source separately. If no confirmed findings are supported, state that clearly without implying the application is secure.

## Review boundaries

Remain read-only. Do not modify application files, install packages, update dependencies, run migrations, change the database, execute destructive commands, or automatically fix findings. Do not expose secret values in the report; identify their location and handling instead.
