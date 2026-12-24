<?php
require "db.php";

$search = $_GET["q"] ?? "";
$status = $_GET["status"] ?? "";

$page = max(1, (int) ($_GET["page"] ?? 1));
$perPage = 20;
$offset = ($page - 1) * $perPage;

$totalPages = max(1, (int) ceil($total / $perPage));


$sql = "
    SELECT tenders.id, tenders.title, buyers.name AS buyer, buyers.city, tenders.value, tenders.deadline
    FROM tenders
    JOIN buyers ON tenders.buyer_id = buyers.id
    WHERE (tenders.title LIKE ? OR buyers.city LIKE ? OR buyers.name LIKE ?)
";

if ($status === "active") {
    $sql .= " AND tenders.deadline >= CURDATE()";
}

if ($status === "expired") {
  $sql .= " AND tenders.deadline < CURDATE()";
}

$sql .= " ORDER BY tenders.deadline, tenders.id LIMIT $perPage OFFSET $offset";

$term = "%" . $search . "%";
$stmt = $pdo->prepare($sql);
$stmt->execute([$term, $term, $term]);
$tenders = $stmt->fetchAll();
?>

<form method="get">
  <input name="q" placeholder="Search" value="<?= htmlspecialchars($_GET["q"] ?? "") ?>">
  <select name="status">
  <option value="">All</option>
  <option value="active" <?= $status === "active" ? "selected" : "" ?>>Active</option>
  <option value="expired" <?= $status === "expired" ? "selected" : "" ?>>Expired</option>
</select>
  <button>Search</button>
</form>

<table border="1">
  <tr>
    <th>Title</th>
    <th>Buyer</th>
    <th>City</th>
    <th>Value</th>
    <th>Deadline</th>
  </tr>

  <?php foreach ($tenders as $tender): ?>
    <tr>
      <td>
        <a href="tender.php?id=<?= $tender["id"] ?>">
          <?= htmlspecialchars($tender["title"]) ?>
        </a>
      </td>
      <td><?= htmlspecialchars($tender["buyer"]) ?></td>
      <td><?= htmlspecialchars($tender["city"]) ?></td>
      <td><?= htmlspecialchars($tender["value"]) ?></td>
      <td><?= htmlspecialchars($tender["deadline"]) ?></td>
    </tr>
  <?php endforeach; ?>
</table>
<?php if ($page > 1): ?>
  <a href="?<?= htmlspecialchars(http_build_query(["q" => $search, "status" => $status, "page" => $page - 1])) ?>">Previous</a>
<?php endif; ?>

Page <?= $page ?> of <?= $totalPages ?> (<?= $total ?> tenders)

<?php if ($page < $totalPages): ?>
  <a href="?<?= htmlspecialchars(http_build_query(["q" => $search, "status" => $status, "page" => $page + 1])) ?>">Next</a>
<?php endif; ?>