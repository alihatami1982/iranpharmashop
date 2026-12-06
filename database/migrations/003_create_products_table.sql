CREATE TABLE `products` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `description` TEXT DEFAULT NULL,
    `old_price` INT(10) NOT NULL DEFAULT 0 COMMENT 'قیمت قدیم قبل از تخفیف',
    `price` DECIMAL(10,2) NOT NULL,
    `stock` INT(5) NOT NULL COMMENT 'موجودی',
    `image` VARCHAR(255) DEFAULT NULL,
    `category_id` INT(5) UNSIGNED DEFAULT NULL COMMENT 'دسته بندی هر محصول',
    `sku` VARCHAR(8) CHARACTER SET utf8 COLLATE utf8_persian_ci NOT NULL COMMENT 'کد کالا',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;