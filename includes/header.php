<?php
/**
 * Shared Header with Navigation
 * Includes Bootstrap and MVCC branding
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MVCC - VentureHub</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom Styles -->
    <style>
        :root {
            --mvcc-maroon: #7a003c;
            --mvcc-gold: #fdbf57;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        /* Header & Navbar Styles */
        .navbar {
            background-color: var(--mvcc-maroon);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
            color: var(--mvcc-gold) !important;
            letter-spacing: 1px;
        }
        
        .nav-link {
            color: #ffffff !important;
            margin-left: 15px;
            transition: color 0.3s ease;
        }
        
        .nav-link:hover {
            color: var(--mvcc-gold) !important;
        }
        
        .nav-link.active {
            color: var(--mvcc-gold) !important;
            border-bottom: 2px solid var(--mvcc-gold);
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, var(--mvcc-maroon) 0%, #5a0028 100%);
            color: white;
            padding: 60px 20px;
            text-align: center;
        }
        
        .hero h1 {
            font-weight: bold;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .hero p {
            font-size: 1.2rem;
            color: var(--mvcc-gold);
        }
        
        /* Main Content */
        .container-main {
            margin-top: 40px;
            margin-bottom: 40px;
        }
        
        /* Buttons */
        .btn-mvcc {
            background-color: var(--mvcc-maroon);
            border-color: var(--mvcc-maroon);
            color: white;
        }
        
        .btn-mvcc:hover {
            background-color: #5a0028;
            border-color: #5a0028;
            color: var(--mvcc-gold);
        }
        
        .btn-mvcc-outline {
            color: var(--mvcc-maroon);
            border-color: var(--mvcc-maroon);
        }
        
        .btn-mvcc-outline:hover {
            background-color: var(--mvcc-maroon);
            border-color: var(--mvcc-maroon);
            color: white;
        }
        
        /* Headings */
        h2, h3, h4, h5, h6 {
            color: var(--mvcc-maroon);
        }
        
        /* Cards */
        .card {
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        
        .card-header {
            background-color: var(--mvcc-maroon);
            color: white;
        }
        
        /* Alerts */
        .alert-success {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
        }
        
        .alert-error {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="/">🚀 VentureHub</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="/pages/members/">Members</a></li>
                    <li class="nav-item"><a class="nav-link" href="/pages/events/">Events</a></li>
                    <li class="nav-item"><a class="nav-link" href="/pages/partners-exec/">Team</a></li>
                    <li class="nav-item"><a class="nav-link" href="/plan.html">Plan</a></li>
                    <li class="nav-item"><a class="nav-link" href="/pages/admin/login.php">Admin</a></li>
                </ul>
            </div>
        </div>
    </nav>
