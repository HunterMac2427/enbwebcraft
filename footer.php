    <!-- Footer -->
    <footer class="enb-footer">
        <div class="enb-wrapper enb-footer-inner">
            <div class="enb-footer-brand">
                <img src="<?php echo esc_url(enb_get_logo_url()); ?>" alt="<?php bloginfo('name'); ?>" class="enb-footer-logo">
                <p class="enb-footer-tagline">Handcrafted in Orlando, FL</p>
            </div>
            <nav class="enb-footer-nav">
                <ul>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#work">Work</a></li>
                    <li><a href="#process">How It Works</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="https://calendar.app.google/39NoczYMnA7PuEYVA" target="_blank" rel="noopener">Book a Call</a></li>
                </ul>
            </nav>
            <div class="enb-footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> ENB Webcraft. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        const toggle = document.querySelector('.enb-mobile-toggle');
        const mobileNav = document.querySelector('.enb-mobile-nav');

        toggle.addEventListener('click', function() {
            this.classList.toggle('active');
            mobileNav.classList.toggle('open');
            document.body.classList.toggle('nav-open');
        });

        document.querySelectorAll('.enb-mobile-nav a').forEach(function(link) {
            link.addEventListener('click', function() {
                toggle.classList.remove('active');
                mobileNav.classList.remove('open');
                document.body.classList.remove('nav-open');
            });
        });

        // Scroll reveal animation
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('revealed');
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.enb-card, .enb-process-step, .enb-portfolio-item, .enb-pipeline-step, .enb-about-point').forEach(function(el) {
            el.classList.add('reveal');
            observer.observe(el);
        });
    </script>

    <?php wp_footer(); ?>
</body>
</html>
