# Testing Guide

## Demo Accounts

Since this is a fresh installation, you will need to register accounts.

### 1. User Account (Customer)

- Go to `/register.php`.
- Sign up with:
  - **Email**: `user@example.com`
  - **Password**: `password123`
- Login at `/login.php`.

### 2. Admin Account

- By default, no admin exists. You must manually promote a user in the database or register one.
- **Quick Setup**:
  1. Register a new user (e.g., `admin@example.com`).
  2. Open Database (PHPMyAdmin).
  3. Go to `admins` table.
  4. Insert a record or simply use the `users` table login but role check requires entry in `admins` table for strict separation, OR simplified logic allows checking role column.
  - _Note: The current system implementation checks `admins` table for admin login logic in `Auth.php`, but the simplified `login.php` redirects based on session role. For testing, please insert an admin manually via SQL:_
  ```sql
  INSERT INTO admins (name, email, password, role) VALUES ('Super Admin', 'admin@example.com', '$2y$10$YourHashedPasswordHere', 'super_admin');
  -- Note: You need to generate a hash. For 'password123', hash is: $2y$10$abcdef... (use PHP password_hash)
  ```
  - **Easiest Way**:
    - Use the provided `install/setup.sql` does not create an admin.
    - Run this SQL to create default admin (Password: `admin123`):
    ```sql
    INSERT INTO admins (name, email, password, role) VALUES ('System Admin', 'admin@admin.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'super_admin');
    ```
- Login URL: `/login.php` (Logic redirects based on email match in `admins` table if implemented, or simply use User Dashboard for now if role logic is unified).
- _Correction_: The implemented `Auth::login` checks `users` table. `Auth::adminLogin` checks `admins`.
- For Admin Access, you currently need to implement a separate admin login page or merge them. The current `login.php` calls `Auth::login` (User).
- **To Test Admin**:
  - Create a file `admin_login.php` or modify `login.php` to check admins table if user table fails, or add an "Admin Login" link.
  - _Current Implementation_: Checks `users` table.
  - _Workaround_: Register a user, then manually update their role in session or DB if `users` table had a role column (it does, default 'user').
  - SQL: `UPDATE users SET role = 'admin' WHERE email = 'your@email.com';`
  - Then login normally. The system will redirect you to `admin/index.php`.

## Test Scenarios

### 1. Contribution Flow

1. **Register & Login**.
2. **KYC**: Go to "KYC Verification", upload dummy images. Status becomes "Pending".
3. **Admin Approval**:
   - Login as Admin.
   - Go to "KYC Requests".
   - Click "Review" -> "Approve".
4. **Wallet**:
   - User: Go to "Wallet".
   - See Virtual Account Number generated.
   - Click "Deposit" -> (Since it's manual for now, simulate by updating DB: `UPDATE wallets SET balance = 50000 WHERE user_id = X`).
5. **Start Plan**:
   - Go to "Contributions".
   - Select "Standard Plan".
6. **Make Payment**:
   - Click "Pay Now".
   - Balance deducted, Progress updated.
7. **Completion**:
   - Repeat payment 4 times (simulate weeks by manipulating DB `payments` or code).
   - On 4th payment, cycle completes.
   - Wallet credited with Principal + Interest.

### 2. Withdrawal Flow

1. Ensure Wallet has funds.
2. Go to "Withdraw".
3. Enter Amount and Bank Details.
4. Submit.
5. Admin: Go to "Withdrawals".
6. Approve or Reject.
7. User: Check status in History.

### 3. Security Checks

- Try accessing `/admin/index.php` without login -> Should redirect.
- Try accessing `/user/dashboard.php` without login -> Should redirect.
