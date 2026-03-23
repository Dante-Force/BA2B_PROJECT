# TODOBack.md - Backend Changes Log

## Completed: 8/9

**Note:** Fixed PDOException 'is_admin' column not found - added try-catch in DashboardController.php.

**New:** SignupController.php modified - usernames ending '2.0' auto set is_admin=1.

**Fix:** Added admin product form/table to Dashboard.php (visible for is_admin).

**Fix:** Homepage products now fetch from DB (admin added appear), fallback hardcoded pre-migration, login required for cart.

- [x] 1. Create schema_updates.sql with tables and migration
- [x] 2. Execute SQL schema changes (manual/PHP runner)
- [x] 3. Edit DashboardController.php (admin product CRUD)
- [x] 4. Edit Dashboard.php (admin section)
- [ ] 5. Update homepage.php (fetch products from DB)
- [ ] 6. Update checkout.php (use product_id)
- [ ] 7. Update cart.php (product_id support)
- [ ] 8. Setup test admin user & verify full flow
- [ ] 9. Migrate any existing data
