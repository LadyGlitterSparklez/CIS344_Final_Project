<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Patient History | Pharmacy Portal 2.0</title>
</head>
<body>
    <header>
        <h1>Patient History</h1>
        <nav><a href="index.php">Home</a> | <a href="index.php?action=addPrescription">Add Prescription</a> | <a href="index.php?action=viewPrescription">View Prescriptions</a> | <a href="index.php?action=viewInventory">Inventory</a></nav>
    </header>
    <main>
        <form method="get" action="index.php">
            <input type="hidden" name="action" value="patientHistory">
            <label>Patient ID <input type="number" name="patient_id" min="1" value="<?= htmlspecialchars((string)($_GET['patient_id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required></label>
            <button type="submit">Search</button>
        </form>

        <?php if (isset($history)): ?>
            <h2>Results for Patient ID: <?= htmlspecialchars((string)$patientId, ENT_QUOTES, 'UTF-8') ?></h2>
            <?php if (empty($history)): ?>
                <p>No prescriptions found for this patient.</p>
            <?php else: ?>
                <table border="1" cellpadding="4">
                    <thead>
                        <tr>
                            <th>Prescription ID</th>
                            <th>Medication</th>
                            <th>Dosage</th>
                            <th>Date</th>
                            <th>Instructions</th>
                            <th>Quantity</th>
                            <th>Refills</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($history as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars((string)$row['prescriptionId'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)$row['medicationName'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)$row['dosage'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)$row['prescribedDate'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)$row['dosageInstructions'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)$row['quantity'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)$row['refillCount'], ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        <?php endif; ?>
    </main>
</body>
</html>


<?php 
// References used: https://www.php.net/manual/en/function.htmlspecialchars.php
// Additonal: https://www.youtube.com/watch?v=fRmJftvJqUQ&t=90s
?>
