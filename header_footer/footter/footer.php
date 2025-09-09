<?php include '../includes/db.php'; ?>
<link rel="stylesheet" href="style.css">
<footer class="site-footer">
    <?php
    $stmt = $pdo->query("SELECT * FROM footer_company_info LIMIT 1");
    $company = $stmt->fetch();
    ?>

    <div class="footer-content">
        <!-- Bloc 1 : Logo + Présentation -->
        <div class="footer-col">
            <img src="<?= $company['logo_url'] ?>" alt="Logo" class="logo-footer" />
            <p><?= $company['description'] ?></p>
        </div>

        <!-- Bloc 2 : Contact -->
        <?php
        $stmt = $pdo->query("SELECT * FROM footer_contacts LIMIT 1");
        $contact = $stmt->fetch();
        ?>
        <div class="footer-col">
            <h4>Contact</h4>
            <p><strong>Adresse :</strong> <?= $contact['address'] ?></p>
            <p><strong>Téléphone :</strong> <?= $contact['phone'] ?></p>
            <p><strong>WhatsApp :</strong> <?= $contact['whatsapp'] ?></p>
            <p><strong>Email :</strong> <a href="mailto:<?= $contact['email'] ?>"><?= $contact['email'] ?></a></p>
            <a href="<?= $contact['google_map_link'] ?>" target="_blank">Voir sur Google Maps</a>
        </div>

       <!-- Bloc 3 : Liens regroupés -->
<div class="footer-col footer-links-organized">
    <div class="footer-links-grid">
        <?php
        $types = ['service', 'support', 'legal', 'sitemap'];
        foreach ($types as $type) {
            $stmt = $pdo->prepare("SELECT * FROM footer_links WHERE type = ? ORDER BY position ASC");
            $stmt->execute([$type]);
            $links = $stmt->fetchAll();
            if (count($links)) {
                echo "<div class='footer-link-group'>";
                echo "<h4>" . ucfirst($type) . "</h4><ul>";
                foreach ($links as $link) {
                    echo "<li><a href='{$link['url']}'>{$link['label']}</a></li>";
                }
                echo "</ul></div>";
            }
        }
        ?>
    </div>
</div>


        <!-- Bloc 4 : Réseaux sociaux -->
        <?php
        $stmt = $pdo->query("SELECT * FROM footer_socials");
        $socials = $stmt->fetchAll();
        ?>
        <div class="footer-col">
            <h4>Suivez-nous</h4>
            <div class="footer-socials">
                <?php foreach ($socials as $s): ?>
                    <a href="<?= $s['url'] ?>" target="_blank">
                        <i class="<?= $s['icon_class'] ?>"></i>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Bloc 5 : Newsletter -->
        <div class="footer-col">
            <h4>Newsletter</h4>
            <form action="newsletter-subscribe.php" method="post" class="footer-newsletter">
                <input type="text" name="full_name" placeholder="Votre nom" required>
                <input type="email" name="email" placeholder="Votre email" required>
                <button type="submit">S’inscrire</button>
            </form>
        </div>

        <!-- Bloc 6 : Légalité / Mentions -->
        <div class="footer-col">
            <?php
            $stmt = $pdo->query("SELECT * FROM footer_legal LIMIT 1");
            $legal = $stmt->fetch();
            ?>
            <p><?= $legal['legal_mentions'] ?></p>
            <p><?= $legal['privacy_policy'] ?></p>
        </div>

        <!-- Bloc 7 : Langues -->
        <div class="footer-col footer-languages">
            <?php
            $stmt = $pdo->query("SELECT * FROM footer_languages");
            $languages = $stmt->fetchAll();
            ?>
            Langue :
            <?php foreach ($languages as $lang): ?>
                <a href="?lang=<?= $lang['code'] ?>"<?= $lang['is_default'] ? ' style="font-weight:bold;"' : '' ?>>
                    <?= $lang['label'] ?>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Bloc 8 : Copyright -->
        <div class="footer-col">
            <p><?= $company['copyright'] ?></p>
        </div>
    </div>
</footer>
