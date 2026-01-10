<?php
require_once __DIR__ . '/../models/NguoiDung.php';

class NguoiDungDao {

    public static function getById($pdo, $id) {
        $stmt = $pdo->prepare("select * from nguoidung where IDNguoidung = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            return new NguoiDung($row['IDNguoidung'], $row['Tendangnhap'], $row['Matkhau'], $row['hoten'], $row['sodienthoai'], $row['email'], $row['Vaitro'], $row['trangthai']);
        }
        return null;
    }

    public static function getAll($pdo, $keyword = '') {
        $sql = "select * from nguoidung";
        $params = [];
        if (!empty($keyword)) {
            $sql .= " where hoten like ? or Tendangnhap like ? or email like ?";
            $params[] = "%$keyword%";
            $params[] = "%$keyword%";
            $params[] = "%$keyword%";
        }
        $sql .= " order by IDNguoidung desc";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function lockUser($pdo, $id) {
        $sql = "update nguoidung set trangthai = 'Bị khóa' where IDNguoidung = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$id]);
    }

    public static function unlockUser($pdo, $id) {
        $sql = "update nguoidung set trangthai = 'Hoạt động' where IDNguoidung = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$id]);
    }

    public static function getByUsername($pdo, $username) {
        $stmt = $pdo->prepare("select * from nguoidung where Tendangnhap = ?");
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

    public static function checkLogin($pdo, $username, $password) {
        $user = self::getByUsername($pdo, $username);
        if ($user) {
            if (password_verify($password, $user->MatKhau)) {
                return $user;
            }
        }
        return false;
    }

    public static function create($pdo, $username, $passwordHash, $hoten, $sdt = '', $email = '', $systemRole = 'user') {
        $email = empty($email) ? null : $email;
        $sdt = empty($sdt) ? null : $sdt; 

        $sql = "insert into nguoidung (Tendangnhap, Matkhau, hoten, sodienthoai, email, Vaitro, trangthai) 
                values (?, ?, ?, ?, ?, ?, 'Hoạt động')";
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

    public static function delete($pdo, $id)
    {
        try {
            $stmt = $pdo->prepare('delete from nguoidung where IDNguoidung = ?');
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            if ($e->getCode() == '23000') {
                throw new Exception("Không thể xóa vĩnh viễn: Tài khoản này đang quản lý Nông trại hoặc có đơn hàng/phiếu kho. Vui lòng chỉ KHÓA tài khoản này.");
            }
            throw $e;
        }
    }

    public static function getRoleInFarm($pdo, $idUser, $idNongTrai) {
        $sql = "select vaitro from nguoidung_nongtrai where idnguoidung = ? and idnongtrai = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idUser, $idNongTrai]);
        return $stmt->fetchColumn(); 
    }

    public static function addLinkNongTrai($pdo, $userId, $farmId, $role) {
        $sql = "insert into nguoidung_nongtrai (IDNguoidung, IDNongtrai, Vaitro) values (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        try {
            return $stmt->execute([$userId, $farmId, $role]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public static function getFarmIDsByUserId($pdo, $userId) {
        $sql = "select IDNongtrai from nguoidung_nongtrai where IDNguoidung = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function removeLinkNongTrai($pdo, $userId, $farmId) {
        $sql = "delete from nguoidung_nongtrai where IDNguoidung = ? and IDNongtrai = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$userId, $farmId]);
    }

    public static function checkUserInFarm($pdo, $userId, $farmId) {
        $sql = "select count(*) from nguoidung_nongtrai where IDNguoidung = ? and IDNongtrai = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$userId, $farmId]);
        return $stmt->fetchColumn() > 0;
    }

    public static function getNhanVienByNongTrai($pdo, $farmId, $keyword = '') {
        $sql = "select u.*, nn.Vaitro as VaitroNongTrai 
                from nguoidung u 
                join nguoidung_nongtrai nn on u.IDNguoidung = nn.IDNguoidung 
                where nn.IDNongtrai = ?";
        $params = [$farmId];
        if (!empty($keyword)) {
            $sql .= " and (u.hoten like ? or u.Tendangnhap like ? or u.sodienthoai like ?)";
            $params[] = "%$keyword%";
            $params[] = "%$keyword%";
            $params[] = "%$keyword%";
        }
        $sql .= " order by u.IDNguoidung desc";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function updateUser($pdo, $id, $hoten, $sdt, $email) {
        $sql = "update nguoidung set hoten = ?, sodienthoai = ?, email = ? where IDNguoidung = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$hoten, $sdt, $email, $id]);
    }

    public static function updateNV($pdo, $id, $hoten, $sdt, $email, $trangthai) {
        $email = empty($email) ? null : $email;
        $sdt = empty($sdt) ? null : $sdt;

        $sql = "update nguoidung set hoten = ?, sodienthoai = ?, email = ?, trangthai = ? where IDNguoidung = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$hoten, $sdt, $email, $trangthai, $id]);
    }

    public static function updateFarmRole($pdo, $userId, $farmId, $role) {
        $sql = "update nguoidung_nongtrai set Vaitro = ? where IDNguoidung = ? and IDNongtrai = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$role, $userId, $farmId]);
    }

    public static function removeUserFromFarm($pdo, $userId, $farmId) {
        $stmt = $pdo->prepare("delete from nguoidung_nongtrai where IDNguoidung = ? and IDNongtrai = ?");
        return $stmt->execute([$userId, $farmId]);
    }

    public static function changePassword($pdo, $id, $newPassHash) {
        $sql = "update nguoidung set Matkhau = ? where IDNguoidung = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$newPassHash, $id]);
    }
}
?>