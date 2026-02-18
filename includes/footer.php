<?php if(isset($mysqli)) $mysqli->close(); ?>

<footer>
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 3rem; margin-bottom: 2rem;">
            <div>
                <h3 style="font-family: var(--font-heading); font-size: 1.25rem; font-weight: 700; margin-bottom: 1rem;">KAYAKSHOP</h3>
                <p style="color: var(--gray-300); line-height: 1.8;">Votre spécialiste en kayaks de qualité premium.</p>
            </div>
            <div>
                <h4 style="font-weight: 600; margin-bottom: 1rem;">Navigation</h4>
                <ul style="line-height: 2;">
                    <li><a href="/php_exam/index.php">Boutique</a></li>
                    <li><a href="/php_exam/register.php">Inscription</a></li>
                    <li><a href="/php_exam/login.php">Connexion</a></li>
                </ul>
            </div>
            <div>
                <h4 style="font-weight: 600; margin-bottom: 1rem;">Contact</h4>
                <p style="color: var(--gray-300); line-height: 1.8;">
                    Email: contact@kayakshop.fr<br>
                    Tél: +33 1 23 45 67 89
                </p>
            </div>
        </div>
        <div style="text-align: center; padding-top: 2rem; border-top: 1px solid rgba(255,255,255,0.1);">
            <p style="color: var(--gray-300);">&copy; <?php echo date('Y'); ?> KayakShop. Tous droits réservés.</p>
        </div>
    </div>
</footer>

</body>
</html>
