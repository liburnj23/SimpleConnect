<?php
session_start();
require 'db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch user info
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $newUsername = trim($_POST['username']);
    $photoPath = $user['photo']; // Default to current

    // If new photo uploaded
    if (!empty($_FILES['photo']['name'])) {
        $uploadDir = "uploads/";
        $fileName = time() . "_" . basename($_FILES["photo"]["name"]);
        $targetFile = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFile)) {
            $photoPath = $targetFile;

            // Optional: delete old photo
            if ($user['photo'] && file_exists($user['photo'])) {
                unlink($user['photo']);
            }
        } else {
            echo "<p style='color:red;'>❌ Failed to upload new photo.</p>";
        }
    }

    // Update database
    $stmt = $pdo->prepare("UPDATE users SET username = ?, photo = ? WHERE id = ?");
    if ($stmt->execute([$newUsername, $photoPath, $_SESSION['user_id']])) {
        echo "<p style='color:green;'>✅ Profile updated successfully.</p>";
        $_SESSION['username'] = $newUsername; // Update session name
        // Refresh user info
        $user['username'] = $newUsername;
        $user['photo'] = $photoPath;
    } else {
        echo "<p style='color:red;'>❌ Failed to update profile.</p>";
    }
}
?>

<h2>My Profile - SimpleAuth</h2>

<form method="post" enctype="multipart/form-data">
    <label>Username:</label><br>
    <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required><br><br>

    <?php if ($user['photo']): ?>
        <label>Current Photo:</label><br>
        <img src="<?= htmlspecialchars($user['photo']) ?>" alt="Profile Photo" style="width:120px; border-radius:50%;"><br><br>
    <?php endif; ?>

    <label>Change Photo:</label><br>
    <input type="file" name="photo" accept="image/*"><br><br>

    <button type="submit">Save Changes</button>
</form>

<p><a href="dashboard.php">⬅ Back to Dashboard</a></p>
<form method="post" enctype="multipart/form-data">
  <input type="file" name="photo" accept="image/*"><br><br>
  <button type="submit">Upload Photo</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_FILES['photo']['name'])) {
    $uploadDir = "uploads/";
    $fileName = time() . "_" . basename($_FILES["photo"]["name"]);
    $targetFile = $uploadDir . $fileName;

    if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFile)) {
        // Save $targetFile to database for logged-in user
        $stmt = $pdo->prepare("UPDATE users SET photo = ? WHERE id = ?");
        $stmt->execute([$targetFile, $_SESSION['user_id']]);
        echo "Photo uploaded successfully!";
    } else {
        echo "Failed to upload photo.";
    }
}
?>

