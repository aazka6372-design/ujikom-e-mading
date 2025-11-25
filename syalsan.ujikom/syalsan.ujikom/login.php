<?php
session_start();
include 'config.php';
?>
<!doctype html>
<html class="no-js" lang="zxx">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
         <title>Login - syalsan.ujikom </title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="manifest" href="site.webmanifest">
		<link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">
		<!-- CSS here -->
            <link rel="stylesheet" href="assets/css/bootstrap.min.css">
            <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
            <link rel="stylesheet" href="assets/css/ticker-style.css">
            <link rel="stylesheet" href="assets/css/flaticon.css">
            <link rel="stylesheet" href="assets/css/slicknav.css">
            <link rel="stylesheet" href="assets/css/animate.min.css">
            <link rel="stylesheet" href="assets/css/magnific-popup.css">
            <link rel="stylesheet" href="assets/css/fontawesome-all.min.css">
            <link rel="stylesheet" href="assets/css/themify-icons.css">
            <link rel="stylesheet" href="assets/css/slick.css">
            <link rel="stylesheet" href="assets/css/nice-select.css">
            <link rel="stylesheet" href="assets/css/style.css">
            <link rel="stylesheet" href="assets/css/responsive.css">
            <link rel="stylesheet" href="assets/css/animations.css">
            <style>
                .login-container {
                    min-height: 70vh;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    background: #f5f5f5;
                    padding: 50px 20px;
                }
                .login-box {
                    background: #fff;
                    padding: 40px;
                    border-radius: 8px;
                    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                    max-width: 450px;
                    width: 100%;
                }
                .login-box h2 {
                    text-align: center;
                    margin-bottom: 30px;
                    color: #333;
                    font-size: 28px;
                    font-weight: 600;
                }
                .form-group {
                    margin-bottom: 20px;
                }
                .form-group label {
                    display: block;
                    margin-bottom: 8px;
                    color: #333;
                    font-weight: 500;
                    font-size: 14px;
                }
                .form-group input {
                    width: 100%;
                    padding: 12px 15px;
                    border: 1px solid #ddd;
                    border-radius: 4px;
                    font-size: 14px;
                    transition: border-color 0.3s;
                }
                .form-group input:focus {
                    outline: none;
                    border-color: #007bff;
                }
                .btn-login {
                    width: 100%;
                    padding: 12px;
                    background: #007bff;
                    color: #fff;
                    border: none;
                    border-radius: 4px;
                    font-size: 16px;
                    font-weight: 600;
                    cursor: pointer;
                    transition: background 0.3s;
                }
                .btn-login:hover {
                    background: #0056b3;
                }
                .forgot-password {
                    text-align: center;
                    margin-top: 15px;
                }
                .forgot-password a {
                    color: #007bff;
                    text-decoration: none;
                    font-size: 14px;
                }
                .forgot-password a:hover {
                    text-decoration: underline;
                }
                .back-home {
                    text-align: center;
                    margin-top: 20px;
                }
                .back-home a {
                    color: #007bff;
                    text-decoration: none;
                    font-weight: 500;
                }
                .register-link {
                    text-align: center;
                    margin-top: 20px;
                    padding-top: 20px;
                    border-top: 1px solid #eee;
                }
                .register-link p {
                    color: #666;
                    font-size: 14px;
                    margin-bottom: 10px;
                }
                .register-link a {
                    color: #007bff;
                    text-decoration: none;
                    font-weight: 500;
                }
                .register-link a:hover {
                    text-decoration: underline;
                }
                .role-nav {
                    display: flex;
                    justify-content: center;
                    gap: 15px;
                    margin-bottom: 30px;
                    padding-bottom: 20px;
                    border-bottom: 1px solid #eee;
                }
                .role-nav a {
                    padding: 8px 20px;
                    border: 1px solid #ddd;
                    border-radius: 20px;
                    text-decoration: none;
                    color: #666;
                    font-size: 14px;
                    transition: all 0.3s;
                }
                .role-nav a:hover, .role-nav a.active {
                    background: #007bff;
                    color: #fff;
                    border-color: #007bff;
                }
                .alert {
                    padding: 12px;
                    margin-bottom: 20px;
                    border-radius: 4px;
                    text-align: center;
                }
                .alert-danger {
                    background: #f8d7da;
                    color: #721c24;
                    border: 1px solid #f5c6cb;
                }
                .otp-section {
                    margin-top: 20px;
                    padding: 20px;
                    background: #f8f9fa;
                    border-radius: 4px;
                    border: 1px solid #dee2e6;
                }
                .otp-display {
                    background: #e7f3ff;
                    padding: 15px;
                    border-radius: 4px;
                    text-align: center;
                    margin-bottom: 15px;
                    border: 2px solid #007bff;
                }
                .otp-code {
                    font-size: 24px;
                    font-weight: bold;
                    color: #007bff;
                    letter-spacing: 3px;
                    margin: 10px 0;
                }
                .otp-input {
                    text-align: center;
                    font-size: 18px;
                    letter-spacing: 5px;
                    font-weight: bold;
                }
                .btn-send-otp {
                    background: #28a745;
                    color: #fff;
                    border: none;
                    padding: 8px 16px;
                    border-radius: 4px;
                    font-size: 12px;
                    cursor: pointer;
                    margin-left: 10px;
                }
                .btn-send-otp:hover {
                    background: #218838;
                }
                .otp-timer {
                    color: #dc3545;
                    font-size: 12px;
                    margin-top: 5px;
                }
                
                .login-box {
                    animation: fadeInUp 0.8s ease-out;
                }
                
                .role-nav a {
                    transition: all 0.3s ease;
                }
                
                .role-nav a:hover {
                    transform: translateY(-2px);
                }
            </style>
   </head>

   <body>
       
    <!-- Preloader Start -->
    <div id="preloader-active">
        <div class="preloader d-flex align-items-center justify-content-center">
            <div class="preloader-inner position-relative">
                <div class="preloader-circle"></div>
                <div class="preloader-img pere-text">
                    <img src="assets/img/logo/logo.png" alt="">
                </div>
            </div>
        </div>
    </div>
    <!-- Preloader Start -->

     <?php include 'partials/header.php';?>
    
    <main>
    <div class="login-container">
        <div class="login-box animate-scaleIn">
            <h2>Login</h2>
            
            <!-- Role Navigation -->
            <div class="role-nav animate-fadeIn animate-delay-1">
                <a href="login.php?role=siswa" class="active hover-lift">Siswa</a>
                <a href="login.php?role=guru" class="hover-lift">Guru</a>
                <a href="login.php?role=admin" class="hover-lift">Admin</a>
            </div>
            
            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert alert-danger">
                    <?php 
                        echo $_SESSION['error']; 
                        unset($_SESSION['error']);
                    ?>
                </div>
            <?php endif; ?>
            
            <form action="login_process.php" method="post" id="loginForm">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Masukkan username" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                </div>
                
                <!-- OTP Section -->
                <div class="otp-section" id="otpSection">
                    <div class="otp-display" id="otpDisplay">
                        <div style="font-size: 14px; color: #666; margin-bottom: 10px;">Kode OTP Anda:</div>
                        <div class="otp-code" id="generatedOtp">----</div>
                        <button type="button" class="btn-send-otp" id="sendOtpBtn">Generate OTP</button>
                    </div>
                    <div class="form-group">
                        <label for="otp">Masukkan Kode OTP</label>
                        <input type="text" id="otp" name="otp" class="otp-input" placeholder="0000" maxlength="4">
                        <div class="otp-timer" id="otpTimer"></div>
                    </div>
                </div>
                
                <button type="submit" class="btn-login btn-animated" id="loginBtn">Login</button>
                <div class="forgot-password">
                    <a href="#">Lupa Password?</a>
                </div>
            </form>
            
            <div class="register-link">
                <p>Belum punya akun?</p>
                <a href="register.php">Daftar Sekarang</a>
            </div>
            
            <div class="back-home">
                <a href="index.php">← Kembali ke Beranda</a>
            </div>
        </div>
    </div>
    </main>

  <?php include 'partials/footer.php';?>
   
	<!-- JS here -->
	
		<!-- All JS Custom Plugins Link Here here -->
        <script src="./assets/js/vendor/modernizr-3.5.0.min.js"></script>
		<!-- Jquery, Popper, Bootstrap -->
		<script src="./assets/js/vendor/jquery-1.12.4.min.js"></script>
        <script src="./assets/js/popper.min.js"></script>
        <script src="./assets/js/bootstrap.min.js"></script>
	    <!-- Jquery Mobile Menu -->
        <script src="./assets/js/jquery.slicknav.min.js"></script>

		<!-- Jquery Slick , Owl-Carousel Plugins -->
        <script src="./assets/js/owl.carousel.min.js"></script>
        <script src="./assets/js/slick.min.js"></script>
        <!-- Date Picker -->
        <script src="./assets/js/gijgo.min.js"></script>
		<!-- One Page, Animated-HeadLin -->
        <script src="./assets/js/wow.min.js"></script>
		<script src="./assets/js/animated.headline.js"></script>
        <script src="./assets/js/jquery.magnific-popup.js"></script>

        <!-- Breaking New Pluging -->
        <script src="./assets/js/jquery.ticker.js"></script>
        <script src="./assets/js/site.js"></script>

		<!-- Scrollup, nice-select, sticky -->
        <script src="./assets/js/jquery.scrollUp.min.js"></script>
        <script src="./assets/js/jquery.nice-select.min.js"></script>
		<script src="./assets/js/jquery.sticky.js"></script>
        
        <!-- contact js -->
        <script src="./assets/js/contact.js"></script>
        <script src="./assets/js/jquery.form.js"></script>
        <script src="./assets/js/jquery.validate.min.js"></script>
        <script src="./assets/js/mail-script.js"></script>
        <script src="./assets/js/jquery.ajaxchimp.min.js"></script>
        
		<!-- Jquery Plugins, main Jquery -->	
        <script src="./assets/js/plugins.js"></script>
        <script src="./assets/js/main.js"></script>
        <script src="./assets/js/animations.js"></script>
    <script>
    // Handle role navigation active state
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const role = urlParams.get('role') || 'siswa';
        
        document.querySelectorAll('.role-nav a').forEach(link => {
            link.classList.remove('active');
            if (link.href.includes('role=' + role)) {
                link.classList.add('active');
            }
        });
        
        // OTP functionality
        const loginForm = document.getElementById('loginForm');
        const otpSection = document.getElementById('otpSection');
        const sendOtpBtn = document.getElementById('sendOtpBtn');
        const otpTimer = document.getElementById('otpTimer');
        const loginBtn = document.getElementById('loginBtn');
        const usernameInput = document.getElementById('username');
        const passwordInput = document.getElementById('password');
        const otpInput = document.getElementById('otp');
        
        let otpSent = false;
        let timerInterval;
        
        const generatedOtpDisplay = document.getElementById('generatedOtp');
        
        // Auto generate OTP on page load
        generateNewOtp();
        
        function generateNewOtp() {
            const otp = Math.floor(1000 + Math.random() * 9000);
            generatedOtpDisplay.textContent = otp;
            sessionStorage.setItem('otp', otp);
            sessionStorage.setItem('otpExpiry', Date.now() + 300000); // 5 minutes
            startTimer(300);
        }
        
        // Generate new OTP
        sendOtpBtn.addEventListener('click', function() {
            generateNewOtp();
            sendOtpBtn.textContent = 'Generate Ulang';
        });
        
        // Timer countdown
        function startTimer(seconds) {
            let timeLeft = seconds;
            
            timerInterval = setInterval(() => {
                const minutes = Math.floor(timeLeft / 60);
                const secs = timeLeft % 60;
                otpTimer.textContent = `Kode berlaku ${minutes}:${secs.toString().padStart(2, '0')}`;
                
                if (timeLeft <= 0) {
                    clearInterval(timerInterval);
                    otpTimer.textContent = 'Kode OTP telah kedaluwarsa';
                    generatedOtpDisplay.textContent = '----';
                    sendOtpBtn.textContent = 'Generate OTP';
                    sessionStorage.removeItem('otp');
                    sessionStorage.removeItem('otpExpiry');
                }
                
                timeLeft--;
            }, 1000);
        }
        
        // Form submission with OTP verification
        loginForm.addEventListener('submit', function(e) {
            if (!otpInput.value) {
                e.preventDefault();
                alert('Masukkan kode OTP');
                return;
            }
            
            const storedOtp = sessionStorage.getItem('otp');
            const otpExpiry = sessionStorage.getItem('otpExpiry');
            
            if (!storedOtp || Date.now() > parseInt(otpExpiry)) {
                e.preventDefault();
                alert('Kode OTP tidak valid atau telah kedaluwarsa');
                return;
            }
            
            if (otpInput.value !== storedOtp) {
                e.preventDefault();
                alert('Kode OTP salah');
                return;
            }
            
            // Clear OTP from storage
            sessionStorage.removeItem('otp');
            sessionStorage.removeItem('otpExpiry');
        });
        
        // Format OTP input
        otpInput.addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, '').substring(0, 4);
        });
    });
    </script>
    </body>
</html>
