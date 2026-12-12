-- =====================================================
-- Migration: 004_create_users_table
-- ایجاد جدول کاربران فروشگاه ایران
-- شامل مدیران و مشتریان
-- =====================================================

CREATE TABLE users (

    -- شناسه یکتای کاربر
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
        COMMENT 'شناسه یکتای کاربر',

    -- اطلاعات هویتی
    first_name VARCHAR(100) NOT NULL
        COMMENT 'نام کاربر',

    last_name VARCHAR(100) NOT NULL
        COMMENT 'نام خانوادگی کاربر',

    birth_date DATE NULL
        COMMENT 'تاریخ تولد مشتری برای ارسال پیام تبریک',

    -- اطلاعات تماس
    mobile VARCHAR(20) NOT NULL UNIQUE
        COMMENT 'شماره موبایل برای ورود - یکتا',

    email VARCHAR(150) NULL UNIQUE
        COMMENT 'ایمیل کاربر - اختیاری و یکتا',

    -- اطلاعات امنیتی
    password VARCHAR(255) NOT NULL
        COMMENT 'رمز عبور هش شده با password_hash در PHP',

    -- سطح دسترسی
    role ENUM('admin', 'customer') NOT NULL DEFAULT 'customer'
        COMMENT 'نقش کاربر: admin مدیر، customer مشتری',

    is_active TINYINT(1) NOT NULL DEFAULT 1
        COMMENT 'وضعیت حساب: 1 فعال، 0 غیرفعال',

    -- اطلاعات ورود
    last_login_at DATETIME NULL
        COMMENT 'تاریخ و ساعت آخرین ورود موفق',

    -- تاریخ‌های سیستمی
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        COMMENT 'تاریخ ایجاد حساب کاربری',

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
        COMMENT 'تاریخ آخرین به‌روزرسانی اطلاعات کاربر',

    -- ایندکس‌ها
    INDEX idx_users_role (role),
    INDEX idx_users_is_active (is_active),
    INDEX idx_users_birth_date (birth_date)

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci
COMMENT='جدول اطلاعات کاربران شامل مدیران و مشتریان فروشگاه';
