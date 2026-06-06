<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

$students = mysqli_query($conn, "SELECT * FROM students");

$total_students = mysqli_num_rows($students);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard</title>

<link rel="stylesheet" href="../css/dashboard.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>
<body>

<div class="dashboard">

    <!-- SIDEBAR -->

    <div class="sidebar">

        <div class="logo">
            <h2>SMS</h2>
        </div>

        <ul>

            <li class="active">
                <a href="#">
                    <i class="fa-solid fa-house"></i>
                    Dashboard
                </a>
            </li>

            <li>
                <a href="add_student.php">
                    <i class="fa-solid fa-user-plus"></i>
                    Add Student
                </a>
            </li>

            <li>
                <a href="#">
                    <i class="fa-solid fa-users"></i>
                    Students
                </a>
            </li>

            <li>
                <a href="#">
                    <i class="fa-solid fa-book"></i>
                    Courses
                </a>
            </li>

            <li>
                <a href="../logout.php">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Logout
                </a>
            </li>

        </ul>

    </div>

    <!-- MAIN -->

    <div class="main-content">

        <!-- TOPBAR -->

        <div class="topbar">

            <h1>Dashboard</h1>

            <div class="user">
                <i class="fa-solid fa-user"></i>
                <?php echo $_SESSION['username']; ?>
            </div>

        </div>

        <!-- CARDS -->

        <div class="cards">

            <div class="card">

                <div>
                    <h3><?php echo $total_students; ?></h3>
                    <p>Total Students</p>
                </div>

                <i class="fa-solid fa-users"></i>

            </div>

            <div class="card">

                <div>
                    <h3>12</h3>
                    <p>Courses</p>
                </div>

                <i class="fa-solid fa-book"></i>

            </div>

            <div class="card">

                <div>
                    <h3>98%</h3>
                    <p>Attendance</p>
                </div>

                <i class="fa-solid fa-chart-line"></i>

            </div>

        </div>

        <!-- TABLE -->

        <div class="table-container">

            <div class="table-header">
                <h2>Students List</h2>
            </div>

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Photo</th>
                        <th>Full Name</th>
                        <th>Gender</th>
                        <th>Course</th>
                        <th>Email</th>
                        <th>Phone</th>
                    </tr>
                </thead>

                <tbody>

                <?php while($row = mysqli_fetch_assoc($students)){ ?>

                    <tr>

                        <td><?php echo $row['id']; ?></td>

                        <td>
                            <img src="uploads/<?php echo $row['photo']; ?>" class="student-img">
                        </td>

                        <td><?php echo $row['fullname']; ?></td>

                        <td><?php echo $row['gender']; ?></td>

                        <td><?php echo $row['course']; ?></td>

                        <td><?php echo $row['email']; ?></td>

                        <td><?php echo $row['phone']; ?></td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>