<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LUMEN - Member profile</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

  <?php require __DIR__ . "/shared/header.php"; ?>

  <div class="layout">
    <?php require __DIR__ . "/shared/sidebar.php"; ?>


    <main class="profile-main">
    <?php if (!$found) { ?>
      <div class="box"><h2>Profile not found</h2><p>Search for another member above.</p></div>
    <?php } else { ?>
      <div class="cover"></div>
      <div class="profile-body">
        <aside class="profile-side">
          <div class="profile-avatar-wrap">
            <img class="profile-avatar" src="<?php echo htmlspecialchars($photo); ?>" alt="">
          </div>
          <h2 class="profile-name"><?php echo htmlspecialchars($person["name"]); ?></h2>
          <span class="rating"><?php
            if (isset($person["rating"]) && $person["rating"] !== "") {
                echo "Rating: " . htmlspecialchars($person["rating"]) . " / 5";
            } else {
                echo "No rating yet";
            }
          ?></span>
          <div class="info-card">
            <h4 class="info-heading">ABOUT</h4>
            <?php
            $icons = ["job_title" => "job", "department" => "department",
                      "organization" => "organization", "location" => "location"];
            $hasDetails = false;
            foreach ($icons as $field => $icon) {
                if (!empty($person[$field])) {
                    $hasDetails = true;
                    echo '<div class="info-row"><img src="assets/icons/' . $icon . '.png" alt="' . $icon . '">';
                    echo '<span>' . htmlspecialchars($person[$field]) . '</span></div>';
                }
            }
            if (!$hasDetails) {
                echo "<p>No details added yet.</p>";
            }
            ?>
          </div>
        </aside>
        <section class="profile-content">
          <?php foreach (["working_on" => "Working on", "skills" => "Skills"] as $field => $title) { ?>
            <div class="box">
              <h3 class="box-title"><?php echo $title; ?></h3>
              <?php
              if (empty($person[$field])) {
                  echo "<p>Nothing added yet.</p>";
              } else {
                  foreach ($person[$field] as $item) {
                      echo "<p>" . htmlspecialchars($item) . "</p>";
                  }
              }
              ?>
            </div>
          <?php } ?>
        </section>
      </div>
    <?php } ?>
    </main>
  </div>
  <?php require __DIR__ . "/shared/footer.php"; ?>
