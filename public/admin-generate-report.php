<?php
/**
 * Admin - Generate Report Handler
 */

session_start();
define('BASE_PATH', dirname(__DIR__));
require_once BASE_PATH . '/vendor/autoload.php';
require_once BASE_PATH . '/src/helpers.php';

use App\Certification;
use App\UserRole;

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'super_admin'])) {
    redirect('../pages/login.php');
}

try {
    $certModel = new Certification();
    $userRoleModel = new UserRole();
    
    $reportType = $_GET['type'] ?? 'summary';
    $period = $_GET['period'] ?? 'all';
    
    // Get statistics
    $stats = $certModel->getStatistics();
    $allUsers = $userRoleModel->getAllUsersWithRoles();
    
    // Calculate additional stats
    $totalUsers = count($allUsers);
    $usersByRole = [];
    foreach ($allUsers as $user) {
        $role = $user['role'];
        if (!isset($usersByRole[$role])) {
            $usersByRole[$role] = 0;
        }
        $usersByRole[$role]++;
    }
    
    // Recent activity
    $recentCerts = $certModel->getRecent(20);
    
    // Generate date range
    $dateFrom = 'All Time';
    $dateTo = date('Y-m-d');
    
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Report - SafePhone Admin</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
        <style>
            body { font-family: 'Inter', sans-serif; background: #f5f5f5; padding: 2rem; }
            .report-container { 
                max-width: 1200px; 
                margin: 0 auto; 
                background: white; 
                padding: 3rem; 
                border-radius: 16px;
                box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            }
            .report-header {
                text-align: center;
                border-bottom: 3px solid #4f46e5;
                padding-bottom: 1.5rem;
                margin-bottom: 2rem;
            }
            .report-title { font-size: 2rem; color: #1e3a8a; margin-bottom: 0.5rem; }
            .report-subtitle { color: #64748b; }
            .stats-grid {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 1.5rem;
                margin: 2rem 0;
            }
            .stat-box {
                background: linear-gradient(135deg, #4f46e5, #7c3aed);
                color: white;
                padding: 1.5rem;
                border-radius: 12px;
                text-align: center;
            }
            .stat-value { font-size: 2.5rem; font-weight: 700; }
            .stat-label { font-size: 0.875rem; opacity: 0.9; }
            .table { margin-top: 2rem; }
            .table th { background: #f8fafc; font-weight: 600; }
            .print-btn {
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 12px 24px;
                background: #4f46e5;
                color: white;
                border: none;
                border-radius: 8px;
                cursor: pointer;
            }
            @media print {
                .print-btn, .no-print { display: none; }
                body { background: white; padding: 0; }
                .report-container { box-shadow: none; }
            }
        </style>
    </head>
    <body>
        <button class="print-btn no-print" onclick="window.print()">
            <i class="bi bi-printer me-2"></i>Print Report
        </button>
        
        <div class="report-container">
            <div class="report-header">
                <h1 class="report-title"><i class="bi bi-file-earmark-bar-graph"></i> Certification Report</h1>
                <p class="report-subtitle">Generated on <?= date('F d, Y h:i A') ?> | Period: <?= $dateFrom ?> to <?= $dateTo ?></p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-box">
                    <div class="stat-value"><?= $stats['total'] ?></div>
                    <div class="stat-label">Total Applications</div>
                </div>
                <div class="stat-box" style="background: linear-gradient(135deg, #10b981, #059669);">
                    <div class="stat-value"><?= $stats['certified'] ?></div>
                    <div class="stat-label">Certified Agents</div>
                </div>
                <div class="stat-box" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                    <div class="stat-value"><?= $stats['pending'] ?></div>
                    <div class="stat-label">Pending</div>
                </div>
                <div class="stat-box" style="background: linear-gradient(135deg, #ef4444, #dc2626);">
                    <div class="stat-value"><?= $stats['rejected'] ?></div>
                    <div class="stat-label">Rejected</div>
                </div>
            </div>
            
            <h4 class="mb-3"><i class="bi bi-people-fill"></i> Users by Role</h4>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Role</th>
                        <th>Count</th>
                        <th>Percentage</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $roleNames = [
                        'super_admin' => 'Super Admin',
                        'admin' => 'Admin',
                        'moderator' => 'Moderator',
                        'certified_agent' => 'Certified Agent',
                        'pending' => 'Pending',
                        'rejected' => 'Rejected',
                        'suspended' => 'Suspended'
                    ];
                    foreach ($roleNames as $role => $name): 
                        $count = $usersByRole[$role] ?? 0;
                        $percentage = $totalUsers > 0 ? round(($count / $totalUsers) * 100, 1) : 0;
                    ?>
                    <tr>
                        <td><?= $name ?></td>
                        <td><?= $count ?></td>
                        <td><?= $percentage ?>%</td>
                    </tr>
                    <?php endforeach; ?>
                    <tr class="table-primary">
                        <td><strong>Total</strong></td>
                        <td><strong><?= $totalUsers ?></strong></td>
                        <td><strong>100%</strong></td>
                    </tr>
                </tbody>
            </table>
            
            <h4 class="mb-3 mt-4"><i class="bi bi-clock-history"></i> Recent Certifications</h4>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Agent Name</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentCerts as $cert): 
                        $statusClass = match($cert['status']) {
                            'pending_approval' => 'warning',
                            'certified_agent' => 'success',
                            'rejected' => 'danger',
                            'expired' => 'secondary',
                            default => 'secondary'
                        };
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($cert['full_name'] ?: 'N/A') ?></td>
                        <td><?= htmlspecialchars($cert['email']) ?></td>
                        <td><span class="badge bg-<?= $statusClass ?>"><?= htmlspecialchars(str_replace('_', ' ', $cert['status'])) ?></span></td>
                        <td><?= date('M d, Y', strtotime($cert['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div class="mt-5 pt-4 border-top">
                <p class="text-center text-muted">
                    <small>© <?= date('Y') ?> SafePhone Agent Certification Portal. All rights reserved.</small>
                </p>
            </div>
        </div>
        
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>
    <?php
    
} catch (\Exception $e) {
    error_log("Report generation error: " . $e->getMessage());
    $_SESSION['error'] = 'Report generation failed: ' . $e->getMessage();
    redirect('../pages/dashboard/admin.php');
}
