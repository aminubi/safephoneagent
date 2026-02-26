<?php
/**
 * Generate Certificate Handler
 */

session_start();

if (!isset($_SESSION['user_id'])) {
    die('Unauthorized');
}

define('BASE_PATH', dirname(__DIR__));
require_once BASE_PATH . '/vendor/autoload.php';
require_once BASE_PATH . '/src/helpers.php';

use App\Certification;
use App\User;

$certId = $_GET['id'] ?? '';
if (empty($certId)) {
    die('Certificate ID required');
}

$certModel = new Certification();
$cert = $certModel->findById($certId);

if (!$cert) {
    die('Certificate not found');
}

// Verify user owns this certificate
if ($cert['user_id'] !== $_SESSION['user_id']) {
    die('Unauthorized');
}

// Check if certified
if ($cert['status'] !== 'certified_agent') {
    die('Certificate not yet approved');
}

$userModel = new User();
$user = $userModel->findById($cert['user_id']);
$profile = $userModel->getUserWithProfileAndRole($cert['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate - SafePhone Agent</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Georgia', serif;
            background: #1a1a2e;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        .certificate-container {
            width: 1123px;
            height: 794px;
            background: white;
            position: relative;
            box-shadow: 0 0 30px rgba(0,0,0,0.3);
            page-break-inside: avoid;
        }
        .certificate {
            width: 100%;
            height: 100%;
            padding: 50px 60px;
            position: relative;
            background: linear-gradient(135deg, #fefefe 0%, #f8f9fa 100%);
        }
        .border-frame {
            position: absolute;
            top: 25px;
            left: 25px;
            right: 25px;
            bottom: 25px;
            border: 4px solid #1e3a8a;
            pointer-events: none;
        }
        .border-frame::before {
            content: '';
            position: absolute;
            top: 8px;
            left: 8px;
            right: 8px;
            bottom: 8px;
            border: 2px solid #3b82f6;
        }
        .corner-decoration {
            position: absolute;
            width: 60px;
            height: 60px;
            border: 4px solid #1e3a8a;
            z-index: 10;
        }
        .corner-decoration.top-left {
            top: 30px;
            left: 30px;
            border-right: none;
            border-bottom: none;
        }
        .corner-decoration.top-right {
            top: 30px;
            right: 30px;
            border-left: none;
            border-bottom: none;
        }
        .corner-decoration.bottom-left {
            bottom: 30px;
            left: 30px;
            border-right: none;
            border-top: none;
        }
        .corner-decoration.bottom-right {
            bottom: 30px;
            right: 30px;
            border-left: none;
            border-top: none;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
        }
        .logo {
            width: 70px;
            height: 70px;
            margin: 0 auto 12px;
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 36px;
        }
        .title {
            font-size: 42px;
            color: #1e3a8a;
            font-weight: bold;
            letter-spacing: 8px;
            margin-bottom: 8px;
        }
        .subtitle {
            font-size: 16px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 3px;
        }
        .content {
            text-align: center;
            margin: 30px 0;
        }
        .presented-to {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 12px;
            font-style: italic;
        }
        .agent-name {
            font-size: 36px;
            color: #1e293b;
            font-weight: bold;
            margin: 15px 0 25px;
            padding: 12px 30px;
            border-bottom: 3px solid #3b82f6;
            display: inline-block;
            max-width: 800px;
        }
        .certification-text {
            font-size: 15px;
            color: #475569;
            line-height: 1.8;
            max-width: 750px;
            margin: 25px auto;
        }
        .details-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin: 40px 0;
            padding: 25px;
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.05), rgba(30, 58, 138, 0.05));
            border-radius: 10px;
            border: 1px solid rgba(59, 130, 246, 0.1);
        }
        .detail-item {
            text-align: center;
        }
        .detail-label {
            font-size: 11px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 6px;
        }
        .detail-value {
            font-size: 15px;
            color: #1e293b;
            font-weight: bold;
        }
        .footer {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 50px;
            padding: 0 30px;
            position: relative;
        }
        .signature-section {
            text-align: center;
            flex: 1;
        }
        .signature-line {
            width: 200px;
            border-top: 2px solid #1e3a8a;
            margin: 30px auto 8px;
        }
        .signature-label {
            font-size: 12px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .seal {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 12px;
            text-align: center;
            font-weight: bold;
            box-shadow: 0 4px 15px rgba(30, 58, 138, 0.3);
            margin: 0 30px;
            flex-shrink: 0;
        }
        .certificate-id {
            position: absolute;
            bottom: 15px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 10px;
            color: #94a3b8;
            text-align: center;
        }
        .print-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 12px 24px;
            background: #3b82f6;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .print-btn:hover {
            background: #2563eb;
        }
        @media print {
            body {
                background: white;
                padding: 0;
            }
            .certificate-container {
                box-shadow: none;
                width: 100%;
                height: 100%;
            }
            .print-btn {
                display: none;
            }
        }
    </style>
</head>
<body>
    <button class="print-btn" onclick="window.print()">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="6 9 6 2 18 2 18 9"></polyline>
            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
            <rect x="6" y="14" width="12" height="8"></rect>
        </svg>
        Print Certificate
    </button>

    <div class="certificate-container">
        <div class="certificate">
            <div class="border-frame"></div>
            <div class="corner-decoration top-left"></div>
            <div class="corner-decoration top-right"></div>
            <div class="corner-decoration bottom-left"></div>
            <div class="corner-decoration bottom-right"></div>

            <div class="header">
                <div class="logo">🛡️</div>
                <h1 class="title">CERTIFICATE</h1>
                <p class="subtitle">SafePhone Agent Certification</p>
            </div>

            <div class="content">
                <p class="presented-to">This is to certify that</p>
                <div class="agent-name"><?= htmlspecialchars($profile['full_name'] ?: $cert['email']) ?></div>
                <p class="certification-text">
                    has successfully completed all requirements and has been approved as a
                    <strong>SafePhone Certified Agent</strong>, authorized to represent SafePhone
                    with professionalism and integrity.
                </p>

                <div class="details-grid">
                    <div class="detail-item">
                        <div class="detail-label">Certificate ID</div>
                        <div class="detail-value"><?= htmlspecialchars(substr($cert['id'], 0, 12)) ?>...</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Issue Date</div>
                        <div class="detail-value"><?= date('F d, Y', strtotime($cert['valid_from'])) ?></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Valid Until</div>
                        <div class="detail-value"><?= date('F d, Y', strtotime($cert['expires_at'])) ?></div>
                    </div>
                </div>
            </div>

            <div class="footer">
                <div class="signature-section">
                    <div class="signature-line"></div>
                    <div class="signature-label">Authorized Signature</div>
                </div>

                <div class="seal">
                    OFFICIAL<br>SEAL
                </div>

                <div class="signature-section">
                    <div class="signature-line"></div>
                    <div class="signature-label">Date Issued</div>
                </div>
            </div>

            <div class="certificate-id">
                Certificate ID: <?= htmlspecialchars($cert['id']) ?>
            </div>
        </div>
    </div>
</body>
</html>
