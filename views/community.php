<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>LUMEN - Communities</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/community.css">

</head>

<body>

    <!-- TOPBAR -->

    <?php require __DIR__ . "/shared/header.php"; ?>


    <!-- MAIN LAYOUT -->

    <div class="layout">

        <!-- SIDEBAR -->

        <?php require __DIR__ . "/shared/sidebar.php"; ?>


        <!-- COMMUNITY DIRECTORY -->

        <main class="feed-area">

            <div class="communities-page">

                <div class="communities-heading">

                    <h2>Explore Communities</h2>

                    <p>
                        Find your interests, connect with learners
                        and share your skills.
                    </p>

                </div>


                <!-- SEARCH -->

                <div class="communities-search">

                    <input
                        type="text"
                        id="communitySearch"
                        placeholder="Search communities..."
                    >

                </div>


                <!-- COMMUNITY HEADING -->

                <div class="communities-subheading">

                    <h3>All Communities</h3>

                    <span id="communityCount">
                        0 Communities
                    </span>

                </div>


                <!-- COMMUNITY CARDS -->

                <div id="communitiesList"
                     class="communities-list">

                    <p>Loading communities...</p>

                </div>

            </div>

        </main>

    </div>


    <script src="assets/js/community.js"></script>
    <?php require __DIR__ . "/shared/footer.php"; ?>
