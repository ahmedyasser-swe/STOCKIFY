<?php
// stock_management.php
// The stock screen: a form that records a stock IN or OUT movement, and the last ten movements.
// Recording a movement updates products.quantity and adds a row to stock_movements.
// Follows section 9 (form + INSERT + header("Location")) and section 8 (SELECT) of the handout.
require("config/pdo.php");

$error = "";
$notice = "";
$product_id = "";
$movement_type = "IN";
$quantity = "";
$notes = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["product_id"])) {
    $product_id = $_POST["product_id"];
    $movement_type = $_POST["movement_type"];
    $quantity = trim($_POST["quantity"]);
    $notes = trim($_POST["notes"]);

    if ($product_id == "" || $quantity == "" || $quantity < 1) {
        $error = "Choose a product and enter a quantity of 1 or more.";
    } elseif ($movement_type != "IN" && $movement_type != "OUT") {
        $error = "Choose stock in or stock out.";
    } else {
        // Read the product first: we need its current quantity.
        $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$product) {
            $error = "That product does not exist.";
        } elseif ($movement_type == "OUT" && $quantity > $product["quantity"]) {
            $error = "Not enough stock. Available quantity: " . $product["quantity"];
        } else {
            // 1) change the quantity of the product
            if ($movement_type == "IN") {
                $stmt = $conn->prepare("UPDATE products SET quantity = quantity + ? WHERE id = ?");
            } else {
                $stmt = $conn->prepare("UPDATE products SET quantity = quantity - ? WHERE id = ?");
            }
            $stmt->execute([$quantity, $product_id]);

            // 2) save the movement in the history table
            $stmt = $conn->prepare("INSERT INTO stock_movements (product_id, movement_type, quantity, notes) VALUES (?, ?, ?, ?)");
            $stmt->execute([$product_id, $movement_type, $quantity, $notes]);

            header("Location: stock_management.php");
            exit;
        }
    }
}

// The product drop-down list.
$stmt = $conn->query("SELECT * FROM products ORDER BY name");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// The last ten movements.
$query = "SELECT stock_movements.*, products.name AS product_name
          FROM stock_movements
          JOIN products ON products.id = stock_movements.product_id
          ORDER BY stock_movements.created_at DESC, stock_movements.id DESC
          LIMIT 10";
$stmt = $conn->query($query);
$movements = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = "Stock Management";
$page_desc = "Record stock-in and stock-out movements.";
$active = "stock_management";

require("includes/header.php");
?>

<section class="panel">
  <h2>Record stock movement</h2>
  <form class="form-grid" action="" method="post">
    <label>Product
      <select class="form-control" name="product_id" id="product_id" required>
        <option value="">Choose product</option>
        <?php foreach ($products as $product) { ?>
          <option value="<?php echo htmlspecialchars($product["id"]); ?>" data-quantity="<?php echo htmlspecialchars($product["quantity"]); ?>">
            <?php echo htmlspecialchars($product["name"]); ?> (<?php echo htmlspecialchars($product["quantity"]); ?> available)
          </option>
        <?php } ?>
      </select>
    </label>
    <p id="available" class="hint"></p>
    <label>Movement type
      <select class="form-control" name="movement_type">
        <option value="IN">Stock In</option>
        <option value="OUT">Stock Out</option>
      </select>
    </label>
    <label>Quantity
      <input class="form-control" type="number" name="quantity" min="1" step="1" value="<?php echo htmlspecialchars($quantity); ?>" required>
    </label>
    <label>Notes
      <input class="form-control" type="text" name="notes" maxlength="500" value="<?php echo htmlspecialchars($notes); ?>">
    </label>
    <div class="form-actions">
      <button class="btn btn-primary" type="submit">Save movement</button>
    </div>
  </form>
</section>

<section class="panel">
  <div class="panel-head">
    <h2>Recent movements</h2>
    <a class="btn btn-outline" href="stock_history.php">Full history</a>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>Product</th><th>Type</th><th>Quantity</th><th>Notes</th><th>Date</th></tr>
      </thead>
      <tbody>
        <?php if (count($movements) == 0) { ?>
          <tr><td colspan="5" class="empty">No records found.</td></tr>
        <?php } ?>
        <?php foreach ($movements as $row) { ?>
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
            <td><?php echo htmlspecialchars($row["notes"]); ?></td>
            <td><?php echo htmlspecialchars($row["created_at"]); ?></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</section>

<?php require("includes/footer.php"); ?>
