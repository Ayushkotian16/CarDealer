ALTER TABLE bookings
ADD COLUMN rent_from DATE NULL AFTER other_info,
ADD COLUMN rent_to DATE NULL AFTER rent_from,
ADD COLUMN charge_amount DECIMAL(10,2) NULL AFTER rent_to;
