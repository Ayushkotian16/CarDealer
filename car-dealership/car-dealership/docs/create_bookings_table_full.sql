CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_code VARCHAR(6) NOT NULL UNIQUE,
    user_id INT NULL,
    car_id INT NOT NULL,
    booking_date DATE NOT NULL,
    mobile_number VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    dl_number VARCHAR(50) NOT NULL,
    other_info TEXT,
    status VARCHAR(50) NOT NULL DEFAULT 'pending',
    rent_from DATE NULL,
    rent_to DATE NULL,
    charge_amount DECIMAL(10,2) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (car_id) REFERENCES cars(id) ON DELETE CASCADE
);
