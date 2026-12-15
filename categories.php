<?php
// categories.php
// The categories screen: add a category, edit one with ?edit=, delete one with ?id=,
// and the table of categories with how many products each one holds.
// Follows section 9 (Create, Update, Delete, Read) and section 7 ($_GET / $_POST) of the handout.
require("config/pdo.php");

$error = "";
$notice = "";
$name = "";
$description = "";

// Delete: the Delete link sends categories.php?id=5 (section 9, delete.php).
if (isset($_GET["id"])) {
    // A category that products still use must not be deleted (the foreign key would refuse it).
    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM products WHERE category_id = ?");
    $stmt->execute([$_GET["id"]]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row["total"] > 0) {
        $error = "This category still has products, so it cannot be deleted.";
    } else {
        $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$_GET["id"]]);
        header("Location: categories.php");
        exit;
    }
}

// Create or Update: both arrive here as POST. With ?edit= it is an update.
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["name"])) {
    $name = trim($_POST["name"]);
    $description = trim($_POST["description"]);

    if ($name == "") {
        $error = "Category name is required.";
    } else {
        // The name column is UNIQUE, so check it before touching the database.
        if (isset($_GET["edit"])) {
            $stmt = $conn->prepare("SELECT id FROM categories WHERE name = ? AND id != ?");
            $stmt->execute([$name, $_GET["edit"]]);
        } else {
            $stmt = $conn->prepare("SELECT id FROM categories WHERE name = ?");
            $stmt->execute([$name]);
        }
        $same_name = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($same_name) {
            $error = "A category with this name already exists.";
        } elseif (isset($_GET["edit"])) {
            $stmt = $conn->prepare("UPDATE categories SET name = ?, description = ? WHERE id = ?");
            $stmt->execute([$name, $description, $_GET["edit"]]);
            header("Location: categories.php");
            exit;
        } else {
            $stmt = $conn->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
            $stmt->execute([$name, $description]);
            header("Location: categories.php");
            exit;
        }
    }
}

// Edit: fill the form with the category we are changing (but not after a failed POST,
// so the values the user just typed stay in the form).
if (isset($_GET["edit"]) && $_SERVER["REQUEST_METHOD"] != "POST") {
    $stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$_GET["edit"]]);
    $category = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($category) {
        $name = $category["name"];
        $description = $category["description"];
    }
}

// Read: every category with the number of products inside it.
$query = "SELECT categories.*, COUNT(products.id) AS product_count
          FROM categories
          LEFT JOIN products ON products.category_id = categories.id
          GROUP BY categories.id
          ORDER BY categories.name";
$stmt = $conn->query($query);
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = "Categories";
$page_desc = "Organize products into categories.";
$active = "categories";

require("includes/header.php");
?>

<section class="panel">
  <form class="toolbar" action="categories.php<?php if (isset($_GET["edit"])) { echo "?edit=" . htmlspecialchars($_GET["edit"]); } ?>" method="post">
    <input class="form-control" type="text" name="name" placeholder="Category name" maxlength="100" value="<?php echo htmlspecialchars($name); ?>">
    <input class="form-control" type="text" name="description" placeholder="Description" maxlength="500" value="<?php echo htmlspecialchars($description); ?>">
    <?php if (isset($_GET["edit"])) { ?>
      <button class="btn btn-primary" type="submit">Save changes</button>
      <a class="btn btn-outline" href="categories.php">Cancel</a>
    <?php } else { ?>
      <button class="btn btn-primary" type="submit">Add category</button>
    <?php } ?>
  </form>

  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>Name</th><th>Description</th><th>Products</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php if (count($categories) == 0) { ?>
          <tr><td colspan="4" class="empty">No records found.</td></tr>
        <?php } ?>
        <?php foreach ($categories as $row) { ?>
          <tr>
            <td><?php echo htmlspecialchars($row["name"]); ?></td>
            <td><?php echo htmlspecialchars($row["description"]); ?></td>
            <td><?php echo htmlspecialchars($row["product_count"]); ?></td>
            <td>
              <div class="actions">
                <a class="btn btn-outline" href="categories.php?edit=<?php echo htmlspecialchars($row["id"]); ?>">Edit</a>
                <a class="btn btn-danger delete-link" href="categories.php?id=<?php echo htmlspecialchars($row["id"]); ?>"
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
