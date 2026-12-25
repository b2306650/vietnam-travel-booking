<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/IdGenerator.php';

class Model
{
    protected $db;
    protected $table;
    protected $primaryKey = null;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    // 1. HÀM TỰ ĐỘNG XÁC ĐỊNH KHÓA CHÍNH (THEO CSDL TIẾNG VIỆT CHAR(5))
    public function getPrimaryKey()
    {
        if ($this->primaryKey !== null) {
            return $this->primaryKey;
        }

        // Bản đồ khóa chính tự động theo từng bảng
        $map = [
            'KHACH_HANG'          => 'MaKhachHang',
            'TOUR'                => 'MaTour',
            'LICH_TRINH_TOUR'     => 'MaLichTrinh',
            'GIA_VE_TOUR'         => 'MaGiaVe',
            'HINH_ANH_TOUR'       => 'MaHinhAnh',
            'DAT_TOUR'            => 'MaDatTour',
            'HOA_DON'             => 'MaHoaDon',
            'DANH_GIA_TOUR'       => 'MaDanhGia',
            'KHUYEN_MAI'          => 'MaKhuyenMai',
            'DIA_DIEM'            => 'MaDiaDiem',
            'BAI_VIET_CONG_DONG'  => 'MaBaiViet',
            'BINH_LUAN_BAI_VIET'  => 'MaBinhLuan',
            'BAO_CAO_VI_PHAM'     => 'MaBaoCao',
            'TIN_NHAN'            => 'MaTinNhan',
            'LICH_SU'             => 'MaLichSu',
            'TIM_KIEM_ANH_AI'     => 'MaTimKiem'
        ];

        $tableName = strtoupper((string)$this->table);
        return $map[$tableName] ?? 'id';
    }

    // 2. LẤY KẾT NỐI DATABASE CHO CONTROLLER DÙNG
    public function getDb()
    {
        return $this->db;
    }

    // 3. LẤY TẤT CẢ BẢN GHI (TỰ ĐỘNG SẮP XẾP THEO KHÓA CHÍNH HOẶC NGÀY TẠO)
    public function findAll($orderBy = null, $order = 'DESC')
    {
        $pk = $this->getPrimaryKey();
        $orderBy = $orderBy ?? $pk;
        $order = strtoupper($order) === 'ASC' ? 'ASC' : 'DESC';

        $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY {$orderBy} {$order}");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 4. TÌM BẢN GHI THEO KHÓA CHÍNH (KHÔNG CÒN BỊ LỖI CỘT 'id')
    public function findById($id)
    {
        $pk = $this->getPrimaryKey();
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE {$pk} = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 5. XÓA BẢN GHI THEO KHÓA CHÍNH
    public function delete($id)
    {
        $pk = $this->getPrimaryKey();
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE {$pk} = ?");
        return $stmt->execute([$id]);
    }

    // 6. ĐẾM TỔNG SỐ BẢN GHI TRONG BẢNG
    public function count()
    {
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM {$this->table}");
        return (int)$stmt->fetch(PDO::FETCH_ASSOC)['count'];
    }

    // 7. CHẠY TRUY VẤN SQL TÙY Ý
    public function queryRaw($sql)
    {
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
