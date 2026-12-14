CREATE TABLE carts (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'شناسه یکتای سبد خرید',
    user_id BIGINT(20) UNSIGNED NOT NULL COMMENT 'شناسه صاحب سبد خرید',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'تاریخ ایجاد سبد',
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'تاریخ آخرین تغییر سبد',

    PRIMARY KEY (id),
    UNIQUE KEY uq_carts_user_id (user_id),

    CONSTRAINT fk_carts_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='سبد خرید اختصاصی مشتریان';
  