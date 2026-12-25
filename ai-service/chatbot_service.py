import os
import psycopg2
from flask import Flask, request, jsonify
from flask_cors import CORS
import google.generativeai as genai

app = Flask(__name__)
# Cho phép gọi chéo cổng từ Web PHP sang
CORS(app)


GEMINI_API_KEY = os.getenv("GEMINI_API_KEY")
genai.configure(api_key=GEMINI_API_KEY)
ai_model = genai.GenerativeModel("gemini-1.5-flash")

# 2. CẤU HÌNH KẾT NỐI DATABASE POSTGRESQL
DB_CONFIG = {
    "host": "localhost",
    "database": "VietnamTravelDB",
    "user": "postgres",
    "password": "b2306650",
    "port": "5432"
}


def get_db():
    try:
        return psycopg2.connect(**DB_CONFIG)
    except Exception as e:
        print(f"Lỗi kết nối CSDL: {e}")
        return None


def get_database_context():
    """Tự động đọc các tour và khuyến mãi đang có trong database để nạp kiến thức cho AI"""
    conn = get_db()
    if not conn:
        return "Hiện không kết nối được CSDL để lấy danh sách tour mới nhất."

    cursor = conn.cursor()

    # 1. Lấy danh sách gói tour đang mở bán
    cursor.execute("""
        SELECT tentour, diemden, songay 
        FROM tour 
        WHERE trangthai = 'DANG_BAN' 
        LIMIT 6
    """)
    tours = cursor.fetchall()
    tour_list_str = "\n".join([f"- {t[0]} (Điểm đến: {t[1]}, Thời lượng: {t[2]} ngày)" for t in tours])

    # 2. Lấy mã giảm giá còn hiệu lực
    cursor.execute("""
        SELECT magiamgia, mota 
        FROM khuyen_mai 
        WHERE danghoatdong = TRUE AND soluotdung > 0 
        LIMIT 3
    """)
    promos = cursor.fetchall()
    promo_list_str = "\n".join([f"- Mã {p[0]}: {p[1]}" for p in promos])

    cursor.close()
    conn.close()

    return f"""
    [DANH SÁCH TOUR ĐANG MỞ BÁN THỰC TẾ]:
    {tour_list_str if tour_list_str else "Đang cập nhật các tour mới."}

    [MÃ KHUYẾN MÃI ĐANG ÁP DỤNG]:
    {promo_list_str if promo_list_str else "Hiện chưa có mã voucher mới."}

    [CHÍNH SÁCH CÔNG TY VIETNAM TRAVEL]:
    - Hủy tour trước ngày khởi hành 3 ngày: hoàn lại 80% tiền vé.
    - Công ty hủy tour do thời tiết/sự cố: hoàn tiền 100% + tặng voucher 20% cho lần đặt sau.
    """


@app.route('/ai-chat', methods=['POST'])
def ai_chat():
    try:
        data = request.get_json() or {}
        user_message = data.get('message', '').strip()
        session_id = data.get('session_id', 'default_guest')
        makhachhang = data.get('makhachhang', None)  # Nếu đã đăng nhập

        if not user_message:
            return jsonify({
                'success': True,
                'reply':
                '👋 Dạ chào bạn! Em có thể giúp gì cho chuyến đi sắp tới ạ?'
            })

        conn = get_db()
        cursor = conn.cursor() if conn else None

        # 1. LẤY LỊCH SỬ 4 CÂU GẦN NHẤT ĐỂ AI "NHỚ" ĐƯỢC
        chat_history_str = ""
        if cursor:
            cursor.execute(
                """
                SELECT nguoi_gui, noi_dung 
                FROM lich_su_chat_ai 
                WHERE session_id = %s 
                ORDER BY thoi_gian DESC 
                LIMIT 4
            """,
                (session_id,),
            )
            old_chats = cursor.fetchall()
            # Đảo lại theo thứ tự thời gian cũ -> mới
            for sender, msg in reversed(old_chats):
                role = "Khách" if sender == "user" else "Trợ lý AI"
                chat_history_str += f"{role}: {msg}\n"

        # 2. LẤY DỮ LIỆU TOUR VÀ KHUYẾN MÃI TỪ DATABASE
        realtime_context = get_database_context()

        # 3. GHÉP PROMPT BAO GỒM CẢ LỊCH SỬ CŨ
        prompt = f"""
        Bạn là Trợ lý Ảo Du Lịch (Panda Assistant) của 'Vietnam Travel'.
        Tính cách: Thân thiện, chu đáo, xưng hô 'em' và gọi 'quý khách' hoặc 'bạn'.

        [DỮ LIỆU TOUR VÀ KHUYẾN MÃI THỰC TẾ]:
        {realtime_context}

        [LỊCH SỬ TRÒ CHUYỆN GẦN ĐÂY]:
        {chat_history_str if chat_history_str else "Chưa có lịch sử cũ."}

        HƯỚNG DẪN:
        - Đọc lịch sử trên để hiểu ngữ cảnh khách đang hỏi tiếp vấn đề gì.
        - Định dạng trả lời bằng HTML đơn giản (<b>, <br>, <i>), chèn emoji sinh động. Không dùng ```html.

        Khách vừa nhắn: "{user_message}"
        """

        # 4. GỌI GEMINI SINH CÂU TRẢ LỜI
        response = ai_model.generate_content(prompt)
        bot_reply = (
            response.text.replace('```html', '').replace('```', '').strip()
        )

        # 5. LƯU CẢ CÂU HỎI VÀ CÂU TRẢ LỜI VÀO DATABASE
        if conn and cursor:
            cursor.execute(
                """
                INSERT INTO lich_su_chat_ai (session_id, makhachhang, nguoi_gui, noi_dung)
                VALUES (%s, %s, %s, %s), (%s, %s, %s, %s)
            """,
                (
                    session_id,
                    makhachhang,
                    'user',
                    user_message,
                    session_id,
                    makhachhang,
                    'bot',
                    bot_reply,
                ),
            )
            conn.commit()
            cursor.close()
            conn.close()

        return jsonify({'success': True, 'reply': bot_reply})

    except Exception as e:
        print(f"Lỗi AI: {e}")
        return (
            jsonify({
                'success': False,
                'reply': 'Dạ hệ thống đang bận một chút, bạn thử lại sau nhé!',
                'error': str(e),
            }),
            500,
        )


# THÊM API ĐỂ KHI F5 TRANG HOẶC MỞ LẠI HỘP CHAT THÌ TỰ LOAD LẠI TIN NHẮN CŨ
@app.route('/ai-chat/history', methods=['GET'])
def get_chat_history():
    session_id = request.args.get('session_id', 'default_guest')
    conn = get_db()
    if not conn:
        return jsonify({'success': False, 'history': []})

    cursor = conn.cursor()
    cursor.execute(
        """
        SELECT nguoi_gui, noi_dung, to_char(thoi_gian, 'HH24:MI DD/MM') 
        FROM lich_su_chat_ai 
        WHERE session_id = %s 
        ORDER BY thoi_gian ASC 
        LIMIT 20
    """,
        (session_id,),
    )
    rows = cursor.fetchall()
    cursor.close()
    conn.close()

    history = [
        {'sender': r[0], 'message': r[1], 'time': r[2]} for r in rows
    ]
    return jsonify({'success': True, 'history': history})
if __name__ == '__main__':
    print("🚀 [Chatbot AI] Khởi chạy dịch vụ Gemini AI tại http://127.0.0.1:5001 ...")
    app.run(host='127.0.0.1', port=5001, debug=True)