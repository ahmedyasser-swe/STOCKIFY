<?php
// dashboard.php
// The home screen: six counters at the top and the last eight stock movements.
// Follows section 8 (SELECT with PDO) and section 9 (Read: foreach over the rows) of the handout.
require("config/pdo.php");

// One query with small sub-queries to get every counter.
$query = "SELECT
            (SELECT COUNT(*) FROM products) AS products,
            (SELECT COUNT(*) FROM categories) AS categories,
            (SELECT COUNT(*) FROM suppliers) AS suppliers,
            (SELECT COALESCE(SUM(quantity), 0) FROM products) AS units,
            (SELECT COUNT(*) FROM products WHERE quantity <= minimum_stock) AS low_stock,
            (SELECT COALESCE(SUM(quantity * unit_price), 0) FROM products) AS value";
$stmt = $conn->query($query);
$stats = $stmt->fetch(PDO::FETCH_ASSOC);

// The latest movements, joined with the product name.
$query = "SELECT stock_movements.*, products.name AS product_name
          FROM stock_movements
          JOIN products ON products.id = stock_movements.product_id
          ORDER BY stock_movements.created_at DESC, stock_movements.id DESC
          LIMIT 8";
$stmt = $conn->query($query);
$recent = $stmt->fetchAll(PDO::FETCH_ASSOC);

// The six cards, written as an array so one foreach can draw them all.
$cards = array(
    array("label" => "Products", "value" => $stats["products"]),
    array("label" => "Categories", "value" => $stats["categories"]),
    array("label" => "Suppliers", "value" => $stats["suppliers"]),
    array("label" => "Units in stock", "value" => $stats["units"]),
    array("label" => "Low-stock items", "value" => $stats["low_stock"]),
    array("label" => "Inventory value", "value" => $stats["value"] . " EGP")
);

$page_title = "Dashboard";
$page_desc = "Overview of inventory performance and recent activity.";
$active = "dashboard";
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
  <div class="panel-head">
    <h2>Recent stock movements</h2>
    <a class="btn btn-outline" href="stock_history.php">View history</a>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>Product</th><th>Type</th><th>Quantity</th><th>Date</th></tr>
      </thead>
      <tbody>
        <?php if (count($recent) == 0) { ?>
          <tr><td colspan="4" class="empty">No records found.</td></tr>
        <?php } ?>
        <?php foreach ($recent as $row) { ?>
          <tr>
            <td><?php echo htmlspecialchars($row["product_name"]); ?></td>
            <td>
              <?php if ($row["movement_type"] == "IN") { ?>
                <span class="badge badge-in">IN</span>
              <?php } else { ?>
                <span class="badge badge-out">OUT</span>
              <?php } ?>
            </td>
            <td><?php echo htmlspecialchars($row["quantity"]); ?></td>
            <td><?php echo htmlspecialchars($row["created_at"]); ?></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</section>

<?php require("includes/footer.php"); ?>
