-- Test Data for Courier Request System
-- This will help test the complete workflow

-- Insert a test courier request for CMS Kathmandu branch
INSERT INTO `tblcourier_request` (
  `RequestNumber`, `ClientID`, `ClientName`, `ClientPhone`, `ClientEmail`, 
  `SenderBranch`, `SenderName`, `SenderContactnumber`, `SenderAddress`, 
  `SenderCity`, `SenderState`, `SenderPincode`, `SenderCountry`,
  `RecipientName`, `RecipientContactnumber`, `RecipientAddress`, 
  `RecipientCity`, `RecipientState`, `RecipientPincode`, `RecipientCountry`,
  `CourierDes`, `ParcelWeight`, `ParcelDimensionlen`, `ParcelDimensionwidth`, 
  `ParcelDimensionheight`, `Status`, `RequestDate`
) VALUES 
('CRQ2024001', 1, 'Sangharsa', '9800000000', 'sang@gmail.com', 
 'CMS Kathmandu', 'Sangharsa', '9800000000', 'Samakhushi-26, Kathmandu', 
 'Kathmandu', 'Bagmati', '44600', 'Nepal',
 'Test Recipient', '9800000001', 'Lalitpur, Nepal', 
 'Lalitpur', 'Bagmati', '44700', 'Nepal',
 'Test package for courier request system', 2.5, 30.0, 20.0, 15.0, 'Requested', NOW()),

('CRQ2024002', 2, 'sang', '9800000000', 'sang1@gmail.com', 
 'CMS Kathmandu', 'sang', '9800000000', 'Pokhara Address', 
 'Pokhara', 'Province 4', '33700', 'Nepal',
 'Another Recipient', '9800000002', 'Bhaktapur Address', 
 'Bhaktapur', 'Bagmati', '44800', 'Nepal',
 'Another test package', 1.8, 25.0, 18.0, 12.0, 'Requested', NOW()); 