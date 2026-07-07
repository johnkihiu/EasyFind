<?php $base = basePath(); ?>
<footer>
  <div class="container">
    <div class="footer-grid">
      <div>
        <h3 style="color:#fff;">EasyFind</h3>
        <p>Verified, affordable and reliable student accommodation around Murang'a University of Technology.</p>
      </div>
      <div>
        <h4 style="color:#fff;font-size:.9rem;">Explore</h4>
        <p><a href="<?= $base ?>index.php">Home</a></p>
        <p><a href="<?= $base ?>student/search.php">Search Houses</a></p>
        <p><a href="<?= $base ?>register.php">Become a Landlord</a></p>
      </div>
      <div>
        <h4 style="color:#fff;font-size:.9rem;">Locations</h4>
        <?php 
        // Fallback list protects secondary pages if the $locations array isn't declared upstream
        $footer_locs = isset($locations) ? $locations : ['Muwasco', 'Mumbi', 'Katiba', 'Mukuyu', 'Town', 'Mwangaza', 'Catho', 'VM', 'Wanjoya'];
        ?>
        <p>
          <a href="<?= $base ?>student/search.php?location=<?= urlencode($footer_locs[0]) ?>"><?= e($footer_locs[0]) ?></a> &middot; 
          <a href="<?= $base ?>student/search.php?location=<?= urlencode($footer_locs[1]) ?>"><?= e($footer_locs[1]) ?></a>
        </p>
        <p>
          <a href="<?= $base ?>student/search.php?location=<?= urlencode($footer_locs[2]) ?>"><?= e($footer_locs[2]) ?></a> &middot; 
          <a href="<?= $base ?>student/search.php?location=<?= urlencode($footer_locs[3]) ?>"><?= e($footer_locs[3]) ?></a> &middot; 
          <a href="<?= $base ?>student/search.php?location=<?= urlencode($footer_locs[4]) ?>"><?= e($footer_locs[4]) ?></a>
        </p>
      </div>
    </div>
    <div class="footer-bottom">&copy; <?= date('Y') ?> EasyFind (MUT Edition). Final year project.</div>
  </div>
</footer>

