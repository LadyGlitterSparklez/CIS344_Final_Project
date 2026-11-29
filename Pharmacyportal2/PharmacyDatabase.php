<?php
/**
 * CIS 344 — Pharmacy Portal 2.0 (STUDENT STARTER)
 * Database access layer. Complete the marked TODO methods.
 * Expected tables: Users, Medications, Prescriptions, Inventory, Sales.
 * Expected view: MedicationInventoryView.
 * Uses the schema from the project handout; no real patient information.
 */
class PharmacyDatabase
{
    private mysqli $connection;

    public function __construct()
    {
        // Set these environment variables, or replace the defaults locally.
        // Never commit real credentials to a public repository.
        $host = getenv('PHARMACY_DB_HOST') ?: 'localhost';
        $port = (int) (getenv('PHARMACY_DB_PORT') ?: 3306);
        $name = getenv('PHARMACY_DB_NAME') ?: 'pharmacy_portal_db';
        $user = getenv('PHARMACY_DB_USER') ?: 'root';
        $password = getenv('PHARMACY_DB_PASSWORD') ?: '';

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->connection = new mysqli($host, $user, $password, $name, $port);
        $this->connection->set_charset('utf8mb4');
    }

    /** WORKING EXAMPLE: retrieve prescriptions and medication names with a JOIN. */
    public function getAllPrescriptions(): array
    {
        $sql = 'SELECT p.prescriptionId, p.userId, p.medicationId,
                       m.medicationName, p.prescribedDate,
                       p.dosageInstructions, p.quantity, p.refillCount
                FROM Prescriptions AS p
                INNER JOIN Medications AS m ON m.medicationId = p.medicationId
                ORDER BY p.prescribedDate DESC';
        return $this->connection->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    /** WORKING EXAMPLE: look up a patient safely using a prepared statement. */
    public function findPatientByUsername(string $userName): ?array
    {
        $stmt = $this->connection->prepare(
            "SELECT userId, userName, contactInfo, userType
             FROM Users WHERE userName = ? AND userType = 'patient'"
        );
        $stmt->bind_param('s', $userName);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }



    /* -------------------------------------[MY WORK]------------------------------------------ */


    /** STUDENT TASK 1: complete prescription creation. */
    public function addPrescription(
        string $patientUserName,
        int $medicationId,
        string $dosageInstructions,
        int $quantity
    ): int {


        // TODO: Validate positive quantity and valid medication ID.

        if ($quantity < 1 || $medicationId < 1) {
            throw new InvalidArgumentException('Quantity and Medication ID must be positive.');
        }
        // Explanation --
        // if quantity OR medication are not within the given range, throw an exception.
        // InvalidArgumentException: https://stackoverflow.com/questions/44149106/typeerror-vs-invalidargumentexception
        // Throw: https://www.w3schools.com/php/php_exceptions.asp



        // TODO: Use findPatientByUsername() to locate an existing patient.

        $patient = $this->findPatientByUsername($patientUserName);
        if (!$patient) {
            throw new Exception("Patient '$patientUserName' not found.");
        }
        // Explanation --
        // Call on the function findPatientByUsername, if we look up an ID and it is NOT associated with a patient, throw an exception.
        // Throw: https://www.w3schools.com/php/php_exceptions.asp



        // TODO: Check that the medication exists.

        $stmt = $this->connection->prepare('SELECT medicationId FROM Medications WHERE medicationId = ?');
        $stmt->bind_param('i', $medicationId);
        $stmt->execute();
        if (!$stmt->get_result()->fetch_assoc()) {
            throw new Exception("Medication ID $medicationId does not exist.");
        } 
        $stmt->close();
        // Explanation --
        // We use a prepared statment to fetch medicaition ids, if the medicationID entered is NOT in medications give an error.
        // Prepared statements: https://www.w3schools.com/php/php_mysql_prepared_statements.asp
        // Throw & Exception: https://www.w3schools.com/php/php_exceptions.asp



        // TODO: Insert using a prepared statement. Include prescribedDate (required by the original schema), e.g. NOW().
        
        $userId = $patient['userId'];
        $stmt = $this->connection->prepare(
            'INSERT INTO Prescriptions (userId, medicationId, prescribedDate, dosageInstructions, quantity, refillCount) 
             VALUES (?, ?, NOW(), ?, ?, 0)'
        );
        $stmt->bind_param('iisi', $userId, $medicationId, $dosageInstructions, $quantity);
        $stmt->execute();
        
        $newId = $this->connection->insert_id;
        $stmt->close();

        // TODO: Return the new prescriptionId. Throw a helpful exception on failure.

        return $newId;

        if (!$newId) {
            throw new Exception("Failed to save the prescription.");
        }
        // Explanation --
        // pull the patientId, user inserts values and it generates a prescriptionId, return the Id, if it fails (/ does NOT find a newId), throw an exception.
        // Insert using Prepared statment: https://stackoverflow.com/questions/18162501/insert-into-table-with-prepared-statement
        // Throw & Exception: https://www.w3schools.com/php/php_exceptions.asp

    }



    /* ---------------------------------------------------------- */



    /** STUDENT TASK 2: add a user, validating the user type and duplicates. */
    public function addUser(string $userName, string $contactInfo, string $userType): int
    {
        // TODO: Allow only 'patient' or 'pharmacist'.

        if (!in_array($userType, ['patient', 'pharmacist'], true)) {
            throw new InvalidArgumentException('User type must be patient or pharmacist.');
        }
        // Explanation --
        // If user is NOT a patient or pharmacist, throw an exception.
        // Arrays: https://www.w3schools.com/php/php_arrays.asp
        // logical operators: https://www.w3schools.com/php/php_operators.asp
        // InvalidArgumentException: https://stackoverflow.com/questions/44149106/typeerror-vs-invalidargumentexception

        
        // TODO: Reject blank usernames and handle duplicate usernames.

        if (trim($userName) === '') {
            throw new InvalidArgumentException('Username cannot be blank.');
        }
        // Explanation--
        // If the user writes a username that is identical to 'nothing'/' ', throw an exception 
        // Reference: https://www.geeksforgeeks.org/php/php-form-validation/

        $stmt = $this->connection->prepare('SELECT userId FROM Users WHERE userName = ?');
        $stmt->bind_param('s', $userName);
        $stmt->execute();
        if ($stmt->get_result()->fetch_assoc()) {
            throw new Exception("Username '$userName' already exists.");
        }
        $stmt->close();

        // TODO: Use a prepared INSERT and return the new userId.

        $stmt = $this->connection->prepare(
            'INSERT INTO Users (userName, contactInfo, userType) VALUES (?, ?, ?)'
        );
        $stmt->bind_param('sss', $userName, $contactInfo, $userType);
        $stmt->execute();
        
        $newId = $this->connection->insert_id;
        $stmt->close();
        
        return $newId;
        // Explanation --
        // When the user writes a new user, a new userId is returned
        // Insert using Prepared statment: https://stackoverflow.com/questions/18162501/insert-into-table-with-prepared-statement
        // Throw & Exception: https://www.w3schools.com/php/php_exceptions.asp
    }



    /* ---------------------------------------------------------- */



    /** STUDENT TASK 3: query the required database view. */
    public function medicationInventory(): array
    {
        // TODO: SELECT from MedicationInventoryView.

        $sql = 'SELECT medicationId, medicationName, dosage, manufacturer, quantityAvailable 
                FROM MedicationInventoryView';

        // TODO: Return an array of associative rows.

        $result = $this->connection->query($sql);
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        return $rows;
        // Explanation
        // Use an sql statement to gather selected columns, then run a query, turn it into an array and return the array
        // Reference: https://stackoverflow.com/questions/1501274/get-array-of-rows-with-mysqli-result
    }



    /* ---------------------------------------------------------- */

 

        /** STUDENT TASK 4: patient-specific prescription history using JOINs. */
    public function getPatientPrescriptionHistory(int $patientId): array
    {
        // TODO: Query prescriptions for this patient with medication details.
        // TODO: Use a prepared statement and order newest first.
        
        if ($patientId < 1) {
            throw new InvalidArgumentException('Patient ID must be a positive integer.');
        }

        $sql = 'SELECT p.prescriptionId, p.userId, p.medicationId,
                       m.medicationName, m.dosage, p.prescribedDate,
                       p.dosageInstructions, p.quantity, p.refillCount
                FROM Prescriptions AS p
                INNER JOIN Medications AS m ON m.medicationId = p.medicationId
                WHERE p.userId = ?
                ORDER BY p.prescribedDate DESC';
                
        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param('i', $patientId);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        
        return $rows;
    }



    /* ---------------------------------------------------------- */



    /** STUDENT TASK 5: low-stock report with a configurable threshold. */
    public function getLowStockMedications(int $threshold): array
    {
        // TODO: Validate threshold >= 0.
        // TODO: Join Medications with Inventory and filter low stock.

        if ($threshold < 0) {
            throw new InvalidArgumentException('Threshold must be zero or greater.');
        }

        $sql = 'SELECT m.medicationId, m.medicationName, m.dosage, m.manufacturer,
                       i.quantityAvailable, i.lastUpdated
                FROM Medications AS m
                INNER JOIN Inventory AS i ON i.medicationId = m.medicationId
                WHERE i.quantityAvailable <= ?
                ORDER BY i.quantityAvailable ASC';
                
        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param('i', $threshold);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        
        return $rows;
        // Reference: https://stackoverflow.com/questions/11183621/writing-an-sql-query-to-filter-and-return-data-from-numerous-tables-many-to-man
    }



    /* ---------------------------------------------------------- */



    /** STUDENT TASK 6: call a transactional MySQL ProcessSale procedure. */
    public function processSale(int $prescriptionId, int $quantitySold): void
    {
        // TODO: Validate inputs and CALL ProcessSale(?, ?).
        // The stored procedure must atomically record the sale and decrement
        // inventory; insufficient stock must leave both tables unchanged.

        if ($prescriptionId < 1 || $quantitySold < 1) {
            throw new InvalidArgumentException('Prescription ID and quantity must be positive integers.');
        }

        $stmt = $this->connection->prepare('CALL ProcessSale(?, ?)');
        $stmt->bind_param('ii', $prescriptionId, $quantitySold);
        $stmt->execute();
        $stmt->close();
        // explanantion
        // i mean if prescriptionid OR quantitysold is less than 1 then throw an exception
    }

    /* ---------------------------------------------------------- */

}