<?php
/**
 * CÁC HÀM BẢO MẬT DÙNG CHUNG
 * - e()                 : escape dữ liệu trước khi in ra HTML (chống XSS)
 * - sanitize_html()     : lọc HTML do người dùng soạn (CKEditor) chỉ giữ thẻ an toàn
 * - csrf_*()            : token chống giả mạo yêu cầu (CSRF)
 */

// ---------------------------------------------------------------------------
// 1. ESCAPE OUTPUT
// ---------------------------------------------------------------------------
if (!function_exists('e')) {
    function e($value)
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

// Escape để đặt bên trong chuỗi JavaScript '...' hoặc "..." (trong thẻ <script>)
if (!function_exists('js_str')) {
    function js_str($value)
    {
        $json = json_encode((string)($value ?? ''), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE);
        return substr($json, 1, -1);
    }
}

// ---------------------------------------------------------------------------
// 2. LỌC HTML NỘI DUNG BÀI VIẾT
// ---------------------------------------------------------------------------
if (!function_exists('sanitize_html')) {
    function sanitize_html($html)
    {
        $html = (string)$html;
        if (trim($html) === '') {
            return '';
        }

        // Thẻ được phép và thuộc tính được phép trên từng thẻ
        $allowed = [
            'p' => [], 'br' => [], 'hr' => [], 'div' => [], 'span' => [],
            'b' => [], 'strong' => [], 'i' => [], 'em' => [], 'u' => [], 's' => [], 'strike' => [],
            'sub' => [], 'sup' => [], 'small' => [], 'mark' => [],
            'h1' => [], 'h2' => [], 'h3' => [], 'h4' => [], 'h5' => [], 'h6' => [],
            'ul' => [], 'ol' => [], 'li' => [], 'blockquote' => [], 'pre' => [], 'code' => [],
            'table' => [], 'thead' => [], 'tbody' => [], 'tfoot' => [], 'tr' => [], 'th' => ['colspan', 'rowspan'], 'td' => ['colspan', 'rowspan'],
            'figure' => [], 'figcaption' => [],
            'a' => ['href', 'title', 'target', 'rel'],
            'img' => ['src', 'alt', 'title', 'width', 'height'],
        ];
        $globalAttrs = ['class', 'style'];

        $doc = new DOMDocument('1.0', 'UTF-8');
        $prev = libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="UTF-8"><div id="__root">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($prev);

        $root = $doc->getElementById('__root');
        if (!$root) {
            return e(strip_tags($html));
        }

        $clean = function (DOMNode $node) use (&$clean, $allowed, $globalAttrs, $doc) {
            // Duyệt ngược để có thể xóa/thay node an toàn
            for ($i = $node->childNodes->length - 1; $i >= 0; $i--) {
                $child = $node->childNodes->item($i);

                if ($child instanceof DOMComment || $child instanceof DOMProcessingInstruction) {
                    $node->removeChild($child);
                    continue;
                }
                if (!($child instanceof DOMElement)) {
                    continue; // text node
                }

                $tag = strtolower($child->tagName);

                // Thẻ nguy hiểm: xóa luôn cả nội dung
                if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'textarea', 'select', 'link', 'meta', 'base', 'svg', 'math', 'template', 'frame', 'frameset', 'applet'], true)) {
                    $node->removeChild($child);
                    continue;
                }

                $clean($child);

                // Thẻ không nằm trong danh sách: bỏ thẻ, giữ nội dung bên trong
                if (!array_key_exists($tag, $allowed)) {
                    while ($child->firstChild) {
                        $node->insertBefore($child->firstChild, $child);
                    }
                    $node->removeChild($child);
                    continue;
                }

                // Lọc thuộc tính
                $keep = array_merge($allowed[$tag], $globalAttrs);
                for ($j = $child->attributes->length - 1; $j >= 0; $j--) {
                    $attr = $child->attributes->item($j);
                    $name = strtolower($attr->name);
                    $value = trim($attr->value);

                    if (!in_array($name, $keep, true)) {
                        $child->removeAttribute($attr->name);
                        continue;
                    }
                    if ($name === 'href' || $name === 'src') {
                        // Chỉ cho phép http(s), mailto, đường dẫn tương đối và ảnh data: dạng raster
                        $v = strtolower(preg_replace('/[\x00-\x20\x7f]+/', '', html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                        $ok = true; // đường dẫn tương đối (không có scheme) luôn được phép
                        if (preg_match('#^[a-z][a-z0-9+.\-]*:#', $v)) {
                            $ok = preg_match('#^(https?|mailto):#', $v)
                                || ($name === 'src' && preg_match('#^data:image/(png|jpe?g|gif|webp);base64,#', $v));
                        }
                        if (!$ok) {
                            $child->removeAttribute($attr->name);
                        }
                    }
                    if ($name === 'style' && preg_match('/expression|javascript:|url\s*\(|@import|behavior/i', $value)) {
                        $child->removeAttribute($attr->name);
                    }
                }
                if ($tag === 'a' && $child->getAttribute('target') === '_blank') {
                    $child->setAttribute('rel', 'noopener noreferrer');
                }
            }
        };
        $clean($root);

        $out = '';
        foreach ($root->childNodes as $c) {
            $out .= $doc->saveHTML($c);
        }
        return $out;
    }
}

// ---------------------------------------------------------------------------
// 3. CSRF
// ---------------------------------------------------------------------------
if (!function_exists('csrf_token')) {
    function csrf_token()
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    function csrf_field()
    {
        return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
    }

    // Các route dạng GET (link) nhưng làm thay đổi dữ liệu -> bắt buộc có token
    function csrf_protected_get_routes()
    {
        return [
            'logout', 'admin-logout', 'admin-notification-mark-read',
            'admin-blog-approve', 'admin-blog-reject', 'admin-blog-delete',
            'admin-book-delete', 'admin-category-delete', 'admin-author-delete',
            'admin-user-toggle', 'admin-banner-delete', 'admin-content-promotion-delete',
            'address-set-default', 'address-delete',
        ];
    }

    function csrf_request_token()
    {
        return $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_GET['csrf_token'] ?? '';
    }

    function csrf_is_valid()
    {
        $sent = csrf_request_token();
        return is_string($sent) && $sent !== '' && !empty($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $sent);
    }

    /**
     * Gọi ở index.php trước khi định tuyến.
     * - Mọi request POST phải có token (form field csrf_token hoặc header X-CSRF-Token)
     * - Các route GET thay đổi dữ liệu phải có token trên URL
     */
    function csrf_guard($page)
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $needsCheck = ($method === 'POST') || in_array($page, csrf_protected_get_routes(), true);
        if (!$needsCheck || csrf_is_valid()) {
            return;
        }

        http_response_code(403);
        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
            || !empty($_SERVER['HTTP_X_CSRF_TOKEN'])
            || stripos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false;
        if ($isAjax) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['status' => 'error', 'success' => false, 'message' => 'Phiên làm việc đã hết hạn, vui lòng tải lại trang.']);
        } else {
            header('Content-Type: text/html; charset=utf-8');
            echo '<!DOCTYPE html><meta charset="utf-8"><title>403</title>'
                . '<p style="font-family:sans-serif">Yêu cầu không hợp lệ hoặc phiên làm việc đã hết hạn. '
                . '<a href="javascript:history.back()">Quay lại</a> và tải lại trang rồi thử lần nữa.</p>';
        }
        exit;
    }

    /**
     * Bộ lọc output (ob_start) tự động:
     * - Thêm <input csrf_token> vào mọi <form method="post">
     * - Thêm csrf_token vào các link GET thay đổi dữ liệu
     * - Thêm <meta> + script gắn header X-CSRF-Token cho fetch/XMLHttpRequest/jQuery
     */
    function csrf_inject_output($html)
    {
        if (stripos($html, '<form') === false && stripos($html, 'index.php?page=') === false && stripos($html, '<head') === false) {
            return $html;
        }
        $token = csrf_token();

        // 1. Form POST
        $html = preg_replace_callback('#<form\b[^>]*>#i', function ($m) {
            if (!preg_match('#\bmethod\s*=\s*["\']?post#i', $m[0])) {
                return $m[0];
            }
            return $m[0] . csrf_field();
        }, $html);

        // 2. Link GET thay đổi dữ liệu
        $routes = implode('|', array_map('preg_quote', csrf_protected_get_routes()));
        // Chỉ sửa trong thuộc tính href="..." của HTML; URL trong JavaScript đã được gắn header ở bước 3
        $html = preg_replace_callback('#(\bhref\s*=\s*["\'](?:\./|/)?index\.php\?page=(?:' . $routes . '))(?=["\'&])#i', function ($m) use ($token) {
            return $m[1] . '&amp;csrf_token=' . $token;
        }, $html);

        // 3. AJAX
        if (preg_match('#<head\b[^>]*>#i', $html)) {
            $script = '<meta name="csrf-token" content="' . $token . '">'
                . '<script>(function(){var t=' . json_encode($token) . ';'
                . 'function same(u){try{return new URL(u,location.href).origin===location.origin}catch(e){return true}}'
                . 'if(window.fetch){var f=window.fetch;window.fetch=function(i,o){o=o||{};var u=(typeof i==="string"||i instanceof URL)?String(i):(i&&i.url);'
                . 'if(same(u)){var h=new Headers(o.headers||(i instanceof Request?i.headers:undefined));h.set("X-CSRF-Token",t);o.headers=h;}return f.call(this,i,o)}}'
                . 'var op=XMLHttpRequest.prototype.open,sd=XMLHttpRequest.prototype.send;'
                . 'XMLHttpRequest.prototype.open=function(m,u){this.__same=same(u);return op.apply(this,arguments)};'
                . 'XMLHttpRequest.prototype.send=function(){if(this.__same){try{this.setRequestHeader("X-CSRF-Token",t)}catch(e){}}return sd.apply(this,arguments)};'
                . 'document.addEventListener("submit",function(ev){var fm=ev.target;if(fm&&fm.method&&fm.method.toLowerCase()==="post"&&!fm.querySelector("input[name=csrf_token]")){var x=document.createElement("input");x.type="hidden";x.name="csrf_token";x.value=t;fm.appendChild(x)}},true);'
                . '})();</script>';
            $html = preg_replace('#<head\b[^>]*>#i', '$0' . $script, $html, 1);
        }

        return $html;
    }
}
