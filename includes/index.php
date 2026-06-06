<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>

    <!-- CSS -->
    <link rel="stylesheet" href="../css/style.css">

    <!-- Font Awesome -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>

    <!-- Navbar -->

    <header>

        <nav class="navbar">

            <div class="logo">
                <i class="fa-solid fa-graduation-cap"></i>
                EduManage
            </div>

            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#">Features</a></li>
                <li><a href="#">About</a></li>

                <li>
                    <a href="../includes/login.php" class="nav-btn">
                        Login
                    </a>
                </li>
            </ul>

        </nav>

    </header>

    <!-- HERO SECTION -->

    <section class="hero">

        <!-- LEFT -->

        <div class="hero-left">

            <div class="tag">
                <i class="fa-solid fa-shield"></i>
                Smart Student System
            </div>

            <h1>
                Modern Student
                <span>Management</span>
                Platform
            </h1>

            <p>
                Powerful and secure web-based platform
                for managing students, attendance,
                reports, GPA and academic records using
                PHP & MySQL.
            </p>

            <div class="hero-buttons">

                <a href="includes/login.php" class="start-btn">
                    <i class="fa-solid fa-right-to-bracket"></i>
                    Get Started
                </a>

                <a href="#" class="learn-btn">
                    Learn More
                </a>

            </div>

            <!-- STATS -->

            <div class="stats">

                <div class="stat-card">
                    <h2>100%</h2>
                    <p>Secure System</p>
                </div>

                <div class="stat-card">
                    <h2>24/7</h2>
                    <p>Access</p>
                </div>

                <div class="stat-card">
                    <h2>Fast</h2>
                    <p>Performance</p>
                </div>

            </div>

        </div>

        <!-- RIGHT -->

        <div class="hero-right">

            <div class="glass-card">

                <img src="images/students.png">

                <div class="floating-box one">
                    <i class="fa-solid fa-user-graduate"></i>
                    Student Records
                </div>

                <div class="floating-box two">
                    <i class="fa-solid fa-chart-column"></i>
                    GPA Reports
                </div>

                <div class="floating-box three">
                    <i class="fa-solid fa-shield-halved"></i>
                    Secure Login
                </div>

            </div>

        </div>

    </section>

</body>
</html>