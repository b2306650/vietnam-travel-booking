import os
import io
import csv
import time
from PIL import Image
from vision_service import search_tour_by_image, FEATURE_MATRIX

TEST_DIR = "test_images"
VALID_EXTS = {".jpg", ".jpeg", ".png", ".webp", ".bmp"}

GROUPS = [
    ("1_goc_rong", "Ảnh danh thắng góc chụp rộng, đủ sáng", False),
    ("2_can_canh_nghieng", "Ảnh danh thắng góc nghiêng / cận cảnh", False),
    ("3_thieu_sang_suong_mu", "Ảnh điều kiện thiếu sáng / sương mù", False),
    ("4_ngoai_mien_ood", "Ảnh ngoài miền dữ liệu (OOD)", True),
]


def warmup_model():
    """Chạy nháp 1 ảnh giả để TensorFlow khởi tạo xong graph trước khi bấm giờ"""
    dummy = Image.new("RGB", (224, 224), color=(128, 128, 128))
    buf = io.BytesIO()
    dummy.save(buf, format="JPEG")
    buf.seek(0)
    search_tour_by_image(buf)


def collect_images(group_folder, is_ood):
    group_path = os.path.join(TEST_DIR, group_folder)
    items = []
    if not os.path.exists(group_path):
        return items

    if is_ood:
        # Nhóm OOD: lấy tất cả ảnh nằm trong 4_ngoai_mien_ood
        for root, _, files in os.walk(group_path):
            for fname in files:
                if os.path.splitext(fname)[1].lower() in VALID_EXTS:
                    items.append((os.path.join(root, fname), "OOD"))
    else:
        # Nhóm danh thắng: tên thư mục con chính là nhãn thật (ground truth)
        for landmark in os.listdir(group_path):
            lm_path = os.path.join(group_path, landmark)
            if os.path.isdir(lm_path):
                for fname in os.listdir(lm_path):
                    if os.path.splitext(fname)[1].lower() in VALID_EXTS:
                        items.append((os.path.join(lm_path, fname), landmark))
    return items


def main():
    if FEATURE_MATRIX is None:
        print("❌ Lỗi: Chưa có dữ liệu vector! Hãy chạy 'python extract_features.py' trước.")
        return

    print("⏳ Đang khởi động mô hình (warm-up)...")
    warmup_model()
    print("🚀 Bắt đầu đánh giá tập ảnh kiểm thử...\n")

    summary_rows = []
    detail_logs = []

    total_count = 0
    total_correct = 0
    total_time = 0.0

    for idx, (folder, label_vn, is_ood) in enumerate(GROUPS, start=1):
        images = collect_images(folder, is_ood)
        count = len(images)

        if count == 0:
            print(f"⚠️ Nhóm '{folder}' chưa có ảnh nào, bỏ qua.")
            summary_rows.append((idx, label_vn, 0, 0.0, 0, 0.0))
            continue

        correct = 0
        group_time = 0.0
        confidences = []

        for img_path, expected in images:
            with open(img_path, "rb") as f:
                img_bytes = io.BytesIO(f.read())

            t0 = time.perf_counter()
            res = search_tour_by_image(img_bytes, threshold=0.48, top_k=3)
            dt = time.perf_counter() - t0

            group_time += dt
            found = res.get("found", False)
            pred = res.get("tour_name", "OOD") if found else "OOD"
            conf = res.get("confidence", 0.0)
            confidences.append(conf)

            if is_ood:
                is_ok = (found is False)
            else:
                is_ok = (found is True and pred == expected)

            if is_ok:
                correct += 1

            detail_logs.append({
                "nhom": label_vn,
                "file": img_path,
                "nhan_that": expected,
                "du_doan": pred,
                "do_tin_cay_%": conf,
                "thoi_gian_s": round(dt, 4),
                "ket_qua": "Đúng" if is_ok else "Sai",
            })

        avg_time = group_time / count
        acc = (correct / count) * 100
        avg_conf = sum(confidences) / count

        total_count += count
        total_correct += correct
        total_time += group_time

        summary_rows.append((idx, label_vn, count, avg_time, correct, acc))
        print(
            f"✅ Nhóm {idx} ({label_vn}): "
            f"{correct}/{count} đúng ({acc:.2f}%), "
            f"TB {avg_time:.3f}s/ảnh, "
            f"độ tin cậy TB: {avg_conf:.2f}%"
        )

    # In bảng tổng hợp khớp mẫu Bảng 35 trong luận văn
    print("\n" + "=" * 95)
    print("KẾT QUẢ TỔNG HỢP ĐIỀN VÀO BẢNG 35:")
    print("=" * 95)
    print(f"{'STT':<4} | {'Nhóm ảnh kiểm thử':<45} | {'SL':<4} | {'TG TB (s)':<9} | {'Đúng':<5} | {'Tỷ lệ (%)':<9}")
    print("-" * 95)
    for idx, label_vn, count, avg_time, correct, acc in summary_rows:
        print(f"{idx:<4} | {label_vn:<45} | {count:<4} | {avg_time:<9.3f} | {correct:<5} | {acc:<8.2f}%")

    if total_count > 0:
        overall_time = total_time / total_count
        overall_acc = (total_correct / total_count) * 100
        print("-" * 95)
        print(f"{'Tổng':<4} | {'Toàn bộ tập ảnh kiểm thử':<45} | {total_count:<4} | {overall_time:<9.3f} | {total_correct:<5} | {overall_acc:<8.2f}%")
    print("=" * 95)

    # Xuất log chi tiết ra file CSV để kiểm tra các ca sai
    with open("evaluation_results.csv", "w", newline="", encoding="utf-8-sig") as f:
        writer = csv.DictWriter(
            f,
            fieldnames=["nhom", "file", "nhan_that", "du_doan", "do_tin_cay_%", "thoi_gian_s", "ket_qua"],
        )
        writer.writeheader()
        writer.writerows(detail_logs)

    print("\n📄 Đã lưu chi tiết từng ảnh vào file: evaluation_results.csv")


if __name__ == "__main__":
    main()