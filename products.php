<?php
// products.php
// The products screen: search box, category filter, the product table and the delete link.
// Follows section 9 (Read table with foreach, Delete by ?id=) and section 7 ($_GET) of the handout.
require("config/pdo.php");

$error = "";
$notice = "";

// Delete: the Delete link sends products.php?id=5, exactly like delete.php in section 9.
if (isset($_GET["id"])) {
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$_GET["id"]]);
    header("Location: products.php");
    exit;
}

// Search and filter values come from the URL ($_GET).
$search = "";
if (isset($_GET["search"])) {
    $search = trim($_GET["search"]);
}
$category_id = "";
if (isset($_GET["category_id"])) {
    $category_id = $_GET["category_id"];
}

// Build the query step by step, adding a WHERE part only when it is needed.
$query = "SELECT products.*, categories.name AS category_name, suppliers.name AS supplier_name
          FROM products
          JOIN categories ON categories.id = products.category_id
          JOIN suppliers ON suppliers.id = products.supplier_id
          WHERE 1 = 1";
$values = array();

if ($search != "") {
    $query = $query . " AND (products.name LIKE ? OR products.sku LIKE ?)";
    $values[] = "%" . $search . "%";
    $values[] = "%" . $search . "%";
}
if ($category_id != "") {
    $query = $query . " AND products.category_id = ?";
    $values[] = $category_id;
}
$query = $query . " ORDER BY products.name";

$stmt = $conn->prepare($query);
$stmt->execute($values);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Categories for the filter list.
$stmt = $conn->query("SELECT * FROM categories ORDER BY name");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = "Products";
$page_desc = "Browse, search, add, edit, and remove inventory products.";
$active = "products";

require("includes/header.php");
?>

<section class="panel">
  <form class="toolbar" action="products.php" method="get">
    <input class="form-control" type="text" name="search" placeholder="Search name or SKU..." value="<?php echo htmlspecialchars($search); ?>">
    <select class="form-control" name="category_id">
      <option value="">All categories</option>
      <?php foreach ($categories as $category) { ?>
        <option value="<?php echo htmlspecialchars($category["id"]); ?>" <?php if ($category["id"] == $category_id) { echo "selected"; } ?>><?php echo htmlspecialchars($category["name"]); ?></option>
      <?php } ?>
    </select>
    <button class="btn btn-primary" type="submit">Search</button>
    <a class="btn btn-success" href="add_product.php">+ Add product</a>
  </form>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Product</th><th>SKU</th><th>Category</th><th>Supplier</th>
          <th>Qty</th><th>Price</th><th>Status</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($products) == 0) { ?>
          <tr><td colspan="8" class="empty">No records found.</td></tr>
        <?php } ?>
        <?php foreach ($products as $row) { ?>
          <tr>
            <td><?php echo htmlspecialchars($row["name"]); ?></td>
            <td><?php echo htmlspecialchars($row["sku"]); ?></td>
            <td><?php echo htmlspecialchars($row["category_name"]); ?></td>
            <td><?php echo htmlspecialchars($row["supplier_name"]); ?></td>
            <td><?php echo htmlspecialchars($row["quantity"]); ?></td>
            <td><?php echo htmlspecialchars($row["unit_price"]); ?> EGP</td>
            <td>
              <?php if ($row["quantity"] <= $row["minimum_stock"]) { ?>
                <span class="badge badge-low">Low stock</span>
              <?php } else { ?>
                <span class="badge badge-ok">In stock</span>
              <?php } ?>
            </td>
            <td>
              <div class="actions">
                <a class="btn btn-outline" href="edit_product.php?id=<?php echo htmlspecialchars($row["id"]); ?>">Edit</a>
                <a class="btn btn-danger delete-link" href="products.php?id=<?php echo htmlspecialchars($row["id"]); ?>"
                   data-name="<?php echo htmlspecialchars($row["name"]); ?>">Delete</a>
              </div>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</section>

<?php require("includes/footer.php"); ?>
