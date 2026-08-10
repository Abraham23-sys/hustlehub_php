<?php
/**
 * process_registration.php
 * Receives the "Post a Hustle" form via POST, validates it server-side,
 * inserts it into MySQL using MySQLi with a prepared statement, and
 * shows the user what was received and whether it was saved.
 */

require "db_connect.php";

$errors = [];
$data = [
    "full_name"    => trim($_POST["full-name"] ?? ""),
    "reg_number"   => trim($_POST["reg-number"] ?? ""),
    "email"        => trim($_POST["email"] ?? ""),
    "phone"        => trim($_POST["phone"] ?? ""),
    "hustle_title" => trim($_POST["hustle-title"] ?? ""),
    "category"     => trim($_POST["category"] ?? ""),
    "description"  => trim($_POST["description"] ?? ""),
    "rate"         => trim($_POST["rate"] ?? ""),
];

// Server-side validation - mirrors the client-side checks in script.js,
// but this runs even if JavaScript were disabled or bypassed.
if ($data["full_name"] === "") $errors[] = "Full name is required.";
if ($data["reg_number"] === "") $errors[] = "Registration number is required.";
if (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) $errors[] = "A valid email address is required.";
if ($data["phone"] === "") $errors[] = "Phone number is required.";
if ($data["hustle_title"] === "") $errors[] = "Listing title is required.";
if ($data["category"] === "") $errors[] = "Please choose a category.";
if ($data["description"] === "") $errors[] = "A short description is required.";
if ($data["rate"] === "" || !is_numeric($data["rate"]) || $data["rate"] < 0) $errors[] = "A valid starting rate is required.";

$saved = false;

if (empty($errors)) {
    $stmt = $conn->prepare(
        "INSERT INTO listings (full_name, reg_number, email, phone, hustle_title, category, description, rate)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );
    // rate is an integer column in the database
    $rateInt = (int) $data["rate"];
    $stmt->bind_param(
        "sssssssi",
        $data["full_name"],
        $data["reg_number"],
        $data["email"],
        $data["phone"],
        $data["hustle_title"],
        $data["category"],
        $data["description"],
        $rateInt
    );

    if ($stmt->execute()) {
        $saved = true;
    } else {
        $errors[] = "Something went wrong saving to the database: " . $stmt->error;
    }
    $stmt->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Submission Result — HustleHub</title>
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
        <a href="view_listings.php">Live Listings</a>
      </nav>
    </div>
  </header>

  <main>
    <section class="hero" style="padding-bottom: 2rem;">
      <div class="container">
        <span class="eyebrow">Server response</span>
        <h1><?php echo $saved ? "Listing saved successfully" : "We couldn't save that listing"; ?></h1>
      </div>
    </section>

    <section>
      <div class="container" style="max-width: 720px;">

        <?php if (!empty($errors)): ?>
          <div class="form-card" style="border-color: var(--clay);">
            <h2>Please fix the following:</h2>
            <ul>
              <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars($error); ?></li>
              <?php endforeach; ?>
            </ul>
            <p><a href="register.html" class="btn btn-outline">Back to the form</a></p>
          </div>
        <?php else: ?>
          <div class="form-card">
            <p class="form-success" style="display:block;">This is exactly what your server (PHP) received via the POST method
              and inserted into the <code>listings</code> table in MySQL:</p>

            <table class="service-table">
              <tbody>
                <tr><th scope="row">Full name</th><td><?php echo htmlspecialchars($data["full_name"]); ?></td></tr>
                <tr><th scope="row">Registration number</th><td><?php echo htmlspecialchars($data["reg_number"]); ?></td></tr>
                <tr><th scope="row">Email</th><td><?php echo htmlspecialchars($data["email"]); ?></td></tr>
                <tr><th scope="row">Phone</th><td><?php echo htmlspecialchars($data["phone"]); ?></td></tr>
                <tr><th scope="row">Listing title</th><td><?php echo htmlspecialchars($data["hustle_title"]); ?></td></tr>
                <tr><th scope="row">Category</th><td><?php echo htmlspecialchars($data["category"]); ?></td></tr>
                <tr><th scope="row">Description</th><td><?php echo htmlspecialchars($data["description"]); ?></td></tr>
                <tr><th scope="row">Starting rate</th><td>KES <?php echo htmlspecialchars($data["rate"]); ?></td></tr>
              </tbody>
            </table>

            <div class="button-row" style="margin-top: 1.5rem;">
              <a href="view_listings.php" class="btn btn-primary">View all listings in the database</a>
              <a href="register.html" class="btn btn-outline">Post another hustle</a>
            </div>
          </div>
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
