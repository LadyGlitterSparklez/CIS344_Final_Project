<?php
/**
 * CIS 344 — Pharmacy Portal 2.0 (STUDENT STARTER)
 * Controller / routing layer. Complete the marked TODO actions.
 * The original project's templates are NOT included in these two PHP files.
 * Keep or create the referenced templates as part of your implementation.
 */
require_once __DIR__ . '/PharmacyDatabase.php';

class PharmacyPortal
{
    private PharmacyDatabase $db;

    public function __construct()
    {
        $this->db = new PharmacyDatabase();
    }

    public function handleRequest(): void
    {
        $action = $_GET['action'] ?? 'home';
        try {
            switch ($action) {
                case 'addPrescription':
                    $this->addPrescription();
                    break;
                case 'viewPrescription':
                    $this->viewPrescriptions();
                    break;
                case 'viewInventory':
                    $this->viewInventory();
                    break;
                case 'addUser':
                    $this->addUser();
                    break;
                case 'patientHistory':
                    $this->patientHistory();
                    break;
                case 'lowStock':
                    $this->lowStock();
                    break;
                case 'processSale':
                    $this->processSale();
                    break;
                default:
                    $this->home();
            }
        } catch (Throwable $error) {
            // Starter-only error handler. Students should avoid displaying
            // sensitive DB details in production and implement user-friendly errors.
            http_response_code(500);
            error_log($error->getMessage());
            echo 'Unable to complete the request. Check the application log.';
        }
    }

    /** WORKING EXAMPLE: include the homepage template. */
    private function home(): void
    {
        include __DIR__ . '/templates/home.php';
    }

    /** WORKING EXAMPLE: call a DB method and pass rows to a template. */
    private function viewPrescriptions(): void
    {
        $prescriptions = $this->db->getAllPrescriptions();
        include __DIR__ . '/templates/viewPrescription.php';
    }

    /** PARTIAL EXAMPLE: validation + routing provided; DB insert is student work. */
    private function addPrescription(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            include __DIR__ . '/templates/addPrescription.php';
            return;
        }

        $patientUserName = trim((string) ($_POST['patient_username'] ?? ''));
        $medicationId = filter_var($_POST['medication_id'] ?? null, FILTER_VALIDATE_INT);
        $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);
        $instructions = trim((string) ($_POST['dosage_instructions'] ?? ''));

        if ($patientUserName === '' || $medicationId === false || $medicationId < 1
            || $quantity === false || $quantity < 1) {
            http_response_code(400);
            echo 'Provide a patient username, valid medication ID, and positive quantity.';
            return;
        }

        // TODO: Complete PharmacyDatabase::addPrescription() so this works.
        try {
            $this->db->addPrescription($patientUserName, $medicationId, $instructions, $quantity);
            header('Location: index.php?action=viewPrescription');
            exit;
        } catch (Throwable $e) {
            http_response_code(400);
            echo '<h1>Error</h1>';
            echo '<p>' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>';
            echo '<a href="index.php?action=addPrescription">Go Back</a>';
        }
    }

    
    
    
    /* ---------------------------------------[MY WORK]-----------------------------------------*/
    
    
    
    /** STUDENT TASK: finish each route and create the corresponding template. */
    private function viewInventory(): void
    {
        // TODO: Call medicationInventory() and display inventory rows.

        $inventory = $this->db->medicationInventory();
        include __DIR__ . '/templates/viewInventory.php';
    }

    
    
    
    private function addUser(): void
    {
        // TODO: Handle GET form + POST validation + addUser() + redirect.
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            include __DIR__ . '/templates/addUser.php';
            return;
        }

        $userName = trim((string) ($_POST['user_name'] ?? ''));
        $contactInfo = trim((string) ($_POST['contact_info'] ?? ''));
        $userType = trim((string) ($_POST['user_type'] ?? ''));

        if ($userName === '' || !in_array($userType, ['patient', 'pharmacist'], true)) {
            http_response_code(400);
            echo 'Please provide a username and accepted role.';
            return;
        }

        try {
            $this->db->addUser($userName, $contactInfo, $userType);
            header('Location: index.php');
            exit;
        } catch (Throwable $e) {
            http_response_code(400);
            echo '<h1>Error</h1>';
            echo '<p>' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>';
            echo '<a href="index.php?action=addUser">Go Back</a>';
        }
    }

    
    
    
    private function patientHistory(): void
    {
        // TODO: Validate patient ID, call getPatientPrescriptionHistory(), display results.
        
        $patientId = filter_var($_GET['patient_id'] ?? null, FILTER_VALIDATE_INT);

        if ($patientId === false || $patientId < 1) {
            include __DIR__ . '/templates/patientHistory.php';
            return;
        }

        $history = $this->db->getPatientPrescriptionHistory($patientId);
        include __DIR__ . '/templates/patientHistory.php';
    }

    
    
    
    private function lowStock(): void
    {
        // TODO: Validate threshold, call getLowStockMedications(), display results.
        
        $threshold = filter_var($_GET['threshold'] ?? null, FILTER_VALIDATE_INT);

        if ($threshold === false || $threshold < 0) {
            $threshold = 10; 
        }

        $lowStock = $this->db->getLowStockMedications($threshold);
        include __DIR__ . '/templates/lowStock.php';
    }

    // Additional help: https://www.w3schools.com/php/func_filter_var.asp
    // reference: https://www.php.net/manual/en/filter.examples.validation.php 

    
    
    
    private function processSale(): void
    {
        // TODO: Handle GET form + POST validation; call processSale().
        // TODO: Show success/failure and demonstrate insufficient-stock rollback.
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            include __DIR__ . '/templates/processSale.php';
            return;
        }

        $prescriptionId = filter_var($_POST['prescription_id'] ?? null, FILTER_VALIDATE_INT);
        $quantitySold = filter_var($_POST['quantity_sold'] ?? null, FILTER_VALIDATE_INT);

        if ($prescriptionId === false || $prescriptionId < 1
            || $quantitySold === false || $quantitySold < 1) {
            http_response_code(400);
            echo 'Please provide a valid prescription ID and a realistic quantity.';
            return;
        }

        try {
            $this->db->processSale($prescriptionId, $quantitySold);
            $message = 'The Sale Has Been Recorded';
        } catch (Throwable $e) {
            $message = 'Sale failed: ' . $e->getMessage();
        }

        include __DIR__ . '/templates/processSale.php';
    }

}

$portal = new PharmacyPortal();
$portal->handleRequest();