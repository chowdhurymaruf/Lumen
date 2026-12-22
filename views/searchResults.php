<?php if (!$loggedIn) { ?>
    <a href="index.php?page=login">Log in to search people</a>
<?php } elseif (empty($matches)) { ?>
    <p>No people found.</p>
<?php } else {
    foreach ($matches as $person) {
        $link = $person["own"] ? "index.php?page=profile" : "index.php?page=user&id=" . $person["memberId"];
?>
    <a href="<?= htmlspecialchars($link) ?>">
        <img src="<?= htmlspecialchars($person["photo"]) ?>" alt="">
        <span><strong><?= htmlspecialchars($person["name"]) ?></strong>
        <small><?= htmlspecialchars($person["organization"] ?? "") ?></small></span>
    </a>
<?php }
} ?>
