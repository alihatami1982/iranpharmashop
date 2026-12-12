
-- =====================================================
-- Migration: 009_add_user_id_to_orders
-- اتصال سفارش‌ها به حساب کاربران
-- =====================================================

ALTER TABLE orders

    -- شناسه مشتری ثبت‌نام‌شده
    ADD COLUMN user_id BIGINT UNSIGNED NULL
        COMMENT 'شناسه حساب کاربری مشتری - برای سفارش مهمان NULL است'
        AFTER id,

    -- ایندکس برای جست‌وجوی سفارش‌های هر مشتری
    ADD INDEX idx_orders_user_id (user_id),

    -- ارتباط با جدول کاربران
    -- در صورت حذف حساب کاربر، سفارش حفظ می‌شود
    ADD CONSTRAINT fk_orders_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE SET NULL;
