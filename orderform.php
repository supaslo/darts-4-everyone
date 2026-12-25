<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/config.php';

$pdo = get_db();
//$leagues = $pdo->query('SELECT id, name FROM leagues WHERE is_active = 1 ORDER BY name')->fetchAll();
$orders = $pdo->query('SELECT contact_name FROM orders ORDER BY contact_name ASC')->fetchAll();
// CSRF token for the form.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];

$errors = $_SESSION['form_errors'] ?? [];
$old = $_SESSION['form_old'] ?? [];
unset($_SESSION['form_errors'], $_SESSION['form_old']);
$success = isset($_GET['success']);
$selectedLeague = (int) ($old['league_id'] ?? ($_GET['league'] ?? 0));
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Darts 4 Everyone | Order Form</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/styles.css">
  <script src="assets/js/main.js" defer></script>
</head>
<body>
  <div class="page-shell">
    <header class="site-header" role="banner">
      <div class="brand-block" aria-label="Site branding">
        <img src="assets/img/logo-placeholder.svg" alt="Darts 4 Everyone logo" class="brand-logo" onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';">
        <span class="brand-fallback" aria-hidden="true">D4E</span>
        <div>
          <p class="brand-title">Darts 4 Everyone</p>
          <p class="brand-subtitle">Leagues. Tournaments. Community.</p>
        </div>
      </div>
      <button id="menu-toggle" class="menu-toggle" aria-expanded="false" aria-controls="site-nav">Menu</button>
      <nav id="site-nav" class="site-nav" aria-label="Primary">
        <a href="index.html" data-page="home">Home</a>
        <a href="leagues.php" data-page="leagues">Leagues</a>
        <a href="signupform.php" data-page="signupform">Sign Up</a>
        <a href="orderform.php" data-page="shirts">Shirts</a>
        <a href="about.html" data-page="about">About</a>
        <a href="contact.html" data-page="contact">Contact Us</a>
      </nav>
    </header>

    <main id="main-content" tabindex="-1">
      <section class="grid-two">
        <article class="panel">
          <p>Front</p>
          <img src="assets/front.jpg" alt="Front side of shirt">
        </article>

        <article class="panel accent-panel">
          <p>Back</p>
          <img src="assets/back.jpg" alt="Back side of shirt">
        </article>
        <article class="panel accent-panel">
          <h3>Ordered so far:</h3>
          <?php if (!empty($orders)): ?>
              <article class="card">
                <?php foreach ($orders as $order): ?>
                  <ul>
                    <li><?= htmlspecialchars($order['contact_name'], ENT_QUOTES, 'UTF-8') ?></li>
                  </ul>
                <?php endforeach; ?>
              </article>
          <?php endif; ?>
        </article>
      </section>
      <section class="content-grid" aria-label="Highlights">
        <?php if (!empty($errors)): ?>
          <div class="alert alert-error">
            <ul>
              <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form action="order.php" method="post" novalidate>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

            <label for="front_name">Contact Name</label>
            <input type="text" id="contact_name" name="contact_name" maxlength="100"
               value="<?= htmlspecialchars($old['contact_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

            <label for="front_name">Contact Email</label>
            <input type="text" id="contact_email" name="contact_email" maxlength="100"
               value="<?= htmlspecialchars($old['contact_email'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
               
            <label for="front_name">Contact Phone</label>
            <input type="text" id="contact_phone" name="contact_phone" maxlength="100"
               value="<?= htmlspecialchars($old['contact_phone'] ?? '', ENT_QUOTES, 'UTF-8') ?>">   

            <label for="size">Size</label>
            <select id="size" name="size" required>
                <option value="">-- Select a size --</option>
                <option value="S">Small</option>
                <option value="M">Medium</option>
                <option value="L">Large</option>
                <option value="XL">Extra Large</option>
                <option value="2XL">2X Large</option>
                <option value="3XL">3X Large</option>
                <option value="4XL">4X Large</option>
                <option value="5XL">5X Large</option>
                <option value="6XL">6X Large</option>
            </select>

            <label for="collar">Collar Type</label>
            <select id="collar" name="collar" required>
                <option value="polo">Polo</option>
                <option value="henley">Henley</option>
            </select>

            <label for="pocket">Pocket</label>
            <select id="pocket" name="pocket" required>
                <option value="Y">Yes</option>
                <option value="N">No</option>
            </select>
        
            <p> Please leave names blank if you want no name on it</p>

            <label for="front_name">Name on the front:</label>
            <input type="text" id="front_name" name="front_name" maxlength="100"
               value="<?= htmlspecialchars($old['front_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

            <label for="back_name">Name on the back:</label>
            <input type="text" id="back_name" name="back_name" maxlength="100"
               value="<?= htmlspecialchars($old['back_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

          <button type="submit">Submit Order</button>
        </form>
      </section>
    </main>

    <footer class="site-footer">
      <p>&copy; 2026 Darts 4 Everyone</p>
    </footer>
  </div>
</body>
</html>