<?php 
require_once __DIR__ . '/includes/db.php'; 
require_once __DIR__ . '/includes/auth.php'; 

// Global XSS escaping helper function
if (!function_exists('e')) {
    function e($text) {
        return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
    }
}

// Master list of synchronized locations
$locations = ['Muwasco', 'Mumbi', 'Katiba', 'Mukuyu', 'Town', 'Mwangaza', 'Catho', 'VM', 'Wanjoya'];

// Database fetches
$verified = $pdo->query("SELECT p.*, (SELECT image_path FROM property_images pi WHERE pi.property_id = p.id LIMIT 1) AS image FROM properties p WHERE p.verification_status='Verified' AND p.availability='Vacant' ORDER BY p.created_at DESC LIMIT 6")->fetchAll(); 
$nearby = $pdo->query("SELECT p.*, (SELECT image_path FROM property_images pi WHERE pi.property_id = p.id LIMIT 1) AS image FROM properties p WHERE p.availability='Vacant' ORDER BY p.distance ASC LIMIT 4")->fetchAll(); 

function priceTag($p) { 
    return 'KSh ' . number_format($p['monthly_rent']); 
} 
?> 
<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>EasyFind — Student Accommodation for MUT</title> 
    <link rel="stylesheet" href="assets/css/style.css"> 
</head> 
<body> 
<?php include 'includes/navbar.php'; ?> 

<section class="hero"> 
    <div class="container"> 
        <h1>Find your ideal student accommodation near MUT.</h1> 
        <p>Verified. Affordable. Reliable. Search, compare and reserve hostels before you arrive at Murang'a University of Technology.</p> 
        
        <form class="search-bar" action="student/search.php" method="get"> 
            <select name="room_type"> 
                <option value="">Room Type</option> 
                <option>Single Room</option> 
                <option>Bedsitter</option> 
                <option>One Bedroom</option> 
                <option>Two Bedroom</option> 
            </select> 
            
            <select name="location"> 
                <option value="">Location</option> 
                <?php foreach ($locations as $loc): ?>
                    <option><?= e($loc) ?></option>
                <?php endforeach; ?>
            </select> 
            
            <input type="number" name="max_rent" placeholder="Max rent (KSh)"> 
            
            <label class="checkbox-group" style="color:#263238;background:#fff;border-radius:6px;padding:0 10px;"> 
                <input type="checkbox" name="verified_only" value="1"> Verified only 
            </label> 
            
            <button class="btn btn-primary" type="submit">Search</button> 
        </form> 
    </div> 
</section> 

<section class="section"> 
    <div class="container"> 
        <div class="section-head"> 
            <h2>Verified Listings</h2> 
            <a href="student/search.php?verified_only=1">View all &rarr;</a> 
        </div> 
        <div class="grid"> 
            <?php foreach ($verified as $p): ?> 
                <div class="card"> 
                    <div class="card-img" style="background-image:url('<?= e($p['image'] ?: 'assets/images/placeholder.jpg') ?>');"> 
                        <span class="badge badge-verified badge-position">✓ Verified</span> 
                    </div> 
                    <div class="card-body"> 
                        <h3><?= e($p['title']) ?></h3> 
                        <div class="meta"><?= e($p['room_type']) ?> &middot; <?= e($p['location']) ?> &middot; <?= e($p['distance']) ?> KM from MUT</div> 
                        <div class="price"><?= priceTag($p) ?>/mo</div> 
                        <a href="student/property.php?id=<?= (int)$p['id'] ?>" class="btn btn-outline btn-sm" style="margin-top:10px;">View Details</a> 
                    </div> 
                </div> 
            <?php endforeach; ?> 
            <?php if (!$verified): ?><p class="text-muted">No verified listings yet — check back soon.</p><?php endif; ?> 
        </div> 
    </div> 
</section> 

<section class="section" style="background:var(--green-100);"> 
    <div class="container"> 
        <div class="section-head"><h2>Nearby Houses</h2></div> 
        <div class="grid"> 
            <?php foreach ($nearby as $p): ?> 
                <div class="card"> 
                    <div class="card-img" style="background-image:url('<?= e($p['image'] ?: 'assets/images/placeholder.jpg') ?>');"></div> 
                    <div class="card-body"> 
                        <h3><?= e($p['title']) ?></h3> 
                        <div class="meta"><?= e($p['distance']) ?> KM from MUT &middot; <?= e($p['location']) ?></div> 
                        <div class="price"><?= priceTag($p) ?>/mo</div> 
                    </div> 
                </div> 
            <?php endforeach; ?> 
        </div> 
    </div> 
</section> 

<section class="section"> 
    <div class="container"> 
        <h2>Popular Locations</h2> 
        <div class="grid"> 
            <?php 
            // Select a subset of popular locations from your master array to feature down here
            $popular_subset = ['Muwasco', 'Mumbi', 'Mukuyu', 'Town', 'Mwangaza']; 
            foreach ($popular_subset as $loc): 
            ?> 
                <a href="student/search.php?location=<?= urlencode($loc) ?>" class="card" style="padding:24px;text-align:center;"> 
                    <h3 class="mb-0"><?= e($loc) ?></h3> 
                    <span class="text-muted">Browse houses</span> 
                </a> 
            <?php endforeach; ?> 
        </div> 
    </div> 
</section> 

<section class="section" style="background:var(--maroon-900);color:#fff;"> 
    <div class="container"> 
        <h2 style="color:#fff;">How EasyFind Works</h2> 
        <div class="grid"> 
            <div><h3 style="color:var(--gold-500);">1. Search</h3><p>Filter houses by room type, price, distance and location.</p></div> 
            <div><h3 style="color:var(--gold-500);">2. Compare</h3><p>Check verification badges, photos and amenities.</p></div> 
            <div><h3 style="color:var(--gold-500);">3. Reserve</h3><p>Book your room online before you even arrive at MUT.</p></div> 
        </div> 
    </div> 
</section> 

<?php include 'includes/footer.php'; ?> 
</body> 
</html>
