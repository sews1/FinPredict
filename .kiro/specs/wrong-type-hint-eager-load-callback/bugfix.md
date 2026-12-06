# Bugfix Requirements Document

## Introduction

The FinPredict production deployment at https://sews.alwaysdata.net returns HTTP 500 errors on three key pages: `/transactions`, `/reports`, and `/reports/export-pdf`. Both bugs are located in `app/Http/Controllers/ReportController.php` and `app/Http/Controllers/TransactionController.php`.

Bug 1: The `category` eager-load constraint closures are type-hinted as `Illuminate\Database\Eloquent\Relations\BelongsTo $category`, but Laravel's `Model::with()` passes an `Illuminate\Database\Eloquent\Builder` instance into the closure. PHP therefore throws a `TypeError` at runtime whenever these pages are loaded, producing 500 responses.

Bug 2: The nested arrow function with a typed parameter at `TransactionController.php` line 138 (inside the `category_id` validation rule for `update()`) is reported as a parse/syntax error in the production environment, breaking the update flow.

The fix must restore the transaction listing, report page, and PDF export for all users, while preserving all existing behavior for non-affected flows (create, delete, edit rendering, validation rules, other pages).

## Bug Analysis

### Current Behavior (Defect)

1.1 WHEN an authenticated user requests `/reports` (ReportController::index) THEN the system throws a `TypeError` because the `category` eager-load closure declares parameter type `Illuminate\Database\Eloquent\Relations\BelongsTo` while Laravel passes an `Illuminate\Database\Eloquent\Builder`, resulting in an HTTP 500 response.
1.2 WHEN an authenticated user requests `/reports/export-pdf` (ReportController::exportPdf) THEN the system throws the same `TypeError` because of the identical wrong type hint, and the PDF download fails with an HTTP 500 response.
1.3 WHEN an authenticated user requests `/transactions` (TransactionController::index) THEN the system throws the same `TypeError` from the wrong type hint, resulting in an HTTP 500 response.
1.4 WHEN a transaction is updated via `TransactionController::update` and the request reaches validation of `category_id` containing the nested typed arrow function at line 138 THEN the production PHP interpreter raises a parse/syntax error, breaking the update flow.

### Expected Behavior (Correct)

2.1 WHEN an authenticated user requests `/reports` THEN the system SHALL render the reports index page with transactions eager-loaded with `account`, `category` (filtered by the current user's id), and `transactionType`, with no `TypeError` and no HTTP 500.
2.2 WHEN an authenticated user requests `/reports/export-pdf` THEN the system SHALL generate and download the PDF report with the same eager-loaded, user-filtered relations, with no `TypeError` and no HTTP 500.
2.3 WHEN an authenticated user requests `/transactions` THEN the system SHALL render the paginated transaction listing with `account`, `category` (filtered by the current user's id), and `transactionType` eager-loaded, with no `TypeError` and no HTTP 500.
2.4 WHEN `TransactionController::update` validates `category_id` THEN the system SHALL use PHP syntax that parses correctly in the production environment (equivalent behavior: category belongs to the user AND (is not soft-deleted OR is the transaction's current `category_id`)), with no parse error.

### Unchanged Behavior (Regression Prevention)

3.1 WHEN an authenticated user views the reports page for any date range THEN the system SHALL CONTINUE TO filter transactions by the requested date range, compute total income and total expense from transaction type codes, and include category summary statistics.
3.2 WHEN an authenticated user lists transactions THEN the system SHALL CONTINUE TO order by date descending, paginate 15 per page, and only show the current user's own transactions.
3.3 WHEN the category eager-load constraint excludes categories belonging to other users THEN the system SHALL CONTINUE TO apply `user_id = auth()->id()` to the category relation, so transactions of other users' categories are not exposed.
3.4 WHEN a user creates, edits, deletes, or views a transaction form (create/edit pages, store, destroy) THEN the system SHALL CONTINUE TO work as before, including ownership checks, `categoryMatchesTransactionType` logic, and all other validation rules (account_id, transaction_type_id, amount, date, description).
3.5 WHEN `Rule::exists(...)->where(...)` callbacks receive an `Illuminate\Database\Query\Builder` instance (store/update validation) THEN the system SHALL CONTINUE TO type-hint `Builder` correctly and apply the same constraints (user_id, is_active, deleted_at, allowed type codes).
3.6 WHEN any other page or controller (e.g. dashboard) is requested THEN the system SHALL CONTINUE TO behave exactly as before, since no other code path is modified.
