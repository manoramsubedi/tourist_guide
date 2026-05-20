<?php if (!isset($admin_page)) $admin_page = ''; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($admin_page); ?> | Admin Panel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <a href="../index.php" class="sidebar-logo">
                    <i class="fas fa-mountain"></i>
                    <span>Nepal<strong>Guide</strong></span>
                </a>
                <span class="sidebar-badge">Admin</span>
            </div>
            <nav class="sidebar-nav">
                <a href="index.php" class="sidebar-link <?php echo $admin_page === 'Dashboard' ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="destinations.php" class="sidebar-link <?php echo $admin_page === 'Destinations' ? 'active' : ''; ?>">
                    <i class="fas fa-map-marked-alt"></i> Destinations
                </a>
                <a href="hotels.php" class="sidebar-link <?php echo $admin_page === 'Hotels' ? 'active' : ''; ?>">
                    <i class="fas fa-hotel"></i> Hotels
                </a>
                <a href="transportation.php" class="sidebar-link <?php echo $admin_page === 'Transportation' ? 'active' : ''; ?>">
                    <i class="fas fa-bus"></i> Transportation
                </a>
                <a href="attractions.php" class="sidebar-link <?php echo $admin_page === 'Attractions' ? 'active' : ''; ?>">
                    <i class="fas fa-star"></i> Attractions
                </a>
                <a href="categories.php" class="sidebar-link <?php echo $admin_page === 'Categories' ? 'active' : ''; ?>">
                    <i class="fas fa-tags"></i> Categories
                </a>
                <div class="sidebar-divider"></div>
                <a href="../index.php" class="sidebar-link">
                    <i class="fas fa-globe"></i> View Site
                </a>
                <a href="logout.php" class="sidebar-link sidebar-link-danger">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="admin-main">
            <header class="admin-topbar">
                <button class="sidebar-toggle" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h2><?php echo htmlspecialchars($admin_page); ?></h2>
                <div class="topbar-right">
                    <span class="admin-name"><i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?></span>
                </div>
            </header>
            <main class="admin-content">
