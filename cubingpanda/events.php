<?php
// events.php metadata
$page_title = "CubingPanda | Events";
$page_description = "Stay updated on upcoming CubingPanda events, competitions, and community meetups for cubers of all levels.";
$page_url = "https://cubingpanda.com/events"; // update for localhost as needed
$page_image = "https://cubingpanda.com/assets/events-preview.png";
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
        $bannerImage = 'assets/images/AICubingComp.png'; //  background-image: url('../assets/images/AIWallOfPandas.png');
        //$bannerSubtitle = 'About';
        $bannerTitle = 'Events';
        include 'partials/banner.php'; ?>

        <!--text box-->

        <div class="text-box">
            <div class="text-box-text events-split-text">
                <h1 class="text-box-title">Upcoming Events</h1>
                <p>
                    There aren’t any upcoming events right now — but stay tuned!
<br><br>We regularly host online cubing competitions, fun challenges, and SpeedCubeShop gift card giveaways you won’t want to miss. Whether you're a beginner or a seasoned cuber, our events are open to all and designed to be inclusive, exciting, and full of good vibes.

<br><br>From classic timed solve competitions to casual, creative challenges, there's always something around the corner. Plenty of prizes and community fun along the way. We will make sure that all your Rubik's Cubes don't collect dust in the corner of your room!

<br><br>Big things are coming soon!
            </div>
            <div class="text-box-image events-split-image">
                <img src="assets/images/AIPandaCubingAgain.png" alt="Events">
            </div>
        </div>

        <div class="button-box">
        <!--join button-->
        <div class="join-us-div">
            <a href="https://discord.gg/5uCWFvtbP4" class="join-us-a long-button" target="_blank">Join Us!</a>
        </div>
</div>

        
    </main>
    <?php include 'partials/footer.php'; ?>
</body>
</html>