(function () {
    'use strict';

    const successMessages = {
        '1': 'Thao tác thành công.',
        created: 'Tạo mới thành công.',
        deleted: 'Đã xóa thành công.',
        updated: 'Cập nhật thành công.',
        status_updated: 'Cập nhật trạng thái thành công.',
        role_updated: 'Cập nhật vai trò thành công.',
        posted: 'Đăng bài thành công.',
        commented: 'Bình luận thành công.',
        ignored: 'Đã bỏ qua báo cáo.',
        refund_completed: 'Đã hoàn tiền thành công.',
        guide_report_reviewed: 'Đã cập nhật trạng thái báo cáo HDV.',
        report_saved: 'Đã lưu bản nháp báo cáo.',
        report_submitted: 'Đã gửi báo cáo hoàn thành tour cho quản trị viên.',
        request_rejected: 'Đã từ chối yêu cầu.',
        paid: 'Đã cập nhật trạng thái thanh toán.',
        assignment_updated: 'Cập nhật phân công thành công.',
        schedule_cancelled_refund_requested: 'Đã hủy lịch và gửi yêu cầu hoàn tiền.',
        success_refund_pending: 'Đã nhận yêu cầu hủy. Nhân viên sẽ xử lý hoàn tiền.',
        saved: 'Đã lưu thành công.'
    };

    const errorMessages = {
        csrf: 'Phiên làm việc đã hết hạn. Vui lòng tải lại trang và thử lại.',
        invalid: 'Thông tin chưa hợp lệ. Vui lòng kiểm tra lại.',
        not_found: 'Không tìm thấy dữ liệu cần xử lý.',
        unauthorized: 'Bạn không có quyền thực hiện thao tác này.',
        duplicate: 'Thông tin đã tồn tại.',
        invalid_role: 'Vai trò được chọn không hợp lệ.',
        invalid_status: 'Trạng thái được chọn không hợp lệ.',
        employee_not_found: 'Không tìm thấy nhân viên.',
        last_admin: 'Không thể thay đổi vai trò của quản trị viên cuối cùng.',
        last_active_admin: 'Phải có ít nhất một quản trị viên đang hoạt động.',
        role_update_failed: 'Không thể cập nhật vai trò.',
        status_update_failed: 'Không thể cập nhật trạng thái.',
        linked: 'Không thể xóa vì địa danh đang được tour sử dụng.',
        schedule_closed: 'Lịch khởi hành đã đóng.',
        invalid_guide: 'Hướng dẫn viên được chọn không hợp lệ.',
        schedule_not_found: 'Không tìm thấy lịch khởi hành.',
        schedule_not_reportable: 'Chỉ có thể báo cáo lịch đã hoàn thành và được phân công cho bạn.',
        invalid_report: 'Thông tin báo cáo chưa hợp lệ.',
        already_submitted: 'Báo cáo này đã được gửi và không thể chỉnh sửa.',
        report_save_failed: 'Không thể lưu báo cáo. Vui lòng thử lại.',
        failed: 'Thao tác thất bại. Vui lòng thử lại.',
        system: 'Có lỗi hệ thống. Vui lòng thử lại sau.',
        cannot_cancel: 'Không thể hủy yêu cầu này.',
        cannot_process_refund: 'Không thể xử lý hoàn tiền.',
        cannot_reject_request: 'Không thể từ chối yêu cầu này.',
        cannot_mark_paid: 'Không thể cập nhật thanh toán.',
        upload_failed: 'Tải tệp lên thất bại. Vui lòng thử lại.'
    };

    const failureSuccessCodes = new Set([
        'cannot_process_refund',
        'cannot_reject_request',
        'cannot_mark_paid'
    ]);

    function toast(icon, message) {
        if (!message) return;
        if (window.Swal) {
            Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3200,
                timerProgressBar: true
            }).fire({ icon: icon, title: message });
            return;
        }

        const notice = document.createElement('div');
        notice.className = 'app-toast-fallback';
        notice.setAttribute('role', 'status');
        notice.textContent = message;
        Object.assign(notice.style, {
            position: 'fixed',
            right: '20px',
            top: '20px',
            zIndex: '99999',
            padding: '12px 18px',
            borderRadius: '12px',
            color: '#fff',
            background: icon === 'success' ? '#0d9488' : '#dc2626',
            boxShadow: '0 8px 24px rgba(15, 23, 42, .2)'
        });
        document.body.appendChild(notice);
        window.setTimeout(function () { notice.remove(); }, 3200);
    }

    function getFeedback(url) {
        const params = new URL(url, window.location.href).searchParams;
        const error = params.get('error');
        const success = params.get('success');
        const warning = params.get('warning');
        const cancel = params.get('cancel');
        const payment = params.get('payment');
        const review = params.get('review');

        if (error) return { icon: 'error', message: errorMessages[error] || 'Thao tác chưa thành công. Vui lòng thử lại.' };
        if (failureSuccessCodes.has(success)) return { icon: 'error', message: errorMessages[success] || 'Thao tác chưa thành công.' };
        if (warning) {
            const warningText = warning === 'price_not_updated' ? 'Không cập nhật được giá theo lịch khởi hành.' : warning.replace(/_/g, ' ');
            return { icon: 'warning', message: (success ? (successMessages[success] || 'Thao tác thành công.') + ' ' : '') + warningText };
        }
        if (success) return { icon: 'success', message: successMessages[success] || 'Thao tác thành công.' };
        if (cancel) {
            const isSuccess = cancel.indexOf('success') === 0;
            return {
                icon: isSuccess ? 'success' : 'error',
                message: isSuccess ? (successMessages[cancel] || 'Đã tiếp nhận yêu cầu hủy.') : (errorMessages[cancel] || 'Không thể hủy tour.')
            };
        }
        if (payment) {
            return {
                icon: payment === 'success' ? 'success' : 'error',
                message: payment === 'success' ? 'Thanh toán thành công.' : 'Thanh toán chưa thành công.'
            };
        }
        if (review) {
            return {
                icon: review === 'saved' ? 'success' : 'error',
                message: review === 'saved' ? successMessages.saved : 'Không thể gửi đánh giá.'
            };
        }
        return null;
    }

    function cleanFeedbackUrl(url) {
        const cleanUrl = new URL(url, window.location.href);
        ['success', 'error', 'warning', 'cancel', 'payment', 'review'].forEach(function (key) {
            cleanUrl.searchParams.delete(key);
        });
        return cleanUrl.pathname + cleanUrl.search + cleanUrl.hash;
    }

    function showFeedback(url) {
        const feedback = getFeedback(url);
        if (!feedback) return;

        toast(feedback.icon, feedback.message);
        document.querySelectorAll('.alert-success, .alert-danger, .alert-warning, .modern-alert').forEach(function (element) {
            element.remove();
        });
        if (window.location.origin === new URL(url, window.location.href).origin) {
            window.history.replaceState(window.history.state, '', cleanFeedbackUrl(url));
        }
    }

    function showInitialFeedback() {
        showFeedback(window.location.href);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', showInitialFeedback, { once: true });
    } else {
        showInitialFeedback();
    }

    window.AppToast = {
        success: function (message) { toast('success', message); },
        error: function (message) { toast('error', message); },
        warning: function (message) { toast('warning', message); }
    };
})();