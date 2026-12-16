<footer>
    <hr>
    <p>&copy; <?= date('Y') ?> JomJoin | KP34903 Web Technology | Group Project</p>
</footer>
<script>
    // Toggle mobile menu (Lab 03)
    const menuIcon = document.getElementById('menu-icon');
    const navLinks = document.getElementById('nav-links');
    if (menuIcon && navLinks) {
        menuIcon.onclick = () => navLinks.classList.toggle('active');
    }
    // Toggle admin sidebar submenu (Lab 05)
    document.querySelectorAll('.submenu-toggle').forEach(btn => {
        btn.addEventListener('click', () => btn.nextElementSibling.classList.toggle('show'));
    });
</script>
</body>
</html>
