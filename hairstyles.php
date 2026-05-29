<?php $pageTitle = 'Hairstyles | MARANGA BARBERSHOP'; include 'includes/header.php';
$styles = $conn->query("SELECT * FROM hairstyles ORDER BY created_at DESC");
?>

<section class="page-hero hairstyles-hero">
    <div class="container">
        <h1>Discover cuts for every look</h1>
        <p>Browse styles for fade cuts, locs, braids, afro textures and modern barbering.</p>
    </div>
</section>

<section class="container filter-actions">
    <div class="search-box">
        <input id="searchInput" type="search" placeholder="Search hairstyles..." aria-label="Search hairstyles">
    </div>
    <div class="filter-buttons">
        <button class="filter-btn active" data-filter="all">All</button>
        <button class="filter-btn" data-filter="Fade cuts">Fade cuts</button>
        <button class="filter-btn" data-filter="Dreadlocks">Dreadlocks</button>
        <button class="filter-btn" data-filter="Cornrows">Cornrows</button>
        <button class="filter-btn" data-filter="Afro styles">Afro styles</button>
        <button class="filter-btn" data-filter="Braids">Braids</button>
        <button class="filter-btn" data-filter="Kids haircuts">Kids haircuts</button>
    </div>
</section>

<section class="gallery-grid container" id="galleryGrid">
    <?php while ($style = $styles->fetch_assoc()): ?>
        <article class="gallery-card" data-category="<?php echo htmlspecialchars($style['category']); ?>">
            <img src="<?php echo htmlspecialchars($style['image']); ?>" alt="<?php echo htmlspecialchars($style['name']); ?>">
            <div class="gallery-card-body">
                <h3><?php echo htmlspecialchars($style['name']); ?></h3>
                <span class="tag"><?php echo htmlspecialchars($style['category']); ?></span>
                <p><?php echo htmlspecialchars($style['description']); ?></p>
                <span class="price">KSH <?php echo number_format($style['price']); ?></span>
            </div>
        </article>
    <?php endwhile; ?>
</section>

<?php include 'includes/footer.php'; ?>
