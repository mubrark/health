<?php
// التحقق من أن هذا الملف يتم استدعاؤه من داخل التطبيق
if (!defined('IN_MY_HEALTH_APP')) {
    exit('Direct access not permitted');
}
?>
<!-- Footer -->
<footer class="dashboard-footer">
    <div class="footer-content">
        <div class="footer-section">
            <h3>نظام صحتي</h3>
            <p>نظام متكامل لإدارة صحتك ومواعيدك الطبية</p>
            <div class="social-links">
                <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>
        
        <div class="footer-section">
            <h3>روابط سريعة</h3>
            <ul class="footer-links">
                <li><a href="modules/appointments/">المواعيد</a></li>
                <li><a href="modules/doctors/">الأطباء</a></li>
                <li><a href="modules/telemedicine/">الاستشارات عن بعد</a></li>
                <li><a href="modules/profile/">الملف الشخصي</a></li>
            </ul>
        </div>
        
        <div class="footer-section">
            <h3>الدعم</h3>
            <ul class="footer-links">
                <li><a href="#">الأسئلة الشائعة</a></li>
                <li><a href="#">الدعم الفني</a></li>
                <li><a href="#">الشروط والأحكام</a></li>
                <li><a href="#">سياسة الخصوصية</a></li>
            </ul>
        </div>
        
        <div class="footer-section">
            <h3>اتصل بنا</h3>
            <ul class="contact-info">
                <li><i class="fas fa-phone"></i> 800-123-4567</li>
                <li><i class="fas fa-envelope"></i> support@myhealth.com</li>
                <li><i class="fas fa-map-marker-alt"></i> الرياض، المملكة العربية السعودية</li>
            </ul>
        </div>
    </div>
    
    <div class="footer-bottom">
        <div class="copyright">
            <p>© 2023 نظام صحتي. جميع الحقوق محفوظة.</p>
        </div>
        <div class="footer-stats">
            <span><i class="fas fa-users"></i> 5,432 مستخدم</span>
            <span><i class="fas fa-user-md"></i> 324 طبيب</span>
            <span><i class="fas fa-hospital"></i> 45 عيادة</span>
        </div>
    </div>
</footer>