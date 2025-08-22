ALTER TABLE bookings
ADD COLUMN user_name VARCHAR(255) NOT NULL AFTER booking_code;
