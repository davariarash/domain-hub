<?php
// domains/index.php

$host = $_SERVER['HTTP_HOST']; // The domain typed by the visitor
$path = rtrim($_SERVER['REQUEST_URI'], '/'); // Remove trailing slash

// Load config.json
$configFile = __DIR__ . '/config.json';
$config = json_decode(file_get_contents($configFile), true);

// Defaults
$title = "Domain for Sale";
$desc  = "Contact us for more details.";
$price = "";
$contact = "info@example.com";
$isHub = false;

// Determine if current request is the hub grid
$domainData = null;

// Show individual domain page if host matches a domain in config and not visiting /domains/
if ($path !== '/domains' && $path !== '/domains/') {
    foreach ($config['domains'] as $domain) {
        if ($domain['name'] === $host) {
            $domainData = $domain;
            $title   = $domainData['name'] ?? $title;
            $desc    = $domainData['description'] ?? $desc;
            $price   = $domainData['price'] ?? $price;
            $contact = $domainData['contact'] ?? $contact;
            break;
        }
    }
}

// If no exact match or visiting /domains/, show hub
if (!$domainData) {
    $isHub = true;
}

// Use current host for “back to hub” links
$hubDomain = $host;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($title) ?></title>
  <style>
    body {
      font-family: "Segoe UI", Tahoma, sans-serif;
      background: linear-gradient(135deg, #f4f4f9, #e6e9f0);
      margin: 0;
      padding: 40px;
      display: flex;
      justify-content: center;
    }
    .container { max-width: 1000px; width: 100%; }
    .card {
      background: #fff;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      text-align: center;
      margin-bottom: 30px;
    }
    h1 { color: #333; margin-bottom: 10px; }
    p  { color: #555; font-size: 18px; margin: 10px 0; }
    .price { font-size: 20px; color: #1a73e8; font-weight: bold; }
    .btn {
      display: inline-block;
      margin-top: 15px;
      padding: 10px 20px;
      background: #1a73e8;
      color: #fff;
      text-decoration: none;
      border-radius: 8px;
      font-weight: bold;
      transition: background 0.3s;
    }
    .btn:hover { background: #155ab6; }
    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 20px;
      margin-top: 30px;
    }
    .domain-card {
      background: #fff;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
      text-align: left;
      transition: transform 0.2s;
    }
    .domain-card:hover { transform: translateY(-3px); }
    .domain-card h3 { margin: 0 0 10px; font-size: 20px; color: #333; }
    .domain-card p { font-size: 14px; color: #555; margin: 5px 0 10px; }
    .domain-card .price { margin: 10px 0; font-size: 16px; }
    .back-link { margin-top: 25px; display: block; font-size: 16px; color: #1a73e8; text-decoration: none; }
    .back-link:hover { text-decoration: underline; }
  </style>
</head>
<body>
  <div class="container">
    <?php if ($isHub): ?>
      <div class="card">
        <h1>Domain Marketplace</h1>
        <p>Explore all available domains.</p>
        <div class="grid">
          <?php foreach ($config['domains'] as $domain): ?>
            <div class="domain-card">
              <h3><?= htmlspecialchars($domain['name']) ?></h3>
              <p><?= htmlspecialchars($domain['description']) ?></p>
              <?php if (!empty($domain['price'])): ?>
                <div class="price">Price: <?= htmlspecialchars($domain['price']) ?></div>
              <?php endif; ?>
              <a class="btn" href="https://<?= htmlspecialchars($domain['name']) ?>">View Page</a>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php else: ?>
      <div class="card">
        <h1><?= htmlspecialchars($title) ?></h1>
        <p><?= htmlspecialchars($desc) ?></p>
        <?php if (!empty($price)): ?>
          <p class="price">Asking Price: <?= htmlspecialchars($price) ?></p>
        <?php endif; ?>
        <a class="btn" href="mailto:<?= htmlspecialchars($contact) ?>?subject=Inquiry about <?= urlencode($title) ?>">
          Contact Seller
        </a>
        <a class="back-link" href="/domains/">
          ← Back to all domains
        </a>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
