# Resurrection Empowerment - Fintech Contribution Platform

A production-ready Nigerian savings and weekly contribution platform (Ajo/Esusu) with interest-based payouts.

## 🚀 Features

### User Panel

- **Dashboard**: Overview of wallet balance, active contributions, and recent activity.
- **Wallet System**:
  - Virtual Accounts (Strowallet Integration Mock).
  - Deposit via Bank Transfer (Manual/Auto).
  - Withdrawals to Bank Account.
- **Contribution Plans**:
  - Standard (4 Weeks, 12.5% Interest).
  - Premium (8 Weeks, 25% Interest).
  - Weekly tracking and automated payout.
- **KYC Verification**:
  - ID and Selfie Upload.
  - Verification Status Tracking.
- **Transaction History**: Comprehensive log of all payments and withdrawals.

### Admin Panel

- **Dashboard**: System-wide statistics (Users, Deposits, Pending Actions).
- **User Management**: View users, suspend/activate accounts.
- **KYC Management**: Review submitted documents, Approve/Reject verification.
- **Withdrawal Management**: Process withdrawal requests (Approve/Reject with Refund).
- **Payment Monitoring**: View all system transactions.

## 🛠 Technology Stack

- **Frontend**: HTML5, CSS3 (TailwindCSS via CDN), Vanilla JavaScript.
- **Backend**: Vanilla PHP 8+.
- **Database**: MySQL (InnoDB).
- **Environment**: Optimized for Laragon (Dev) and cPanel (Prod).

## 📂 Project Structure

```
/resurrection-empowerment
  /admin        # Admin Dashboard & Logic
  /assets       # Static Assets (Images, CSS, JS)
  /config       # Configuration (DB, Constants)
  /core         # Core Logic (Auth, Functions)
  /includes     # Reusable Templates (Header, Sidebar)
  /install      # Installation Scripts
  /uploads      # User Uploads (KYC)
  /user         # User Dashboard
  index.php     # Public Landing Page
  login.php     # Authentication
  register.php  # Registration
```

## 🔒 Security Features

- Password Hashing (Bcrypt).
- PDO Prepared Statements (SQL Injection Protection).
- Input Sanitization (XSS Protection).
- Session Management & Role-based Access Control.
- File Upload Validation.

## 📦 Installation

See [INSTALL.md](INSTALL.md) for detailed setup instructions.

## 🧪 Testing

See [TESTING.md](TESTING.md) for test scenarios and demo accounts.
