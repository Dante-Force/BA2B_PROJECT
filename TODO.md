# Syntax Error Fixes TODO

## Steps from approved plan:

- [x] Step 1: Fix connection.php PDO constructor
- [x] Step 2: Fix Dashboard.php comment
- [x] Step 3: Restructure SignupController.php with full signup logic
**Original syntax fixes complete.**

**Additional DB/Logic fixes:**
- [x] Created PAGES/config/db.php (fixes require in login.php)
- [x] Created CONTOLLER/create_table.php (run once for users table)
- [x] Fixed PDO/mysqli mismatch in SignupController.php (full PDO rewrite)
- [x] Aligned signup form fields (first -> username)

**All complete! Run create_table.php then test signup/login.**
