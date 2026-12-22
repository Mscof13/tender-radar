<?php
require "db.php";

$stmt = $pdo->prepare("
    SELECT tenders.title, buyers.name AS buyer, buyers.city, tenders.value, tenders.deadline
    FROM tenders
    JOIN buyers ON tenders.buyer_id = buyers.id
    WHERE tenders.id = ? WHERE tenders.title LIKE ?
");

$stmt->execute([$_GET["id"] ?? 0]);
$tender = $stmt->fetch();

if (!$tender) {
    http_response_code(404);
    exit("Tender not found");
}
?>

<h1><?= htmlspecialchars($tender["title"]) ?></h1>
<p>Buyer: <?= htmlspecialchars($tender["buyer"]) ?></p>
<p>City: <?= htmlspecialchars($tender["city"]) ?></p>
<p>Value: <?= htmlspecialchars($tender["value"]) ?></p>
<p>Deadline: <?= htmlspecialchars($tender["deadline"]) ?></p>
<p><a href="index.php">Back to all tenders</a></p>