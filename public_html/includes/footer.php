<!-- =========================
FOOTER
========================= -->

<footer>

    <div class="container footer-container">

        <!-- LOGO -->
        <div class="footer-logo">

            <img src="assets/uploads/images/logo.png" alt="SUBUCO Logo">

            <h3>SUBUCO</h3>

            <p>Retreat & Hospitality Center</p>

        </div>

        <!-- LINKS -->
        <div class="footer-links">

            <h4>Quick Links</h4>

            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="blog.php">Blogs</a></li>
                <li><a href="index.php#services">Services</a></li>
                <li><a href="index.php#book">Book</a></li>
                <li><a href="index.php#contact">Contact</a></li>
            </ul>

        </div>

        <!-- CONTACT -->
        <div class="footer-contact">

            <h4>Contact</h4>

            <p>+250 788 000 000</p>
            <p>info@subuco.rw</p>
            <p>Kigali, Rwanda</p>

        </div>

    </div>

    <!-- BOTTOM -->
    <div class="footer-bottom">

        <p>
            © <?php echo date("Y"); ?>
            SUBUCO Retreat & Hospitality Center. All Rights Reserved.
        </p>

    </div>

</footer>

<!-- =========================
MOBILE MENU FIX SCRIPT
========================= -->

<script>
const toggle = document.getElementById("menu-toggle");
const nav = document.getElementById("nav-menu");

toggle.addEventListener("click", () => {
    nav.classList.toggle("active");
});
</script>

</body>
</html>