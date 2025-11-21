<?php
$page_title = "Detail Pendaftaran PKL";
require_once 'includes/header.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check if id parameter exists
if (!isset($_GET['id'])) {
    $_SESSION['error'] = "Data tidak ditemukan!";
    header("Location: laporan.php");
    exit();
}

require_once 'includes/auth.php';

// Create database connection
$database = new Database();
$db = $database->getConnection();

if (!$db) {
    $_SESSION['error'] = "Koneksi database gagal!";
    header("Location: laporan.php");
    exit();
}

$pendaftaran = new Pendaftaran($db);
$detail = $pendaftaran->getDetail($_GET['id']);

if (!$detail) {
    $_SESSION['error'] = "Data pendaftaran tidak ditemukan!";
    header("Location: laporan.php");
    exit();
}

// Check permission - hanya admin atau pemilik data yang bisa melihat
if ($_SESSION['role'] != 'admin' && $detail['siswa_id'] != $_SESSION['user_id']) {
    $_SESSION['error'] = "Akses ditolak!";
    header("Location: laporan.php");
    exit();
}
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="page-title"><i class="fas fa-eye"></i> Detail Pendaftaran PKL</h2>
                <p class="page-subtitle">Informasi lengkap pendaftaran PKL</p>
            </div>
            <a href="laporan.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-user-graduate"></i> Data Siswa</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="40%">Nama Lengkap</th>
                        <td><?php echo htmlspecialchars($detail['nama_siswa']); ?></td>
                    </tr>
                    <tr>
                        <th>NIS</th>
                        <td><?php echo htmlspecialchars($detail['nis']); ?></td>
                    </tr>
                    <tr>
                        <th>Kelas</th>
                        <td><?php echo htmlspecialchars($detail['kelas']); ?></td>
                    </tr>
                    <tr>
                        <th>Jurusan</th>
                        <td><?php echo htmlspecialchars($detail['jurusan']); ?></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td><?php echo htmlspecialchars($detail['email'] ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <th>Telepon</th>
                        <td><?php echo htmlspecialchars($detail['telepon'] ?? '-'); ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-building"></i> Data Perusahaan</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="40%">Nama Perusahaan</th>
                        <td><?php echo htmlspecialchars($detail['nama_perusahaan']); ?></td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td><?php echo htmlspecialchars($detail['alamat_perusahaan']); ?></td>
                    </tr>
                    <tr>
                        <th>Telepon</th>
                        <td><?php echo htmlspecialchars($detail['telepon_perusahaan'] ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td><?php echo htmlspecialchars($detail['email_perusahaan'] ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <th>PIC</th>
                        <td><?php echo htmlspecialchars($detail['pic_nama'] ?? '-'); ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-calendar-alt"></i> Waktu PKL</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="40%">Tahun Ajaran</th>
                        <td><?php echo htmlspecialchars($detail['tahun_ajaran']); ?></td>
                    </tr>
                    <tr>
                        <th>Semester</th>
                        <td><?php echo ucfirst($detail['semester']); ?></td>
                    </tr>
                    <tr>
                        <th>Tanggal Mulai</th>
                        <td><?php echo date('d/m/Y', strtotime($detail['tanggal_mulai'])); ?></td>
                    </tr>
                    <tr>
                        <th>Tanggal Selesai</th>
                        <td><?php echo date('d/m/Y', strtotime($detail['tanggal_selesai'])); ?></td>
                    </tr>
                    <tr>
                        <th>Lama PKL</th>
                        <td>
                            <?php
                            $start = new DateTime($detail['tanggal_mulai']);
                            $end = new DateTime($detail['tanggal_selesai']);
                            $interval = $start->diff($end);
                            echo $interval->format('%m bulan %d hari');
                            ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-info-circle"></i> Status Pendaftaran</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="40%">Status</th>
                        <td>
                            <span class="badge bg-<?php 
                                echo $detail['status'] == 'diterima' ? 'success' : 
                                     ($detail['status'] == 'ditolak' ? 'danger' : 
                                     ($detail['status'] == 'dibatalkan' ? 'secondary' : 'warning')); ?>">
                                <?php echo ucfirst($detail['status']); ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Tanggal Daftar</th>
                        <td><?php echo date('d/m/Y H:i', strtotime($detail['tanggal_daftar'])); ?></td>
                    </tr>
                    <tr>
                        <th>Terakhir Update</th>
                        <td><?php echo date('d/m/Y H:i', strtotime($detail['tanggal_update'])); ?></td>
                    </tr>
                    <?php if (!empty($detail['catatan_admin'])): ?>
                    <tr>
                        <th>Catatan Admin</th>
                        <td><?php echo htmlspecialchars($detail['catatan_admin']); ?></td>
                    </tr>
                    <?php endif; ?>
                </table>
                
                <?php if ($_SESSION['role'] == 'admin' && $detail['status'] == 'menunggu'): ?>
                <div class="mt-3">
                    <button class="btn btn-success btn-sm" onclick="approvePendaftaran(<?php echo $detail['id']; ?>)">
                        <i class="fas fa-check"></i> Terima
                    </button>
                    <button class="btn btn-danger btn-sm" onclick="showRejectForm(<?php echo $detail['id']; ?>)">
                        <i class="fas fa-times"></i> Tolak
                    </button>
                </div>
                <?php endif; ?>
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
</script>

<?php require_once 'includes/footer.php'; ?>