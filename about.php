<?php
// about.php
// A static information page. No database work, so no connection file is loaded here.
// Shows PHP mixed with HTML, as in section 2 of the handout.
$page_title = "About STOCKIFY";
$page_desc = "Project description and technologies.";
$active = "about";
$notice = "";
$error = "";

require("includes/header.php");
?>

<section class="panel about">
  <h2>Project Description</h2>
  <p>STOCKIFY is a local inventory management application for tracking products, categories, suppliers, stock movements, low-stock items, and inventory value.</p>

  <h2>Technologies Used</h2>
  <p>HTML5, CSS3, Bootstrap 5, PHP, PDO, MySQL/MariaDB, and XAMPP.</p>

  <h2>How the project works</h2>
  <p>Each screen is one PHP file. A form sends its data to the same page with POST, the page validates it, runs the query with a prepared statement, and then sends the browser back to the list with header("Location: ..."). Lists are drawn with foreach and every value is printed with htmlspecialchars.</p>

  <h2>Project Information</h2>
  <p>University project demonstrating relational database design, CRUD operations, validation, and secure coding practices.</p>

  <h2>Team Members</h2>
  <p>Edit this section and add your team members' names.</p>
</section>

<?php require("includes/footer.php"); ?>
