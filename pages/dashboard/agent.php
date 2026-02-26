<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$userId = $_SESSION['user_id'];
$userEmail = $_SESSION['email'] ?? '';
$userRole = $_SESSION['role'] ?? 'pending';
$userName = $_SESSION['full_name'] ?? '';

define('BASE_PATH', dirname(__DIR__, 2));
require_once BASE_PATH . '/vendor/autoload.php';
require_once BASE_PATH . '/src/helpers.php';

use App\User;
use App\Profile;
use App\Certification;

try {
    $userModel = new User();
    $user = $userModel->getUserWithProfileAndRole($userId);
    
    if ($user) {
        $userName = $user['full_name'] ?: $userName;
        $userPhone = $user['phone'] ?? '';
        $userState = $user['state'] ?? '';
        $userLga = $user['lga'] ?? '';
        $userBankName = $user['bank_name'] ?? '';
        $userAccountNumber = $user['account_number'] ?? '';
        $userAccountName = $user['account_name'] ?? '';
    }
    
    $certModel = new Certification();
    $certifications = $certModel->getByUserId($userId);
} catch (\Exception $e) {
    error_log("Agent dashboard error: " . $e->getMessage());
    $certifications = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agent Dashboard - SafePhone</title>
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
        
        .wrapper {
            display: flex;
            width: 100%;
        }
        
        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #1e1b4b 0%, #312e81 100%);
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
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
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, var(--primary), var(--info));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .user-info .user-name {
            color: white;
            font-weight: 600;
            font-size: 0.95rem;
        }
        
        .user-info .user-role {
            color: rgba(255,255,255,0.7);
            font-size: 0.8rem;
            text-transform: capitalize;
        }
        
        .sidebar-menu {
            padding: 1rem 0;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.875rem 1.5rem;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        
        .sidebar-menu a i {
            width: 20px;
            text-align: center;
        }
        
        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            flex: 1;
            min-height: 100vh;
        }
        
        /* Topbar */
        .topbar {
            background: white;
            padding: 1rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #e5e7eb;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .topbar-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1f2937;
        }
        
        /* Content */
        .content {
            padding: 2rem;
        }
        
        /* Stats Cards */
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
            width: 60px;
            height: 60px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        
        .stat-icon.blue { background: rgba(59, 130, 246, 0.1); color: var(--info); }
        .stat-icon.green { background: rgba(16, 185, 129, 0.1); color: var(--success); }
        .stat-icon.yellow { background: rgba(245, 158, 11, 0.1); color: var(--warning); }
        .stat-icon.purple { background: rgba(79, 70, 229, 0.1); color: var(--primary); }
        
        .stat-value {
            font-size: 1.75rem;
            font-weight: 700;
            color: #1f2937;
        }
        
        .stat-label {
            color: #6b7280;
            font-size: 0.875rem;
        }
        
        /* Cards */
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
        
        .card-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: #1f2937;
            margin: 0;
        }
        
        .card-body {
            padding: 1.5rem;
        }
        
        /* Table */
        .table {
            margin: 0;
        }
        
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
        
        .table tbody tr:hover {
            background: #f9fafb;
        }
        
        /* Badges */
        .badge {
            padding: 0.375rem 0.75rem;
            border-radius: 50px;
            font-weight: 500;
            font-size: 0.75rem;
        }
        
        .badge-warning { background: rgba(245, 158, 11, 0.1); color: var(--warning); }
        .badge-success { background: rgba(16, 185, 129, 0.1); color: var(--success); }
        .badge-danger { background: rgba(239, 68, 68, 0.1); color: var(--danger); }
        .badge-secondary { background: rgba(107, 114, 128, 0.1); color: #6b7280; }
        .badge-info { background: rgba(59, 130, 246, 0.1); color: var(--info); }
        
        /* Buttons */
        .btn {
            border-radius: 10px;
            padding: 0.5rem 1rem;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: var(--primary);
            border: none;
        }
        
        .btn-primary:hover {
            background: var(--primary-dark);
        }
        
        .btn-success {
            background: var(--success);
            border: none;
        }
        
        .btn-sm {
            padding: 0.375rem 0.75rem;
            font-size: 0.8125rem;
        }
        
        /* Alerts */
        .alert {
            border-radius: 12px;
            border: none;
            padding: 1rem;
        }
        
        .alert-success { background: #d1fae5; color: #065f46; }
        .alert-danger { background: #fee2e2; color: #991b1b; }
        .alert-info { background: #dbeafe; color: #1e40af; }
        
        /* Profile Section */
        .profile-section {
            display: none;
        }
        
        .form-label {
            font-weight: 500;
            color: #374151;
            margin-bottom: 0.5rem;
        }
        
        .form-control {
            border-radius: 10px;
            border: 1px solid #d1d5db;
            padding: 0.625rem 1rem;
        }
        
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                <i class="bi bi-shield-check"></i>
                <span>SafePhone Agent</span>
            </div>
            
            <div class="sidebar-user">
                <div class="user-avatar"><?= htmlspecialchars(strtoupper(substr($userName ?: $userEmail, 0, 2))) ?></div>
                <div class="user-info">
                    <div class="user-name"><?= htmlspecialchars($userName ?: 'Agent') ?></div>
                    <div class="user-role"><?= htmlspecialchars($userRole) ?></div>
                </div>
            </div>
            
            <nav class="sidebar-menu">
                <a href="#" class="active" id="menuDashboard">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </a>
                <a href="#" id="menuProfile">
                    <i class="bi bi-person-fill"></i>
                    <span>My Profile</span>
                </a>
                <a href="#" id="menuCertifications">
                    <i class="bi bi-patch-check-fill"></i>
                    <span>Certifications</span>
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
            <!-- Topbar -->
            <div class="topbar">
                <h1 class="topbar-title" id="pageTitle">Dashboard</h1>
            </div>

            <!-- Content -->
            <div class="content">
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']) ?></div>
                    <?php unset($_SESSION['success']); ?>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['error']) ?></div>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>
                
                <!-- Dashboard Overview -->
                <div id="dashboardOverview">
                    <!-- Stats -->
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-icon purple"><i class="bi bi-patch-check"></i></div>
                            <div>
                                <div class="stat-value"><?= htmlspecialchars(ucfirst(str_replace('_', ' ', $userRole))) ?></div>
                                <div class="stat-label">Certification Status</div>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon green"><i class="bi bi-file-earmark-check"></i></div>
                            <div>
                                <div class="stat-value"><?= count($certifications) ?></div>
                                <div class="stat-label">Total Certifications</div>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon yellow"><i class="bi bi-hourglass-split"></i></div>
                            <div>
                                <div class="stat-value"><?php
                                    $certified = array_filter($certifications, fn($c) => $c['status'] === 'certified_agent');
                                    if ($certified) {
                                        $cert = reset($certified);
                                        if ($cert['expires_at']) {
                                            $expiryDate = new DateTime($cert['expires_at']);
                                            $now = new DateTime();
                                            echo $now->diff($expiryDate)->days . ' days';
                                        } else { echo '-'; }
                                    } else { echo '-'; }
                                ?></div>
                                <div class="stat-label">Certificate Expires</div>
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
                                <?php if (in_array($userRole, ['pending', 'rejected'])): ?>
                                <form action="/safephoneagent/public/apply-certification.php" method="POST" style="display: inline;">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-plus-lg me-1"></i>Apply for Certification
                                    </button>
                                </form>
                                <?php endif; ?>
                                <button type="button" class="btn btn-success" id="btnUpdateProfile">
                                    <i class="bi bi-person-gear me-1"></i>Update Profile
                                </button>
                                <?php 
                                $hasCertified = false;
                                $certifiedCert = null;
                                foreach ($certifications as $cert) {
                                    if ($cert['status'] === 'certified_agent') {
                                        $hasCertified = true;
                                        $certifiedCert = $cert;
                                        break;
                                    }
                                }
                                if ($hasCertified): ?>
                                <a href="/safephoneagent/public/certificate.php?id=<?= $certifiedCert['id'] ?>" target="_blank" class="btn btn-primary">
                                    <i class="bi bi-download me-1"></i>Download Certificate
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Certifications Table -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"><i class="bi bi-patch-check me-2"></i>My Certifications</h3>
                        </div>
                        <div class="card-body">
                            <?php if (empty($certifications)): ?>
                                <div class="text-center text-muted py-4">
                                    <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
                                    <p class="mt-3">No certifications found</p>
                                    <?php if (in_array($userRole, ['pending', 'rejected'])): ?>
                                        <form action="/safephoneagent/public/apply-certification.php" method="POST" class="mt-3">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="bi bi-plus-lg me-1"></i>Apply Now
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-info mb-3">
                                    <i class="bi bi-info-circle me-2"></i>
                                    <strong>Total Certifications:</strong> <?= count($certifications) ?>
                                </div>
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Status</th>
                                                <th>Applied Date</th>
                                                <th>Valid From</th>
                                                <th>Expires</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($certifications as $cert): ?>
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
                                                    <td><code><?= htmlspecialchars(substr($cert['id'], 0, 8)) ?>...</code></td>
                                                    <td><span class="badge <?= $statusClass ?>"><?= htmlspecialchars(str_replace('_', ' ', $cert['status'])) ?></span></td>
                                                    <td><?= date('M d, Y', strtotime($cert['created_at'])) ?></td>
                                                    <td><?= $cert['valid_from'] ? date('M d, Y', strtotime($cert['valid_from'])) : '-' ?></td>
                                                    <td><?= $cert['expires_at'] ? date('M d, Y', strtotime($cert['expires_at'])) : '-' ?></td>
                                                    <td>
                                                        <?php if ($cert['status'] === 'certified_agent'): ?>
                                                            <a href="/safephoneagent/public/certificate.php?id=<?= $cert['id'] ?>" target="_blank" class="btn btn-sm btn-primary">
                                                                <i class="bi bi-eye"></i> View Certificate
                                                            </a>
                                                        <?php elseif ($cert['status'] === 'pending_approval'): ?>
                                                            <span class="text-muted"><i class="bi bi-clock"></i> Pending Approval</span>
                                                        <?php elseif ($cert['status'] === 'rejected'): ?>
                                                            <span class="text-danger"><i class="bi bi-x-circle"></i> Rejected</span>
                                                        <?php endif; ?>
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
                
                <!-- Profile Section -->
                <div id="profileSection" class="profile-section">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"><i class="bi bi-person-fill me-2"></i>My Profile</h3>
                        </div>
                        <div class="card-body">
                            <form action="/safephoneagent/public/update-profile.php" method="POST">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Full Name</label>
                                            <input type="text" class="form-control" name="full_name" value="<?= htmlspecialchars($userName) ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Email</label>
                                            <input type="email" class="form-control" value="<?= htmlspecialchars($userEmail) ?>" disabled>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Phone</label>
                                            <input type="tel" class="form-control" name="phone" value="<?= htmlspecialchars($userPhone) ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">State</label>
                                            <input type="text" class="form-control" name="state" value="<?= htmlspecialchars($userState) ?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">LGA</label>
                                            <input type="text" class="form-control" name="lga" value="<?= htmlspecialchars($userLga) ?>">
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Bank Details Section -->
                                <div class="section-title mt-4">
                                    <i class="bi bi-bank"></i> Bank Details (For Payouts)
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Bank Name</label>
                                            <select class="form-control" name="bank_name">
                                                <option value="">Select Bank</option>
                                                <option value="Access Bank" <?= ($userBankName ?? '') === 'Access Bank' ? 'selected' : '' ?>>Access Bank</option>
                                                <option value="Ecobank" <?= ($userBankName ?? '') === 'Ecobank' ? 'selected' : '' ?>>Ecobank</option>
                                                <option value="Fidelity Bank" <?= ($userBankName ?? '') === 'Fidelity Bank' ? 'selected' : '' ?>>Fidelity Bank</option>
                                                <option value="First Bank" <?= ($userBankName ?? '') === 'First Bank' ? 'selected' : '' ?>>First Bank</option>
                                                <option value="First City Monument Bank" <?= ($userBankName ?? '') === 'First City Monument Bank' ? 'selected' : '' ?>>First City Monument Bank</option>
                                                <option value="Guaranty Trust Bank" <?= ($userBankName ?? '') === 'Guaranty Trust Bank' ? 'selected' : '' ?>>Guaranty Trust Bank</option>
                                                <option value="Heritage Bank" <?= ($userBankName ?? '') === 'Heritage Bank' ? 'selected' : '' ?>>Heritage Bank</option>
                                                <option value="Keystone Bank" <?= ($userBankName ?? '') === 'Keystone Bank' ? 'selected' : '' ?>>Keystone Bank</option>
                                                <option value="Polaris Bank" <?= ($userBankName ?? '') === 'Polaris Bank' ? 'selected' : '' ?>>Polaris Bank</option>
                                                <option value="Providus Bank" <?= ($userBankName ?? '') === 'Providus Bank' ? 'selected' : '' ?>>Providus Bank</option>
                                                <option value="Stanbic IBTC" <?= ($userBankName ?? '') === 'Stanbic IBTC' ? 'selected' : '' ?>>Stanbic IBTC</option>
                                                <option value="Standard Chartered" <?= ($userBankName ?? '') === 'Standard Chartered' ? 'selected' : '' ?>>Standard Chartered</option>
                                                <option value="Sterling Bank" <?= ($userBankName ?? '') === 'Sterling Bank' ? 'selected' : '' ?>>Sterling Bank</option>
                                                <option value="Suntrust Bank" <?= ($userBankName ?? '') === 'Suntrust Bank' ? 'selected' : '' ?>>Suntrust Bank</option>
                                                <option value="Union Bank" <?= ($userBankName ?? '') === 'Union Bank' ? 'selected' : '' ?>>Union Bank</option>
                                                <option value="United Bank for Africa" <?= ($userBankName ?? '') === 'United Bank for Africa' ? 'selected' : '' ?>>United Bank for Africa</option>
                                                <option value="Unity Bank" <?= ($userBankName ?? '') === 'Unity Bank' ? 'selected' : '' ?>>Unity Bank</option>
                                                <option value="Wema Bank" <?= ($userBankName ?? '') === 'Wema Bank' ? 'selected' : '' ?>>Wema Bank</option>
                                                <option value="Zenith Bank" <?= ($userBankName ?? '') === 'Zenith Bank' ? 'selected' : '' ?>>Zenith Bank</option>
                                                <option value="OPay" <?= ($userBankName ?? '') === 'OPay' ? 'selected' : '' ?>>OPay</option>
                                                <option value="Moniepoint" <?= ($userBankName ?? '') === 'Moniepoint' ? 'selected' : '' ?>>Moniepoint</option>
                                                <option value="PalmPay" <?= ($userBankName ?? '') === 'PalmPay' ? 'selected' : '' ?>>PalmPay</option>
                                                <option value="Smartcash" <?= ($userBankName ?? '') === 'Smartcash' ? 'selected' : '' ?>>Smartcash</option>
                                                <option value="MTN MoMo" <?= ($userBankName ?? '') === 'MTN MoMo' ? 'selected' : '' ?>>MTN MoMo</option>
                                                <option value="BellBank MFB" <?= ($userBankName ?? '') === 'BellBank MFB' ? 'selected' : '' ?>>BellBank MFB</option>
                                                <option value="Zain MFB" <?= ($userBankName ?? '') === 'Zain MFB' ? 'selected' : '' ?>>Zain MFB</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Account Number</label>
                                            <input type="text" class="form-control" name="account_number" value="<?= htmlspecialchars($userAccountNumber ?? '') ?>" placeholder="10-digit account number" maxlength="10">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">Account Name</label>
                                    <input type="text" class="form-control" name="account_name" value="<?= htmlspecialchars($userAccountName ?? '') ?>" placeholder="Account name as it appears in bank">
                                </div>
                                
                                <div class="mt-3">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-lg me-1"></i>Save Changes
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle profile section
        document.getElementById('btnUpdateProfile')?.addEventListener('click', function() {
            document.getElementById('dashboardOverview').style.display = 'none';
            document.getElementById('profileSection').style.display = 'block';
            document.getElementById('pageTitle').textContent = 'My Profile';
            
            document.querySelectorAll('.sidebar-menu a').forEach(a => a.classList.remove('active'));
            document.getElementById('menuProfile').classList.add('active');
        });
        
        document.getElementById('menuProfile')?.addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('dashboardOverview').style.display = 'none';
            document.getElementById('profileSection').style.display = 'block';
            document.getElementById('pageTitle').textContent = 'My Profile';
            
            document.querySelectorAll('.sidebar-menu a').forEach(a => a.classList.remove('active'));
            this.classList.add('active');
        });
        
        document.getElementById('menuDashboard')?.addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('dashboardOverview').style.display = 'block';
            document.getElementById('profileSection').style.display = 'none';
            document.getElementById('pageTitle').textContent = 'Dashboard';
            
            document.querySelectorAll('.sidebar-menu a').forEach(a => a.classList.remove('active'));
            this.classList.add('active');
        });
        
        document.getElementById('menuCertifications')?.addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('dashboardOverview').style.display = 'block';
            document.getElementById('profileSection').style.display = 'none';
            document.getElementById('pageTitle').textContent = 'Certifications';
            
            document.querySelectorAll('.sidebar-menu a').forEach(a => a.classList.remove('active'));
            this.classList.add('active');
        });
    </script>
</body>
</html>
