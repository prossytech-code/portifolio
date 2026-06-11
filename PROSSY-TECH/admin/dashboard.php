<?php
session_start();
include"../config/database.php";

$visitors = mysqli_query($conn,
"SELECT COUNT(*) as total FROM visitors");

$visitor_data = mysqli_fetch_assoc($visitors);

$total_visitors = $visitor_data['total'];

$unread = mysqli_query($conn,"SELECT * FROM messages WHERE status = 'unread'");
$unread_count = mysqli_num_rows($unread);

$projects = mysqli_query($conn,"SELECT * FROM projects");
$messages = mysqli_query($conn,"SELECT * FROM messages");
$contacts = mysqli_query($conn,"SELECT * FROM contacts");

if(!isset($_SESSION['admin']))
{
    header("Location: login");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" type="text/css" href="../css/admin.css">
</head>
<body>

<div class="top-bar">
	<div class="brand">
    <img src="../images/logo.png" class="logo" alt="Prossy Tech">
    <h1>PROSSY TECH</h1>
</div>

    <div class="admin-profile">
        <img src="../images/admin.jpg" class="profile-pic" alt="Admin">
        <span>Admin</span>
    </div>

</div>

<div class="main-content">

    <h1>Welcome Admin</h1>

 <div class="dashboard-card">

    <a href="add_project" class="dashboard-link">
        ➕ Add New Project
    </a>

    <a href="view_projects" class="dashboard-link">
        📂 View All Projects
    </a>

    <a href="messages" class="dashboard-link">
        📩 Contact Messages
    </a>

    <a href="../index" class="dashboard-link">
        🌐 View Website
    </a>

    <a href="logout" class="dashboard-link logout-btn">
        🚪 Logout
    </a>

</div>

    <div class="cards">

    <a href="view_projects" class="card-link">
        <div class="card">
            <h2>📁 Projects</h2>
            <h1><?php echo mysqli_num_rows($projects); ?></h1>
        </div>
    </a>

    <a href="messages" class="dashboard-link">
    📩 Contact Messages

    <?php if($unread_count > 0){ ?>
        <span class="badge">
            <?php echo $unread_count; ?>
        </span>
    <?php } ?>
</a>

    <a href="messages" class="card-link">
        <div class="card">
            <h2>📞 Contacts</h2>
            <h1><?php echo mysqli_num_rows($messages); ?></h1>
        </div>
    </a>

    <div class="card">
    <h2>👥 Visitors</h2>
    <h1><?php echo $total_visitors; ?></h1>
</div>

    <div class="card">
        <h2>👤 Admin</h2>
        <h1>Online</h1>
    </div>

</div>
    
    </div>
<footer>
	@2026 PROMISE TECH | Admin Panel
</footer>

</body>
</html>