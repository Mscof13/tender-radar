<?php
$title = "Tenders";
require "header.php";
require "db.php";

$id = (int) ($_GET["id"] ?? 0);

// The tender and its buyer
$stmt = $pdo->prepare("
    SELECT tenders.title, buyers.name AS buyer, buyers.city, tenders.value, tenders.deadline
    FROM tenders
    JOIN buyers ON tenders.buyer_id = buyers.id
    WHERE tenders.id = ?
");
$stmt->execute([$id]);
$tender = $stmt->fetch();

if (!$tender) {
    http_response_code(404);
    exit("Tender not found");
}

// The winner, if there is one
$stmt = $pdo->prepare("
    SELECT companies.id, companies.name, contracts.value
    FROM contracts
    JOIN companies ON contracts.company_id = companies.id
    WHERE contracts.tender_id = ?
");
$stmt->execute([$id]);
$winner = $stmt->fetch();
?>

<h1><?= htmlspecialchars($tender["title"]) ?></h1>
<p>Buyer: <?= htmlspecialchars($tender["buyer"]) ?></p>
<p>City: <?= htmlspecialchars($tender["city"]) ?></p>
<p>Value: <?= number_format($tender["value"], 2, ",", ".") ?> RSD</p>
<p>Deadline: <?= date("d.m.Y.", strtotime($tender["deadline"])) ?></p>

<?php if ($winner): ?>
  <p>
    Won by:
    <a href="company.php?id=<?= $winner["id"] ?>"><?= htmlspecialchars($winner["name"]) ?></a>
    for <?= number_format($winner["value"], 2, ",", ".") ?> RSD
  </p>
<?php else: ?>
  <p>No winner yet.</p>
<?php endif; ?>

<p><a href="index.php">Back to all tenders</a></p>
<?php require "footer.php"; ?>