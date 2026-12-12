# Performance Report

## 1. Objective
Measure the homepage response time and database queries before and after a code optimization.

## 2. Test Environment
- Framework: Laravel 9.52.16
- PHP: 8.2.12
- Database: ecommerce_benchmark
- Debugging tool: Laravel Debugbar
- Endpoint: GET /

## 3. Baseline Measurements

Five homepage requests were measured before optimization.

| Attempt | Response Time (ms) |
|---|---:|
| 1 | 1950.17 |
| 2 | 1284.57 |
| 3 | 1361.61 |
| 4 | 1380.52 |
| 5 | 1429.19 |
| Average | 1481.21 |

Debugbar showed 6 SQL statements, with a total query time of 48.8 ms.

The two product queries used ORDER BY RAND():
- 6 products: 17.52 ms
- 3 products: 18.52 ms

## 4. Optimization Applied

File: app/Http/Controllers/WelcomePageController.php

Originally, two separate random product queries were executed:
- One query retrieved 6 products.
- Another query retrieved 3 products.

The implementation was changed to retrieve 9 random products in one query, then divide the collection in PHP into 6 products and 3 products.

This reduced the number of product retrieval queries from two to one.

## 5. Post-Optimization Measurements

| Attempt | Response Time (ms) |
|---|---:|
| 1 | 1376.24 |
| 2 | 1436.59 |
| 3 | 1389.93 |
| 4 | 1368.62 |
| 5 | 1369.94 |
| Average | 1388.26 |

Debugbar showed 2 SQL statements, with a total query time of 39.28 ms. The product query retrieving 9 products took 37.84 ms.

## 6. Comparison

- Average response time before: 1481.21 ms
- Average response time after: 1388.26 ms
- Approximate response-time improvement: 6.27%
- Product retrieval queries: reduced from 2 to 1.

Note: The Debugbar screenshots showed 6 statements before and 2 after. The visit-related queries appeared in the first screenshot but not the second, so the total statement-count difference cannot be attributed entirely to the code change.

## 7. Validation

The PHPUnit test suite was executed after the optimization.

Result:
- 5 tests passed.
- 8 assertions passed.
- No test failures.

## 8. Limitations

- Only five response-time measurements were collected in each phase.
- Measurements may be affected by application warm-up, caching, and local machine conditions.
- The optimization reduces the number of product queries but retains ORDER BY RAND().
- The results should be interpreted as local measurements, not production performance guarantees.

## 9. Conclusion

The homepage controller was optimized to retrieve random products using one database query instead of two. The measured average response time decreased by approximately 6.27%. The existing PHPUnit suite passed after the change.
