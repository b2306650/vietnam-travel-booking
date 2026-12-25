import os
import pickle
import numpy as np
import tensorflow as tf
from PIL import Image
from tensorflow.keras.applications.mobilenet_v2 import (
    MobileNetV2,
    preprocess_input,
)

# 1. Load MobileNetV2 gốc của Google (Bỏ lớp phân loại cuối, giữ lớp trích xuất vector)
base_model = MobileNetV2(
    weights="imagenet", include_top=False, pooling="avg", input_shape=(224, 224, 3)
)


def extract_vector(img_path):
    """Hàm biến 1 bức ảnh thành 1 vector 1280 chiều"""
    img = Image.open(img_path).convert("RGB")
    img = img.resize((224, 224))
    x = np.array(img, dtype=np.float32)
    x = np.expand_dims(x, axis=0)
    x = preprocess_input(x)  # Chuẩn hóa theo chuẩn MobileNetV2
    feature_vector = base_model.predict(x, verbose=0)
    # Chuẩn hóa L2 vector để tính tương đồng chuẩn xác hơn
    return feature_vector[0] / np.linalg.norm(feature_vector[0])


DATASET_DIR = "dataset"
database = []

print("🚀 Đang quét và trích xuất đặc trưng ảnh...")

for tour_name in os.listdir(DATASET_DIR):
    tour_path = os.path.join(DATASET_DIR, tour_name)
    if os.path.isdir(tour_path):
        for img_name in os.listdir(tour_path):
            img_path = os.path.join(tour_path, img_name)
            try:
                vec = extract_vector(img_path)
                database.append(
                    {
                        "tour_name": tour_name,
                        "vector": vec,
                        "img_path": img_path,
                    }
                )
                print(f" -> Đã quét: {tour_name}/{img_name}")
            except Exception as e:
                print(f"Lỗi ảnh {img_path}: {e}")

# Lưu vào file pickle nhỏ gọn
with open("tour_vectors.pkl", "wb") as f:
    pickle.dump(database, f)

print(f" Thành công! Đã trích xuất {len(database)} ảnh vào 'tour_vectors.pkl'")