<?php
$page_title = "Admin Panel - Sistem PKL";
require_once 'includes/header.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    $_SESSION['error'] = "Akses ditolak. Halaman ini hanya untuk admin.";
    header("Location: dashboard.php");
    exit();
}

require_once 'includes/auth.php';

// Create database connection
$database = new Database();
$db = $database->getConnection();

if (!$db) {
    $_SESSION['error'] = "Koneksi database gagal!";
    header("Location: dashboard.php");
    exit();
}

$pendaftaran = new Pendaftaran($db);
$perusahaan = new Perusahaan($db);
$jurusan = new Jurusan($db);
$userManagement = new UserManagement($db);

// Handle actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = $_GET['id'];
    
    switch($action) {
        case 'approve':
            if ($pendaftaran->updateStatus($id, 'diterima', 'Pendaftaran disetujui oleh admin')) {
                $_SESSION['success'] = "Pendaftaran berhasil disetujui";
            } else {
                $_SESSION['error'] = "Gagal menyetujui pendaftaran";
            }
            break;
        case 'reject':
            $catatan = $_POST['catatan'] ?? 'Pendaftaran ditolak';
            if ($pendaftaran->updateStatus($id, 'ditolak', $catatan)) {
                $_SESSION['success'] = "Pendaftaran berhasil ditolak";
            } else {
                $_SESSION['error'] = "Gagal menolak pendaftaran";
            }
            break;
        case 'delete_pendaftaran':
            if ($pendaftaran->delete($id)) {
                $_SESSION['success'] = "Pendaftaran berhasil dihapus";
            } else {
                $_SESSION['error'] = "Gagal menghapus pendaftaran";
            }
            break;
        case 'delete_perusahaan':
            if ($perusahaan->delete($id)) {
                $_SESSION['success'] = "Perusahaan berhasil dihapus";
            } else {
                $_SESSION['error'] = "Gagal menghapus perusahaan";
            }
            break;
        case 'delete_jurusan':
            if ($jurusan->delete($id)) {
                $_SESSION['success'] = "Jurusan berhasil dihapus";
            } else {
                $_SESSION['error'] = "Gagal menghapus jurusan";
            }
            break;
        case 'delete_user':
            if ($userManagement->delete($id)) {
                $_SESSION['success'] = "User berhasil dinonaktifkan";
            } else {
                $_SESSION['error'] = "Gagal menonaktifkan user";
            }
            break;
    }
    header("Location: admin.php");
    exit();
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_perusahaan'])) {
        $data = [
            'kode_perusahaan' => sanitize_input($_POST['kode_perusahaan']),
            'nama_perusahaan' => sanitize_input($_POST['nama_perusahaan']),
            'alamat' => sanitize_input($_POST['alamat']),
            'telepon' => sanitize_input($_POST['telepon']),
            'email' => sanitize_input($_POST['email']),
            'pic_nama' => sanitize_input($_POST['pic_nama']),
            'pic_telepon' => sanitize_input($_POST['pic_telepon']),
            'kuota' => sanitize_input($_POST['kuota'])
        ];
        
        if ($perusahaan->create($data)) {
            $_SESSION['success'] = "Perusahaan berhasil ditambahkan";
        } else {
            $_SESSION['error'] = "Gagal menambahkan perusahaan";
        }
    }
    
    if (isset($_POST['add_jurusan'])) {
        $data = [
            'kode_jurusan' => sanitize_input($_POST['kode_jurusan']),
            'nama_jurusan' => sanitize_input($_POST['nama_jurusan']),
            'keterangan' => sanitize_input($_POST['keterangan'])
        ];
        
        if ($jurusan->create($data)) {
            $_SESSION['success'] = "Jurusan berhasil ditambahkan";
        } else {
            $_SESSION['error'] = "Gagal menambahkan jurusan";
        }
    }
    
    if (isset($_POST['add_user'])) {
        $data = [
            'username' => sanitize_input($_POST['username']),
            'password' => sanitize_input($_POST['password']),
            'nama' => sanitize_input($_POST['nama']),
            'email' => sanitize_input($_POST['email']),
            'role' => sanitize_input($_POST['role'])
        ];
        
        if ($userManagement->create($data)) {
            $_SESSION['success'] = "User berhasil ditambahkan";
        } else {
            $_SESSION['error'] = "Gagal menambahkan user";
        }
    }
    
    header("Location: admin.php");
    exit();
}

// Get all data
$all_pendaftaran = $pendaftaran->readAll();
$all_perusahaan = $perusahaan->readAll();
$all_jurusan = $jurusan->readAll();
$all_users = $userManagement->readAll();
$stats = $pendaftaran->getStatistics();
?>

<div class="row">
    <div class="col-12">
        <h2><i class="fas fa-cog"></i> Panel Administrator</h2>
        <p class="text-muted">Kelola semua data sistem PKL</p>
    </div>
</div>

<!-- Statistics -->
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card stat-card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5>Total Pendaftar</h5>
                        <h2><?php echo $stats['total']; ?></h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card stat-card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5>Diterima</h5>
                        <h2><?php echo $stats['diterima']; ?></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card stat-card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5>Menunggu</h5>
                        <h2><?php echo $stats['menunggu']; ?></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card stat-card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5>Ditolak</h5>
                        <h2><?php echo $stats['ditolak']; ?></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card stat-card bg-secondary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5>Dibatalkan</h5>
                        <h2><?php echo $stats['dibatalkan']; ?></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabs Navigation -->
<ul class="nav nav-tabs mt-4" id="adminTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="pendaftaran-tab" data-bs-toggle="tab" data-bs-target="#pendaftaran" type="button">
            <i class="fas fa-list"></i> Kelola Pendaftaran
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="perusahaan-tab" data-bs-toggle="tab" data-bs-target="#perusahaan" type="button">
            <i class="fas fa-building"></i> Data Perusahaan
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="jurusan-tab" data-bs-toggle="tab" data-bs-target="#jurusan" type="button">
            <i class="fas fa-book"></i> Data Jurusan
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="users-tab" data-bs-toggle="tab" data-bs-target="#users" type="button">
            <i class="fas fa-users-cog"></i> Manajemen User
        </button>
    </li>
</ul>

<!-- Tab Content -->
<div class="tab-content mt-3" id="adminTabsContent">
    
    <!-- Tab 1: Kelola Pendaftaran -->
    <div class="tab-pane fade show active" id="pendaftaran" role="tabpanel">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-list"></i> Data Pendaftaran PKL</h5>
            </div>
            <div class="card-body">
                <?php if ($all_pendaftaran && $all_pendaftaran->rowCount() > 0): ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama Siswa</th>
                                <th>Jurusan</th>
                                <th>Perusahaan</th>
                                <th>Tanggal Daftar</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; while ($row = $all_pendaftaran->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($row['nama_siswa']); ?></td>
                                <td><?php echo htmlspecialchars($row['nama_jurusan']); ?></td>
                                <td><?php echo htmlspecialchars($row['nama_perusahaan']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($row['tanggal_daftar'])); ?></td>
                                <td>
                                    <span class="badge bg-<?php 
                                        echo $row['status'] == 'diterima' ? 'success' : 
                                             ($row['status'] == 'ditolak' ? 'danger' : 
                                             ($row['status'] == 'dibatalkan' ? 'secondary' : 'warning')); ?>">
                                        <?php echo ucfirst($row['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($row['status'] == 'menunggu'): ?>
                                    <button class="btn btn-success btn-sm" onclick="approvePendaftaran(<?php echo $row['id']; ?>)">
                                        <i class="fas fa-check"></i> Terima
                                    </button>
                                    <button class="btn btn-danger btn-sm" onclick="showRejectForm(<?php echo $row['id']; ?>)">
                                        <i class="fas fa-times"></i> Tolak
                                    </button>
                                    <?php endif; ?>
                                    <button class="btn btn-danger btn-sm" onclick="deletePendaftaran(<?php echo $row['id']; ?>)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Tidak ada data pendaftaran.
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Tab 2: Data Perusahaan -->
    <div class="tab-pane fade" id="perusahaan" role="tabpanel">
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-plus"></i> Tambah Perusahaan</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label">Kode Perusahaan</label>
                                <input type="text" class="form-control" name="kode_perusahaan" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Perusahaan</label>
                                <input type="text" class="form-control" name="nama_perusahaan" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Alamat</label>
                                <textarea class="form-control" name="alamat" rows="3" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Telepon</label>
                                <input type="text" class="form-control" name="telepon">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">PIC Nama</label>
                                <input type="text" class="form-control" name="pic_nama">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">PIC Telepon</label>
                                <input type="text" class="form-control" name="pic_telepon">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kuota</label>
                                <input type="number" class="form-control" name="kuota" value="5" required>
                            </div>
                            <button type="submit" name="add_perusahaan" class="btn btn-primary">Tambah Perusahaan</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-building"></i> Daftar Perusahaan</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($all_perusahaan && $all_perusahaan->rowCount() > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Kode</th>
                                        <th>Nama Perusahaan</th>
                                        <th>Alamat</th>
                                        <th>Telepon</th>
                                        <th>Kuota</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $all_perusahaan->fetch(PDO::FETCH_ASSOC)): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['kode_perusahaan']); ?></td>
                                        <td><?php echo htmlspecialchars($row['nama_perusahaan']); ?></td>
                                        <td><?php echo substr(htmlspecialchars($row['alamat']), 0, 50) . '...'; ?></td>
                                        <td><?php echo htmlspecialchars($row['telepon']); ?></td>
                                        <td><?php echo htmlspecialchars($row['kuota']); ?></td>
                                        <td>
                                            <button class="btn btn-danger btn-sm" onclick="deletePerusahaan(<?php echo $row['id']; ?>)">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Tidak ada data perusahaan.
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab 3: Data Jurusan -->
    <div class="tab-pane fade" id="jurusan" role="tabpanel">
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-plus"></i> Tambah Jurusan</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label">Kode Jurusan</label>
                                <input type="text" class="form-control" name="kode_jurusan" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Jurusan</label>
                                <input type="text" class="form-control" name="nama_jurusan" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Keterangan</label>
                                <textarea class="form-control" name="keterangan" rows="3"></textarea>
                            </div>
                            <button type="submit" name="add_jurusan" class="btn btn-primary">Tambah Jurusan</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-book"></i> Daftar Jurusan</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($all_jurusan && $all_jurusan->rowCount() > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Kode</th>
                                        <th>Nama Jurusan</th>
                                        <th>Keterangan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $all_jurusan->fetch(PDO::FETCH_ASSOC)): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['kode_jurusan']); ?></td>
                                        <td><?php echo htmlspecialchars($row['nama_jurusan']); ?></td>
                                        <td><?php echo htmlspecialchars($row['keterangan']); ?></td>
                                        <td>
                                            <button class="btn btn-danger btn-sm" onclick="deleteJurusan(<?php echo $row['id']; ?>)">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Tidak ada data jurusan.
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab 4: Manajemen User -->
    <div class="tab-pane fade" id="users" role="tabpanel">
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-plus"></i> Tambah User</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" class="form-control" name="username" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" name="password" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" name="nama" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Role</label>
                                <select class="form-select" name="role" required>
                                    <option value="siswa">Siswa</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
                            <button type="submit" name="add_user" class="btn btn-primary">Tambah User</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-users-cog"></i> Daftar User</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($all_users && $all_users->rowCount() > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Username</th>
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $all_users->fetch(PDO::FETCH_ASSOC)): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['username']); ?></td>
                                        <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $row['role'] == 'admin' ? 'danger' : 'primary'; ?>">
                                                <?php echo ucfirst($row['role']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?php echo $row['is_active'] ? 'success' : 'secondary'; ?>">
                                                <?php echo $row['is_active'] ? 'Aktif' : 'Nonaktif'; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-danger btn-sm" onclick="deleteUser(<?php echo $row['id']; ?>)">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Tidak ada data user.
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tolak Pendaftaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="rejectForm" method="POST" action="admin.php">
                    <input type="hidden" name="id" id="rejectId">
                    <div class="mb-3">
                        <label class="form-label">Alasan Penolakan</label>
                        <textarea class="form-control" name="catatan" rows="4" required></textarea>
                    </div>
                    <div class="text-end">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Tolak Pendaftaran</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function approvePendaftaran(id) {
    if (confirm('Apakah Anda yakin ingin menerima pendaftaran ini?')) {
        window.location.href = 'admin.php?action=approve&id=' + id;
    }
}

function showRejectForm(id) {
    document.getElementById('rejectId').value = id;
    new bootstrap.Modal(document.getElementById('rejectModal')).show();
}

function deletePendaftaran(id) {
    if (confirm('Apakah Anda yakin ingin menghapus pendaftaran ini?')) {
        window.location.href = 'admin.php?action=delete_pendaftaran&id=' + id;
    }
}

function deletePerusahaan(id) {
    if (confirm('Apakah Anda yakin ingin menghapus perusahaan ini?')) {
        window.location.href = 'admin.php?action=delete_perusahaan&id=' + id;
    }
}

function deleteJurusan(id) {
    if (confirm('Apakah Anda yakin ingin menghapus jurusan ini?')) {
        window.location.href = 'admin.php?action=delete_jurusan&id=' + id;
    }
}

function deleteUser(id) {
    if (confirm('Apakah Anda yakin ingin menonaktifkan user ini?')) {
        window.location.href = 'admin.php?action=delete_user&id=' + id;
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>