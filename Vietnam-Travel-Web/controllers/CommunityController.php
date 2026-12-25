<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../helpers/UploadTrait.php';
require_once __DIR__ . '/../models/Comment.php';

class CommunityController extends Controller
{
    use UploadTrait;

    // 1. DANH SÁCH BÀI VIẾT (CHỈ HIỆN BÀI CÓ TRẠNG THÁI 'HIEN_THI')
    public function index()
    {
        $db = Database::getInstance()->getConnection();
        $sort = ($_GET['sort'] ?? 'newest') === 'oldest' ? 'oldest' : 'newest';
        $orderBy = $sort === 'oldest'
            ? 'bv.NgayDang ASC'
            : 'bv.NgayDang DESC';
        $tagsStmt = $db->query("
            SELECT MaTag AS id, TenTag AS name, Slug AS slug
            FROM TAG_BAI_VIET
            ORDER BY TenTag ASC
        ");
        $tags = $tagsStmt->fetchAll(PDO::FETCH_ASSOC);
        $tagSlugs = array_column($tags, 'slug');
        $selectedTagSlug = (string)($_GET['tag'] ?? '');
        if (!in_array($selectedTagSlug, $tagSlugs, true)) {
            $selectedTagSlug = '';
        }

        $stmt = $db->prepare("
            SELECT bv.MaBaiViet AS id, bv.MaKhachHang AS user_id,
                   bv.NoiDung AS content, bv.DuongDanAnh AS image,
                   bv.NgayDang AS created_at,
                   nd.Ten AS username,
                   COALESCE(
                       NULLIF(nd.hinh_dai_dien, ''),
                       '/assets/images/default-avatar.svg'
                   ) AS avatar,
                   (SELECT COUNT(*) FROM BINH_LUAN_BAI_VIET bl
                    WHERE bl.MaBaiViet = bv.MaBaiViet) AS comment_count,
                   (SELECT COUNT(*) FROM BAO_CAO_VI_PHAM bc
                    WHERE bc.MaBaiViet = bv.MaBaiViet AND bc.MaKhachHang = ?) AS has_reported
            FROM BAI_VIET_CONG_DONG bv
            JOIN KHACH_HANG nd ON bv.MaKhachHang = nd.MaKhachHang
            WHERE bv.TrangThai = 'HIEN_THI'
            ORDER BY {$orderBy}
        ");
        $stmt->execute([$this->getCurrentUser()['id'] ?? '']);
        $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($posts) {
            $postIds = array_column($posts, 'id');
            $postPlaceholders = implode(',', array_fill(0, count($postIds), '?'));
            $postTagsStmt = $db->prepare("
                SELECT bvt.MaBaiViet AS post_id,
                       t.MaTag AS id,
                       t.TenTag AS name,
                       t.Slug AS slug
                FROM BAI_VIET_TAG bvt
                JOIN TAG_BAI_VIET t ON t.MaTag = bvt.MaTag
                WHERE bvt.MaBaiViet IN ({$postPlaceholders})
                ORDER BY t.TenTag ASC
            ");
            $postTagsStmt->execute($postIds);
            $postTags = [];
            foreach ($postTagsStmt->fetchAll(PDO::FETCH_ASSOC) as $postTag) {
                $postTags[$postTag['post_id']][] = [
                    'id' => $postTag['id'],
                    'name' => $postTag['name'],
                    'slug' => $postTag['slug']
                ];
            }

            foreach ($posts as &$post) {
                $post['tags'] = $postTags[$post['id']] ?? $this->inferTagsFromContent(
                    (string)($post['content'] ?? ''),
                    $tags
                );
            }
            unset($post);
        }

        $this->view('community', [
            'posts'     => $posts,
            'communityTags' => $tags,
            'selectedTagSlug' => $selectedTagSlug,
            'postSort'  => $sort,
            'communityTables' => ['comments' => true, 'community_reactions' => false, 'reports' => true],
            'pageTitle' => 'Cộng đồng Du lịch'
        ]);
    }

    // 2. ĐĂNG BÀI VIẾT MỚI
    public function store()
    {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $expectsJson = $this->expectsJsonResponse();
            if ($expectsJson && $this->requestExceedsPostLimit()) {
                $this->json(['success' => false, 'message' => 'Ảnh vượt quá giới hạn dung lượng máy chủ.'], 413);
            }

            if (!$this->validateCsrfForForm()) {
                if ($expectsJson) {
                    $this->json(['success' => false, 'message' => 'Phiên làm việc hết hạn. Vui lòng tải lại trang và thử lại.'], 403);
                }
                http_response_code(403);
                return;
            }
            $content = trim($_POST['content'] ?? '');
            $user = $this->getCurrentUser();

            if (empty($content)) {
                if ($expectsJson) {
                    $this->json(['success' => false, 'message' => 'Vui lòng nhập nội dung bài viết.'], 422);
                }
                $this->redirect('/community?error=empty_content');
            }

            $submittedTagIds = $_POST['tags'] ?? [];
            if (!is_array($submittedTagIds) || count($submittedTagIds) > 5) {
                if ($expectsJson) {
                    $this->json(['success' => false, 'message' => 'Bạn có thể chọn tối đa 5 tag cho mỗi bài viết.'], 422);
                }
                $this->redirect('/community?error=invalid_tags');
            }
            $tagIds = [];
            foreach ($submittedTagIds as $submittedTagId) {
                $tagId = filter_var($submittedTagId, FILTER_VALIDATE_INT);
                if ($tagId === false || $tagId < 1) {
                    if ($expectsJson) {
                        $this->json(['success' => false, 'message' => 'Tag được chọn không hợp lệ.'], 422);
                    }
                    $this->redirect('/community?error=invalid_tags');
                }
                $tagIds[] = $tagId;
            }
            $tagIds = array_values(array_unique($tagIds));

            $imagePath = null;
            $uploadedImage = $_FILES['post_image'] ?? $_FILES['image'] ?? null;
            if ($uploadedImage && ($uploadedImage['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                if (($uploadedImage['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                    $message = match ($uploadedImage['error']) {
                        UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Ảnh vượt quá giới hạn dung lượng máy chủ.',
                        UPLOAD_ERR_PARTIAL => 'Ảnh chỉ được tải lên một phần. Vui lòng thử lại.',
                        UPLOAD_ERR_NO_TMP_DIR, UPLOAD_ERR_CANT_WRITE => 'Máy chủ không thể lưu ảnh lúc này.',
                        default => 'Không thể tải ảnh lên. Vui lòng thử lại.'
                    };
                    if ($expectsJson) {
                        $this->json(['success' => false, 'message' => $message], 422);
                    }
                    $this->redirect('/community?error=image');
                }

                $imagePath = $this->handleUpload($uploadedImage, 'posts');
                if ($imagePath === null) {
                    if ($expectsJson) {
                        $this->json(['success' => false, 'message' => 'Ảnh tải lên không hợp lệ hoặc vượt quá 10 MB.'], 422);
                    }
                    $this->redirect('/community?error=image');
                }
            }

            $db = Database::getInstance()->getConnection();
            if (!$tagIds) {
                $availableTagsStmt = $db->query("
                    SELECT MaTag AS id, TenTag AS name, Slug AS slug
                    FROM TAG_BAI_VIET
                    ORDER BY TenTag ASC
                ");
                $availableTags = $availableTagsStmt->fetchAll(PDO::FETCH_ASSOC);
                $inferredTags = $this->inferTagsFromContent($content, $availableTags);
                $tagIds = array_map(static fn(array $tag): int => (int)$tag['id'], $inferredTags);
            }

            if ($tagIds) {
                $tagPlaceholders = implode(',', array_fill(0, count($tagIds), '?'));
                $validTagsStmt = $db->prepare("SELECT COUNT(*) FROM TAG_BAI_VIET WHERE MaTag IN ({$tagPlaceholders})");
                $validTagsStmt->execute($tagIds);
                if ((int)$validTagsStmt->fetchColumn() !== count($tagIds)) {
                    if ($expectsJson) {
                        $this->json(['success' => false, 'message' => 'Một hoặc nhiều tag không còn tồn tại. Vui lòng tải lại trang.'], 422);
                    }
                    $this->redirect('/community?error=invalid_tags');
                }
            }

            $maBaiViet = IdGenerator::generate($db, 'post');
            $db->beginTransaction();
            try {
                $stmt = $db->prepare("
                    INSERT INTO BAI_VIET_CONG_DONG (MaBaiViet, MaKhachHang, NoiDung, DuongDanAnh, TrangThai)
                    VALUES (?, ?, ?, ?, 'HIEN_THI')
                ");
                $result = $stmt->execute([$maBaiViet, $user['id'], $content, $imagePath]);
                if (!$result) {
                    throw new RuntimeException('Không thể lưu bài viết.');
                }

                if ($tagIds) {
                    $linkStmt = $db->prepare("INSERT INTO BAI_VIET_TAG (MaBaiViet, MaTag) VALUES (?, ?)");
                    foreach ($tagIds as $tagId) {
                        $linkStmt->execute([$maBaiViet, $tagId]);
                    }
                }
                $db->commit();
            } catch (Throwable $e) {
                if ($db->inTransaction()) {
                    $db->rollBack();
                }
                throw $e;
            }

            if ($result && $expectsJson) {
                $selectedTags = [];
                if ($tagIds) {
                    $tagPlaceholders = implode(',', array_fill(0, count($tagIds), '?'));
                    $selectedTagsStmt = $db->prepare("
                        SELECT MaTag AS id, TenTag AS name, Slug AS slug
                        FROM TAG_BAI_VIET
                        WHERE MaTag IN ({$tagPlaceholders})
                        ORDER BY TenTag ASC
                    ");
                    $selectedTagsStmt->execute($tagIds);
                    $selectedTags = $selectedTagsStmt->fetchAll(PDO::FETCH_ASSOC);
                }

                $this->json([
                    'success' => true,
                    'post' => [
                        'id' => $maBaiViet,
                        'content' => strip_tags($content),
                        'image' => $imagePath,
                        'created_at' => date('Y-m-d H:i:s'),
                        'username' => $user['username'] ?? 'Thành viên',
                        'avatar' => $user['avatar'] ?? '/assets/images/default-avatar.svg',
                        'comment_count' => 0,
                        'tags' => $selectedTags
                    ]
                ]);
            }

            $this->redirect('/community?success=posted');
        }
    }

    private function inferTagsFromContent(string $content, array $availableTags): array
    {
        $keywordsBySlug = [
            'trai-nghiem' => ['trải nghiệm', 'khám phá', 'hành trình', 'chuyến đi', 'nên thử', 'thử đến', 'tham quan', 'đã đi'],
            'phong-canh' => ['phong cảnh', 'cảnh đẹp', 'ngắm', 'bình minh', 'hoàng hôn', 'ruộng bậc thang', 'cát cát', 'view'],
            'am-thuc' => ['ẩm thực', 'đặc sản', 'món ăn', 'ăn uống', 'quán ăn', 'nhà hàng', 'cà phê', 'coffee'],
            'kinh-nghiem' => ['kinh nghiệm', 'lưu ý', 'chi phí', 'di chuyển', 'nên đi', 'mang theo', 'đặt phòng'],
            'bien-dao' => ['biển', 'đảo', 'phú quốc', 'côn đảo', 'hạ long'],
            'nui-rung' => ['núi', 'rừng', 'sapa', 'sa pa', 'cát cát', 'bản làng', 'trekking'],
            'van-hoa' => ['văn hóa', 'lễ hội', 'bản làng', 'dân tộc', 'di tích', 'chùa'],
            'check-in' => ['check-in', 'check in', 'sống ảo', 'chụp ảnh'],
            'luu-tru' => ['khách sạn', 'homestay', 'resort', 'lưu trú', 'đặt phòng'],
            'lich-trinh' => ['lịch trình', 'ngày đầu', 'ngày 1', '3 ngày', '4 ngày']
        ];
        $normalizedContent = function_exists('mb_strtolower')
            ? mb_strtolower($content, 'UTF-8')
            : strtolower($content);
        $tagsBySlug = [];

        foreach ($availableTags as $tag) {
            $slug = (string)($tag['slug'] ?? '');
            if (!isset($keywordsBySlug[$slug])) {
                continue;
            }

            foreach ($keywordsBySlug[$slug] as $keyword) {
                $matches = function_exists('mb_strpos')
                    ? mb_strpos($normalizedContent, $keyword, 0, 'UTF-8') !== false
                    : strpos($normalizedContent, $keyword) !== false;
                if ($matches) {
                    $tagsBySlug[$slug] = $tag;
                    break;
                }
            }
        }

        if (!$tagsBySlug) {
            foreach ($availableTags as $tag) {
                if (($tag['slug'] ?? '') === 'trai-nghiem') {
                    $tagsBySlug['trai-nghiem'] = $tag;
                    break;
                }
            }
        }

        return array_slice(array_values($tagsBySlug), 0, 5);
    }

    private function expectsJsonResponse(): bool
    {
        return str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')
            || (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest');
    }

    private function requestExceedsPostLimit(): bool
    {
        $contentLength = (int)($_SERVER['CONTENT_LENGTH'] ?? 0);
        $configuredLimit = trim((string)ini_get('post_max_size'));
        if ($contentLength <= 0 || $configuredLimit === '' || $configuredLimit === '0') {
            return false;
        }

        if (!preg_match('/^(\d+(?:\.\d+)?)\s*([KMG])?$/i', $configuredLimit, $matches)) {
            return false;
        }

        $limit = (float)$matches[1];
        $unit = strtoupper($matches[2] ?? '');
        $multiplier = match ($unit) {
            'K' => 1024,
            'M' => 1024 ** 2,
            'G' => 1024 ** 3,
            default => 1
        };

        return $contentLength > $limit * $multiplier;
    }

    // 3. BÌNH LUẬN BÀI VIẾT
    public function comment()
    {
        $this->requireLogin();
        $expectsJson = $this->expectsJsonResponse();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            if ($expectsJson) {
                $this->json(['success' => false, 'message' => 'Phiên làm việc hết hạn. Vui lòng tải lại trang và thử lại.'], 403);
            }
            http_response_code(403);
            return;
        }
        $user = $this->getCurrentUser();
        $maBaiViet = trim($_POST['post_id'] ?? '');
        $content = trim($_POST['content'] ?? '');

        if ($maBaiViet === '' || $content === '') {
            if ($expectsJson) {
                $this->json(['success' => false, 'message' => 'Vui lòng nhập nội dung bình luận.'], 422);
            }
            $this->redirect('/community?open_post=' . rawurlencode($maBaiViet) . '&error=empty_comment#post-' . rawurlencode($maBaiViet));
        }

        $db = Database::getInstance()->getConnection();
        $postExists = $db->prepare("SELECT 1 FROM BAI_VIET_CONG_DONG WHERE MaBaiViet = ? AND TrangThai = 'HIEN_THI'");
        $postExists->execute([$maBaiViet]);
        if (!$postExists->fetchColumn()) {
            if ($expectsJson) {
                $this->json(['success' => false, 'message' => 'Bài viết không còn tồn tại hoặc đã bị ẩn.'], 404);
            }
            $this->redirect('/community?error=post_not_found');
        }

        $maBinhLuan = IdGenerator::generate($db, 'comment');
        $stmt = $db->prepare("
            INSERT INTO BINH_LUAN_BAI_VIET (MaBinhLuan, MaBaiViet, MaKhachHang, NoiDung)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$maBinhLuan, $maBaiViet, $user['id'], $content]);

        if ($expectsJson) {
            $this->json([
                'success' => true,
                'comment' => [
                    'id' => $maBinhLuan,
                    'username' => $user['username'] ?? 'Thành viên',
                    'avatar' => !empty($user['avatar']) ? $user['avatar'] : '/assets/images/default-avatar.svg',
                    'content' => $content
                ]
            ]);
        }

        $encodedPostId = rawurlencode($maBaiViet);
        $this->redirect('/community?open_post=' . $encodedPostId . '&success=commented#post-' . $encodedPostId);
    }

    public function deleteComment()
    {
        $this->requireLogin();
        $expectsJson = $this->expectsJsonResponse();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            if ($expectsJson) {
                $this->json(['success' => false, 'message' => 'Phiên làm việc hết hạn. Vui lòng tải lại trang và thử lại.'], 403);
            }
            http_response_code(403);
            return;
        }

        $commentId = trim($_POST['id'] ?? '');
        $user = $this->getCurrentUser();
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare('SELECT MaKhachHang AS user_id, MaBaiViet AS post_id FROM BINH_LUAN_BAI_VIET WHERE MaBinhLuan = ?');
        $stmt->execute([$commentId]);
        $comment = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$comment) {
            if ($expectsJson) {
                $this->json(['success' => false, 'message' => 'Bình luận không còn tồn tại.'], 404);
            }
            $this->redirect('/community?error=comment_not_found');
        }
        if (!$this->isAdmin() && $comment['user_id'] !== $user['id']) {
            if ($expectsJson) {
                $this->json(['success' => false, 'message' => 'Bạn không có quyền xóa bình luận này.'], 403);
            }
            $this->redirect('/community?error=unauthorized');
        }

        $db->prepare('DELETE FROM BINH_LUAN_BAI_VIET WHERE MaBinhLuan = ?')->execute([$commentId]);
        if ($expectsJson) {
            $this->json(['success' => true, 'post_id' => $comment['post_id']]);
        }
        $this->redirect('/community?open_post=' . rawurlencode($comment['post_id']) . '#post-' . rawurlencode($comment['post_id']));
    }

    // 4. BÁO CÁO VI PHẠM (QUY TẮC: 1 NGƯỜI CHỈ BÁO CÁO 1 LẦN, ĐỦ 3 LẦN TỰ ẨN BÀI)
    public function report()
    {
        if (!$this->isLoggedIn()) {
            $this->json(['success' => false, 'message' => 'Bạn cần đăng nhập để báo cáo vi phạm']);
        }
        $this->validateCsrf();

        $user = $this->getCurrentUser();
        $maBaiViet = $_POST['post_id'] ?? '';
        $reason = $this->sanitize($_POST['reason'] ?? 'Nội dung không phù hợp');

        if (empty($maBaiViet)) {
            $this->json(['success' => false, 'message' => 'Dữ liệu không hợp lệ']);
        }

        $db = Database::getInstance()->getConnection();
        $db->beginTransaction();
        try {
            $postStmt = $db->prepare("
                SELECT TrangThai FROM BAI_VIET_CONG_DONG
                WHERE MaBaiViet = ? AND TrangThai IN ('HIEN_THI', 'TAM_AN')
                FOR UPDATE
            ");
            $postStmt->execute([$maBaiViet]);
            if ($postStmt->fetchColumn() === false) {
                $db->rollBack();
                $this->json(['success' => false, 'message' => 'Bài viết không còn tồn tại hoặc không thể báo cáo.'], 404);
            }

            $stmtCheck = $db->prepare("SELECT 1 FROM BAO_CAO_VI_PHAM WHERE MaKhachHang = ? AND MaBaiViet = ?");
            $stmtCheck->execute([$user['id'], $maBaiViet]);
            if ($stmtCheck->fetchColumn()) {
                $db->rollBack();
                $this->json(['success' => false, 'message' => 'Bạn đã báo cáo bài viết này rồi!'], 409);
            }

            $reportId = IdGenerator::generate($db, 'report');
            $stmtInsert = $db->prepare("
                INSERT INTO BAO_CAO_VI_PHAM (MaBaoCao, MaKhachHang, MaBaiViet, LyDo, TrangThai)
                VALUES (?, ?, ?, ?, 'CHO_XU_LY')
            ");
            $stmtInsert->execute([$reportId, $user['id'], $maBaiViet, $reason]);

            $stmtCount = $db->prepare("
                SELECT COUNT(*) FROM BAO_CAO_VI_PHAM
                WHERE MaBaiViet = ? AND TrangThai = 'CHO_XU_LY'
            ");
            $stmtCount->execute([$maBaiViet]);
            if ((int)$stmtCount->fetchColumn() >= 3) {
                $db->prepare("UPDATE BAI_VIET_CONG_DONG SET TrangThai = 'TAM_AN' WHERE MaBaiViet = ?")
                    ->execute([$maBaiViet]);
            }
            $db->commit();
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }

        $this->json(['success' => true, 'message' => 'Cảm ơn bạn đã báo cáo. Chúng tôi sẽ kiểm tra nội dung này!']);
    }

    // 5. XÓA BÀI VIẾT (TÁC GIẢ HOẶC ADMIN)
    public function delete()
    {
        $this->requireLogin();
        $expectsJson = $this->expectsJsonResponse();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            if ($expectsJson) {
                $this->json(['success' => false, 'message' => 'Phiên làm việc đã hết hạn. Vui lòng tải lại trang.'], 403);
            }
            http_response_code(403);
            return;
        }
        $maBaiViet = $_POST['id'] ?? '';
        $user = $this->getCurrentUser();

        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT MaKhachHang AS user_id FROM BAI_VIET_CONG_DONG WHERE MaBaiViet = ?");
        $stmt->execute([$maBaiViet]);
        $post = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$post) {
            if ($expectsJson) {
                $this->json(['success' => false, 'message' => 'Không tìm thấy bài viết cần xóa.'], 404);
            }
            $this->redirect('/community?error=not_found');
        }

        if ($this->isAdmin() || $post['user_id'] === $user['id']) {
            $stmtDel = $db->prepare("UPDATE BAI_VIET_CONG_DONG SET TrangThai = 'DA_XOA' WHERE MaBaiViet = ?");
            $stmtDel->execute([$maBaiViet]);
            if ($expectsJson) {
                $this->json(['success' => true, 'message' => 'Đã xóa bài viết thành công.']);
            }
            $this->redirect('/community?success=deleted');
        } else {
            if ($expectsJson) {
                $this->json(['success' => false, 'message' => 'Bạn không có quyền xóa bài viết này.'], 403);
            }
            $this->redirect('/community?error=unauthorized');
        }
    }
}
