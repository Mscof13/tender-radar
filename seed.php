<?php
if (PHP_SAPI !== "cli") {
    exit("Run this from the terminal");
}

require "db.php";

$buyerIds = $pdo->query("SELECT id FROM buyers")->fetchAll(PDO::FETCH_COLUMN);
$works = ["Road repair", "School renovation", "Street lighting", "Water supply", "IT equipment", "Medical supplies"];

$stmt = $pdo->prepare("INSERT INTO tenders (title, buyer_id, value, deadline) VALUES (?, ?, ?, ?)");

$pdo->beginTransaction();
for ($i = 1; $i <= 10000; $i++) {
    $stmt->execute([
        $works[array_rand($works)] . " #" . $i,
        $buyerIds[array_rand($buyerIds)],
        random_int(100000, 50000000),
        date("Y-m-d", strtotime(random_int(-365, 180) . " days")),
    ]);
}
$pdo->commit();

$pdo->exec("
    INSERT INTO contracts (tender_id, company_id, value)
    SELECT id, FLOOR(1 + RAND() * 5), ROUND(value * (0.8 + RAND() * 0.2), 2)
    FROM tenders
    WHERE deadline < CURDATE()
");

echo "Done\n";