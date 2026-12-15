<?php
// includes/header.php
// The top part of every page: <head>, the sidebar menu and the title bar.
// Loaded with require() by each page. Follows section 6 of the handout.
// Each page sets $page_title, $page_desc, $active, $notice and $error before loading this file.
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?php echo htmlspecialchars($page_title); ?> | STOCKIFY</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app">
  <aside class="sidebar" id="sidebar">
    <a class="brand" href="dashboard.php"><span class="brand-mark">S</span><span>STOCKIFY</span></a>
    <nav>
      <a href="dashboard.php" <?php if ($active == "dashboard") { echo 'class="active"'; } ?>>▦ <span>Dashboard</span></a>
      <a href="products.php" <?php if ($active == "products") { echo 'class="active"'; } ?>>◈ <span>Products</span></a>
      <a href="categories.php" <?php if ($active == "categories") { echo 'class="active"'; } ?>>◇ <span>Categories</span></a>
      <a href="suppliers.php" <?php if ($active == "suppliers") { echo 'class="active"'; } ?>>♧ <span>Suppliers</span></a>
      <a href="stock_management.php" <?php if ($active == "stock_management") { echo 'class="active"'; } ?>>⇄ <span>Stock Management</span></a>
      <a href="low_stock.php" <?php if ($active == "low_stock") { echo 'class="active"'; } ?>>⚠ <span>Low Stock</span></a>
      <a href="reports.php" <?php if ($active == "reports") { echo 'class="active"'; } ?>>▥ <span>Reports &amp; Analytics</span></a>
      <a href="about.php" <?php if ($active == "about") { echo 'class="active"'; } ?>>ⓘ <span>About</span></a>
    </nav>
    <div class="sidebar-foot">Inventory workspace<br><small>Local XAMPP application</small></div>
  </aside>
  <main class="main">
    <header class="topbar">
      <button id="menuToggle" class="menu-toggle" type="button" aria-label="Toggle navigation">☰</button>
      <div><span class="eyebrow">INVENTORY MANAGEMENT</span><h1><?php echo htmlspecialchars($page_title); ?></h1></div>
      <span class="status"><i></i> Local system</span>
    </header>
    <div class="content">
      <p class="page-desc"><?php echo htmlspecialchars($page_desc); ?></p>
      <?php
      if ($notice != "") {
          echo '<div class="notice success">' . htmlspecialchars($notice) . '</div>';
      }
      if ($error != "") {
          echo '<div class="notice error">' . htmlspecialchars($error) . '</div>';
      }
      ?>
