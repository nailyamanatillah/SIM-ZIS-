<?php
class Auth {
    const ROLE_AMIL      = 'amil';
    const ROLE_BENDAHARA = 'bendahara';
    const ROLE_KETUA     = 'ketua';

    public static function startSession() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function isLoggedIn() {
        self::startSession();
        return isset($_SESSION['user_id']) && isset($_SESSION['role']);
    }

    public static function getRole() {
        self::startSession();
        return $_SESSION['role'] ?? null;
    }
    public static function getNama() {
        self::startSession();
        return $_SESSION['nama'] ?? 'Pengguna';
    }
    public static function getUserId() {
        self::startSession();
        return $_SESSION['user_id'] ?? null;
    }

    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            header("Location: login.php");
            exit;
        }
    }
    public static function requireRole(array $roles) {
        self::requireLogin();
        if (!in_array(self::getRole(), $roles)) {
            header("Location: index.php?error=akses_ditolak");
            exit;
        }
    }

    public static function isBendahara() { return self::getRole() === self::ROLE_BENDAHARA; }
    public static function isKetua()     { return self::getRole() === self::ROLE_KETUA; }
    public static function isAmil()      { return self::getRole() === self::ROLE_AMIL; }

    public static function canEdit()        { return in_array(self::getRole(), [self::ROLE_BENDAHARA]); }
    public static function canDelete()      { return self::getRole() === self::ROLE_BENDAHARA; }
    public static function canVerify()      { return self::getRole() === self::ROLE_BENDAHARA; }

    public static function login($conn, $username, $password) {
        $username = mysqli_real_escape_string($conn, $username);
        $query    = "SELECT * FROM users WHERE username='$username' AND is_active=1 LIMIT 1";
        $result   = mysqli_query($conn, $query);
        if ($result && mysqli_num_rows($result) > 0) {
            $user        = mysqli_fetch_assoc($result);
            $db_password = trim($user['password']);
            if ($password === $db_password || password_verify($password, $db_password)) {
                self::startSession();
                $_SESSION['user_id']  = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['nama']     = $user['nama'];
                $_SESSION['role']     = $user['role'];
                return true;
            }
        }
        return false;
    }

    public static function logout() {
        self::startSession();
        session_unset();
        session_destroy();
        header("Location: login.php?msg=logout");
        exit;
    }
    
    public static function getRoleBadge() {
        $role = self::getRole();
        $map  = [
            self::ROLE_AMIL      => ['label' => 'Amil / Petugas Lapangan',  'color' => 'bg-amber-100 text-amber-700 border-amber-200'],
            self::ROLE_BENDAHARA => ['label' => 'Bendahara Masjid / Ketua UPZIS',    'color' => 'bg-emerald-100 text-emerald-700 border-emerald-200'],
            self::ROLE_KETUA     => ['label' => 'Ketua DKM',        'color' => 'bg-blue-100 text-blue-700 border-blue-200'],
        ];
        return $map[$role] ?? ['label' => 'Unknown', 'color' => 'bg-slate-100 text-slate-500'];
    }
}