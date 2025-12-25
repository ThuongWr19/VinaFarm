<?php
require_once __DIR__ . '/../models/NguoiDung.php';

class NguoiDungDao {

    /**
     * Lấy thông tin người dùng bằng ID
     */
    public static function getById($pdo, $id) {
        $stmt = $pdo->prepare("SELECT * FROM nguoidung WHERE IDNguoidung = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            // Trả về đối tượng NguoiDung (nếu bạn dùng Model) hoặc mảng
            return new NguoiDung($row['IDNguoidung'], $row['Tendangnhap'], $row['Matkhau'], $row['hoten'], $row['sodienthoai'], $row['email'], $row['Vaitro'], $row['trangthai']);
        }
        return null;
    }

    public static function getAll($pdo) {
        $stmt = $pdo->prepare("SELECT * FROM nguoidung ORDER BY IDNguoidung DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Xóa mềm: Chuyển trạng thái sang 'Bị khóa'
     */
    public static function lockUser($pdo, $id) {
        $sql = "UPDATE nguoidung SET trangthai = 'Bị khóa' WHERE IDNguoidung = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$id]);
    }

    /**
     * Lấy thông tin người dùng bằng Tên đăng nhập (Dùng để Login hoặc Check trùng)
     */
    public static function getByUsername($pdo, $username) {
        $stmt = $pdo->prepare("SELECT * FROM nguoidung WHERE Tendangnhap = ?");
        $stmt->execute([$username]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC); 

        if ($row) {
            return new NguoiDung(
                $row['IDNguoidung'], 
                $row['Tendangnhap'], 
                $row['Matkhau'], 
                $row['hoten'], 
                $row['sodienthoai'], 
                $row['email'], 
                $row['Vaitro'], 
                $row['trangthai']
            );
        }
        return null;
    }

    /**
     * Kiểm tra đăng nhập
     */
    public static function checkLogin($pdo, $username, $password) {
        $user = self::getByUsername($pdo, $username);
        if ($user) {
            if (password_verify($password, $user->MatKhau)) {
                return $user;
            }
        }
        return false;
    }

    /**
     * Tạo tài khoản người dùng mới (Insert vào bảng nguoidung)
     * Trả về ID vừa tạo nếu thành công, ngược lại trả về false
     */
    public static function create($pdo, $username, $passwordHash, $hoten, $sdt = '', $email = '', $systemRole = 'user') {
        // FIX: Nếu email rỗng thì gán là NULL để tránh lỗi Duplicate entry
        $email = empty($email) ? null : $email;
        $sdt = empty($sdt) ? null : $sdt; 

        $sql = "INSERT INTO nguoidung (Tendangnhap, Matkhau, hoten, sodienthoai, email, Vaitro, trangthai) 
                VALUES (?, ?, ?, ?, ?, ?, 'Hoạt động')";
        $stmt = $pdo->prepare($sql);
        
        try {
            if ($stmt->execute([$username, $passwordHash, $hoten, $sdt, $email, $systemRole])) {
                return $pdo->lastInsertId();
            }
        } catch (PDOException $e) {
            return false;
        }
        return false;
    }

    public static function getRoleInFarm($pdo, $idUser, $idNongTrai) {
        $sql = "select vaitro from nguoidung_nongtrai where idnguoidung = ? and idnongtrai = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idUser, $idNongTrai]);
        return $stmt->fetchColumn(); 
    }

    /**
     * Liên kết người dùng vào một nông trại với vai trò cụ thể (Insert bảng nguoidung_nongtrai)
     */
    public static function addLinkNongTrai($pdo, $userId, $farmId, $role) {
        $sql = "INSERT INTO nguoidung_nongtrai (IDNguoidung, IDNongtrai, Vaitro) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        try {
            return $stmt->execute([$userId, $farmId, $role]);
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Lấy danh sách ID các nông trại mà nhân viên đang làm việc
     * Trả về mảng 1 chiều: [1, 5, 8...]
     */
    public static function getFarmIDsByUserId($pdo, $userId) {
        $sql = "SELECT IDNongtrai FROM nguoidung_nongtrai WHERE IDNguoidung = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    /**
     * Xóa liên kết nhân viên khỏi nông trại
     */
    public static function removeLinkNongTrai($pdo, $userId, $farmId) {
        $sql = "DELETE FROM nguoidung_nongtrai WHERE IDNguoidung = ? AND IDNongtrai = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$userId, $farmId]);
    }

    /**
     * Kiểm tra xem nhân viên đã có trong nông trại chưa
     */
    public static function checkUserInFarm($pdo, $userId, $farmId) {
        $sql = "SELECT COUNT(*) FROM nguoidung_nongtrai WHERE IDNguoidung = ? AND IDNongtrai = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$userId, $farmId]);
        return $stmt->fetchColumn() > 0;
    }

    /**
     * Lấy danh sách nhân viên của một nông trại cụ thể
     * Kèm theo vai trò của họ trong nông trại đó (VaitroNongTrai)
     */
    public static function getNhanVienByNongTrai($pdo, $farmId) {
        // Chỉ lấy những người có liên kết với nông trại này
        // Có thể loại bỏ vai trò 'chủ' nếu muốn chỉ hiện nhân viên làm thuê
        $sql = "SELECT u.*, nn.Vaitro as VaitroNongTrai 
                FROM nguoidung u 
                JOIN nguoidung_nongtrai nn ON u.IDNguoidung = nn.IDNguoidung 
                WHERE nn.IDNongtrai = ? 
                ORDER BY u.IDNguoidung DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$farmId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Cập nhật thông tin cơ bản của người dùng
     */
    public static function updateUser($pdo, $id, $hoten, $sdt, $email) {
        $sql = "UPDATE nguoidung SET hoten = ?, sodienthoai = ?, email = ? WHERE IDNguoidung = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$hoten, $sdt, $email, $id]);
    }

    public static function updateNV($pdo, $id, $hoten, $sdt, $email, $trangthai) {
        $email = empty($email) ? null : $email;
        $sdt = empty($sdt) ? null : $sdt;

        $sql = "UPDATE nguoidung SET hoten = ?, sodienthoai = ?, email = ?, trangthai = ? WHERE IDNguoidung = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$hoten, $sdt, $email, $trangthai, $id]);
    }

    /**
     * Cập nhật vai trò của nhân viên trong nông trại
     */
    public static function updateFarmRole($pdo, $userId, $farmId, $role) {
        $sql = "UPDATE nguoidung_nongtrai SET Vaitro = ? WHERE IDNguoidung = ? AND IDNongtrai = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$role, $userId, $farmId]);
    }

    /**
     * Đổi mật khẩu người dùng
     */
    public static function changePassword($pdo, $id, $newPassHash) {
        $sql = "UPDATE nguoidung SET Matkhau = ? WHERE IDNguoidung = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$newPassHash, $id]);
    }
}
?>