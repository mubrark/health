<?php
session_start();
// إذا كان المستخدم مسجل الدخول بالفعل، توجيهه للوحة التحكم
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام صحتي - تسجيل الدخول</title>
    <link rel="stylesheet" href="assets/css/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #1a5fb4 0%, #26a269 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <div class="logo">
                <i class="fas fa-heartbeat"></i>
                <h1>نظام صحتي</h1>
            </div>
            <p>ادخل بياناتك للوصول إلى نظام إدارة صحتك</p>
        </div>
        
        <form id="loginForm" class="login-form">
            <div class="input-group">
                <label for="email">
                    <i class="fas fa-envelope"></i> البريد الإلكتروني
                </label>
                <input type="email" id="email" name="email" required placeholder="example@domain.com">
            </div>
            
            <div class="input-group">
                <label for="password">
                    <i class="fas fa-lock"></i> كلمة المرور
                </label>
                <input type="password" id="password" name="password" required placeholder="********">
                <span class="toggle-password" id="togglePassword">
                    <i class="fas fa-eye"></i>
                </span>
            </div>
            
            <div class="remember-forgot">
                <label class="checkbox-label">
                    <input type="checkbox" name="remember" id="remember">
                    <span>تذكرني</span>
                </label>
                <a href="#" class="forgot-link">نسيت كلمة المرور؟</a>
            </div>
            
            <button type="submit" class="login-btn" id="loginBtn">
                <span id="btnText">تسجيل الدخول</span>
                <div class="loader" id="loader" style="display: none;"></div>
            </button>
            
            <div class="divider">
                <span>أو</span>
            </div>
            
            <div class="social-login">
                <button type="button" class="social-btn google">
                    <i class="fab fa-google"></i> تسجيل الدخول بحساب Google
                </button>
                <button type="button" class="social-btn apple">
                    <i class="fab fa-apple"></i> تسجيل الدخول بحساب Apple
                </button>
            </div>
            
            <div class="register-link">
                <p>ليس لديك حساب؟ <a href="#" id="registerLink">سجل الآن</a></p>
            </div>
        </form>
        
        <div class="login-footer">
            <p>© 2023 نظام صحتي. جميع الحقوق محفوظة.</p>
            <div class="footer-links">
                <a href="#">الشروط والأحكام</a>
                <a href="#">سياسة الخصوصية</a>
                <a href="#">الدعم الفني</a>
            </div>
        </div>
    </div>
    
    <!-- نافذة التسجيل (مخفية افتراضياً) -->
    <div class="modal" id="registerModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>إنشاء حساب جديد</h2>
                <button class="close-modal" id="closeModal">&times;</button>
            </div>
            <form id="registerForm">
                <div class="input-group">
                    <label for="regName"><i class="fas fa-user"></i> الاسم الكامل</label>
                    <input type="text" id="regName" name="name" required>
                </div>
                
                <div class="input-group">
                    <label for="regEmail"><i class="fas fa-envelope"></i> البريد الإلكتروني</label>
                    <input type="email" id="regEmail" name="email" required>
                </div>
                
                <div class="input-group">
                    <label for="regPassword"><i class="fas fa-lock"></i> كلمة المرور</label>
                    <input type="password" id="regPassword" name="password" required>
                </div>
                
                <div class="input-group">
                    <label for="regConfirmPassword"><i class="fas fa-lock"></i> تأكيد كلمة المرور</label>
                    <input type="password" id="regConfirmPassword" name="confirm_password" required>
                </div>
                
                <div class="input-group">
                    <label for="regPhone"><i class="fas fa-phone"></i> رقم الهاتف</label>
                    <input type="tel" id="regPhone" name="phone" required>
                </div>
                
                <div class="input-group">
                    <label for="regBirthDate"><i class="fas fa-calendar"></i> تاريخ الميلاد</label>
                    <input type="date" id="regBirthDate" name="birth_date" required>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="cancel-btn" id="cancelRegister">إلغاء</button>
                    <button type="submit" class="register-submit-btn">تسجيل الحساب</button>
                </div>
            </form>
        </div>
    </div>
    
    <script src="assets/js/login.js"></script>
</body>
</html>