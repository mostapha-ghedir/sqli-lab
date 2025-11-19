-- إنشاء قاعدة البيانات
CREATE DATABASE IF NOT EXISTS sqli_lab CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE sqli_lab;

-- جدول المستخدمين
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    balance DECIMAL(10, 2) DEFAULT 0.00,
    role VARCHAR(20) DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- جدول تسجيل محاولات الاختراق (للأغراض التعليمية)
CREATE TABLE IF NOT EXISTS attack_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lab_number INT NOT NULL,
    username_attempt TEXT,
    password_attempt TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    success TINYINT(1) DEFAULT 0,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_lab (lab_number),
    INDEX idx_timestamp (timestamp)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- جدول معلومات حساسة إضافية (هدف للاختراق)
CREATE TABLE IF NOT EXISTS sensitive_data (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    ssn VARCHAR(20),
    credit_card VARCHAR(20),
    security_question VARCHAR(255),
    security_answer VARCHAR(255),
    notes TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- إدراج بيانات حساسة للاختبار
INSERT INTO sensitive_data (user_id, ssn, credit_card, security_question, security_answer, notes) VALUES
(1, '123456789', '4532-1234-5678-9010', 'ما هو اسم مدينتك؟', 'الجزائر', 'حساب المدير الرئيسي'),
(2, '987654321', '5425-2345-6789-0123', 'ما هو اسم أول مدرسة؟', 'مدرسة الأمل', 'حساب مدير الفرع'),
(3, '456789123', '4916-3456-7890-1234', 'ما هو اسم حيوانك الأليف؟', 'قطة', 'حساب عادي'),
(8, '111222333', '6011-4567-8901-2345', 'ما هو اسم والدتك؟', 'عائشة', 'حساب المشرف العام - وصول كامل'),
(9, '444555666', '3782-5678-9012-345', 'ما هي وظيفتك الأولى؟', 'مبرمج', 'حساب قاعدة البيانات'),
(10, '777888999', '3714-6789-0123-456', 'أين ولدت؟', 'وهران', 'حساب المسؤول الأول');

-- جدول سجل المعاملات (بيانات إضافية للاستكشاف)
CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    transaction_type VARCHAR(20),
    amount DECIMAL(10, 2),
    description VARCHAR(255),
    transaction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_date (transaction_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- إدراج معاملات تجريبية
INSERT INTO transactions (user_id, transaction_type, amount, description) VALUES
(1, 'deposit', 100000.00, 'إيداع رواتب الموظفين'),
(1, 'withdrawal', 50000.00, 'سحب نقدي'),
(3, 'transfer', -5000.00, 'تحويل إلى user2'),
(4, 'deposit', 10000.00, 'راتب شهري'),
(8, 'deposit', 500000.00, 'تمويل مشروع خاص'),
(10, 'withdrawal', 25000.00, 'عملية سحب'),
(2, 'transfer', -15000.00, 'دفع فاتورة');

-- إنشاء مستخدم قاعدة بيانات للتطبيق
-- ملاحظة: يجب تنفيذ هذا بصلاحيات root
-- GRANT ALL PRIVILEGES ON sqli_lab.* TO 'sqli_user'@'localhost' IDENTIFIED BY 'sqli_pass_2024';
-- FLUSH PRIVILEGES;

