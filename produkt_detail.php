<?php
require_once 'db.php';


$produkt_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($produkt_id <= 0) {
    header("Location: produkt_liste.php");
    exit;
}


$sql = "SELECT a.*, k.bezeichnung AS kategorie
        FROM artikel a
        LEFT JOIN kategorie k ON a.kid = k.kid
        WHERE a.id = :id";

$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $produkt_id]);
$produkt = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$produkt) {
    die("Produkt nicht gefunden.");
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($produkt['titel']) ?> | Details</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="app-layout">

        <aside class="app-sidebar">
            <div class="brand-logo brand-dark mb-12">
                <img src="bilder/logo.png" alt="Logo">
                <span>Flohmarkt</span>
            </div>
            <nav>
                <a href="produkt_liste.php" class="nav-link">Kollektion</a>
                <a href="produkt_erstellen.php" class="nav-link">Neues Inserat</a>
                <a href="abmelden.php" class="nav-link">Abmelden</a>
            </nav>
        </aside>

        <main class="app-main">
            <a href="produkt_liste.php" class="back-link">
                <span>←</span> Zurück zur Übersicht
            </a>

            <div class="detail-grid">
                
                <div class="image-section">
                    <?php if (!empty($produkt['bild_pfad'])): ?>
                        <img src="<?= htmlspecialchars($produkt['bild_pfad']) ?>" class="product-image-large" alt="<?= htmlspecialchars($produkt['titel']) ?>">
                    <?php else: ?>
                        <div class="image-placeholder">
                            📷
                        </div>
                    <?php endif; ?>
                </div>

                <div class="info-section">
                    <span class="category-badge">
                        <?= htmlspecialchars($produkt['kategorie'] ?? 'Allgemein') ?>
                    </span>
                    
                    <h1 class="detail-title"><?= htmlspecialchars($produkt['titel']) ?></h1>
                    
                    <div class="detail-desc">
                        <?= nl2br(htmlspecialchars($produkt['beschreibung'] ?? 'Keine Beschreibung verfügbar.')) ?>
                    </div>

                    <div class="price-box">
                        <div class="price-label">Preisvorstellung</div>
                        <div class="price-tag"><?= number_format($produkt['preis'], 2, ',', '.') ?> €</div>
                        
                        <button class="btn btn-primary w-full p-4 mt-4">
                            Verkäufer kontaktieren
                        </button>
                    </div>
                </div>

            </div>
        </main>
    </div>

</body>
</html>
