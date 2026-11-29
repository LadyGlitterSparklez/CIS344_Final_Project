<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
        <title>Medication Inventory | Pharmacy Portal 2.0</title>
    </head>
<body>
    <header><h1>Medication Inventory</h1>
        <nav>
            <a href="index.php">Home</a> 
            | <a href="index.php?action=addPrescription">Add Prescription</a> 
            | <a href="index.php?action=viewPrescription">View Prescriptions</a> 
            | <a href="index.php?action=viewInventory">Inventory</a>
        </nav>
    </header>
    <main>
        <?php 
        if (empty($inventory)): ?>
            <p>No inventory found.</p>
        <?php else: ?>
            <table border="1" cellpadding="4">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Medication Name</th>
                        <th>Dosage</th>
                        <th>Manufacturer</th>
                        <th>Quantity Available</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    foreach ($inventory as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars((string)$item['medicationId'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string)$item['medicationName'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string)$item['dosage'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string)$item['manufacturer'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string)$item['quantityAvailable'], ENT_QUOTES, 'UTF-8') ?></td>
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
