<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mabim Profile</title>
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
                    <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                    <li class="active"><a href="#"><i class="fas fa-user"></i> Profile</a></li>
                </ul>
            </nav>
            <div class="logout">
                <a href="index.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header>
                <h1>My Profile</h1>
                <div class="user-info">
                    <span id="header-name">Rivaldo</span>
                    <div class="avatar"><i class="fas fa-user-circle"></i></div>
                </div>
            </header>

            <div class="profile-container">
                <div class="profile-header-card">
                    <div class="profile-cover"></div>
                    <div class="profile-avatar">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <!-- Editable Name and Role -->
                    <input type="text" id="profile-name" class="editable-header" value="Admin User"
                        placeholder="Your Name">
                    <input type="text" id="profile-role" class="editable-sub" value="Administrator"
                        placeholder="Your Role">

                    <!-- Editable Bio -->
                    <textarea id="profile-bio" class="editable-bio" rows="3"
                        placeholder="Write your bio here...">Passionate about organizing MABIM 2026. Dedicated to creating an amazing experience for new students.</textarea>
                </div>

                <div class="profile-details-card">
                    <h3>Personal Information <span style="font-size: 12px; color: #aaa; font-weight: normal;">(Edit
                            fields to auto-save)</span></h3>
                    <div class="detail-row">
                        <div class="detail-item">
                            <span class="label">Full Name</span>
                            <input type="text" id="detail-fullname" class="editable-input" value="Admin User">
                        </div>
                        <div class="detail-item">
                            <span class="label">Username</span>
                            <input type="text" id="detail-username" class="editable-input" value="admin">
                        </div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-item">
                            <span class="label">Email</span>
                            <input type="text" id="detail-email" class="editable-input" value="admin@mabim.com">
                        </div>
                        <div class="detail-item">
                            <span class="label">Phone</span>
                            <input type="text" id="detail-phone" class="editable-input" value="+62 812 3456 7890">
                        </div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-item">
                            <span class="label">Department</span>
                            <input type="text" id="detail-department" class="editable-input" value="Computer Science">
                        </div>
                        <div class="detail-item">
                            <span class="label">Joined Date</span>
                            <input type="text" id="detail-joined" class="editable-input" value="January 2026">
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Auto-save Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const fields = [
                'profile-name', 'profile-role', 'profile-bio',
                'detail-fullname', 'detail-username', 'detail-email',
                'detail-phone', 'detail-department', 'detail-joined'
            ];

            // Load saved data
            fields.forEach(id => {
                const savedValue = localStorage.getItem(id);
                if (savedValue) {
                    const element = document.getElementById(id);
                    if (element) element.value = savedValue;

                    // Update header name if it's the fullname
                    if (id === 'profile-name') {
                        document.getElementById('header-name').innerText = savedValue;
                    }
                }
            });

            // Save data on input
            fields.forEach(id => {
                const element = document.getElementById(id);
                if (element) {
                    element.addEventListener('input', (e) => {
                        localStorage.setItem(id, e.target.value);

                        // Sync header name
                        if (id === 'profile-name') {
                            document.getElementById('header-name').innerText = e.target.value;
                        }
                    });
                }
            });
        });
    </script>
</body>

</html>