<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>LUMEN - Community Profile</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/community_profile.css">

</head>

<body>

    <!-- TOPBAR -->

    <?php require __DIR__ . "/shared/header.php"; ?>


    <!-- MAIN LAYOUT -->

    <div class="layout">

        <!-- SIDEBAR -->

        <?php require __DIR__ . "/shared/sidebar.php"; ?>


        <!-- INDIVIDUAL COMMUNITY -->

        <main class="feed-area">

            <div class="lumen-community-page">


                <!-- BACK TO COMMUNITIES -->

                <a class="back-community" href="index.php?page=community">
                    ← Back to Communities
                </a>


                <!-- COMMUNITY INFORMATION -->

                <div class="community-header">

                    <div class="community-info">

                        <div class="community-logo"
                             id="communityLogo">
                            Py
                        </div>


                        <div class="community-details">

                            <h2 id="communityName">
                                Loading...
                            </h2>

                            <p id="communityCategory"></p>

                            <p id="communityMembers"></p>

                        </div>

                    </div>


                    <button id="joinButton" class="join-btn">
                        Join Community
                    </button>


                    <p class="community-description"
                       id="communityDescription">
                    </p>

                </div>


                <!-- POST HEADING -->

                <div class="community-nav">

                    <h3>Learning Requests</h3>

                    <span id="postCount">0 Posts</span>

                </div>


                <!-- SEARCH POSTS -->

                <div class="community-search">

                    <input
                        type="text"
                        id="searchPosts"
                        placeholder="Search learning requests..."
                    >

                </div>


                <!-- POST CONTAINER -->

                <div id="communityPosts"
                     class="community-posts">

                    <p>Loading posts...</p>

                </div>

            </div>

        </main>

    </div>


    <script src="assets/js/community_profile.js"></script>
    <?php require __DIR__ . "/shared/footer.php"; ?>
