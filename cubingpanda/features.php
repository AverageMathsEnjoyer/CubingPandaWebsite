<?php
// features.php metadata
$page_title = "CubingPanda | Features";
$page_description = "Explore the features of CubingPanda — challenges, polls, events, help channels, and tools for speedcubers.";
$page_url = "https://cubingpanda.com/features";
$page_image = "https://cubingpanda.com/assets/features-preview.png";
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php include 'partials/metadata.php'; ?>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/main-content.css">
    <!--import fonts-->
    <link href='https://fonts.googleapis.com/css?family=Noto Sans HK' rel='stylesheet'>
    <link href='https://fonts.googleapis.com/css?family=Inter' rel='stylesheet'>
    <link rel="icon" href="assets/icons/favicons/favicon.ico" type="image/x-icon">
</head>
<body>
    <?php include 'partials/navbar.php'; ?>
    <main class="main-content">
        <?php 
        $bannerImage = 'assets/images/AIFeatures.png'; //  background-image: url('../assets/images/AIWallOfPandas.png');
        //$bannerSubtitle = 'About';
        $bannerTitle = 'Features';
        include 'partials/banner.php'; ?>

        <div class="features-cards-container">
            <div class="feature-card">
                <h2>Challenges</h2>
                <p>Test your skills with our weekly cubing challenges designed to push your limits and keep things fun for all levels!</p>
            </div>
            <div class="feature-card">
                <h2>Polls</h2>
                <p>How many puzzles do you have in your collection? What method do you use? Participate in our very fun cubing polls!</p>
            </div>
            <div class="feature-card">
                <h2>Events</h2>
                <p>Join exciting cubing competitions, giveaways, and more! Win some SCS gift cards!</p>
            </div>
            <div class="feature-card">
                <h2>Help Channels</h2>
                <p>Confused on what lube to use? Can’t memorise full OLL? Deciding on what cubes to buy? We can help with that!</p>
            </div>
        </div>


        <!--join button-->
        <div class="join-us-div lessmargin">
            <a href="https://discord.gg/5uCWFvtbP4" class="join-us-a long-button" target="_blank">Join Us!</a>
        </div>

    
    </main>
    <?php include 'partials/footer.php'; ?>
</body>
</html>