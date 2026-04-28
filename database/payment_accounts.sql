-- Create payment accounts table for managing test business accounts
CREATE TABLE IF NOT EXISTS `tblpayment_accounts` (
  `AccountID` int(11) NOT NULL AUTO_INCREMENT,
  `AccountName` varchar(100) NOT NULL,
  `PaymentMethod` varchar(50) NOT NULL,
  `AccountNumber` varchar(100) NOT NULL,
  `AccountHolder` varchar(100) NOT NULL,
  `Balance` decimal(10,2) DEFAULT 0.00,
  `Currency` varchar(10) DEFAULT 'NPR',
  `Status` enum('Active','Inactive') DEFAULT 'Active',
  `CreatedDate` timestamp DEFAULT CURRENT_TIMESTAMP,
  `UpdatedDate` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`AccountID`),
  UNIQUE KEY `PaymentMethod` (`PaymentMethod`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert test accounts for each payment method
INSERT INTO `tblpayment_accounts` (`AccountName`, `PaymentMethod`, `AccountNumber`, `AccountHolder`, `Balance`, `Currency`) VALUES
('CMS eSewa Business Account', 'eSewa', 'esewa@cmscourier.com', 'CMS Courier Services Pvt. Ltd.', 0.00, 'NPR'),
('CMS Khalti Business Account', 'Khalti', 'khalti@cmscourier.com', 'CMS Courier Services Pvt. Ltd.', 0.00, 'NPR'),
('CMS PayPal Business Account', 'PayPal', 'paypal@cmscourier.com', 'CMS Courier Services Pvt. Ltd.', 0.00, 'NPR'),
('CMS Bank Account', 'Bank Transfer', '1234567890', 'CMS Courier Services Pvt. Ltd.', 0.00, 'NPR'),
('CMS Credit Card Account', 'Credit Card', '4111-1111-1111-1111', 'CMS Courier Services Pvt. Ltd.', 0.00, 'NPR'),
('CMS Debit Card Account', 'Debit Card', '5555-5555-5555-4444', 'CMS Courier Services Pvt. Ltd.', 0.00, 'NPR');

-- Create payment transactions table for tracking all transactions
CREATE TABLE IF NOT EXISTS `tblpayment_transactions` (
  `TransactionID` varchar(50) NOT NULL,
  `PaymentID` varchar(50) NOT NULL,
  `AccountID` int(11) NOT NULL,
  `Amount` decimal(10,2) NOT NULL,
  `TransactionType` enum('Credit','Debit') NOT NULL,
  `Description` text,
  `TransactionDate` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`TransactionID`),
  KEY `AccountID` (`AccountID`),
  KEY `PaymentID` (`PaymentID`),
  FOREIGN KEY (`AccountID`) REFERENCES `tblpayment_accounts`(`AccountID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4; 