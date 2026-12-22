<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LUMEN - Admin - Profile</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

  <header class="topbar">
    <a class="logo" href="index.php?page=admin-home">LUMEN</a>

    <a class="search-box" href="index.php?page=under-construction-admin">
      <img src="assets/icons/search.png" alt="">
      <span>Search questions, topics, people...</span>
    </a>

    <a class="login-btn" href="index.php?page=login" hidden>Log in / Sign up</a>
  </header>

  <div class="layout">
    <nav class="sidebar">
      <a class="menu-item" href="index.php?page=admin-home"><img src="assets/icons/home.png" alt=""><span>Home</span></a>
      <a class="menu-item" href="index.php?page=under-construction-admin"><img src="assets/icons/community.png" alt=""><span>Community</span></a>
      <a class="menu-item active" href="index.php?page=adminProfile"><img src="assets/icons/profile.png" alt=""><span>Profile</span></a>
      <a class="menu-item" href="index.php?page=under-construction-admin"><img src="assets/icons/message.png" alt=""><span>Message</span></a>
      <a class="menu-item setting" href="index.php?page=under-construction-admin"><img src="assets/icons/setting.png" alt=""><span>Setting</span></a>
    </nav>

    <main class="profile-main">
      <div class="cover"></div>

      <div class="profile-body">

        <aside class="profile-side">
          <div class="profile-avatar-wrap">
            <img class="profile-avatar" id="avatar" src="assets/icons/profile.png" alt="">
          </div>
          <h2 class="profile-name" id="name"></h2>

          <div class="info-card">
            <h4 class="info-heading">CONTACT</h4>
            <div class="info-row"><img src="assets/icons/email.png" alt=""><span id="email"></span></div>
          </div>
        </aside>

        <section class="profile-content">
          <div class="box">
            <h3 class="box-title">Admin</h3>
            <div>Administrator account</div>
          </div>
        </section>

      </div>
    </main>
  </div>

  <script src="assets/js/adminProfile.js"></script>
  <script src="assets/js/session.js"></script>
</body>
</html>
