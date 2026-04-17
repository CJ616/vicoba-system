# VICOBA System Technical Specification

## Overview
This document serves as the technical blueprint for the VICOBA Management System, with details on the system logic, constraints, and constraints required to maintain a secure and functional system.

## 1. System Logic & Constraints

### 1.1 Flexible Shares Engine
Unlike fixed-value ROSCA (Rotating Savings and Credit Association), the VICOBA system allows flexible share purchases. 
- **Schema Implementation:** Share purchases are stored in the `shares` table as a distinct ledger entry (row) featuring the `amount` and `date_purchased`.
- **Logic Handling:** Contributions are verified individually instead of enforcing a hard limit.

### 1.2 Flat-Rate Loan Engine
The system uses a pure Flat-Rate loan calculation.
- **Dynamic Configuration:** The interest rate must not be hardcoded in the codebase. It is pulled dynamically from the `system_settings` table (key: `flat_interest_rate`) at the time a loan is requested. This captures the interest rate in the `loans` table.
- **Formula:** `Total Payable = Principal + (Principal * (Interest_Rate / 100))` 

### 1.3 Multi-Signature Governance ("The Big Three")
Loans have a `pending` status upon creation. To reach `disbursed`, they must traverse the multi-signature barrier.
- **The Required Signatures:** Chairperson, Secretary, and Treasurer.
- **Idempotency & Race Conditions:** Handled via unique constraints in the `loan_approvals` table (`loan_id` and `role_as`). This prevents a role from approving a loan request multiple times.
- **Veto Power:** Any of the 3 roles rejecting a loan immediately changes the loan's parent state to `rejected`.
- **Status Escrow:** Once 3 signatures are gathered (`status` = `approved`), the system automatically bumps the loan status to `disbursed`.

### 1.4 Comprehensive Audit Trail
In village banking, accountability is paramount.
- The `audit_logs` table is populated alongside ANY critical write database transaction using Laravel DB transactions (`DB::beginTransaction()` and `DB::commit()`). 
- Failed transactions are rolled back. 
- Audit logs capture `user_id` (Performer), `ip_address`, `model_type`, `model_id`, and payload specifics to track down anomalies.

### 1.5 Fines Module
Fines for missing contributions or arriving late are mapped into the `fines` table with simple `unpaid` -> `paid` statuses. This acts as a separate ledger un-attached to `shares` to avoid confounding capital contributions with punitive revenues.

## 2. Infrastructure Setup (Laravel 11)

### 2.1 Database Overview (MySQL)
**Key Relationships:**
- Users -> Roles (1:M)
- Users -> Shares (1:M)
- Users -> Loans (1:M)
- Users -> Fines (1:M)
- Loans -> Loan_Approvals (1:M - limited functionally to 3 via `role_as`)

**Authentication Hook:**
By default, the `users` table handles authentication using a `phone` field instead of an `email`. The schema has been adjusted to support this constraint. OTP functionality is currently disabled, pending a provider selection.
