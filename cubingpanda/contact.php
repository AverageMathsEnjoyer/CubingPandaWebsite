<?php
session_start();
define('DEBUG_MODE', true); // Set to false in production

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // CSRF Protection
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
        die("CSRF validation failed");
    }

    // Initialize error array
    $errors = [];
    
    // Validate inputs
    $name = trim($_POST['name'] ?? '');
    if (empty($name) || strlen($name) > 100) {
        $errors['name'] = 'Name must be 1-100 characters';
    }
    
    $email = trim($_POST['email'] ?? '');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Invalid email format';
    }
    
    $phone = preg_replace('/[^0-9]/', '', $_POST['phone'] ?? '');
    if (!empty($phone) && strlen($phone) > 20) {
        $errors['phone'] = 'Phone number too long';
    }
    
    $allowedPurposes = ['Question', 'Bug Report', 'Feedback', 'Partnership', 'Business Inquiry'];
    $purpose = '';
    if (!empty($_POST['purpose'])) {
        $selectedPurposes = array_intersect((array)$_POST['purpose'], $allowedPurposes);
        $purpose = implode(', ', $selectedPurposes);
    }
    
    $subject = substr(trim($_POST['subject'] ?? ''), 0, 200);
    $message = trim($_POST['message'] ?? '');
    if (empty($message)) {
        $errors['message'] = 'Message is required';
    }
    
    $rating = (int)($_POST['rating'] ?? 0);
    if ($rating < 1 || $rating > 5) {
        $errors['rating'] = 'Invalid rating value';
    }
    
    $subscribe = isset($_POST['subscribe']) ? 1 : 0;
    
    $allowedResponses = ['email', 'phone', 'none'];
    $response = in_array($_POST['response'] ?? '', $allowedResponses) ? $_POST['response'] : 'email';
    
    $timestamp = date('Y-m-d H:i:s');

    // Process if no errors
    if (empty($errors)) {
        
        $dbPath = "C:\\xampp\\data\\cubingpanda\\form-data\\contact_form.accdb";
        $connStr = "Driver={Microsoft Access Driver (*.mdb, *.accdb)};Dbq=$dbPath;";
        $conn = odbc_connect($connStr, '', ''); // creates the connection


        if (!$conn) {
            $responseMessage = "Database connection error";
            if (DEBUG_MODE) {
                $responseMessage .= ": " . odbc_errormsg();
            }
        } else {
            // SECURE SQL CONSTRUCTION FOR ACCESS
            // Escape function for Access (double up single quotes)
            function access_escape($value) {
                return str_replace("'", "''", $value);
            }
            
            // Build safe query
            $sql = sprintf(
                "INSERT INTO ContactSubmissions 
                (FullName, Email, Phone, Purpose, Subject, Message, Rating, Subscribe, PreferredResponse, SubmissionTime)
                VALUES (
                    '%s', '%s', '%s', '%s',
                    '%s', '%s', %d, %d, '%s', '%s'
                )",
                access_escape($name),
                access_escape($email),
                access_escape($phone),
                access_escape($purpose),
                access_escape($subject),
                access_escape($message),
                $rating,
                $subscribe,
                access_escape($response),
                $timestamp
            );

            $success = odbc_exec($conn, $sql);

            if ($success) {
                $responseMessage = "✅ Your message has been sent successfully.";
            } else {
                $responseMessage = "❌ Submission failed";
                if (DEBUG_MODE) {
                    $responseMessage .= ": " . odbc_errormsg($conn);
                }
            }
            odbc_close($conn);
        }
    }
}

// Generate new CSRF token for each form load
$csrf_token = bin2hex(random_bytes(32));
$_SESSION['csrf_token'] = $csrf_token;
?>

<?php
// contact.php metadata
$page_title = "CubingPanda | Contact Us";
$page_description = "Get in touch with the CubingPanda team. We'd love to hear from you — questions, feedback, or collaboration ideas!";
$page_url = "https://cubingpanda.com/contact";
$page_image = "https://cubingpanda.com/assets/contact-preview.png";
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
        $bannerImage = 'assets/images/AIHeartQuestion.png'; //  background-image: url('../assets/images/AIWallOfPandas.png');
        //$bannerSubtitle = 'About';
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
        <form method="POST" class="contact-form">
            <!-- CSRF Protection -->
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
            
            <h2 class="contact-form-title">Contact Us</h2>

            <!-- Name -->
            <div class="contact-form-group">
                <label for="name">Name (what should we call you):</label>
                <input class="contact-form-input <?= !empty($errors['name']) ? 'error' : '' ?>" 
                       type="text" id="name" name="name" required
                       value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                <?php if (!empty($errors['name'])): ?>
                    <div class="error-message"><?= htmlspecialchars($errors['name']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Email -->
            <div class="contact-form-group">
                <label for="email">Email Address:</label>
                <input class="contact-form-input <?= !empty($errors['email']) ? 'error' : '' ?>" 
                       type="email" id="email" name="email" required
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                <?php if (!empty($errors['email'])): ?>
                    <div class="error-message"><?= htmlspecialchars($errors['email']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Phone -->
            <div class="contact-form-group">
                <label for="phone">Phone Number (optional):</label>
                <input class="contact-form-input <?= !empty($errors['phone']) ? 'error' : '' ?>" 
                       type="tel" id="phone" name="phone"
                       value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                <?php if (!empty($errors['phone'])): ?>
                    <div class="error-message"><?= htmlspecialchars($errors['phone']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Purpose -->
            <div class="contact-form-group">
                <label>Purpose of Contact:</label><br>
                <?php
                $allowedPurposes = [
                    'Question', 'Bug Report', 
                    'Feedback', 'Partnership', 
                    'Business Inquiry'
                ];
                $selectedPurposes = isset($_POST['purpose']) 
                    ? (array)$_POST['purpose'] 
                    : [];
                ?>
                
                <?php foreach ($allowedPurposes as $option): ?>
                    <label>
                        <input type="checkbox" name="purpose[]" value="<?= htmlspecialchars($option) ?>"
                            <?= in_array($option, $selectedPurposes) ? 'checked' : '' ?>>
                        <?= htmlspecialchars($option) ?>
                    </label><br>
                <?php endforeach; ?>
            </div>

            <!-- Subject -->
            <div class="contact-form-group">
                <label for="subject">Subject:</label>
                <input class="contact-form-input" type="text" id="subject" name="subject"
                       value="<?= htmlspecialchars($_POST['subject'] ?? '') ?>">
            </div>

            <!-- Message -->
            <div class="contact-form-group">
                <label for="message">Message:</label>
                <textarea class="contact-form-textarea <?= !empty($errors['message']) ? 'error' : '' ?>" 
                          id="message" name="message" rows="5" required><?= 
                          htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                <?php if (!empty($errors['message'])): ?>
                    <div class="error-message"><?= htmlspecialchars($errors['message']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Rating -->
            <div class="contact-form-group">
                <label for="rating">Rate Our Website:</label>
                <input class="contact-form-range <?= !empty($errors['rating']) ? 'error' : '' ?>" 
                       type="range" id="rating" name="rating" min="1" max="5" 
                       value="<?= htmlspecialchars($_POST['rating'] ?? 3) ?>">
                <?php if (!empty($errors['rating'])): ?>
                    <div class="error-message"><?= htmlspecialchars($errors['rating']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Subscribe -->
            <div class="contact-form-group">
                <label>
                    <input type="checkbox" id="subscribe" name="subscribe" value="1"
                        <?= !empty($_POST['subscribe']) ? 'checked' : '' ?>>
                    Subscribe to newsletter
                </label>
            </div>

            <!-- Preferred Response -->
            <div class="contact-form-group">
                <label for="response">Preferred Response Method:</label>
                <select class="contact-form-select" id="response" name="response">
                    <?php
                    $options = [
                        'email' => 'Email',
                        'phone' => 'Phone',
                        'none' => 'No response needed'
                    ];
                    $selected = $_POST['response'] ?? 'email';
                    ?>
                    
                    <?php foreach ($options as $value => $label): ?>
                        <option value="<?= htmlspecialchars($value) ?>" 
                            <?= $selected === $value ? 'selected' : '' ?>>
                            <?= htmlspecialchars($label) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Submit -->
            <div class="contact-form-group">
                <button class="contact-form-button" type="submit">Submit</button>
            </div>
        </form>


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