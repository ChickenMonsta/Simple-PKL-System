<?php
session_start();
require_once 'functions.php';
require_once 'config/database.php';

// Check if user is logged in, redirect to login if not
if (!is_logged_in() && basename($_SERVER['PHP_SELF']) != 'login.php' && basename($_SERVER['PHP_SELF']) != 'register.php') {
    redirect('login.php');
}

class Database {
    private $host = "localhost";
    private $db_name = "pkldb";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->exec("set names utf8");
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            error_log("Connection error: " . $exception->getMessage());
            return null;
        }
        return $this->conn;
    }
}

class Auth {
    private $conn;
    private $table_name = "users";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function login($username, $password) {
        if (!$this->conn) return false;
        
        $query = "SELECT id, username, password, role, nama, email, nis, kelas, jurusan FROM " . $this->table_name . " WHERE username = :username AND is_active = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        
        try {
            $stmt->execute();
            
            if ($stmt->rowCount() == 1) {
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                if (password_verify($password, $row['password'])) {
                    $_SESSION['user_id'] = $row['id'];
                    $_SESSION['username'] = $row['username'];
                    $_SESSION['role'] = $row['role'];
                    $_SESSION['nama'] = $row['nama'];
                    $_SESSION['email'] = $row['email'];
                    $_SESSION['nis'] = $row['nis'];
                    $_SESSION['kelas'] = $row['kelas'];
                    $_SESSION['jurusan'] = $row['jurusan'];
                    return true;
                }
            }
            return false;
        } catch (PDOException $e) {
            error_log("Login error: " . $e->getMessage());
            return false;
        }
    }
}

class Pendaftaran {
    private $conn;
    private $table_name = "pendaftaran_pkl";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($data) {
        if (!$this->conn) return false;
        
        $query = "INSERT INTO " . $this->table_name . " 
                 (siswa_id, jurusan_id, perusahaan_id, tahun_ajaran, semester, tanggal_mulai, tanggal_selesai, status) 
                 VALUES (:siswa_id, :jurusan_id, :perusahaan_id, :tahun_ajaran, :semester, :tanggal_mulai, :tanggal_selesai, 'menunggu')";
        
        try {
            $stmt = $this->conn->prepare($query);
            
            $stmt->bindParam(':siswa_id', $data['siswa_id']);
            $stmt->bindParam(':jurusan_id', $data['jurusan_id']);
            $stmt->bindParam(':perusahaan_id', $data['perusahaan_id']);
            $stmt->bindParam(':tahun_ajaran', $data['tahun_ajaran']);
            $stmt->bindParam(':semester', $data['semester']);
            $stmt->bindParam(':tanggal_mulai', $data['tanggal_mulai']);
            $stmt->bindParam(':tanggal_selesai', $data['tanggal_selesai']);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Create pendaftaran error: " . $e->getMessage());
            return false;
        }
    }

    public function readAll() {
        if (!$this->conn) return null;
        
        $query = "SELECT p.*, u.nama as nama_siswa, u.username, u.nis, u.kelas, u.jurusan, j.nama_jurusan, pr.nama_perusahaan 
                  FROM " . $this->table_name . " p
                  LEFT JOIN users u ON p.siswa_id = u.id
                  LEFT JOIN jurusan j ON p.jurusan_id = j.id
                  LEFT JOIN perusahaan pr ON p.perusahaan_id = pr.id
                  ORDER BY p.tanggal_daftar DESC";
        
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt;
        } catch (PDOException $e) {
            error_log("Read all pendaftaran error: " . $e->getMessage());
            return null;
        }
    }

    public function readBySiswa($siswa_id) {
        if (!$this->conn) return null;
        
        $query = "SELECT p.*, j.nama_jurusan, pr.nama_perusahaan, pr.alamat, pr.telepon 
                  FROM " . $this->table_name . " p
                  LEFT JOIN jurusan j ON p.jurusan_id = j.id
                  LEFT JOIN perusahaan pr ON p.perusahaan_id = pr.id
                  WHERE p.siswa_id = :siswa_id 
                  ORDER BY p.tanggal_daftar DESC";
        
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':siswa_id', $siswa_id);
            $stmt->execute();
            return $stmt;
        } catch (PDOException $e) {
            error_log("Read by siswa error: " . $e->getMessage());
            return null;
        }
    }

    public function getDetail($id) {
        if (!$this->conn) return null;
        
        $query = "SELECT p.*, u.nama as nama_siswa, u.username, u.nis, u.kelas, u.jurusan, u.email, u.telepon, u.alamat,
                         j.nama_jurusan, pr.nama_perusahaan, pr.alamat as alamat_perusahaan, 
                         pr.telepon as telepon_perusahaan, pr.pic_nama, pr.email as email_perusahaan
                  FROM " . $this->table_name . " p
                  LEFT JOIN users u ON p.siswa_id = u.id
                  LEFT JOIN jurusan j ON p.jurusan_id = j.id
                  LEFT JOIN perusahaan pr ON p.perusahaan_id = pr.id
                  WHERE p.id = :id";
        
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Get detail pendaftaran error: " . $e->getMessage());
            return null;
        }
    }

    public function updateStatus($id, $status, $catatan = null) {
        if (!$this->conn) return false;
        
        $query = "UPDATE " . $this->table_name . " SET status = :status, catatan_admin = :catatan WHERE id = :id";
        
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':status', $status);
            $stmt->bindParam(':catatan', $catatan);
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Update status error: " . $e->getMessage());
            return false;
        }
    }

    public function delete($id) {
        if (!$this->conn) return false;
        
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Delete pendaftaran error: " . $e->getMessage());
            return false;
        }
    }

    public function getStatistics() {
        if (!$this->conn) return ['total' => 0, 'diterima' => 0, 'ditolak' => 0, 'menunggu' => 0, 'dibatalkan' => 0];
        
        $query = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'diterima' THEN 1 ELSE 0 END) as diterima,
                    SUM(CASE WHEN status = 'ditolak' THEN 1 ELSE 0 END) as ditolak,
                    SUM(CASE WHEN status = 'menunggu' THEN 1 ELSE 0 END) as menunggu,
                    SUM(CASE WHEN status = 'dibatalkan' THEN 1 ELSE 0 END) as dibatalkan
                  FROM " . $this->table_name;
        
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result ? $result : ['total' => 0, 'diterima' => 0, 'ditolak' => 0, 'menunggu' => 0, 'dibatalkan' => 0];
        } catch (PDOException $e) {
            error_log("Get statistics error: " . $e->getMessage());
            return ['total' => 0, 'diterima' => 0, 'ditolak' => 0, 'menunggu' => 0, 'dibatalkan' => 0];
        }
    }

    public function getByStatus($status) {
        if (!$this->conn) return null;
        
        $query = "SELECT p.*, u.nama as nama_siswa, u.username, u.nis, u.kelas, j.nama_jurusan, pr.nama_perusahaan 
                  FROM " . $this->table_name . " p
                  LEFT JOIN users u ON p.siswa_id = u.id
                  LEFT JOIN jurusan j ON p.jurusan_id = j.id
                  LEFT JOIN perusahaan pr ON p.perusahaan_id = pr.id
                  WHERE p.status = :status
                  ORDER BY p.tanggal_daftar DESC";
        
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':status', $status);
            $stmt->execute();
            return $stmt;
        } catch (PDOException $e) {
            error_log("Get by status error: " . $e->getMessage());
            return null;
        }
    }
}

class Perusahaan {
    private $conn;
    private $table_name = "perusahaan";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readAll() {
        if (!$this->conn) return null;
        
        $query = "SELECT * FROM " . $this->table_name . " WHERE is_active = 1 ORDER BY nama_perusahaan";
        
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt;
        } catch (PDOException $e) {
            error_log("Read perusahaan error: " . $e->getMessage());
            return null;
        }
    }

    public function getById($id) {
        if (!$this->conn) return null;
        
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id AND is_active = 1";
        
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Get perusahaan by id error: " . $e->getMessage());
            return null;
        }
    }

    public function create($data) {
        if (!$this->conn) return false;
        
        $query = "INSERT INTO " . $this->table_name . " 
                 (kode_perusahaan, nama_perusahaan, alamat, telepon, email, pic_nama, pic_telepon, kuota) 
                 VALUES (:kode_perusahaan, :nama_perusahaan, :alamat, :telepon, :email, :pic_nama, :pic_telepon, :kuota)";
        
        try {
            $stmt = $this->conn->prepare($query);
            
            $stmt->bindParam(':kode_perusahaan', $data['kode_perusahaan']);
            $stmt->bindParam(':nama_perusahaan', $data['nama_perusahaan']);
            $stmt->bindParam(':alamat', $data['alamat']);
            $stmt->bindParam(':telepon', $data['telepon']);
            $stmt->bindParam(':email', $data['email']);
            $stmt->bindParam(':pic_nama', $data['pic_nama']);
            $stmt->bindParam(':pic_telepon', $data['pic_telepon']);
            $stmt->bindParam(':kuota', $data['kuota']);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Create perusahaan error: " . $e->getMessage());
            return false;
        }
    }

    public function update($id, $data) {
        if (!$this->conn) return false;
        
        $query = "UPDATE " . $this->table_name . " SET 
                 kode_perusahaan = :kode_perusahaan,
                 nama_perusahaan = :nama_perusahaan,
                 alamat = :alamat,
                 telepon = :telepon,
                 email = :email,
                 pic_nama = :pic_nama,
                 pic_telepon = :pic_telepon,
                 kuota = :kuota
                 WHERE id = :id";
        
        try {
            $stmt = $this->conn->prepare($query);
            
            $stmt->bindParam(':kode_perusahaan', $data['kode_perusahaan']);
            $stmt->bindParam(':nama_perusahaan', $data['nama_perusahaan']);
            $stmt->bindParam(':alamat', $data['alamat']);
            $stmt->bindParam(':telepon', $data['telepon']);
            $stmt->bindParam(':email', $data['email']);
            $stmt->bindParam(':pic_nama', $data['pic_nama']);
            $stmt->bindParam(':pic_telepon', $data['pic_telepon']);
            $stmt->bindParam(':kuota', $data['kuota']);
            $stmt->bindParam(':id', $id);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Update perusahaan error: " . $e->getMessage());
            return false;
        }
    }

    public function delete($id) {
        if (!$this->conn) return false;
        
        $query = "UPDATE " . $this->table_name . " SET is_active = 0 WHERE id = :id";
        
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Delete perusahaan error: " . $e->getMessage());
            return false;
        }
    }
}

class Jurusan {
    private $conn;
    private $table_name = "jurusan";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readAll() {
        if (!$this->conn) return null;
        
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY nama_jurusan";
        
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt;
        } catch (PDOException $e) {
            error_log("Read jurusan error: " . $e->getMessage());
            return null;
        }
    }

    public function getById($id) {
        if (!$this->conn) return null;
        
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id";
        
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Get jurusan by id error: " . $e->getMessage());
            return null;
        }
    }

    public function create($data) {
        if (!$this->conn) return false;
        
        $query = "INSERT INTO " . $this->table_name . " (kode_jurusan, nama_jurusan, keterangan) 
                 VALUES (:kode_jurusan, :nama_jurusan, :keterangan)";
        
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':kode_jurusan', $data['kode_jurusan']);
            $stmt->bindParam(':nama_jurusan', $data['nama_jurusan']);
            $stmt->bindParam(':keterangan', $data['keterangan']);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Create jurusan error: " . $e->getMessage());
            return false;
        }
    }

    public function update($id, $data) {
        if (!$this->conn) return false;
        
        $query = "UPDATE " . $this->table_name . " SET 
                 kode_jurusan = :kode_jurusan,
                 nama_jurusan = :nama_jurusan,
                 keterangan = :keterangan
                 WHERE id = :id";
        
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':kode_jurusan', $data['kode_jurusan']);
            $stmt->bindParam(':nama_jurusan', $data['nama_jurusan']);
            $stmt->bindParam(':keterangan', $data['keterangan']);
            $stmt->bindParam(':id', $id);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Update jurusan error: " . $e->getMessage());
            return false;
        }
    }

    public function delete($id) {
        if (!$this->conn) return false;
        
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Delete jurusan error: " . $e->getMessage());
            return false;
        }
    }
}

class UserManagement {
    private $conn;
    private $table_name = "users";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readAll() {
        if (!$this->conn) return null;
        
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY role, nama";
        
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt;
        } catch (PDOException $e) {
            error_log("Read users error: " . $e->getMessage());
            return null;
        }
    }

    public function getUserById($id) {
        if (!$this->conn) return null;
        
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id";
        
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Get user by id error: " . $e->getMessage());
            return null;
        }
    }

    public function create($data) {
        if (!$this->conn) return false;
        
        // Check if username already exists
        $check_query = "SELECT id FROM " . $this->table_name . " WHERE username = :username";
        $check_stmt = $this->conn->prepare($check_query);
        $check_stmt->bindParam(':username', $data['username']);
        $check_stmt->execute();
        
        if ($check_stmt->rowCount() > 0) {
            return false; // Username already exists
        }
        
        $query = "INSERT INTO " . $this->table_name . " 
                 (username, password, nama, email, nis, kelas, jurusan, alamat, telepon, role) 
                 VALUES (:username, :password, :nama, :email, :nis, :kelas, :jurusan, :alamat, :telepon, :role)";
        
        try {
            $stmt = $this->conn->prepare($query);
            
            $hashed_password = password_hash($data['password'], PASSWORD_DEFAULT);
            
            $stmt->bindParam(':username', $data['username']);
            $stmt->bindParam(':password', $hashed_password);
            $stmt->bindParam(':nama', $data['nama']);
            $stmt->bindParam(':email', $data['email']);
            $stmt->bindParam(':nis', $data['nis']);
            $stmt->bindParam(':kelas', $data['kelas']);
            $stmt->bindParam(':jurusan', $data['jurusan']);
            $stmt->bindParam(':alamat', $data['alamat']);
            $stmt->bindParam(':telepon', $data['telepon']);
            $stmt->bindParam(':role', $data['role']);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Create user error: " . $e->getMessage());
            return false;
        }
    }

    public function update($id, $data) {
        if (!$this->conn) return false;
        
        $query = "UPDATE " . $this->table_name . " SET 
                 nama = :nama,
                 email = :email,
                 nis = :nis,
                 kelas = :kelas,
                 jurusan = :jurusan,
                 alamat = :alamat,
                 telepon = :telepon,
                 role = :role
                 " . (!empty($data['password']) ? ", password = :password" : "") . "
                 WHERE id = :id";
        
        try {
            $stmt = $this->conn->prepare($query);
            
            $stmt->bindParam(':nama', $data['nama']);
            $stmt->bindParam(':email', $data['email']);
            $stmt->bindParam(':nis', $data['nis']);
            $stmt->bindParam(':kelas', $data['kelas']);
            $stmt->bindParam(':jurusan', $data['jurusan']);
            $stmt->bindParam(':alamat', $data['alamat']);
            $stmt->bindParam(':telepon', $data['telepon']);
            $stmt->bindParam(':role', $data['role']);
            $stmt->bindParam(':id', $id);
            
            if (!empty($data['password'])) {
                $hashed_password = password_hash($data['password'], PASSWORD_DEFAULT);
                $stmt->bindParam(':password', $hashed_password);
            }
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Update user error: " . $e->getMessage());
            return false;
        }
    }

    public function delete($id) {
        if (!$this->conn) return false;
        
        $query = "UPDATE " . $this->table_name . " SET is_active = 0 WHERE id = :id";
        
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Delete user error: " . $e->getMessage());
            return false;
        }
    }

    public function activate($id) {
        if (!$this->conn) return false;
        
        $query = "UPDATE " . $this->table_name . " SET is_active = 1 WHERE id = :id";
        
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Activate user error: " . $e->getMessage());
            return false;
        }
    }

    public function getStatistics() {
        if (!$this->conn) return ['total' => 0, 'admin' => 0, 'siswa' => 0, 'active' => 0, 'inactive' => 0];
        
        $query = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN role = 'admin' THEN 1 ELSE 0 END) as admin,
                    SUM(CASE WHEN role = 'siswa' THEN 1 ELSE 0 END) as siswa,
                    SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active,
                    SUM(CASE WHEN is_active = 0 THEN 1 ELSE 0 END) as inactive
                  FROM " . $this->table_name;
        
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result ? $result : ['total' => 0, 'admin' => 0, 'siswa' => 0, 'active' => 0, 'inactive' => 0];
        } catch (PDOException $e) {
            error_log("Get user statistics error: " . $e->getMessage());
            return ['total' => 0, 'admin' => 0, 'siswa' => 0, 'active' => 0, 'inactive' => 0];
        }
    }
}
?>