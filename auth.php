<?php
/**
 * ملف إدارة المصادقة والمستخدمين
 */

require_once 'config.php';

class Auth {
    private $db;
    
    public function __construct() {
        $this->db = getDBConnection();
    }
    
    /**
     * تسجيل دخول المستخدم
     */
    public function login($email, $password, $remember = false) {
        try {
            // تنظيف المدخلات
            $email = sanitizeInput($email);
            
            // البحث عن المستخدم
            $stmt = $this->db->prepare("
                SELECT id, full_name, email, password, role, avatar, status, 
                       failed_attempts, lock_until 
                FROM users 
                WHERE email = :email
            ");
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch();
            
            if (!$user) {
                return [
                    'success' => false,
                    'message' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة'
                ];
            }
            
            // التحقق من حالة الحساب
            if ($user['status'] === 'inactive') {
                return [
                    'success' => false,
                    'message' => 'حسابك معطل. يرجى التواصل مع الدعم الفني.'
                ];
            }
            
            if ($user['status'] === 'suspended') {
                return [
                    'success' => false,
                    'message' => 'حسابك موقوف مؤقتاً. يرجى التواصل مع الدعم الفني.'
                ];
            }
            
            // التحقق من قفل الحساب
            if ($user['lock_until'] && strtotime($user['lock_until']) > time()) {
                $lockTime = date('H:i', strtotime($user['lock_until']));
                return [
                    'success' => false,
                    'message' => "حسابك مقفل حتى الساعة $lockTime. حاول مرة أخرى لاحقاً."
                ];
            }
            
            // التحقق من كلمة المرور
            if (!password_verify($password, $user['password'])) {
                // زيادة عدد المحاولات الفاشلة
                $this->incrementFailedAttempts($user['id'], $user['failed_attempts']);
                
                $remainingAttempts = 5 - ($user['failed_attempts'] + 1);
                if ($remainingAttempts <= 0) {
                    $this->lockAccount($user['id']);
                    return [
                        'success' => false,
                        'message' => 'تم تجاوز عدد المحاولات المسموح بها. حسابك مقفل لمدة 30 دقيقة.'
                    ];
                }
                
                return [
                    'success' => false,
                    'message' => "البريد الإلكتروني أو كلمة المرور غير صحيحة. لديك $remainingAttempts محاولات متبقية."
                ];
            }
            
            // إعادة تعيين المحاولات الفاشلة
            $this->resetFailedAttempts($user['id']);
            
            // إنشاء الجلسة
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_avatar'] = $user['avatar'] ?: 'default-avatar.png';
            $_SESSION['login_time'] = time();
            
            // تحديث آخر دخول
            $this->updateLastLogin($user['id']);
            
            // إذا طلب تذكر الدخول
            if ($remember) {
                $this->createRememberToken($user['id']);
            }
            
            // تسجيل نشاط الدخول
            $this->logActivity($user['id'], 'login', 'تسجيل الدخول بنجاح');
            
            return [
                'success' => true,
                'message' => 'تم تسجيل الدخول بنجاح',
                'user' => [
                    'id' => $user['id'],
                    'name' => $user['full_name'],
                    'email' => $user['email'],
                    'role' => $user['role']
                ]
            ];
            
        } catch (PDOException $e) {
            logError("خطأ في تسجيل الدخول: " . $e->getMessage(), __FILE__, __LINE__);
            return [
                'success' => false,
                'message' => 'حدث خطأ في الخادم. يرجى المحاولة مرة أخرى.'
            ];
        }
    }
    
    /**
     * تسجيل مستخدم جديد
     */
    public function register($data) {
        try {
            // التحقق من البيانات المطلوبة
            $required = ['full_name', 'email', 'password', 'phone', 'birth_date'];
            foreach ($required as $field) {
                if (empty($data[$field])) {
                    return [
                        'success' => false,
                        'message' => 'جميع الحقول مطلوبة'
                    ];
                }
            }
            
            // تنظيف المدخلات
            $full_name = sanitizeInput($data['full_name']);
            $email = sanitizeInput($data['email']);
            $phone = sanitizeInput($data['phone']);
            $birth_date = sanitizeInput($data['birth_date']);
            
            // التحقق من صحة البريد الإلكتروني
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return [
                    'success' => false,
                    'message' => 'البريد الإلكتروني غير صالح'
                ];
            }
            
            // التحقق من قوة كلمة المرور
            if (strlen($data['password']) < 6) {
                return [
                    'success' => false,
                    'message' => 'كلمة المرور يجب أن تكون 6 أحرف على الأقل'
                ];
            }
            
            // التحقق من عدم وجود البريد الإلكتروني مسبقاً
            $stmt = $this->db->prepare("SELECT id FROM users WHERE email = :email");
            $stmt->execute([':email' => $email]);
            
            if ($stmt->fetch()) {
                return [
                    'success' => false,
                    'message' => 'البريد الإلكتروني مستخدم بالفعل'
                ];
            }
            
            // تشفير كلمة المرور
            $password_hash = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => PASSWORD_COST]);
            
            // إنشاء معرف فريد للمستخدم
            $user_code = 'PAT' . strtoupper(uniqid());
            
            // إدخال المستخدم في قاعدة البيانات
            $stmt = $this->db->prepare("
                INSERT INTO users 
                (full_name, email, password, phone, birth_date, user_code, role, status, created_at) 
                VALUES 
                (:full_name, :email, :password, :phone, :birth_date, :user_code, 'patient', 'active', NOW())
            ");
            
            $result = $stmt->execute([
                ':full_name' => $full_name,
                ':email' => $email,
                ':password' => $password_hash,
                ':phone' => $phone,
                ':birth_date' => $birth_date,
                ':user_code' => $user_code
            ]);
            
            if ($result) {
                $user_id = $this->db->lastInsertId();
                
                // إنشاء الملف الشخصي
                $this->createUserProfile($user_id, $full_name, $email, $phone, $birth_date);
                
                // إرسال بريد التفعيل
                $this->sendActivationEmail($email, $full_name);
                
                // تسجيل النشاط
                $this->logActivity($user_id, 'register', 'تسجيل حساب جديد');
                
                return [
                    'success' => true,
                    'message' => 'تم إنشاء الحساب بنجاح. يرجى التحقق من بريدك الإلكتروني لتفعيل الحساب.',
                    'user_id' => $user_id
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'حدث خطأ أثناء إنشاء الحساب'
                ];
            }
            
        } catch (PDOException $e) {
            logError("خطأ في التسجيل: " . $e->getMessage(), __FILE__, __LINE__);
            return [
                'success' => false,
                'message' => 'حدث خطأ في الخادم. يرجى المحاولة مرة أخرى.'
            ];
        }
    }
    
    /**
     * تسجيل خروج المستخدم
     */
    public function logout() {
        // حذف token تذكر الدخول
        if (isset($_COOKIE['remember_token'])) {
            $this->deleteRememberToken($_COOKIE['remember_token']);
            setcookie('remember_token', '', time() - 3600, '/');
        }
        
        // تسجيل نشاط الخروج
        if (isset($_SESSION['user_id'])) {
            $this->logActivity($_SESSION['user_id'], 'logout', 'تسجيل الخروج');
        }
        
        // تدمير الجلسة
        session_unset();
        session_destroy();
        
        return [
            'success' => true,
            'message' => 'تم تسجيل الخروج بنجاح'
        ];
    }
    
    /**
     * تغيير كلمة المرور
     */
    public function changePassword($user_id, $current_password, $new_password) {
        try {
            // الحصول على كلمة المرور الحالية
            $stmt = $this->db->prepare("SELECT password FROM users WHERE id = :id");
            $stmt->execute([':id' => $user_id]);
            $user = $stmt->fetch();
            
            if (!$user) {
                return [
                    'success' => false,
                    'message' => 'المستخدم غير موجود'
                ];
            }
            
            // التحقق من كلمة المرور الحالية
            if (!password_verify($current_password, $user['password'])) {
                return [
                    'success' => false,
                    'message' => 'كلمة المرور الحالية غير صحيحة'
                ];
            }
            
            // التحقق من قوة كلمة المرور الجديدة
            if (strlen($new_password) < 6) {
                return [
                    'success' => false,
                    'message' => 'كلمة المرور الجديدة يجب أن تكون 6 أحرف على الأقل'
                ];
            }
            
            // تشفير كلمة المرور الجديدة
            $new_password_hash = password_hash($new_password, PASSWORD_BCRYPT, ['cost' => PASSWORD_COST]);
            
            // تحديث كلمة المرور
            $stmt = $this->db->prepare("UPDATE users SET password = :password WHERE id = :id");
            $result = $stmt->execute([
                ':password' => $new_password_hash,
                ':id' => $user_id
            ]);
            
            if ($result) {
                // تسجيل النشاط
                $this->logActivity($user_id, 'change_password', 'تغيير كلمة المرور');
                
                // إرسال إشعار بالبريد الإلكتروني
                $this->sendPasswordChangeNotification($user_id);
                
                return [
                    'success' => true,
                    'message' => 'تم تغيير كلمة المرور بنجاح'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'حدث خطأ أثناء تغيير كلمة المرور'
                ];
            }
            
        } catch (PDOException $e) {
            logError("خطأ في تغيير كلمة المرور: " . $e->getMessage(), __FILE__, __LINE__);
            return [
                'success' => false,
                'message' => 'حدث خطأ في الخادم. يرجى المحاولة مرة أخرى.'
            ];
        }
    }
    
    /**
     * إعادة تعيين كلمة المرور
     */
    public function resetPassword($email) {
        try {
            // البحث عن المستخدم
            $stmt = $this->db->prepare("SELECT id, full_name FROM users WHERE email = :email");
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch();
            
            if (!$user) {
                return [
                    'success' => false,
                    'message' => 'البريد الإلكتروني غير مسجل'
                ];
            }
            
            // إنشاء token إعادة التعيين
            $token = bin2hex(random_bytes(32));
            $expires_at = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // حفظ token في قاعدة البيانات
            $stmt = $this->db->prepare("
                INSERT INTO password_resets (user_id, token, expires_at, created_at) 
                VALUES (:user_id, :token, :expires_at, NOW())
                ON DUPLICATE KEY UPDATE 
                token = :token, expires_at = :expires_at, created_at = NOW()
            ");
            
            $stmt->execute([
                ':user_id' => $user['id'],
                ':token' => $token,
                ':expires_at' => $expires_at
            ]);
            
            // إرسال بريد إعادة التعيين
            $this->sendPasswordResetEmail($user['email'], $user['full_name'], $token);
            
            // تسجيل النشاط
            $this->logActivity($user['id'], 'reset_password_request', 'طلب إعادة تعيين كلمة المرور');
            
            return [
                'success' => true,
                'message' => 'تم إرسال رابط إعادة تعيين كلمة المرور إلى بريدك الإلكتروني'
            ];
            
        } catch (PDOException $e) {
            logError("خطأ في إعادة تعيين كلمة المرور: " . $e->getMessage(), __FILE__, __LINE__);
            return [
                'success' => false,
                'message' => 'حدث خطأ في الخادم. يرجى المحاولة مرة أخرى.'
            ];
        }
    }
    
    /**
     * تأكيد إعادة تعيين كلمة المرور
     */
    public function confirmResetPassword($token, $new_password) {
        try {
            // التحقق من صحة token
            $stmt = $this->db->prepare("
                SELECT pr.user_id, pr.expires_at, u.email 
                FROM password_resets pr 
                JOIN users u ON pr.user_id = u.id 
                WHERE pr.token = :token
            ");
            $stmt->execute([':token' => $token]);
            $reset = $stmt->fetch();
            
            if (!$reset) {
                return [
                    'success' => false,
                    'message' => 'رابط إعادة التعيين غير صالح'
                ];
            }
            
            // التحقق من انتهاء صلاحية token
            if (strtotime($reset['expires_at']) < time()) {
                return [
                    'success' => false,
                    'message' => 'انتهت صلاحية رابط إعادة التعيين'
                ];
            }
            
            // التحقق من قوة كلمة المرور الجديدة
            if (strlen($new_password) < 6) {
                return [
                    'success' => false,
                    'message' => 'كلمة المرور الجديدة يجب أن تكون 6 أحرف على الأقل'
                ];
            }
            
            // تشفير كلمة المرور الجديدة
            $password_hash = password_hash($new_password, PASSWORD_BCRYPT, ['cost' => PASSWORD_COST]);
            
            // تحديث كلمة المرور
            $stmt = $this->db->prepare("UPDATE users SET password = :password WHERE id = :user_id");
            $result = $stmt->execute([
                ':password' => $password_hash,
                ':user_id' => $reset['user_id']
            ]);
            
            if ($result) {
                // حذف token المستخدم
                $stmt = $this->db->prepare("DELETE FROM password_resets WHERE token = :token");
                $stmt->execute([':token' => $token]);
                
                // تسجيل النشاط
                $this->logActivity($reset['user_id'], 'reset_password_confirm', 'إعادة تعيين كلمة المرور');
                
                // إرسال إشعار بالتغيير
                $this->sendPasswordResetConfirmation($reset['email']);
                
                return [
                    'success' => true,
                    'message' => 'تم إعادة تعيين كلمة المرور بنجاح'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'حدث خطأ أثناء إعادة تعيين كلمة المرور'
                ];
            }
            
        } catch (PDOException $e) {
            logError("خطأ في تأكيد إعادة تعيين كلمة المرور: " . $e->getMessage(), __FILE__, __LINE__);
            return [
                'success' => false,
                'message' => 'حدث خطأ في الخادم. يرجى المحاولة مرة أخرى.'
            ];
        }
    }
    
    // ============ الدوال المساعدة ============
    
    private function incrementFailedAttempts($user_id, $current_attempts) {
        $new_attempts = $current_attempts + 1;
        $stmt = $this->db->prepare("
            UPDATE users 
            SET failed_attempts = :attempts 
            WHERE id = :id
        ");
        $stmt->execute([
            ':attempts' => $new_attempts,
            ':id' => $user_id
        ]);
    }
    
    private function resetFailedAttempts($user_id) {
        $stmt = $this->db->prepare("
            UPDATE users 
            SET failed_attempts = 0, lock_until = NULL 
            WHERE id = :id
        ");
        $stmt->execute([':id' => $user_id]);
    }
    
    private function lockAccount($user_id) {
        $lock_until = date('Y-m-d H:i:s', strtotime('+30 minutes'));
        $stmt = $this->db->prepare("
            UPDATE users 
            SET lock_until = :lock_until 
            WHERE id = :id
        ");
        $stmt->execute([
            ':lock_until' => $lock_until,
            ':id' => $user_id
        ]);
    }
    
    private function updateLastLogin($user_id) {
        $stmt = $this->db->prepare("
            UPDATE users 
            SET last_login = NOW() 
            WHERE id = :id
        ");
        $stmt->execute([':id' => $user_id]);
    }
    
    private function createRememberToken($user_id) {
        $token = bin2hex(random_bytes(32));
        $expires_at = date('Y-m-d H:i:s', strtotime('+30 days'));
        
        $stmt = $this->db->prepare("
            INSERT INTO remember_tokens (user_id, token, expires_at, created_at) 
            VALUES (:user_id, :token, :expires_at, NOW())
            ON DUPLICATE KEY UPDATE 
            token = :token, expires_at = :expires_at, created_at = NOW()
        ");
        
        $stmt->execute([
            ':user_id' => $user_id,
            ':token' => $token,
            ':expires_at' => $expires_at
        ]);
        
        setcookie('remember_token', $token, [
            'expires' => strtotime('+30 days'),
            'path' => '/',
            'secure' => isset($_SERVER['HTTPS']),
            'httponly' => true,
            'samesite' => 'Strict'
        ]);
    }
    
    private function deleteRememberToken($token) {
        $stmt = $this->db->prepare("DELETE FROM remember_tokens WHERE token = :token");
        $stmt->execute([':token' => $token]);
    }
    
    private function createUserProfile($user_id, $full_name, $email, $phone, $birth_date) {
        $stmt = $this->db->prepare("
            INSERT INTO user_profiles 
            (user_id, full_name, email, phone, birth_date, created_at) 
            VALUES 
            (:user_id, :full_name, :email, :phone, :birth_date, NOW())
        ");
        
        $stmt->execute([
            ':user_id' => $user_id,
            ':full_name' => $full_name,
            ':email' => $email,
            ':phone' => $phone,
            ':birth_date' => $birth_date
        ]);
    }
    
    private function logActivity($user_id, $action, $description) {
        $stmt = $this->db->prepare("
            INSERT INTO user_activities 
            (user_id, action, description, ip_address, user_agent, created_at) 
            VALUES 
            (:user_id, :action, :description, :ip, :agent, NOW())
        ");
        
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $agent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
        
        $stmt->execute([
            ':user_id' => $user_id,
            ':action' => $action,
            ':description' => $description,
            ':ip' => $ip,
            ':agent' => $agent
        ]);
    }
    
    private function sendActivationEmail($email, $name) {
        // في البيئة الحقيقية، سيتم إرسال بريد إلكتروني فعلي
        // هنا نكتفي بتسجيل النشاط
        logError("إرسال بريد التفعيل إلى: $email - الاسم: $name", __FILE__, __LINE__);
        
        // يمكن تفعيل هذا الكود في الإنتاج:
        /*
        $activation_link = BASE_URL . "/activate.php?email=" . urlencode($email) . "&token=" . bin2hex(random_bytes(16));
        
        $subject = "تفعيل حسابك في نظام صحتي";
        $message = "مرحباً $name،<br><br>";
        $message .= "شكراً لتسجيلك في نظام صحتي. يرجى تفعيل حسابك بالنقر على الرابط التالي:<br>";
        $message .= "<a href='$activation_link'>$activation_link</a><br><br>";
        $message .= "إذا لم تطلب إنشاء حساب، يرجى تجاهل هذا البريد.<br><br>";
        $message .= "مع تحيات،<br>فريق نظام صحتي";
        
        // إرسال البريد الإلكتروني
        return $this->sendEmail($email, $subject, $message, $name);
        */
        
        return true;
    }
    
    private function sendPasswordResetEmail($email, $name, $token) {
        $reset_link = BASE_URL . "/reset-password.php?token=" . urlencode($token);
        
        $subject = "إعادة تعيين كلمة المرور - نظام صحتي";
        $message = "مرحباً $name،<br><br>";
        $message .= "لقد طلبت إعادة تعيين كلمة المرور لحسابك. يرجى النقر على الرابط التالي:<br>";
        $message .= "<a href='$reset_link'>$reset_link</a><br><br>";
        $message .= "إذا لم تطلب إعادة تعيين كلمة المرور، يرجى تجاهل هذا البريد.<br><br>";
        $message .= "ملاحظة: هذا الرابط صالح لمدة ساعة واحدة فقط.<br><br>";
        $message .= "مع تحيات،<br>فريق نظام صحتي";
        
        // في البيئة الحقيقية، سيتم إرسال البريد الإلكتروني
        logError("إرسال بريد إعادة تعيين كلمة المرور إلى: $email", __FILE__, __LINE__);
        
        return true;
    }
    
    private function sendPasswordChangeNotification($user_id) {
        // إرسال إشعار بتغيير كلمة المرور
        logError("إشعار تغيير كلمة المرور للمستخدم: $user_id", __FILE__, __LINE__);
        return true;
    }
    
    private function sendPasswordResetConfirmation($email) {
        $subject = "تم إعادة تعيين كلمة المرور - نظام صحتي";
        $message = "تم إعادة تعيين كلمة المرور لحسابك بنجاح.<br><br>";
        $message .= "إذا لم تقم بهذا الإجراء، يرجى التواصل مع الدعم الفني فوراً.<br><br>";
        $message .= "مع تحيات،<br>فريق نظام صحتي";
        
        logError("إرسال تأكيد إعادة تعيين كلمة المرور إلى: $email", __FILE__, __LINE__);
        return true;
    }
    
    private function sendEmail($to, $subject, $message, $name = '') {
        // تنفيذ إرسال البريد الإلكتروني الفعلي
        // يمكن استخدام PHPMailer أو مكتبة أخرى
        return true;
    }
}

// إنشاء كائن المصادقة
$auth = new Auth();

// معالجة طلبات API
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action'])) {
    header('Content-Type: application/json');
    
    // التحقق من CSRF token
    if (!isset($_POST['csrf_token']) || !verifyCsrfToken($_POST['csrf_token'])) {
        echo json_encode(['success' => false, 'message' => 'طلب غير مصرح به']);
        exit();
    }
    
    $action = $_GET['action'];
    $response = [];
    
    switch ($action) {
        case 'login':
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $remember = isset($_POST['remember']) && $_POST['remember'] == 'true';
            
            $response = $auth->login($email, $password, $remember);
            break;
            
        case 'register':
            $data = [
                'full_name' => $_POST['name'] ?? '',
                'email' => $_POST['email'] ?? '',
                'password' => $_POST['password'] ?? '',
                'phone' => $_POST['phone'] ?? '',
                'birth_date' => $_POST['birth_date'] ?? ''
            ];
            
            $response = $auth->register($data);
            break;
            
        case 'logout':
            $response = $auth->logout();
            break;
            
        case 'change_password':
            if (!isLoggedIn()) {
                $response = ['success' => false, 'message' => 'غير مصرح لك'];
                break;
            }
            
            $user_id = $_SESSION['user_id'];
            $current_password = $_POST['current_password'] ?? '';
            $new_password = $_POST['new_password'] ?? '';
            
            $response = $auth->changePassword($user_id, $current_password, $new_password);
            break;
            
        case 'reset_password':
            $email = $_POST['email'] ?? '';
            $response = $auth->resetPassword($email);
            break;
            
        case 'confirm_reset_password':
            $token = $_POST['token'] ?? '';
            $new_password = $_POST['new_password'] ?? '';
            $response = $auth->confirmResetPassword($token, $new_password);
            break;
            
        default:
            $response = ['success' => false, 'message' => 'إجراء غير معروف'];
    }
    
    echo json_encode($response);
    exit();
}
?>