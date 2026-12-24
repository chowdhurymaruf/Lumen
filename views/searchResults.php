<?php if (!$loggedIn) { ?>
    <a href="index.php?page=login">Log in to search people</a>
<?php } elseif (empty($matches)) { ?>
    <p>No people found.</p>
<?php } else {
    foreach ($matches as $person) {
        if ($person["own"]) {
            $link = "index.php?page=profile";
        } else {
            $link = "index.php?page=user&id=" . $person["memberId"];
        }
        $organization = "";
        if (isset($person["organization"])) {
            $organization = $person["organization"];
        }
?>
    <a href="<?= htmlspecialchars($link) ?>">
        <img src="<?= htmlspecialchars($person["photo"]) ?>" alt="">
        <span><strong><?= htmlspecialchars($person["name"]) ?></strong>
        <small><?= htmlspecialchars($organization) ?></small></span>
    </a>
<?php }
} ?>
