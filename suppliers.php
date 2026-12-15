<?php
// suppliers.php
// The suppliers screen: add a supplier, edit one with ?edit=, delete one with ?id=,
// and the table of suppliers with how many products each one supplies.
// Follows section 9 (Create, Update, Delete, Read) and section 7 ($_GET / $_POST) of the handout.
require("config/pdo.php");

$error = "";
$notice = "";
$name = "";
$email = "";
$phone = "";
$address = "";

// Delete: the Delete link sends suppliers.php?id=5 (section 9, delete.php).
if (isset($_GET["id"])) {
    // A supplier that products still use must not be deleted (the foreign key would refuse it).
    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM products WHERE supplier_id = ?");
    $stmt->execute([$_GET["id"]]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row["total"] > 0) {
        $error = "This supplier still has products, so it cannot be deleted.";
    } else {
        $stmt = $conn->prepare("DELETE FROM suppliers WHERE id = ?");
        $stmt->execute([$_GET["id"]]);
        header("Location: suppliers.php");
        exit;
    }
}

// Create or Update: both arrive here as POST. With ?edit= it is an update.
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["name"])) {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $address = trim($_POST["address"]);

    if ($name == "") {
        $error = "Supplier name is required.";
    } elseif (isset($_GET["edit"])) {
        $stmt = $conn->prepare("UPDATE suppliers SET name = ?, email = ?, phone = ?, address = ? WHERE id = ?");
        $stmt->execute([$name, $email, $phone, $address, $_GET["edit"]]);
        header("Location: suppliers.php");
        exit;
    } else {
        $stmt = $conn->prepare("INSERT INTO suppliers (name, email, phone, address) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone, $address]);
        header("Location: suppliers.php");
        exit;
    }
}

// Edit: fill the form with the supplier we are changing (but not after a failed POST,
// so the values the user just typed stay in the form).
if (isset($_GET["edit"]) && $_SERVER["REQUEST_METHOD"] != "POST") {
    $stmt = $conn->prepare("SELECT * FROM suppliers WHERE id = ?");
    $stmt->execute([$_GET["edit"]]);
    $supplier = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($supplier) {
        $name = $supplier["name"];
        $email = $supplier["email"];
        $phone = $supplier["phone"];
        $address = $supplier["address"];
    }
}

// Read: every supplier with the number of products they supply.
$query = "SELECT suppliers.*, COUNT(products.id) AS product_count
          FROM suppliers
          LEFT JOIN products ON products.supplier_id = suppliers.id
          GROUP BY suppliers.id
          ORDER BY suppliers.name";
$stmt = $conn->query($query);
$suppliers = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = "Suppliers";
$page_desc = "Manage supplier contact information.";
$active = "suppliers";

require("includes/header.php");
?>

<section class="panel">
  <form class="toolbar" action="suppliers.php<?php if (isset($_GET["edit"])) { echo "?edit=" . htmlspecialchars($_GET["edit"]); } ?>" method="post">
    <input class="form-control" type="text" name="name" placeholder="Supplier name" maxlength="150" value="<?php echo htmlspecialchars($name); ?>">
    <input class="form-control" type="email" name="email" placeholder="Email" maxlength="190" value="<?php echo htmlspecialchars($email); ?>">
    <input class="form-control" type="text" name="phone" placeholder="Phone" maxlength="40" value="<?php echo htmlspecialchars($phone); ?>">
    <input class="form-control" type="text" name="address" placeholder="Address" maxlength="255" value="<?php echo htmlspecialchars($address); ?>">
    <?php if (isset($_GET["edit"])) { ?>
      <button class="btn btn-primary" type="submit">Save changes</button>
      <a class="btn btn-outline" href="suppliers.php">Cancel</a>
    <?php } else { ?>
      <button class="btn btn-primary" type="submit">Add supplier</button>
    <?php } ?>
  </form>

  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>Name</th><th>Email</th><th>Phone</th><th>Address</th><th>Products</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php if (count($suppliers) == 0) { ?>
          <tr><td colspan="6" class="empty">No records found.</td></tr>
        <?php } ?>
        <?php foreach ($suppliers as $row) { ?>
          <tr>
            <td><?php echo htmlspecialchars($row["name"]); ?></td>
            <td><?php echo htmlspecialchars($row["email"]); ?></td>
            <td><?php echo htmlspecialchars($row["phone"]); ?></td>
            <td><?php echo htmlspecialchars($row["address"]); ?></td>
            <td><?php echo htmlspecialchars($row["product_count"]); ?></td>
            <td>
              <div class="actions">
                <a class="btn btn-outline" href="suppliers.php?edit=<?php echo htmlspecialchars($row["id"]); ?>">Edit</a>
                <a class="btn btn-danger delete-link" href="suppliers.php?id=<?php echo htmlspecialchars($row["id"]); ?>"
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
