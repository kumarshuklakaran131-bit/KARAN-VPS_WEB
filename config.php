<?php
// Production me PHP warnings user ko na dikhein (headers/session issues se bachne ke liye)
ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

// Database Configuration
define('DB_FILE', getenv('DB_FILE') ?: __DIR__ . '/database.db');

// Security Configuration
define('UPLOAD_MAX_SIZE', 1 * 1024 * 1024); // 1MB
define('BOTS_DIR', getenv('BOTS_DIR') ?: dirname(__DIR__) . '/fileshare_bots');
define('SESSION_TIMEOUT', 3600 * 24 * 7); // 7 days

// ---------- Rainbow theme (inline, koi alag CSS file ki zarurat nahi) ----------
// Har page me <link rel="stylesheet" href="assets/theme.css"> ki jagah ye CSS apne aap daal deta hai
ob_start(function ($html) {
    return str_replace(
        '<link rel="stylesheet" href="assets/theme.css">',
        '<style>' . themeCss() . '</style>',
        $html
    );
});

function themeCss() {
    return <<<'CSS'
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap');

:root {
    --c1: #ff006e;
    --c2: #ff8500;
    --c3: #ffd60a;
    --c4: #06d6a0;
    --c5: #118ab2;
    --c6: #8338ec;
    --rainbow: linear-gradient(90deg, var(--c1), var(--c2), var(--c3), var(--c4), var(--c5), var(--c6));
    --ink: #1d1b3a;
    --muted: #6b6a86;
    --panel: rgba(255, 255, 255, 0.94);
    --radius: 18px;
    --shadow: 0 12px 32px rgba(70, 20, 130, 0.16);
}

* { margin: 0; padding: 0; box-sizing: border-box; }
html { -webkit-text-size-adjust: 100%; }
body {
    font-family: 'Poppins', system-ui, -apple-system, 'Segoe UI', sans-serif;
    color: var(--ink);
    min-height: 100vh;
    overflow-x: hidden;
    background: linear-gradient(120deg, #ffe3f1, #fff3d6, #dff9f0, #dcefff, #eadfff, #ffe3f1);
    background-size: 400% 400%;
    animation: bgShift 22s ease infinite;
}
@keyframes bgShift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}
@keyframes navShift {
    0% { background-position: 0% 50%; }
    100% { background-position: 300% 50%; }
}
@keyframes popIn {
    from { opacity: 0; transform: translateY(12px); }
    to { opacity: 1; transform: translateY(0); }
}

a { color: var(--c6); font-weight: 600; text-decoration: none; }
a:hover { text-decoration: underline; }
img, video { max-width: 100%; }

/* ---------- Navbar ---------- */
.navbar {
    position: sticky;
    top: 0;
    z-index: 50;
    background: linear-gradient(90deg, var(--c1), var(--c2), var(--c3), var(--c4), var(--c5), var(--c6), var(--c1));
    background-size: 300% 100%;
    animation: navShift 14s linear infinite;
    color: #fff;
    padding: 14px 18px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    box-shadow: 0 8px 26px rgba(0, 0, 0, 0.18);
}
.navbar h1 {
    font-size: clamp(18px, 4.5vw, 24px);
    font-weight: 800;
    text-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
    letter-spacing: 0.3px;
}
.navbar a,
.navbar .logout-btn {
    color: #fff;
    text-decoration: none;
    background: rgba(255, 255, 255, 0.25);
    border: 1px solid rgba(255, 255, 255, 0.5);
    padding: 7px 14px;
    border-radius: 999px;
    font-size: 14px;
    font-weight: 700;
    margin-left: 6px;
    display: inline-block;
    transition: background 0.2s, transform 0.15s;
}
.navbar a:hover { background: rgba(255, 255, 255, 0.4); transform: translateY(-1px); text-decoration: none; }
.user-info { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.username,
.navbar > div > span {
    background: rgba(255, 255, 255, 0.28);
    padding: 7px 14px;
    border-radius: 999px;
    font-weight: 600;
    font-size: 14px;
}

/* ---------- Layout ---------- */
.container { max-width: 1200px; margin: 0 auto; padding: 22px 16px 44px; animation: popIn 0.5s ease both; }

.card,
.form-container,
.upload-section,
.tool-card,
.stat-card,
.stat,
.share-info,
.share-form,
.files-list,
.websites-list,
.table-wrap,
.empty-state,
.tools-section,
.tab-content {
    background: var(--panel);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    border: 1px solid rgba(255, 255, 255, 0.7);
    padding: 22px;
    backdrop-filter: blur(8px);
}
.card { margin-bottom: 20px; }
.card h2, .card h3 { font-size: 18px; margin-bottom: 12px; }
.form-container { max-width: 460px; margin: 36px auto; }

.header { text-align: center; margin: 24px 0 18px; }
.header h1 {
    font-size: clamp(26px, 6vw, 36px);
    font-weight: 800;
    background: var(--rainbow);
    background-size: 300% 100%;
    animation: navShift 10s linear infinite;
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}
.header p { color: var(--muted); margin-top: 6px; }

.section-title {
    font-size: 20px;
    font-weight: 800;
    margin: 26px 0 12px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.rainbow-text {
    background: var(--rainbow);
    background-size: 300% 100%;
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    animation: navShift 10s linear infinite;
}

.footer-links { text-align: center; margin-top: 18px; font-size: 14px; }
.footer-links a { margin: 0 6px; }
.muted, small { color: var(--muted); }

/* ---------- Stats ---------- */
.stats-grid,
.stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 14px;
    margin-bottom: 20px;
}
.stat-card,
.stat { text-align: center; padding: 18px 14px; }
.stat-card .icon { font-size: 28px; }
.stat-card .value,
.stat .value {
    font-size: clamp(20px, 4vw, 26px);
    font-weight: 800;
    background: linear-gradient(90deg, var(--c1), var(--c6));
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}
.stat-card .label,
.stat .label { font-size: 13px; color: var(--muted); margin-top: 4px; font-weight: 600; }
.stat-card:nth-child(4n+2) .value { background: linear-gradient(90deg, var(--c2), var(--c3)); -webkit-background-clip: text; background-clip: text; }
.stat-card:nth-child(4n+3) .value { background: linear-gradient(90deg, var(--c4), var(--c5)); -webkit-background-clip: text; background-clip: text; }
.stat-card:nth-child(4n+4) .value { background: linear-gradient(90deg, var(--c5), var(--c6)); -webkit-background-clip: text; background-clip: text; }
.stat-card.highlight,
.stat-card.highlight .value,
.stat-card.highlight .label {
    background: none;
    color: #fff;
    -webkit-text-fill-color: #fff;
}
.stat-card.highlight { background: linear-gradient(135deg, var(--c1), var(--c2), var(--c6)); }

/* ---------- Buttons ---------- */
button,
.btn,
.btn-small,
input[type="submit"] {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    border: none;
    cursor: pointer;
    color: #fff;
    font-family: inherit;
    font-weight: 700;
    font-size: 15px;
    padding: 12px 20px;
    border-radius: 999px;
    background: linear-gradient(90deg, var(--c1), var(--c2), var(--c6));
    background-size: 200% 100%;
    box-shadow: 0 6px 16px rgba(131, 56, 236, 0.28);
    transition: transform 0.15s, box-shadow 0.2s, background-position 0.4s;
    text-decoration: none;
}
button:hover,
.btn:hover,
.btn-small:hover,
input[type="submit"]:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 22px rgba(131, 56, 236, 0.38);
    background-position: 100% 0;
    text-decoration: none;
}
button:active, .btn:active, .btn-small:active { transform: translateY(0) scale(0.98); }
.btn-small { padding: 7px 13px; font-size: 13px; }
.btn-blue { background: linear-gradient(90deg, var(--c5), var(--c6)); }
.btn-green { background: linear-gradient(90deg, #06d6a0, #118ab2); }
.btn-orange { background: linear-gradient(90deg, var(--c2), var(--c3)); color: #3a2300; }
.btn-danger,
.btn-red { background: linear-gradient(90deg, #ff3b3b, var(--c1)); }
.btn-gray { background: linear-gradient(90deg, #9b9ab5, #6b6a86); }
.btn-full, button.full { width: 100%; }
.btn-row { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
form { display: inline; }
form.block { display: block; }

/* ---------- Forms ---------- */
label { display: block; font-weight: 600; margin-bottom: 6px; font-size: 14px; }
.form-group { margin-bottom: 16px; }
input[type="text"],
input[type="email"],
input[type="password"],
input[type="url"],
input[type="number"],
input:not([type]),
select,
textarea {
    width: 100%;
    padding: 12px 14px;
    border: 2px solid #e6e1ff;
    border-radius: 12px;
    font: inherit;
    color: var(--ink);
    background: #fff;
    transition: border-color 0.2s, box-shadow 0.2s;
}
textarea { min-height: 90px; resize: vertical; font-family: ui-monospace, Menlo, Consolas, monospace; font-size: 13.5px; }
input:focus,
select:focus,
textarea:focus {
    outline: none;
    border-color: var(--c6);
    box-shadow: 0 0 0 4px rgba(131, 56, 236, 0.16);
}
input[type="file"] {
    width: 100%;
    padding: 14px;
    background: #faf8ff;
    border: 2px dashed #c9b8ff;
    border-radius: 12px;
    font: inherit;
}
input[type="radio"], input[type="checkbox"] { accent-color: var(--c6); }

/* ---------- Alerts & badges ---------- */
.alert, .msg {
    padding: 14px 16px;
    border-radius: 12px;
    margin-bottom: 16px;
    font-weight: 600;
    animation: popIn 0.4s ease both;
}
.alert-success, .msg-success { background: #e6fbf3; color: #0b7a55; border-left: 5px solid var(--c4); }
.alert-error, .msg-error { background: #ffecf2; color: #b0124f; border-left: 5px solid var(--c1); }

.badge {
    display: inline-block;
    padding: 4px 11px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
}
.badge-admin { background: linear-gradient(90deg, var(--c1), var(--c6)); color: #fff; }
.badge-user { background: #eee; color: #555; }
.badge-running { background: #d9fbea; color: #0b7a55; }
.badge-stopped { background: #eceef4; color: #5a5b70; }
.badge-failed { background: #ffe0ea; color: #b0124f; }

/* ---------- Tabs ---------- */
.tabs, .filters { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 16px; }
.tab, .filter-tab {
    padding: 10px 16px;
    border-radius: 999px;
    background: #fff;
    border: 2px solid #e6e1ff;
    cursor: pointer;
    font-weight: 700;
    color: var(--ink);
    font-family: inherit;
}
.tab.active, .filter-tab.active {
    background: linear-gradient(90deg, var(--c1), var(--c6));
    color: #fff;
    border-color: transparent;
}

/* ---------- Tables ---------- */
.table-wrap { overflow-x: auto; padding: 0; }
.table-wrap table { min-width: 680px; }
table { width: 100%; border-collapse: separate; border-spacing: 0; font-size: 14px; }
th, td { text-align: left; padding: 12px 10px; border-bottom: 1px solid #efeaff; white-space: nowrap; }
th {
    background: linear-gradient(90deg, rgba(255, 0, 110, 0.12), rgba(131, 56, 236, 0.12));
    color: var(--ink);
    font-weight: 700;
}
tbody tr:hover td { background: #faf7ff; }

/* ---------- File / website lists ---------- */
.file-item, .website-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    padding: 14px;
    border-radius: 14px;
    background: #fff;
    border: 1px solid #efeaff;
    margin-bottom: 10px;
    transition: box-shadow 0.2s, transform 0.2s;
}
.file-item:hover, .website-item:hover { box-shadow: 0 10px 22px rgba(131, 56, 236, 0.14); transform: translateY(-1px); }
.file-info, .website-info { min-width: 0; flex: 1; }
.file-actions, .website-actions { display: flex; gap: 8px; flex-wrap: wrap; }

.images-grid, .tools-grid {
    display: grid;
    gap: 14px;
}
.images-grid { grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); }
.tools-grid { grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); }
.tool-card { text-align: center; padding: 22px 14px; transition: transform 0.2s, box-shadow 0.2s; }
.tool-card:hover { transform: translateY(-5px) rotate(-0.6deg); box-shadow: 0 18px 36px rgba(131, 56, 236, 0.22); }
.tool-icon { font-size: 36px; margin-bottom: 8px; }
.image-preview { width: 100%; height: 140px; object-fit: cover; border-radius: 12px; }
.image-name { font-weight: 700; margin-top: 8px; word-break: break-all; }
.image-meta, .image-info { font-size: 12px; color: var(--muted); }

.link-box {
    background: #f6f3ff;
    border: 2px dashed var(--c6);
    border-radius: 12px;
    padding: 12px;
    word-break: break-all;
    font-family: ui-monospace, Menlo, Consolas, monospace;
    font-size: 13px;
}

.empty-state { text-align: center; padding: 40px 16px; color: var(--muted); }
.empty-state .icon, .empty-state .tool-icon { font-size: 48px; }

.progress-info { display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 6px; font-weight: 600; }
.progress-bar-bg { height: 12px; background: #eee; border-radius: 999px; overflow: hidden; }
.progress-bar { height: 100%; background: var(--rainbow); background-size: 300% 100%; animation: navShift 3s linear infinite; border-radius: 999px; }

/* ---------- Bots ---------- */
.bot-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 16px; }
.bot-card { margin-bottom: 0; animation: popIn 0.4s ease both; }
.bot-head { display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 8px; }
.bot-head h3 { font-size: 18px; word-break: break-word; }
.bot-meta { font-size: 13px; color: var(--muted); line-height: 1.7; margin-bottom: 12px; word-break: break-word; }
.bot-meta code, code {
    background: #f3efff;
    padding: 2px 7px;
    border-radius: 6px;
    font-size: 12.5px;
    color: var(--c6);
    word-break: break-all;
}
details.env-box { margin-top: 14px; }
details.env-box summary { cursor: pointer; font-weight: 700; color: var(--c6); }
details.env-box form { display: block; margin-top: 10px; }
.log-box {
    background: #1d1b3a;
    color: #b8ffd9;
    border-radius: 14px;
    padding: 14px;
    max-height: 62vh;
    overflow: auto;
    font-size: 12.5px;
    line-height: 1.55;
    white-space: pre-wrap;
    word-break: break-word;
    font-family: ui-monospace, Menlo, Consolas, monospace;
}
.steps { counter-reset: step; display: grid; gap: 10px; }
.step { display: flex; gap: 12px; align-items: flex-start; font-size: 14px; }
.step::before {
    counter-increment: step;
    content: counter(step);
    min-width: 28px; height: 28px;
    border-radius: 50%;
    background: var(--rainbow);
    background-size: 300% 100%;
    color: #fff; font-weight: 800;
    display: flex; align-items: center; justify-content: center;
    font-size: 13px;
}
.hint { font-size: 12.5px; color: var(--muted); margin-top: 4px; }

/* ---------- Responsive ---------- */
@media (max-width: 640px) {
    .navbar { padding: 12px; }
    .navbar a, .navbar .logout-btn { margin-left: 0; }
    .container { padding: 16px 12px 36px; }
    .card, .form-container, .upload-section, .stat-card, .stat, .share-info, .share-form, .files-list, .websites-list, .tool-card, .empty-state { padding: 16px; }
    .section-title { font-size: 18px; }
    .file-item, .website-item { flex-direction: column; align-items: stretch; }
    .file-actions, .website-actions { justify-content: flex-start; }
}

CSS;
}

// Shared connection: ek hi request me ek hi SQLite connection
function getDB() {
    static $db = null;
    if ($db === null) {
        $db = new SQLite3(DB_FILE, SQLITE3_OPEN_READWRITE | SQLITE3_OPEN_CREATE);
        $db->busyTimeout(10000);              // lock aane par 10 sec wait karega, turant error nahi
        $db->exec('PRAGMA journal_mode = WAL'); // read/write ek saath chal sakte hain
        $db->exec('PRAGMA synchronous = NORMAL');
    }
    return $db;
}

// Initialize Database (tables banata hai)
function initDatabase() {
    $db = getDB();

    $db->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT UNIQUE NOT NULL,
        email TEXT UNIQUE NOT NULL,
        password TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        last_login DATETIME,
        is_admin INTEGER DEFAULT 0
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS files (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        file_type TEXT NOT NULL,
        original_name TEXT NOT NULL,
        stored_name TEXT NOT NULL,
        file_size INTEGER NOT NULL,
        download_link TEXT NOT NULL,
        downloads INTEGER DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS remember_tokens (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        token TEXT UNIQUE NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        expires_at DATETIME NOT NULL,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS image_shares (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        file_id INTEGER NOT NULL,
        shared_with_user_id INTEGER NOT NULL,
        shared_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (file_id) REFERENCES files(id),
        FOREIGN KEY (shared_with_user_id) REFERENCES users(id)
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS websites (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        site_name TEXT NOT NULL,
        site_url TEXT NOT NULL,
        views INTEGER DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )");

    return $db;
}

// Start session with security
function startSecureSession() {
    if (session_status() === PHP_SESSION_NONE) {
        // Sessions ko persistent disk par rakho, taaki server restart ke baad bhi login bana rahe
        $session_dir = getenv('SESSION_DIR') ?: '/data/sessions';
        if (!is_dir($session_dir)) {
            @mkdir($session_dir, 0700, true);
        }
        if (is_dir($session_dir) && is_writable($session_dir)) {
            session_save_path($session_dir);
        }

        ini_set('session.use_only_cookies', 1);
        ini_set('session.gc_maxlifetime', (string)SESSION_TIMEOUT);
        session_set_cookie_params([
            'lifetime' => SESSION_TIMEOUT,   // browser me 7 din tak cookie rahegi
            'path'     => '/',
            'httponly' => true,
            'secure'   => false,             // HTTPS (Render par) chalu hai, isliye ye 'true' bhi kar sakte ho
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

// Check if user is logged in
function isLoggedIn() {
    startSecureSession();
    return isset($_SESSION['user_id']) && isset($_SESSION['username']);
}

// Get current user ID
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

// Get current username
function getCurrentUsername() {
    return $_SESSION['username'] ?? null;
}

// Redirect to login if not authenticated
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

// Format file size
function formatFileSize($bytes) {
    if ($bytes == 0) return '0 B';
    $units = ['B', 'KB', 'MB', 'GB'];
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    $bytes /= pow(1024, $pow);
    return round($bytes, 2) . ' ' . $units[$pow];
}

// Generate random string
function generateRandomString($length = 16) {
    return bin2hex(random_bytes($length / 2));
}

// Clean filename
function cleanFilename($filename) {
    return preg_replace('/[^a-zA-Z0-9._-]/', '_', $filename);
}

// Get base URL
function getBaseUrl() {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $path = dirname($_SERVER['PHP_SELF']);
    return rtrim($protocol . '://' . $host . $path, '/');
}

// Generate remember me token
function generateRememberToken($user_id, $days = 7) {
    $db = getDB();
    $token = bin2hex(random_bytes(32));
    $expires_at = date('Y-m-d H:i:s', time() + ($days * 24 * 3600));

    $stmt = $db->prepare('INSERT INTO remember_tokens (user_id, token, expires_at) VALUES (:user_id, :token, :expires_at)');
    $stmt->bindValue(':user_id', $user_id, SQLITE3_INTEGER);
    $stmt->bindValue(':token', $token, SQLITE3_TEXT);
    $stmt->bindValue(':expires_at', $expires_at, SQLITE3_TEXT);
    $stmt->execute();

    return $token;
}

// Verify remember me token
function verifyRememberToken($token) {
    $db = getDB();
    $stmt = $db->prepare('SELECT user_id FROM remember_tokens WHERE token = :token AND expires_at > CURRENT_TIMESTAMP');
    $stmt->bindValue(':token', $token, SQLITE3_TEXT);
    $row = $stmt->execute()->fetchArray(SQLITE3_ASSOC);

    return $row ? $row['user_id'] : null;
}

// Clean expired tokens
function cleanExpiredTokens() {
    getDB()->exec('DELETE FROM remember_tokens WHERE expires_at < CURRENT_TIMESTAMP');
}

// Rename file
function renameFile($file_id, $user_id, $new_name) {
    if (empty($new_name)) {
        return false;
    }

    $db = getDB();
    $stmt = $db->prepare('UPDATE files SET original_name = :new_name WHERE id = :id AND user_id = :user_id');
    $stmt->bindValue(':new_name', $new_name, SQLITE3_TEXT);
    $stmt->bindValue(':id', $file_id, SQLITE3_INTEGER);
    $stmt->bindValue(':user_id', $user_id, SQLITE3_INTEGER);
    return $stmt->execute();
}

// ---------- Admin & security helpers ----------

// Admin account seed/promote. Write sirf tab hota hai jab zarurat ho.
function ensureSchema() {
    $db = getDB();

    // is_admin column (purane database ke liye)
    $has_column = false;
    $res = $db->query('PRAGMA table_info(users)');
    while ($row = $res->fetchArray(SQLITE3_ASSOC)) {
        if ($row['name'] === 'is_admin') {
            $has_column = true;
        }
    }
    if (!$has_column) {
        $db->exec('ALTER TABLE users ADD COLUMN is_admin INTEGER DEFAULT 0');
    }

    // Telegram/bot hosting table (purane database me bhi ban jaye)
    $db->exec("CREATE TABLE IF NOT EXISTS bots (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        owner_id INTEGER NOT NULL,
        name TEXT NOT NULL,
        source TEXT NOT NULL,
        repo_url TEXT,
        runtime TEXT NOT NULL,
        entry_file TEXT NOT NULL,
        packages TEXT,
        start_cmd TEXT,
        env_text TEXT,
        pid INTEGER DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        last_started DATETIME
    )");

    $adminUser = getenv('ADMIN_USERNAME');
    if (!$adminUser) {
        return;
    }
    $adminPass = getenv('ADMIN_PASSWORD');
    $adminEmail = getenv('ADMIN_EMAIL') ?: 'admin@fileshare.local';

    $stmt = $db->prepare('SELECT id, is_admin FROM users WHERE username = :u');
    $stmt->bindValue(':u', $adminUser, SQLITE3_TEXT);
    $user = $stmt->execute()->fetchArray(SQLITE3_ASSOC);

    if (!$user) {
        // Admin account pehli baar banao (password env var se)
        if ($adminPass) {
            $stmt = $db->prepare('INSERT OR IGNORE INTO users (username, email, password, is_admin) VALUES (:u, :e, :p, 1)');
            $stmt->bindValue(':u', $adminUser, SQLITE3_TEXT);
            $stmt->bindValue(':e', $adminEmail, SQLITE3_TEXT);
            $stmt->bindValue(':p', password_hash($adminPass, PASSWORD_DEFAULT), SQLITE3_TEXT);
            $stmt->execute();
        }
    } elseif ((int)$user['is_admin'] !== 1) {
        $stmt = $db->prepare('UPDATE users SET is_admin = 1 WHERE id = :id');
        $stmt->bindValue(':id', $user['id'], SQLITE3_INTEGER);
        $stmt->execute();
    }
}

// Role turant check hoti hai (DB se)
function isAdmin() {
    if (!isLoggedIn()) {
        return false;
    }
    $db = getDB();
    $stmt = $db->prepare('SELECT is_admin FROM users WHERE id = :id');
    $stmt->bindValue(':id', getCurrentUserId(), SQLITE3_INTEGER);
    $row = $stmt->execute()->fetchArray(SQLITE3_ASSOC);
    return $row && (int)$row['is_admin'] === 1;
}

function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        http_response_code(403);
        die('Access denied: sirf admin ke liye.');
    }
}

function csrfToken() {
    startSecureSession();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf() {
    $sent = $_POST['csrf_token'] ?? '';
    return is_string($sent) && hash_equals(csrfToken(), $sent);
}

// ---------- Startup ----------
if (!file_exists(DB_FILE)) {
    initDatabase();
}
ensureSchema();
?>
