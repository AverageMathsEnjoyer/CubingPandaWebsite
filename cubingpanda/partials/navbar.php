<nav>
        <a href="index.php" class="logo">
            <img src="assets/images/cubingpandalogo.png" alt="Logo">
            CubingPanda
        </a>

        <div class="nav-links" id="nav-links">
            <a href="about.php">About Us</a>
            <a href="features.php">Features</a>
            <a href="events.php">Events</a>
            <a href="faq.php">FAQ</a>
            <a href="contact.php">Contact</a>
        </div>

        <a href="https://discord.gg/5uCWFvtbP4" class="join-btn" id="join-btn" target="_blank">Join Us!</a>
        <!--Trigram for hamburger menu-->
        <button class="hamburger" id="hamburger">&#9776;</button>
    </nav>

    <!-- Mobile menu will be injected here -->

<script>
    const hamburger = document.getElementById('hamburger');
    const navLinks = document.getElementById('nav-links');
    const joinBtn = document.getElementById('join-btn');

    hamburger.addEventListener('click', () => {
        const isOpen = navLinks.classList.contains('mobile');
        if (!isOpen) {
            navLinks.classList.add('mobile');
            joinBtn.classList.add('mobile');
        } else {
            navLinks.classList.remove('mobile');
            joinBtn.classList.remove('mobile');
        }
    });
</script>
