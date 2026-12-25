import io
from fastapi import FastAPI, File, UploadFile
from fastapi.middleware.cors import CORSMiddleware
# Import hàm tìm kiếm từ file vision_service vừa viết
from vision_service import search_tour_by_image

app = FastAPI(title="AI Tour Service API")

# Cấu hình CORS để Web Frontend (React, Vue, Flutter, HTML...) gọi sang không bị chặn
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)


@app.get("/")
def home():
    return {"message": "AI Tour Service đang hoạt động bình thường!"}


# API tìm kiếm tour bằng hình ảnh
@app.post("/api/search-by-image")
async def api_search_image(file: UploadFile = File(...)):
    try:
        # Đọc dữ liệu ảnh người dùng vừa upload
        contents = await file.read()
        image_stream = io.BytesIO(contents)

        # Gọi hàm AI xử lý
        result = search_tour_by_image(image_stream)

        return {"status": "success", "data": result}
    except Exception as e:
        return {"status": "error", "message": str(e)}


if __name__ == "__main__":
    import uvicorn

    uvicorn.run("main:app", host="127.0.0.1", port=5000, reload=True)