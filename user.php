<?php
session_start();
require_once "php/profile-storage.php";

$search = $_SERVER["REQUEST_METHOD"] === "POST";
if (empty($_SESSION["user_id"])) {
    if ($search) {
        echo '<a href="login.html">Log in to search people</a>';
    } else {
        header("Location: login.html");
    }
    exit;
}

if ($search) {
    $data = json_decode(file_get_contents("php://input"), true);
    $name = $data["name"] ?? "";
    if (!is_string($name) || trim($name) === "") {
        exit;
    }
    $name = trim($name);
} else {
    $id = $_GET["id"] ?? "";
}

$file = openProfiles(LOCK_SH);
if (!$file) {
    http_response_code(500);
    exit("Profile storage unavailable.");
}
$profiles = readProfiles($file);
fclose($file);
if (!is_array($profiles)) {
    http_response_code(500);
    exit("Could not read profiles.");
}

$found = false;
foreach ($profiles as $index => $person) {
    $memberId = $person["user_id"] ?? "";
    $own = $memberId === $_SESSION["user_id"];
    // Older accounts use email-based IDs. Keep those out of links.
    if ($memberId === "" || stripos($memberId, "legacy:") === 0) {
        if ($memberId === "" && !empty($_SESSION["legacy_email"])) {
            $own = $_SESSION["legacy_email"] === ($person["email"] ?? "");
        }
        $memberId = "member-" . $index;
    }
    if ($search) {
        if (stripos($person["name"], $name) === false) {
            continue;
        }
    } elseif ($memberId !== $id) {
        continue;
    }

    $found = true;
    $photo = $person["avatar"] ?? "";
    if ($photo === "") {
        $photo = "icons/profile.png";
    }
    if (!$search) {
        if ($own) {
            header("Location: profile.html");
            exit;
        }
        break;
    }

    $link = "user.php?id=" . $memberId;
    if ($own) {
        $link = "profile.html";
    }
    echo '<a href="' . htmlspecialchars($link) . '">';
    echo '<img src="' . htmlspecialchars($photo) . '" alt="">';
    echo '<span><strong>' . htmlspecialchars($person["name"]) . '</strong>';
    echo '<small>' . htmlspecialchars($person["organization"] ?? "") . '</small></span></a>';
}

if ($search) {
    if (!$found) {
        echo "<p>No people found.</p>";
    }
    exit;
}
if (!$found) {
    http_response_code(404);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LUMEN - Member profile</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <header class="topbar">
    <a class="logo" href="home.html">LUMEN</a>

    <div class="search-box people-search">
      <img src="icons/search.png" alt="">
      <input type="text" id="people-query" placeholder="Search people" aria-label="Search people" autocomplete="off">
      <div id="people-results" aria-live="polite"></div>
    </div>

    <a class="login-btn" href="login.html" hidden>Log in / Sign up</a>
  </header>

  <div class="layout">
    <nav class="sidebar">
      <a class="menu-item" href="home.html"><img src="icons/home.png" alt=""><span>Home</span></a>
      <a class="menu-item" href="community.html"><img src="icons/community.png" alt=""><span>Community</span></a>
      <a class="menu-item" href="profile.html"><img src="icons/profile.png" alt=""><span>Profile</span></a>
      <a class="menu-item" href="under-construction.html"><img src="icons/message.png" alt=""><span>Message</span></a>
      <a class="menu-item setting" href="under-construction.html"><img src="icons/setting.png" alt=""><span>Setting</span></a>
    </nav>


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
                    echo '<div class="info-row"><img src="icons/' . $icon . '.png" alt="' . $icon . '">';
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
  <script src="js/search.js"></script>
  <script src="js/session.js"></script>
</body>
</html>
