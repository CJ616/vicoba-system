# VICOBA Admin User Guide ("The Big Three")

Welcome to the VICOBA System user guide for administrators. This system requires collaboration between three key figures: The Chairperson, The Secretary, and The Treasurer.

## Understanding Roles

1. **Chairperson**: Acts as the overseer. You are required to review the purpose of loans and verify the character of the applicant.
2. **Secretary**: Handles the documentation and records. You verify if the system records align with meeting minutes.
3. **Treasurer**: The master of the ledger. You track the funds, verify the availability of cash, and confirm when shares are deposited.

## 1. Loan Approvals (Multi-Signature Flow)

When a member requests a loan, the loan enters a `pending` state. The money cannot be given out until all three of you approve it.

### How to Approve a Loan
1. Navigate to the **Pending Loans** dashboard.
2. Click on the requested loan to review the applicant, the amount, and the calculated total payable amount (which includes the group's custom flat interest rate).
3. If you approve, fill out the decision form and select **Approve**.
4. You may leave **Remarks** for your fellow admins (e.g., "Applicant has a history of late payments").

### The Golden Rules of Loans
- **All Three Must Agree**: The system will not change the loan to `Disbursed` until the Chairperson, Secretary, and Treasurer have all pressed "Approve". 
- **One Veto Rules**: If any one of the 'Big Three' presses **Reject**, the entire loan is rejected outright.

## 2. Share Purchases & Contributions

Members can buy flexible amounts of shares. 

- When a member registers a share purchase in the system, it appears as **Pending**.
- **Treasurer Duties**: The Treasurer must confirm that the physical cash or mobile money transfer was actually received before approving the pending share inside the system. 
- It is crucial that the Secretary validates these transactions during group meetings for absolute transparency.

## 3. The Flat Interest Rate

The group can decide to increase or lower the interest rate for loans. 
- This setting is found in **System Settings**.
- **Warning**: Changing the interest rate only affects *new* loans. Loans that have already been requested or disbursed are locked into the rate they agreed upon at the time they clicked "Request".

## 4. Fines

If a member misses a meeting or fails to contribute required minimums:
1. Navigate to the **Fines** module.
2. Select the user and the fine type (e.g., "Late Meeting Departure").
3. Assign the amount.
4. The user's account will show the fine as `Unpaid` until they clear their balance. Fines contribute to group revenue at the End of Cycle payout.
