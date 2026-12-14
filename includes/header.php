<?php
$pageTitle  = $pageTitle  ?? 'Purok Events & Budget Tracker';
$activePage = $activePage ?? '';
$fullName   = $_SESSION['full_name'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="navbar">
    <div class="nav-container">
        <a href="index.php" class="nav-brand">
            <span class="brand-logo">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
            </span>
            <span>
                <span class="brand-title">Purok Events</span>
                <span class="brand-sub">Budget Tracker</span>
            </span>
        </a>

        <nav class="nav-links">
            <a href="index.php" class="nav-link <?= $activePage === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
            <a href="create.php" class="nav-link <?= $activePage === 'create' ? 'active' : '' ?>">Schedule Event</a>
            <a href="logout.php" class="nav-link" title="Log out"><?= htmlspecialchars($fullName) ?> &bull; Logout</a>
        </nav>
    </div>
</header>

<main class="main-wrapper">
