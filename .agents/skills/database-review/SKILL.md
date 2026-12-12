---
name: database-review
description: Review this Laravel 9 e-commerce project's migrations, schema, indexes, relationships, nullable fields, and migration reversibility.
---

# Database Review

Review the database design for this Laravel 9 storefront and admin application. Pay particular attention to users, products, categories, tags, orders, order-product rows, coupons, and visit tracking; migrations are under `database/migrations/`, models under `app/`, and seeders/factories under `database/`.

## Workflow

1. Read repository guidance and determine the review scope. Inventory relevant migrations in chronological order, associated Eloquent models, factories, seeders, and query/controller usage.
2. Reconstruct the intended schema from migration operations. Check column types, primary and foreign keys, uniqueness, indexes, nullable/default behavior, delete/update rules, and naming consistency.
3. Compare schema constraints to model relationships and actual query patterns. Check whether relationship cardinality, pivot columns, and frequently filtered or joined fields match their use in storefront, checkout, and admin paths.
4. Review each migration's `up()` and `down()` methods for symmetry and safe reversibility, including data or schema operations. Base conclusions on source; do not apply migrations or inspect/change a live database.
5. Note ambiguities that depend on existing production data, database engine, or deployment history as unverified rather than assuming the schema state.

## Evidence and certainty

- Attach repository-relative file paths and line numbers or narrow ranges to every finding where possible. For relationship mismatches, cite both migration and model or usage site.
- Explain the concrete integrity, query, deployment, or rollback consequence. Distinguish declared schema from assumptions about a live database.
- Label **Confirmed** only when migration/model source establishes the defect. Label **Potential** when impact depends on engine, data, deployment history, or unverified workload. Call an item **False positive** only when source proves the concern is mitigated; do not use this label as a guess.
- Never claim a migration was tested or a database inspected unless that action actually occurred.

## Report format

Give scope and schema areas reviewed, then findings. Each finding includes severity, certainty label, file paths and line numbers, evidence, consequence, and recommended direction. Include a separate section for potential issues and false positives checked, plus database-engine/data assumptions. If no issues are supported, state that with the inspected scope.

## Review boundaries

This review is read-only. Do not edit files, install packages, run migrations, change or query-modify the database, execute destructive commands, or fix findings automatically. Read-only source inspection is the basis for conclusions.
