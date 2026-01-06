<?php
/**
 * ملف إعدادات قاعدة البيانات والنظام
 */

// تعريف ثوابت الأمان
define('IN_MY_HEALTH_APP', true);

// إعدادات قاعدة البيانات
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'my_health_db');
define('DB_CHARSET', 'utf8mb4');

// إعدادات التطبيق
define('APP_NAME', 'نظام صحتي');
define('APP_VERSION', '1.0.0');
define('BASE_URL', 'http://localhost/my-health-app');
define('UPLOAD_PATH', __DIR__ . '/../uploads/');

// إعدادات الجلسة
define('SESSION_TIMEOUT', 3600); // ثانية واحدة
define('SESSION_NAME', 'MY_HEALTH_SESSION');

// إعدادات الأمان
define('ENCRYPTION_KEY', 'my_health_system_2023_secret_key');
define('PASSWORD_COST', 12);

// إعدادات البريد الإلكتروني
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'noreply@myhealth.com');
define('SMTP_PASS', 'your_password_here');
define('FROM_EMAIL', 'noreply@myhealth.com');
define('FROM_NAME', 'نظام صحتي');

// بدء الجلسة مع إعدادات مخصصة
session_name(SESSION_NAME);
session_set_cookie_params([
    'lifetime' => SESSION_TIMEOUT,
    'path' => '/',
    'domain' => '',
    'secure' => isset($_SERVER['HTTPS']),
    'httponly' => true,
    'samesite' => 'Strict'
]);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// تحديث وقت الجلسة لمنع الانتهاء
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > SESSION_TIMEOUT)) {
    session_unset();
    session_destroy();
    session_start();
}
$_SESSION['LAST_ACTIVITY'] = time();

// منع هجمات CSRF
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// الاتصال بقاعدة البيانات
function getDBConnection() {
    static $connection = null;
    
    if ($connection === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
            ];
            
            $connection = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            error_log("فشل الاتصال بقاعدة البيانات: " . $e->getMessage());
            throw new Exception("تعذر الاتصال بقاعدة البيانات. يرجى المحاولة مرة أخرى لاحقاً.");
        }
    }
    
    return $connection;
}

// دالة لتنظيف المدخلات
function sanitizeInput($data) {
    if (is_array($data)) {
        return array_map('sanlizeInput', $data);
    }
    
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    
    return $data;
}

// دالة لإعادة التوجيه
function redirect($url, $statusCode = 303) {
    header('Location: ' . $url, true, $statusCode);
    exit();
}

// دالة للتحقق من CSRF token
function verifyCsrfToken($token) {
    if (!isset($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
        return false;
    }
    return true;
}

// دالة لتشفير البيانات
function encryptData($data, $key = ENCRYPTION_KEY) {
    $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc'));
    $encrypted = openssl_encrypt($data, 'aes-256-cbc', $key, 0, $iv);
    return base64_encode($encrypted . '::' . $iv);
}

// دالة لفك تشفير البيانات
function decryptData($data, $key = ENCRYPTION_KEY) {
    list($encrypted_data, $iv) = explode('::', base64_decode($data), 2);
    return openssl_decrypt($encrypted_data, 'aes-256-cbc', $key, 0, $iv);
}

// تسجيل الأخطاء
function logError($message, $file = '', $line = 0) {
    $logMessage = date('Y-m-d H:i:s') . " - $message";
    if ($file) {
        $logMessage .= " في $file";
        if ($line) {
            $logMessage .= ":$line";
        }
    }
    $logMessage .= PHP_EOL;
    
    $logFile = __DIR__ . '/../logs/error.log';
    file_put_contents($logFile, $logMessage, FILE_APPEND);
}

// التحقق مما إذا كان المستخدم مسجل الدخول
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_role']);
}

// الحصول على دور المستخدم
function getUserRole() {
    return isset($_SESSION['user_role']) ? $_SESSION['user_role'] : null;
}

// التحقق من صلاحيات المستخدم
function hasPermission($requiredRole) {
    if (!isLoggedIn()) {
        return false;
    }
    
    $userRole = getUserRole();
    $rolesHierarchy = [
        'admin' => ['admin', 'doctor', 'patient'],
        'doctor' => ['doctor', 'patient'],
        'patient' => ['patient']
    ];
    
    return in_array($userRole, $rolesHierarchy[$requiredRole] ?? []);
}

// تسجيل الدخول التلقائي
function autoLogin() {
    if (isset($_COOKIE['remember_token']) && !isLoggedIn()) {
        $token = $_COOKIE['remember_token'];
        $db = getDBConnection();
        
        try {
            $stmt = $db->prepare("SELECT u.* FROM users u 
                                 INNER JOIN remember_tokens rt ON u.id = rt.user_id 
                                 WHERE rt.token = :token AND rt.expires_at > NOW()");
            $stmt->execute([':token' => $token]);
            $user = $stmt->fetch();
            
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['user_avatar'] = $user['avatar'] ?? 'default-avatar.png';
                
                // تحديث تاريخ آخر دخول
                $updateStmt = $db->prepare("UPDATE users SET last_login = NOW() WHERE id = :id");
                $updateStmt->execute([':id' => $user['id']]);
                
                return true;
            }
        } catch (PDOException $e) {
            logError("خطأ في تسجيل الدخول التلقائي: " . $e->getMessage());
        }
    }
    
    return false;
}

// استدعاء تسجيل الدخول التلقائي
autoLogin();
?>