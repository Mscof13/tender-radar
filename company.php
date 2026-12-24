<?php
$title = "Tenders";
require "header.php";
require "db.php";

$id = (int) ($_GET["id"] ?? 0);

$stmt = $pdo->prepare("SELECT name, city FROM companies WHERE id = ?");
$stmt->execute([$id]);
$company = $stmt->fetch();

if (!$company) {
    http_response_code(404);
    exit("Company not found");
}

// How many tenders the company won, and their total value
$stmt = $pdo->prepare("
    SELECT COUNT(*) AS wins, COALESCE(SUM(value), 0) AS total
    FROM contracts
    WHERE company_id = ?
");
$stmt->execute([$id]);
$stats = $stmt->fetch();

// The buyers this company works with most often
$stmt = $pdo->prepare("
    SELECT buyers.name, COUNT(*) AS wins
    FROM contracts
    JOIN tenders ON contracts.tender_id = tenders.id
    JOIN buyers ON tenders.buyer_id = buyers.id
    WHERE contracts.company_id = ?
    GROUP BY buyers.id, buyers.name
    ORDER BY wins DESC
    LIMIT 5
");
$stmt->execute([$id]);
$topBuyers = $stmt->fetchAll();
?>

<h1><?= htmlspecialchars($company["name"]) ?></h1>
<p>City: <?= htmlspecialchars($company["city"]) ?></p>
<p>Tenders won: <?= $stats["wins"] ?></p>
<p>Total value: <?= number_format($stats["total"], 2, ",", ".") ?> RSD</p>

<h2>Most frequent buyers</h2>
<ul>
  <?php foreach ($topBuyers as $buyer): ?>
    <li><?= htmlspecialchars($buyer["name"]) ?>: <?= $buyer["wins"] ?> contracts</li>
  <?php endforeach; ?>
</ul>
<p><a href="index.php">Back to all tenders</a></p>
<?php require "footer.php"; ?>