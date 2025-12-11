<?php
// footer.php
// This file contains the footer and closing HTML tags
?>
        </main>
    </div>

    <footer class="footer">
        <p>&copy; 2025 FairClough Christian Academy - Student Information System. All rights reserved.</p>
    </footer>

    <script>
        // Simple interaction for menu items
        document.querySelectorAll('.menu-item').forEach(item => {
            item.addEventListener('click', function() {
                document.querySelector('.menu-item.active').classList.remove('active');
                this.classList.add('active');
            });
        });

        // Handle responsive menu on small screens
        function handleResponsiveMenu() {
            const menuItems = document.querySelectorAll('.menu-item span');
            
            if (window.innerWidth <= 768) {
                // For mobile view, show text labels
                menuItems.forEach(item => {
                    item.style.display = 'block';
                });
            } else if (window.innerWidth <= 992) {
                // For tablet view, hide text labels
                menuItems.forEach(item => {
                    item.style.display = 'none';
                });
            } else {
                // For desktop view, show text labels
                menuItems.forEach(item => {
                    item.style.display = 'block';
                });
            }
        }

        // Initial call
        handleResponsiveMenu();

        // Listen for window resize
        window.addEventListener('resize', handleResponsiveMenu);
    </script>
</body>
</html>