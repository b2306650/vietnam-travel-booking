<?php
require_once __DIR__ . '/Model.php';

class Comment extends Model
{
    protected $table = 'BINH_LUAN_BAI_VIET';

    // 1. NGƯỜI DÙNG XÓA BÌNH LUẬN CỦA CHÍNH MÌNH
    public function deleteByUser($commentId, $userId)
    {
        $stmt = $this->db->prepare("DELETE FROM BINH_LUAN_BAI_VIET WHERE MaBinhLuan = ? AND MaKhachHang = ?");
        return $stmt->execute([$commentId, $userId]);
    }

    // 2. ADMIN XÓA BÌNH LUẬN (GHI ĐÈ ĐỂ DÙNG MÃ MaBinhLuan THAY VÌ id)
    public function delete($commentId)
    {
        $stmt = $this->db->prepare("DELETE FROM BINH_LUAN_BAI_VIET WHERE MaBinhLuan = ?");
        return $stmt->execute([$commentId]);
    }

    // 3. LẤY TẤT CẢ BÌNH LUẬN CỦA MỘT BÀI VIẾT KÈM THÔNG TIN NGƯỜI DÙNG
    public function getByCommunityPost($postId)
    {
        $stmt = $this->db->prepare("
            SELECT bl.*, 
                   bl.MaBinhLuan as id,
                   bl.MaKhachHang as user_id,
                   bl.NoiDung as content,
                   bl.NgayBinhLuan as created_at,
                   nd.Ten as username,
                   COALESCE(
                       NULLIF(nd.hinh_dai_dien, ''),
                       '/assets/images/default-avatar.svg'
                   ) as avatar
            FROM BINH_LUAN_BAI_VIET bl
            JOIN KHACH_HANG nd ON bl.MaKhachHang = nd.MaKhachHang
            WHERE bl.MaBaiViet = ?
            ORDER BY bl.NgayBinhLuan ASC
        ");
        $stmt->execute([$postId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 4. TẠO BÌNH LUẬN MỚI (TỰ SINH MÃ BLxxx CHAR(5))
    public function createCommunityComment($postId, $userId, $content, $image = null)
    {
        $maBinhLuan = IdGenerator::generate($this->db, 'comment');

        $stmt = $this->db->prepare("
            INSERT INTO BINH_LUAN_BAI_VIET (MaBinhLuan, MaBaiViet, MaKhachHang, NoiDung)
            VALUES (?, ?, ?, ?)
        ");
        return $stmt->execute([$maBinhLuan, $postId, $userId, $content]);
    }
}
