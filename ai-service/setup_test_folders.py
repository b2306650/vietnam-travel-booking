import os

DATASET_DIR = "dataset"
TEST_DIR = "test_images"
SUB_GROUPS = ["1_goc_rong", "2_can_canh_nghieng", "3_thieu_sang_suong_mu"]

# Lấy đúng danh sách tên địa danh đang có trong dataset/
landmarks = [
    name for name in os.listdir(DATASET_DIR)
    if os.path.isdir(os.path.join(DATASET_DIR, name))
]

for group in SUB_GROUPS:
    for lm in landmarks:
        os.makedirs(os.path.join(TEST_DIR, group, lm), exist_ok=True)

os.makedirs(os.path.join(TEST_DIR, "4_ngoai_mien_ood"), exist_ok=True)

print(f"Đã tạo xong cây thư mục kiểm thử cho {len(landmarks)} địa danh: {landmarks}")