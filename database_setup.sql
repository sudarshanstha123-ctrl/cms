-- Courier Request System Database Setup
-- This file contains the SQL for the new tblcourier_request table

-- Create the new courier request table
CREATE TABLE `tblcourier_request` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `RequestNumber` varchar(20) NOT NULL,
  `ClientID` int(11) NOT NULL,
  `ClientName` varchar(100) NOT NULL,
  `ClientPhone` varchar(20) NOT NULL,
  `ClientEmail` varchar(100) DEFAULT NULL,
  `SenderBranch` varchar(100) NOT NULL,
  `SenderName` varchar(100) NOT NULL,
  `SenderContactnumber` varchar(20) NOT NULL,
  `SenderAddress` text NOT NULL,
  `SenderCity` varchar(50) NOT NULL,
  `SenderState` varchar(50) NOT NULL,
  `SenderPincode` varchar(10) NOT NULL,
  `SenderCountry` varchar(50) NOT NULL,
  `RecipientName` varchar(100) NOT NULL,
  `RecipientContactnumber` varchar(20) NOT NULL,
  `RecipientAddress` text NOT NULL,
  `RecipientCity` varchar(50) NOT NULL,
  `RecipientState` varchar(50) NOT NULL,
  `RecipientPincode` varchar(10) NOT NULL,
  `RecipientCountry` varchar(50) NOT NULL,
  `CourierDes` text NOT NULL,
  `ParcelWeight` decimal(10,2) NOT NULL,
  `ParcelDimensionlen` decimal(10,2) NOT NULL,
  `ParcelDimensionwidth` decimal(10,2) NOT NULL,
  `ParcelDimensionheight` decimal(10,2) NOT NULL,
  `Status` enum('Requested','Accepted','Rejected','Cancelled') NOT NULL DEFAULT 'Requested',
  `RequestDate` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `AcceptedBy` int(11) DEFAULT NULL,
  `AcceptedDate` datetime DEFAULT NULL,
  `RejectedBy` int(11) DEFAULT NULL,
  `RejectedDate` datetime DEFAULT NULL,
  `RejectReason` text DEFAULT NULL,
  `CourierID` int(11) DEFAULT NULL COMMENT 'Reference to tblcourier when accepted',
  `Notes` text DEFAULT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `RequestNumber` (`RequestNumber`),
  KEY `ClientID` (`ClientID`),
  KEY `SenderBranch` (`SenderBranch`),
  KEY `Status` (`Status`),
  KEY `RequestDate` (`RequestDate`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert sample data for testing
INSERT INTO `tblcourier_request` (
  `RequestNumber`, `ClientID`, `ClientName`, `ClientPhone`, `ClientEmail`, 
  `SenderBranch`, `SenderName`, `SenderContactnumber`, `SenderAddress`, 
  `SenderCity`, `SenderState`, `SenderPincode`, `SenderCountry`,
  `RecipientName`, `RecipientContactnumber`, `RecipientAddress`, 
  `RecipientCity`, `RecipientState`, `RecipientPincode`, `RecipientCountry`,
  `CourierDes`, `ParcelWeight`, `ParcelDimensionlen`, `ParcelDimensionwidth`, 
  `ParcelDimensionheight`, `Status`, `RequestDate`
) VALUES 
('CRQ2024001', 1, 'John Doe', '9876543210', 'john@example.com', 
 'Main Branch', 'John Doe', '9876543210', '123 Main Street', 
 'Mumbai', 'Maharashtra', '400001', 'India',
 'Jane Smith', '9876543211', '456 Oak Avenue', 
 'Delhi', 'Delhi', '110001', 'India',
 'Electronics package', 2.5, 30.0, 20.0, 15.0, 'Requested', NOW()),

('CRQ2024002', 2, 'Alice Johnson', '9876543212', 'alice@example.com', 
 'North Branch', 'Alice Johnson', '9876543212', '789 Park Road', 
 'Bangalore', 'Karnataka', '560001', 'India',
 'Bob Wilson', '9876543213', '321 Lake View', 
 'Chennai', 'Tamil Nadu', '600001', 'India',
 'Books and documents', 1.2, 25.0, 18.0, 10.0, 'Requested', NOW());

-- Update existing tblcourier table to add reference to request
ALTER TABLE `tblcourier` ADD COLUMN `RequestID` int(11) DEFAULT NULL AFTER `ID`;
ALTER TABLE `tblcourier` ADD KEY `RequestID` (`RequestID`);

-- Add comments to explain the workflow
-- Workflow:
-- 1. Client submits request -> tblcourier_request (Status: Requested)
-- 2. Staff reviews request -> tblcourier_request (Status: Accepted/Rejected)
-- 3. If accepted -> Creates record in tblcourier with RequestID reference
-- 4. Client can track via RequestID or CourierID 