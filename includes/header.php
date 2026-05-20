<?php if (!isset($page_title)) $page_title = 'Nepal Tourist Guide'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Explore Nepal's beautiful tourist destinations, hotels, transportation, and local attractions. Plan your perfect Nepal trip with our comprehensive tourist guide.">
    <title><?php echo htmlspecialchars($page_title); ?> | Nepal Tourist Guide</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="container nav-container">
            <a href="index.php" class="nav-logo">
                <i class="fas fa-mountain"></i>
                <span>Nepal<strong>Guide</strong></span>
            </a>

            <div class="nav-menu" id="navMenu">
                <a href="index.php" class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>">
                    <i class="fas fa-home"></i> Home
                </a>
                <a href="destinations.php" class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'destinations.php' || basename($_SERVER['PHP_SELF']) == 'destination.php') ? 'active' : ''; ?>">
                    <i class="fas fa-map-marked-alt"></i> Destinations
                </a>
                <a href="hotels.php" class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'hotels.php') ? 'active' : ''; ?>">
                    <i class="fas fa-hotel"></i> Hotels
                </a>
                <a href="transport.php" class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'transport.php') ? 'active' : ''; ?>">
                    <i class="fas fa-bus"></i> Transport
                </a>
            </div>

            <div class="nav-actions">
                <form action="search.php" method="GET" class="nav-search-form">
                    <div class="nav-search-box">
                        <input type="text" name="q" placeholder="Search destinations..." value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>" autocomplete="off">
                        <button type="submit"><i class="fas fa-search"></i></button>
                    </div>
                </form>
                <button class="nav-toggle" id="navToggle" aria-label="Toggle menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </nav>
    <div class="nav-spacer"></div>
