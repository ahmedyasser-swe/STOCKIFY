<?php
// reports.php
// Inventory report: four totals and the value of every product (quantity x unit price).
// Follows section 8 (SELECT with SUM) and section 9 (Read table with foreach) of the handout.
require("config/pdo.php");

$query = "SELECT COUNT(*) AS products,
                 COALESCE(SUM(quantity), 0) AS units,
                 COALESCE(SUM(quantity * unit_price), 0) AS inventory_value,
                 (SELECT COUNT(*) FROM products WHERE quantity <= minimum_stock) AS low_stock
          FROM products";
$stmt = $conn->query($query);
$summary = $stmt->fetch(PDO::FETCH_ASSOC);

$query = "SELECT name, sku, quantity, unit_price, (quantity * unit_price) AS total_value
          FROM products
          ORDER BY total_value DESC";
$stmt = $conn->query($query);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

$cards = array(
    array("label" => "Inventory value", "value" => $summary["inventory_value"] . " EGP"),
    array("label" => "Products", "value" => $summary["products"]),
    array("label" => "Units", "value" => $summary["units"]),
    array("label" => "Low stock", "value" => $summary["low_stock"])
);

$page_title = "Reports & Analytics";
$page_desc = "Inventory value and stock summaries.";
$active = "reports";
$notice = "";
$error = "";

require("includes/header.php");
?>

<section class="stats-grid">
  <?php foreach ($cards as $card) { ?>
    <div class="stat-card">
      <div class="label"><?php echo htmlspecialchars($card["label"]); ?></div>
      <div class="value"><?php echo htmlspecialchars($card["value"]); ?></div>
    </div>
  <?php } ?>
</section>

<section class="panel">
  <h2>Inventory value by product</h2>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>Product</th><th>SKU</th><th>Quantity</th><th>Unit price</th><th>Total value</th></tr>
      </thead>
      <tbody>
        <?php if (count($products) == 0) { ?>
          <tr><td colspan="5" class="empty">No records found.</td></tr>
        <?php } ?>
        <?php foreach ($products as $row) { ?>
          <tr>
            <td><?php echo htmlspecialchars($row["name"]); ?></td>
            <td><?php echo htmlspecialchars($row["sku"]); ?></td>
            <td><?php echo htmlspecialchars($row["quantity"]); ?></td>
            <td><?php echo htmlspecialchars($row["unit_price"]); ?> EGP</td>
            <td><?php echo htmlspecialchars($row["total_value"]); ?> EGP</td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</section>

<?php require("includes/footer.php"); ?>
