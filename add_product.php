<?php
// add_product.php
// The "add product" form. It posts to itself, validates, inserts, then goes back to products.php.
// Follows section 9 (Create: form + INSERT + header("Location")) of the handout.
require("config/pdo.php");

$error = "";
$notice = "";

// Empty values so the form stays filled in when something is wrong.
$name = "";
$sku = "";
$description = "";
$category_id = "";
$supplier_id = "";
$quantity = "";
$minimum_stock = "";
$unit_price = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["name"])) {
    $name = trim($_POST["name"]);
    $sku = trim($_POST["sku"]);
    $description = trim($_POST["description"]);
    $category_id = $_POST["category_id"];
    $supplier_id = $_POST["supplier_id"];
    $quantity = $_POST["quantity"];
    $minimum_stock = $_POST["minimum_stock"];
    $unit_price = $_POST["unit_price"];

    if ($name == "" || $sku == "" || $category_id == "" || $supplier_id == "" ||
        $quantity == "" || $minimum_stock == "" || $unit_price == "") {
        $error = "Please fill in all the required fields.";
    } else {
        // The sku column is UNIQUE, so check it first to avoid a database error.
        $stmt = $conn->prepare("SELECT id FROM products WHERE sku = ?");
        $stmt->execute([$sku]);

        if ($stmt->fetch(PDO::FETCH_ASSOC)) {
            $error = "This SKU is already used by another product.";
        } else {
            $query = "INSERT INTO products (name, sku, description, category_id, supplier_id, quantity, minimum_stock, unit_price)
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->execute([$name, $sku, $description, $category_id, $supplier_id, $quantity, $minimum_stock, $unit_price]);

            header("Location: products.php");
            exit;
        }
    }
}

// The two drop-down lists.
$stmt = $conn->query("SELECT * FROM categories ORDER BY name");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $conn->query("SELECT * FROM suppliers ORDER BY name");
$suppliers = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = "Add Product";
$page_desc = "Create a new product for the inventory.";
$active = "products";

require("includes/header.php");
?>

<section class="panel">
  <form class="form-grid" action="" method="post">
    <label>Product name
      <input class="form-control" type="text" name="name" maxlength="150" value="<?php echo htmlspecialchars($name); ?>" required>
    </label>
    <label>SKU
      <input class="form-control" type="text" name="sku" maxlength="80" value="<?php echo htmlspecialchars($sku); ?>" required>
    </label>
    <label>Category
      <select class="form-control" name="category_id" required>
        <option value="">Choose category</option>
        <?php foreach ($categories as $category) { ?>
          <option value="<?php echo htmlspecialchars($category["id"]); ?>"><?php echo htmlspecialchars($category["name"]); ?></option>
        <?php } ?>
      </select>
    </label>
    <label>Supplier
      <select class="form-control" name="supplier_id" required>
        <option value="">Choose supplier</option>
        <?php foreach ($suppliers as $supplier) { ?>
          <option value="<?php echo htmlspecialchars($supplier["id"]); ?>"><?php echo htmlspecialchars($supplier["name"]); ?></option>
        <?php } ?>
      </select>
    </label>
    <label>Quantity
      <input class="form-control" type="number" name="quantity" id="quantity" min="0" step="1" value="<?php echo htmlspecialchars($quantity); ?>" required>
    </label>
    <label>Minimum stock
      <input class="form-control" type="number" name="minimum_stock" min="0" step="1" value="<?php echo htmlspecialchars($minimum_stock); ?>" required>
    </label>
    <label>Unit price
      <input class="form-control" type="number" name="unit_price" id="unit_price" min="0" step="0.01" value="<?php echo htmlspecialchars($unit_price); ?>" required>
    </label>
    <label class="full">Description
      <textarea class="form-control" name="description" rows="3" maxlength="1000"><?php echo htmlspecialchars($description); ?></textarea>
    </label>
    <p id="liveTotal" class="hint"></p>
    <div class="form-actions">
      <button class="btn btn-primary" type="submit">Save product</button>
      <a class="btn btn-outline" href="products.php">Cancel</a>
    </div>
  </form>
</section>

<?php require("includes/footer.php"); ?>
