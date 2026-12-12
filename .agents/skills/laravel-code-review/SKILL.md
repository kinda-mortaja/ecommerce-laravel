---
name: laravel-code-review
description: Review this Laravel 9 e-commerce application's PHP implementation, including controllers, models, routes, validation, middleware, error handling, and code quality.
---

# Laravel Code Review

Review the application in this repository, a Laravel 9 storefront with cart, checkout, coupons, authentication, and Voyager administration. Focus on `app/`, `routes/`, relevant `resources/views/`, configuration, and `composer.json` when needed.

## Workflow

1. Read repository guidance and identify the target change or review scope. If no scope is given, inspect the relevant Laravel application code without assuming every file is in scope.
2. Trace request paths from `routes/web.php` or other route files through middleware, controller actions, requests, models, and views. Check how cart, checkout, coupons, authentication, and Voyager admin paths interact where relevant.
3. Assess Laravel 9 conventions and this project's PHP requirement (`composer.json`) against actual code. Evaluate validation, authorization, error handling, data flow, and maintainability in context.
4. Verify each suspected issue in source and its call sites before reporting. Do not infer runtime behavior that the code or available evidence does not establish.

## Evidence and certainty

- Give every finding a repository-relative file path and line number or narrow line range where possible. Cite the relevant call site or related file when a finding depends on multiple locations.
- Explain the observed behavior and concrete impact. Separate direct evidence from inference.
- Label findings **Confirmed** only when source evidence establishes the defect and its impact. Label **Potential** when a risk depends on an unverified condition or runtime behavior. Identify reviewed concerns as **False positive** only when code or configuration demonstrates why they do not apply; otherwise omit them or state that they remain unverified.
- Never claim a finding is confirmed without sufficient evidence. Do not invent execution results.

## Report format

Start with scope and a brief overall assessment. List findings with severity, certainty label, title, evidence paths and line numbers, explanation, and impact. Follow with potential issues or unverified areas, false positives checked (if any), and concise recommendations. If no findings are supported, say so and state the review scope and limitations.

## Review boundaries

This is a read-only review. Do not modify application files, install packages, update dependencies, run migrations, change the database, execute destructive commands, or fix findings automatically. Do not present recommendations as completed fixes.
