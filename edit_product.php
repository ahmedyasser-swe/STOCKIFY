<?php
// edit_product.php
// One page with two jobs: opened with ?id= it shows the form filled with the product,
// and when the form is sent with POST it runs the UPDATE.
// Follows section 9 (Update: the updateUser.php example) of the handout.
require("config/pdo.php");

$error = "";
$notice = "";

// The id must come in the URL, otherwise there is nothing to edit.
if (!isset($_GET["id"])) {
    header("Location: products.php");
    exit;
}
$id = $_GET["id"];

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

// No product with that id: back to the list.
if (!$product) {
    header("Location: products.php");
    exit;
}

// The form starts with the values already saved in the database.
$name = $product["name"];
$sku = $product["sku"];
$description = $product["description"];
$category_id = $product["category_id"];
$supplier_id = $product["supplier_id"];
$quantity = $product["quantity"];
$minimum_stock = $product["minimum_stock"];
$unit_price = $product["unit_price"];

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
        // Another product must not already use this sku.
        $stmt = $conn->prepare("SELECT id FROM products WHERE sku = ? AND id != ?");
        $stmt->execute([$sku, $id]);

        if ($stmt->fetch(PDO::FETCH_ASSOC)) {
            $error = "This SKU is already used by another product.";
        } else {
            $query = "UPDATE products
                      SET name = ?, sku = ?, description = ?, category_id = ?, supplier_id = ?,
                          quantity = ?, minimum_stock = ?, unit_price = ?
                      WHERE id = ?";
            $stmt = $conn->prepare($query);
            $stmt->execute([$name, $sku, $description, $category_id, $supplier_id, $quantity, $minimum_stock, $unit_price, $id]);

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

$page_title = "Edit Product";
$page_desc = "Change the details of an existing product.";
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
        <?php foreach ($categories as $category) { ?>
          <option value="<?php echo htmlspecialchars($category["id"]); ?>"
            <?php if ($category["id"] == $category_id) { echo "selected"; } ?>>
            <?php echo htmlspecialchars($category["name"]); ?>
          </option>
        <?php } ?>
      </select>
    </label>
    <label>Supplier
      <select class="form-control" name="supplier_id" required>
        <?php foreach ($suppliers as $supplier) { ?>
          <option value="<?php echo htmlspecialchars($supplier["id"]); ?>"
            <?php if ($supplier["id"] == $supplier_id) { echo "selected"; } ?>>
            <?php echo htmlspecialchars($supplier["name"]); ?>
          </option>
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
      <button class="btn btn-primary" type="submit">Save changes</button>
      <a class="btn btn-outline" href="products.php">Cancel</a>
    </div>
  </form>
</section>

<?php require("includes/footer.php"); ?>
