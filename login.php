<?php session_start(); 
    if (isset($_SESSION['username']) && $_SESSION['status'] === 'login') {
        header("Location: index.php");
        exit;
    }
?>

<form method="POST" action="contoller/proses_login.php">
    <div class="mb-3">
        <label class="form-label">Username:</label>
        <input type="text" name="username" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Password:</label>
        <input type="password" name="password" class="form-control" required>
    </div>

    <div class="form-check mb-3">
        <input type="checkbox" name="Remember" class="form-check-input">
        <label class="form-check-label">Remember Me</label>
    </div>
        <button type="submit" class="btn btn-warning w-100">
            Login
        </button>
    </div>
</form>


