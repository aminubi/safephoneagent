<?php
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't display errors in production

session_start();

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'super_admin', 'moderator'])) {
    header('Location: ../login.php');
    exit;
}

define('BASE_PATH', dirname(__DIR__, 2));
require_once BASE_PATH . '/vendor/autoload.php';
require_once BASE_PATH . '/src/helpers.php';
require_once BASE_PATH . '/src/Security.php';

// Initialize security
\App\Security::init();

use App\Certification;
use App\UserRole;
use App\AuditLog;
use App\User;
use App\Security;

// Get user info
$userId = $_SESSION['user_id'];
$userEmail = $_SESSION['email'] ?? '';
$userRole = $_SESSION['role'] ?? 'admin';
$userName = $_SESSION['full_name'] ?? '';

// Get session info for timeout warning
$sessionInfo = Security::getSessionInfo();
$remainingTime = max(0, Security::$idleTimeout - $sessionInfo['idle_time']);
$remainingMinutes = floor($remainingTime / 60);
$remainingSeconds = $remainingTime % 60;

$stats = ['total' => 0, 'pending' => 0, 'certified' => 0, 'rejected' => 0];
$pendingCerts = [];
$recentCerts = [];
$allUsers = [];

try {
    $certModel = new Certification();
    $userRoleModel = new UserRole();
    $userModel = new User();
    
    $stats = $certModel->getStatistics();
    $pendingCerts = $certModel->getPending();
    $recentCerts = $certModel->getRecent(10);
    $allUsers = $userRoleModel->getAllUsersWithRoles();
} catch (\Exception $e) {
    error_log("Admin dashboard error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SafePhone Agent</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 260px;
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #3b82f6;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: #f3f4f6;
        }
        
        .wrapper { display: flex; width: 100%; }
        
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #1e1b4b 0%, #312e81 100%);
            min-height: 100vh;
            position: fixed;
            left: 0; top: 0;
            z-index: 1000;
        }
        
        .sidebar-brand {
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: white;
            font-size: 1.25rem;
            font-weight: 700;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-brand i { font-size: 1.5rem; }
        
        .sidebar-user {
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .user-avatar {
            width: 45px; height: 45px;
            background: linear-gradient(135deg, var(--primary), var(--info));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }
        
        .user-info .user-name { color: white; font-weight: 600; font-size: 0.95rem; }
        .user-info .user-role { color: rgba(255,255,255,0.7); font-size: 0.8rem; text-transform: capitalize; }
        
        .sidebar-menu { padding: 1rem 0; }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.875rem 1.5rem;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .sidebar-menu a:hover, .sidebar-menu a.active {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        
        .sidebar-menu a i { width: 20px; text-align: center; }
        .sidebar-menu .badge { margin-left: auto; background: var(--danger); }
        
        .main-content { margin-left: var(--sidebar-width); flex: 1; min-height: 100vh; }
        
        .topbar {
            background: white;
            padding: 1rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #e5e7eb;
            position: sticky; top: 0; z-index: 100;
        }
        
        .topbar-title { font-size: 1.5rem; font-weight: 700; color: #1f2937; }
        
        .content { padding: 2rem; }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .stat-icon {
            width: 60px; height: 60px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        
        .stat-icon.blue { background: rgba(59, 130, 246, 0.1); color: var(--info); }
        .stat-icon.yellow { background: rgba(245, 158, 11, 0.1); color: var(--warning); }
        .stat-icon.green { background: rgba(16, 185, 129, 0.1); color: var(--success); }
        .stat-icon.red { background: rgba(239, 68, 68, 0.1); color: var(--danger); }
        
        .stat-value { font-size: 1.75rem; font-weight: 700; color: #1f2937; }
        .stat-label { color: #6b7280; font-size: 0.875rem; }
        
        .card {
            background: white;
            border-radius: 16px;
            border: none;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
        }
        
        .card-header {
            padding: 1.25rem 1.5rem;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .card-title { font-size: 1.125rem; font-weight: 600; color: #1f2937; margin: 0; }
        .card-body { padding: 1.5rem; }
        
        .table thead th {
            background: #f9fafb;
            border: none;
            padding: 0.875rem 1rem;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            color: #6b7280;
        }
        
        .table tbody td {
            padding: 1rem;
            border-color: #f3f4f6;
            color: #374151;
            vertical-align: middle;
        }
        
        .table tbody tr:hover { background: #f9fafb; }
        
        .badge { padding: 0.375rem 0.75rem; border-radius: 50px; font-weight: 500; font-size: 0.75rem; }
        .badge-warning { background: rgba(245, 158, 11, 0.1); color: var(--warning); }
        .badge-success { background: rgba(16, 185, 129, 0.1); color: var(--success); }
        .badge-danger { background: rgba(239, 68, 68, 0.1); color: var(--danger); }
        .badge-secondary { background: rgba(107, 114, 128, 0.1); color: #6b7280; }
        .badge-info { background: rgba(59, 130, 246, 0.1); color: var(--info); }
        
        .btn { border-radius: 10px; padding: 0.5rem 1rem; font-weight: 500; transition: all 0.3s; }
        .btn-primary { background: var(--primary); border: none; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-success { background: var(--success); border: none; }
        .btn-danger { background: var(--danger); border: none; }
        .btn-sm { padding: 0.375rem 0.75rem; font-size: 0.8125rem; }
        
        .alert { border-radius: 12px; border: none; padding: 1rem; }
        .alert-success { background: #d1fae5; color: #065f46; }
        .alert-danger { background: #fee2e2; color: #991b1b; }
        
        .section { display: none; }
        .section.active { display: block; }
    </style>
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                <i class="bi bi-shield-check"></i>
                <span>SafePhone Admin</span>
            </div>
            
            <div class="sidebar-user">
                <div class="user-avatar"><?= htmlspecialchars(strtoupper(substr($userName ?: $userEmail, 0, 2))) ?></div>
                <div class="user-info">
                    <div class="user-name"><?= htmlspecialchars($userName ?: 'Admin') ?></div>
                    <div class="user-role"><?= htmlspecialchars($userRole) ?></div>
                </div>
            </div>
            
            <nav class="sidebar-menu">
                <a href="#" class="active" data-section="dashboard">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </a>
                <a href="#" data-section="pending">
                    <i class="bi bi-clock-history"></i>
                    <span>Pending Approvals</span>
                    <span class="badge"><?= count($pendingCerts) ?></span>
                </a>
                <a href="#" data-section="agents">
                    <i class="bi bi-people-fill"></i>
                    <span>All Agents</span>
                </a>
                <div style="padding: 1rem 1.5rem 0.5rem; font-size: 0.7rem; font-weight: 600; text-transform: uppercase; color: rgba(255,255,255,0.5);">Account</div>
                <a href="/safephoneagent/public/logout-handler.php">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="main-content">
            <div class="topbar">
                <h1 class="topbar-title" id="pageTitle">Dashboard</h1>
            </div>

            <div class="content">
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
                    <?php unset($_SESSION['success']); ?>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['temp_password'])): ?>
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Temporary Password:</strong> <code><?= htmlspecialchars($_SESSION['temp_password']) ?></code>
                        <button type="button" class="btn-close float-end" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['temp_password']); ?>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['error']) ?></div>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>
                
                <!-- Dashboard Section -->
                <div id="dashboard" class="section active">
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-icon blue"><i class="bi bi-file-earmark-text"></i></div>
                            <div>
                                <div class="stat-value"><?= $stats['total'] ?? 0 ?></div>
                                <div class="stat-label">Total Applications</div>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon yellow"><i class="bi bi-hourglass-split"></i></div>
                            <div>
                                <div class="stat-value"><?= $stats['pending'] ?? 0 ?></div>
                                <div class="stat-label">Pending Approval</div>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon green"><i class="bi bi-patch-check-fill"></i></div>
                            <div>
                                <div class="stat-value"><?= $stats['certified'] ?? 0 ?></div>
                                <div class="stat-label">Certified Agents</div>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon red"><i class="bi bi-x-circle-fill"></i></div>
                            <div>
                                <div class="stat-value"><?= $stats['rejected'] ?? 0 ?></div>
                                <div class="stat-label">Rejected</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Actions -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title"><i class="bi bi-lightning-charge-fill me-2"></i>Quick Actions</h3>
                        </div>
                        <div class="card-body">
                            <div class="d-flex gap-3 flex-wrap">
                                <a href="/safephoneagent/public/admin-generate-report.php?type=summary" target="_blank" class="btn btn-primary">
                                    <i class="bi bi-file-earmark-bar-graph me-1"></i>Generate Report
                                </a>
                                <a href="#" class="btn btn-success" data-section="pending">
                                    <i class="bi bi-clock-history me-1"></i>View Pending
                                </a>
                                <a href="#" class="btn btn-info text-white" data-section="agents">
                                    <i class="bi bi-people-fill me-1"></i>All Agents
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Pending Approvals -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"><i class="bi bi-clock-history me-2"></i>Pending Approvals</h3>
                        </div>
                        <div class="card-body">
                            <?php if (empty($pendingCerts)): ?>
                                <div class="text-center text-muted py-4">
                                    <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
                                    <p class="mt-3">No pending applications</p>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Agent</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <th>Location</th>
                                                <th>Applied</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($pendingCerts as $cert): ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <div class="user-avatar" style="width: 35px; height: 35px; font-size: 0.85rem;"><?= htmlspecialchars(strtoupper(substr($cert['full_name'] ?: $cert['email'], 0, 2))) ?></div>
                                                        <span><?= htmlspecialchars($cert['full_name'] ?: 'N/A') ?></span>
                                                    </div>
                                                </td>
                                                <td><?= htmlspecialchars($cert['email']) ?></td>
                                                <td><?= htmlspecialchars($cert['phone'] ?: '-') ?></td>
                                                <td><?= htmlspecialchars($cert['state'] ?: '-') ?>, <?= htmlspecialchars($cert['lga'] ?: '-') ?></td>
                                                <td><?= date('M d, Y', strtotime($cert['created_at'])) ?></td>
                                                <td>
                                                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#approvalModal" 
                                                        data-cert-id="<?= $cert['id'] ?>"
                                                        data-cert-name="<?= htmlspecialchars($cert['full_name'] ?: 'N/A') ?>"
                                                        data-cert-email="<?= htmlspecialchars($cert['email']) ?>"
                                                        data-cert-phone="<?= htmlspecialchars($cert['phone'] ?: '-') ?>"
                                                        data-cert-location="<?= htmlspecialchars($cert['state'] ?: '-') ?>, <?= htmlspecialchars($cert['lga'] ?: '-') ?>"
                                                        data-cert-date="<?= date('M d, Y', strtotime($cert['created_at'])) ?>">
                                                        <i class="bi bi-eye me-1"></i>Review
                                                    </button>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Recent Certifications -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"><i class="bi bi-clock me-2"></i>Recent Certifications</h3>
                        </div>
                        <div class="card-body">
                            <?php if (empty($recentCerts)): ?>
                                <div class="text-center text-muted py-4">No recent certifications</div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr><th>Agent</th><th>Email</th><th>Status</th><th>Date</th></tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($recentCerts as $cert): ?>
                                                <?php
                                                $statusClass = match($cert['status']) {
                                                    'pending_approval' => 'badge-warning',
                                                    'certified_agent' => 'badge-success',
                                                    'rejected' => 'badge-danger',
                                                    'expired' => 'badge-secondary',
                                                    default => 'badge-secondary'
                                                };
                                                ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($cert['full_name'] ?: 'N/A') ?></td>
                                                    <td><?= htmlspecialchars($cert['email']) ?></td>
                                                    <td><span class="badge <?= $statusClass ?>"><?= htmlspecialchars(str_replace('_', ' ', $cert['status'])) ?></span></td>
                                                    <td><?= date('M d, Y', strtotime($cert['created_at'])) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Agents Section -->
                <div id="agents" class="section">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"><i class="bi bi-people-fill me-2"></i>All Agents</h3>
                            <div class="d-flex gap-2">
                                <a href="/safephoneagent/public/admin-generate-report.php?type=summary" target="_blank" class="btn btn-primary btn-sm">
                                    <i class="bi bi-file-earmark-bar-graph"></i> Generate Report
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr><th>Name</th><th>Email</th><th>Phone</th><th>State</th><th>Role</th><th>Certifications</th><th>Joined</th><th>Actions</th></tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($allUsers)): ?>
                                            <tr><td colspan="8" class="text-center text-muted">No users found</td></tr>
                                        <?php else: ?>
                                            <?php foreach ($allUsers as $user): ?>
                                                <?php
                                                $roleClass = match($user['role']) {
                                                    'super_admin' => 'badge-info',
                                                    'admin' => 'badge-info',
                                                    'moderator' => 'badge-warning',
                                                    'certified_agent' => 'badge-success',
                                                    'pending' => 'badge-secondary',
                                                    'rejected' => 'badge-secondary',
                                                    'expired' => 'badge-secondary',
                                                    'suspended' => 'badge-danger',
                                                    default => 'badge-secondary'
                                                };
                                                ?>
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center gap-2">
                                                            <div class="user-avatar" style="width: 35px; height: 35px; font-size: 0.85rem;"><?= htmlspecialchars(strtoupper(substr($user['full_name'] ?: $user['email'], 0, 2))) ?></div>
                                                            <span><?= htmlspecialchars($user['full_name'] ?: 'N/A') ?></span>
                                                        </div>
                                                    </td>
                                                    <td><?= htmlspecialchars($user['email']) ?></td>
                                                    <td><?= htmlspecialchars($user['phone'] ?: '-') ?></td>
                                                    <td><?= htmlspecialchars($user['state'] ?: '-') ?></td>
                                                    <td><span class="badge <?= $roleClass ?>"><?= htmlspecialchars(str_replace('_', ' ', $user['role'])) ?></span></td>
                                                    <td><?= $user['certification_count'] ?? 0 ?></td>
                                                    <td><?= date('M d, Y', strtotime($user['created_at'])) ?></td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <button class="btn btn-sm btn-secondary" data-bs-toggle="dropdown">
                                                                <i class="bi bi-three-dots-vertical"></i>
                                                            </button>
                                                            <ul class="dropdown-menu">
                                                                <?php if ($user['role'] !== 'super_admin'): ?>
                                                                <li>
                                                                    <form action="/safephoneagent/public/admin-reset-password.php" method="POST" style="display: inline;" onsubmit="return confirm('Reset password for this user?')">
                                                                        <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                                                        <button type="submit" class="dropdown-item">
                                                                            <i class="bi bi-key me-1"></i>Reset Password
                                                                        </button>
                                                                    </form>
                                                                </li>
                                                                <?php endif; ?>
                                                                <?php if ($user['role'] !== 'suspended' && $user['id'] !== $_SESSION['user_id']): ?>
                                                                <li>
                                                                    <form action="/safephoneagent/public/admin-suspend-user.php" method="POST" style="display: inline;" onsubmit="return confirm('Suspend this user account?')">
                                                                        <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                                                        <input type="hidden" name="action" value="suspend">
                                                                        <button type="submit" class="dropdown-item text-danger">
                                                                            <i class="bi bi-pause-circle me-1"></i>Suspend Account
                                                                        </button>
                                                                    </form>
                                                                </li>
                                                                <?php elseif ($user['role'] === 'suspended'): ?>
                                                                <li>
                                                                    <form action="/safephoneagent/public/admin-suspend-user.php" method="POST" style="display: inline;" onsubmit="return confirm('Activate this user account?')">
                                                                        <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                                                        <input type="hidden" name="action" value="activate">
                                                                        <button type="submit" class="dropdown-item text-success">
                                                                            <i class="bi bi-play-circle me-1"></i>Activate Account
                                                                        </button>
                                                                    </form>
                                                                </li>
                                                                <?php endif; ?>
                                                                <?php if ($user['id'] !== $_SESSION['user_id']): ?>
                                                                <li><hr class="dropdown-divider"></li>
                                                                <li>
                                                                    <form action="/safephoneagent/public/admin-delete-user.php" method="POST" style="display: inline;" onsubmit="return confirm('DELETE this user permanently? This cannot be undone!')">
                                                                        <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                                                        <button type="submit" class="dropdown-item text-danger">
                                                                            <i class="bi bi-trash me-1"></i>Delete User
                                                                        </button>
                                                                    </form>
                                                                </li>
                                                                <?php endif; ?>
                                                            </ul>
                                                        </div>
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
                
                <!-- Activity Log -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="bi bi-activity me-2"></i>Recent Activity</h3>
                    </div>
                    <div class="card-body">
                        <?php
                        // Get recent audit logs
                        try {
                            $auditModel = new \App\AuditLog();
                            $logs = $auditModel->getLogs(10);
                        } catch (\Exception $e) {
                            $logs = [];
                        }
                        
                        if (empty($logs)):
                        ?>
                            <div class="text-center text-muted py-4">No recent activity</div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Time</th>
                                            <th>User</th>
                                            <th>Action</th>
                                            <th>Details</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($logs as $log): ?>
                                        <tr>
                                            <td><?= date('M d, H:i', strtotime($log['created_at'])) ?></td>
                                            <td><?= htmlspecialchars($log['performed_by_email'] ?: 'System') ?></td>
                                            <td><span class="badge bg-secondary"><?= htmlspecialchars(str_replace('_', ' ', $log['action'])) ?></span></td>
                                            <td>
                                                <?php 
                                                if ($log['details']) {
                                                    $details = json_decode($log['details'], true);
                                                    if ($details) {
                                                        echo '<small class="text-muted">';
                                                        foreach ($details as $key => $value) {
                                                            echo htmlspecialchars("$key: $value") . ' ';
                                                        }
                                                        echo '</small>';
                                                    }
                                                } else {
                                                    echo '-';
                                                }
                                                ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Approval Modal -->
    <div class="modal fade" id="approvalModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="/safephoneagent/public/approve-certification.php" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="bi bi-shield-check me-2"></i>Review Application</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="cert_id" id="modalCertId">
                        <div id="applicantDetails" class="mb-3"></div>
                        <div id="rejectionField" style="display: none;">
                            <label class="form-label">Rejection Reason</label>
                            <textarea class="form-control" name="rejection_reason" rows="3" placeholder="Enter reason for rejection..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-danger" id="rejectBtn"><i class="bi bi-x-lg me-1"></i>Reject</button>
                        <button type="submit" name="action" value="approve" class="btn btn-success"><i class="bi bi-check-lg me-1"></i>Approve</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Session Timeout Warning Modal -->
    <div class="modal fade" id="timeoutModal" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title"><i class="bi bi-clock-history me-2"></i>Session Timeout Warning</h5>
                </div>
                <div class="modal-body text-center">
                    <p class="mb-3">Your session is about to expire due to inactivity.</p>
                    <div class="display-4 text-warning mb-3">
                        <span id="timeoutCountdown">05:00</span>
                    </div>
                    <p class="text-muted small">Click "Stay Logged In" to continue your session.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="window.location.href='/safephoneagent/public/logout-handler.php'">
                        <i class="bi bi-box-arrow-right me-1"></i>Logout
                    </button>
                    <button type="button" class="btn btn-primary" onclick="extendSession()">
                        <i class="bi bi-check-lg me-1"></i>Stay Logged In
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Session timeout monitoring
        const IDLE_TIMEOUT = <?= Security::$idleTimeout ?>; // 15 minutes
        const WARNING_TIME = 300; // Show warning 5 minutes before timeout
        let idleTime = <?= $sessionInfo['idle_time'] ?>;
        let warningShown = false;
        
        // Update idle time on user activity
        ['mousedown', 'mousemove', 'keypress', 'scroll', 'touchstart'].forEach(event => {
            document.addEventListener(event, () => {
                idleTime = 0;
                warningShown = false;
            }, true);
        });
        
        // Countdown timer
        setInterval(() => {
            idleTime++;
            
            const remaining = Math.max(0, IDLE_TIMEOUT - idleTime);
            const minutes = Math.floor(remaining / 60);
            const seconds = remaining % 60;
            
            // Show warning
            if (remaining <= WARNING_TIME && !warningShown) {
                warningShown = true;
                const timeoutModal = new bootstrap.Modal(document.getElementById('timeoutModal'));
                timeoutModal.show();
                
                // Update countdown in modal
                const countdownEl = document.getElementById('timeoutCountdown');
                const countdownInterval = setInterval(() => {
                    const currentRemaining = Math.max(0, IDLE_TIMEOUT - idleTime);
                    const mins = Math.floor(currentRemaining / 60);
                    const secs = currentRemaining % 60;
                    countdownEl.textContent = 
                        String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
                    
                    if (currentRemaining <= 0) {
                        clearInterval(countdownInterval);
                        window.location.href = '/safephoneagent/public/logout-handler.php';
                    }
                }, 1000);
            }
            
            // Auto logout
            if (remaining <= 0) {
                window.location.href = '/safephoneagent/public/logout-handler.php';
            }
        }, 1000);
        
        // Extend session
        function extendSession() {
            fetch('/safephoneagent/public/extend-session.php', { method: 'POST' })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        idleTime = 0;
                        warningShown = false;
                        bootstrap.Modal.getInstance(document.getElementById('timeoutModal')).hide();
                    }
                });
        }
    </script>
    <script>
        // Section navigation
        document.querySelectorAll('.sidebar-menu a[data-section], .btn[data-section]').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const sectionId = this.getAttribute('data-section');
                
                document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
                document.getElementById(sectionId).classList.add('active');
                
                document.querySelectorAll('.sidebar-menu a').forEach(a => a.classList.remove('active'));
                document.querySelectorAll('.sidebar-menu a[data-section="' + sectionId + '"]').forEach(a => a.classList.add('active'));
                
                const titles = {
                    'dashboard': 'Dashboard',
                    'pending': 'Pending Approvals',
                    'agents': 'All Agents'
                };
                document.getElementById('pageTitle').textContent = titles[sectionId] || 'Dashboard';
            });
        });
        
        // Approval modal
        document.getElementById('approvalModal')?.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            document.getElementById('modalCertId').value = button.getAttribute('data-cert-id');
            document.getElementById('applicantDetails').innerHTML = 
                '<div class="row g-2">' +
                '<div class="col-6"><small class="text-muted">Name:</small><br><strong>' + button.getAttribute('data-cert-name') + '</strong></div>' +
                '<div class="col-6"><small class="text-muted">Email:</small><br><strong>' + button.getAttribute('data-cert-email') + '</strong></div>' +
                '<div class="col-6"><small class="text-muted">Phone:</small><br>' + button.getAttribute('data-cert-phone') + '</div>' +
                '<div class="col-6"><small class="text-muted">Location:</small><br>' + button.getAttribute('data-cert-location') + '</div>' +
                '<div class="col-12"><small class="text-muted">Applied:</small><br>' + button.getAttribute('data-cert-date') + '</div>' +
                '</div>';
        });
        
        document.getElementById('rejectBtn')?.addEventListener('click', function() {
            document.getElementById('rejectionField').style.display = 'block';
            const form = document.querySelector('#approvalModal form');
            form.action = '/safephoneagent/public/reject-certification.php';
        });
        
        document.getElementById('approvalModal')?.addEventListener('hidden.bs.modal', function() {
            document.getElementById('rejectionField').style.display = 'none';
        });
    </script>
</body>
</html>
