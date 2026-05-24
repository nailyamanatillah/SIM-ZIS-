<?php
class Format {
    const SATUAN_UANG  = "Rupiah";
    const SATUAN_BERAS = "Kg Beras";

    public static function rupiah($angka) {
        return "Rp " . number_format($angka, 0, ',', '.');
    }
}

abstract class ZisBase {
    protected $conn;
    public function __construct($conn) {
        $this->conn = $conn;
    }
    abstract public function tampilSemua();
    protected function escape($value) {
        return mysqli_real_escape_string($this->conn, $value);
    }
}

class PencatatanZIS extends ZisBase {
    private $id;
    private $nama;
    private $tanggal;
    private $jenisZIS;
    private $kontak;
    private $alamat;
    private $nominal;
    private $satuan;

    public function __construct($conn) {
        parent::__construct($conn);
    }
    public function getId()       { return $this->id; }
    public function getNama()     { return $this->nama; }
    public function getTanggal()  { return $this->tanggal; }
    public function getJenisZIS() { return $this->jenisZIS; }
    public function getKontak()   { return $this->kontak; }
    public function getAlamat()   { return $this->alamat; }
    public function getNominal()  { return $this->nominal; }
    public function getSatuan()   { return $this->satuan; }

    public function setId($id)           { $this->id      = (int)$id; }
    public function setNama($nama)       { $this->nama    = $this->escape($nama); }
    public function setTanggal($tgl)     { $this->tanggal = $this->escape($tgl); }
    public function setJenisZIS($jenis)  { $this->jenisZIS= $this->escape($jenis); }
    public function setKontak($kontak)   { $this->kontak  = $this->escape($kontak); }
    public function setAlamat($alamat)   { $this->alamat  = $this->escape($alamat); }
    public function setNominal($nominal) { $this->nominal = (float)$nominal; }
    public function setSatuan($satuan)   { $this->satuan  = $this->escape($satuan); }

    public function tampilSemua($userId = null, $roleFilter = null) {
        if ($roleFilter === 'amil' && $userId) {
            $sql = "SELECT p.*, u.nama AS nama_amil
                    FROM pencatatan_zis p
                    LEFT JOIN users u ON p.created_by = u.id
                    WHERE p.created_by = '$userId'
                    ORDER BY p.Tanggal DESC";
        } else {
            $sql = "SELECT p.*, u.nama AS nama_amil
                    FROM pencatatan_zis p
                    LEFT JOIN users u ON p.created_by = u.id
                    ORDER BY p.Tanggal DESC";
        }
        return mysqli_query($this->conn, $sql);
    }
    public function cariById($id) {
        $id     = (int)$id;
        $sql    = "SELECT p.*, u.nama AS nama_amil
                   FROM pencatatan_zis p
                   LEFT JOIN users u ON p.created_by = u.id
                   WHERE p.id = $id";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_assoc($result);
    }
    public function simpan($userId = null) {
        $createdBy = $userId ? (int)$userId : "NULL";
        $sql = "INSERT INTO pencatatan_zis
                    (Nama, Tanggal, Jenis_ZIS, Kontak, Alamat, Nominal, Satuan, created_by, status)
                VALUES
                    ('{$this->nama}', '{$this->tanggal}', '{$this->jenisZIS}',
                     '{$this->kontak}', '{$this->alamat}', '{$this->nominal}', '{$this->satuan}',
                     $createdBy, 'pending')";
        return mysqli_query($this->conn, $sql);
    }
    public function perbarui() {
        $sql = "UPDATE pencatatan_zis SET
                    Nama      = '{$this->nama}',
                    Tanggal   = '{$this->tanggal}',
                    Jenis_ZIS = '{$this->jenisZIS}',
                    Kontak    = '{$this->kontak}',
                    Alamat    = '{$this->alamat}',
                    Nominal   = '{$this->nominal}',
                    Satuan    = '{$this->satuan}'
                WHERE id = {$this->id}";
        return mysqli_query($this->conn, $sql);
    }
    public function hapus($id) {
        $id  = (int)$id;
        $sql = "DELETE FROM pencatatan_zis WHERE id = $id";
        return mysqli_query($this->conn, $sql);
    }
    public function verifikasi($id, $verifiedBy) {
        $id         = (int)$id;
        $verifiedBy = (int)$verifiedBy;
        $sql = "UPDATE pencatatan_zis
                SET status='verified', verified_by=$verifiedBy, verified_at=NOW()
                WHERE id=$id";
        return mysqli_query($this->conn, $sql);
    }

    public function getTotalPerJenis($jenis, $satuan = 'Rupiah') {
        $jenis = $this->escape($jenis);
        $satuan= $this->escape($satuan);
        $sql   = "SELECT SUM(Nominal) AS total FROM pencatatan_zis
                  WHERE Jenis_ZIS='$jenis' AND Satuan='$satuan'";
        $query = mysqli_query($this->conn, $sql);
        $data  = mysqli_fetch_assoc($query);
        return $data['total'] ?? 0;
    }
    public function getTotalPemasukan($satuan = 'Rupiah') {
        $satuan= $this->escape($satuan);
        $sql   = "SELECT SUM(Nominal) AS total FROM pencatatan_zis WHERE Satuan='$satuan'";
        $query = mysqli_query($this->conn, $sql);
        $data  = mysqli_fetch_assoc($query);
        return $data['total'] ?? 0;
    }
    public function getSaldoKas() {
        return $this->getTotalPerJenis('Infaq') + $this->getTotalPerJenis('Sedekah');
    }
    public function getTitipanUang() {
        return $this->getTotalPerJenis('Zakat Mal')
             + $this->getTotalPerJenis('Zakat Produktif')
             + $this->getTotalPerJenis('Zakat Fitrah', 'Rupiah')
             + $this->getTotalPerJenis('Fidyah');
    }
}

class PengeluaranKas extends ZisBase {
    private $id;
    private $tanggal;
    private $keterangan;
    private $nominal;
    private $kategori;
    private $status;

    public function __construct($conn) {
        parent::__construct($conn);
    }
    public function getId()          { return $this->id; }
    public function getTanggal()     { return $this->tanggal; }
    public function getKeterangan()  { return $this->keterangan; }
    public function getNominal()     { return $this->nominal; }
    public function getKategori()    { return $this->kategori; }
    public function getStatus()      { return $this->status; }

    public function setId($id)                { $this->id          = (int)$id; }
    public function setTanggal($tgl)          { $this->tanggal     = $this->escape($tgl); }
    public function setKeterangan($ket)       { $this->keterangan  = $this->escape($ket); }
    public function setNominal($nominal)      { $this->nominal     = (float)$nominal; }
    public function setKategori($kategori)    { $this->kategori    = $this->escape($kategori); }
    public function setStatus($status)        { $this->status      = $this->escape($status); }

    public function tampilSemua() {
        $sql = "SELECT pk.*, u.nama AS nama_input, v.nama AS nama_verifikator
                FROM pengeluaran_kas pk
                LEFT JOIN users u ON pk.created_by = u.id
                LEFT JOIN users v ON pk.verified_by = v.id
                ORDER BY pk.Tanggal DESC";
        return mysqli_query($this->conn, $sql);
    } 
    public function cariById($id) {
        $id     = (int)$id;
        $sql    = "SELECT pk.*, u.nama AS nama_input
                   FROM pengeluaran_kas pk
                   LEFT JOIN users u ON pk.created_by = u.id
                   WHERE pk.id = $id";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_assoc($result);
    } 
    public function simpan($tanggal, $keterangan, $nominal, $kategori, $userId) {
        $this->setTanggal($tanggal);
        $this->setKeterangan($keterangan);
        $this->setNominal($nominal);
        $this->setKategori($kategori);
        $userId = (int)$userId;
        $sql = "INSERT INTO pengeluaran_kas
                    (Tanggal, Keterangan, Nominal, Kategori, created_by, status)
                VALUES
                    ('{$this->tanggal}', '{$this->keterangan}', '{$this->nominal}',
                     '{$this->kategori}', $userId, 'pending')";
        return mysqli_query($this->conn, $sql);
    } 
    public function perbarui($id, $tanggal, $keterangan, $nominal, $kategori) {
        $this->setId($id);
        $this->setTanggal($tanggal);
        $this->setKeterangan($keterangan);
        $this->setNominal($nominal);
        $this->setKategori($kategori);
        $sql = "UPDATE pengeluaran_kas SET
                    Tanggal    = '{$this->tanggal}',
                    Keterangan = '{$this->keterangan}',
                    Nominal    = '{$this->nominal}',
                    Kategori   = '{$this->kategori}'
                WHERE id = {$this->id}";
        return mysqli_query($this->conn, $sql);
    }
    public function hapus($id) {
        $this->setId($id);
        $sql = "DELETE FROM pengeluaran_kas WHERE id = {$this->id}";
        return mysqli_query($this->conn, $sql);
    }
    public function verifikasi($id, $verifiedBy) {
        $id         = (int)$id;
        $verifiedBy = (int)$verifiedBy;
        $sql = "UPDATE pengeluaran_kas
                SET status='verified', verified_by=$verifiedBy, verified_at=NOW()
                WHERE id=$id";
        return mysqli_query($this->conn, $sql);
    }

    public function getTotalPengeluaran() {
        $sql   = "SELECT SUM(Nominal) AS total FROM pengeluaran_kas";
        $query = mysqli_query($this->conn, $sql);
        $data  = mysqli_fetch_assoc($query);
        return $data['total'] ?? 0;
    }
    public function getSaldoKasBersih($pemasukanKas) {
        return $pemasukanKas - $this->getTotalPengeluaran();
    }
}

class PenyerahanZakat extends ZisBase {
    private $id;
    private $tanggal;
    private $jenisZakat;
    private $penerima;
    private $keterangan;
    private $nominal;
    private $satuan;
    private $status;

    public function __construct($conn) {
        parent::__construct($conn);
    }
    public function getId()          { return $this->id; }
    public function getTanggal()     { return $this->tanggal; }
    public function getJenisZakat()  { return $this->jenisZakat; }
    public function getPenerima()    { return $this->penerima; }
    public function getKeterangan()  { return $this->keterangan; }
    public function getNominal()     { return $this->nominal; }
    public function getSatuan()      { return $this->satuan; }
    public function getStatus()      { return $this->status; }

    public function setId($id)               { $this->id         = (int)$id; }
    public function setTanggal($tgl)         { $this->tanggal    = $this->escape($tgl); }
    public function setJenisZakat($jenis)    { $this->jenisZakat = $this->escape($jenis); }
    public function setPenerima($penerima)   { $this->penerima   = $this->escape($penerima); }
    public function setKeterangan($ket)      { $this->keterangan = $this->escape($ket); }
    public function setNominal($nominal)     { $this->nominal    = (float)$nominal; }
    public function setSatuan($satuan)       { $this->satuan     = $this->escape($satuan); }
    public function setStatus($status)       { $this->status     = $this->escape($status); }

    public function tampilSemua() {
        $sql = "SELECT pz.*, u.nama AS nama_input, v.nama AS nama_verifikator
                FROM penyerahan_zakat pz
                LEFT JOIN users u ON pz.created_by = u.id
                LEFT JOIN users v ON pz.verified_by = v.id
                ORDER BY pz.Tanggal DESC";
        return mysqli_query($this->conn, $sql);
    }
    public function cariById($id) {
        $id     = (int)$id;
        $sql    = "SELECT pz.*, u.nama AS nama_input
                   FROM penyerahan_zakat pz
                   LEFT JOIN users u ON pz.created_by = u.id
                   WHERE pz.id = $id";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_assoc($result);
    }
    public function simpan($tanggal, $jenisZakat, $penerima, $keterangan, $nominal, $satuan, $userId) {
        $this->setTanggal($tanggal);
        $this->setJenisZakat($jenisZakat);
        $this->setPenerima($penerima);
        $this->setKeterangan($keterangan);
        $this->setNominal($nominal);
        $this->setSatuan($satuan);
        $userId = (int)$userId;
        $sql = "INSERT INTO penyerahan_zakat
                    (Tanggal, Jenis_Zakat, Penerima, Keterangan, Nominal, Satuan, created_by, status)
                VALUES
                    ('{$this->tanggal}', '{$this->jenisZakat}', '{$this->penerima}',
                     '{$this->keterangan}', '{$this->nominal}', '{$this->satuan}', $userId, 'pending')";
        return mysqli_query($this->conn, $sql);
    } 
    public function perbarui($id, $tanggal, $jenisZakat, $penerima, $keterangan, $nominal, $satuan) {
        $this->setId($id);
        $this->setTanggal($tanggal);
        $this->setJenisZakat($jenisZakat);
        $this->setPenerima($penerima);
        $this->setKeterangan($keterangan);
        $this->setNominal($nominal);
        $this->setSatuan($satuan);
        $sql = "UPDATE penyerahan_zakat SET
                    Tanggal     = '{$this->tanggal}',
                    Jenis_Zakat = '{$this->jenisZakat}',
                    Penerima    = '{$this->penerima}',
                    Keterangan  = '{$this->keterangan}',
                    Nominal     = '{$this->nominal}',
                    Satuan      = '{$this->satuan}'
                WHERE id = {$this->id}";
        return mysqli_query($this->conn, $sql);
    }
    public function hapus($id) {
        $this->setId($id);
        $sql = "DELETE FROM penyerahan_zakat WHERE id = {$this->id}";
        return mysqli_query($this->conn, $sql);
    }
    public function verifikasi($id, $verifiedBy) {
        $id         = (int)$id;
        $verifiedBy = (int)$verifiedBy;
        $sql = "UPDATE penyerahan_zakat
                SET status='verified', verified_by=$verifiedBy, verified_at=NOW()
                WHERE id=$id";
        return mysqli_query($this->conn, $sql);
    }

    public function getTotalPenyerahanUang() {
        $sql   = "SELECT SUM(Nominal) AS total FROM penyerahan_zakat WHERE Satuan='Rupiah'";
        $query = mysqli_query($this->conn, $sql);
        $data  = mysqli_fetch_assoc($query);
        return $data['total'] ?? 0;
    }
    public function getTotalPenyerahanBeras() {
        $sql   = "SELECT SUM(Nominal) AS total FROM penyerahan_zakat WHERE Satuan='Kg Beras'";
        $query = mysqli_query($this->conn, $sql);
        $data  = mysqli_fetch_assoc($query);
        return $data['total'] ?? 0;
    }
    public function getTotalPenyerahanPerJenis($jenis, $satuan = 'Rupiah') {
        $jenis  = $this->escape($jenis);
        $satuan = $this->escape($satuan);
        $sql    = "SELECT SUM(Nominal) AS total FROM penyerahan_zakat
                   WHERE Jenis_Zakat='$jenis' AND Satuan='$satuan'";
        $query  = mysqli_query($this->conn, $sql);
        $data   = mysqli_fetch_assoc($query);
        return $data['total'] ?? 0;
    }
}