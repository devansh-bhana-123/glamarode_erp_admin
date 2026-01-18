<?php
session_start();
require 'config.php';


$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die("Database Connection Failed: " . $conn->connect_error);
    }

// --- Handle Toggle Dashboard Status ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_user_id'])) {
    $userIdToToggle = $_POST['toggle_user_id'];
    
    // Toggle logic: If 1 make 0, if 0 make 1
    $stmt = $conn->prepare("UPDATE user_details SET is_dashboard_live = IF(is_dashboard_live = 1, 0, 1) WHERE user_id = ?");
    $stmt->bind_param("s", $userIdToToggle);
    
    if ($stmt->execute()) {
        $message = "User status updated successfully.";
    } else {
        $error = "Error updating status: " . $conn->error;
    }
    $stmt->close();
}


if(!isset($_SESSION['admin_logged_in'])) {
    header('location: login.php');
    exit;
}

// --- Fetch Apps Catalogue ---
$appsQuery = "SELECT app_uid, app_name, price, sub_heading, last_updated FROM apps_catalogue";
$appsResult = $conn->query($appsQuery);

// --- Fetch Users with their Owned Apps ---
// We use LEFT JOIN to get ownership data and GROUP_CONCAT to list multiple apps in one cell
$usersQuery = "SELECT 
                u.user_id, 
                u.name_of_user, 
                u.email, 
                u.phone, 
                u.pending_amount, 
                u.is_dashboard_live,
                GROUP_CONCAT(o.app_id SEPARATOR ', ') as owned_apps
              FROM user_details u
              LEFT JOIN app_ownership o ON u.user_id = o.user_id
              GROUP BY u.user_id
              ORDER BY u.purchase_date DESC";
$usersResult = $conn->query($usersQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GlamARode Admin Panel</title>
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>

<div class="container">
    <header class="admin-header">
        <h1>Admin Control Panel</h1>
        <?php if(isset($message)) echo "<div class='alert success'>$message</div>"; ?>
        <?php if(isset($error)) echo "<div class='alert error'>$error</div>"; ?>

        <style>
            /* admin_style.css */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f4f6f9;
    margin: 0;
    padding: 20px;
    color: #333;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
}

.admin-header {
    margin-bottom: 30px;
    border-bottom: 2px solid #e1e4e8;
    padding-bottom: 20px;
}

h1 { color: #2c3e50; }
h2 { color: #34495e; margin-bottom: 15px; }

/* Panel Sections */
.panel-section {
    background: white;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    margin-bottom: 30px;
}

/* Tables */
.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

th {
    background-color: #f8f9fa;
    color: #555;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.85rem;
}

tr:hover {
    background-color: #f1f1f1;
}

/* Status Badges */
.status-badge {
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: bold;
    text-transform: uppercase;
}

.status-live {
    background-color: #d4edda;
    color: #155724;
}

.status-locked {
    background-color: #f8d7da;
    color: #721c24;
}

/* Buttons */
button {
    cursor: pointer;
    border: none;
    padding: 8px 12px;
    border-radius: 4px;
    font-size: 0.85rem;
    transition: background 0.2s;
}

.btn-toggle {
    width: 120px;
    color: white;
}

.btn-activate {
    background-color: #28a745; /* Green */
}
.btn-activate:hover { background-color: #218838; }

.btn-lock {
    background-color: #dc3545; /* Red */
}
.btn-lock:hover { background-color: #c82333; }

/* Alerts and Tags */
.alert {
    padding: 10px;
    margin-top: 10px;
    border-radius: 4px;
}
.success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
.error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

.tag {
    background-color: #e2e6ea;
    padding: 2px 6px;
    border-radius: 4px;
    font-size: 0.85rem;
}
.text-muted { color: #999; font-style: italic; }
        </style>
    </header>

    <section class="panel-section">
        <h2>App Catalogue Monitor</h2>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>App UID</th>
                        <th>App Name</th>
                        <th>Price (INR)</th>
                        <th>Sub Heading</th>
                        <th>Last Updated</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($appsResult->num_rows > 0): ?>
                        <?php while($app = $appsResult->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($app['app_uid']); ?></td>
                                <td><strong><?php echo htmlspecialchars($app['app_name']); ?></strong></td>
                                <td>₹<?php echo number_format($app['price']); ?></td>
                                <td><?php echo htmlspecialchars($app['sub_heading']); ?></td>
                                <td><?php echo htmlspecialchars($app['last_updated']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5">No apps found in catalogue.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel-section">
        <h2>Registered Users & Dashboard Control</h2>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Name</th>
                        <th>Contact Info</th>
                        <th>Owned Apps</th>
                        <th>Pending Amount</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($usersResult->num_rows > 0): ?>
                        <?php while($user = $usersResult->fetch_assoc()): ?>
                            <?php 
                                $isLive = $user['is_dashboard_live'] == 1; 
                                $statusClass = $isLive ? 'status-live' : 'status-locked';
                                $statusText = $isLive ? 'LIVE' : 'LOCKED';
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user['user_id']); ?></td>
                                <td><?php echo htmlspecialchars($user['name_of_user']); ?></td>
                                <td>
                                    <?php echo htmlspecialchars($user['email']); ?><br>
                                    <small><?php echo htmlspecialchars($user['phone']); ?></small>
                                </td>
                                <td>
                                    <?php 
                                        echo $user['owned_apps'] ? 
                                        "<span class='tag'>" . htmlspecialchars($user['owned_apps']) . "</span>" : 
                                        "<span class='text-muted'>None</span>"; 
                                    ?>
                                </td>
                                <td>₹<?php echo number_format($user['pending_amount'], 2); ?></td>
                                <td>
                                    <span class="status-badge <?php echo $statusClass; ?>">
                                        <?php echo $statusText; ?>
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" action="">
                                        <input type="hidden" name="toggle_user_id" value="<?php echo $user['user_id']; ?>">
                                        <button type="submit" class="btn-toggle <?php echo $isLive ? 'btn-lock' : 'btn-activate'; ?>">
                                            <?php echo $isLive ? 'Lock Dashboard' : 'Go Live'; ?>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7">No registered users found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

</body>
</html>