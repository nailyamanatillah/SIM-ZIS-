<?php
class Database {
    private $host;
    private $user;
    private $pass;
    private $db;
    private $koneksi;

    public function __construct(
        $host = "localhost",
        $user = "root",
        $pass = "",
        $db   = "uts_kbp"
    ) 
    {
        $this->host = $host;
        $this->user = $user;
        $this->pass = $pass;
        $this->db   = $db;
        $this->koneksi = mysqli_connect(
            $this->host,
            $this->user,
            $this->pass,
            $this->db
        );
        if (!$this->koneksi) {
            die("Koneksi ke database gagal: " . mysqli_connect_error());
        }
        mysqli_set_charset($this->koneksi, "utf8mb4");
    }

    public function getKoneksi() { return $this->koneksi; }
    public function getHost()    { return $this->host; }
    public function getDb()      { return $this->db; }

    public function setHost($host) { $this->host = $host; }
    public function setDb($db)     { $this->db   = $db; }

    public function __destruct() {
        if ($this->koneksi) {
            mysqli_close($this->koneksi);
        }
    }
}