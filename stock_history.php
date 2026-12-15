<?php
// stock_history.php
// The full list of stock movements, newest first.
// Follows section 8 (SELECT + fetchAll) and section 9 (Read table with foreach) of the handout.
require("config/pdo.php");

$query = "SELECT stock_movements.*, products.name AS product_name, products.sku
          FROM stock_movements
          JOIN products ON products.id = stock_movements.product_id
          ORDER BY stock_movements.created_at DESC, stock_movements.id DESC
          LIMIT 100";
$stmt = $conn->query($query);
$movements = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = "Stock History";
$page_desc = "Review recorded inventory movements (latest 100).";
$active = "stock_management";
$notice = "";
$error = "";

require("includes/header.php");
?>

<section class="panel">
  <div class="panel-head">
    <h2>All movements</h2>
    <a class="btn btn-outline" href="stock_management.php">Back to stock management</a>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>Product</th><th>SKU</th><th>Type</th><th>Quantity</th><th>Notes</th><th>Date</th></tr>
      </thead>
      <tbody>
        <?php if (count($movements) == 0) { ?>
          <tr><td colspan="6" class="empty">No records found.</td></tr>
        <?php } ?>
        <?php foreach ($movements as $row) { ?>
          <tr>
            <td><?php echo htmlspecialchars($row["product_name"]); ?></td>
            <td><?php echo htmlspecialchars($row["sku"]); ?></td>
            <td>
              <?php if ($row["movement_type"] == "IN") { ?>
                <span class="badge badge-in">IN</span>
              <?php } else { ?>
                <span class="badge badge-out">OUT</span>
              <?php } ?>
            </td>
            <td><?php echo htmlspecialchars($row["quantity"]); ?></td>
            <td><?php echo htmlspecialchars($row["notes"]); ?></td>
            <td><?php echo htmlspecialchars($row["created_at"]); ?></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</section>

<?php require("includes/footer.php"); ?>
