<?php
$page_title = "Laporan Pendaftaran PKL";
require_once 'includes/header.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'includes/auth.php';

// Create database connection
$database = new Database();
$db = $database->getConnection();

if ($db) {
    $pendaftaran = new Pendaftaran($db);
    
    // Get all pendaftaran for admin, only user's pendaftaran for siswa
    if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
        $all_pendaftaran = $pendaftaran->readAll();
    } else {
        $all_pendaftaran = $pendaftaran->readBySiswa($_SESSION['user_id']);
    }
} else {
    $all_pendaftaran = null;
    $_SESSION['error'] = "Koneksi database gagal!";
}
?>

<div class="row">
    <div class="col-12">
        <h2><i class="fas fa-chart-bar"></i> Laporan Pendaftaran PKL</h2>
        <p class="text-muted">Lihat status dan riwayat pendaftaran PKL</p>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-list"></i> Data Pendaftaran</h5>
            </div>
            <div class="card-body">
                <?php if ($all_pendaftaran && $all_pendaftaran->rowCount() > 0): ?>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                                <th>Nama Siswa</th>
                                <th>Username</th>
                                <?php endif; ?>
                                <th>Jurusan</th>
                                <th>Perusahaan</th>
                                <th>Tahun Ajaran</th>
                                <th>Semester</th>
                                <th>Tanggal Mulai</th>
                                <th>Tanggal Selesai</th>
                                <th>Tanggal Daftar</th>
                                <th>Status</th>
                                <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                                <th>Catatan Admin</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $all_pendaftaran->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                                <td><?php echo htmlspecialchars($row['nama_siswa']); ?></td>
                                <td><?php echo htmlspecialchars($row['username']); ?></td>
                                <?php endif; ?>
                                <td><?php echo htmlspecialchars($row['nama_jurusan']); ?></td>
                                <td><?php echo htmlspecialchars($row['nama_perusahaan']); ?></td>
                                <td><?php echo htmlspecialchars($row['tahun_ajaran']); ?></td>
                                <td><?php echo ucfirst($row['semester']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($row['tanggal_mulai'])); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($row['tanggal_selesai'])); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($row['tanggal_daftar'])); ?></td>
                                <td>
                                    <span class="badge bg-<?php 
                                        echo $row['status'] == 'diterima' ? 'success' : 
                                             ($row['status'] == 'ditolak' ? 'danger' : 
                                             ($row['status'] == 'dibatalkan' ? 'secondary' : 'warning')); ?>">
                                        <?php echo ucfirst($row['status']); ?>
                                    </span>
                                </td>
                                <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                                <td><?php echo htmlspecialchars($row['catatan_admin'] ?? '-'); ?></td>
                                <?php endif; ?>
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
</div>

<?php require_once 'includes/footer.php'; ?>