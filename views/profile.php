<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LUMEN - Profile</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

  <?php require __DIR__ . "/shared/header.php"; ?>

  <div class="layout">
    <?php require __DIR__ . "/shared/sidebar.php"; ?>

    <main class="profile-main">
      <div class="cover"></div>

      <div class="profile-body">

        <aside class="profile-side">
          <div class="profile-avatar-wrap">
            <img class="profile-avatar" id="avatar" src="assets/icons/profile.png" alt="">
            <button class="profile-avatar-edit" id="edit-profile-photo" type="button"
              aria-label="Edit profile photo" title="Edit profile photo" hidden>
              <span aria-hidden="true">✎</span>
            </button>
          </div>
          <h2 class="profile-name" id="name"></h2>
          <span class="rating" id="rating"></span>
          <button class="profile-edit-button" id="edit-profile" type="button" hidden>Edit profile</button>
          <p class="profile-status" id="profile-status" role="status"></p>

          <div class="info-card">
            <h4 class="info-heading">ABOUT</h4>
            <div class="info-row"><img src="assets/icons/job.png" alt=""><span id="job"></span></div>
            <div class="info-row"><img src="assets/icons/department.png" alt=""><span id="department"></span></div>
            <div class="info-row"><img src="assets/icons/organization.png" alt=""><span id="organization"></span></div>
            <div class="info-row"><img src="assets/icons/location.png" alt=""><span id="location"></span></div>

            <h4 class="info-heading">CONTACT</h4>
            <div class="info-row"><img src="assets/icons/email.png" alt=""><span id="email"></span></div>
            <div class="info-row"><img src="assets/icons/phone.png" alt=""><span id="phone"></span></div>

            <h4 class="info-heading">TEAMS</h4>
            <a class="info-row" href="index.php?page=under-construction"><img src="assets/icons/team.png" alt=""><span>Create a team</span></a>

            <a class="payment-btn" href="index.php?page=under-construction">Payment History</a>
          </div>
        </aside>

        <section class="profile-content">
          <div class="box">
            <h3 class="box-title">Working on</h3>
            <div id="working"></div>
          </div>

          <div class="box">
            <h3 class="box-title">Skills</h3>
            <div id="skills"></div>
          </div>
        </section>

      </div>
    </main>
  </div>

  <dialog class="profile-editor" id="profile-editor" aria-labelledby="profile-editor-title">
    <h2 id="profile-editor-title">Edit profile</h2>
    <form id="profile-form" method="post" enctype="multipart/form-data" novalidate>
      <div class="profile-edit-fields">
        <label class="profile-photo-field">Profile photo
          <input name="photo" type="file" accept=".jpg,.jpeg,.png" aria-describedby="profile-photo-hint">
          <small id="profile-photo-hint">JPG or PNG, up to 2 MB</small>
        </label>
        <label>Name <input name="name" required maxlength="120" autofocus></label>
        <label>Job title <input name="job_title" maxlength="120"></label>
        <label>Department <input name="department" maxlength="120"></label>
        <label>Organization <input name="organization" maxlength="120"></label>
        <label>Location <input name="location" maxlength="120"></label>
        <label>Contact email <input name="email" type="email" maxlength="254"></label>
        <label>Phone <input name="phone" type="tel" maxlength="40"></label>
        <label>Working on <textarea name="working_on" rows="3" placeholder="One project per line"></textarea></label>
        <label>Skills <textarea name="skills" rows="3" placeholder="One skill per line"></textarea></label>
      </div>
      <p class="profile-form-error" id="profile-form-error" role="alert"></p>
      <div class="profile-editor-actions">
        <button id="cancel-profile" type="button">Cancel</button>
        <button id="save-profile" type="submit">Save changes</button>
      </div>
    </form>
  </dialog>

  <script src="assets/js/profile.js"></script>
  <?php require __DIR__ . "/shared/footer.php"; ?>
