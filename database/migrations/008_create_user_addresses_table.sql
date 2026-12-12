
-- =====================================================
-- Migration: 008_create_user_addresses_table
-- ایجاد جدول آدرس‌های مشتریان
-- =====================================================

CREATE TABLE user_addresses (

    -- شناسه یکتای آدرس
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
        COMMENT 'شناسه یکتای آدرس',

    -- ارتباط با کاربر
    user_id BIGINT UNSIGNED NOT NULL
        COMMENT 'شناسه کاربری که این آدرس متعلق به اوست',

    -- مشخصات آدرس
    title VARCHAR(100) NOT NULL DEFAULT 'منزل'
        COMMENT 'عنوان آدرس مانند منزل یا محل کار',

    recipient_name VARCHAR(150) NOT NULL
        COMMENT 'نام تحویل‌گیرنده سفارش',

    recipient_mobile VARCHAR(20) NOT NULL
        COMMENT 'شماره موبایل تحویل‌گیرنده',

    province VARCHAR(100) NOT NULL
        COMMENT 'استان',

    city VARCHAR(100) NOT NULL
        COMMENT 'شهر',

    postal_code VARCHAR(10) NOT NULL
        COMMENT 'کد پستی',

    address TEXT NOT NULL
        COMMENT 'نشانی کامل پستی',

    -- وضعیت آدرس
    is_default TINYINT(1) NOT NULL DEFAULT 0
        COMMENT 'آدرس پیش‌فرض: 1 بله، 0 خیر',

    -- تاریخ ثبت
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        COMMENT 'تاریخ ثبت آدرس',

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
        COMMENT 'تاریخ آخرین ویرایش آدرس',

    -- ایندکس‌ها
    INDEX idx_user_addresses_user_id (user_id),
    INDEX idx_user_addresses_default (user_id, is_default),

    -- کلید خارجی
    CONSTRAINT fk_user_addresses_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci
COMMENT='آدرس‌های پستی ذخیره‌شده مشتریان فروشگاه';
