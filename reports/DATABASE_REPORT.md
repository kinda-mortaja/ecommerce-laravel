# Database Audit Report

## 1. Scope
The database schema, migrations, relationships, seeders, and data integrity rules were reviewed.

## 2. Database Environment
- Database used for performance testing: ecommerce_benchmark
- Migrations executed successfully: 34
- Seeders executed successfully.

## 3. Benchmark Database Data

| Table / Model | Records |
|---|---:|
| Products | 120 |
| Categories | 6 |
| Tags | 4 |
| Coupons | 2 |
| Product Tags | 120 |

The benchmark database was created separately from the testing database.

## 4. Confirmed Findings

### Medium Severity

1. Visit migration rollback targets the wrong table.
   - The migration creates `country_visits`, but its rollback originally attempted to drop `visits`.
   - The rollback was corrected to drop `country_visits`.

2. Order items do not preserve product details after product deletion.
   - Historical order records may lose important product context if a related product is deleted.

3. Product-tag relationships do not enforce unique product/tag pairs.
   - Duplicate relationships may be stored.

### Low Severity

4. Product migration rollback leaves the `featured` column.
   - The rollback method removes other product columns but does not remove `featured`.

### Potential Findings

5. Country visits may lack a database-level uniqueness constraint.
   - Duplicate country records may be possible depending on application logic.

6. Monetary columns may not support fractional tax or currency calculations.
   - The current schema should be checked against the application's pricing requirements.

7. Coupon schema may allow incomplete or out-of-range discount values.
   - Additional validation and database constraints may be required.

## 5. Migration and Seeding Validation

- All 34 migrations completed successfully on the benchmark database.
- Database seeders completed successfully.
- The benchmark database contains 120 products, 6 categories, 4 tags, and 2 coupons.
- The existing testing database was kept separate from performance testing.

## 6. Recommendations

- Add foreign-key and uniqueness constraints where appropriate.
- Preserve product name and price snapshots in order items.
- Correct the remaining migration rollback issue involving `featured`.
- Add database constraints and validation for coupon values.
- Review monetary data types and precision requirements.
- Add migration rollback and data-integrity tests.

## 7. Conclusion
The benchmark database was migrated and seeded successfully. One migration rollback issue was corrected. Other data-integrity and schema concerns remain and should be addressed before production deployment.
