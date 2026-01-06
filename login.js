// ملف JavaScript لتسجيل الدخول باستخدام Fetch API

document.addEventListener('DOMContentLoaded', function() {
    // عناصر DOM
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');
    const loginBtn = document.getElementById('loginBtn');
    const btnText = document.getElementById('btnText');
    const loader = document.getElementById('loader');
    const registerLink = document.getElementById('registerLink');
    const registerModal = document.getElementById('registerModal');
    const closeModal = document.getElementById('closeModal');
    const cancelRegister = document.getElementById('cancelRegister');
    const regPassword = document.getElementById('regPassword');
    const regConfirmPassword = document.getElementById('regConfirmPassword');
    
    // قاعدة URL للطلبات (سيتم تعديلها عند النشر)
    const API_BASE_URL = window.location.origin + '/my-health-app';
    
    // تبديل عرض/إخفاء كلمة المرور
    togglePassword.addEventListener('click', function() {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        this.querySelector('i').classList.toggle('fa-eye');
        this.querySelector('i').classList.toggle('fa-eye-slash');
    });
    
    // فتح نافذة التسجيل
    registerLink.addEventListener('click', function(e) {
        e.preventDefault();
        registerModal.style.display = 'flex';
    });
    
    // إغلاق نافذة التسجيل
    function closeRegisterModal() {
        registerModal.style.display = 'none';
        registerForm.reset();
    }
    
    closeModal.addEventListener('click', closeRegisterModal);
    cancelRegister.addEventListener('click', closeRegisterModal);
    
    // إغلاق النافذة عند النقر خارجها
    window.addEventListener('click', function(e) {
        if (e.target === registerModal) {
            closeRegisterModal();
        }
    });
    
    // التحقق من تطابق كلمتي المرور في نموذج التسجيل
    function validatePasswords() {
        const password = regPassword.value;
        const confirmPassword = regConfirmPassword.value;
        
        if (password !== confirmPassword) {
            showError(regConfirmPassword, "كلمات المرور غير متطابقة");
            return false;
        }
        
        if (password.length < 6) {
            showError(regPassword, "كلمة المرور يجب أن تكون 6 أحرف على الأقل");
            return false;
        }
        
        clearError(regPassword);
        clearError(regConfirmPassword);
        return true;
    }
    
    regPassword.addEventListener('input', validatePasswords);
    regConfirmPassword.addEventListener('input', validatePasswords);
    
    // عرض رسالة خطأ
    function showError(inputElement, message) {
        // إزالة أي رسائل خطأ موجودة
        clearError(inputElement);
        
        // إضافة فئة الخطأ
        inputElement.classList.add('invalid');
        
        // إنشاء عنصر رسالة الخطأ
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message';
        errorDiv.textContent = message;
        errorDiv.style.display = 'block';
        
        // إضافة رسالة الخطأ بعد حقل الإدخال
        inputElement.parentNode.appendChild(errorDiv);
    }
    
    // إزالة رسالة الخطأ
    function clearError(inputElement) {
        inputElement.classList.remove('invalid');
        inputElement.classList.remove('valid');
        
        const errorDiv = inputElement.parentNode.querySelector('.error-message');
        if (errorDiv) {
            errorDiv.remove();
        }
    }
    
    // عرض رسالة نجاح
    function showSuccess(inputElement) {
        clearError(inputElement);
        inputElement.classList.add('valid');
    }
    
    // التحقق من صحة البريد الإلكتروني
    function validateEmail(email) {
        const re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
        return re.test(String(email).toLowerCase());
    }
    
    // معالجة تسجيل الدخول
    loginForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // الحصول على القيم من النموذج
        const email = emailInput.value.trim();
        const password = passwordInput.value;
        const remember = document.getElementById('remember').checked;
        
        // التحقق من صحة الإدخال
        if (!email) {
            showError(emailInput, "يرجى إدخال البريد الإلكتروني");
            return;
        }
        
        if (!validateEmail(email)) {
            showError(emailInput, "البريد الإلكتروني غير صالح");
            return;
        }
        
        if (!password) {
            showError(passwordInput, "يرجى إدخال كلمة المرور");
            return;
        }
        
        // عرض حالة التحميل
        btnText.style.display = 'none';
        loader.style.display = 'block';
        loginBtn.disabled = true;
        
        try {
            // إرسال طلب تسجيل الدخول باستخدام Fetch API
            const response = await fetch(`${API_BASE_URL}/includes/auth.php?action=login`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    email: email,
                    password: password,
                    remember: remember
                })
            });
            
            const data = await response.json();
            
            // إخفاء حالة التحميل
            btnText.style.display = 'block';
            loader.style.display = 'none';
            loginBtn.disabled = false;
            
            if (data.success) {
                // تسجيل الدخول ناجح
                showSuccess(emailInput);
                showSuccess(passwordInput);
                
                // عرض رسالة نجاح
                alert("تم تسجيل الدخول بنجاح! يتم توجيهك إلى لوحة التحكم...");
                
                // توجيه المستخدم إلى لوحة التحكم
                setTimeout(() => {
                    window.location.href = 'dashboard.php';
                }, 1000);
            } else {
                // فشل تسجيل الدخول
                showError(emailInput, data.message || "بيانات الدخول غير صحيحة");
                showError(passwordInput, "");
            }
        } catch (error) {
            // إخفاء حالة التحميل
            btnText.style.display = 'block';
            loader.style.display = 'none';
            loginBtn.disabled = false;
            
            console.error('خطأ في تسجيل الدخول:', error);
            alert("حدث خطأ في الاتصال بالخادم. يرجى المحاولة مرة أخرى.");
        }
    });
    
    // معالجة التسجيل
    registerForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // التحقق من تطابق كلمات المرور
        if (!validatePasswords()) {
            return;
        }
        
        // جمع بيانات النموذج
        const formData = {
            name: document.getElementById('regName').value.trim(),
            email: document.getElementById('regEmail').value.trim(),
            password: regPassword.value,
            phone: document.getElementById('regPhone').value.trim(),
            birth_date: document.getElementById('regBirthDate').value
        };
        
        // التحقق من صحة البريد الإلكتروني
        if (!validateEmail(formData.email)) {
            showError(document.getElementById('regEmail'), "البريد الإلكتروني غير صالح");
            return;
        }
        
        try {
            // إرسال طلب التسجيل باستخدام Fetch API
            const response = await fetch(`${API_BASE_URL}/includes/auth.php?action=register`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(formData)
            });
            
            const data = await response.json();
            
            if (data.success) {
                // التسجيل ناجح
                alert("تم إنشاء الحساب بنجاح! يمكنك الآن تسجيل الدخول.");
                closeRegisterModal();
                // تعبئة بيانات تسجيل الدخول تلقائياً
                emailInput.value = formData.email;
                passwordInput.value = formData.password;
            } else {
                // فشل التسجيل
                alert(data.message || "حدث خطأ أثناء إنشاء الحساب");
            }
        } catch (error) {
            console.error('خطأ في التسجيل:', error);
            alert("حدث خطأ في الاتصال بالخادم. يرجى المحاولة مرة أخرى.");
        }
    });
    
    // تسجيل الدخول باستخدام Google (محاكاة)
    document.querySelector('.social-btn.google').addEventListener('click', function() {
        alert("هذه الميزة قيد التطوير. سيتم تفعيل تسجيل الدخول بحساب Google قريباً.");
    });
    
    // تسجيل الدخول باستخدام Apple (محاكاة)
    document.querySelector('.social-btn.apple').addEventListener('click', function() {
        alert("هذه الميزة قيد التطوير. سيتم تفعيل تسجيل الدخول بحساب Apple قريباً.");
    });
    
    // نسيت كلمة المرور (محاكاة)
    document.querySelector('.forgot-link').addEventListener('click', function(e) {
        e.preventDefault();
        const email = prompt("يرجى إدخال بريدك الإلكتروني لإعادة تعيين كلمة المرور:");
        if (email && validateEmail(email)) {
            alert(`تم إرسال رابط إعادة تعيين كلمة المرور إلى ${email} (محاكاة)`);
        } else if (email) {
            alert("البريد الإلكتروني غير صالح");
        }
    });
    
    // تحسين تجربة المستخدم: إزالة رسائل الخطأ عند البدء بالكتابة
    emailInput.addEventListener('input', function() {
        clearError(this);
    });
    
    passwordInput.addEventListener('input', function() {
        clearError(this);
    });
});