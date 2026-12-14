<?php
/**
 * Kiểm tra file ảnh upload và trả về tên file an toàn để lưu.
 *
 * - Chỉ chấp nhận đuôi ảnh (jpg, jpeg, png, gif, webp, avif)
 * - Kiểm tra nội dung thật sự là ảnh (không chỉ dựa vào đuôi file)
 * - Tạo tên file ngẫu nhiên, không dùng tên gốc do người dùng gửi lên
 *
 * Trả về tên file mới (vd: 1766421418_a1b2c3d4e5f6.jpg) hoặc null nếu file không hợp lệ.
 */
if (!function_exists('safe_image_filename')) {
    function safe_image_filename($file)
    {
        if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return null;
        }
        if (!is_uploaded_file($file['tmp_name'])) {
            return null;
        }

        $allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif'];
        $ext = strtolower(pathinfo($file['name'] ?? '', PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExt, true)) {
            return null;
        }

        // Nội dung phải là ảnh thật
        $allowedMime = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/avif'];
        $mime = null;
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);
        }
        if ($mime === null || $mime === false) {
            $info = @getimagesize($file['tmp_name']);
            $mime = $info['mime'] ?? null;
        }
        if (!in_array($mime, $allowedMime, true)) {
            return null;
        }

        return time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
    }
}
