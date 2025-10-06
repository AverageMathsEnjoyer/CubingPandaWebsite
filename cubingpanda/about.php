<?php
$page_title = "CubingPanda | About";
$page_description = "Learn more about CubingPanda — a friendly community for Rubik's Cube fans and speedcubers of all levels.";
$page_url = "https://cubingpanda.com/about"; 
$page_image = "https://cubingpanda.com/assets/about-preview.png"; 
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
        $bannerImage = 'assets/images/AIWallOfPandas.png'; //  background-image: url('../assets/images/AIWallOfPandas.png');
        $bannerSubtitle = 'About';
        $bannerTitle = 'CubingPanda';
        include 'partials/banner.php'; ?>

        <!--text box-->

        <div class="text-box">
            <div class="text-box-text">
                <h1 class="text-box-title">A bit about us</h1>
                <p>
                    CubingPanda is a welcoming online community for puzzle lovers, speedcubers, and anyone interested in cubing. Whether you're solving your first 3x3 or trying to set a new WR, our Discord server is the perfect place to connect, compete, and improve.<br><br>
                    We host regular events, offer helpful resources, and maintain a fun, friendly space for cubers of all levels. Our goal is to make cubing more accessible, social, and exciting for everyone. We also give away gift cards at official WCA events like the 2025 World Championship!
            </div>
            <div class="text-box-image">
                <img src="assets/images/AICozyRoom.png" alt="About Us">
            </div>
        </div>

        <div class="button-box">
        <!--contact button-->
        <div class="join-us-div">
            <a href="contact.php" class="join-us-a long-button">Contact Us!</a>
        </div>
        <!--join button-->
        <div class="join-us-div">
            <a href="https://discord.gg/5uCWFvtbP4" class="join-us-a long-button" target="_blank">Join Us!</a>
        </div>
</div>

        
    </main>
    <?php include 'partials/footer.php'; ?>
</body>
</html>