<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- SEO -->
    <title>Thesa Shane Yulo | Frontend Developer & IT Student</title>
    <meta name="description" content="Portfolio of Thesa Shane Yulo — 3rd year IT student and frontend developer from the Philippines. Specializing in PHP, MySQL, HTML, CSS, JavaScript, and UI/UX design.">
    <meta name="keywords" content="Thesa Shane Yulo, frontend developer, IT student, Philippines, PHP, MySQL, web developer, portfolio">
    <meta name="author" content="Thesa Shane Yulo">
    <meta name="robots" content="index, follow">

    <!-- Open Graph -->
    <meta property="og:title" content="Thesa Shane Yulo | Frontend Developer">
    <meta property="og:description" content="3rd year IT student crafting clean, responsive web experiences.">
    <meta property="og:type" content="website">
    <meta property="og:image" content="THESA.png">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav id="navbar">
    <div class="logo">THES<span>A</span></div>
    <div class="nav-links">
        <a href="#home">Home</a>
        <a href="#about">About</a>
        <a href="#skills">Skills</a>
        <a href="#projects">Projects</a>
        <a href="#services">Services</a>
        <a href="#contact" class="nav-cta">Hire Me</a>
    </div>
    <div class="hamburger" id="hamburger" onclick="toggleMenu()">
        <span></span><span></span><span></span>
    </div>
</nav>

<!-- Mobile Nav -->
<div class="mobile-nav" id="mobileNav">
    <a href="#home" onclick="closeMenu()">Home</a>
    <a href="#about" onclick="closeMenu()">About</a>
    <a href="#skills" onclick="closeMenu()">Skills</a>
    <a href="#projects" onclick="closeMenu()">Projects</a>
    <a href="#services" onclick="closeMenu()">Services</a>
    <a href="#contact" onclick="closeMenu()">Contact</a>
</div>
