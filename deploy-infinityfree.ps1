# Tải website lên hosting InfinityFree qua FTP.
# Cách chạy (PowerShell, trong thư mục dự án):  powershell -ExecutionPolicy Bypass -File .\deploy-infinityfree.ps1
# Script hỏi thông tin FTP / MySQL; mật khẩu chỉ nằm trên máy bạn, không lưu vào mã nguồn.

param([switch]$DryRun)  # -DryRun: chỉ kiểm tra danh sách file, không tải lên

$ErrorActionPreference = 'Stop'
[Console]::OutputEncoding = [System.Text.Encoding]::UTF8
$root = $PSScriptRoot

Write-Host ''
Write-Host '=== TẢI WEBSITE LÊN INFINITYFREE ===' -ForegroundColor Green
Write-Host 'Lấy thông tin trong trang quản lý tài khoản hosting (Account -> FTP Details và MySQL Databases).'
Write-Host ''

if ($DryRun) {
    $ftpHost = 'ftpupload.net'; $ftpUser = 'if0_test'; $ftpPass = 'p"a\s''x'
    $dbHost = 'sql.test'; $dbName = 'if0_test_db'; $dbUser = 'if0_test'; $dbPass = $ftpPass
} else {
$ftpHost = Read-Host 'FTP Hostname (Enter = ftpupload.net)'
if (-not $ftpHost) { $ftpHost = 'ftpupload.net' }
$ftpUser = (Read-Host 'FTP Username (dạng if0_12345678)').Trim()
$secure  = Read-Host 'FTP Password (mật khẩu tài khoản hosting, gõ sẽ không hiện)' -AsSecureString
$ftpPass = [Runtime.InteropServices.Marshal]::PtrToStringAuto([Runtime.InteropServices.Marshal]::SecureStringToBSTR($secure))

$dbHost = (Read-Host 'MySQL Hostname (dạng sql123.infinityfree.com)').Trim()
$dbName = (Read-Host 'MySQL Database Name (dạng if0_12345678_bookstore)').Trim()
$dbUser = Read-Host "MySQL Username (Enter = $ftpUser)"
if (-not $dbUser) { $dbUser = $ftpUser }
Write-Host 'MySQL Password: trên InfinityFree thường trùng mật khẩu FTP.'
$same = Read-Host 'Dùng luôn mật khẩu FTP cho MySQL? (Y/n)'
if ($same -match '^[nN]') {
    $s2 = Read-Host 'MySQL Password' -AsSecureString
    $dbPass = [Runtime.InteropServices.Marshal]::PtrToStringAuto([Runtime.InteropServices.Marshal]::SecureStringToBSTR($s2))
} else { $dbPass = $ftpPass }
}

if (-not $ftpUser -or -not $dbHost -or -not $dbName) { throw 'Thiếu thông tin, chạy lại script.' }

# --- Tạo file cấu hình DB cho hosting (chỉ tải lên server, không lưu trong dự án) ---
function PhpStr($v) { "'" + ($v -replace '\\', '\\' -replace "'", "\'") + "'" }
$tmpDir = Join-Path ([IO.Path]::GetTempPath()) ('nhasach_deploy_' + [guid]::NewGuid().ToString('N'))
New-Item -ItemType Directory -Path $tmpDir | Out-Null
$dbLocal = Join-Path $tmpDir 'database.local.php'
$php = "<?php`nreturn [`n    'host'     => $(PhpStr $dbHost),`n    'db_name'  => $(PhpStr $dbName),`n    'username' => $(PhpStr $dbUser),`n    'password' => $(PhpStr $dbPass),`n];`n"
[IO.File]::WriteAllText($dbLocal, $php, (New-Object System.Text.UTF8Encoding($false)))

# --- Danh sách file cần tải ---
$skipPrefixes = @('.git/', '.claude/', 'database/', 'public/uploads/users/', 'public/uploads/avatars/', 'public/uploads/payments/')
$skipFiles = @('.gitignore', 'README.md', 'deploy-infinityfree.ps1', 'bookstore_db.sql', 'run.run', 'app/config/database.local.php')
$files = Get-ChildItem -Path $root -Recurse -File -Force | ForEach-Object {
    $rel = $_.FullName.Substring($root.Length).TrimStart('\', '/') -replace '\\', '/'
    $skip = $skipFiles -contains $rel
    foreach ($p in $skipPrefixes) { if ($rel.StartsWith($p)) { $skip = $true } }
    if ($rel -like 'vendor/*/.git/*') { $skip = $true }
    if (-not $skip) { [pscustomobject]@{ Rel = $rel; Full = $_.FullName } }
}
# Giữ lại các thư mục upload trống trên server
$files += Get-ChildItem -Path (Join-Path $root 'public/uploads') -Recurse -Force -Filter '.gitkeep' | ForEach-Object {
    [pscustomobject]@{ Rel = ($_.FullName.Substring($root.Length).TrimStart('\', '/') -replace '\\', '/'); Full = $_.FullName }
} | Where-Object { $_.Rel -match 'uploads/(users|avatars|payments)/' }
$files += [pscustomobject]@{ Rel = 'app/config/database.local.php'; Full = $dbLocal }

if (-not (Test-Path (Join-Path $root 'app/config/mail.php'))) {
    Write-Host 'Lưu ý: chưa có app/config/mail.php nên web trên hosting sẽ không gửi email (vẫn chạy bình thường).' -ForegroundColor Yellow
}

# --- Tạo file cấu hình cho curl: một kết nối, tải lần lượt tất cả file vào htdocs ---
function UrlPath($rel) { ($rel -split '/' | ForEach-Object { [Uri]::EscapeDataString($_) }) -join '/' }
function CfgStr($v) { '"' + ($v -replace '\\', '\\' -replace '"', '\"') + '"' }
$cfg = New-Object System.Text.StringBuilder
[void]$cfg.AppendLine('user = ' + (CfgStr ($ftpUser + ':' + $ftpPass)))
[void]$cfg.AppendLine('ftp-create-dirs')
[void]$cfg.AppendLine('retry = 3')
$n = 0
foreach ($f in $files) {
    # curl.exe của Windows không mở được đường dẫn có dấu tiếng Việt:
    # file thường -> dùng đường dẫn tương đối (curl chạy trong thư mục dự án);
    # file có tên tiếng Việt -> chép tạm sang tên không dấu (tên trên server vẫn giữ nguyên).
    if ($f.Full.StartsWith($root)) { $src = $f.Rel } else { $src = $f.Full }
    if ($src -match '[^\x20-\x7E]') {
        $n++
        $src = Join-Path $tmpDir ("u$n" + [IO.Path]::GetExtension($f.Full))
        Copy-Item -LiteralPath $f.Full -Destination $src
    }
    [void]$cfg.AppendLine('upload-file = ' + (CfgStr $src))
    [void]$cfg.AppendLine('url = ' + (CfgStr ("ftp://$ftpHost/htdocs/" + (UrlPath $f.Rel))))
}
$cfgFile = Join-Path $tmpDir 'curl.cfg'
[IO.File]::WriteAllText($cfgFile, $cfg.ToString(), (New-Object System.Text.UTF8Encoding($false)))

Write-Host ''
Write-Host ("Đang tải {0} file lên {1}/htdocs ... (có thể mất 5-15 phút)" -f $files.Count, $ftpHost) -ForegroundColor Cyan
Push-Location -LiteralPath $root
if ($DryRun) {
    $lines = Get-Content -LiteralPath $cfgFile -Encoding UTF8
    $srcs = $lines | Where-Object { $_ -like 'upload-file = *' } | ForEach-Object { $_.Substring(14).Trim('"') -replace '\\\\', '\' }
    $bad = @($srcs | Where-Object { -not (Test-Path -LiteralPath $_) })
    $nonAscii = @($lines | Where-Object { $_ -match '[^\x20-\x7E]' }).Count
    Write-Host ("DRYRUN: {0} file, {1} file khong doc duoc, {2} dong khong phai ASCII" -f $files.Count, $bad.Count, $nonAscii)
    Write-Host ('Dong dau: ' + $lines[0])
    $lines | Where-Object { $_ -like 'url = *uploads/authors/*%*' } | Select-Object -First 1 | ForEach-Object { Write-Host $_ }
    Write-Host (Get-Content -LiteralPath $dbLocal -Raw)
    $bad | Select-Object -First 3 | ForEach-Object { Write-Host "BAD $_" }
    Pop-Location; Remove-Item -Recurse -Force $tmpDir; return
}
try {
    & curl.exe --config $cfgFile --silent --show-error --write-out '%{http_code} %{url_effective}\n' |
        ForEach-Object -Begin { $i = 0 } -Process {
            $i++
            if ($_ -notmatch '^2\d\d ') { Write-Host "  LỖI: $_" -ForegroundColor Red }
            elseif ($i % 25 -eq 0) { Write-Host ("  đã tải {0}/{1}" -f $i, $files.Count) }
        }
    $code = $LASTEXITCODE
} finally {
    Pop-Location
    Remove-Item -Recurse -Force $tmpDir   # xóa file tạm chứa mật khẩu
}

if ($code -eq 0) {
    Write-Host ''
    Write-Host 'HOÀN TẤT! Bước tiếp theo: import database/bookstore_db.sql bằng phpMyAdmin của hosting.' -ForegroundColor Green
} else {
    Write-Host "Có lỗi khi tải (mã $code). Kiểm tra lại tên đăng nhập / mật khẩu FTP rồi chạy lại." -ForegroundColor Red
}
