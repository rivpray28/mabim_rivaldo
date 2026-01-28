<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mabim Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="dashboard-body">
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="logo">
                <h2>MABIM 2026</h2>
            </div>
            <nav>
                <ul>
                    <li class="active"><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                    <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
                </ul>
            </nav>
            <div class="logout">
                <a href="index.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header>
                <h1>Welcome, Rivaldo</h1>
                <div class="user-info">
                    <span>Students</span>
                    <div class="avatar"><i class="fas fa-user-circle"></i></div>
                </div>
            </header>

            <div class="cards-grid">
                <div class="card">
                    <div class="card-icon"><i class="fas fa-users"></i></div>
                    <h3>Total Participants</h3>
                    <p>60-+
                    </p>
                </div>
                <div class="card">
                    <div class="card-icon"><i class="fas fa-check-circle"></i></div>
                    <h3>Yang Hadir</h3>
                    <p>85%</p>
                </div>
                <div class="card">
                    <div class="card-icon"><i class="fas fa-bell"></i></div>
                    <h3>Berapa Kelas</h3>
                    <p>3 A B C</p>
                </div>
            </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>

</html>