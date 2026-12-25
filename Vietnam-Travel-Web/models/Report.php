<?php
require_once __DIR__ . '/Model.php';

class Report extends Model
{
    protected $table = 'BAO_CAO_VI_PHAM';
    protected $primaryKey = 'MaBaoCao';

    public function getPendingReports()
    {
        $sql = "
            SELECT bc.MaBaoCao AS report_id,
                   bc.MaBaiViet AS post_id,
                   bc.LyDo AS reason,
                   bc.NgayBaoCao AS reported_at,
                   reporter.Ten AS reporter_name,
                   author.Ten AS author_name,
                   bv.NoiDung AS post_content,
                   (SELECT COUNT(*) FROM BAO_CAO_VI_PHAM pending
                    WHERE pending.MaBaiViet = bc.MaBaiViet
                      AND pending.TrangThai = 'CHO_XU_LY') AS pending_reports
            FROM BAO_CAO_VI_PHAM bc
            JOIN KHACH_HANG reporter ON reporter.MaKhachHang = bc.MaKhachHang
            JOIN BAI_VIET_CONG_DONG bv ON bv.MaBaiViet = bc.MaBaiViet
            JOIN KHACH_HANG author ON author.MaKhachHang = bv.MaKhachHang
            WHERE bc.TrangThai = 'CHO_XU_LY'
            ORDER BY bc.NgayBaoCao DESC
        ";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function sendReport($userId, $postId, $reason)
    {
        $check = $this->db->prepare("
            SELECT 1 FROM BAO_CAO_VI_PHAM
            WHERE MaKhachHang = ? AND MaBaiViet = ?
        ");
        $check->execute([$userId, $postId]);
        if ($check->fetchColumn()) {
            return ['success' => false, 'message' => 'Bạn đã báo cáo bài này rồi'];
        }

        $reportId = IdGenerator::generate($this->db, 'report');
        $stmt = $this->db->prepare("
            INSERT INTO BAO_CAO_VI_PHAM
                (MaBaoCao, MaKhachHang, MaBaiViet, LyDo, TrangThai)
            VALUES (?, ?, ?, ?, 'CHO_XU_LY')
        ");
        $success = $stmt->execute([$reportId, $userId, $postId, $reason]);
        return ['success' => $success, 'message' => $success ? 'Báo cáo thành công' : 'Lỗi hệ thống'];
    }
}
