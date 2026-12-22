<!DOCTYPE html>
<html>
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LUMEN - Home</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

  <?php require __DIR__ . "/shared/header.php"; ?>

  <div class="layout">
    <?php require __DIR__ . "/shared/sidebar.php"; ?>

    <main class="feed-area">
      <div id="feed"></div>
    </main>
  </div>

  <script src="assets/js/script.js"></script>
  <?php require __DIR__ . "/shared/footer.php"; ?>
