ALTER TABLE bookings
ADD COLUMN mobile_number VARCHAR(20) NOT NULL AFTER booking_date,
ADD COLUMN address TEXT NOT NULL AFTER mobile_number,
ADD COLUMN dl_number VARCHAR(50) NOT NULL AFTER address,
ADD COLUMN other_info TEXT NULL AFTER dl_number;
