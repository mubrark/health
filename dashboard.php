<?php
session_start();
// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

// بيانات المستخدم (سيتم استبدالها باستعلام قاعدة بيانات)
$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'المستخدم';
$user_role = isset($_SESSION['user_role']) ? $_SESSION['user_role'] : 'مريض';
$user_avatar = isset($_SESSION['user_avatar']) ? $_SESSION['user_avatar'] : 'default-avatar.png';

// إعدادات الصفحة
$page_title = "لوحة التحكم - نظام صحتي";
$active_page = 'dashboard';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    
    <!-- الروابط -->
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&display=swap" rel="stylesheet">
</head>
<body class="dashboard">
    <!-- الهيكل الرئيسي -->
    <div class="dashboard-container">
        
        <!-- Header -->
        <?php include 'includes/header.php'; ?>
        
        <!-- Body -->
        <div class="dashboard-body">
            
            <!-- Sidebar -->
            <?php include 'includes/sidebar.php'; ?>
            
            <!-- المحتوى الرئيسي -->
            <main class="main-content">
                
                <!-- قسم الترحيب والإشعارات -->
                <div class="welcome-section">
                    <div class="welcome-text">
                        <h1>مرحباً، <?php echo $user_name; ?></h1>
                        <p>نتمنى لك يوماً مليئاً بالصحة والعافية</p>
                    </div>
                    <div class="notifications-badge">
                        <i class="fas fa-bell"></i>
                        <span class="notification-count">3</span>
                    </div>
                </div>
                
                <!-- بطاقات الإحصائيات السريعة -->
                <div class="stats-cards">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: #e3f2fd;">
                            <i class="fas fa-calendar-check" style="color: #1a5fb4;"></i>
                        </div>
                        <div class="stat-info">
                            <h3>5</h3>
                            <p>المواعيد القادمة</p>
                        </div>
                        <a href="modules/appointments/" class="stat-link">عرض الكل <i class="fas fa-arrow-left"></i></a>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon" style="background: #e8f5e9;">
                            <i class="fas fa-user-md" style="color: #26a269;"></i>
                        </div>
                        <div class="stat-info">
                            <h3>12</h3>
                            <p>الأطباء المتابعين</p>
                        </div>
                        <a href="modules/doctors/" class="stat-link">عرض الكل <i class="fas fa-arrow-left"></i></a>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon" style="background: #fff3e0;">
                            <i class="fas fa-prescription" style="color: #f37329;"></i>
                        </div>
                        <div class="stat-info">
                            <h3>8</h3>
                            <p>الوصفات النشطة</p>
                        </div>
                        <a href="#" class="stat-link">عرض الكل <i class="fas fa-arrow-left"></i></a>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon" style="background: #f3e5f5;">
                            <i class="fas fa-video" style="color: #8e24aa;"></i>
                        </div>
                        <div class="stat-info">
                            <h3>2</h3>
                            <p>استشارات عن بُعد</p>
                        </div>
                        <a href="modules/telemedicine/" class="stat-link">عرض الكل <i class="fas fa-arrow-left"></i></a>
                    </div>
                </div>
                
                <!-- محتوى مزدوج: المواعيد والتحاليل -->
                <div class="content-grid">
                    <!-- المواعيد القادمة -->
                    <div class="content-card">
                        <div class="card-header">
                            <h2><i class="fas fa-calendar-alt"></i> المواعيد القادمة</h2>
                            <a href="modules/appointments/add.php" class="btn-add">
                                <i class="fas fa-plus"></i> موعد جديد
                            </a>
                        </div>
                        <div class="card-body">
                            <div class="appointments-list">
                                <div class="appointment-item upcoming">
                                    <div class="appointment-icon">
                                        <i class="fas fa-user-md"></i>
                                    </div>
                                    <div class="appointment-details">
                                        <h4>د. أحمد محمد</h4>
                                        <p>طبيب باطنية</p>
                                        <div class="appointment-meta">
                                            <span><i class="fas fa-clock"></i> 10:00 صباحاً</span>
                                            <span><i class="fas fa-calendar"></i> 15 نوفمبر 2023</span>
                                            <span><i class="fas fa-map-marker-alt"></i> العيادة الرئيسية</span>
                                        </div>
                                    </div>
                                    <div class="appointment-actions">
                                        <button class="btn-action confirm" title="تأكيد الحضور">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button class="btn-action reschedule" title="إعادة جدولة">
                                            <i class="fas fa-calendar-alt"></i>
                                        </button>
                                        <button class="btn-action cancel" title="إلغاء الموعد">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="appointment-item">
                                    <div class="appointment-icon">
                                        <i class="fas fa-tooth"></i>
                                    </div>
                                    <div class="appointment-details">
                                        <h4>د. سارة عبدالله</h4>
                                        <p>طبيبة أسنان</p>
                                        <div class="appointment-meta">
                                            <span><i class="fas fa-clock"></i> 2:30 مساءً</span>
                                            <span><i class="fas fa-calendar"></i> 16 نوفمبر 2023</span>
                                            <span><i class="fas fa-map-marker-alt"></i> فرع المروج</span>
                                        </div>
                                    </div>
                                    <div class="appointment-actions">
                                        <button class="btn-action video" title="استشارة عن بعد">
                                            <i class="fas fa-video"></i>
                                        </button>
                                        <button class="btn-action reschedule" title="إعادة جدولة">
                                            <i class="fas fa-calendar-alt"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="appointment-item">
                                    <div class="appointment-icon">
                                        <i class="fas fa-eye"></i>
                                    </div>
                                    <div class="appointment-details">
                                        <h4>د. خالد الزهراني</h4>
                                        <p>طبيب عيون</p>
                                        <div class="appointment-meta">
                                            <span><i class="fas fa-clock"></i> 11:00 صباحاً</span>
                                            <span><i class="fas fa-calendar"></i> 18 نوفمبر 2023</span>
                                            <span><i class="fas fa-map-marker-alt"></i> المركز الطبي</span>
                                        </div>
                                    </div>
                                    <div class="appointment-actions">
                                        <button class="btn-action confirm" title="تأكيد الحضور">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button class="btn-action reschedule" title="إعادة جدولة">
                                            <i class="fas fa-calendar-alt"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- التحاليل والفحوصات -->
                    <div class="content-card">
                        <div class="card-header">
                            <h2><i class="fas fa-flask"></i> التحاليل والفحوصات</h2>
                            <a href="#" class="btn-add">
                                <i class="fas fa-plus"></i> طلب جديد
                            </a>
                        </div>
                        <div class="card-body">
                            <div class="exams-list">
                                <div class="exam-item pending">
                                    <div class="exam-icon">
                                        <i class="fas fa-vial"></i>
                                    </div>
                                    <div class="exam-details">
                                        <h4>تحليل دم شامل</h4>
                                        <p>مستشفى الملك فهد</p>
                                        <div class="exam-meta">
                                            <span class="status pending">قيد الانتظار</span>
                                            <span><i class="fas fa-clock"></i> 5 أيام متبقية</span>
                                        </div>
                                    </div>
                                    <div class="exam-actions">
                                        <button class="btn-action view" title="عرض التفاصيل">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn-action download" title="تحميل النموذج">
                                            <i class="fas fa-download"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="exam-item completed">
                                    <div class="exam-icon">
                                        <i class="fas fa-heartbeat"></i>
                                    </div>
                                    <div class="exam-details">
                                        <h4>تخطيط القلب</h4>
                                        <p>المركز القلبي</p>
                                        <div class="exam-meta">
                                            <span class="status completed">مكتمل</span>
                                            <span><i class="fas fa-calendar"></i> 10 نوفمبر 2023</span>
                                        </div>
                                    </div>
                                    <div class="exam-actions">
                                        <button class="btn-action view" title="عرض النتائج">
                                            <i class="fas fa-file-medical-alt"></i>
                                        </button>
                                        <button class="btn-action share" title="مشاركة">
                                            <i class="fas fa-share-alt"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="exam-item upcoming">
                                    <div class="exam-icon">
                                        <i class="fas fa-x-ray"></i>
                                    </div>
                                    <div class="exam-details">
                                        <h4>أشعة للصدر</h4>
                                        <p>مستشفى الأمل</p>
                                        <div class="exam-meta">
                                            <span class="status upcoming">مجدول</span>
                                            <span><i class="fas fa-clock"></i> غداً 9:00 صباحاً</span>
                                        </div>
                                    </div>
                                    <div class="exam-actions">
                                        <button class="btn-action view" title="عرض التفاصيل">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn-action location" title="الموقع">
                                            <i class="fas fa-map-marker-alt"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- الأدوية والوصفات -->
                <div class="content-card full-width">
                    <div class="card-header">
                        <h2><i class="fas fa-pills"></i> الأدوية والوصفات</h2>
                        <div class="card-tabs">
                            <button class="tab-btn active" data-tab="active">نشطة (3)</button>
                            <button class="tab-btn" data-tab="completed">منتهية (5)</button>
                            <button class="tab-btn" data-tab="all">الكل</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="medications-table">
                            <table>
                                <thead>
                                    <tr>
                                        <th>اسم الدواء</th>
                                        <th>الجرعة</th>
                                        <th>التكرار</th>
                                        <th>تاريخ البدء</th>
                                        <th>تاريخ الانتهاء</th>
                                        <th>الحالة</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="med-name">
                                                <i class="fas fa-capsules"></i>
                                                <span>باراسيتامول</span>
                                            </div>
                                        </td>
                                        <td>500 مجم</td>
                                        <td>3 مرات يومياً</td>
                                        <td>10/11/2023</td>
                                        <td>20/11/2023</td>
                                        <td><span class="status active">نشط</span></td>
                                        <td>
                                            <button class="table-action" title="تذكير">
                                                <i class="fas fa-bell"></i>
                                            </button>
                                            <button class="table-action" title="إعادة تعبئة">
                                                <i class="fas fa-redo"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="med-name">
                                                <i class="fas fa-prescription-bottle-alt"></i>
                                                <span>أموكسيسيلين</span>
                                            </div>
                                        </td>
                                        <td>250 مجم</td>
                                        <td>مرتين يومياً</td>
                                        <td>05/11/2023</td>
                                        <td>15/11/2023</td>
                                        <td><span class="status active">نشط</span></td>
                                        <td>
                                            <button class="table-action" title="تذكير">
                                                <i class="fas fa-bell"></i>
                                            </button>
                                            <button class="table-action" title="التفاصيل">
                                                <i class="fas fa-info-circle"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="med-name">
                                                <i class="fas fa-tablets"></i>
                                                <span>أدڤيل</span>
                                            </div>
                                        </td>
                                        <td>400 مجم</td>
                                        <td>حسب الحاجة</td>
                                        <td>01/11/2023</td>
                                        <td>30/11/2023</td>
                                        <td><span class="status active">نشط</span></td>
                                        <td>
                                            <button class="table-action" title="تذكير">
                                                <i class="fas fa-bell"></i>
                                            </button>
                                            <button class="table-action" title="إعادة تعبئة">
                                                <i class="fas fa-redo"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
            </main>
            
        </div>
        
        <!-- Footer -->
        <?php include 'includes/footer.php'; ?>
        
    </div>
    
    <!-- الروابط الخارجية -->
    <script src="assets/js/dashboard.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>