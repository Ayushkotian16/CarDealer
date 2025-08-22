-- Create tables for car dealership application

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id SERIAL PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    role VARCHAR(20) NOT NULL DEFAULT 'user',
    last_login TIMESTAMP,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Cars table
CREATE TABLE IF NOT EXISTS cars (
    id SERIAL PRIMARY KEY,
    make VARCHAR(50) NOT NULL,
    model VARCHAR(50) NOT NULL,
    year INTEGER NOT NULL,
    price NUMERIC(10, 2) NOT NULL,
    mileage INTEGER NOT NULL,
    color VARCHAR(30),
    transmission VARCHAR(30),
    fuel_type VARCHAR(30),
    body_style VARCHAR(30),
    interior_color VARCHAR(30),
    engine VARCHAR(50),
    drive_type VARCHAR(20),
    fuel_economy VARCHAR(50),
    description TEXT,
    status VARCHAR(20) NOT NULL DEFAULT 'available',
    image VARCHAR(255),
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Transactions table
CREATE TABLE IF NOT EXISTS transactions (
    id SERIAL PRIMARY KEY,
    user_id INTEGER NOT NULL,
    car_id INTEGER NOT NULL,
    type VARCHAR(20) NOT NULL, -- 'purchase' or 'rental'
    amount NUMERIC(10, 2) NOT NULL,
    reference VARCHAR(50) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (car_id) REFERENCES cars(id)
);

-- Rentals table (for rental-specific details)
CREATE TABLE IF NOT EXISTS rentals (
    id SERIAL PRIMARY KEY,
    transaction_id INTEGER NOT NULL,
    car_id INTEGER NOT NULL,
    user_id INTEGER NOT NULL,
    pickup_date DATE NOT NULL,
    return_date DATE NOT NULL,
    duration INTEGER NOT NULL,
    amount NUMERIC(10, 2) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (transaction_id) REFERENCES transactions(id),
    FOREIGN KEY (car_id) REFERENCES cars(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Car views (for tracking popularity)
CREATE TABLE IF NOT EXISTS car_views (
    id SERIAL PRIMARY KEY,
    car_id INTEGER NOT NULL,
    user_id INTEGER,
    ip_address VARCHAR(45),
    viewed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (car_id) REFERENCES cars(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- User activities
CREATE TABLE IF NOT EXISTS activities (
    id SERIAL PRIMARY KEY,
    user_id INTEGER NOT NULL,
    activity_type VARCHAR(50) NOT NULL,
    description TEXT,
    activity_time TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Insert default admin user
INSERT INTO users (first_name, last_name, email, password, role, created_at, updated_at)
VALUES ('Admin', 'User', 'admin@example.com', '$2y$10$QAvp9PTM9oWwjSZ0uLbIe.zOhjTU9l/Ue4HqrUokPZG5gKwYZQdRi', 'admin', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)
ON CONFLICT (email) DO NOTHING;

-- Insert sample car data
INSERT INTO cars (make, model, year, price, mileage, color, transmission, fuel_type, body_style, status, image, created_at, updated_at)
VALUES 
('Toyota', 'Camry', 2020, 22500, 25000, 'Silver', 'Automatic', 'Gasoline', 'Sedan', 'available', 'https://images.unsplash.com/photo-1550355291-bbee04a92027', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
('Honda', 'Civic', 2019, 18900, 32000, 'Blue', 'Automatic', 'Gasoline', 'Sedan', 'available', 'https://images.unsplash.com/photo-1590362891991-f776e747a588', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
('Ford', 'Mustang', 2018, 27500, 20000, 'Red', 'Manual', 'Gasoline', 'Coupe', 'available', 'https://images.unsplash.com/photo-1584345604476-8ec5e12e42dd', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
('BMW', '3 Series', 2020, 35000, 15000, 'Black', 'Automatic', 'Gasoline', 'Sedan', 'available', 'https://images.unsplash.com/photo-1556189250-72ba954cfc2b', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
('Tesla', 'Model 3', 2021, 48000, 10000, 'White', 'Automatic', 'Electric', 'Sedan', 'available', 'https://images.unsplash.com/photo-1561043433-aaf687c4cf04', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);

-- Note: Password for default admin is 'password123'