<?php
// التحقق من أن هذا الملف يتم استدعاؤه من داخل التطبيق
if (!defined('IN_MY_HEALTH_APP')) {
    exit('Direct access not permitted');
}

// قائمة التنقل الرئيسية
$nav_items = [
    'dashboard' => [
        'icon' => 'fas fa-home',
        'title' => 'لوحة التحكم',
        'url' => 'dashboard.php',
        'active' => ($active_page == 'dashboard')
    ],
    'appointments' => [
        'icon' => 'fas fa-calendar-alt',
        'title' => 'المواعيد',
        'url' => 'modules/appointments/',
        'badge' => 5,
        'active' => (strpos($_SERVER['REQUEST_URI'], 'appointments') !== false)
    ],
    'doctors' => [
        'icon' => 'fas fa-user-md',
        'title' => 'الأطباء',
        'url' => 'modules/doctors/',
        'badge' => 12,
        'active' => (strpos($_SERVER['REQUEST_URI'], 'doctors') !== false)
    ],
    'telemedicine' => [
        'icon' => 'fas fa-video',
        'title' => 'الاستشارات عن بعد',
        'url' => 'modules/telemedicine/',
        'badge' => 2,
        'active' => (strpos($_SERVER['REQUEST_URI'], 'telemedicine') !== false)
    ],
    'prescriptions' => [
        'icon' => 'fas fa-prescription',
        'title' => 'الوصفات الطبية',
        'url' => '#',
        'active' => false
    ],
    'medical_records' => [
        'icon' => 'fas fa-file-medical-alt',
        'title' => 'السجلات الطبية',
        'url' => '#',
        'active' => false
    ],
    'lab_results' => [
        'icon' => 'fas fa-flask',
        'title' => 'نتائج التحاليل',
        'url' => '#',
        'badge' => 3,
        'active' => false
    ],
    'medications' => [
        'icon' => 'fas fa-pills',
        'title' => 'الأدوية',
        'url' => '#',
        'active' => false
    ],
    'billing' => [
        'icon' => 'fas fa-credit-card',
        'title' => 'الفواتير والدفع',
        'url' => '#',
        'active' => false
    ],
    'health_tips' => [
        'icon' => 'fas fa-heart',
        'title' => 'نصائح صحية',
        'url' => '#',
        'active' => false
    ]
];

// القائمة الثانية (الإعدادات والمساعدة)
$secondary_items = [
    'settings' => [
        'icon' => 'fas fa-cog',
        'title' => 'الإعدادات',
        'url' => 'modules/profile/settings.php'
    ],
    'help' => [
        'icon' => 'fas fa-question-circle',
        'title' => 'المساعدة والدعم',
        'url' => '#'
    ]
];
?>
<!-- Sidebar -->
<aside class="dashboard-sidebar" id="dashboardSidebar">
    <div class="sidebar-header">
        <div class="user-info">
            <div class="user-avatar">
                <img src="assets/images/avatars/<?php echo $user_avatar; ?>" alt="<?php echo $user_name; ?>">
            </div>
            <div class="user-details">
                <h4><?php echo $user_name; ?></h4>
                <p><?php echo $user_role; ?></p>
            </div>
        </div>
        <button class="sidebar-close" id="sidebarClose">
            <i class="fas fa-times"></i>
        </button>
    </div>
    
    <nav class="sidebar-nav">
        <ul class="nav-menu">
            <?php foreach ($nav_items as $key => $item): ?>
                <li class="nav-item <?php echo $item['active'] ? 'active' : ''; ?>">
                    <a href="<?php echo $item['url']; ?>" class="nav-link">
                        <div class="nav-icon">
                            <i class="<?php echo $item['icon']; ?>"></i>
                        </div>
                        <span class="nav-title"><?php echo $item['title']; ?></span>
                        <?php if (isset($item['badge'])): ?>
                            <span class="nav-badge"><?php echo $item['badge']; ?></span>
                        <?php endif; ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        
        <div class="sidebar-divider"></div>
        
        <ul class="nav-menu secondary-menu">
            <?php foreach ($secondary_items as $key => $item): ?>
                <li class="nav-item">
                    <a href="<?php echo $item['url']; ?>" class="nav-link">
                        <div class="nav-icon">
                            <i class="<?php echo $item['icon']; ?>"></i>
                        </div>
                        <span class="nav-title"><?php echo $item['title']; ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
    
    <div class="sidebar-footer">
        <div class="health-status">
            <div class="status-header">
                <h4>حالتك الصحية</h4>
                <span class="status-indicator good"></span>
            </div>
            <div class="status-progress">
                <div class="progress-bar">
                    <div class="progress-fill" style="width: 85%"></div>
                </div>
                <span class="progress-text">85% جيد</span>
            </div>
        </div>
        
        <button class="emergency-btn">
            <i class="fas fa-phone-alt"></i>
            <span>الاتصال بالطوارئ</span>
        </button>
    </div>
</aside>

<!-- غطاء الجانب للشاشات الصغيرة -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>