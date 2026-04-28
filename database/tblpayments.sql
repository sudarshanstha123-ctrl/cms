-- Table structure for tblpayments
CREATE TABLE `tblpayments` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `PaymentID` varchar(20) NOT NULL,
  `RequestID` int(11) NOT NULL,
  `RequestNumber` varchar(20) NOT NULL,
  `ClientID` int(11) NOT NULL,
  `ClientName` varchar(100) NOT NULL,
  `ClientPhone` varchar(15) NOT NULL,
  `Amount` decimal(10,2) NOT NULL,
  `PaymentMethod` varchar(50) NOT NULL,
  `PaymentStatus` enum('Pending','Completed','Failed','Refunded') NOT NULL DEFAULT 'Pending',
  `TransactionID` varchar(100) DEFAULT NULL,
  `PaymentDate` datetime DEFAULT NULL,
  `CreatedDate` datetime NOT NULL,
  `Remarks` text DEFAULT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `PaymentID` (`PaymentID`),
  KEY `RequestID` (`RequestID`),
  KEY `ClientID` (`ClientID`),
  KEY `PaymentStatus` (`PaymentStatus`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Sample data (optional)
INSERT INTO `tblpayments` (`PaymentID`, `RequestID`, `RequestNumber`, `ClientID`, `ClientName`, `ClientPhone`, `Amount`, `PaymentMethod`, `PaymentStatus`, `TransactionID`, `PaymentDate`, `CreatedDate`) VALUES
('PAY20240001', 1, 'CRQ20240001', 1, 'John Doe', '1234567890', 25.00, 'Credit Card', 'Completed', 'TXN123456789', '2024-01-15 10:30:00', '2024-01-15 10:25:00'),
('PAY20240002', 2, 'CRQ20240002', 2, 'Jane Smith', '9876543210', 35.50, 'PayPal', 'Pending', NULL, NULL, '2024-01-16 14:20:00'); 