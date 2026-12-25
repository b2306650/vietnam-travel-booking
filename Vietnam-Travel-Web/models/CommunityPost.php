<?php
require_once __DIR__ . '/Model.php';

class CommunityPost extends Model
{
    protected $table = 'BAI_VIET_CONG_DONG';
    protected $primaryKey = 'MaBaiViet';

    public function getAllWithUser($currentUserId = '')
    {
        $stmt = $this->db->prepare("
            SELECT bv.MaBaiViet AS id,
                   bv.MaKhachHang AS user_id,
                   bv.NoiDung AS content,
                   bv.DuongDanAnh AS image,
                   bv.NgayDang AS created_at,
                   kh.Ten AS username,
                   COALESCE(
                       NULLIF(kh.hinh_dai_dien, ''),
                       '/assets/images/default-avatar.svg'
                   ) AS avatar,
                   (SELECT COUNT(*) FROM BINH_LUAN_BAI_VIET bl
                    WHERE bl.MaBaiViet = bv.MaBaiViet) AS comment_count,
                   (SELECT COUNT(*) FROM BAO_CAO_VI_PHAM bc
                    WHERE bc.MaBaiViet = bv.MaBaiViet
                      AND bc.MaKhachHang = ?) AS has_reported
            FROM BAI_VIET_CONG_DONG bv
            JOIN KHACH_HANG kh ON kh.MaKhachHang = bv.MaKhachHang
            WHERE bv.TrangThai = 'HIEN_THI'
            ORDER BY bv.NgayDang DESC
        ");
        $stmt->execute([$currentUserId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getOptionalTablesStatus()
    {
        return [
            'comments' => true,
            'community_reactions' => false,
            'reports' => true
        ];
    }

    public function hasTable($tableName)
    {
        return in_array($tableName, ['comments', 'reports'], true);
    }

    public function createPost($userId, $content)
    {
        $postId = IdGenerator::generate($this->db, 'post');
        $stmt = $this->db->prepare("
            INSERT INTO BAI_VIET_CONG_DONG
                (MaBaiViet, MaKhachHang, NoiDung, TrangThai)
            VALUES (?, ?, ?, 'HIEN_THI')
        ");
        return $stmt->execute([$postId, $userId, $content]);
    }

    public function delete($postId)
    {
        $stmt = $this->db->prepare("DELETE FROM BAI_VIET_CONG_DONG WHERE MaBaiViet = ?");
        return $stmt->execute([$postId]);
    }
}
