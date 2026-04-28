-- Create tblpayments table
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