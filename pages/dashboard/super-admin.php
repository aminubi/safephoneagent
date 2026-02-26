<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'super_admin') {
    header('Location: ../login.php');
    exit;
}

$userId = $_SESSION['user_id'];
$userEmail = $_SESSION['email'] ?? '';
$userRole = $_SESSION['role'] ?? 'super_admin';
$userName = $_SESSION['full_name'] ?? '';

define('BASE_PATH', dirname(__DIR__, 2));
require_once BASE_PATH . '/vendor/autoload.php';
require_once BASE_PATH . '/src/helpers.php';

use App\Certification;
use App\UserRole;
use App\AuditLog;

try {
    $certModel = new Certification();
    $userRoleModel = new UserRole();
    $auditLogModel = new AuditLog();
    
    $stats = $certModel->getStatistics();
    $allUsers = $userRoleModel->getAllUsersWithRoles();
    $logs = $auditLogModel->getLogs(50);
} catch (\Exception $e) {
    $stats = ['total' => 0, 'pending' => 0, 'certified' => 0, 'rejected' => 0];
    $allUsers = [];
    $logs = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Dashboard - SafePhone Agent</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/safephoneagent/public/css/dashboard.css" rel="stylesheet">
</head>
<body>
    <div class="dashboard-wrapper">
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-brand">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                    SafePhone
                </div>
            </div>
            <div class="sidebar-user">
                <div class="user-avatar"><?= htmlspecialchars(strtoupper(substr($userName ?: $userEmail, 0, 2))) ?></div>
                <div class="user-info">
                    <div class="user-name"><?= htmlspecialchars($userName ?: 'Super Admin') ?></div>
                    <div class="user-role"><?= htmlspecialchars($userRole) ?></div>
                </div>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li class="nav-item"><a href="#" class="nav-link active">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                        Dashboard
                    </a></li>
                    <li class="nav-item"><a href="#users" class="nav-link" id="navUsers">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
                        User Management
                    </a></li>
                    <li class="nav-item"><a href="#audit" class="nav-link" id="navAudit">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                        Audit Logs
                    </a></li>
                </ul>
                <div class="nav-section">Account</div>
                <ul>
                    <li class="nav-item"><a href="/safephoneagent/public/logout-handler.php" class="nav-link">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                        Logout
                    </a></li>
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="header">
                <h1 class="header-title" id="pageTitle">Super Admin Dashboard</h1>
            </header>

            <div class="page-content">
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']) ?></div>
                    <?php unset($_SESSION['success']); ?>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['error']) ?></div>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>
                
                <div id="dashboardOverview">
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-header"><div class="stat-icon blue"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div></div>
                            <div class="stat-value"><?= count($allUsers) ?></div>
                            <div class="stat-label">Total Users</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-header"><div class="stat-icon green"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></div></div>
                            <div class="stat-value"><?= count(array_filter($allUsers, fn($u) => $u['role'] === 'certified_agent')) ?></div>
                            <div class="stat-label">Certified Agents</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-header"><div class="stat-icon yellow"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 8 12 12 14 14"/></svg></div></div>
                            <div class="stat-value"><?= $stats['pending'] ?? 0 ?></div>
                            <div class="stat-label">Pending</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-header"><div class="stat-icon red"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg></div></div>
                            <div class="stat-value"><?= $stats['rejected'] ?? 0 ?></div>
                            <div class="stat-label">Rejected</div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header"><h3 class="card-title">System Overview</h3></div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="stat-icon blue me-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></div>
                                        <div><div class="stat-value" style="font-size: 1.5rem;"><?= $stats['total'] ?? 0 ?></div><div class="text-muted">Total Certifications</div></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="stat-icon green me-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></div>
                                        <div><div class="stat-value" style="font-size: 1.5rem;"><?= $stats['certified'] ?? 0 ?></div><div class="text-muted">Approved</div></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="stat-icon red me-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg></div>
                                        <div><div class="stat-value" style="font-size: 1.5rem;"><?= $stats['rejected'] ?? 0 ?></div><div class="text-muted">Rejected</div></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div id="usersSection" style="display: none;">
                    <div class="card">
                        <div class="card-header"><h3 class="card-title">User Management</h3></div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr><th>Name</th><th>Email</th><th>Role</th><th>Certifications</th><th>Joined</th><th>Actions</th></tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($allUsers)): ?>
                                        <tr><td colspan="6" class="text-center text-muted">No users found</td></tr>
                                        <?php else: ?>
                                            <?php foreach ($allUsers as $user): ?>
                                                <?php
                                                $roleClass = match($user['role']) {
                                                    'super_admin' => 'badge-danger',
                                                    'admin' => 'badge-primary',
                                                    'moderator' => 'badge-warning',
                                                    'certified_agent' => 'badge-success',
                                                    'pending' => 'badge-secondary',
                                                    'rejected' => 'badge-secondary',
                                                    'expired' => 'badge-secondary',
                                                    default => 'badge-secondary'
                                                };
                                                ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($user['full_name'] ?: 'N/A') ?></td>
                                                    <td><?= htmlspecialchars($user['email']) ?></td>
                                                    <td><span class="badge <?= $roleClass ?>"><?= htmlspecialchars(str_replace('_', ' ', $user['role'])) ?></span></td>
                                                    <td><?= $user['certification_count'] ?? 0 ?></td>
                                                    <td><?= date('M d, Y', strtotime($user['created_at'])) ?></td>
                                                    <td>
                                                        <?php if ($user['role'] !== 'super_admin' || $user['id'] !== $userId): ?>
                                                        <button class="btn btn-sm btn-secondary" data-bs-toggle="modal" data-bs-target="#roleModal"
                                                            data-user-id="<?= $user['id'] ?>"
                                                            data-user-name="<?= htmlspecialchars($user['full_name'] ?: $user['email']) ?>"
                                                            data-user-role="<?= $user['role'] ?>">
                                                            Change Role
                                                        </button>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div id="auditSection" style="display: none;">
                    <div class="card">
                        <div class="card-header"><h3 class="card-title">Audit Logs</h3></div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr><th>Time</th><th>User</th><th>Action</th><th>Target</th><th>Details</th></tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($logs)): ?>
                                        <tr><td colspan="5" class="text-center text-muted">No audit logs found</td></tr>
                                        <?php else: ?>
                                            <?php foreach ($logs as $log): ?>
                                                <?php
                                                $detailsStr = '-';
                                                if ($log['details']) {
                                                    $details = json_decode($log['details'], true);
                                                    if ($details) {
                                                        $detailsStr = implode(', ', array_map(fn($k, $v) => "$k: $v", array_keys($details), $details));
                                                    }
                                                }
                                                ?>
                                                <tr>
                                                    <td><?= date('M d, Y H:i', strtotime($log['created_at'])) ?></td>
                                                    <td><?= htmlspecialchars($log['performed_by_email'] ?: 'System') ?></td>
                                                    <td><code><?= htmlspecialchars($log['action']) ?></code></td>
                                                    <td><?= htmlspecialchars($log['target_user_email'] ?: '-') ?></td>
                                                    <td><small><?= htmlspecialchars($detailsStr) ?></small></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Role Change Modal -->
    <div class="modal fade" id="roleModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="/safephoneagent/public/update-role.php" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Change User Role</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="user_id" id="targetUserId">
                        <div class="mb-3">
                            <label class="form-label">User</label>
                            <input type="text" class="form-control" id="targetUserName" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">New Role</label>
                            <select class="form-select" name="role" id="newRole">
                                <option value="pending">Pending</option>
                                <option value="certified_agent">Certified Agent</option>
                                <option value="moderator">Moderator</option>
                                <option value="admin">Admin</option>
                                <option value="super_admin">Super Admin</option>
                                <option value="rejected">Rejected</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('roleModal')?.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            document.getElementById('targetUserId').value = button.getAttribute('data-user-id');
            document.getElementById('targetUserName').value = button.getAttribute('data-user-name');
            document.getElementById('newRole').value = button.getAttribute('data-user-role');
        });
        
        document.getElementById('navUsers')?.addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('dashboardOverview').style.display = 'none';
            document.getElementById('usersSection').style.display = 'block';
            document.getElementById('pageTitle').textContent = 'User Management';
        });
        
        document.getElementById('navAudit')?.addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('dashboardOverview').style.display = 'none';
            document.getElementById('auditSection').style.display = 'block';
            document.getElementById('pageTitle').textContent = 'Audit Logs';
        });
    </script>
</body>
</html>
