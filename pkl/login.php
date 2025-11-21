<?php
// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include functions
require_once 'includes/functions.php';

// If user is already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    redirect('dashboard.php');
}

// Initialize variables
$error = '';

// Process login form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Include auth class
    require_once 'includes/auth.php';
    
    // Create database connection
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db) {
        $auth = new Auth($db);
        
        $username = sanitize_input($_POST['username'] ?? '');
        $password = sanitize_input($_POST['password'] ?? '');
        
        if ($auth->login($username, $password)) {
            redirect('dashboard.php');
        } else {
            $error = "Username atau password salah!";
        }
    } else {
        $error = "Koneksi database gagal!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem PKL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="login-body">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="login-card">
                    <div class="card-header text-center">
                        <h3>Sistem Pendaftaran PKL</h3>
                        <p class="text-muted">SMK Negeri Contoh</p>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" name="username" required 
                                       value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Login</button>
                        </form>
                        <div class="text-center mt-3">
                            <small class="text-muted">
                                <strong>Default Account:</strong><br>
                                Admin: admin / password<br>
                                Siswa: siswa1 / password
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>