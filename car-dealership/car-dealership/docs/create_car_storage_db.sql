-- Create cars table in existing car_dealership datab
USE car_dealership;
CREATE TABLE IF NOT EXISTS cars_indian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    make VARCHAR(100) NOT NULL,
    model VARCHAR(100) NOT NULL,
    year INT NOT NULL,
    price DECIMAL(10,2) NOT NULL COMMENT 'Price in Indian Rupees',
    mileage INT NOT NULL,
    fuel_type VARCHAR(50) NOT NULL DEFAULT 'Petrol',
    transmission VARCHAR(50) NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    status ENUM('available', 'sold', 'rented') NOT NULL DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert sample Indian cars (up to 15)
INSERT INTO cars_indian (make, model, year, price, mileage, fuel_type, transmission, image, status) VALUES
('Maruti Suzuki', 'Swift', 2020, 600000, 15000, 'Petrol', 'Manual', 'assets/images/cars/maruti_swift.jpg', 'available'),
('Hyundai', 'i20', 2019, 750000, 12000, 'Petrol', 'Automatic', 'assets/images/cars/hyundai_i20.jpg', 'available'),
('Tata', 'Nexon', 2021, 900000, 8000, 'Petrol', 'Manual', 'assets/images/cars/tata_nexon.jpg', 'available'),
('Mahindra', 'Thar', 2022, 1300000, 5000, 'Petrol', 'Manual', 'assets/images/cars/mahindra_thar.jpg', 'available'),
('Honda', 'City', 2018, 850000, 20000, 'Petrol', 'Automatic', 'assets/images/cars/honda_city.jpg', 'available'),
('Toyota', 'Fortuner', 2020, 3500000, 10000, 'Diesel', 'Automatic', 'assets/images/cars/toyota_fortuner.jpg', 'available'),
('Kia', 'Seltos', 2021, 1500000, 7000, 'Petrol', 'Automatic', 'assets/images/cars/kia_seltos.jpg', 'available'),
('Ford', 'EcoSport', 2019, 950000, 15000, 'Petrol', 'Manual', 'assets/images/cars/ford_ecosport.jpg', 'available'),
('Renault', 'Kwid', 2020, 400000, 10000, 'Petrol', 'Manual', 'assets/images/cars/renault_kwid.jpg', 'available'),
('Volkswagen', 'Polo', 2018, 700000, 18000, 'Petrol', 'Manual', 'assets/images/cars/vw_polo.jpg', 'available'),
('Skoda', 'Rapid', 2019, 800000, 14000, 'Petrol', 'Manual', 'assets/images/cars/skoda_rapid.jpg', 'available'),
('Nissan', 'Magnite', 2021, 850000, 9000, 'Petrol', 'Automatic', 'assets/images/cars/nissan_magnite.jpg', 'available'),
('MG', 'Hector', 2020, 1600000, 11000, 'Petrol', 'Automatic', 'assets/images/cars/mg_hector.jpg', 'available'),
('Jeep', 'Compass', 2019, 2500000, 13000, 'Diesel', 'Automatic', 'assets/images/cars/jeep_compass.jpg', 'available'),
('Audi', 'A3', 2018, 3500000, 15000, 'Petrol', 'Automatic', 'assets/images/cars/audi_a3.jpg', 'available');

-- Create transactions table in car_dealership database
CREATE TABLE IF NOT EXISTS transactions_indian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    car_id INT NOT NULL,
    type ENUM('purchase', 'rental') NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
    reference VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
