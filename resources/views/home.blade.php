<!DOCTYPE html>
<html>
<head>
    <title>QR Attendance System</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f7fff8;
        }

        .navbar {
            background: #1b8f3a;
            color: white;
            padding: 20px 40px;
            font-size: 24px;
            font-weight: bold;
        }

        .hero {
            padding: 80px 40px;
            text-align: center;
        }

        .hero h1 {
            color: #0f5f28;
            font-size: 42px;
        }

        .hero p {
            font-size: 18px;
            color: #333;
        }

        .btn {
            display: inline-block;
            margin-top: 25px;
            padding: 14px 25px;
            background: #ffd84d;
            color: #222;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }

        .cards {
            display: flex;
            justify-content: center;
            gap: 20px;
            padding: 30px;
        }

        .card {
            background: white;
            border-left: 8px solid #1b8f3a;
            padding: 25px;
            width: 250px;
            box-shadow: 0 3px 10px #ccc;
            border-radius: 10px;
        }
    </style>
</head>
<body>

    <div class="navbar">
        QR Attendance System
    </div>

    <div class="hero">
        <h1>Welcome to QR Attendance System</h1>
        <p>Manage students, scan QR codes, and generate attendance reports.</p>
        <a href="#" class="btn">Get Started</a>
    </div>

    <div class="cards">
        <div class="card">
            <h3>Admin</h3>
            <p>Manage students, teachers, QR codes, and reports.</p>
        </div>

        <div class="card">
            <h3>Teacher</h3>
            <p>View advisory class attendance and student records.</p>
        </div>

        <div class="card">
            <h3>QR Scanner</h3>
            <p>Scan student QR codes for log in and log out.</p>
        </div>
    </div>

</body>
</html>
