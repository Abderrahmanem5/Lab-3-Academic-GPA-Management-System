# نظام إدارة المعدل التراكمي (GPA Management System)
## Lab 3 — Web Development, 2nd Year LMD

---

## متطلبات التشغيل
- PHP 8.1 أو أحدث
- MySQL 5.7 أو MariaDB 10.4 أو أحدث
- Apache / Nginx مع mod_rewrite (اختياري)
- XAMPP / Laragon / WAMP

---

## خطوات الإعداد

### 1. إنشاء قاعدة البيانات
افتح phpMyAdmin أو MySQL CLI وشغّل:
```sql
source database.sql
```
أو انسخ محتوى `database.sql` وألصقه مباشرة في phpMyAdmin.

### 2. ضبط الاتصال بقاعدة البيانات
افتح `config.php` وعدّل:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'gpa_system');
define('DB_USER', 'root');       // اسم المستخدم
define('DB_PASS', '');           // كلمة مرور MySQL
```

### 3. وضع المشروع في مجلد الخادم
- XAMPP: `C:/xampp/htdocs/gpa_system/`
- Laragon: `C:/laragon/www/gpa_system/`

### 4. الدخول للنظام
افتح المتصفح على: `http://localhost/gpa_system/`

**بيانات الدخول الافتراضية للمدير:**
- البريد: `admin@university.edu`
- كلمة المرور: `password`

> ⚠️ غيّر كلمة المرور فور الدخول!

---

## بنية المشروع
```
gpa_system/
├── index.php              ← Front Controller
├── config.php             ← PDO + helpers
├── database.sql           ← Schema + بيانات أولية
├── models/
│   ├── User.php
│   ├── Semester.php
│   ├── Course.php
│   ├── Enrollment.php
│   ├── Assignment.php
│   ├── Grade.php
│   └── GPA.php
├── controllers/
│   ├── AuthController.php
│   ├── AdminController.php
│   ├── ProfessorController.php
│   └── StudentController.php
├── views/
│   ├── login.php
│   ├── 403.php
│   ├── layout/
│   │   ├── header.php
│   │   └── footer.php
│   ├── admin/
│   │   ├── dashboard.php
│   │   ├── semesters.php
│   │   ├── courses.php
│   │   ├── professors.php
│   │   ├── students.php
│   │   └── enrollments.php
│   ├── professor/
│   │   └── grades.php
│   └── student/
│       ├── dashboard.php
│       └── history.php
├── api/
│   ├── grades.php         ← AJAX (Professor)
│   └── gpa.php            ← AJAX + CSV (Student)
└── public/
    ├── css/style.css
    └── js/professor.js
```

---

## الصلاحيات حسب الدور

| الوظيفة | مدير | أستاذ | طالب |
|---------|:----:|:-----:|:----:|
| إدارة الفصول | ✓ | × | × |
| إدارة المقاييس | ✓ | × | × |
| إدارة حسابات الأساتذة | ✓ | × | × |
| إدارة حسابات الطلاب | ✓ | × | × |
| تسجيل الطلاب في الفصول | ✓ | × | × |
| تعيين أستاذ لمقياس | ✓ | × | × |
| إدخال الدرجات (AJAX) | × | ✓ | × |
| عرض الدرجات والمعدل | × | × | ✓ |
| السجل الكامل + تصدير CSV | × | × | ✓ |

---

## حساب المعدل التراكمي (GPA)
$$GPA = \frac{\sum_{i=1}^{n}(grade_i \times credits_i)}{\sum_{i=1}^{n} credits_i}$$

| نطاق المعدل | التقدير |
|------------|---------|
| ≥ 3.7 | Distinction — امتياز |
| ≥ 3.0 | Merit — جيد جداً |
| ≥ 2.0 | Pass — مقبول |
| < 2.0 | Fail — راسب |

---

## ميزات الأمان المطبقة
- ✅ PDO Prepared Statements (منع SQL Injection)
- ✅ `htmlspecialchars()` على جميع المخرجات
- ✅ `password_hash(PASSWORD_BCRYPT)` لتشفير كلمات المرور
- ✅ `requireRole()` على كل نقطة دخول
- ✅ انتهاء الجلسة بعد 30 دقيقة من الخمول
- ✅ التحقق من الملكية في API endpoints
- ✅ حماية الحذف (منع حذف السجلات المرتبطة)

---

## تلميحات التطوير (Homework)
راجع القسم 12 من ملف Lab3 للمزيد من المهام الإضافية المقترحة.
