-- Add Price and PaymentStatus columns to tblcourier_request table
ALTER TABLE `tblcourier_request` 
ADD COLUMN `Price` decimal(10,2) DEFAULT NULL AFTER `Status`,
ADD COLUMN `PaymentStatus` enum('Pending','Completed','Failed') NOT NULL DEFAULT 'Pending' AFTER `Price`,
ADD COLUMN `PaymentID` varchar(20) DEFAULT NULL AFTER `PaymentStatus`;

-- Update existing records to have default values
UPDATE `tblcourier_request` SET `PaymentStatus` = 'Pending' WHERE `PaymentStatus` IS NULL; 