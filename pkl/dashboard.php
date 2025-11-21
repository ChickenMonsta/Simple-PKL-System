<?php
$page_title = "Dashboard - Sistem PKL";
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
    $stats = $pendaftaran->getStatistics();
    $recent_pendaftaran = $pendaftaran->readAll();
} else {
    $stats = ['total' => 0, 'diterima' => 0, 'ditolak' => 0, 'menunggu' => 0, 'dibatalkan' => 0];
    $recent_pendaftaran = null;
}
?>

<div class="row">
    <div class="col-12">
        <h2>Dashboard</h2>
        <p class="text-muted">Selamat datang, <?php echo htmlspecialchars($_SESSION['nama']); ?>!</p>
    </div>
</div>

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

<div class="row mt-5">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Pendaftaran Terbaru</h5>
            </div>
            <div class="card-body">
                <?php if ($recent_pendaftaran): ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>NIS</th>
                                <th>Perusahaan</th>
                                <th>Tanggal Daftar</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $recent_pendaftaran->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['nama_siswa']); ?></td>
                                <td><?php echo htmlspecialchars($row['username']); ?></td>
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
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p class="text-muted">Tidak ada data pendaftaran.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>