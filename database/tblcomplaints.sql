-- Table structure for tblcomplaints
CREATE TABLE `tblcomplaints` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `ComplaintID` varchar(20) NOT NULL,
  `ClientID` int(11) NOT NULL,
  `ClientName` varchar(100) NOT NULL,
  `ClientPhone` varchar(15) NOT NULL,
  `ClientEmail` varchar(100) NOT NULL,
  `ComplaintType` varchar(50) NOT NULL,
  `Subject` varchar(200) NOT NULL,
  `Description` text NOT NULL,
  `Priority` enum('Low','Medium','High','Urgent') NOT NULL,
  `TrackingNumber` varchar(50) DEFAULT NULL,
  `Status` enum('Pending','Processing','Resolved') NOT NULL DEFAULT 'Pending',
  `AdminResponse` text DEFAULT NULL,
  `ResponseDate` datetime DEFAULT NULL,
  `SubmissionDate` datetime NOT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `ComplaintID` (`ComplaintID`),
  KEY `ClientID` (`ClientID`),
  KEY `Status` (`Status`),
  KEY `Priority` (`Priority`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Sample data (optional)
INSERT INTO `tblcomplaints` (`ComplaintID`, `ClientID`, `ClientName`, `ClientPhone`, `ClientEmail`, `ComplaintType`, `Subject`, `Description`, `Priority`, `TrackingNumber`, `Status`, `SubmissionDate`) VALUES
('COMP20240001', 1, 'John Doe', '1234567890', 'john@example.com', 'Delivery Issue', 'Package not delivered on time', 'My package was supposed to be delivered yesterday but still not received.', 'High', 'CR2024000001', 'Pending', '2024-01-15 10:30:00'),
('COMP20240002', 2, 'Jane Smith', '9876543210', 'jane@example.com', 'Package Damage', 'Package arrived damaged', 'The package arrived with visible damage to the outer packaging.', 'Medium', 'CR2024000002', 'Processing', '2024-01-16 14:20:00'); 