---
name: testing-review
description: Review PHPUnit configuration and the existing tests for this Laravel 9 e-commerce project, identify coverage gaps, and propose useful test cases.
---

# Testing Review

Review test quality and coverage for this Laravel 9 e-commerce application. Start with `phpunit.xml` and `tests/`; relate gaps to the application's routes, controllers, requests, models, cart, checkout, coupons, authentication, and admin access as in-scope.

## Workflow

1. Read repository guidance, `phpunit.xml`, Composer test dependencies/scripts, and all existing test files. Identify test suites, discovery rules, base test setup, and environment overrides from configuration.
2. Map existing tests to application behavior and identify assertions, setup, isolation, and coverage visible in source. Do not assume a test is executed merely because it exists.
3. Compare test coverage to important user and security flows: validation failures, authorization boundaries, cart quantity and ownership behavior, checkout outcomes, coupon rules, route responses, and persistence constraints where appropriate.
4. Propose focused, meaningful cases with the expected behavior and a suitable test level (unit, feature, or integration). Distinguish genuine uncovered behavior from code that is difficult to assess without runtime execution.
5. Do not run tests unless the user separately asks for execution; this skill is for review and test design.

## Evidence and certainty

- Cite repository-relative paths and line numbers or narrow ranges for configuration, existing assertions, and code paths relevant to each gap where possible.
- State what the existing test source actually asserts. Do not invent pass/fail results, coverage percentages, or test execution.
- Label observed shortcomings **Confirmed** only when configuration or test source demonstrates them (for example, an explicitly configured suite with no matching test files). Label behavior-level gaps **Potential** if source inspection alone cannot establish whether coverage exists elsewhere or execution behavior. Mark **False positive** only where existing test/configuration evidence resolves the concern.
- Explain why each proposed test matters and the behavior it should assert; do not claim proposed tests already exist.

## Report format

Summarize test setup and inspected scope, including discovery configuration. List confirmed test-structure issues, then potential coverage gaps and prioritized proposed test cases with target behavior and suggested location/type. Include false positives checked and state explicitly that no test results are claimed when tests were not run.

## Review boundaries

Keep the review read-only. Do not modify tests or application files, install packages, update dependencies, run migrations, change the database, execute destructive commands, or automatically implement proposed tests.
