<?php
$page_title = "Pendaftaran PKL";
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
    $perusahaan = new Perusahaan($db);
    $jurusan = new Jurusan($db);
    $pendaftaran = new Pendaftaran($db);

    // Process form submission
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['jurusan_id'])) {
        $data = [
            'siswa_id' => $_SESSION['user_id'],
            'jurusan_id' => sanitize_input($_POST['jurusan_id']),
            'perusahaan_id' => sanitize_input($_POST['perusahaan_id']),
            'tahun_ajaran' => sanitize_input($_POST['tahun_ajaran']),
            'semester' => sanitize_input($_POST['semester']),
            'tanggal_mulai' => sanitize_input($_POST['tanggal_mulai']),
            'tanggal_selesai' => sanitize_input($_POST['tanggal_selesai'])
        ];
        
        if ($pendaftaran->create($data)) {
            $_SESSION['success'] = "Pendaftaran PKL berhasil dikirim! Status: Menunggu Konfirmasi";
            header("Location: pendaftaran.php");
            exit();
        } else {
            $_SESSION['error'] = "Gagal mengirim pendaftaran. Silakan coba lagi.";
        }
    }

    $perusahaan_list = $perusahaan->readAll();
    $jurusan_list = $jurusan->readAll();
    $my_pendaftaran = $pendaftaran->readBySiswa($_SESSION['user_id']);
} else {
    $perusahaan_list = $jurusan_list = $my_pendaftaran = null;
    $_SESSION['error'] = "Koneksi database gagal!";
}
?>

<div class="row">
    <div class="col-12">
        <h2><i class="fas fa-file-alt"></i> Form Pendaftaran PKL</h2>
        <p class="text-muted">Isi form berikut untuk mendaftar PKL</p>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tahun Ajaran</label>
                                <select class="form-select" name="tahun_ajaran" required>
                                    <option value="">Pilih Tahun Ajaran</option>
                                    <option value="2023/2024">2023/2024</option>
                                    <option value="2024/2025">2024/2025</option>
                                    <option value="2025/2026">2025/2026</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Semester</label>
                                <select class="form-select" name="semester" required>
                                    <option value="">Pilih Semester</option>
                                    <option value="ganjil">Ganjil</option>
                                    <option value="genap">Genap</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Jurusan</label>
                        <select class="form-select" name="jurusan_id" required>
                            <option value="">Pilih Jurusan</option>
                            <?php if ($jurusan_list): ?>
                                <?php while ($jurusan_row = $jurusan_list->fetch(PDO::FETCH_ASSOC)): ?>
                                <option value="<?php echo $jurusan_row['id']; ?>"><?php echo htmlspecialchars($jurusan_row['nama_jurusan']); ?></option>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Perusahaan</label>
                        <select class="form-select" name="perusahaan_id" required>
                            <option value="">Pilih Perusahaan</option>
                            <?php if ($perusahaan_list): ?>
                                <?php while ($perusahaan_row = $perusahaan_list->fetch(PDO::FETCH_ASSOC)): ?>
                                <option value="<?php echo $perusahaan_row['id']; ?>"><?php echo htmlspecialchars($perusahaan_row['nama_perusahaan']); ?></option>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Mulai</label>
                                <input type="date" class="form-control" name="tanggal_mulai" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Selesai</label>
                                <input type="date" class="form-control" name="tanggal_selesai" required>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Daftar PKL</button>
                </form>
            </div>
        </div>
        
        <!-- Riwayat Pendaftaran -->
        <div class="card mt-4">
            <div class="card-header">
                <h5><i class="fas fa-history"></i> Riwayat Pendaftaran Saya</h5>
            </div>
            <div class="card-body">
                <?php if ($my_pendaftaran && $my_pendaftaran->rowCount() > 0): ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Perusahaan</th>
                                <th>Jurusan</th>
                                <th>Tanggal Daftar</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $my_pendaftaran->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['nama_perusahaan']); ?></td>
                                <td><?php echo htmlspecialchars($row['nama_jurusan']); ?></td>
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
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Belum ada riwayat pendaftaran.
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-info-circle"></i> Informasi Pendaftaran</h5>
            </div>
            <div class="card-body">
                <p><strong>Status Pendaftaran:</strong> Menunggu konfirmasi dari admin</p>
                <p><strong>Proses:</strong></p>
                <ol>
                    <li>Isi form pendaftaran</li>
                    <li>Tunggu konfirmasi admin</li>
                    <li>Status akan diupdate</li>
                    <li>Cek di menu Laporan</li>
                </ol>
                <div class="alert alert-info">
                    <small>
                        <strong>Catatan:</strong><br>
                        - Pastikan data yang diisi benar<br>
                        - Perusahaan yang dipilih sesuai jurusan<br>
                        - Batas waktu pendaftaran sesuai pengumuman
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>