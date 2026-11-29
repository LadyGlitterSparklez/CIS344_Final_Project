USE pharmacy_portal_db;

DELIMITER //

CREATE OR REPLACE VIEW MedicationInventoryView AS
SELECT m.medicationId, m.medicationName, m.dosage, m.manufacturer,
       i.quantityAvailable
FROM Medications m
JOIN Inventory i ON i.medicationId = m.medicationId;
//

-- creates a view to join the medication and inventory table

CREATE OR REPLACE VIEW PatientPrescriptionSummaryView AS
SELECT u.userName AS patientUserName,
       m.medicationName,
       p.prescribedDate,
       p.quantity,
       p.refillCount
FROM Prescriptions p
JOIN Users u ON u.userId = p.userId
JOIN Medications m ON m.medicationId = p.medicationId;
//

-- creates a view to join 3 tables

DROP TRIGGER IF EXISTS inv_stock_checker;
//

CREATE TRIGGER inv_stock_checker
BEFORE UPDATE ON Inventory
FOR EACH ROW
BEGIN
    IF NEW.quantityAvailable < 0 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Inventory quantity cannot be negative, please try again.';
    END IF;
END;
//

-- checks if inventory would become negative


DROP PROCEDURE IF EXISTS ProcessSale;
//


CREATE PROCEDURE ProcessSale(IN p_prescriptionId INT, IN p_quantitySold INT)
BEGIN
    DECLARE v_medicationId INT DEFAULT NULL;
    DECLARE v_price DECIMAL(10,2) DEFAULT NULL;
    DECLARE v_stock INT DEFAULT NULL;
    DECLARE v_amount DECIMAL(10,2);

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    -- if anything fails revert everything

    IF p_quantitySold <= 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Quantity sold must be positive.';
    END IF;

    START TRANSACTION;

    SELECT medicationId INTO v_medicationId
      FROM Prescriptions WHERE prescriptionId = p_prescriptionId;
    IF v_medicationId IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Prescription not found.';
    END IF;

    SELECT price INTO v_price FROM Medications WHERE medicationId = v_medicationId;

    SELECT quantityAvailable INTO v_stock
      FROM Inventory WHERE medicationId = v_medicationId FOR UPDATE;
    IF v_stock IS NULL OR v_stock < p_quantitySold THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Insufficient inventory.';
    END IF;

    -- check for enough sstock

    SET v_amount = v_price * p_quantitySold;

    INSERT INTO Sales (prescriptionId, saleDate, quantitySold, saleAmount)
    VALUES (p_prescriptionId, NOW(), p_quantitySold, v_amount);

    UPDATE Inventory
       SET quantityAvailable = quantityAvailable - p_quantitySold,
           lastUpdated = NOW()
     WHERE medicationId = v_medicationId;

    COMMIT;
END;
//

-- math stuff and update stuff

DROP PROCEDURE IF EXISTS AddOrUpdateUser;
//

CREATE PROCEDURE AddOrUpdateUser(
    IN p_userName VARCHAR(50),
    IN p_contactInfo VARCHAR(200),
    IN p_userType VARCHAR(20)
)
BEGIN
    IF p_userType NOT IN ('patient','pharmacist') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Invalid user type.';
    END IF;
    IF p_userName IS NULL OR TRIM(p_userName) = '' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Username is required.';
    END IF;

    INSERT INTO Users (userName, contactInfo, userType)
    VALUES (p_userName, p_contactInfo, p_userType)
    ON DUPLICATE KEY UPDATE
        contactInfo = VALUES(contactInfo),
        userType    = VALUES(userType);
END;
//

-- creates a procedure that takes specific info and inserts it, if the username is taken it will update the contact info

DELIMITER ;

-- Delimiters: https://www.geeksforgeeks.org/dbms/delimiters-in-sql/
-- Procedures: https://www.w3schools.com/sql/sql_stored_procedures.asp 