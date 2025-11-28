<?php 

include 'db.php';

session_start();

// Check if user is logged in

$isLoggedIn = isLoggedIn();

$userName = $_SESSION['user_name'] ?? '';

?>

<!doctype html>

<html lang="en">

<head>

    <meta charset="utf-8">

    <title>Mavuno Organic Farm</title>

    <link rel="stylesheet" href="style.css">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="google-site-verification" content="llsNtQ0hz2Uqz8gRD83W_b4YiYsUykfNdj_xjcAwbPg" />

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

     

    <style>

        /* Reset & Base */

        * {

            box-sizing: border-box;

            margin: 0;

            padding: 0;

        }

        body {

            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;

            background: #f9fafb;

            color: #333;

            line-height: 1.6;

        }

        a {

            text-decoration: none;

            color: inherit;

        }

        h1, h2, h3 {

            margin: 0 0 0.5em 0;

            font-weight: 700;

        }

        p {

            margin: 0 0 1em 0;

        }

        /* Container */

        .container {

            max-width: 1200px;

            margin: 0 auto;

            padding: 0 20px 40px;

        }

        /* Modern Header */

        .site-header {

            background: linear-gradient(135deg, #2e7d32 0%, #1b5e20 100%);

            color: #fff;

            padding: 0;

            position: sticky;

            top: 0;

            z-index: 1000;

            box-shadow: 0 4px 20px rgba(0,0,0,0.15);

            border-bottom: 3px solid #4caf50;

        }

        .header-container {

            max-width: 1200px;

            margin: 0 auto;

            padding: 0 20px;

            display: flex;

            justify-content: space-between;

            align-items: center;

            height: 70px;

        }

        .branding {

            display: flex;

            align-items: center;

            gap: 12px;

        }

        .branding h1 {

            font-size: 1.5rem;

            letter-spacing: 0.5px;

            color: #e8f5e9;

            display: flex;

            align-items: center;

            gap: 10px;

        }

        .branding h1 i {

            color: #4caf50;

            font-size: 1.8rem;

        }

        /* Desktop Navigation */

        .desktop-nav {

            display: flex;

            gap: 5px;

            align-items: center;

        }

        .desktop-nav a {

            color: #e8f5e9;

            font-weight: 600;

            padding: 12px 20px;

            border-radius: 8px;

            transition: all 0.3s ease;

            position: relative;

            display: flex;

            align-items: center;

            gap: 8px;

        }

        .desktop-nav a:hover,

        .desktop-nav a:focus {

            background: rgba(255, 255, 255, 0.15);

            transform: translateY(-2px);

            outline: none;

        }

        .desktop-nav a::after {

            content: '';

            position: absolute;

            bottom: 0;

            left: 50%;

            width: 0;

            height: 2px;

            background: #4caf50;

            transition: all 0.3s ease;

            transform: translateX(-50%);

        }

        .desktop-nav a:hover::after {

            width: 70%;

        }

        /* User Dropdown */

        .user-dropdown {

            position: relative;

            display: flex;

            align-items: center;

            gap: 15px;

        }

        .user-welcome {

            color: #e8f5e9;

            font-weight: 600;

            background: rgba(255, 255, 255, 0.1);

            padding: 8px 16px;

            border-radius: 20px;

            display: flex;

            align-items: center;

            gap: 8px;

        }

        .dropdown-toggle {

            background: rgba(255, 255, 255, 0.9);

            color: #2e7d32;

            border: none;

            padding: 10px 15px;

            border-radius: 25px;

            font-weight: 600;

            cursor: pointer;

            display: flex;

            align-items: center;

            gap: 8px;

            transition: all 0.3s ease;

        }

        .dropdown-toggle:hover {

            background: #fff;

            transform: translateY(-2px);

            box-shadow: 0 4px 12px rgba(0,0,0,0.15);

        }

        .dropdown-menu {

            position: absolute;

            top: 100%;

            right: 0;

            background: #fff;

            border-radius: 12px;

            box-shadow: 0 8px 25px rgba(0,0,0,0.15);

            padding: 10px 0;

            min-width: 200px;

            opacity: 0;

            visibility: hidden;

            transform: translateY(-10px);

            transition: all 0.3s ease;

            z-index: 1000;

        }

        .dropdown-menu.active {

            opacity: 1;

            visibility: visible;

            transform: translateY(5px);

        }

        .dropdown-menu a {

            display: flex;

            align-items: center;

            gap: 10px;

            padding: 12px 20px;

            color: #333;

            font-weight: 500;

            transition: all 0.3s ease;

        }

        .dropdown-menu a:hover {

            background: #f8f9fa;

            color: #2e7d32;

        }

        .dropdown-menu a i {

            width: 16px;

            text-align: center;

        }

        /* Auth Buttons */

        .auth-buttons {

            display: flex;

            gap: 10px;

            align-items: center;

        }

        .auth-btn {

            padding: 10px 20px;

            border-radius: 25px;

            font-weight: 600;

            box-shadow: 0 4px 12px rgba(0,0,0,0.15);

            transition: all 0.3s ease;

            border: none;

            cursor: pointer;

            font-size: 0.9rem;

            display: flex;

            align-items: center;

            gap: 8px;

        }

        .login-btn {

            background: #fff;

            color: #2e7d32;

        }

        .login-btn:hover {

            background: #e8f5e9;

            transform: translateY(-2px);

        }

        .register-btn {

            background: linear-gradient(135deg, #4caf50, #45a049);

            color: white;

        }

        .register-btn:hover {

            background: linear-gradient(135deg, #45a049, #3d8b40);

            transform: translateY(-2px);

        }

        /* Mobile Menu */

        .mobile-menu-toggle {

            display: none;

            background: transparent;

            border: none;

            color: #e8f5e9;

            font-size: 1.5rem;

            cursor: pointer;

            padding: 8px;

            transition: all 0.3s ease;

        }

        .mobile-menu-toggle:hover {

            color: #4caf50;

        }

        .mobile-nav {

            position: fixed;

            top: 70px;

            left: 0;

            right: 0;

            bottom: 0;

            background: rgba(46, 125, 50, 0.98);

            backdrop-filter: blur(10px);

            z-index: 999;

            transform: translateX(-100%);

            transition: transform 0.3s ease;

            padding: 20px;

            overflow-y: auto;

        }

        .mobile-nav.active {

            transform: translateX(0);

        }

        .mobile-nav-section {

            margin-bottom: 30px;

        }

        .mobile-nav-section h3 {

            color: #e8f5e9;

            font-size: 1.1rem;

            margin-bottom: 15px;

            padding-bottom: 10px;

            border-bottom: 2px solid rgba(255,255,255,0.2);

        }

        .mobile-nav-links {

            display: flex;

            flex-direction: column;

            gap: 8px;

        }

        .mobile-nav-links a {

            color: #e8f5e9;

            padding: 15px 20px;

            border-radius: 10px;

            display: flex;

            align-items: center;

            gap: 12px;

            font-weight: 500;

            transition: all 0.3s ease;

            background: rgba(255,255,255,0.1);

        }

        .mobile-nav-links a:hover {

            background: rgba(255,255,255,0.2);

            transform: translateX(5px);

        }

        .mobile-auth-buttons {

            display: flex;

            flex-direction: column;

            gap: 10px;

            margin-top: 20px;

        }

        .mobile-auth-buttons .auth-btn {

            justify-content: center;

            text-align: center;

        }

        /* Hero Section */

        .hero {

            position: relative;

            height: 50vh;

            background: url("images/irrigation.webp") no-repeat center center/cover;

            display: flex;

            align-items: center;

            justify-content: center;

            color: #fff;

            text-align: center;

            margin-bottom: 40px;

        }

        .hero::after {

            content: "";

            position: absolute;

            inset: 0;

            background: rgba(0,0,0,0.45);

            z-index: 0;

        }

        .hero-content {

            position: relative;

            z-index: 1;

        }

        .hero h1 {

            font-size: 3.5rem;

            font-weight: 900;

            text-transform: uppercase;

            letter-spacing: 6px;

            text-shadow: 0 2px 8px rgba(0,0,0,0.7);

        }

        /* Modern Products Section */

        .products-section h2 {

            font-size: 2.5rem;

            margin-bottom: 30px;

            text-align: center;

            color: #2e7d32;

            position: relative;

            padding-bottom: 15px;

        }

        .products-section h2::after {

            content: '';

            position: absolute;

            bottom: 0;

            left: 50%;

            transform: translateX(-50%);

            width: 80px;

            height: 3px;

            background: linear-gradient(135deg, #4caf50, #2e7d32);

            border-radius: 2px;

        }

        .grid {

            display: grid;

            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));

            gap: 30px;

        }

        /* Modern Product Cards */

        .card {

            background: #fff;

            border-radius: 20px;

            box-shadow: 0 8px 25px rgba(0,0,0,0.1);

            padding: 0;

            display: flex;

            flex-direction: column;

            transition: all 0.3s ease;

            overflow: hidden;

            border: 1px solid #e8f5e9;

        }

        .card:hover {

            transform: translateY(-8px);

            box-shadow: 0 15px 35px rgba(0,0,0,0.15);

        }

        .card-img-container {

            height: 200px;

            overflow: hidden;

            position: relative;

        }

        .card img {

            width: 100%;

            height: 100%;

            object-fit: cover;

            transition: transform 0.3s ease;

        }

        .card:hover img {

            transform: scale(1.05);

        }

        .card-content {

            padding: 20px;

            flex-grow: 1;

            display: flex;

            flex-direction: column;

        }

        .card h3 {

            font-size: 1.3rem;

            color: #2e7d32;

            margin-bottom: 10px;

            font-weight: 700;

        }

        .price {

            font-weight: 700;

            color: #4caf50;

            margin-bottom: 15px;

            font-size: 1.3rem;

            background: #e8f5e9;

            padding: 5px 12px;

            border-radius: 20px;

            display: inline-block;

        }

        .order-form {

            margin-top: auto;

        }

        .order-form label {

            display: block;

            font-weight: 600;

            margin-bottom: 8px;

            font-size: 0.9rem;

            color: #555;

        }

        .order-form input,

        .order-form textarea {

            width: 100%;

            padding: 12px 15px;

            margin-bottom: 15px;

            border: 2px solid #e0e0e0;

            border-radius: 12px;

            font-size: 1rem;

            transition: all 0.3s ease;

            font-family: inherit;

        }

        .order-form input:focus,

        .order-form textarea:focus {

            border-color: #4caf50;

            box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);

            outline: none;

        }

        .order-form .btn {

            background: linear-gradient(135deg, #4caf50, #2e7d32);

            color: #fff;

            font-size: 1rem;

            padding: 14px 0;

            border: none;

            border-radius: 12px;

            cursor: pointer;

            font-weight: 700;

            transition: all 0.3s ease;

            width: 100%;

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 8px;

        }

        .order-form .btn:hover {

            background: linear-gradient(135deg, #45a049, #1b5e20);

            transform: translateY(-2px);

            box-shadow: 0 6px 15px rgba(76, 175, 80, 0.3);

        }

        /* Modern Login Prompt */

        .login-prompt {

            background: linear-gradient(135deg, #fff3cd, #ffeaa7);

            border: 2px solid #ffd54f;

            border-radius: 15px;

            padding: 20px;

            margin: 15px 0;

            text-align: center;

            box-shadow: 0 4px 12px rgba(255, 213, 79, 0.2);

        }

        .login-prompt p {

            margin: 0 0 15px 0;

            color: #856404;

            font-weight: 600;

        }

        .login-prompt-links {

            display: flex;

            gap: 10px;

            justify-content: center;

            flex-wrap: wrap;

        }

        .login-prompt-links a {

            color: #2e7d32;

            font-weight: 700;

            text-decoration: none;

            padding: 8px 16px;

            border-radius: 20px;

            background: rgba(46, 125, 50, 0.1);

            transition: all 0.3s ease;

            display: flex;

            align-items: center;

            gap: 5px;

        }

        .login-prompt-links a:hover {

            background: rgba(46, 125, 50, 0.2);

            transform: translateY(-2px);

        }

        /* Order Tracking Section */

        .order-tracking {

            max-width: 450px;

            margin: 50px auto 60px;

            background: #fff;

            padding: 30px 25px;

            border-radius: 20px;

            box-shadow: 0 8px 20px rgba(0,0,0,0.1);

            text-align: center;

        }

        .order-tracking h2 {

            font-size: 1.8rem;

            margin-bottom: 20px;

            color: #2e7d32;

        }

        .order-tracking input {

            width: 100%;

            padding: 12px 14px;

            border: 1px solid #ddd;

            border-radius: 12px;

            font-size: 1rem;

            outline: none;

            transition: border-color 0.3s ease, box-shadow 0.3s ease;

        }

        .order-tracking input:focus {

            border-color: #4f46e5;

            box-shadow: 0 0 0 3px rgba(79,70,229,0.2);

        }

        .order-tracking .btn {

            margin-top: 20px;

            background: linear-gradient(135deg, #2e7d32, #1b5e20);

            color: #fff;

            font-size: 1.1rem;

            padding: 14px 0;

            border: none;

            border-radius: 12px;

            cursor: pointer;

            font-weight: 700;

            width: 100%;

            transition: background 0.3s ease;

        }

        .order-tracking .btn:hover {

            background: linear-gradient(135deg, #256029, #144d1e);

        }

        /* Feedback Section */

        .feedback-section {

            max-width: 450px;

            margin: 0 auto 60px;

            padding: 30px 25px;

            background: #fff;

            border-radius: 20px;

            box-shadow: 0 8px 20px rgba(0,0,0,0.1);

            text-align: center;

        }

        .feedback-section h2 {

            font-size: 1.8rem;

            margin-bottom: 25px;

            color: #2e7d32;

        }

        .feedback-form {

            display: flex;

            flex-direction: column;

            gap: 20px;

        }

        .feedback-form label {

            font-weight: 600;

            font-size: 1rem;

            color: #444;

            text-align: left;

        }

        .feedback-form input,

        .feedback-form textarea {

            width: 100%;

            padding: 12px 14px;

            border: 1px solid #ddd;

            border-radius: 12px;

            font-size: 1rem;

            outline: none;

            transition: border-color 0.3s ease, box-shadow 0.3s ease;

        }

        .feedback-form input:focus,

        .feedback-form textarea:focus {

            border-color: #4f46e5;

            box-shadow: 0 0 0 3px rgba(79,70,229,0.2);

        }

        .feedback-form .btn {

            background: linear-gradient(135deg, #4f46e5, #6d28d9);

            color: #fff;

            font-size: 1.1rem;

            padding: 14px 0;

            border: none;

            border-radius: 12px;

            cursor: pointer;

            font-weight: 700;

            transition: background 0.3s ease, transform 0.2s ease;

        }

        .feedback-form .btn:hover {

            background: linear-gradient(135deg, #4338ca, #5b21b6);

            transform: translateY(-2px);

        }

        /* Floating WhatsApp Button */

        .whatsapp-float {

            position: fixed;

            width: 60px;

            height: 60px;

            bottom: 25px;

            right: 25px;

            background: #25D366;

            color: #fff;

            border-radius: 50%;

            box-shadow: 0 6px 15px rgba(0,0,0,0.2);

            display: flex;

            align-items: center;

            justify-content: center;

            z-index: 1000;

            transition: all 0.3s ease;

        }

        .whatsapp-float img {

            width: 30px;

            height: 30px;

        }

        .whatsapp-float:hover {

            transform: scale(1.1) translateY(-3px);

            background: #1ebe5d;

        }

        /* Footer Styles */

        .organic-footer {

            background-color: #2e7d32;

            color: #ecf0f1;

            padding: 40px 20px 20px;

            font-family: Arial, sans-serif;

            line-height: 1.6;

        }

        .footer-content {

            display: grid;

            grid-template-columns: repeat(3, 1fr);

            gap: 30px;

            max-width: 1200px;

            margin: 0 auto 30px;

            padding-bottom: 20px;

            border-bottom: 1px solid rgba(255, 255, 255, 0.1);

        }

        .section-title {

            color: #8cc63f;

            font-size: 1.1em;

            margin-bottom: 15px;

            border-left: 3px solid #8cc63f;

            padding-left: 10px;

        }

        .footer-section ul {

            list-style: none;

            padding: 0;

        }

        .footer-section ul li {

            margin-bottom: 8px;

        }

        .footer-section a {

            color: #bdc3c7;

            text-decoration: none;

            transition: color 0.3s;

        }

        .footer-section a:hover {

            color: #8cc63f;

        }

        .social-icons {

            display: flex;

            gap: 15px;

            margin-top: 15px;

        }

        .social-icons a {

            color: #ecf0f1;

            font-size: 1.5em;

            width: 35px;

            height: 35px;

            display: flex;

            align-items: center;

            justify-content: center;

            border: 1px solid #ecf0f1;

            border-radius: 50%;

            transition: background-color 0.3s, border-color 0.3s;

        }

        .social-icons a svg {

            fill: currentColor;

            width: 60%;

            height: 60%;

        }

        .social-icons a:hover {

            background-color: #8cc63f;

            border-color: #8cc63f;

            color: #2e7d32;

        }

        .footer-bottom {

            max-width: 1200px;

            margin: 0 auto;

            display: flex;

            justify-content: space-between;

            align-items: center;

            flex-wrap: wrap;

            font-size: 0.9em;

            color: #bdc3c7;

        }

        .footer-bottom p {

            margin: 5px 0;

        }

        .footer-bottom .legal-links a {

            color: #bdc3c7;

            text-decoration: none;

            transition: color 0.3s;

        }

        .footer-bottom .legal-links a:hover {

            color: #8cc63f;

        }

        /* Responsive Design */

        @media (max-width: 1024px) {

            .desktop-nav {

                display: none;

            }

            

            .mobile-menu-toggle {

                display: block;

            }

            

            .user-dropdown {

                display: none;

            }

            

            .auth-buttons {

                display: none;

            }

        }

        @media (min-width: 1025px) {

            .mobile-nav {

                display: none;

            }

        }

        @media (max-width: 900px) {

            .grid {

                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));

            }

        }

        @media (max-width: 768px) {

            .hero h1 {

                font-size: 2.8rem;

                letter-spacing: 4px;

            }

            

            .header-container {

                padding: 0 15px;

            }

            

            .branding h1 {

                font-size: 1.3rem;

            }

            .footer-content {

                grid-template-columns: 1fr;

                text-align: center;

            }

            .section-title {

                text-align: center;

                border-left: none;

                padding-left: 0;

            }

            .footer-section ul {

                margin: 0 auto;

                width: fit-content;

            }

            .social-icons {

                justify-content: center;

            }

            .footer-bottom {

                flex-direction: column;

                text-align: center;

            }

            .footer-bottom .legal-links {

                margin-top: 10px;

            }

        }

        @media (max-width: 600px) {

            .hero h1 {

                font-size: 2.2rem;

                letter-spacing: 3px;

            }

            

            .grid {

                grid-template-columns: 1fr;

            }

            

            .login-prompt-links {

                flex-direction: column;

            }

        }

    </style>

</head>

<body>

<header class="site-header">

    <div class="header-container">

        <div class="branding">

            <h1>

                <i class="fas fa-leaf"></i>

                Mavuno Organic Farm

            </h1>

        </div>

        

        <!-- Desktop Navigation -->

        <nav class="desktop-nav">

            <a href="#products-section">

                <i class="fas fa-shopping-basket"></i>

                Products

            </a>

            <a href="#order-tracking-section">

                <i class="fas fa-truck"></i>

                Track Order

            </a>

            <a href="#feedback-section">

                <i class="fas fa-comment"></i>

                Feedback

            </a>

            <a href="riders.php">

                <i class="fas fa-motorcycle"></i>

                Rider

            </a>

        </nav>

        

        <!-- Desktop User Area -->

        <div class="user-dropdown">

            <?php if ($isLoggedIn): ?>

                <span class="user-welcome">

                    <i class="fas fa-user"></i>

                    <?php echo htmlspecialchars($userName); ?>

                </span>

                <button class="dropdown-toggle" id="userDropdown">

                    <i class="fas fa-caret-down"></i>

                    Menu

                </button>

                <div class="dropdown-menu" id="dropdownMenu">

                    <a href="user_dashboard.php">

                        <i class="fas fa-tachometer-alt"></i>

                        My Dashboard

                    </a>

                    <a href="logout.php">

                        <i class="fas fa-sign-out-alt"></i>

                        Logout

                    </a>

                    <a href="admin_login.php">

                        <i class="fas fa-cog"></i>

                        Admin Panel

                    </a>

                </div>

            <?php else: ?>

                <div class="auth-buttons">

                    <a href="user_login.php" class="auth-btn login-btn">

                        <i class="fas fa-sign-in-alt"></i>

                        Login

                    </a>

                    <a href="user_register.php" class="auth-btn register-btn">

                        <i class="fas fa-user-plus"></i>

                        Register

                    </a>

                    <a href="admin_login.php" class="auth-btn login-btn">

                        <i class="fas fa-cog"></i>

                        Admin

                    </a>

                </div>

            <?php endif; ?>

        </div>

        

        <!-- Mobile Menu Toggle -->

        <button class="mobile-menu-toggle" id="mobileMenuToggle">

            <i class="fas fa-bars"></i>

        </button>

    </div>

    

    <!-- Mobile Navigation -->

    <nav class="mobile-nav" id="mobileNav">

        <div class="mobile-nav-section">

            <h3>Navigation</h3>

            <div class="mobile-nav-links">

                <a href="#products-section">

                    <i class="fas fa-shopping-basket"></i>

                    Products

                </a>

                <a href="#order-tracking-section">

                    <i class="fas fa-truck"></i>

                    Track Order

                </a>

                <a href="#feedback-section">

                    <i class="fas fa-comment"></i>

                    Feedback

                </a>

                <a href="riders.php">

                    <i class="fas fa-motorcycle"></i>

                    Rider

                </a>

            </div>

        </div>

        

        <div class="mobile-nav-section">

            <h3>Account</h3>

            <div class="mobile-nav-links">

                <?php if ($isLoggedIn): ?>

                    <a href="user_dashboard.php">

                        <i class="fas fa-tachometer-alt"></i>

                        My Dashboard

                    </a>

                    <a href="logout.php">

                        <i class="fas fa-sign-out-alt"></i>

                        Logout

                    </a>

                    <span style="color: #e8f5e9; padding: 15px 20px;">

                        <i class="fas fa-user"></i>

                        Welcome, <?php echo htmlspecialchars($userName); ?>

                    </span>

                <?php else: ?>

                    <a href="user_login.php">

                        <i class="fas fa-sign-in-alt"></i>

                        Login

                    </a>

                    <a href="user_register.php">

                        <i class="fas fa-user-plus"></i>

                        Register

                    </a>

                <?php endif; ?>

                <a href="admin_login.php">

                    <i class="fas fa-cog"></i>

                    Admin Panel

                </a>

            </div>

        </div>

    </nav>

</header>

<div class="hero">

    <div class="hero-content">

        <h1>Mavuno Farm</h1>

    </div>

</div>

<main class="container">

    <section id="products-section" class="products-section">

        <h2>Our Organic Products</h2>

        <div class="grid">

            <?php

            $res = $conn->query("SELECT * FROM products ORDER BY id ASC");

            while($p = $res->fetch_assoc()) {

                echo '<div class="card">';

                $img = htmlspecialchars($p['image_url']);

                echo '<div class="card-img-container">';

                if($img) {

                    echo '<img src="'. $img .'" alt="'.htmlspecialchars($p['name']).'">';

                } else {

                    echo '<img src="https://via.placeholder.com/300x200/4caf50/ffffff?text='.urlencode($p['name']).'" alt="'.htmlspecialchars($p['name']).'">';

                }

                echo '</div>';

                echo '<div class="card-content">';

                echo '<h3>'.htmlspecialchars($p['name']).'</h3>';

                echo '<p class="price">KSh '.number_format($p['price'],2).' / '.htmlspecialchars($p['unit']).'</p>';

                

                if (!$isLoggedIn) {

                    echo '<div class="login-prompt">';

                    echo '<p>Please login or register to place orders</p>';

                    echo '<div class="login-prompt-links">';

                    echo '<a href="user_login.php"><i class="fas fa-sign-in-alt"></i>Login</a>';

                    echo '<a href="user_register.php"><i class="fas fa-user-plus"></i>Register</a>';

                    echo '</div>';

                    echo '</div>';

                } else {

                    echo '<form method="POST" action="process_order.php" class="order-form">';

                    echo '<input type="hidden" name="product_id" value="'.$p['id'].'">';

                    echo '<input type="hidden" name="product_name" value="'.htmlspecialchars($p['name']).'">';

                    echo '<input type="hidden" name="product_price" value="'.$p['price'].'">';

                    echo '<label>Quantity</label>';

                    echo '<input type="text" name="quantity" placeholder="e.g. 2kg or 3 crates" required>';

                    echo '<label>Delivery Address</label>';

                    echo '<textarea name="delivery_address" rows="2" placeholder="Enter your complete delivery address" required></textarea>';

                    echo '<label>Preferred Delivery Date</label>';

                    echo '<input type="date" name="delivery_date" min="'.date('Y-m-d').'" required>';

                    echo '<label>Special Instructions (Optional)</label>';

                    echo '<textarea name="special_instructions" rows="2" placeholder="Any special delivery instructions"></textarea>';

                    echo '<button type="submit" class="btn">';

                    echo '<i class="fas fa-shopping-cart"></i>';

                    echo 'Place Order';

                    echo '</button>';

                    echo '</form>';

                }

                echo '</div>';

                echo '</div>';

            }

            ?>

        </div>

    </section>

    <section id="order-tracking-section" class="order-tracking">

        <h2>Track Your Order</h2>

        <form method="POST" action="track_order.php">

            <input type="text" name="tracking_code" placeholder="Enter your tracking code" required>

            <button type="submit" class="btn">Track Order</button>

        </form>

        <?php if (!$isLoggedIn): ?>

            <p style="margin-top: 15px; font-size: 0.9rem; color: #666;">

                Don't have a tracking code? <a href="user_login.php">Login to view your orders</a>

            </p>

        <?php endif; ?>

    </section>

    <section id="feedback-section" class="feedback-section">

        <h2>Give Feedback</h2>

        <form method="POST" action="feedback.php" class="feedback-form">

            <label>

                Name

                <input type="text" name="name" required>

            </label>

            <label>

                Message

                <textarea name="message" rows="3" required></textarea>

            </label>

            <button type="submit" class="btn">Submit</button>

        </form>

    </section>

    <a href="https://wa.me/254706389206?text=Hello%20Mavuno%20Farm,%20I%20would%20like%20to%20inquire%20about%20your%20products" target="_blank" class="whatsapp-float" aria-label="Chat on WhatsApp">

        <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp" />

    </a>

</main>

<footer class="organic-footer">

    <div class="footer-content">

        <div class="footer-section links-section">

            <h4 class="section-title">Quick Links</h4>

            <ul>

                <li><a href="about.php">About Us</a></li>

                <li><a href="#products-section">Our Products</a></li>

                <li><a href="#order-tracking-section">Track order</a></li>

                <li><a href="#feedback-section">Feedback</a></li>

                <?php if ($isLoggedIn): ?>

                    <li><a href="user_dashboard.php">My Dashboard</a></li>

                <?php else: ?>

                    <li><a href="user_register.php">Create Account</a></li>

                <?php endif; ?>

            </ul>

        </div>

        <div class="footer-section contact-section">

            <h4 class="section-title">Contact Us</h4>

            <p>

                Mavuno street, <br>

                Nairobi, Kenya

            </p>

            <p>

                Email: <a href="mailto:alembah1a@gmail.com">support@mavunoorganic.com</a><br>

                Phone: +254 706 389 206

            </p>

        </div>

        <div class="footer-section social-section">

            <h4 class="section-title">Follow Us</h4>

            <div class="social-icons">

                <a href="#" aria-label="Facebook">

                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">

                        <path d="M504 256C504 119 393 8 256 8S8 119 8 256c0 123.7 85.8 227.1 198.8 250.9V331.3h-58.2v-75.3h58.2v-56.1c0-57.9 35.5-89.5 87.2-89.5 24.8 0 49.3 4.4 49.3 4.4v54.7h-27.4c-26.6 0-35.7 16.5-35.7 34v43.4h61.2l-9.8 75.3h-51.4V506.9C418.2 483.1 504 379.7 504 256z"/>

                    </svg>

                </a>

                <a href="#" aria-label="Instagram">

                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">

                        <path d="M224 202.7c-52.9 0-95.8 42.8-95.8 95.8s42.8 95.8 95.8 95.8 95.8-42.8 95.8-95.8-42.8-95.8-95.8-95.8zm24.9 144.1h-49.8c-26.3 0-47.5-21.2-47.5-47.5s21.2-47.5 47.5-47.5h49.8c26.3 0 47.5 21.2 47.5 47.5s-21.2 47.5-47.5 47.5zm146.4-159.2c-15-15-40.4-15-55.4 0-15 15-15 40.4 0 55.4 15 15 40.4 15 55.4 0 15-15 15-40.4 0-55.4zm31.3 118.8c0-37.5-2.8-74.1-8.3-108.8-5.7-36.2-19.4-69.6-40.2-100.2-20.7-30.6-48.4-56.9-79.3-76.8-31-19.9-65.7-31.5-101.4-33.1-37.3-1.6-74.8-.4-111.4 3.7C86.7 18.6 57.3 32.7 34.4 56.4c-22.9 23.7-37 52.8-41.1 85.5-4.1 36.6-5.3 74.1-3.7 111.4 1.6 35.7 13.2 70.4 33.1 101.4 19.9 31 46.2 58.7 76.8 79.3 30.6 20.7 63.9 34.4 100.2 40.2 34.6 5.5 71.1 8.3 108.8 8.3 37.7 0 74.4-2.8 109.1-8.3 36.2-5.7 69.6-19.4 100.2-40.2 30.6-20.7 56.9-48.4 76.8-79.3 19.9-31 31.5-65.7 33.1-101.4 1.6-37.3.4-74.8-3.7-111.4zM400 256c0 13.3 0 26.6-1.1 39.8-1.5 17.5-6.1 34.7-13.7 50.9-7.5 16.2-17.6 31.1-30.5 44-12.8 13-27.7 23-44 30.5-16.2 7.5-33.4 12.1-50.9 13.7-13.2 1.1-26.5 1.1-39.8 1.1s-26.6 0-39.8-1.1c-17.5-1.5-34.7-6.1-50.9-13.7-16.2-7.5-31.1-17.6-44-30.5-13-12.8-23-27.7-30.5-44-7.5-16.2-12.1-33.4-13.7-50.9-1.1-13.2-1.1-26.5-1.1-39.8s0-26.6 1.1-39.8c1.5-17.5 6.1-34.7 13.7-50.9 7.5-16.2 17.6-31.1 30.5-44 12.8-13 27.7-23 44-30.5 16.2-7.5 33.4-12.1 50.9-13.7 13.2-1.1 26.5-1.1 39.8-1.1s26.6 0 39.8 1.1c17.5 1.5 34.7 6.1 50.9 13.7 16.2 7.5 31.1 17.6 44 30.5 13 12.8 23 27.7 30.5 44 7.5 16.2 12.1 33.4 13.7 50.9 1.1 13.2 1.1 26.5 1.1 39.8z"/>

                    </svg>

                </a>

                <a href="#" aria-label="Twitter/X">

                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">

                        <path d="M389.2 48h70.6L305.6 224.2 487 464H398.8L257.9 299.7 114.9 464H38.8L197.8 281.8 40 48h94.7L241.9 197.9 389.2 48zM364.4 421.8h39v-47.3h-39v47.3zM100.9 91.8h-39v47.3h39v-47.3z"/>

                    </svg>

                </a>

                <a href="#" aria-label="LinkedIn">

                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">

                        <path d="M416 32H32C14.3 32 0 46.3 0 64v384c0 17.7 14.3 32 32 32h384c17.7 0 32-14.3 32-32V64c0-17.7-14.3-32-32-32zM128 416H64V192h64v224zm-32-264c-22.1 0-40-17.9-40-40s17.9-40 40-40 40 17.9 40 40-17.9 40-40 40zm288 264h-64V288c0-17.7-14.3-32-32-32s-32 14.3-32 32v128h-64V192h64v22.8c9.3-15.6 26.6-32.8 59.2-32.8 45.3 0 81.8 36.5 81.8 81.8V416z"/>

                    </svg>

                </a>

            </div>

        </div>

    </div>

    <div class="footer-bottom">

        <p>&copy; 2023 Mavuno Organic Farm. All Rights Reserved.</p>

        <div class="legal-links">

            <a href="/privacy">Privacy Policy</a> |

            <a href="/terms">Terms of Service</a>

        </div>

    </div>

</footer>

<script>

    // Mobile menu toggle

    const mobileMenuToggle = document.getElementById('mobileMenuToggle');

    const mobileNav = document.getElementById('mobileNav');

    

    mobileMenuToggle.addEventListener('click', () => {

        mobileNav.classList.toggle('active');

        const icon = mobileMenuToggle.querySelector('i');

        if (mobileNav.classList.contains('active')) {

            icon.className = 'fas fa-times';

        } else {

            icon.className = 'fas fa-bars';

        }

    });

    // User dropdown toggle

    const userDropdown = document.getElementById('userDropdown');

    const dropdownMenu = document.getElementById('dropdownMenu');

    

    if (userDropdown) {

        userDropdown.addEventListener('click', (e) => {

            e.stopPropagation();

            dropdownMenu.classList.toggle('active');

        });

        // Close dropdown when clicking outside

        document.addEventListener('click', () => {

            dropdownMenu.classList.remove('active');

        });

        // Prevent dropdown from closing when clicking inside

        dropdownMenu.addEventListener('click', (e) => {

            e.stopPropagation();

        });

    }

    // Close mobile menu when clicking on links

    mobileNav.querySelectorAll('a').forEach(link => {

        link.addEventListener('click', () => {

            mobileNav.classList.remove('active');

            mobileMenuToggle.querySelector('i').className = 'fas fa-bars';

        });

    });

    // Close mobile menu when clicking outside

    document.addEventListener('click', (e) => {

        if (!mobileNav.contains(e.target) && !mobileMenuToggle.contains(e.target)) {

            mobileNav.classList.remove('active');

            mobileMenuToggle.querySelector('i').className = 'fas fa-bars';

        }

    });

    // Close dropdowns when pressing escape key

    document.addEventListener('keydown', (e) => {

        if (e.key === 'Escape') {

            if (dropdownMenu) dropdownMenu.classList.remove('active');

            mobileNav.classList.remove('active');

            if (mobileMenuToggle) mobileMenuToggle.querySelector('i').className = 'fas fa-bars';

        }

    });

</script>

</body>

</html>