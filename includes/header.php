<?php
if (!isset($site)) { include __DIR__ . '/data.php'; }
$page_title = $page_title ?? ($site['name'] . ' | Consultoría Empresarial');
$page_description = $page_description ?? $site['description'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($page_description); ?>">
    <link rel="icon" type="image/png" href="favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<header class="site-header" id="site-header">
    <div class="container nav">
        <a href="#inicio" class="logo" aria-label="SERRANTO inicio">
            <span class="logo-main">SERRANTO</span>
            <span class="logo-sub">S.A. DE C.V.</span>
        </a>
        <button class="nav-toggle" id="navToggle" aria-label="Abrir menú" aria-expanded="false" aria-controls="navMenu">
            <span></span><span></span><span></span>
        </button>
        <nav class="nav-menu" id="navMenu" aria-label="Navegación principal">
            <ul class="nav-links">
                <?php foreach ($nav as $item): ?>
                    <li><a class="nav-link" href="<?php echo htmlspecialchars($item['href']); ?>"><?php echo htmlspecialchars($item['label']); ?></a></li>
                <?php endforeach; ?>
            </ul>
            <a class="btn btn-sm nav-cta" href="#contacto">Cotiza tu trámite</a>
        </nav>
    </div>
</header>
