<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
include 'header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $username    = trim($_POST['username'] ?? '');
    $password    = $_POST['password'] ?? '';
    $last_name   = trim($_POST['last_name'] ?? '');
    $course      = trim($_POST['course'] ?? '');
    $year_sec    = trim($_POST['year_section'] ?? '');

    if ($username === '' || $password === '' || $name === '' || $last_name === '' || $course === '' || $year_sec === '') {
        $error = "All fields are required.";
    } else {
        // check if username exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Username already exists!";
        } else {
            $stmt->close();

            // hash password
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            // insert user
            $stmt2 = $conn->prepare("
                INSERT INTO users (username, password_hash, role, name, last_name, course, year_section, created_at)
                VALUES (?, ?, 'student', ?, ?, ?, ?, NOW())
            ");
            $stmt2->bind_param("ssssss", $username, $hashed, $name, $last_name, $course, $year_sec);

            if ($stmt2->execute()) {
                $success = "Registration successful! You can now login.";
            } else {
                $error = "Database error: " . $conn->error;
            }
            $stmt2->close();
        }
        $stmt->close();
    }
}
?>

<div class="card">
    <h2>Create Account</h2>
    <p>Student Registration</p>

    <?php if(!empty($error)): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if(!empty($success)): ?>
      <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

   <form method="post">
        <div class="form-group">
            <label for="username">Username</label>
            <input id="username" name="username" placeholder="Enter a username" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" placeholder="Create a password" required>
        </div>
        <div class="form-group">
            <label for="name">First Name</label>
            <input id="name" name="name" placeholder="Your first name" required>
        </div>
        <div class="form-group">
            <label for="last_name">Last Name</label>
            <input id="last_name" name="last_name" placeholder="Your last name" required>
        </div>
        <div class="form-group">
            <label for="course">Course</label>
            <input id="course" name="course" placeholder="e.g. BSIT" required>
        </div>
        <div class="form-group">
            <label for="year_section">Year & Section</label>
            <input id="year_section" name="year_section" placeholder="e.g. 3A" required>
        </div>
        <button type="submit" class="btn">Create Account</button>
    </form>


    <p>Already have an account? <a href="login.php">Login</a></p>
</div>

<?php include 'footer.php'; ?>
