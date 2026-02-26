<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - SafePhone Agent</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #4338ca;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        
        .register-container {
            background: white;
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            width: 100%;
            max-width: 650px;
            overflow: hidden;
        }
        
        .register-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 2.5rem 2rem;
            text-align: center;
            color: white;
        }
        
        .logo-circle {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            backdrop-filter: blur(10px);
        }
        
        .logo-circle i { font-size: 40px; }
        .register-header h1 { font-size: 1.75rem; font-weight: 700; margin-bottom: 0.5rem; }
        .register-header p { opacity: 0.9; font-size: 0.95rem; }
        
        .register-body { padding: 2.5rem 2rem; }
        
        .alert { border-radius: 12px; padding: 1rem; margin-bottom: 1.5rem; border: none; display: flex; align-items: center; gap: 0.75rem; }
        .alert-danger { background: #fee2e2; color: #991b1b; }
        .alert-success { background: #d1fae5; color: #065f46; }
        
        .section-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--primary);
            margin: 1.5rem 0 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #e0e7ff;
        }
        
        .form-group { margin-bottom: 1.25rem; }
        
        .form-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }
        
        .form-label .required { color: var(--primary); }
        
        .form-control {
            width: 100%;
            padding: 0.875rem 1rem 0.875rem 2.75rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }
        
        .input-icon { position: relative; }
        .input-icon i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
            color: #94a3b8;
            pointer-events: none;
        }
        
        .row { display: flex; gap: 1rem; }
        .col { flex: 1; }
        
        .btn-submit {
            width: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 1rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 1.5rem;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
        }
        
        .register-footer {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e2e8f0;
            color: #64748b;
            font-size: 0.9rem;
        }
        
        .register-footer a { color: var(--primary); font-weight: 600; text-decoration: none; }
        .register-footer a:hover { text-decoration: underline; }
        
        .terms-check {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }
        
        .terms-check input[type="checkbox"] {
            width: 20px;
            height: 20px;
            margin-top: 2px;
            accent-color: var(--primary);
            cursor: pointer;
        }
        
        .terms-check label {
            font-size: 0.9rem;
            color: #64748b;
            cursor: pointer;
            line-height: 1.5;
        }
        
        .terms-check a { color: var(--primary); text-decoration: none; }
        .password-hint { font-size: 0.8rem; color: #64748b; margin-top: 0.25rem; }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-header">
            <div class="logo-circle">
                <i class="bi bi-shield-check"></i>
            </div>
            <h1>Agent Registration Form</h1>
            <p>Join SafePhone Agent Certification Portal</p>
        </div>
        
        <div class="register-body">
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span><?= htmlspecialchars($_SESSION['error']) ?></span>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>
            
            <form action="/safephoneagent/public/register-handler.php" method="POST">
                <!-- Personal Information -->
                <div class="section-title">
                    <i class="bi bi-person-fill"></i> Personal Information
                </div>
                
                <div class="row">
                    <div class="col">
                        <div class="form-group">
                            <label class="form-label" for="full_name">
                                <i class="bi bi-person"></i> Full Name <span class="required">*</span>
                            </label>
                            <div class="input-icon">
                                <i class="bi bi-person"></i>
                                <input type="text" class="form-control" id="full_name" name="full_name" placeholder="Enter your full name" required>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="form-group">
                            <label class="form-label" for="email">
                                <i class="bi bi-envelope"></i> Email Address <span class="required">*</span>
                            </label>
                            <div class="input-icon">
                                <i class="bi bi-envelope"></i>
                                <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col">
                        <div class="form-group">
                            <label class="form-label" for="phone">
                                <i class="bi bi-telephone"></i> Phone Number <span class="required">*</span>
                            </label>
                            <div class="input-icon">
                                <i class="bi bi-telephone"></i>
                                <input type="tel" class="form-control" id="phone" name="phone" placeholder="+234-800-000-0000" required>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="form-group">
                            <label class="form-label" for="dob">
                                <i class="bi bi-calendar"></i> Date of Birth
                            </label>
                            <div class="input-icon">
                                <i class="bi bi-calendar"></i>
                                <input type="date" class="form-control" id="dob" name="dob">
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col">
                        <div class="form-group">
                            <label class="form-label" for="state">
                                <i class="bi bi-geo-alt"></i> State <span class="required">*</span>
                            </label>
                            <div class="input-icon">
                                <i class="bi bi-geo-alt"></i>
                                <select class="form-control" id="state" name="state" required>
                                    <option value="">Select State</option>
                                    <option value="Abia">Abia</option>
                                    <option value="Adamawa">Adamawa</option>
                                    <option value="Akwa Ibom">Akwa Ibom</option>
                                    <option value="Anambra">Anambra</option>
                                    <option value="Bauchi">Bauchi</option>
                                    <option value="Bayelsa">Bayelsa</option>
                                    <option value="Benue">Benue</option>
                                    <option value="Borno">Borno</option>
                                    <option value="Cross River">Cross River</option>
                                    <option value="Delta">Delta</option>
                                    <option value="Ebonyi">Ebonyi</option>
                                    <option value="Edo">Edo</option>
                                    <option value="Ekiti">Ekiti</option>
                                    <option value="Enugu">Enugu</option>
                                    <option value="FCT">FCT</option>
                                    <option value="Gombe">Gombe</option>
                                    <option value="Imo">Imo</option>
                                    <option value="Jigawa">Jigawa</option>
                                    <option value="Kaduna">Kaduna</option>
                                    <option value="Kano">Kano</option>
                                    <option value="Katsina">Katsina</option>
                                    <option value="Kebbi">Kebbi</option>
                                    <option value="Kogi">Kogi</option>
                                    <option value="Kwara">Kwara</option>
                                    <option value="Lagos">Lagos</option>
                                    <option value="Nasarawa">Nasarawa</option>
                                    <option value="Niger">Niger</option>
                                    <option value="Ogun">Ogun</option>
                                    <option value="Ondo">Ondo</option>
                                    <option value="Osun">Osun</option>
                                    <option value="Oyo">Oyo</option>
                                    <option value="Plateau">Plateau</option>
                                    <option value="Rivers">Rivers</option>
                                    <option value="Sokoto">Sokoto</option>
                                    <option value="Taraba">Taraba</option>
                                    <option value="Yobe">Yobe</option>
                                    <option value="Zamfara">Zamfara</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="form-group">
                            <label class="form-label" for="lga">
                                <i class="bi bi-building"></i> LGA <span class="required">*</span>
                            </label>
                            <div class="input-icon">
                                <i class="bi bi-building"></i>
                                <input type="text" class="form-control" id="lga" name="lga" placeholder="Enter LGA" required>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="address">
                        <i class="bi bi-house-door"></i> Residential Address <span class="required">*</span>
                    </label>
                    <div class="input-icon">
                        <i class="bi bi-house-door"></i>
                        <textarea class="form-control" id="address" name="address" rows="3" placeholder="Enter your full residential address" required></textarea>
                    </div>
                </div>
                
                <!-- Account Information -->
                <div class="section-title">
                    <i class="bi bi-lock-fill"></i> Account Information
                </div>
                
                <div class="row">
                    <div class="col">
                        <div class="form-group">
                            <label class="form-label" for="password">
                                <i class="bi bi-lock"></i> Password <span class="required">*</span>
                            </label>
                            <div class="input-icon">
                                <i class="bi bi-lock"></i>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Create a password" required minlength="6">
                            </div>
                            <p class="password-hint"><i class="bi bi-info-circle"></i> Must be at least 6 characters</p>
                        </div>
                    </div>
                    <div class="col">
                        <div class="form-group">
                            <label class="form-label" for="confirm_password">
                                <i class="bi bi-lock-fill"></i> Confirm Password <span class="required">*</span>
                            </label>
                            <div class="input-icon">
                                <i class="bi bi-lock-fill"></i>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirm your password" required>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Bank Details -->
                <div class="section-title">
                    <i class="bi bi-bank"></i> Bank Details (For Payouts)
                </div>
                
                <div class="row">
                    <div class="col">
                        <div class="form-group">
                            <label class="form-label" for="bank_name">
                                <i class="bi bi-bank"></i> Bank Name <span class="required">*</span>
                            </label>
                            <div class="input-icon">
                                <i class="bi bi-bank"></i>
                                <select class="form-control" id="bank_name" name="bank_name" required>
                                    <option value="">Select Bank</option>
                                    <option value="Access Bank">Access Bank</option>
                                    <option value="Ecobank">Ecobank</option>
                                    <option value="Fidelity Bank">Fidelity Bank</option>
                                    <option value="First Bank">First Bank</option>
                                    <option value="First City Monument Bank">First City Monument Bank</option>
                                    <option value="Guaranty Trust Bank">Guaranty Trust Bank</option>
                                    <option value="Heritage Bank">Heritage Bank</option>
                                    <option value="Keystone Bank">Keystone Bank</option>
                                    <option value="Polaris Bank">Polaris Bank</option>
                                    <option value="Providus Bank">Providus Bank</option>
                                    <option value="Stanbic IBTC">Stanbic IBTC</option>
                                    <option value="Standard Chartered">Standard Chartered</option>
                                    <option value="Sterling Bank">Sterling Bank</option>
                                    <option value="Suntrust Bank">Suntrust Bank</option>
                                    <option value="Union Bank">Union Bank</option>
                                    <option value="United Bank for Africa">United Bank for Africa</option>
                                    <option value="Unity Bank">Unity Bank</option>
                                    <option value="Wema Bank">Wema Bank</option>
                                    <option value="Zenith Bank">Zenith Bank</option>
                                    <option value="OPay">OPay</option>
                                    <option value="Moniepoint">Moniepoint</option>
                                    <option value="PalmPay">PalmPay</option>
                                    <option value="Smartcash">Smartcash</option>
                                    <option value="MTN MoMo">MTN MoMo</option>
                                    <option value="BellBank MFB">BellBank MFB</option>
                                    <option value="Zain MFB">Zain MFB</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="form-group">
                            <label class="form-label" for="account_number">
                                <i class="bi bi-credit-card"></i> Account Number <span class="required">*</span>
                            </label>
                            <div class="input-icon">
                                <i class="bi bi-credit-card"></i>
                                <input type="text" class="form-control" id="account_number" name="account_number" placeholder="10-digit account number" pattern="[0-9]{10}" maxlength="10" required>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="account_name">
                        <i class="bi bi-person-badge"></i> Account Name <span class="required">*</span>
                    </label>
                    <div class="input-icon">
                        <i class="bi bi-person-badge"></i>
                        <input type="text" class="form-control" id="account_name" name="account_name" placeholder="Account name as it appears in bank" required>
                    </div>
                </div>
                
                <!-- Terms -->
                <div class="terms-check">
                    <input type="checkbox" id="terms" required>
                    <label for="terms">I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a></label>
                </div>
                
                <button type="submit" class="btn-submit">
                    <i class="bi bi-person-plus-fill me-2"></i>Create Account
                </button>
            </form>
            
            <div class="register-footer">
                Already have an account? <a href="login.php">Sign in</a>
            </div>
        </div>
    </div>
    <script>
        document.querySelector('form').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            const accountNumber = document.getElementById('account_number').value;
            
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Passwords do not match!');
                return;
            }
            
            if (accountNumber.length !== 10 || !/^\d+$/.test(accountNumber)) {
                e.preventDefault();
                alert('Account number must be 10 digits');
                return;
            }
        });
    </script>
</body>
</html>
