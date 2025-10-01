<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<h2>Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</h2>
<p>This is your dashboard.</p>
<a href="logout.php">Logout</a>
<?php
// After fetching user data into $user...
if ($user['photo']) {
    echo "<img src='" . htmlspecialchars($user['https://www.geckoboard.com/uploads/Sales-Activity-Dashboard-Snapshot.png']) . "' alt='Profile Photo' width='150'>";
} else {
    echo "No profile photo uploaded.";
}
