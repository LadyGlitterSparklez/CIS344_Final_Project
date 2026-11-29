<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Process Sale | Pharmacy Portal 2.0</title>
</head>
<body>
    <header>
        <h1>Process Sale</h1>
        <nav><a href="index.php">Home</a> | <a href="index.php?action=addPrescription">Add Prescription</a> | <a href="index.php?action=viewPrescription">View Prescriptions</a> | <a href="index.php?action=viewInventory">Inventory</a></nav>
    </header>
    <main>
        <?php if (!empty($message)): ?>
            <div style="padding: 7px; margin-bottom: 15px; border: 2px solid <?= strpos($message, 'failed') !== false ? 'black' : 'black' ?>; color: <?= strpos($message, 'failed') !== false ? 'black' : 'black' ?>;">
                <strong><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></strong>
            </div>
        <?php endif; ?>

        <form method="post" action="index.php?action=processSale">
            <label>Prescription ID <input type="number" name="prescription_id" min="1" required></label>
            <p></p>
            <label>Quantity sold <input type="number" name="quantity_sold" min="1" required></label>
            <p></p>
            <button type="submit">Process Sale</button>
        </form>
    </main>
</body>
</html>