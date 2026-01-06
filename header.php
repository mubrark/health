<?php
// التحقق من أن هذا الملف يتم استدعاؤه من داخل التطبيق
if (!defined('IN_MY_HEALTH_APP')) {
    exit('Direct access not permitted');
}
?>
<!-- Header -->
<header class="dashboard-header">
    <div class="header-left">
        <button class="sidebar-toggle" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        <div class="logo">
            <a href="dashboard.php">
                <i class="fas fa-heartbeat"></i>
                <span class="logo-text">نظام صحتي</span>
            </a>
        </div>
    </div>
    
    <div class="header-center">
        <div class="search-bar">
            <i class="fas fa-search"></i>
            <input type="text" id="globalSearch" placeholder="ابحث عن مواعيد، أدوية، أطباء...">
            <button class="search-btn">بحث</button>
        </div>
    </div>
    
    <div class="header-right">
        <div class="header-actions">
            <!-- زر الإشعارات -->
            <div class="header-action-item notification-dropdown">
                <button class="action-btn" id="notificationsBtn">
                    <i class="fas fa-bell"></i>
                    <span class="badge">3</span>
                </button>
                <div class="dropdown-menu notifications-menu">
                    <div class="dropdown-header">
                        <h3>الإشعارات</h3>
                        <button class="mark-all-read">تعيين الكل كمقروء</button>
                    </div>
                    <div class="notifications-list">
                        <div class="notification-item unread">
                            <div class="notification-icon">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <div class="notification-content">
                                <p>موعدك مع د. أحمد محمد غداً الساعة 10:00 صباحاً</p>
                                <span class="notification-time">منذ ساعة</span>
                            </div>
                        </div>
                        <div class="notification-item unread">
                            <div class="notification-icon">
                                <i class="fas fa-prescription"></i>
                            </div>
                            <div class="notification-content">
                                <p>وصفتك الطبية جاهزة للتعبئة</p>
                                <span class="notification-time">منذ 3 ساعات</span>
                            </div>
                        </div>
                        <div class="notification-item">
                            <div class="notification-icon">
                                <i class="fas fa-vial"></i>
                            </div>
                            <div class="notification-content">
                                <p>نتائج تحليل الدم متاحة الآن</p>
                                <span class="notification-time">منذ يوم</span>
                            </div>
                        </div>
                    </div>
                    <div class="dropdown-footer">
                        <a href="#" class="view-all">عرض جميع الإشعارات</a>
                    </div>
                </div>
            </div>
            
            <!-- رسائل -->
            <div class="header-action-item">
                <button class="action-btn">
                    <i class="fas fa-envelope"></i>
                    <span class="badge">2</span>
                </button>
            </div>
            
            <!-- وضع الظلام -->
            <div class="header-action-item">
                <button class="action-btn" id="darkModeToggle">
                    <i class="fas fa-moon"></i>
                </button>
            </div>
            
            <!-- حساب المستخدم -->
            <div class="user-dropdown">
                <button class="user-btn" id="userDropdownBtn">
                    <div class="user-avatar">
                        <img src="assets/images/avatars/<?php echo $user_avatar; ?>" alt="<?php echo $user_name; ?>">
                    </div>
                    <span class="user-name"><?php echo $user_name; ?></span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="dropdown-menu user-menu">
                    <div class="user-info">
                        <div class="user-avatar">
                            <img src="assets/images/avatars/<?php echo $user_avatar; ?>" alt="<?php echo $user_name; ?>">
                        </div>
                        <div class="user-details">
                            <h4><?php echo $user_name; ?></h4>
                            <p><?php echo $user_role; ?></p>
                        </div>
                    </div>
                    <div class="dropdown-divider"></div>
                    <a href="modules/profile/" class="dropdown-item">
                        <i class="fas fa-user"></i> الملف الشخصي
                    </a>
                    <a href="modules/profile/settings.php" class="dropdown-item">
                        <i class="fas fa-cog"></i> الإعدادات
                    </a>
                    <a href="modules/profile/medical-history.php" class="dropdown-item">
                        <i class="fas fa-file-medical"></i> السجل الطبي
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="includes/auth.php?action=logout" class="dropdown-item logout">
                        <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>