<?php
/**
 * view_listings.php
 * Connects to MySQL, retrieves every row from the listings table,
 * and displays them - demonstrating data retrieval and display.
 */

require "db_connect.php";

$result = $conn->query("SELECT * FROM listings ORDER BY created_at DESC");
$listings = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $listings[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Live Listings — HustleHub</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,700&family=Work+Sans:wght@400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="csslab.css">
</head>
<body>

  <header class="site-header">
    <div class="nav-wrap">
      <a href="index.html" class="logo">Hustle<span>Hub</span></a>
      <input type="checkbox" id="nav-toggle" class="nav-toggle">
      <label for="nav-toggle" class="hamburger" aria-label="Toggle navigation menu">
        <span></span><span></span><span></span>
      </label>
      <nav class="site-nav" aria-label="Primary">
        <a href="index.html">Home</a>
        <a href="services.html">Marketplace</a>
        <a href="register.html">Post a Hustle</a>
        <a href="gallery.html">Gallery</a>
        <a href="contact.html">Contact</a>
        <a href="view_listings.php" class="active">Live Listings</a>
      </nav>
    </div>
  </header>

  <main>
    <section class="hero" style="padding-bottom: 2rem;">
      <div class="container">
        <span class="eyebrow">Live from the database</span>
        <h1>Listings submitted through the form</h1>
        <p>Every row below was retrieved from the <code>listings</code> table in MySQL using MySQLi —
          not hard-coded HTML. <?php echo count($listings); ?> listing<?php echo count($listings) === 1 ? "" : "s"; ?> saved so far.</p>
      </div>
    </section>

    <section>
      <div class="container">
        <?php if (empty($listings)): ?>
          <p>No listings yet — <a href="register.html">be the first to post a hustle</a>.</p>
        <?php else: ?>
          <table class="service-table">
            <thead>
              <tr>
                <th scope="col">Title</th>
                <th scope="col">Category</th>
                <th scope="col">Rate (KES)</th>
                <th scope="col">Posted by</th>
                <th scope="col">Contact</th>
                <th scope="col">Submitted</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($listings as $listing): ?>
                <tr>
                  <td><?php echo htmlspecialchars($listing["hustle_title"]); ?></td>
                  <td><?php echo htmlspecialchars($listing["category"]); ?></td>
                  <td><?php echo htmlspecialchars($listing["rate"]); ?></td>
                  <td><?php echo htmlspecialchars($listing["full_name"]); ?></td>
                  <td><?php echo htmlspecialchars($listing["email"]); ?></td>
                  <td><?php echo htmlspecialchars($listing["created_at"]); ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="footer-grid">
      <div class="footer-col">
        <h2>HustleHub</h2>
        <p>A digital noticeboard connecting Strathmore students who have a skill to sell with students who need it.</p>
      </div>
      <div class="footer-col">
        <h3>Quick Links</h3>
        <ul>
          <li><a href="index.html">Home</a></li>
          <li><a href="services.html">Marketplace</a></li>
          <li><a href="register.html">Post a Hustle</a></li>
          <li><a href="gallery.html">Gallery</a></li>
          <li><a href="contact.html">Contact</a></li>
          <li><a href="view_listings.php">Live Listings</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h3>Contact</h3>
        <address>
          Strathmore University<br>
          Ole Sangale Road, Madaraka<br>
          Nairobi, Kenya
        </address>
      </div>
    </div>
    <p class="footer-bottom container"><small>&copy; <time datetime="2026">2026</time> HustleHub. A student project for the Web Development module.</small></p>
  </footer>

</body>
</html>
