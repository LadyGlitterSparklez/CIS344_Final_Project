<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Low Stock | Pharmacy Portal 2.0</title>
</head>
<body>
    <header>
        <h1>Low Stock Report</h1>
        <nav><a href="index.php">Home</a> | <a href="index.php?action=addPrescription">Add Prescription</a> | <a href="index.php?action=viewPrescription">View Prescriptions</a> | <a href="index.php?action=viewInventory">Inventory</a></nav>
    </header>
    <main>
        <form method="get" action="index.php">
            <input type="hidden" name="action" value="lowStock">
            <label>Threshold <input type="number" name="threshold" min="0" value="<?= htmlspecialchars((string)$threshold, ENT_QUOTES, 'UTF-8') ?>" required></label>
            <button type="submit">Show</button>
        </form>

        <h2>Medications with stock ≤ <?= htmlspecialchars((string)$threshold, ENT_QUOTES, 'UTF-8') ?></h2>
        
        <?php if (empty($lowStock)): ?>
            <p>No medications found below this threshold.</p>
        <?php else: ?>
            <table border="1" cellpadding="4">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Medication</th>
                        <th>Dosage</th>
                        <th>Manufacturer</th>
                        <th>Quantity Available</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lowStock as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars((string)$row['medicationId'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string)$row['medicationName'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string)$row['dosage'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string)$row['manufacturer'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string)$row['quantityAvailable'], ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
</body>
</html>

<?php 
// References used: https://www.php.net/manual/en/function.htmlspecialchars.php
// Additonal: https://www.youtube.com/watch?v=fRmJftvJqUQ&t=90s
?>
