<?php
if(!isset($pageTitle)){
    $pageTitle = "SUBUCO Retreat & Hospitality Center";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?php echo $pageTitle; ?></title>

<link rel="icon" href="assets/uploads/images/logo.png">
<link rel="stylesheet" href="assets/css/styles.css">

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>

<body>

<header>

    <div class="container navbar">

        <!-- LOGO -->
        <a href="index.php" class="logo-area">

            <img src="assets/uploads/images/logo.png" alt="SUBUCO Logo">

            <div>
                <h2>SUBUCO</h2>
                <span>Retreat & Hospitality Center</span>
            </div>

        </a>

        <!-- HAMBURGER -->
        <div class="menu-toggle" id="menu-toggle">
            ☰
        </div>

        <!-- NAV -->
        <nav id="nav-menu">

            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="blog.php">Blogs</a></li>
                <li><a href="index.php#about">About</a></li>
                <li><a href="gallery.php">Gallery</a></li>
                <li><a href="index.php#services">Services</a></li>
                <li><a href="announcements.php">Announcements</a></li>
                <li><a href="contacts.php">Contact</a></li>
            </ul>

        </nav>

    </div>

</header>