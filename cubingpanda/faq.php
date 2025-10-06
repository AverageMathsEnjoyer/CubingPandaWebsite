<?php
// load the file
$jsonFile = 'assets/faq.json';
$faqData = [];

if (file_exists($jsonFile)) {
    //if the file exists, then decode it
    $jsonContent = file_get_contents($jsonFile);
    $faqData = json_decode($jsonContent, true);
    if (!is_array($faqData)) {
        $faqData = [];
    }
}
?>

<?php
// faq.php metadata
$page_title = "CubingPanda | FAQ";
$page_description = "Find answers to frequently asked questions about CubingPanda, cubing techniques, and our community.";
$page_url = "https://cubingpanda.com/faq";
$page_image = "https://cubingpanda.com/assets/faq-preview.png";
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
        $bannerImage = 'assets/images/AIFAQDesk.png';
        $bannerSubtitle = 'Frequently Asked';
        $bannerTitle = 'Questions';
        include 'partials/banner.php'; ?>
            



        <div class="faq-container">
        <?php foreach ($faqData as $faq): ?>
            <div class="faq-item">
            <div class="faq-question">
                <span><?= htmlspecialchars($faq["question"]) ?></span>
                <span class="arrow">
                    
                <svg xmlns="http://www.w3.org/2000/svg" xml:space="preserve" width="30.72" height="17.88" shape-rendering="geometricPrecision" text-rendering="geometricPrecision" image-rendering="optimizeQuality" fill-rule="evenodd" clip-rule="evenodd" viewBox="0 0 512 298.04">
                    <path fill-rule="nonzero" fill="#45A64E" d="M12.08 70.78c-16.17-16.24-16.09-42.54.15-58.7 16.25-16.17 42.54-16.09 58.71.15L256 197.76 441.06 12.23c16.17-16.24 42.46-16.32 58.71-.15 16.24 16.16 16.32 42.46.15 58.7L285.27 285.96c-16.24 16.17-42.54 16.09-58.7-.15L12.08 70.78z"/>
                </svg>
                
                
                
                </span>
            </div>
            <div class="faq-answer"><?= htmlspecialchars($faq["answer"]) ?></div>
            </div>
        <?php endforeach; ?>
        </div>

        <script>
            document.querySelectorAll('.faq-item').forEach((item) => {
                item.addEventListener('click', () => {
                    item.classList.toggle('active');
                });
            });
        </script>







    </main>
    <?php include 'partials/footer.php'; ?>
</body>
</html>