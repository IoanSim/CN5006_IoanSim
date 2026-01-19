<!-- NAVBAR -->
<nav class="navbar">
    <div class="logo">
        <a href="/prototype/public/pages/index.php">
            <img src="/prototype/public/assets/images/university-logo.png" alt="University Logo">
        </a>
    </div>
    
    <!-- Burger Menu Btn -->
    <button class="burger-menu" id="burgerMenu" aria-label="Toggle navigation">
        <span></span>
        <span></span>
        <span></span>
    </button>
    
    <ul class="nav-links" id="navLinks">
        <?php if (isset($_SESSION['user_id'])): ?>
            <li><a href="/prototype/public/pages/index.php">Αρχική</a></li>
            <li><a href="/prototype/public/pages/dashboard.php">Dashboard</a></li>
            <li><a href="/prototype/public/handlers/logout.php">Αποσύνδεση</a></li>
        <?php else: ?>
            <li><a href="/prototype/public/pages/index.php">Αρχική</a></li>
            <li><a href="/prototype/public/pages/register.php">Εγγραφή</a></li>
            <li><a href="/prototype/public/pages/login.php">Σύνδεση</a></li>
        <?php endif; ?>
    </ul>
</nav>
