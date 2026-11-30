<?php
require_once "includes/db_connect.php";
$pageTitle = "Home";
$featured = $conn->query("SELECT * FROM menu_items ORDER BY id ASC LIMIT 3");
include "includes/header.php";
?>
<section class="hero">
    <div class="hero-shade"></div>
    <div class="container hero-content">
        <span class="eyebrow light">WELCOME TO SAVANNA TABLE</span>
        <h1>Gather around<br>something <em>delicious.</em></h1>
        <p>Fresh ingredients, thoughtful cooking and a warm Kigali welcome. Your table is waiting.</p>
        <div class="hero-actions"><a class="btn btn-primary" href="menu.php">Explore Our Menu <span>→</span></a><a class="text-link light-link" href="about.php">Discover our story </a></div>
    </div>
    <div class="hero-caption">A LITTLE TASTE OF SOMETHING SPECIAL · KIGALI, RWANDA</div>
</section>
<section class="section intro-section">
    <div class="container intro-grid">
        <div><span class="eyebrow">A PLACE TO COME TOGETHER</span><h2>More than a meal.<br><em>It's a feeling.</em></h2></div>
        <div><p class="lead">At Savanna Table, we bring people together through honest food and genuine hospitality.</p><p>From relaxed lunches to special celebrations, every dish is prepared with care and served with a smile. Come as you are, and stay a little longer.</p><a class="text-link" href="about.php">A little more about us ↗</a></div>
    </div>
</section>
<section class="section menu-preview">
    <div class="container">
        <div class="section-heading"><div><span class="eyebrow">MADE WITH CARE</span><h2>Guest <em>favourites</em></h2></div><a class="text-link" href="menu.php">View full menu </a></div>
        <div class="food-grid">
        <?php if ($featured && $featured->num_rows): while ($item = $featured->fetch_assoc()): ?>
            <article class="food-card">
                <img src="<?= htmlspecialchars($item["image"]) ?>" alt="<?= htmlspecialchars($item["item_name"]) ?>">
                <div class="food-card-body"><span class="food-category"><?= htmlspecialchars($item["category"]) ?></span><h3><?= htmlspecialchars($item["item_name"]) ?></h3><p><?= htmlspecialchars($item["description"]) ?></p><strong><?= number_format((float)$item["price"], 0) ?> RWF</strong></div>
            </article>
        <?php endwhile; else: ?><p>No featured meals yet. Add menu items using the SQL file.</p><?php endif; ?>
        </div>
    </div>
</section>
<section class="reservation-strip"><div class="container strip-inner"><div><span class="eyebrow light">YOUR SEAT IS WAITING</span><h2>Make time for <em>good food.</em></h2></div><a class="btn btn-light" href="reservation.php">Reserve a Table →</a></div></section>
<?php include "includes/footer.php"; ?>
