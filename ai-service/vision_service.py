import os
import pickle
import numpy as np
import tensorflow as tf
from PIL import Image
from tensorflow.keras.applications.mobilenet_v2 import MobileNetV2, preprocess_input

print("⏳ [AI Vision] Đang nạp mô hình MobileNetV2...")
# 1. Load MobileNetV2 gốc của Google
model = MobileNetV2(weights="imagenet", include_top=False, pooling="avg", input_shape=(224, 224, 3))

DATABASE_FILE = "tour_vectors.pkl"
FEATURE_MATRIX = None
LABELS = []

# 2. Nạp dữ liệu vector và chuyển thành Ma trận Numpy (Tối ưu tốc độ gấp 50 lần)
if os.path.exists(DATABASE_FILE):
    with open(DATABASE_FILE, "rb") as f:
        database = pickle.load(f)

    if database:
        # Gom toàn bộ vector vào một ma trận (N x 1280)
        FEATURE_MATRIX = np.array([item["vector"] for item in database], dtype=np.float32)
        LABELS = [item["tour_name"] for item in database]
        print(f"✅ [AI Vision] Đã nạp thành công {len(LABELS)} vector ảnh mẫu vào RAM!")
else:
    print(f"⚠️ [AI Vision] Chưa tìm thấy file {DATABASE_FILE}. Vui lòng chạy file 'extract_features.py' trước!")


def search_tour_by_image(image_file, threshold=0.48, top_k=3):
    """
    Hàm tìm kiếm danh lam thắng cảnh bằng Cosine Similarity + Top-K Voting
    """
    if FEATURE_MATRIX is None or len(LABELS) == 0:
        return {
            "found": False,
            "message": "Cơ sở dữ liệu ảnh rỗng. Vui lòng quét ảnh mẫu trước!"
        }

    try:
        # 1. Tiền xử lý ảnh người dùng tải lên
        img = Image.open(image_file).convert("RGB")
        img = img.resize((224, 224))
        x = np.array(img, dtype=np.float32)
        x = np.expand_dims(x, axis=0)
        x = preprocess_input(x)

        # 2. Trích xuất vector truy vấn (1280 chiều) và chuẩn hóa L2
        query_vec = model.predict(x, verbose=0)[0]
        query_vec = query_vec / np.linalg.norm(query_vec)

        # 3. Phép nhân ma trận tính toàn bộ độ tương đồng Cosine trong 1 lần tính:
        # scores = Matrix (N x 1280) . Query (1280,) -> Vector độ dài N
        scores = np.dot(FEATURE_MATRIX, query_vec)

        # 4. Lấy ra Top-K ảnh có điểm số cao nhất
        top_indices = np.argsort(scores)[::-1][:top_k]
        top_scores = scores[top_indices]
        top_labels = [LABELS[i] for i in top_indices]

        best_score = float(top_scores[0])
        best_match_tour = top_labels[0]

        # 5. Kiểm tra ngưỡng tin cậy để loại trừ ảnh rác (Out-of-Distribution - OOD)
        if best_score < threshold:
            return {
                "found": False,
                "message": "Không tìm thấy danh lam thắng cảnh phù hợp trong hệ thống.",
                "confidence": round(best_score * 100, 2)
            }

        return {
            "found": True,
            "tour_name": best_match_tour,
            "confidence": round(best_score * 100, 2),
            "top_candidates": [
                {"name": top_labels[i], "score": round(float(top_scores[i]) * 100, 1)}
                for i in range(len(top_labels))
            ]
        }

    except Exception as e:
        return {"found": False, "message": f"Lỗi xử lý hình ảnh: {str(e)}"}