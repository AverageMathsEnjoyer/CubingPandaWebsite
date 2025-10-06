<?php
// path to the database but with double backslashes 
$dbPath = "C:\\xampp\\data\\cubingpanda\\bot-data\\guild_stats.accdb";
// Build the ODBC connection string for Microsoft Access
$connStr = "Driver={Microsoft Access Driver (*.mdb, *.accdb)};Dbq=$dbPath;";
// attempt to connect to the database using ODBC
// username and password are left blank
$conn = odbc_connect($connStr, '', '');
// if connection fails, die and output error
if (!$conn) {
    die('connection failed: ' . odbc_errormsg());
} else {
    // successful connection so output html comment for debug purposes
    echo '<!--connected!-->';
}
// query ChannelCount, MemberCount, and NonOfflineCount for the row with ServerID 944820398518837258.                                                     1002685307570880532 is test server
$table = 'ServerStats';
$serverId = '944820398518837258';
$sql = "SELECT ChannelCount, MemberCount, NonOfflineCount FROM [$table] WHERE ServerID = '$serverId'";
$result = odbc_exec($conn, $sql);

$channelCount = $memberCount = $nonOfflineCount = null;
// if the query was successful, fetch the result as an associative array
if ($result) {
    $row = odbc_fetch_array($result);
    if ($row) {
        // use htmlspecialchars to prevent XSS (injecting) when outputting values
        $channelCount = htmlspecialchars($row['ChannelCount']);
        $memberCount = htmlspecialchars($row['MemberCount']);
        $nonOfflineCount = htmlspecialchars($row['NonOfflineCount']);
    }
}
// close the connection to free resources
odbc_close($conn);
?>


<?php
$page_title = "CubingPanda | Home";
$page_description = "CubingPanda is a friendly Discord server and website for Rubik's Cube fans and speedcubers. Join tutorials, events, and meet other cubers!";
$page_url = "https://cubingpanda.com";
$page_image = "https://cubingpanda.com/assets/preview-image.png"; // full URL
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- all resources are loaded before the body for faster rendering -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php include 'partials/metadata.php'; ?>

    <!-- Stylesheets -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/main-content.css">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Noto+Sans+HK" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Inter" rel="stylesheet">

    <!-- Favicon -->
    <link rel="icon" href="assets/icons/favicons/favicon.ico" type="image/x-icon">
</head>


<body>
    <?php include 'partials/navbar.php'; ?>
    <main class="main-content">
        <!--the hero-->
        <section class="hero">
            <div class="image-container">
                <img src="assets/images/AIHomePageMaybe.png" class="hero-image" alt="Welcome to CubingPanda!">
                <div class="hero-text">
                    <h2>Welcome to</h2>
                    <h1>CubingPanda</h1>
                </div>
            </div>
        </section>

        <!--the blurb after the hero section-->
        <div class="community-blurb">
            <h1 class="community-blurb-text">We are the friendliest cubing community in the world.</h1>
        </div>


        <!--server stats-->
        <div class="stats-row">
            <div class="stat">
                <div class="stat-number"><?php echo $channelCount ?? '-'; ?></div>
                <div class="stat-label">CHANNELS</div>
            </div>
            <div class="stat">
                <div class="stat-number"><?php echo $memberCount ?? '-'; ?></div>
                <div class="stat-label">MEMBERS</div>
            </div>
            <div class="stat">
                <div class="stat-number"><?php echo $nonOfflineCount ?? '-'; ?></div>
                <div class="stat-label">ONLINE</div>
            </div>
        </div>


        <!--join button-->
        <div class="join-us-div">
            <a href="https://discord.gg/5uCWFvtbP4" class="join-us-a short-button" target="_blank">Join Us!</a>
        </div>

    </main>
    <?php include 'partials/footer.php'; ?>
</body>

</html>