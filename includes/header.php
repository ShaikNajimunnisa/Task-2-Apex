<?php
// includes/header.php

session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vibrant Blog</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&family=Balsamiq+Sans:wght@400;700&display=swap" rel="stylesheet">
    <style>
        /* CSS variables for a vibrant color palette */
        :root {
            --primary-color: #ff416c; /* Bright Pink */
            --secondary-color: #2575fc; /* Electric Blue */
            --accent-color: #ffd700; /* Gold */
            --text-color: #333;
            --light-text-color: #fff;
            --background-color: #f3ec78; /* A bright, cheerful yellow */
        }
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #f3ec78, #af4261, #f3ec78, #af4261);
            background-size: 400% 400%;
            animation: gradientAnimation 15s ease infinite;
            color: var(--text-color);
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        @keyframes gradientAnimation {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .container {
            width: 90%;
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: var(--light-text-color);
            border-radius: 12px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        header {
            background: none;
            color: var(--text-color);
            padding: 40px 0 20px;
            text-align: center;
            border-bottom: 5px solid var(--primary-color);
        }
        header h1 {
            font-family: 'Balsamiq Sans', cursive;
            font-size: 3rem;
            color: var(--secondary-color);
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        header nav ul {
            list-style: none;
            padding: 0;
            margin-top: 20px;
            display: flex;
            justify-content: center;
        }
        header nav li {
            margin: 0 15px;
        }
        header nav a {
            color: var(--secondary-color);
            text-decoration: none;
            font-weight: 700;
            position: relative;
            transition: color 0.3s ease;
        }
        header nav a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 3px;
            background-color: var(--primary-color);
            bottom: -5px;
            left: 50%;
            transition: width 0.3s ease, left 0.3s ease;
        }
        header nav a:hover {
            color: var(--primary-color);
        }
        header nav a:hover::after {
            width: 100%;
            left: 0;
        }
        .main-content {
            padding: 20px;
        }
        .post {
            background-color: #fff;
            padding: 25px;
            margin-bottom: 20px;
            border-radius: 10px;
            border: 3px solid var(--accent-color);
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .post:hover {
            transform: translateY(-5px) scale(1.01);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }
        .post h2 {
            font-family: 'Balsamiq Sans', cursive;
            font-size: 2rem;
            color: var(--secondary-color);
            margin-top: 0;
            margin-bottom: 5px;
        }
        .post-meta {
            color: #777;
            font-size: 0.9rem;
            font-style: italic;
            margin-bottom: 15px;
        }
        .post-content {
            line-height: 1.8;
            font-size: 1rem;
        }
        .post-actions a {
            color: var(--light-text-color);
            background-color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
            padding: 8px 15px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        .post-actions a:hover {
            background-color: #e53961;
        }
        .form-container {
            max-width: 600px;
            margin: 20px auto;
            padding: 30px;
            background: var(--light-text-color);
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: 500;
            color: var(--primary-color);
        }
        input[type="text"], input[type="password"], textarea {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            box-sizing: border-box;
            border: 1px solid var(--accent-color);
            background-color: #f4f0e9;
            border-radius: 8px;
            font-family: 'Roboto', sans-serif;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }
        input[type="text"]:focus, input[type="password"]:focus, textarea:focus {
            outline: none;
            border-color: var(--primary-color);
        }
        button {
            background-color: var(--secondary-color);
            color: var(--light-text-color);
            border: none;
            padding: 12px 25px;
            cursor: pointer;
            margin-top: 20px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 700;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }
        button:hover {
            background-color: #0056b3;
            transform: translateY(-2px);
        }
        .message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-weight: 500;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        footer {
            text-align: center;
            padding: 20px;
            margin-top: 40px;
            background-color: #2c3e50;
            color: #fff;
            font-size: 0.9rem;
            border-top: 5px solid var(--accent-color);
        }
    </style>
</head>
<body>
    <header>
        <h1>My Vibrant Blog</h1>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="create.php">Create Post</a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>
    <div class="container main-content">