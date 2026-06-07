<?php
session_start();
$isLoggedIn = isset($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MRI Scan Services - Medicare Plus</title>
    <style>
        /* Reusing variables from index.php for consistency */
        :root {
            --primary: #007bff;
            --primary-dark: #0056b3;
            --secondary: #6c757d;
            --dark: #343a40;
            --light: #f8f9fa;
            --white: #ffffff;
            --spacing: 25px;
            --font-open-sans: 'Open Sans', sans-serif;
            --font-roboto: 'Roboto', sans-serif;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: var(--font-open-sans); line-height: 1.6; color: var(--dark); background-color: var(--light); }
        h1, h2, h3 { font-family: var(--font-roboto); font-weight: 700; }
        
        .container { max-width: 1000px; margin: 0 auto; padding: 0 var(--spacing); }
        .text-primary { color: var(--primary); }
        
        /* Navbar */
        .navbar { background-color: #ffffff; padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .navbar-brand h1 { color: var(--primary); font-size: 1.8rem; display: flex; align-items: center; }
        .navbar-brand img { height: 30px; margin-right: 10px; }
        .nav-links { list-style: none; display: flex; }
        .nav-links a { padding: 10px 15px; text-decoration: none; color: var(--dark); font-weight: 500; }
        .nav-links a:hover { color: var(--primary); font-weight: 700; }

        /* Content */
        .content-section { background: var(--white); padding: 50px; margin: 40px auto; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .content-section img { max-width: 100%; border-radius: 8px; margin-bottom: 20px; }
        .btn-book { display: inline-block; background-color: var(--primary); color: var(--white); padding: 15px 30px; text-decoration: none; border-radius: 50px; font-weight: bold; margin-top: 20px; transition: background 0.3s; }
        .btn-book:hover { background-color: var(--primary-dark); }
        
        ul.benefits { list-style: none; padding: 0; }
        ul.benefits li { margin-bottom: 10px; padding-left: 25px; position: relative; }
        ul.benefits li::before { content: '✔'; color: var(--primary); position: absolute; left: 0; font-weight: bold; }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>

    <div class="container">
        <div class="content-section">
            <h1 class="text-primary">Advanced MRI Scan Services</h1>
            <p style="font-size: 1.1em; margin-bottom: 20px;">Experience high-precision diagnostic imaging with our state-of-the-art MRI technology.</p>
            
            <img src="image/br.png" alt="MRI Machine" style="height: 300px; object-fit: cover; width: 100%;">

            <h2>Why Choose Our MRI Services?</h2>
            <p>Our facility is equipped with the latest 3T MRI scanners, providing exceptional image quality for accurate diagnosis. We prioritize patient comfort and safety above all else.</p>
            
            <br>
            <h3>Key Benefits:</h3>
            <ul class="benefits">
                <li>High-resolution imaging for detailed analysis.</li>
                <li>Reduced scan times for patient comfort.</li>
                <li>Non-invasive and radiation-free procedure.</li>
                <li>Expert radiologists for accurate interpretation.</li>
            </ul>

            <br>
            <h3>Common Uses:</h3>
            <p>MRI scans are commonly used to diagnose conditions affecting the:</p>
            <ul>
                <li>Brain and spinal cord</li>
                <li>Joints and bones</li>
                <li>Heart and blood vessels</li>
                <li>Internal organs (liver, kidneys, etc.)</li>
            </ul>

            <div style="text-align: center; margin-top: 40px;">
                <?php if ($isLoggedIn): ?>
                    <a href="appointment.php" class="btn-book">Book an Appointment Now</a>
                <?php else: ?>
                    <a href="login.php" class="btn-book">Login to Book Appointment</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

</body>
</html>
