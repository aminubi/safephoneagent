# Admin Dashboard Features

## Full CRUD Operations

### 1. User Management (All Agents Tab)

**View All Users:**
- Navigate to "All Agents" in sidebar
- See complete list of users with roles, certifications, and join dates

**Actions Available (click ⋮ menu on each user):**

#### Reset Password
- Click "Reset Password"
- System generates a random 10-character temporary password
- Temporary password displayed in alert at top of page
- User must change password on next login

#### Suspend/Activate Account
- **Suspend**: Click "Suspend Account" → User role changes to "suspended" → Cannot login
- **Activate**: Click "Activate Account" → User role changes to "pending" → Can login again

#### Delete User
- Click "Delete User"
- Confirmation required: "DELETE this user permanently? This cannot be undone!"
- Permanently removes user and all related data (cascade delete)
- Cannot delete your own account

### 2. Generate Reports

**Access:** Click "Generate Report" button in All Agents tab

**Report Includes:**
- Total applications statistics
- Users by role breakdown with percentages
- Recent certifications table
- Professional print-ready layout
- Click "Print Report" to print or save as PDF

**URL:** `../../public/admin-generate-report.php?type=summary`

### 3. Activity Monitoring

**Recent Activity Section** (on Dashboard tab):
- Shows last 10 system activities
- Displays: Time, User, Action, Details
- Tracks:
  - User registrations
  - Logins/logouts
  - Profile updates
  - Certification approvals/rejections
  - Password resets
  - Account suspensions/deletions

### 4. Certification Management

**Pending Approvals:**
- View all pending certification applications
- Click "Review" to see applicant details
- **Approve**: Changes status to "certified_agent", sets 1-year validity
- **Reject**: Requires rejection reason, changes status to "rejected"

**Recent Certifications:**
- View last 10 certifications
- See status badges (Pending, Certified, Rejected, Expired)

## Security Features

1. **Role-Based Access:**
   - Only `super_admin` can: Delete users, Suspend accounts
   - `admin` and `super_admin` can: Reset passwords, Generate reports
   - `admin`, `super_admin`, `moderator` can: Approve/reject certifications

2. **Audit Logging:**
   - All admin actions are logged
   - Includes: who did what, when, and on which user
   - Viewable in "Recent Activity" section

3. **Confirmation Dialogs:**
   - Password reset: "Reset password for this user?"
   - Suspend: "Suspend this user account?"
   - Delete: "DELETE this user permanently? This cannot be undone!"

## User Roles

| Role | Can Login | Can Apply | Can Approve | Can Delete |
|------|-----------|-----------|-------------|------------|
| pending | ✓ | ✓ | ✗ | ✗ |
| certified_agent | ✓ | ✓ | ✗ | ✗ |
| moderator | ✓ | ✓ | ✓ | ✗ |
| admin | ✓ | ✓ | ✓ | ✗ |
| super_admin | ✓ | ✓ | ✓ | ✓ |
| suspended | ✗ | ✗ | ✗ | ✗ |
| rejected | ✓ | ✓ | ✗ | ✗ |

## Quick Actions Summary

| Action | Permission | Effect |
|--------|------------|--------|
| Reset Password | admin, super_admin | Generates temp password |
| Suspend Account | super_admin | Changes role to "suspended" |
| Activate Account | super_admin | Changes role to "pending" |
| Delete User | super_admin | Permanent deletion |
| Generate Report | admin, super_admin | Opens printable report |
| Approve Certification | admin, super_admin, moderator | Grants certified_agent role |
| Reject Certification | admin, super_admin, moderator | Sets rejected status |

## Testing the Features

1. **Login as Super Admin:**
   - Email: `admin@safephone.com`
   - Password: `admin123`

2. **Test User Management:**
   - Go to "All Agents" tab
   - Click ⋮ on any user (except yourself)
   - Try "Reset Password" - note the temp password shown
   - Try "Suspend Account" - user will be marked as suspended
   - Try "Delete User" - confirms before deleting

3. **Test Reports:**
   - Click "Generate Report" button
   - Review the statistics and tables
   - Click "Print Report" to test print layout

4. **Monitor Activity:**
   - After performing actions, check "Recent Activity" section
   - Your actions should appear in the log
