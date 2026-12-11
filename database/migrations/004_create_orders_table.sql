CREATE TABLE orders (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(30) NOT NULL UNIQUE,
    customer_name VARCHAR(150) NOT NULL,
    customer_mobile VARCHAR(20) NOT NULL,
    customer_email VARCHAR(150) NULL,
    total_amount BIGINT UNSIGNED NOT NULL DEFAULT 0,
    shipping_cost BIGINT UNSIGNED NOT NULL DEFAULT 0,
    payable_amount BIGINT UNSIGNED NOT NULL DEFAULT 0,
    status ENUM(
        'pending',
        'processing',
        'shipped',
        'delivered',
        'cancelled'
    ) NOT NULL DEFAULT 'pending',
    payment_status ENUM(
        'unpaid',
        'paid',
        'refunded'
    ) NOT NULL DEFAULT 'unpaid',
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


ALTER TABLE orders
MODIFY total_amount DECIMAL(12,2) UNSIGNED NOT NULL DEFAULT 0,
MODIFY shipping_cost DECIMAL(12,2) UNSIGNED NOT NULL DEFAULT 0,
MODIFY payable_amount DECIMAL(12,2) UNSIGNED NOT NULL DEFAULT 0;
