<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $conn = odbc_connect("Driver={Microsoft Access Driver (*.mdb, *.accdb)};Dbq=C:\\xampp\\htdocs\\cubingpanda\\form-data\\contact_form.accdb;", "", "");
    if (!$conn) {
        exit("Connection failed: " . odbc_errormsg());
    }

    // Escape all user inputs
    function esc($val) {
        return str_replace("'", "''", $val);
    }

    $name = esc($_POST['name']);
    $email = esc($_POST['email']);
    $phone = esc($_POST['phone']);
    $purpose = isset($_POST['purpose']) ? esc(implode(", ", (array)$_POST['purpose'])) : '';
    $subject = esc($_POST['subject']);
    $message = esc($_POST['message']);
    $subscribe = isset($_POST['subscribe']) ? 1 : 0;
    $response = esc($_POST['response']);
    $timestamp = date('Y-m-d H:i:s');
    
    // Handle rating with proper validation
    $rating = 0;
    if (isset($_POST['want_to_rate']) && $_POST['want_to_rate'] === 'yes' && isset($_POST['rating'])) {
        $rating = (int)$_POST['rating'];
        
        // Validate rating is between 1-5
        if ($rating < 1 || $rating > 5) {
            // Log the attempt if needed
            error_log("Invalid rating attempt: $rating from IP: " . $_SERVER['REMOTE_ADDR']);
            
            // Reset to 0 or handle error
            $rating = 0;
            
            // Optionally return an error message
            $responseMessage = "❌ Invalid rating value. Please provide a rating between 1 and 5.";
            odbc_close($conn);
            die($responseMessage);
        }
    }

    // Build query using escaped values
    $sql = "
        INSERT INTO ContactSubmissions 
        (FullName, Email, Phone, Purpose, Subject, Message, Rating, Subscribe, PreferredResponse, SubmissionTime)
        VALUES (
            '$name', '$email', '$phone', '$purpose',
            '$subject', '$message', $rating, $subscribe, '$response', '$timestamp'
        )";

    $success = odbc_exec($conn, $sql);

    if ($success) {
        $responseMessage = "✅ Your message has been sent successfully.";
    } else {
        $responseMessage = "❌ Submission failed: " . odbc_errormsg($conn);
    }

    odbc_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CubingPanda | Contact Us</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/main-content.css">
    <!--import fonts-->
    <link href='https://fonts.googleapis.com/css?family=Noto Sans HK' rel='stylesheet'>
    <link href='https://fonts.googleapis.com/css?family=Inter' rel='stylesheet'>

</head>
<body>
    <?php include 'partials/navbar.php'; ?>
    <main class="main-content">
        <?php 
        $bannerImage = 'assets/images/AIHeartQuestion.png';
        $bannerTitle = 'Contact Us';
        include 'partials/banner.php'; ?>

        <!--display the message-->
        <?php if (isset($responseMessage)): ?>
            <div id="contact-alert" class="contact-alert <?php echo (strpos($responseMessage, '✅') !== false) ? 'contact-alert-success' : 'contact-alert-error'; ?>">
                <span class="contact-alert-close" onclick="document.getElementById('contact-alert').style.display='none';">&times;</span>
                <?php echo htmlspecialchars($responseMessage); ?>
            </div>
            <?php endif; ?>
        <!--CONTACT FORM-->
        <form method="POST" enctype="multipart/form-data" class="contact-form">

            <!-- Name -->
            <div class="contact-form-group">
                <label for="name">Name (what should we call you):</label>
                <input class="contact-form-input" type="text" id="name" name="name" required>
            </div>

            <!-- Email -->
            <div class="contact-form-group">
                <label for="email">Email Address:</label>
                <input class="contact-form-input" type="email" id="email" name="email" required>
            </div>

            <!-- Phone -->
            <div class="contact-form-group">
                <label for="phone">Phone Number (optional):</label>
                <input class="contact-form-input" type="tel" id="phone" name="phone">
            </div>

            <!-- Purpose -->
            <div class="contact-form-group">
                <label>Purpose of Contact:</label><br>
                <label><input type="checkbox" name="purpose" value="Question"> Question</label><br>
                <label><input type="checkbox" name="purpose" value="Bug Report"> Bug Report</label><br>
                <label><input type="checkbox" name="purpose" value="Feedback"> Feedback</label><br>
                <label><input type="checkbox" name="purpose" value="Partnership"> Partnership</label><br>
                <label><input type="checkbox" name="purpose" value="Business Inquiry"> Business Inquiry</label>
            </div>

            <!-- Subject -->
            <div class="contact-form-group">
                <label for="subject">Subject:</label>
                <input class="contact-form-input" type="text" id="subject" name="subject">
            </div>

            <!-- Message -->
            <div class="contact-form-group">
                <label for="message">Message:</label><br>
                <textarea class="contact-form-textarea" id="message" name="message" rows="5" cols="40" required></textarea>
            </div>

            <!-- Rating prompt -->
            <div class="contact-form-group">
                <label>Would you like to rate our website?</label>
                <div class="radio-group">
                    <label class="radio-option">
                        <input type="radio" name="want_to_rate" value="yes" id="rate_yes">
                        <span>Yes</span>
                    </label>
                    <label class="radio-option">
                        <input type="radio" name="want_to_rate" value="no" id="rate_no" checked>
                        <span>No</span>
                    </label>
                </div>
                
                <!-- Rating Slider (hidden by default) -->
                <div id="rating-container" class="rating-container">
                    <label for="rating">Rate Our Website:</label>
                    <input class="contact-form-range" type="range" id="rating" name="rating" min="1" max="5" value="3">
                </div>
            </div>

            <!-- Subscribe -->
            <div class="contact-form-group">
                <label><input type="checkbox" id="subscribe" name="subscribe" value="yes"> Subscribe to newsletter</label>
            </div>

            <!-- Preferred Response -->
            <div class="contact-form-group">
                <label for="response">Preferred Response Method:</label>
                <select class="contact-form-select" id="response" name="response">
                <option value="email">Email</option>
                <option value="phone">Phone</option>
                <option value="none">No response needed</option>
                </select>
            </div>

            <!-- Submit -->
            <div class="contact-form-group">
                <button class="contact-form-button" type="submit">Submit</button>
            </div>
        </form>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const rateYes = document.getElementById('rate_yes');
                const rateNo = document.getElementById('rate_no');
                const ratingContainer = document.getElementById('rating-container');
                
                // initial state
                ratingContainer.style.display = 'none';
                
                // toggle visibility
                rateYes.addEventListener('change', function() {
                    if (this.checked) {
                        ratingContainer.style.display = 'contents';
                    }
                });
                
                rateNo.addEventListener('change', function() {
                    if (this.checked) {
                        ratingContainer.style.display = 'none';
                    }
                });
            });
        </script>

        <div class="contact-container">
            <h1>Find us on social media!</h1>
            <div class="contact-content">
                <div class="contact-links">
                <a href="https://discord.gg/5uCWFvtbP4" target="_blank" class="contact-link" aria-label="Discord">
                    <img src="assets/icons/coloured/discord-icon.svg" alt="Discord">
                    <span>Discord</span>
                </a>
                <a href="https://www.reddit.com/r/cubingpanda/" target="_blank" class="contact-link" aria-label="Reddit">
                    <img src="assets/icons/coloured/reddit-icon.svg" alt="Reddit">
                    <span>Reddit</span>
                </a>
                <a href="https://www.instagram.com/cubingpandacommunity/" target="_blank" class="contact-link" aria-label="Instagram">
                    <img src="assets/icons/coloured/instagram-icon.svg" alt="Instagram">
                    <span>Instagram</span>
                </a>
                <a href="https://github.com/TheCubingPanda" target="_blank" class="contact-link" aria-label="GitHub">
                    <img src="assets/icons/coloured/github-icon.svg" alt="GitHub">
                    <span>GitHub</span>
                </a>
                <a href="https://www.tiktok.com/@cubingpandadiscord" target="_blank" class="contact-link" aria-label="TikTok">
                    <img src="assets/icons/coloured/tiktok-icon.svg" alt="TikTok">
                    <span>TikTok</span>
                </a>
                </div>
                <div class="contact-image">
                    <img src="assets/images/AISocialMediaPanda.png" alt="Panda" width="100">
                </div>
            </div>
        </div>
    </main>
    <?php include 'partials/footer.php'; ?>
</body>
</html>