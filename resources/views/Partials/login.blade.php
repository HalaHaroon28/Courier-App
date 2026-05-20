<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Courier System</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #fdf1df 0%, #f8e9d0 100%);
            height: 100vh;
            width: 100vw;
            overflow: hidden; /* ✅ No scroll at all */
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .container-fluid {
            height: 100vh;
            width: 100vw;
            padding: 15px;
            overflow: hidden; /* ✅ No scroll */
        }
        
        .row {
            height: 100%;
            width: 100%;
            margin: 0;
            overflow: hidden; /* ✅ No scroll */
        }
        
        /* Left Side - Decorative */
        .login-left {
            background: linear-gradient(145deg, #2d3436 0%, #1a1e1f 100%);
            border-radius: 30px 0 0 30px;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
            position: relative;
        }
        
        .login-left::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(241,176,74,0.1) 0%, transparent 70%);
            animation: rotate 30s linear infinite;
        }
        
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .left-content {
            position: relative;
            z-index: 1;
        }
        
        .logo-container {
            margin-bottom: 40px;
        }
        
        .logo-container img {
            height: 50px;
            filter: brightness(0) invert(1);
        }
        
        .left-title {
            color: white;
            font-size: 2.5rem;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 20px;
        }
        
        .left-title span {
            color: #f1b04a;
            display: block;
            font-size: 3rem;
        }
        
        .left-description {
            color: rgba(255,255,255,0.7);
            font-size: 1rem;
            line-height: 1.6;
            margin-bottom: 40px;
            max-width: 80%;
        }
        
        .stats-container {
            display: flex;
            gap: 30px;
        }
        
        .stat-item {
            flex: 1;
        }
        
        .stat-number {
            color: #f1b04a;
            font-size: 2rem;
            font-weight: 700;
            display: block;
        }
        
        .stat-label {
            color: rgba(255,255,255,0.6);
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .left-footer {
            position: relative;
            z-index: 1;
            color: rgba(255,255,255,0.4);
            font-size: 0.85rem;
        }
        
        /* Right Side - Login Form */
        .login-right {
            background: white;
            border-radius: 0 30px 30px 0;
            padding: 40px;
            height: 100%;
            overflow-y: auto; /* ✅ Sirf form ke andar scroll agar zaroorat ho */
            display: flex;
            align-items: center;
        }
        
        .login-right::-webkit-scrollbar {
            width: 5px;
        }
        
        .login-right::-webkit-scrollbar-thumb {
            background: #f1b04a;
            border-radius: 10px;
        }
        
        .login-form-container {
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
        }
        
        .welcome-back {
            margin-bottom: 30px;
        }
        
        .welcome-back h2 {
            color: #2d3436;
            font-weight: 700;
            font-size: 2rem;
            margin-bottom: 8px;
        }
        
        .welcome-back p {
            color: #636e72;
            font-size: 0.95rem;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            font-weight: 500;
            color: #2d3436;
            font-size: 0.9rem;
            margin-bottom: 8px;
            display: block;
        }
        
        .input-group-custom {
            position: relative;
            display: flex;
            align-items: center;
        }
        
        .input-icon {
            position: absolute;
            left: 15px;
            color: #f1b04a;
            z-index: 1;
            font-size: 1rem;
        }
        
        .form-control-custom {
            width: 100%;
            padding: 14px 14px 14px 45px;
            border: 2px solid #f0f0f0;
            border-radius: 12px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: #fafafa;
        }
        
        .form-control-custom:focus {
            outline: none;
            border-color: #f1b04a;
            background: white;
            box-shadow: 0 0 0 4px rgba(241, 176, 74, 0.1);
        }
        
        .form-control-custom::placeholder {
            color: #b2bec3;
            font-weight: 300;
        }
        
        .password-toggle {
            position: absolute;
            right: 15px;
            color: #636e72;
            cursor: pointer;
            z-index: 1;
            font-size: 1rem;
        }
        
        .password-toggle:hover {
            color: #f1b04a;
        }
        
        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 25px 0;
        }
        
        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .remember-me input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #f1b04a;
            cursor: pointer;
        }
        
        .remember-me label {
            color: #636e72;
            font-size: 0.9rem;
            cursor: pointer;
        }
        
        .forgot-password {
            color: #f1b04a;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        .forgot-password:hover {
            color: #e09c2e;
            text-decoration: underline;
        }
        
        .btn-login {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #f1b04a 0%, #e09c2e 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(241, 176, 74, 0.3);
            margin-bottom: 25px;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(241, 176, 74, 0.4);
            background: linear-gradient(135deg, #e09c2e 0%, #f1b04a 100%);
        }
        
        .btn-login:active {
            transform: translateY(0);
        }
        
        .divider {
            text-align: center;
            margin: 25px 0 20px;
            position: relative;
        }
        
        .divider::before,
        .divider::after {
            content: "";
            position: absolute;
            top: 50%;
            width: calc(50% - 70px);
            height: 1px;
            background: #e0e0e0;
        }
        
        .divider::before {
            left: 0;
        }
        
        .divider::after {
            right: 0;
        }
        
        .divider span {
            background: white;
            padding: 0 15px;
            color: #636e72;
            font-size: 0.9rem;
        }
        
        .test-credentials {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 15px;
            font-size: 0.85rem;
        }
        
        .test-credentials p {
            margin-bottom: 8px;
            color: #2d3436;
        }
        
        .test-credentials p:last-child {
            margin-bottom: 0;
        }
        
        .test-credentials strong {
            color: #f1b04a;
            min-width: 60px;
            display: inline-block;
        }
        
        .alert {
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert-danger {
            background: #fee;
            color: #c44545;
            border: 1px solid #fcc;
        }
        
        .alert-success {
            background: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #a5d6a7;
        }
        
        /* Responsive for tablets */
        @media (max-width: 992px) {
            .login-left {
                display: none; /* ✅ Mobile pe left side hide */
            }
            
            .login-right {
                border-radius: 30px;
            }
            
            .row {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Left Side - Decorative (60% width) -->
            <div class="col-lg-7 login-left">
                <div class="left-content">
                    <div class="logo-container">
                        <img src="{{ asset('User/assets/img/gallery/logo.png') }}" alt="Logo" onerror="this.src='https://via.placeholder.com/150x50?text=LOGO'">
                    </div>
                    
                    <div class="left-title">
                        Fast & Reliable
                        <span>Courier Service</span>
                    </div>
                    
                    <div class="left-description">
                        Track your shipments in real-time, get instant updates, and manage your deliveries with our advanced courier management system.
                    </div>
                    
                    <div class="stats-container">
                        <div class="stat-item">
                            <span class="stat-number">10K+</span>
                            <span class="stat-label">Deliveries</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">500+</span>
                            <span class="stat-label">Riders</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">24/7</span>
                            <span class="stat-label">Support</span>
                        </div>
                    </div>
                </div>
                
                <div class="left-footer">
                    © 2025 Courier System. All rights reserved.
                </div>
            </div>
            
            <!-- Right Side - Login Form (40% width) -->
            <div class="col-lg-5 login-right">
                <div class="login-form-container">
                    <div class="welcome-back">
                        <h2>Welcome Back! 👋</h2>
                        <p>Please login to your account to continue</p>
                    </div>
                    
                    <!-- Alert Messages -->
                    @if(session('error'))
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ session('error') }}
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i>
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div class="alert alert-danger" id="jsAlertMessage" style="display: none;">
                        <i class="fas fa-exclamation-circle"></i>
                        <span id="jsAlertText"></span>
                    </div>
                    
                    <!-- Login Form -->
                    <form action="{{ route('logincheck') }}" id="loginForm" method="POST">
                        @csrf
                        
                        <div class="form-group">
                            <label class="form-label" for="email">Email Address</label>
                            <div class="input-group-custom">
                                <i class="fas fa-envelope input-icon"></i>
                                <input type="email" class="form-control-custom" 
                                       id="email" name="email" value="{{ old('email') }}" 
                                       placeholder="Enter your email" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="password">Password</label>
                            <div class="input-group-custom">
                                <i class="fas fa-lock input-icon"></i>
                                <input type="password" class="form-control-custom" 
                                       id="password" name="password" 
                                       placeholder="Enter your password" required>
                                <i class="fas fa-eye password-toggle" id="togglePassword"></i>
                            </div>
                        </div>
                        
                        <div class="remember-forgot">
                            <div class="remember-me">
                                <input type="checkbox" id="remember" name="remember">
                                <label for="remember">Remember me</label>
                            </div>
                            <a href="#" class="forgot-password">Forgot Password?</a>
                        </div>
                        
                        <button type="submit" class="btn-login" id="loginButton">
                            <i class="fas fa-sign-in-alt" style="margin-right: 8px;"></i>
                            Login to Dashboard
                        </button>
                    </form>
                    
                    <div class="divider">
                        <span>Test Credentials</span>
                    </div>
                    
                    <div class="test-credentials">
                        <p><strong>Admin:</strong> admin@example.com / password123 </p>
                        <p><strong>Rider:</strong> rider@example.com / password123 </p>
                        <p><strong>User:</strong> user@example.com / password123 </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Password Toggle
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');
        
        if (togglePassword && password) {
            togglePassword.addEventListener('click', function (e) {
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);
                this.classList.toggle('fa-eye');
                this.classList.toggle('fa-eye-slash');
            });
        }
        
        // Form Validation
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const jsAlertDiv = document.getElementById('jsAlertMessage');
            const jsAlertText = document.getElementById('jsAlertText');

            if (!email || !password) {
                e.preventDefault(); 
                showJsAlert('Please fill in all fields', 'danger');
                return;
            }
            
            if (!isValidEmail(email)) {
                e.preventDefault(); 
                showJsAlert('Please enter a valid email address', 'danger');
                return;
            }
            
            document.getElementById('loginButton').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Logging in...';
            document.getElementById('loginButton').disabled = true;
        });
        
        function isValidEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }
        
        function showJsAlert(message, type) {
            const alertDiv = document.getElementById('jsAlertMessage');
            const alertText = document.getElementById('jsAlertText');
            
            alertText.textContent = message;
            alertDiv.style.display = 'flex';
            
            if (type === 'success') {
                alertDiv.className = 'alert alert-success';
            } else {
                alertDiv.className = 'alert alert-danger';
            }
            
            setTimeout(() => {
                alertDiv.style.display = 'none';
            }, 5000);
        }
    </script>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>