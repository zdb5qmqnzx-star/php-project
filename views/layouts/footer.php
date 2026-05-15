</main>

    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a href="<?= BASE_URL ?>/" class="logo">
                        <span class="logo-icon">VP</span>
                        <span class="logo-text">VoyagePlan</span>
                    </a>
                    <p class="footer-tagline">Votre partenaire pour des voyages inoubliables au Maroc et au-delà.</p>
                </div>
                <div class="footer-links">
                    <h4>Destinations</h4>
                    <ul>
                        <li><a href="<?= BASE_URL ?>/destination/1">Marrakech</a></li>
                        <li><a href="<?= BASE_URL ?>/destination/2">Essaouira</a></li>
                        <li><a href="<?= BASE_URL ?>/destination/3">Casablanca</a></li>
                        <li><a href="<?= BASE_URL ?>/destination/4">Fès</a></li>
                    </ul>
                </div>
                <div class="footer-links">
                    <h4>Services</h4>
                    <ul>
                        <li><a href="<?= BASE_URL ?>/hotels">Hôtels</a></li>
                        <li><a href="<?= BASE_URL ?>/restaurants">Restaurants</a></li>
                        <li><a href="<?= BASE_URL ?>/transports">Transports</a></li>
                        <li><a href="<?= BASE_URL ?>/budget-planner">Planificateur</a></li>
                    </ul>
                </div>
                <div class="footer-links">
                    <h4>Compte</h4>
                    <ul>
                        <?php if (isLoggedIn()): ?>
                            <li><a href="<?= BASE_URL ?>/profile">Mon Profil</a></li>
                            <li><a href="<?= BASE_URL ?>/cart">Panier</a></li>
                            <li><a href="<?= BASE_URL ?>/logout">Déconnexion</a></li>
                        <?php else: ?>
                            <li><a href="<?= BASE_URL ?>/login">Connexion</a></li>
                            <li><a href="<?= BASE_URL ?>/register">S'inscrire</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> VoyagePlan. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <script src="http://localhost/projetphp/assets/js/main.js"></script>
</body>
</html>