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
$success = '';

// Process registration form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Include auth class
    require_once 'includes/auth.php';
    
    // Create database connection
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db) {
        $userManagement = new UserManagement($db);
        
        $data = [
            'username' => sanitize_input($_POST['username'] ?? ''),
            'password' => sanitize_input($_POST['password'] ?? ''),
            'nama' => sanitize_input($_POST['nama'] ?? ''),
            'email' => sanitize_input($_POST['email'] ?? ''),
            'nis' => sanitize_input($_POST['nis'] ?? ''),
            'kelas' => sanitize_input($_POST['kelas'] ?? ''),
            'jurusan' => sanitize_input($_POST['jurusan'] ?? ''),
            'alamat' => sanitize_input($_POST['alamat'] ?? ''),
            'telepon' => sanitize_input($_POST['telepon'] ?? ''),
            'role' => 'siswa'
        ];
        
        // Validate required fields
        if (empty($data['username']) || empty($data['password']) || empty($data['nama']) || empty($data['nis'])) {
            $error = "Harap isi semua field yang wajib!";
        } elseif ($userManagement->create($data)) {
            $success = "Registrasi berhasil! Silakan login.";
        } else {
            $error = "Username sudah digunakan atau terjadi kesalahan!";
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
    <title>Register - Sistem PKL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="auth-body">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h2>Registrasi Siswa</h2>
                <p>Sistem Pendaftaran PKL</p>
            </div>
            <div class="auth-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Username *</label>
                                <input type="text" class="form-control" name="username" required 
                                       value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Password *</label>
                                <input type="password" class="form-control" name="password" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap *</label>
                        <input type="text" class="form-control" name="nama" required
                               value="<?php echo htmlspecialchars($_POST['nama'] ?? ''); ?>">
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">NIS *</label>
                                <input type="text" class="form-control" name="nis" required
                                       value="<?php echo htmlspecialchars($_POST['nis'] ?? ''); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Kelas *</label>
                                <input type="text" class="form-control" name="kelas" required
                                       value="<?php echo htmlspecialchars($_POST['kelas'] ?? ''); ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Jurusan *</label>
                        <select class="form-select" name="jurusan" required>
                            <option value="">Pilih Jurusan</option>
                            <option value="TKJ" <?php echo ($_POST['jurusan'] ?? '') == 'TKJ' ? 'selected' : ''; ?>>Teknik Komputer dan Jaringan</option>
                            <option value="RPL" <?php echo ($_POST['jurusan'] ?? '') == 'RPL' ? 'selected' : ''; ?>>Rekayasa Perangkat Lunak</option>
                            <option value="MM" <?php echo ($_POST['jurusan'] ?? '') == 'MM' ? 'selected' : ''; ?>>Multimedia</option>
                            <option value="AK" <?php echo ($_POST['jurusan'] ?? '') == 'AK' ? 'selected' : ''; ?>>Akuntansi</option>
                            <option value="PM" <?php echo ($_POST['jurusan'] ?? '') == 'PM' ? 'selected' : ''; ?>>Pemasaran</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email"
                               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Telepon</label>
                        <input type="text" class="form-control" name="telepon"
                               value="<?php echo htmlspecialchars($_POST['telepon'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Alamat</label>
                        <textarea class="form-control" name="alamat" rows="3"><?php echo htmlspecialchars($_POST['alamat'] ?? ''); ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100 mb-3">Daftar Sekarang</button>
                    
                    <div class="text-center">
                        <p>Sudah punya akun? <a href="login.php" class="text-primary">Login di sini</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>