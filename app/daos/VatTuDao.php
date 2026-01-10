<?php

require_once __DIR__ . '/../../app/models/VatTu.php';
require_once __DIR__ . '/../../app/models/Kho_VatTu.php';

class VatTuDao{
    
    public static function getAll($pdo, $keyword = '') {
        $sql = "select * from vattu where trangthai = 'Hoạt động'";
        $params = [];
        if (!empty($keyword)) {
            $sql .= " and (ten_vattu like ? or mota like ?)";
            $params[] = "%$keyword%";
            $params[] = "%$keyword%";
        }
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $results = [];
        while ($data = $stmt->fetch()) {
            $results[] = new Vattu($data['IDVattu'], $data['ten_vattu'], $data['donvi_tinh'], $data['mota'], $data['anhdaidien_url']);
        }
        return $results;
    }

    public static function getById($pdo, $id)
    {
        $stmt = $pdo->prepare('select * from vattu where idvattu = ?');
        $stmt->execute([$id]);
        $data = $stmt->fetch();

        if ($data) {
            return new Vattu(
                $data['IDVattu'],
                $data['ten_vattu'],
                $data['donvi_tinh'],
                $data['mota'],
                $data['anhdaidien_url']
            );
        }
        return false;
    }

    public static function create($pdo, $ten_vattu, $donvi_tinh, $mota, $anhdaidien_url)
    {
        $stmt = $pdo->prepare('insert into vattu (ten_vattu, donvi_tinh, mota, anhdaidien_url) values (?, ?, ?, ?)');
        return $stmt->execute([$ten_vattu, $donvi_tinh, $mota, $anhdaidien_url]);
    }

    public static function update($pdo, $id, $ten_vattu, $donvi_tinh, $mota, $anhdaidien_url)
    {
        $stmt = $pdo->prepare('update vattu set ten_vattu = ?, donvi_tinh = ?, mota = ?, anhdaidien_url = ? where idvattu = ?');
        return $stmt->execute([$ten_vattu, $donvi_tinh, $mota, $anhdaidien_url, $id]);
    }

    public static function delete($pdo, $id)
    {
        try {
            $stmt = $pdo->prepare('delete from vattu where IDVattu = ?');
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            if ($e->getCode() == '23000') {
                throw new Exception("Không thể xóa vật tư này vì đang tồn kho hoặc đã có lịch sử nhập/xuất. Hãy chuyển trạng thái sang 'Ngưng hoạt động'!");
            }
            throw $e;
        }
    }

    public static function getLichSuNhap($pdo, $farmId, $keyword = '') {
        $sql = "select p.*, v.ten_vattu, v.donvi_tinh 
                from phieunhapvattu p
                join vattu v on p.IDVattu = v.IDVattu
                where p.IDNongtrai = ?";
        $params = [$farmId];
        if (!empty($keyword)) {
            $sql .= " and (v.ten_vattu like ? or p.ghichu like ?)";
            $params[] = "%$keyword%";
            $params[] = "%$keyword%";
        }
        $sql .= " order by p.ngaynhap desc";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public static function getLichSuXuat($pdo, $farmId, $keyword = '') {
        $sql = "select p.*, v.ten_vattu, v.donvi_tinh 
                from phieuxuatvattu p
                join vattu v on p.IDVattu = v.IDVattu
                join muavu m on p.IDMuavu = m.IDMuavu
                join khudat k on m.IDKhudat = k.IDKhudat
                where k.IDNongtrai = ?";
        $params = [$farmId];
        if (!empty($keyword)) {
            $sql .= " and (v.ten_vattu like ? or p.ghichu like ?)";
            $params[] = "%$keyword%";
            $params[] = "%$keyword%";
        }
        $sql .= " order by p.ngayxuat desc";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
    
    public static function getPhieuXuatById($pdo, $id) {
        $sql = "select p.*, k.IDNongtrai 
                from phieuxuatvattu p
                left join muavu m on p.IDMuavu = m.IDMuavu
                left join khudat k on m.IDKhudat = k.IDKhudat
                where p.IDPhieuxuatvt = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public static function createPhieuXuat($pdo, $data) {
        $sql = "insert into phieuxuatvattu (ngayxuat, idnguoidung, idvattu, soluong, ghichu, idmuavu) 
                values (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            $data['ngayxuat'], 
            $data['idnguoidung'], 
            $data['idvattu'], 
            $data['soluong'], 
            $data['ghichu'],
            $data['idmuavu'] ?? null
        ]);
    }
    
    public static function deletePhieuXuat($pdo, $id) {
        $stmt = $pdo->prepare("delete from phieuxuatvattu where IDPhieuxuatvt = ?");
        return $stmt->execute([$id]);
    }
}
?>