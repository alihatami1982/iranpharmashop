CREATE TABLE cart_items (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'شناسه یکتای قلم سبد خرید',
    cart_id BIGINT UNSIGNED NOT NULL COMMENT 'شناسه سبد خرید',
    product_id INT(11) NOT NULL COMMENT 'شناسه محصول',
    quantity INT UNSIGNED NOT NULL DEFAULT 1 COMMENT 'تعداد محصول در سبد خرید',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'تاریخ افزودن محصول',
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'تاریخ آخرین تغییر',

    PRIMARY KEY (id),

    UNIQUE KEY uq_cart_product (cart_id, product_id),
    KEY idx_cart_items_product_id (product_id),

    CONSTRAINT fk_cart_items_cart
        FOREIGN KEY (cart_id)
        REFERENCES carts(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_cart_items_product
        FOREIGN KEY (product_id)
        REFERENCES products(id)
        ON DELETE CASCADE,

    CONSTRAINT chk_cart_items_quantity
        CHECK (quantity >= 1)

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='محصولات و تعداد آن‌ها در سبد خرید مشتریان';