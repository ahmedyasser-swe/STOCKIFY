<?php
// low_stock.php
// Products whose quantity is at or below their minimum stock level.
// Follows section 8 (SELECT with JOIN) and section 9 (Read table with foreach) of the handout.
require("config/pdo.php");

$query = "SELECT products.*, categories.name AS category_name, suppliers.name AS supplier_name
          FROM products
          JOIN categories ON categories.id = products.category_id
          JOIN suppliers ON suppliers.id = products.supplier_id
          WHERE products.quantity <= products.minimum_stock
          ORDER BY products.quantity ASC";
$stmt = $conn->query($query);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = "Low Stock";
$page_desc = "Products at or below their minimum stock level.";
$active = "low_stock";
$notice = "";
$error = "";

require("includes/header.php");
?>

<section class="panel">
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>Product</th><th>SKU</th><th>Category</th><th>Supplier</th><th>Quantity</th><th>Minimum</th></tr>
      </thead>
      <tbody>
        <?php if (count($products) == 0) { ?>
          <tr><td colspan="6" class="empty">No low-stock products. Everything is above the minimum.</td></tr>
        <?php } ?>
        <?php foreach ($products as $row) { ?>
          <tr>
            <td><?php echo htmlspecialchars($row["name"]); ?></td>
            <td><?php echo htmlspecialchars($row["sku"]); ?></td>
            <td><?php echo htmlspecialchars($row["category_name"]); ?></td>
            <td><?php echo htmlspecialchars($row["supplier_name"]); ?></td>
            <td><span class="badge badge-low"><?php echo htmlspecialchars($row["quantity"]); ?></span></td>
            <td><?php echo htmlspecialchars($row["minimum_stock"]); ?></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</section>

<?php require("includes/footer.php"); ?>
