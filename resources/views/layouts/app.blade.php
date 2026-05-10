<!DOCTYPE html>
<html>
<head>
    <title>QR Attendance System</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
        }

        body{
            background:#f4fff4;
        }

        .sidebar{
            position:fixed;
            left:0;
            top:0;
            width:250px;
            height:100vh;
            background:#1b8f3a;
            color:white;
            padding:20px;
        }

        .sidebar h2{
            margin-bottom:30px;
            text-align:center;
        }

        .sidebar a{
            display:block;
            color:white;
            text-decoration:none;
            padding:12px;
            margin-bottom:10px;
            border-radius:8px;
            transition:0.3s;
        }

        .sidebar a:hover{
            background:#14692b;
        }

        .main{
            margin-left:250px;
            min-height:100vh;
        }

        .navbar{
            background:white;
            padding:20px;
            box-shadow:0 2px 5px rgba(0,0,0,0.1);
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .content{
            padding:30px;
        }

        .cards{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:20px;
            margin-top:30px;
        }

        .card{
            background:white;
            padding:25px;
            border-radius:12px;
            box-shadow:0 3px 10px rgba(0,0,0,0.1);
            border-left:8px solid #ffd84d;
        }

        .card h3{
            margin-bottom:10px;
            color:#1b8f3a;
        }

        .btn{
            display:inline-block;
            background:#ffd84d;
            color:#222;
            padding:10px 18px;
            border-radius:8px;
            text-decoration:none;
            font-weight:bold;
        }

    </style>

</head>
<body>

    <div class="sidebar">

        <h2>QR Attendance</h2>

        <a href="/dashboard">Dashboard</a>
        <a href="/students">Students</a>
        <a href="#">Teachers</a>
        <a href="#">Attendance</a>
        <a href="{{ route('attendance.report') }}">Report</a>
        <a href="/scanner">QR Scanner</a>

    </div>

    <div class="main">

        <div class="navbar">

            <h3>
                Welcome, {{ auth()->user()->name }}
            </h3>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button class="btn">
                    Logout
                </button>
            </form>

        </div>

        <div class="content">

            @yield('content')

        </div>

    </div>

</body>
</html>