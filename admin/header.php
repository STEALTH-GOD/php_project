<?php 
session_start(); 
include('../server/connection.php');
// Redirect to login page if admin is not logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('location: login.php');
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
    <div class="dashboard">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="logo">
                <img src="../assets/images/logo.png" alt="logo" style="width: 50px; height: 50px; border-radius: 50%;" alt="logo">
                <h2>CookwareCove</h2>
                <h4>Admin Panel</h4>
            </div>
            <ul class="nav-links">
                <li><a href="index.php"><i class="fas fa-tachometer-alt"></i>Dashboard</a></li>
                <li><a href="orders.php"><i class="fas fa-shopping-cart"></i>Orders</a></li>
                <li><a href="products.php"><i class="fas fa-box"></i>Products</a></li>
                <li><a href="add_product.php"><i class="fas fa-plus"></i>Add Product</a></li>
                <li><a href="users.php"><i class="fas fa-users"></i>Users</a></li>
                <li><a href="account.php"><i class="fas fa-user"></i>Account</a></li>
                <li><a href="logout.php?logout=1"><i class="fas fa-sign-out-alt"></i>Logout</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <header class="header">
                <button class="hamburger" onclick="toggleSidebar()">&#9776;</button>
            </header>