CREATE DATABASE IF NOT EXISTS pharmacy_portal_db;
USE pharmacy_portal_db;

INSERT INTO Users (userName, contactInfo, userType) VALUES
('jbsmith90', 'jbsmith90@gmail.com', 'pharmacist'),
('WalterB123', 'forevermore123@outlook.com', 'pharmacist'),
('angelababy78', '123-456-7890', 'patient'),
('immadwarf', '741-852-9630', 'patient');

INSERT INTO Medications (medicationName, dosage, manufacturer, price) VALUES
('Metformin ER', '500mg', 'Pony & Boy', 15.67),
('Ferrous sulfate', '325mg', 'DartVidth', 10.12),
('Vitamin C', '500mg', 'Meds4All', 6.89);

INSERT INTO Prescriptions (userId, medicationId, prescribedDate, dosageInstructions, quantity, refillCount) VALUES
(3, 1, '2026-05-11 11:00:23', 'Take 1 tablet with meal orally once a day', 90, 2),
(3, 2, '2026-12-02 04:33:21', 'Take 1 tablet orally three times a week', 12, 3),
(4, 3, NOW(), 'Take 1 tablet orally once a day', 30, 3);

INSERT INTO Inventory (medicationId, quantityAvailable) VALUES
(1, 87), 
(2, 158),
(3, 39);