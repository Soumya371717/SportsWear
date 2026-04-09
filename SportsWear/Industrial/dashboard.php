<?php
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$email = $_SESSION['email'];
$login_time = $_SESSION['login_time'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SportsWear - Sports Equipment Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root {
            --primary: #FF6B35;
            --secondary: #00A8E8;
            --accent: #FFD166;
            --dark: #1A1A2E;
            --light: #F8F9FA;
            --success: #06D6A0;
            --flash: #EF476F;
        }

        body {
            background: linear-gradient(135deg, #1A1A2E 0%, #16213E 100%);
            color: white;
            line-height: 1.6;
        }

        /* User Info Bar */
        .user-info-bar {
            background: linear-gradient(135deg, #1A1A2E 0%, #16213E 100%);
            color: white;
            padding: 15px 0;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 101;
        }
        #closeModalBtn {
            display: block;
            margin: 25px auto 0;
            min-width: 180px;
            justify-content: center;
        }

        .user-info-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .user-details {
            display: flex;
            gap: 20px;
            align-items: center;
            flex-wrap: wrap;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            background: rgba(255, 255, 255, 0.15);
            padding: 8px 15px;
            border-radius: 20px;
            backdrop-filter: blur(5px);
        }

        .logout-btn {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 8px 20px;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
        }

        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        header {
            background: rgba(26, 26, 46, 0.9);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo i {
            color: var(--accent);
            font-size: 32px;
            text-shadow: 0 0 10px rgba(255, 209, 102, 0.5);
        }

        .logo h1 {
            font-size: 28px;
            color: white;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .logo span {
            color: var(--secondary);
            text-shadow: 0 0 10px rgba(0, 168, 232, 0.5);
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 25px;
        }

        nav a {
            text-decoration: none;
            color: white;
            font-weight: 600;
            transition: all 0.3s;
            padding: 8px 0;
            position: relative;
        }

        nav a:hover {
            color: var(--accent);
        }

        nav a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 3px;
            background: var(--accent);
            transition: width 0.3s;
            border-radius: 3px;
        }

        nav a:hover::after {
            width: 100%;
        }

        .header-actions {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        /* Search Bar Styles */
        .search-container {
            position: relative;
            width: 300px;
        }

        .search-bar {
            width: 100%;
            padding: 12px 45px 12px 15px;
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 25px;
            font-size: 14px;
            transition: all 0.3s;
            outline: none;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            backdrop-filter: blur(5px);
        }

        .search-bar::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .search-bar:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(255, 209, 102, 0.2);
            background: rgba(255, 255, 255, 0.15);
        }

        .search-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--accent);
            cursor: pointer;
            font-size: 16px;
            transition: color 0.3s;
        }

        .search-btn:hover {
            color: white;
            transform: translateY(-50%) scale(1.1);
        }

        /* Search Results Dropdown */
        .search-results {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: rgba(26, 26, 46, 0.95);
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            max-height: 400px;
            overflow-y: auto;
            z-index: 1000;
            display: none;
            margin-top: 5px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .search-results.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        .search-result-item {
            padding: 12px 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            cursor: pointer;
            transition: background-color 0.2s;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .search-result-item:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .search-result-item:last-child {
            border-bottom: none;
        }

        .search-result-image {
            width: 40px;
            height: 40px;
            border-radius: 5px;
            background-size: contain;
            background-position: center;
            background-repeat: no-repeat;
            flex-shrink: 0;
            background-color: rgba(255, 255, 255, 0.1);
        }

        .search-result-info {
            flex: 1;
        }

        .search-result-name {
            font-weight: 600;
            font-size: 14px;
            color: white;
        }

        .search-result-category {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.7);
            margin-top: 2px;
        }

        .search-result-price {
            font-weight: 600;
            color: var(--accent);
            font-size: 14px;
        }

        .no-results {
            padding: 20px;
            text-align: center;
            color: rgba(255, 255, 255, 0.7);
            font-style: italic;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .btn {
            padding: 10px 20px;
            border-radius: 30px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
            color: white;
            box-shadow: 0 5px 15px rgba(0, 168, 232, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 168, 232, 0.4);
        }

        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://cdn.fondecranvip.com/2025/03/NmrrX6M4-fond-decran-Basket-98.webp');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 120px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, rgba(255, 107, 53, 0.3), rgba(0, 168, 232, 0.3));
            z-index: 1;
        }

        .hero .container {
            position: relative;
            z-index: 2;
        }

        .hero h2 {
            font-size: 4rem;
            margin-bottom: 20px;
            font-weight: 800;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.5);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .hero p {
            font-size: 1.3rem;
            max-width: 700px;
            margin: 0 auto 40px;
            opacity: 0.9;
            line-height: 1.8;
        }

        .btn-large {
            padding: 15px 40px;
            font-size: 1.2rem;
            background: linear-gradient(135deg, var(--accent) 0%, var(--flash) 100%);
            border: none;
            border-radius: 50px;
            color: white;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 5px 20px rgba(255, 209, 102, 0.4);
            position: relative;
            overflow: hidden;
        }

        .btn-large::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: 0.5s;
        }

        .btn-large:hover::before {
            left: 100%;
        }

        .btn-large a {
            text-decoration: none;
            color: white;
        }

        .btn-large:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(255, 209, 102, 0.5);
        }

        /* Sports Categories Section */
        .section-title {
            text-align: center;
            margin: 80px 0 50px;
            padding: 0 20px;
        }

        .section-title h2 {
            font-size: 3.5rem;
            color: white;
            margin-bottom: 15px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.2);
        }

        .section-title p {
            color: rgba(255, 255, 255, 0.8);
            font-size: 1.2rem;
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
        }

        .sport-categories {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 50px;
            flex-wrap: wrap;
            padding: 0 20px;
        }

        .sport-btn {
            padding: 12px 25px;
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 30px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 600;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 8px;
            color: white;
            backdrop-filter: blur(5px);
        }

        .sport-btn.active {
            background: linear-gradient(135deg, var(--primary) 0%, var(--flash) 100%);
            color: white;
            border-color: transparent;
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(255, 107, 53, 0.4);
        }

        .sport-btn:hover:not(.active) {
            border-color: var(--accent);
            color: var(--accent);
            transform: translateY(-2px);
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 80px;
            padding: 0 20px;
        }

        .product-item {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
            position: relative;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .product-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            border-color: rgba(255, 209, 102, 0.3);
        }

        /* Fixed Product Image Styles */
        .product-image-container {
            height: 220px;
            width: 100%;
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        .product-image {
            width: 100%;
            height: 100%;
            background-size: contain;
            background-position: center;
            background-repeat: no-repeat;
            transition: transform 0.3s ease;
        }

        .product-item:hover .product-image {
            transform: scale(1.05);
        }

        .product-details {
            padding: 25px;
        }

        .product-details h3 {
            margin-bottom: 12px;
            font-size: 1.4rem;
            color: white;
            font-weight: 600;
        }

        .product-details p {
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 20px;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .product-price {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .price {
            font-weight: 700;
            font-size: 1.3rem;
            color: var(--accent);
            text-shadow: 0 0 10px rgba(255, 209, 102, 0.3);
        }

        .add-to-cart {
            background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 600;
            gap: 8px;
            box-shadow: 0 5px 15px rgba(0, 168, 232, 0.3);
        }

        .add-to-cart:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 20px rgba(0, 168, 232, 0.4);
        }

        /* Cart Summary */
        .cart-summary {
            position: fixed;
            top: 180px;
            right: 20px;
            background: rgba(26, 26, 46, 0.95);
            border-radius: 15px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4);
            padding: 25px;
            width: 380px;
            z-index: 1000;
            max-height: 500px;
            overflow-y: auto;
            display: none;
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
        }

        .cart-summary.active {
            display: block;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(100px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .cart-summary h3 {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid rgba(255, 255, 255, 0.1);
            color: white;
            font-size: 1.4rem;
            position: sticky;
            top: 0;
            background: rgba(26, 26, 46, 0.95);
            z-index: 1;
            padding-top: 5px;
        }

        .cart-items {
            margin-bottom: 20px;
            max-height: 300px;
            overflow-y: auto;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .cart-item-info {
            flex: 1;
        }

        .cart-item-name {
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 5px;
            color: white;
        }

        .cart-item-price {
            font-weight: 600;
            color: var(--accent);
            font-size: 1rem;
        }

        .cart-item-quantity {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 8px;
        }

        .quantity-btn {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            width: 28px;
            height: 28px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            transition: all 0.2s;
            color: white;
        }

        .quantity-btn:hover {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        .delete-item {
            background: none;
            border: none;
            color: var(--flash);
            cursor: pointer;
            font-size: 1.1rem;
            transition: all 0.3s;
            padding: 8px;
            border-radius: 50%;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .delete-item:hover {
            background-color: rgba(239, 71, 111, 0.2);
            transform: scale(1.1);
        }

        .cart-total {
            display: flex;
            justify-content: space-between;
            font-weight: 700;
            font-size: 1.3rem;
            padding-top: 15px;
            border-top: 2px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
            color: white;
        }

        .empty-cart {
            text-align: center;
            color: rgba(255, 255, 255, 0.5);
            padding: 40px 0;
            font-size: 1.1rem;
        }

        .cart-actions {
            display: flex;
            gap: 12px;
            margin-top: 20px;
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        /* Success Modal */
        .success-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 2000;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(5px);
        }

        .success-modal.active {
            display: flex;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .modal-content {
            background: linear-gradient(135deg, #1A1A2E 0%, #16213E 100%);
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            max-width: 450px;
            width: 90%;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
            transform: scale(0.9);
            animation: scaleIn 0.3s ease forwards;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        @keyframes scaleIn {
            to { transform: scale(1); }
        }

        .modal-icon {
            font-size: 4rem;
            color: var(--success);
            margin-bottom: 20px;
            text-shadow: 0 0 20px rgba(6, 214, 160, 0.5);
        }

        .modal-content h3 {
            margin-bottom: 15px;
            color: white;
            font-size: 1.8rem;
            font-weight: 700;
        }

        .modal-content p {
            margin-bottom: 25px;
            color: rgba(255, 255, 255, 0.8);
            font-size: 1.1rem;
            line-height: 1.6;
        }

        /* Add to Cart Notification */
        .cart-notification {
            position: fixed;
            top: 100px;
            right: 20px;
            background: linear-gradient(135deg, var(--primary), var(--flash));
            color: white;
            padding: 15px 25px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            z-index: 1001;
            display: flex;
            align-items: center;
            gap: 12px;
            transform: translateX(400px);
            opacity: 0;
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            max-width: 350px;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .cart-notification.active {
            transform: translateX(0);
            opacity: 1;
        }

        .cart-notification i {
            font-size: 1.4rem;
            background: rgba(255,255,255,0.2);
            padding: 10px;
            border-radius: 50%;
        }

        .notification-content {
            flex: 1;
        }

        .notification-content h4 {
            font-size: 1.1rem;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .notification-content p {
            font-size: 0.9rem;
            opacity: 0.9;
            margin: 0;
        }

        .notification-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            background: rgba(255,255,255,0.5);
            width: 100%;
            border-radius: 0 0 10px 10px;
            overflow: hidden;
        }

        .notification-progress::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            width: 100%;
            background: white;
            animation: progressBar 3s linear forwards;
        }

        @keyframes progressBar {
            from { transform: translateX(-100%); }
            to { transform: translateX(0); }
        }

        /* About Us Section Styles */
        .about-us {
            padding: 80px 0;
            background: linear-gradient(135deg, #1A1A2E 0%, #16213E 100%);
            color: white;
        }

        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            margin-bottom: 50px;
            align-items: center;
        }

        .about-text h3 {
            font-size: 1.8rem;
            margin-bottom: 20px;
            color: var(--accent);
            position: relative;
            padding-bottom: 10px;
        }

        .about-text h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background: linear-gradient(135deg, var(--accent) 0%, var(--flash) 100%);
            border-radius: 3px;
        }

        .about-text p {
            margin-bottom: 25px;
            line-height: 1.7;
            color: rgba(255, 255, 255, 0.8);
        }

        .features-section {
            margin-top: 40px;
            text-align: center;
        }

        .features-section h3 {
            font-size: 1.8rem;
            margin-bottom: 40px;
            color: var(--accent);
            position: relative;
            display: inline-block;
            padding-bottom: 10px;
        }

        .features-section h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: linear-gradient(135deg, var(--accent) 0%, var(--flash) 100%);
            border-radius: 3px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        }

        .feature-item {
            background: rgba(255, 255, 255, 0.05);
            padding: 30px 20px;
            border-radius: 10px;
            text-align: center;
            transition: all 0.3s;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .feature-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            border-color: rgba(255, 209, 102, 0.3);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 1.8rem;
        }

        .feature-item h4 {
            margin-bottom: 15px;
            font-size: 1.3rem;
            color: white;
        }

        .feature-item p {
            font-size: 0.95rem;
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.6;
        }

        .about-image {
            display: flex;
            justify-content: center;
        }

        .image-container {
            width: 100%;
            max-width: 500px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4);
        }

        .image-container img {
            width: 100%;
            height: auto;
            display: block;
            transition: transform 0.5s;
        }

        .image-container:hover img {
            transform: scale(1.05);
        }

        /* Responsive adjustments for about section */
        @media (max-width: 768px) {
            .about-content {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Footer */
        footer {
            background: linear-gradient(135deg, #0F0F1E 0%, #1A1A2E 100%);
            color: white;
            padding: 60px 0 20px;
            margin-top: 50px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-column h3 {
            font-size: 1.4rem;
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 12px;
            font-weight: 600;
        }

        .footer-column h3::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 3px;
            background: linear-gradient(135deg, var(--accent) 0%, var(--flash) 100%);
        }

        .footer-column p {
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .footer-column ul {
            list-style: none;
        }

        .footer-column ul li {
            margin-bottom: 12px;
        }

        .footer-column a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .footer-column a:hover {
            color: var(--accent);
            transform: translateX(5px);
        }

        .copyright {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.95rem;
        }

        /* Admin Panel Link Styles */
        .admin-panel-link {
            padding: 10px 0;
            text-align: center;
        }

        .admin-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 15px;
            background: rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            border-radius: 12px;
            font-weight: 500;
            font-size: 0.85rem;
            transition: all 0.2s ease;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .admin-link:hover {
            color: var(--accent);
            background: rgba(255, 255, 255, 0.15);
            border-color: var(--accent);
            text-decoration: none;
        }

        .admin-link i {
            font-size: 0.8rem;
        }

        /* Responsive Styles */
        @media (max-width: 1024px) {
            .search-container {
                width: 250px;
            }
            
            .hero h2 {
                font-size: 3rem;
            }
            
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            }
            
            .about-content {
                gap: 40px;
            }
            
            .features-grid {
                gap: 20px;
            }
        }

        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }

            .search-container {
                width: 100%;
                max-width: 400px;
                margin: 0 auto;
            }

            nav ul {
                gap: 20px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .hero {
                padding: 80px 0;
            }

            .hero h2 {
                font-size: 2.5rem;
            }

            .hero p {
                font-size: 1.1rem;
            }

            .section-title h2 {
                font-size: 2.5rem;
            }

            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
                gap: 25px;
            }

            .cart-summary {
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                width: 90%;
                max-width: 400px;
                max-height: 80vh;
                right: auto;
            }

            .user-info-content {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .cart-notification {
                top: 80px;
                right: 10px;
                left: 10px;
                max-width: none;
            }
            
            .about-content {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 576px) {
            .hero h2 {
                font-size: 2rem;
            }

            .hero p {
                font-size: 1rem;
            }

            .section-title h2 {
                font-size: 2rem;
            }

            .section-title p {
                font-size: 1rem;
            }

            .sport-categories {
                gap: 10px;
            }

            .sport-btn {
                padding: 10px 20px;
                font-size: 0.9rem;
            }

            .products-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .cart-notification {
                padding: 12px 20px;
            }
        }

        /* Sport Category Sections */
        .sport-category {
            display: none;
            animation: fadeInUp 0.5s ease;
        }

        .sport-category.active {
            display: block;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Scrollbar Styling */
        .cart-items::-webkit-scrollbar {
            width: 6px;
        }

        .cart-items::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }

        .cart-items::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 10px;
        }

        .cart-items::-webkit-scrollbar-thumb:hover {
            background: var(--flash);
        }
    </style>
</head>
<body>
    <!-- User Info Bar -->
    <div class="user-info-bar">
        <div class="user-info-content">
            <div class="user-details">
                <div class="info-item">
                    <i class="fas fa-user"></i>
                    <span>Welcome, <?php echo htmlspecialchars($username); ?></span>
                </div>
                <div class="info-item">
                    <i class="fas fa-envelope"></i>
                    <span><?php echo htmlspecialchars($email); ?></span>
                </div>
                <div class="info-item">
                    <i class="fas fa-clock"></i>
                    <span>Session: <span id="sessionTimer">0</span>s</span>
                </div>
            </div>
            <a href="logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>

    <!-- Header -->
    <header>
        <div class="container header-container">
            <div class="logo">
                <i class="fas fa-dumbbell"></i>
                <h1>Sports<span>Wear</span></h1>
            </div>
            <nav>
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#products">Products</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>
            <div class="header-actions">
                <!-- Search Bar -->
                <div class="search-container">
                    <input type="text" class="search-bar" id="searchInput" placeholder="Search for sports equipment...">
                    <button class="search-btn" id="searchButton">
                        <i class="fas fa-search"></i>
                    </button>
                    <div class="search-results" id="searchResults"></div>
                </div>
                
                <button class="btn btn-primary" id="yourCartBtn">
                    <i class="fas fa-shopping-cart"></i> Your Cart 
                    <span id="cartCount" style="margin-left: 5px; background: white; color: var(--primary); border-radius: 50%; width: 20px; height: 20px; display: inline-flex; align-items: center; justify-content: center; font-size: 12px;">0</span>
                </button>
            </div>
        </div>
    </header>

    <!-- Add to Cart Notification -->
    <div class="cart-notification" id="cartNotification">
        <i class="fas fa-check-circle"></i>
        <div class="notification-content">
            <h4>Added to Cart!</h4>
            <p id="notificationMessage">Item successfully added to your cart</p>
        </div>
        <div class="notification-progress"></div>
    </div>

    <!-- Cart Summary -->
    <div class="cart-summary" id="cartSummary">
        <h3>Your Cart</h3>
        <div class="cart-items" id="cartItems">
            <div class="empty-cart">No items added yet</div>
        </div>
        <div class="cart-total">
            <span>Total:</span>
            <span id="cartTotal">₹0.00</span>
        </div>
        <div class="cart-actions">
            <button class="btn btn-secondary" id="closeCartBtn">Close</button>
            <button class="btn btn-primary" id="confirmOrderBtn">Checkout</button>
        </div>
    </div>

    <!-- Success Modal -->
    <div class="success-modal" id="successModal">
        <div class="modal-content">
            <div class="modal-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h3>Order Confirmed!</h3>
            <p>Your sports equipment order has been successfully placed and saved to our system.</p>
            <p><strong>Order Total: <span id="modalTotal">₹0.00</span></strong></p>
            <button class="btn btn-primary" id="closeModalBtn">Continue Shopping</button>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h2>Premium Sports Equipment For Champions</h2>
            <p>Discover top-quality gear for cricket, football, basketball, and more. Elevate your game with professional equipment trusted by athletes worldwide.</p>
            <button class="btn-large"><a href="#products">Shop Now</a></button>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products" id="products">
        <div class="container">
            <div class="section-title">
                <h2>Sports Equipment Collection</h2>
                <p>Find everything you need for your favorite sports at competitive prices</p>
            </div>
            <div class="sport-categories">
                <button class="sport-btn active" data-category="cricket">
                    <i class="fas fa-baseball-ball"></i> Cricket
                </button>
                <button class="sport-btn" data-category="football">
                    <i class="fas fa-futbol"></i> Football
                </button>
                <button class="sport-btn" data-category="basketball">
                    <i class="fas fa-basketball-ball"></i> Basketball
                </button>
                <button class="sport-btn" data-category="tennis">
                    <i class="fas fa-table-tennis"></i> Tennis
                </button>
                <button class="sport-btn" data-category="fitness">
                    <i class="fas fa-dumbbell"></i> Fitness
                </button>
            </div>
            
            <!-- Cricket Category -->
            <div class="sport-category active" id="cricket">
                <div class="products-grid">
                    <div class="product-item" data-category="cricket">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://www.tcscricket.com/wp-content/uploads/2024/06/KOOKABURRA-SHADOW-PRO-PLAYER-1.jpg')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Professional Cricket Bat</h3>
                            <p>English willow cricket bat with perfect balance and superior stroke play</p>
                            <div class="product-price">
                                <span class="price">₹4,500</span>
                                <button class="add-to-cart" data-name="Professional Cricket Bat" data-price="4500">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="product-item" data-category="cricket">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://m.media-amazon.com/images/I/61YvD3yyHAL.jpg')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Cricket Helmet</h3>
                            <p>Professional grade cricket helmet with face guard and comfort padding</p>
                            <div class="product-price">
                                <span class="price">₹2,800</span>
                                <button class="add-to-cart" data-name="Cricket Helmet" data-price="2800">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="product-item" data-category="cricket">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://m.media-amazon.com/images/I/61drBtptkHL._AC_UF894,1000_QL80_.jpg')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Cricket Gloves</h3>
                            <p>Professional batting gloves with superior grip and protection</p>
                            <div class="product-price">
                                <span class="price">₹1,500</span>
                                <button class="add-to-cart" data-name="Cricket Gloves" data-price="1500">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="product-item" data-category="cricket">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://nwscdn.com/media/wysiwyg/3kf/cricket/AdultBattingPads-200-Main.jpg')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Cricket Pads</h3>
                            <p>Professional leg guards with lightweight protection and comfort</p>
                            <div class="product-price">
                                <span class="price">₹2,200</span>
                                <button class="add-to-cart" data-name="Cricket Pads" data-price="2200">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="product-item" data-category="cricket">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://prokicksports.com/cdn/shop/products/test2.jpg?v=1746530342&width=1445')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Cricket Ball (Leather)</h3>
                            <p>Professional grade leather cricket ball with perfect seam and swing</p>
                            <div class="product-price">
                                <span class="price">₹850</span>
                                <button class="add-to-cart" data-name="Cricket Ball (Leather)" data-price="850">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="product-item" data-category="cricket">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://cdnmedia.dsc-cricket.com/media/catalog/product/cache/5b0ea239e50527b43e3253a7f103e237/d/s/dsc-spring-_-iron-base-stumps-set-_wooden_-web-images-1.webp')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Cricket Stumps</h3>
                            <p>Professional cricket stumps set with bails and carrying case</p>
                            <div class="product-price">
                                <span class="price">₹1,200</span>
                                <button class="add-to-cart" data-name="Cricket Stumps" data-price="1200">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="product-item" data-category="cricket">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://www.anglarsports.com/wp-content/uploads/2021/12/Dark-Ranger-Front.jpg')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Cricket Kit Bag</h3>
                            <p>Large cricket kit bag with multiple compartments and wheels</p>
                            <div class="product-price">
                                <span class="price">₹3,200</span>
                                <button class="add-to-cart" data-name="Cricket Kit Bag" data-price="3200">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="product-item" data-category="cricket">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://cdnmedia.dsc-cricket.com/media/catalog/product/cache/5b0ea239e50527b43e3253a7f103e237/j/a/jaffa--n.webp')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Cricket Shoes</h3>
                            <p>Professional cricket shoes with spikes for excellent grip</p>
                            <div class="product-price">
                                <span class="price">₹2,800</span>
                                <button class="add-to-cart" data-name="Cricket Shoes" data-price="2800">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="product-item" data-category="cricket">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://m.media-amazon.com/images/I/51S6Cadg83L.jpg')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Cricket Thigh Guard</h3>
                            <p>Professional thigh guard with comfortable straps and padding</p>
                            <div class="product-price">
                                <span class="price">₹950</span>
                                <button class="add-to-cart" data-name="Cricket Thigh Guard" data-price="950">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="product-item" data-category="cricket">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://m.media-amazon.com/images/I/61chDO+Kw5L.jpg')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Cricket Abdominal Guard</h3>
                            <p>Professional abdominal guard for maximum protection</p>
                            <div class="product-price">
                                <span class="price">₹650</span>
                                <button class="add-to-cart" data-name="Cricket Abdominal Guard" data-price="650">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Football Category -->
            <div class="sport-category" id="football">
                <div class="products-grid">
                    <div class="product-item" data-category="football">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://images.unsplash.com/photo-1575361204480-aadea25e6e68?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1171&q=80')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Professional Football</h3>
                            <p>FIFA approved match football with perfect bounce and durability</p>
                            <div class="product-price">
                                <span class="price">₹2,200</span>
                                <button class="add-to-cart" data-name="Professional Football" data-price="2200">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="product-item" data-category="football">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://images-cdn.ubuy.co.in/6838fb0615ca87139709417c-soccer-cleats-for-womens-mens-outdoor.jpg')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Football Cleats</h3>
                            <p>Professional football shoes with superior grip and ankle support</p>
                            <div class="product-price">
                                <span class="price">₹3,500</span>
                                <button class="add-to-cart" data-name="Football Cleats" data-price="3500">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="product-item" data-category="football">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://assets.myntassets.com/w_412,q_30,dpr_3,fl_progressive,f_webp/assets/images/23136080/2025/5/15/9d2f7305-03e6-4f61-8225-753065e1c3411747297125695-NIVIA-Men-Printed-Goalkeeper-Gloves-6771747297125340-1.jpg')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Goalkeeper Gloves</h3>
                            <p>Professional goalkeeper gloves with latex palm and wrist support</p>
                            <div class="product-price">
                                <span class="price">₹2,500</span>
                                <button class="add-to-cart" data-name="Goalkeeper Gloves" data-price="2500">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="product-item" data-category="football">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://upload.cdn.baselinker.com/products/3012437/f92a38008a5ef9d315878b1bb854eb19.jpg')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Training Cones</h3>
                            <p>Set of 20 durable training cones for football practice drills</p>
                            <div class="product-price">
                                <span class="price">₹800</span>
                                <button class="add-to-cart" data-name="Training Cones" data-price="800">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="product-item" data-category="football">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://images-cdn.ubuy.co.in/677e8b6b13ea4a58524d9db5-kuou-2-pairs-kids-football-socks-2.jpg')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Football Socks</h3>
                            <p>Professional football socks with cushioning and moisture control</p>
                            <div class="product-price">
                                <span class="price">₹450</span>
                                <button class="add-to-cart" data-name="Football Socks" data-price="450">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="product-item" data-category="football">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://soccerpost.com/cdn/shop/articles/shin_guard_2.jpg?v=1719498854')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Shin Guards</h3>
                            <p>Professional shin guards with ankle protection and comfort</p>
                            <div class="product-price">
                                <span class="price">₹1,200</span>
                                <button class="add-to-cart" data-name="Shin Guards" data-price="1200">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="product-item" data-category="football">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://nwscdn.com/media/catalog/product/cache/h900xw900/f/o/forzakitbag_newmain.jpg')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Football Kit Bag</h3>
                            <p>Professional football kit bag with multiple compartments</p>
                            <div class="product-price">
                                <span class="price">₹2,800</span>
                                <button class="add-to-cart" data-name="Football Kit Bag" data-price="2800">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="product-item" data-category="football">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRzNMogcdwHNYsLC3C6qCgoP0qmhh5Pz5U-cQ&s')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Football Training Vest</h3>
                            <p>Set of 10 training vests for team practice sessions</p>
                            <div class="product-price">
                                <span class="price">₹1,500</span>
                                <button class="add-to-cart" data-name="Football Training Vest" data-price="1500">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="product-item" data-category="football">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://nwscdn.com/media/catalog/product/cache/h900xw900/i/m/img_1904.jpg')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Football Pump</h3>
                            <p>Professional football pump with pressure gauge</p>
                            <div class="product-price">
                                <span class="price">₹600</span>
                                <button class="add-to-cart" data-name="Football Pump" data-price="600">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="product-item" data-category="football">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://m.media-amazon.com/images/I/71TFKymLh0L.jpg')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Football Net</h3>
                            <p>Professional football goal net with strong durability</p>
                            <div class="product-price">
                                <span class="price">₹3,200</span>
                                <button class="add-to-cart" data-name="Football Net" data-price="3200">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Basketball Category -->
            <div class="sport-category" id="basketball">
                <div class="products-grid">
                    <div class="product-item" data-category="basketball">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://m.media-amazon.com/images/I/81S5r02f8+L.jpg')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Official Basketball</h3>
                            <p>NBA approved basketball with perfect grip and consistent bounce</p>
                            <div class="product-price">
                                <span class="price">₹1,800</span>
                                <button class="add-to-cart" data-name="Official Basketball" data-price="1800">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="product-item" data-category="basketball">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1064&q=80')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Basketball Shoes</h3>
                            <p>High-performance basketball shoes with ankle support and cushioning</p>
                            <div class="product-price">
                                <span class="price">₹4,200</span>
                                <button class="add-to-cart" data-name="Basketball Shoes" data-price="4200">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="product-item" data-category="basketball">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://images.unsplash.com/photo-1546519638-68e109498ffc?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1190&q=80')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Basketball Hoop</h3>
                            <p>Portable basketball hoop with adjustable height and sturdy base</p>
                            <div class="product-price">
                                <span class="price">₹7,500</span>
                                <button class="add-to-cart" data-name="Basketball Hoop" data-price="7500">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="product-item" data-category="basketball">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://probasketballstore.in/cdn/shop/files/PhotoRoom-20230425_202027_9_2048x.png?v=1682434309')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Basketball Jersey</h3>
                            <p>Breathable basketball jersey with moisture-wicking technology</p>
                            <div class="product-price">
                                <span class="price">₹1,200</span>
                                <button class="add-to-cart" data-name="Basketball Jersey" data-price="1200">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="product-item" data-category="basketball">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://images-cdn.ubuy.co.in/65c0a09569e4f36f8b0ea8d7-hot-brooklyn-nets-men-black-swing.jpg')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Basketball Shorts</h3>
                            <p>Professional basketball shorts with comfortable fit</p>
                            <div class="product-price">
                                <span class="price">₹950</span>
                                <button class="add-to-cart" data-name="Basketball Shorts" data-price="950">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="product-item" data-category="basketball">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://images-cdn.ubuy.co.in/6547812e0a632b4e1e659a30-basketball-socks-men-39-s-outdoor.jpg')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Basketball Socks</h3>
                            <p>Cushioned basketball socks for maximum comfort</p>
                            <div class="product-price">
                                <span class="price">₹400</span>
                                <button class="add-to-cart" data-name="Basketball Socks" data-price="400">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="product-item" data-category="basketball">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://m.media-amazon.com/images/I/61UU8XXG8YL.jpg')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Basketball Pump</h3>
                            <p>Professional basketball pump with needle</p>
                            <div class="product-price">
                                <span class="price">₹550</span>
                                <button class="add-to-cart" data-name="Basketball Pump" data-price="550">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="product-item" data-category="basketball">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://m.media-amazon.com/images/I/81mkHxjFpqL._AC_UF894,1000_QL80_.jpg')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Basketball Bag</h3>
                            <p>Professional basketball bag with ball compartment</p>
                            <div class="product-price">
                                <span class="price">₹2,100</span>
                                <button class="add-to-cart" data-name="Basketball Bag" data-price="2100">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="product-item" data-category="basketball">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://m.media-amazon.com/images/I/61D4vaYpPUL._AC_UY1100_.jpg')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Basketball Arm Sleeves</h3>
                            <p>Compression arm sleeves for muscle support</p>
                            <div class="product-price">
                                <span class="price">₹750</span>
                                <button class="add-to-cart" data-name="Basketball Arm Sleeves" data-price="750">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="product-item" data-category="basketball">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://m.media-amazon.com/images/I/51m45d6ftUL._AC_UF894,1000_QL80_.jpg')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Basketball Headband</h3>
                            <p>Moisture-wicking headband for sweat control</p>
                            <div class="product-price">
                                <span class="price">₹300</span>
                                <button class="add-to-cart" data-name="Basketball Headband" data-price="300">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Tennis Category -->
            <div class="sport-category" id="tennis">
                <div class="products-grid">
                    <div class="product-item" data-category="tennis">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://nwscdn.com/media/wysiwyg/3kf/tennis/Vermont_Colt_Mini_Tennis_25in_Racket_Tennis_Ball_Set.jpg')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Tennis Racket</h3>
                            <p>Professional tennis racket with carbon fiber frame and perfect balance</p>
                            <div class="product-price">
                                <span class="price">₹5,600</span>
                                <button class="add-to-cart" data-name="Tennis Racket" data-price="5600">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="product-item" data-category="tennis">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://www.vishalmegamart.com/dw/image/v2/BGHT_PRD/on/demandware.static/-/Sites-vmm-gm-master-catalog/default/dw72448757/images/large/1230005030_2.JPG?sw=900&sh=900')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Tennis Balls (Pack of 3)</h3>
                            <p>Professional tennis balls with consistent bounce and durability</p>
                            <div class="product-price">
                                <span class="price">₹450</span>
                                <button class="add-to-cart" data-name="Tennis Balls (Pack of 3)" data-price="450">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="product-item" data-category="tennis">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://m.media-amazon.com/images/I/61FY6tDAfjS._AC_UF894,1000_QL80_.jpg')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Tennis Bag</h3>
                            <p>Professional tennis bag with multiple compartments and thermal lining</p>
                            <div class="product-price">
                                <span class="price">₹2,800</span>
                                <button class="add-to-cart" data-name="Tennis Bag" data-price="2800">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="product-item" data-category="tennis">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://assets.myntassets.com/dpr_1.5,q_30,w_400,c_limit,fl_progressive/assets/images/29972003/2024/6/15/cdffc95b-3e75-471d-8be2-e767bd6b926d1718444456690NikeCourtVaporLite2WomensHardCourtTennisShoes1.jpg')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Tennis Shoes</h3>
                            <p>Court-specific tennis shoes with lateral support and durable soles</p>
                            <div class="product-price">
                                <span class="price">₹3,900</span>
                                <button class="add-to-cart" data-name="Tennis Shoes" data-price="3900">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Tennis Products -->
                    <div class="product-item" data-category="tennis">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://m.media-amazon.com/images/I/71xUK094RBL.jpg')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Tennis Overgrip</h3>
                            <p>Professional tennis overgrip for better racket handle control</p>
                            <div class="product-price">
                                <span class="price">₹200</span>
                                <button class="add-to-cart" data-name="Tennis Overgrip" data-price="200">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="product-item" data-category="tennis">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://www.yonex.com/media/catalog/product/a/c/ac166_1.png?quality=80&bg-color=248,248,248,0.75&fit=bounds&height=819&width=600&canvas=600:819')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Tennis Dampener</h3>
                            <p>Vibration dampener to reduce racket shock</p>
                            <div class="product-price">
                                <span class="price">₹150</span>
                                <button class="add-to-cart" data-name="Tennis Dampener" data-price="150">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="product-item" data-category="tennis">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://atrsports.com/cdn/shop/articles/strings_ambience.jpg?v=1677015633')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Tennis Strings</h3>
                            <p>Professional tennis strings for racket restringing</p>
                            <div class="product-price">
                                <span class="price">₹800</span>
                                <button class="add-to-cart" data-name="Tennis Strings" data-price="800">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="product-item" data-category="tennis">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://m.media-amazon.com/images/I/61e1UwytHEL.jpg')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Tennis Wristbands</h3>
                            <p>Moisture-wicking wristbands for sweat control</p>
                            <div class="product-price">
                                <span class="price">₹350</span>
                                <button class="add-to-cart" data-name="Tennis Wristbands" data-price="350">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="product-item" data-category="tennis">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://m.media-amazon.com/images/I/81idnkoIxoL._AC_UY1100_.jpg')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Tennis Skirt</h3>
                            <p>Professional tennis skirt with built-in shorts</p>
                            <div class="product-price">
                                <span class="price">₹1,800</span>
                                <button class="add-to-cart" data-name="Tennis Skirt" data-price="1800">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="product-item" data-category="tennis">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://assets.myntassets.com/dpr_1.5,q_30,w_400,c_limit,fl_progressive/assets/images/2024/SEPTEMBER/9/LiyyuwaX_a5c259fc8aea4e84afc40575b0e8879e.jpg')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Tennis Headband</h3>
                            <p>Comfortable tennis headband for sweat management</p>
                            <div class="product-price">
                                <span class="price">₹280</span>
                                <button class="add-to-cart" data-name="Tennis Headband" data-price="280">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Fitness Category -->
            <div class="sport-category" id="fitness">
                <div class="products-grid">
                    <div class="product-item" data-category="fitness">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://www.otgonline.in/cdn/shop/files/Safeimagekit-resized-imgpng_280x315_2x_1_560x.webp?v=1707460723')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Adjustable Dumbbell Set</h3>
                            <p>5-25kg adjustable dumbbells with quick change weight system</p>
                            <div class="product-price">
                                <span class="price">₹6,800</span>
                                <button class="add-to-cart" data-name="Adjustable Dumbbell Set" data-price="6800">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="product-item" data-category="fitness">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://sppartos.com/cdn/shop/files/31VX-aIlgWL_580x.jpg?v=1702469142')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Yoga Mat</h3>
                            <p>Premium non-slip yoga mat with carrying strap and alignment markers</p>
                            <div class="product-price">
                                <span class="price">₹1,200</span>
                                <button class="add-to-cart" data-name="Yoga Mat" data-price="1200">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="product-item" data-category="fitness">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://m.media-amazon.com/images/I/81bDXpV3atL.jpg')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Resistance Bands Set</h3>
                            <p>Set of 5 resistance bands with different tension levels and handles</p>
                            <div class="product-price">
                                <span class="price">₹1,500</span>
                                <button class="add-to-cart" data-name="Resistance Bands Set" data-price="1500">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="product-item" data-category="fitness">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTSuoCn53MyoV8sDdda4tWWKCi6u9rhhI5R9g&s')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Jump Rope</h3>
                            <p>Professional speed jump rope with adjustable length and ball bearings</p>
                            <div class="product-price">
                                <span class="price">₹600</span>
                                <button class="add-to-cart" data-name="Jump Rope" data-price="600">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="product-item" data-category="fitness">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://store.cosco.in/cdn/shop/files/AC-370.png?v=1731581925')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Treadmill</h3>
                            <p>Professional treadmill with multiple programs and incline settings</p>
                            <div class="product-price">
                                <span class="price">₹45,000</span>
                                <button class="add-to-cart" data-name="Treadmill" data-price="45000">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="product-item" data-category="fitness">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://cdn.thewirecutter.com/wp-content/media/2022/10/stationarybikes-2048px-0138.jpg?auto=webp&quality=75&width=1024')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Exercise Bike</h3>
                            <p>Professional exercise bike with digital display and resistance control</p>
                            <div class="product-price">
                                <span class="price">₹28,000</span>
                                <button class="add-to-cart" data-name="Exercise Bike" data-price="28000">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="product-item" data-category="fitness">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://images-cdn.ubuy.co.in/63631f2bf32bf2363a5939c2-yaheetech-kettlebell-set-4pcs-kettle.jpg')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Kettlebells Set</h3>
                            <p>Set of 3 kettlebells (8kg, 12kg, 16kg) for full-body workouts</p>
                            <div class="product-price">
                                <span class="price">₹4,500</span>
                                <button class="add-to-cart" data-name="Kettlebells Set" data-price="4500">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="product-item" data-category="fitness">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://trainingstation.co.uk/cdn/shop/articles/Jordan_flat_bed_chest_press_1157x.png?v=1725100070')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Bench Press</h3>
                            <p>Adjustable bench press for weight training exercises</p>
                            <div class="product-price">
                                <span class="price">₹8,500</span>
                                <button class="add-to-cart" data-name="Bench Press" data-price="8500">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="product-item" data-category="fitness">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://m.media-amazon.com/images/I/61xBftwxjrL.jpg')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Pull-Up Bar</h3>
                            <p>Wall-mounted pull-up bar for upper body strength training</p>
                            <div class="product-price">
                                <span class="price">₹2,800</span>
                                <button class="add-to-cart" data-name="Pull-Up Bar" data-price="2800">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="product-item" data-category="fitness">
                        <div class="product-image-container">
                            <div class="product-image" style="background-image: url('https://hips.hearstapps.com/hmg-prod/images/mh-4-23-rollers-6627ccdbaf8f5.jpg?crop=0.502xw:1.00xh;0.250xw,0&resize=640:*')"></div>
                        </div>
                        <div class="product-details">
                            <h3>Foam Roller</h3>
                            <p>High-density foam roller for muscle recovery and flexibility</p>
                            <div class="product-price">
                                <span class="price">₹1,200</span>
                                <button class="add-to-cart" data-name="Foam Roller" data-price="1200">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<!-- About Us Section -->
<section class="about-us" id="about">
    <div class="container">
        <div class="section-title">
            <h2>About SportsWear</h2>
            <p>Your trusted partner in sports excellence since 2025</p>
        </div>
        
        <div class="about-content">
            <div class="about-text">
                <h3>Our Story</h3>
                <p>Founded in 2025, SportsWear began with a simple mission: to provide athletes of all levels with high-quality, reliable sports equipment that enhances performance and enjoyment of the game. What started as a small store in Phagwara has now grown into one of Punjab's most trusted sports equipment retailers.</p>
                
                <p>Our founder, a former college athlete, recognized the need for accessible, professional-grade sports gear that didn't break the bank. Today, we serve thousands of customers across India, from school teams to professional athletes.</p>
                
                <h3>Our Mission</h3>
                <p>At SportsWear, we believe that quality equipment should be accessible to every athlete. Our mission is to empower sports enthusiasts with gear that boosts confidence, improves performance, and stands the test of time.</p>
            </div>
            
            <div class="about-image">
                <div class="image-container">
                    <img src="https://img.freepik.com/free-photo/sports-tools_53876-138077.jpg?semt=ais_hybrid&w=740&q=80" alt="SportsWear Store">
                </div>
            </div>
        </div>
        
        <div class="features-section">
            <h3>Why Choose SportsWear?</h3>
            <div class="features-grid">
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h4>Quality Guaranteed</h4>
                    <p>All our products undergo rigorous quality checks to ensure they meet professional standards.</p>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-rupee-sign"></i>
                    </div>
                    <h4>Best Prices</h4>
                    <p>We offer competitive pricing without compromising on quality, making professional gear affordable.</p>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h4>Fast Delivery</h4>
                    <p>We deliver across India with reliable shipping partners to get your gear to you quickly.</p>
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- Footer -->
    <footer id="contact">
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>SportsWear</h3>
                    <p>Your one-stop destination for premium sports equipment. We provide top-quality gear for athletes of all levels since 2025.</p>
                </div>
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Home</a></li>
                        <li><a href="#products"><i class="fas fa-chevron-right"></i> Products</a></li>
                        <li><a href="#about"><i class="fas fa-chevron-right"></i> About Us</a></li>
                        <li><a href="#contact"><i class="fas fa-chevron-right"></i> Contact</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>Contact Info</h3>
                    <ul>
                        <li><a href="#"><i class="fas fa-map-marker-alt"></i> Phagwara, Punjab</a></li>
                        <li><a href="tel:+919988952911"><i class="fas fa-phone"></i> +91 9034289398</a></li>
                        <li><a href="#"><i class="fas fa-clock"></i> Mon-Sun: 9AM - 9PM</a></li>
                    </ul>
                </div>
            </div>
            <div class="admin-panel-link">
                <div class="container">
                    <a href="admin_login.php" class="admin-link">
                        <i class="fas fa-cog"></i> Admin Panel
                    </a>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2025 SportsWear. All Rights Reserved. | Designed for Champions</p>
            </div>
        </div>
    </footer>

    <script>
        // Session timer
        const loginTime = <?php echo $login_time; ?>;
        function updateTimer() {
            const now = Math.floor(Date.now() / 1000);
            const duration = now - loginTime;
            document.getElementById('sessionTimer').textContent = duration;
        }
        setInterval(updateTimer, 1000);
        updateTimer();

        // JavaScript for interactive elements
        document.addEventListener('DOMContentLoaded', function() {
            // Search functionality
            const searchInput = document.getElementById('searchInput');
            const searchResults = document.getElementById('searchResults');
            const searchButton = document.getElementById('searchButton');
            
            // Get all products with proper image extraction
            const products = [];
            document.querySelectorAll('.product-item').forEach(product => {
                const name = product.querySelector('h3').textContent;
                const price = product.querySelector('.price').textContent;
                const category = product.getAttribute('data-category');
                
                // Get the actual image URL from the background-image style
                const imageElement = product.querySelector('.product-image');
                let imageUrl = '';
                if (imageElement) {
                    const bgImage = imageElement.style.backgroundImage;
                    // Extract URL from background-image property
                    const match = bgImage.match(/url\(["']?([^"']+)["']?\)/);
                    if (match && match[1]) {
                        imageUrl = match[1];
                    }
                }
                
                products.push({
                    name: name,
                    price: price,
                    category: category,
                    imageUrl: imageUrl,
                    element: product
                });
            });
            
            // Search function
            function performSearch(query) {
                if (query.length < 2) {
                    searchResults.classList.remove('active');
                    return;
                }
                
                const filteredProducts = products.filter(product => 
                    product.name.toLowerCase().includes(query.toLowerCase()) ||
                    product.category.toLowerCase().includes(query.toLowerCase())
                );
                
                displaySearchResults(filteredProducts, query);
            }
            
            // Display search results
            function displaySearchResults(results, query) {
                searchResults.innerHTML = '';
                
                if (results.length === 0) {
                    searchResults.innerHTML = '<div class="no-results">No products found for "' + query + '"</div>';
                } else {
                    results.forEach(product => {
                        const resultItem = document.createElement('div');
                        resultItem.className = 'search-result-item';
                        resultItem.innerHTML = `
                            <div class="search-result-image" style="background-image: url('${product.imageUrl}')"></div>
                            <div class="search-result-info">
                                <div class="search-result-name">${product.name}</div>
                                <div class="search-result-category">${product.category.charAt(0).toUpperCase() + product.category.slice(1)}</div>
                            </div>
                            <div class="search-result-price">${product.price}</div>
                        `;
                        
                        resultItem.addEventListener('click', function() {
                            // Navigate to the product's category and highlight the product
                            const categoryButtons = document.querySelectorAll('.sport-btn');
                            categoryButtons.forEach(btn => {
                                if (btn.getAttribute('data-category') === product.category) {
                                    btn.click();
                                }
                            });
                            
                            // Scroll to the product
                            setTimeout(() => {
                                product.element.scrollIntoView({ behavior: 'smooth', block: 'center' });
                                
                                // Highlight the product briefly
                                product.element.style.boxShadow = '0 0 0 3px var(--accent)';
                                product.element.style.transition = 'box-shadow 0.5s';
                                setTimeout(() => {
                                    product.element.style.boxShadow = '';
                                }, 2000);
                            }, 300);
                            
                            searchResults.classList.remove('active');
                            searchInput.value = '';
                        });
                        
                        searchResults.appendChild(resultItem);
                    });
                }
                
                searchResults.classList.add('active');
            }
            
            // Event listeners for search
            searchInput.addEventListener('input', function() {
                performSearch(this.value);
            });
            
            searchButton.addEventListener('click', function() {
                performSearch(searchInput.value);
            });
            
            // Close search results when clicking outside
            document.addEventListener('click', function(event) {
                if (!event.target.closest('.search-container')) {
                    searchResults.classList.remove('active');
                }
            });
            
            // Sport category buttons
            const sportButtons = document.querySelectorAll('.sport-btn');
            const sportCategories = document.querySelectorAll('.sport-category');
            
            sportButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const category = this.getAttribute('data-category');
                    
                    // Update active button
                    sportButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Show selected category
                    sportCategories.forEach(cat => {
                        if (cat.id === category) {
                            cat.classList.add('active');
                        } else {
                            cat.classList.remove('active');
                        }
                    });
                });
            });
            
            // Cart management
            const cartItems = document.getElementById('cartItems');
            const cartTotal = document.getElementById('cartTotal');
            const cartCount = document.getElementById('cartCount');
            const addToCartButtons = document.querySelectorAll('.add-to-cart');
            const yourCartBtn = document.getElementById('yourCartBtn');
            const cartSummary = document.getElementById('cartSummary');
            const closeCartBtn = document.getElementById('closeCartBtn');
            const confirmOrderBtn = document.getElementById('confirmOrderBtn');
            const successModal = document.getElementById('successModal');
            const closeModalBtn = document.getElementById('closeModalBtn');
            const modalTotal = document.getElementById('modalTotal');
            const cartNotification = document.getElementById('cartNotification');
            const notificationMessage = document.getElementById('notificationMessage');
            
            let currentCart = [];
            
            // Show cart summary when "Your Cart" button is clicked
            yourCartBtn.addEventListener('click', function() {
                cartSummary.classList.add('active');
            });
            
            // Close cart summary
            closeCartBtn.addEventListener('click', function() {
                cartSummary.classList.remove('active');
            });
            
            // Close success modal
            closeModalBtn.addEventListener('click', function() {
                successModal.classList.remove('active');
            });
            
            // Confirm order
            confirmOrderBtn.addEventListener('click', function() {
                if (currentCart.length === 0) {
                    alert('Please add items to your cart first!');
                    return;
                }
                
                // Calculate total
                const total = currentCart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
                
                // Prepare order data
                const orderData = {
                    order_id: 'SPORT' + Date.now(),
                    customer_name: '<?php echo $username; ?>',
                    customer_email: '<?php echo $email; ?>',
                    items: currentCart,
                    total: total,
                    order_time: new Date().toISOString(),
                    status: 'confirmed'
                };
                
                // Send order data to server
                fetch('save_order.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(orderData)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Show success modal
                        modalTotal.textContent = '₹' + total.toFixed(2);
                        successModal.classList.add('active');
                        cartSummary.classList.remove('active');
                        
                        // Reset cart
                        currentCart = [];
                        updateCartDisplay();
                        
                        // Log the order
                        console.log('Order saved:', data);
                    } else {
                        alert('Error saving order: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error saving order. Please try again.');
                });
            });
            
            // Function to show cart notification
            function showCartNotification(productName) {
                notificationMessage.textContent = `${productName} successfully added to your cart`;
                cartNotification.classList.add('active');
                
                // Auto hide after 3 seconds
                setTimeout(() => {
                    cartNotification.classList.remove('active');
                }, 3000);
            }
            
            // Add items to cart
            addToCartButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const name = this.getAttribute('data-name');
                    const price = parseFloat(this.getAttribute('data-price'));
                    
                    // Check if item already exists in cart
                    const existingItem = currentCart.find(item => item.name === name);
                    
                    if (existingItem) {
                        // Increase quantity
                        existingItem.quantity += 1;
                    } else {
                        // Add new item
                        currentCart.push({
                            name: name,
                            price: price,
                            quantity: 1
                        });
                    }
                    
                    // Update cart display
                    updateCartDisplay();
                    
                    // Show notification
                    showCartNotification(name);
                    
                    // Simple animation
                    this.style.transform = 'scale(1.05)';
                    setTimeout(() => {
                        this.style.transform = 'scale(1)';
                    }, 200);
                });
            });
            
            // Function to delete an item from the cart
            function deleteCartItem(index) {
                currentCart.splice(index, 1);
                updateCartDisplay();
            }
            
            // Function to update item quantity
            function updateQuantity(index, change) {
                const item = currentCart[index];
                item.quantity += change;
                
                if (item.quantity <= 0) {
                    currentCart.splice(index, 1);
                }
                
                updateCartDisplay();
            }
            
            function updateCartDisplay() {
                // Clear current display
                cartItems.innerHTML = '';
                
                if (currentCart.length === 0) {
                    cartItems.innerHTML = '<div class="empty-cart">No items added yet</div>';
                    cartTotal.textContent = '₹0.00';
                    cartCount.textContent = '0';
                    return;
                }
                
                // Calculate total and item count
                let total = 0;
                let itemCount = 0;
                
                // Add each item to display
                currentCart.forEach((item, index) => {
                    const itemTotal = item.price * item.quantity;
                    total += itemTotal;
                    itemCount += item.quantity;
                    
                    const cartItem = document.createElement('div');
                    cartItem.className = 'cart-item';
                    cartItem.innerHTML = `
                        <div class="cart-item-info">
                            <div class="cart-item-name">${item.name}</div>
                            <div class="cart-item-price">₹${itemTotal.toFixed(2)}</div>
                            <div class="cart-item-quantity">
                                <button class="quantity-btn" data-index="${index}" data-change="-1">-</button>
                                <span>${item.quantity}</span>
                                <button class="quantity-btn" data-index="${index}" data-change="1">+</button>
                            </div>
                        </div>
                        <button class="delete-item" data-index="${index}">
                            <i class="fas fa-trash"></i>
                        </button>
                    `;
                    cartItems.appendChild(cartItem);
                });
                
                // Add event listeners to delete buttons
                const deleteButtons = document.querySelectorAll('.delete-item');
                deleteButtons.forEach(button => {
                    button.addEventListener('click', function() {
                        const index = parseInt(this.getAttribute('data-index'));
                        deleteCartItem(index);
                    });
                });
                
                // Add event listeners to quantity buttons
                const quantityButtons = document.querySelectorAll('.quantity-btn');
                quantityButtons.forEach(button => {
                    button.addEventListener('click', function() {
                        const index = parseInt(this.getAttribute('data-index'));
                        const change = parseInt(this.getAttribute('data-change'));
                        updateQuantity(index, change);
                    });
                });
                
                // Update total and count
                cartTotal.textContent = `₹${total.toFixed(2)}`;
                cartCount.textContent = itemCount;
            }
        });
    </script>
</body>
</html>