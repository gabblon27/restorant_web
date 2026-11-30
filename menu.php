<?php
require_once "includes/db_connect.php";
$pageTitle = "Our Menu";
$items = $conn->query("SELECT * FROM menu_items ORDER BY category, item_name");
$categoriesResult = $conn->query("SELECT DISTINCT category FROM menu_items ORDER BY category");
$categories = [];
if ($categoriesResult) { while ($row = $categoriesResult->fetch_assoc()) { $categories[] = $row["category"]; } }
include "includes/header.php";
?>
<section class="page-banner menu-banner"><div class="container"><span class="eyebrow light">FRESH FROM OUR KITCHEN</span><h1>Our <em>menu</em></h1><p>Thoughtful plates, fresh ingredients and flavours worth sharing.</p></div></section>
<section class="section"><div class="container">
    <div class="menu-tools"><input id="menuSearch" type="search" placeholder="Search dishes..." aria-label="Search menu"><div class="filter-buttons"><button class="filter-btn active" data-filter="all">All</button><?php foreach ($categories as $category): ?><button class="filter-btn" data-filter="<?= htmlspecialchars(strtolower($category)) ?>"><?= htmlspecialchars($category) ?></button><?php endforeach; ?></div></div>
    <div class="food-grid menu-grid" id="menuGrid">
    <?php if ($items && $items->num_rows): while ($item = $items->fetch_assoc()): ?>
        <article class="food-card menu-item" data-category="<?= htmlspecialchars(strtolower($item["category"])) ?>" data-name="<?= htmlspecialchars(strtolower($item["item_name"])) ?>">
            <img src="<?= htmlspecialchars($item["image"]) ?>" alt="<?= htmlspecialchars($item["item_name"]) ?>" loading="lazy">
            <div class="food-card-body"><span class="food-category"><?= htmlspecialchars($item["category"]) ?></span><h3><?= htmlspecialchars($item["item_name"]) ?></h3><p><?= htmlspecialchars($item["description"]) ?></p><strong><?= number_format((float)$item["price"], 0) ?> RWF</strong></div>
        </article>
    <?php endwhile; else: ?><p>No menu items found. Import database/restaurant_db.sql in phpMyAdmin.</p><?php endif; ?>
    </div><p id="noMenuResults" class="empty-state" hidden>No dishes match your search.</p>
</div></section>
<?php include "includes/footer.php"; ?>
