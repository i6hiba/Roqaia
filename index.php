<?php
declare(strict_types=1);

header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src https://fonts.gstatic.com; img-src 'self' data:; media-src 'self'; script-src 'self' 'unsafe-inline'; base-uri 'self'; form-action 'self' mailto: https://wa.me; frame-ancestors 'none'; object-src 'none'");
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: geolocation=(), microphone=(), camera=()');

$profile = [
    'name' => 'Roqaia Al-qahani',
    'role' => 'Video Editor & Interior Design Engineer',
    'headline' => 'Elegant edits with modern rhythm and premium visual presence.',
    'intro' => 'I am a video editor and interior design engineer driven by a deep passion for visual creativity. I transform ideas into compelling visual content that tells a story, creates emotion, and leaves a lasting impact.',
    'location' => 'Saudi Arabia',
    'availability' => 'Available for freelance projects and collaborations',
    'email' => 'roqiaalqa100@gmail.com',
    'instagram' => 'https://instagram.com/_roqiaa_123',
    'whatsapp' => 'https://wa.me/967774799225',
    'specialties' => ['Brand Videos', 'Social Reels', 'Campaign Launches'],
    'tools' => ['Adobe Premiere Pro', 'After Effects', 'CapCut Pro', 'DaVinci Resolve'],
    'hero_stats' => [
        ['value' => 'Premium', 'label' => 'editing direction'],
        ['value' => 'Short-form', 'label' => 'and brand storytelling'],
        ['value' => 'Fast', 'label' => 'clear communication'],
    ],
];

$softwareSkills = [
    [
        'name' => 'Adobe Premiere Pro',
        'note' => 'Professional editing workflow and timeline control.',
        'icon' => 'Pr',
        'image' => '',
    ],
    [
        'name' => 'CapCut',
        'note' => 'Fast and polished short-form editing.',
        'icon' => 'Cc',
        'image' => '',
    ],
    [
        'name' => 'Canva',
        'note' => 'Quick visual layouts, covers, and branded assets.',
        'icon' => 'Ca',
        'image' => '',
    ],
    [
        'name' => 'VN',
        'note' => 'Mobile-friendly editing and social-ready exports.',
        'icon' => 'VN',
        'image' => '',
    ],
];

$expertiseAreas = [
    'Story-driven editing',
    'Color grading',
    'Working with 3D uploading tools',
    'Photography',
];

/*
|--------------------------------------------------------------------------
| Add portfolio media here
|--------------------------------------------------------------------------
| type: video | image
| src:  assets/videos/your-file.mp4  OR  assets/images/your-file.jpg
| poster: optional image cover for videos, e.g. assets/thumbs/reel-cover.jpg
*/
$workSections = [
    [
        'id' => 'brand-videos',
        'title' => 'Brand Videos',
        'subtitle' => 'Campaign edits, launch films, and polished visual storytelling.',
        'description' => 'This section is ideal for premium campaign edits and branded visual pieces with cinematic pacing.',
        'items' => [
            [
                'title' => 'Launch Story Film',
                'type' => 'video',
                'src' => 'assets/videos/IMG_8075.MOV',
                'poster' => '',
                'meta' => 'Campaign Edit',
                'orientation' => 'landscape',
                'description' => 'Hero launch piece with elegant transitions, dramatic pacing, and premium mood.',
            ],
        ],
    ],
    [
        'id' => 'reels-short-form',
        'title' => 'Reels & Short Form',
        'subtitle' => 'Fast, stylish edits built to hold attention instantly.',
        'description' => 'Perfect for Instagram Reels, TikTok, and short-form creator content with strong opening hooks.',
        'items' => [
            [
                'title' => 'Fashion Reel Edit',
                'type' => 'video',
                'src' => 'assets/videos/WhatsApp Video 2025-08-07 at 10.12.22 AM.mp4',
                'poster' => '',
                'meta' => 'Short-Form',
                'orientation' => 'portrait',
                'description' => 'Quick, polished reel with movement, rhythm, and high-retention visual energy.',
            ],
            [
                'title' => 'Lifestyle Social Cut',
                'type' => 'video',
                'src' => 'assets/videos/WhatsApp Video 2025-08-07 at 8.36.18 PM.mp4',
                'poster' => '',
                'meta' => 'Social Edit',
                'orientation' => 'portrait',
                'description' => 'Short-form social sequence tailored for elegant presentation and fast engagement.',
            ],
        ],
    ],
    [
        'id' => 'design-motion',
        'title' => 'Design & Motion Work',
        'subtitle' => 'Static visuals, branded graphics, and presentation assets.',
        'description' => 'Use this section for design stills, thumbnails, covers, moodboards, or motion preview graphics.',
        'items' => [
            [
                'title' => 'Campaign Key Visual',
                'type' => 'image',
                'src' => 'assets/images/campaign-visual.jpg',
                'meta' => 'Design Work',
                'description' => 'A clean promotional visual designed to support the campaign identity.',
            ],
            [
                'title' => 'Social Cover Set',
                'type' => 'image',
                'src' => 'assets/images/social-cover-set.jpg',
                'meta' => 'Brand Support',
                'description' => 'Thumbnail and cover direction for a more polished social media presence.',
            ],
        ],
    ],
];

$services = [
    ['title' => 'Video Editing', 'description' => 'Full edit construction from raw footage to final polished delivery with structure, pacing, and clean visual flow.'],
    ['title' => 'Reels & Shorts', 'description' => 'High-retention short-form edits optimized for modern social media platforms and creator growth.'],
    ['title' => 'Brand Storytelling', 'description' => 'Edits that strengthen campaigns, launches, and brand positioning through intentional sequencing and emotion.'],
    ['title' => 'Visual Refinement', 'description' => 'Motion polish, timing cleanup, text styling, transitions, and detail work that upgrades the final result.'],
];

$process = [
    ['step' => '01', 'title' => 'Inquiry', 'description' => 'You share the project type, target platform, tone, and timeline.'],
    ['step' => '02', 'title' => 'Direction', 'description' => 'We align on editing style, structure, pace, and delivery expectations.'],
    ['step' => '03', 'title' => 'Editing', 'description' => 'The edit is built with focus on flow, emotion, clarity, and premium finishing.'],
    ['step' => '04', 'title' => 'Delivery', 'description' => 'You receive a clean and ready-to-publish final version.'],
];

$storageDir = __DIR__ . DIRECTORY_SEPARATOR . 'storage';
$dbPath = $storageDir . DIRECTORY_SEPARATOR . 'visitors.sqlite';
$dbError = null;
$visitStats = ['total_visits' => 0, 'today_visits' => 0];

function ensureStorage(string $storageDir): void
{
    if (!is_dir($storageDir)) {
        mkdir($storageDir, 0755, true);
    }

    $htaccess = $storageDir . DIRECTORY_SEPARATOR . '.htaccess';
    if (!file_exists($htaccess)) {
        file_put_contents($htaccess, "Require all denied\n");
    }
}

function ensureAssetFolders(string $baseDir): void
{
    foreach (['assets', 'assets/videos', 'assets/images', 'assets/thumbs'] as $folder) {
        $path = $baseDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $folder);
        if (!is_dir($path)) {
            mkdir($path, 0755, true);
        }
    }
}

function getClientIp(): string
{
    $keys = ['HTTP_CF_CONNECTING_IP', 'HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'];
    foreach ($keys as $key) {
        if (!empty($_SERVER[$key])) {
            $value = trim(explode(',', (string) $_SERVER[$key])[0]);
            if (filter_var($value, FILTER_VALIDATE_IP)) {
                return $value;
            }
        }
    }
    return 'Unavailable';
}

function createVisitorDatabase(PDO $pdo): void
{
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS visits (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            session_token TEXT NOT NULL,
            ip_hash TEXT NOT NULL,
            user_agent TEXT NOT NULL,
            referer TEXT NOT NULL,
            page_path TEXT NOT NULL,
            language TEXT NOT NULL,
            visited_at_utc TEXT NOT NULL
        )'
    );
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_visits_visited_at ON visits(visited_at_utc)');
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_visits_session_token ON visits(session_token)');
}

function hashIp(string $ip): string
{
    return hash('sha256', $ip . '|portfolio-visitor-salt');
}

function logVisit(PDO $pdo): void
{
    $sessionName = 'roqaia_portfolio_session';
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_name($sessionName);
        session_set_cookie_params([
            'lifetime' => 60 * 60 * 24 * 30,
            'path' => '/',
            'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }

    if (empty($_SESSION['visitor_token'])) {
        $_SESSION['visitor_token'] = bin2hex(random_bytes(16));
    }

    $stmt = $pdo->prepare(
        'INSERT INTO visits (session_token, ip_hash, user_agent, referer, page_path, language, visited_at_utc)
         VALUES (:session_token, :ip_hash, :user_agent, :referer, :page_path, :language, :visited_at_utc)'
    );

    $stmt->execute([
        ':session_token' => (string) $_SESSION['visitor_token'],
        ':ip_hash' => hashIp(getClientIp()),
        ':user_agent' => substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? 'Unknown'), 0, 400),
        ':referer' => substr((string) ($_SERVER['HTTP_REFERER'] ?? 'Direct'), 0, 400),
        ':page_path' => substr((string) ($_SERVER['REQUEST_URI'] ?? '/'), 0, 255),
        ':language' => substr((string) ($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? 'Unknown'), 0, 120),
        ':visited_at_utc' => gmdate('c'),
    ]);
}

function readVisitStats(PDO $pdo): array
{
    $total = (int) $pdo->query('SELECT COUNT(*) FROM visits')->fetchColumn();
    $todayPrefix = gmdate('Y-m-d') . '%';
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM visits WHERE visited_at_utc LIKE :today_prefix');
    $stmt->execute([':today_prefix' => $todayPrefix]);
    $today = (int) $stmt->fetchColumn();

    return ['total_visits' => $total, 'today_visits' => $today];
}

try {
    ensureStorage($storageDir);
    ensureAssetFolders(__DIR__);
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    createVisitorDatabase($pdo);
    logVisit($pdo);
    $visitStats = readVisitStats($pdo);
} catch (Throwable $e) {
    $dbError = $e->getMessage();
}

$inquiryMessage = rawurlencode('Hello Roqaia, I would like to ask about a video editing project.');
$whatsAppLink = $profile['whatsapp'] . '?text=' . $inquiryMessage;

function mediaExists(string $path): bool
{
    return $path !== '' && file_exists(__DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $path));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($profile['name']) ?> | <?= htmlspecialchars($profile['role']) ?> Portfolio</title>
    <meta name="description" content="Professional portfolio for <?= htmlspecialchars($profile['name']) ?>, <?= htmlspecialchars($profile['role']) ?>.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&family=Cormorant+Garamond:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f5f0ea;
            --surface: rgba(255, 250, 244, 0.85);
            --surface-strong: #fffaf4;
            --text: #22160f;
            --muted: #6f5c4c;
            --line: rgba(84, 57, 33, 0.12);
            --accent: #a23b1d;
            --accent-dark: #842d14;
            --accent-soft: rgba(162, 59, 29, 0.08);
            --gold: #c99b58;
            --shadow: 0 22px 60px rgba(76, 48, 28, 0.1);
            --radius-xl: 30px;
            --radius-lg: 22px;
            --radius-md: 16px;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            font-family: "Manrope", sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at top left, rgba(201, 155, 88, 0.25), transparent 30%),
                radial-gradient(circle at 90% 10%, rgba(162, 59, 29, 0.12), transparent 24%),
                linear-gradient(180deg, #faf4eb 0%, var(--bg) 50%, #efe5d6 100%);
        }
        a { color: inherit; text-decoration: none; }
        .page-shell { width: min(1180px, calc(100% - 28px)); margin: 22px auto 40px; }
        .topbar {
            position: sticky; top: 12px; z-index: 30; display: flex; justify-content: space-between; align-items: center; gap: 16px;
            padding: 14px 18px; border: 1px solid var(--line); border-radius: 999px; background: rgba(255, 250, 244, 0.76);
            backdrop-filter: blur(16px); box-shadow: 0 10px 28px rgba(65, 38, 19, 0.08); margin-bottom: 18px;
        }
        .brand { display: flex; align-items: center; gap: 12px; }
        .brand-mark { width: 44px; height: 44px; border-radius: 50%; display: grid; place-items: center; color: #fff8f0; font-weight: 800; background: linear-gradient(145deg, var(--accent), var(--gold)); }
        .brand-copy strong, .eyebrow, .mini-label { text-transform: uppercase; letter-spacing: 0.08em; font-size: 12px; }
        .brand-copy strong { display: block; font-size: 13px; }
        .brand-copy span { display: block; color: var(--muted); font-size: 12px; }
        .nav-links { display: flex; gap: 18px; flex-wrap: wrap; color: var(--muted); font-size: 14px; }
        .nav-links a:hover { color: var(--text); }
        .nav-cta, .button-primary, .button-secondary { border-radius: 999px; font-weight: 800; transition: transform 180ms ease, box-shadow 180ms ease, opacity 180ms ease; }
        .nav-cta, .button-primary { background: linear-gradient(135deg, var(--accent), var(--accent-dark)); color: #fffaf4; box-shadow: 0 12px 28px rgba(162, 59, 29, 0.24); }
        .nav-cta { padding: 12px 18px; }
        .button-primary, .button-secondary { display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 15px 22px; border: 0; cursor: pointer; font-size: 15px; }
        .button-secondary { background: rgba(255, 250, 244, 0.8); color: var(--text); border: 1px solid var(--line); }
        .nav-cta:hover, .button-primary:hover, .button-secondary:hover { transform: translateY(-2px); }
        .hero { display: grid; grid-template-columns: 1.08fr 0.92fr; gap: 24px; padding: 30px; border: 1px solid var(--line); border-radius: calc(var(--radius-xl) + 4px); background: linear-gradient(135deg, rgba(255, 248, 239, 0.9), rgba(248, 239, 227, 0.8)); box-shadow: var(--shadow); }
        .hero-copy { display: flex; flex-direction: column; justify-content: space-between; gap: 24px; }
        .eyebrow { display: inline-flex; align-items: center; gap: 10px; color: var(--accent); font-weight: 800; margin-bottom: 16px; }
        .eyebrow::before { content: ""; width: 36px; height: 1px; background: currentColor; }
        h1, h2, h3 { margin: 0; line-height: 1.05; }
        h1, h2 { font-family: "Cormorant Garamond", serif; }
        h1 { font-size: clamp(48px, 8vw, 90px); letter-spacing: -0.04em; }
        h2 { font-size: clamp(38px, 5vw, 62px); letter-spacing: -0.04em; }
        .hero-copy p { margin: 0; max-width: 660px; color: var(--muted); line-height: 1.85; font-size: 18px; }
        .hero-actions, .hero-stats { display: flex; gap: 14px; flex-wrap: wrap; }
        .stat-card { min-width: 150px; padding: 14px 16px; border: 1px solid var(--line); border-radius: var(--radius-md); background: rgba(255, 250, 244, 0.76); }
        .stat-card strong { display: block; margin-bottom: 6px; font-size: 24px; }
        .stat-card span { color: var(--muted); font-size: 13px; line-height: 1.6; }
        .hero-panel { display: grid; gap: 16px; }
        .panel-card, .service-card, .contact-card, .process-card, .about-card, .accordion-card { border: 1px solid var(--line); border-radius: var(--radius-lg); background: var(--surface); box-shadow: 0 14px 36px rgba(72, 42, 19, 0.08); }
        .showcase-card { padding: 24px; min-height: 260px; background: linear-gradient(145deg, #8c311c, #22120d 78%); color: #fff8ef; }
        .showcase-card .mini-label { color: rgba(255, 248, 239, 0.7); display: block; margin-bottom: 16px; }
        .showcase-card h3 { font-family: "Cormorant Garamond", serif; font-size: 34px; margin-bottom: 10px; }
        .showcase-card p { margin: 0; color: rgba(255, 248, 239, 0.84); line-height: 1.8; }
        .floating-tiles { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .tile { padding: 18px; border-radius: 18px; border: 1px solid var(--line); background: rgba(255, 250, 244, 0.88); }
        .tile strong { display: block; margin-bottom: 8px; font-size: 16px; }
        .tile span { color: var(--muted); font-size: 14px; line-height: 1.7; }
        .section { margin-top: 26px; }
        .section-header { display: flex; justify-content: space-between; gap: 18px; align-items: end; margin-bottom: 18px; }
        .section-header p { margin: 0; max-width: 540px; color: var(--muted); line-height: 1.8; }
        .accordion-stack { display: grid; gap: 16px; }
        .accordion-card { overflow: hidden; }
        .accordion-toggle {
            width: 100%; display: flex; justify-content: space-between; align-items: start; gap: 18px; padding: 22px 24px; border: 0; background: transparent; cursor: pointer; text-align: left;
        }
        .accordion-copy strong { display: block; font-size: 26px; font-family: "Cormorant Garamond", serif; margin-bottom: 6px; }
        .accordion-copy span, .accordion-copy p { color: var(--muted); line-height: 1.8; margin: 0; }
        .accordion-icon {
            width: 42px; height: 42px; border-radius: 50%; display: grid; place-items: center; flex: 0 0 42px; background: var(--accent-soft); color: var(--accent-dark); font-size: 22px; font-weight: 700;
            transition: transform 220ms ease, background 220ms ease;
        }
        .accordion-card.is-open .accordion-icon { transform: rotate(45deg); background: rgba(162, 59, 29, 0.16); }
        .accordion-panel { max-height: 0; overflow: hidden; transition: max-height 420ms cubic-bezier(.2,.8,.2,1); }
        .accordion-inner { padding: 0 24px 24px; }
        .media-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; align-items: start; }
        .media-card { overflow: hidden; border-radius: 18px; border: 1px solid var(--line); background: var(--surface-strong); box-shadow: inset 0 1px 0 rgba(255,255,255,0.65); }
        .media-frame { position: relative; aspect-ratio: 16 / 10; background: linear-gradient(145deg, #382116, #c68a53); display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .media-frame.is-portrait { aspect-ratio: 9 / 16; background: #120c09; }
        .media-frame img, .media-frame video { width: 100%; height: 100%; object-fit: cover; display: block; }
        .media-frame video { background: #120c09; object-fit: contain; }
        .media-placeholder { display: grid; place-items: center; text-align: center; padding: 24px; color: rgba(255, 248, 240, 0.9); }
        .media-placeholder strong { display: block; margin-bottom: 8px; font-size: 18px; }
        .media-meta { padding: 16px; }
        .media-meta .tag { display: inline-flex; margin-bottom: 12px; align-items: center; padding: 7px 11px; border-radius: 999px; border: 1px solid var(--line); background: rgba(255,255,255,0.64); color: var(--muted); font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; }
        .media-meta h3 { font-size: 22px; font-family: "Cormorant Garamond", serif; margin-bottom: 8px; }
        .media-meta p { margin: 0; color: var(--muted); line-height: 1.8; font-size: 14px; }
        .services-grid, .process-grid, .contact-grid, .about-grid { display: grid; gap: 18px; }
        .services-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        .service-card, .process-card, .contact-card, .about-card { padding: 22px; }
        .service-card strong, .process-card strong, .contact-card strong, .about-card strong { display: block; margin-bottom: 10px; font-size: 20px; }
        .service-card p, .process-card p, .contact-card p, .about-card p, .about-card li { color: var(--muted); line-height: 1.8; }
        .skills-layout { display: grid; grid-template-columns: 1.1fr 0.9fr; gap: 18px; }
        .software-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        .software-card, .expertise-card { padding: 22px; }
        .software-card {
            border: 1px solid var(--line); border-radius: var(--radius-lg); background: var(--surface); box-shadow: 0 14px 36px rgba(72, 42, 19, 0.08);
        }
        .software-head { display: flex; align-items: center; gap: 14px; margin-bottom: 12px; }
        .software-icon {
            width: 52px; height: 52px; border-radius: 18px; display: grid; place-items: center; flex: 0 0 52px;
            background: linear-gradient(145deg, rgba(162, 59, 29, 0.12), rgba(201, 155, 88, 0.18)); color: var(--accent-dark); font-weight: 800; font-size: 16px;
            border: 1px solid rgba(162, 59, 29, 0.12);
            overflow: hidden;
        }
        .software-icon img { width: 100%; height: 100%; object-fit: cover; }
        .software-card strong, .expertise-card strong { display: block; margin-bottom: 6px; font-size: 20px; }
        .software-card p, .expertise-card p, .expertise-card li { color: var(--muted); line-height: 1.8; margin: 0; }
        .expertise-card {
            border: 1px solid var(--line); border-radius: var(--radius-lg); background: linear-gradient(180deg, rgba(255,255,255,0.6), rgba(255,255,255,0.28));
            box-shadow: 0 14px 36px rgba(72, 42, 19, 0.08);
        }
        .expertise-card ul { margin: 14px 0 0; padding-left: 18px; }
        .about-grid { grid-template-columns: 0.9fr 1.1fr; }
        .about-highlight { background: linear-gradient(145deg, #7c2d12, #b45309 60%, #f2d4a3); color: #fff8ef; }
        .about-highlight p { color: rgba(255, 248, 239, 0.9); }
        .about-card ul { margin: 14px 0 0; padding-left: 18px; }
        .process-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        .process-card { position: relative; overflow: hidden; }
        .process-card::after { content: attr(data-step); position: absolute; right: 16px; top: 10px; font-size: 50px; color: rgba(162, 59, 29, 0.08); font-weight: 800; }
        .contact-grid { grid-template-columns: 1fr 0.95fr; }
        .contact-list { display: grid; gap: 12px; }
        .contact-item { display: flex; justify-content: space-between; gap: 14px; padding: 14px 0; border-bottom: 1px solid var(--line); }
        .contact-item:last-child { border-bottom: 0; padding-bottom: 0; }
        .contact-item span { color: var(--muted); }
        .contact-actions { display: flex; gap: 12px; flex-wrap: wrap; margin-top: 18px; }
        .contact-form { display: grid; gap: 12px; }
        .contact-form input, .contact-form textarea { width: 100%; border: 1px solid rgba(72, 47, 24, 0.16); border-radius: 14px; background: rgba(255,255,255,0.78); padding: 14px 16px; font: inherit; color: var(--text); }
        .contact-form textarea { min-height: 150px; resize: vertical; }
        .meta-row { display: flex; gap: 12px; flex-wrap: wrap; margin-top: 14px; }
        .meta-pill { display: inline-flex; align-items: center; padding: 9px 12px; border-radius: 999px; background: var(--accent-soft); color: var(--accent-dark); font-size: 13px; font-weight: 700; }
        .footer {
            display: flex; justify-content: space-between; align-items: center; gap: 16px; margin-top: 26px; padding: 18px 4px 0; color: var(--muted); font-size: 14px;
        }
        .footer-meta {
            display: flex; align-items: center; gap: 14px; flex-wrap: wrap;
        }
        .social-strip {
            display: flex; align-items: center; gap: 10px; flex-wrap: wrap;
        }
        .social-link {
            display: inline-flex; align-items: center; gap: 8px; padding: 9px 12px; border-radius: 999px; border: 1px solid var(--line);
            background: rgba(255,255,255,0.62); color: var(--muted); font-size: 13px; transition: transform 180ms ease, color 180ms ease, border-color 180ms ease;
        }
        .social-link:hover {
            transform: translateY(-2px);
            color: var(--accent-dark);
            border-color: rgba(162, 59, 29, 0.24);
        }
        .social-link svg {
            width: 16px; height: 16px; flex: 0 0 16px;
        }
        .reveal { opacity: 0; transform: translateY(24px); transition: opacity 520ms ease, transform 520ms ease; }
        .reveal.is-visible { opacity: 1; transform: translateY(0); }
        @media (max-width: 1040px) {
            .hero, .services-grid, .about-grid, .process-grid, .contact-grid, .media-grid, .skills-layout, .software-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 720px) {
            .page-shell { width: min(100% - 18px, 1180px); }
            .topbar { position: static; border-radius: 26px; flex-direction: column; align-items: stretch; }
            .brand, .nav-links { justify-content: center; text-align: center; }
            .section-header, .footer { flex-direction: column; align-items: start; }
            .hero-actions, .hero-stats, .contact-actions { flex-direction: column; }
            .accordion-toggle { padding: 20px; }
            .accordion-inner { padding: 0 20px 20px; }
            h1 { font-size: clamp(42px, 14vw, 70px); }
        }
    </style>
</head>
<body>
    <div class="page-shell">
        <header class="topbar">
            <div class="brand">
                <div class="brand-mark">R</div>
                <div class="brand-copy">
                    <strong><?= htmlspecialchars($profile['name']) ?></strong>
                    <span><?= htmlspecialchars($profile['role']) ?> Portfolio</span>
                </div>
            </div>
            <nav class="nav-links">
                <a href="#work">Work</a>
                <a href="#services">Services</a>
                <a href="#about">About</a>
                <a href="#process">Process</a>
                <a href="#inquiry">Inquiry</a>
            </nav>
            <a class="nav-cta" href="#inquiry">Ask About a Project</a>
        </header>

        <section class="hero reveal">
            <div class="hero-copy">
                <div>
                    <span class="eyebrow">Professional Editing</span>
                    <h1><?= htmlspecialchars($profile['name']) ?></h1>
                    <p><?= htmlspecialchars($profile['intro']) ?></p>
                    <div class="meta-row">
                        <span class="meta-pill"><?= htmlspecialchars($profile['role']) ?></span>
                        <span class="meta-pill"><?= htmlspecialchars($profile['location']) ?></span>
                        <span class="meta-pill"><?= htmlspecialchars($profile['availability']) ?></span>
                    </div>
                </div>
                <div class="hero-actions">
                    <a class="button-primary" href="#inquiry">Start an Inquiry</a>
                    <a class="button-secondary" href="#work">View Portfolio Sections</a>
                </div>
                <div class="hero-stats">
                    <?php foreach ($profile['hero_stats'] as $item): ?>
                        <div class="stat-card">
                            <strong><?= htmlspecialchars($item['value']) ?></strong>
                            <span><?= htmlspecialchars($item['label']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="hero-panel">
                <div class="showcase-card panel-card">
                    <span class="mini-label">Signature Direction</span>
                    <h3><?= htmlspecialchars($profile['headline']) ?></h3>
                    <p>The portfolio is now built with expandable work sections so every category opens smoothly and reveals its own videos or images in a clean showcase layout.</p>
                </div>
                <div class="floating-tiles">
                    <div class="tile"><strong>Specialties</strong><span><?= htmlspecialchars(implode(', ', $profile['specialties'])) ?></span></div>
                    <div class="tile"><strong>Tools</strong><span><?= htmlspecialchars(implode(', ', $profile['tools'])) ?></span></div>
                </div>
            </div>
        </section>

        <section class="section reveal" id="work">
            <div class="section-header">
                <div>
                    <span class="eyebrow">Selected Work</span>
                    <h2>Expandable Portfolio Sections</h2>
                </div>
                <p>Each work category opens smoothly and can contain videos, cover thumbnails, still designs, and visual presentation pieces. This makes the portfolio feel much more interactive and premium.</p>
            </div>

            <div class="accordion-stack">
                <?php foreach ($workSections as $index => $section): ?>
                    <article class="accordion-card <?= $index === 0 ? 'is-open' : '' ?>">
                        <button class="accordion-toggle" type="button" aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>">
                            <div class="accordion-copy">
                                <strong><?= htmlspecialchars($section['title']) ?></strong>
                                <span><?= htmlspecialchars($section['subtitle']) ?></span>
                                <p><?= htmlspecialchars($section['description']) ?></p>
                            </div>
                            <div class="accordion-icon">+</div>
                        </button>
                        <div class="accordion-panel" <?= $index === 0 ? 'style="max-height: 2400px;"' : '' ?>>
                            <div class="accordion-inner">
                                <div class="media-grid">
                                    <?php foreach ($section['items'] as $item): ?>
                                        <article class="media-card">
                                            <div class="media-frame <?= (($item['orientation'] ?? 'landscape') === 'portrait') ? 'is-portrait' : '' ?>">
                                                <?php if ($item['type'] === 'video' && mediaExists($item['src'])): ?>
                                                    <video controls preload="metadata" <?= !empty($item['poster']) && mediaExists($item['poster']) ? 'poster="' . htmlspecialchars($item['poster']) . '"' : '' ?>>
                                                        <source src="<?= htmlspecialchars($item['src']) ?>" type="video/mp4">
                                                    </video>
                                                <?php elseif ($item['type'] === 'image' && mediaExists($item['src'])): ?>
                                                    <img src="<?= htmlspecialchars($item['src']) ?>" alt="<?= htmlspecialchars($item['title']) ?>">
                                                <?php else: ?>
                                                    <div class="media-placeholder">
                                                        <div>
                                                            <strong><?= htmlspecialchars($item['title']) ?></strong>
                                                            <span>Add file here:<br><?= htmlspecialchars($item['src']) ?></span>
                                                        </div>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="media-meta">
                                                <span class="tag"><?= htmlspecialchars($item['meta']) ?></span>
                                                <h3><?= htmlspecialchars($item['title']) ?></h3>
                                                <p><?= htmlspecialchars($item['description']) ?></p>
                                            </div>
                                        </article>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="section reveal" id="services">
            <div class="section-header">
                <div>
                    <span class="eyebrow">Services</span>
                    <h2>What This Portfolio Offers</h2>
                </div>
                <p>The service blocks are intentionally clear and direct so potential clients understand exactly how Roqaia can support their project.</p>
            </div>
            <div class="services-grid">
                <?php foreach ($services as $service): ?>
                    <article class="service-card">
                        <strong><?= htmlspecialchars($service['title']) ?></strong>
                        <p><?= htmlspecialchars($service['description']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="section reveal" id="skills">
            <div class="section-header">
                <div>
                    <span class="eyebrow">Skills & Expertise</span>
                    <h2>Tools And Creative Strengths</h2>
                </div>
                <p>This section presents software skills and professional strengths in a cleaner, more visual way. Each app card can also display a real application image later if you want.</p>
            </div>
            <div class="skills-layout">
                <div class="software-grid">
                    <?php foreach ($softwareSkills as $tool): ?>
                        <article class="software-card">
                            <div class="software-head">
                                <div class="software-icon">
                                    <?php if (!empty($tool['image']) && mediaExists($tool['image'])): ?>
                                        <img src="<?= htmlspecialchars($tool['image']) ?>" alt="<?= htmlspecialchars($tool['name']) ?>">
                                    <?php else: ?>
                                        <span><?= htmlspecialchars($tool['icon']) ?></span>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <strong><?= htmlspecialchars($tool['name']) ?></strong>
                                    <p><?= htmlspecialchars($tool['note']) ?></p>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
                <article class="expertise-card">
                    <strong>Areas of Expertise</strong>
                    <p>Professional strengths that shape the quality and creative direction of the final work.</p>
                    <ul>
                        <?php foreach ($expertiseAreas as $area): ?>
                            <li><?= htmlspecialchars($area) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </article>
            </div>
        </section>

        <section class="section reveal" id="about">
            <div class="section-header">
                <div>
                    <span class="eyebrow">About</span>
                    <h2>Professional, Soft, And Built For Trust</h2>
                </div>
                <p>The colors, typography, and spacing are tuned to feel elegant and suitable for a creative video editor while keeping the portfolio modern and easy to explore.</p>
            </div>
            <div class="about-grid">
                <article class="about-card about-highlight">
                    <strong><?= htmlspecialchars($profile['name']) ?></strong>
                    <p>With more than 10 years of experience in editing and design, I focus on creating professional visual work that feels imaginative, polished, and memorable for every audience.</p>
                </article>
                <article class="about-card">
                    <strong>Client Fit</strong>
                    <ul>
                        <li>Brands launching polished campaigns.</li>
                        <li>Creators who need stronger visual presence.</li>
                        <li>Businesses looking for refined edits and better presentation.</li>
                    </ul>
                </article>
            </div>
        </section>

        <section class="section reveal" id="process">
            <div class="section-header">
                <div>
                    <span class="eyebrow">Process</span>
                    <h2>A Smooth Project Flow</h2>
                </div>
                <p>The project journey is kept simple, professional, and clear so the site feels trustworthy and easy to work with.</p>
            </div>
            <div class="process-grid">
                <?php foreach ($process as $step): ?>
                    <article class="process-card" data-step="<?= htmlspecialchars($step['step']) ?>">
                        <strong><?= htmlspecialchars($step['title']) ?></strong>
                        <p><?= htmlspecialchars($step['description']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="section reveal" id="inquiry">
            <div class="section-header">
                <div>
                    <span class="eyebrow">Inquiry</span>
                    <h2>Let’s Discuss Your Project</h2>
                </div>
                <p>This section is intentionally prominent to guide visitors toward the next step and make serious project inquiries feel simple.</p>
            </div>
            <div class="contact-grid">
                <article class="contact-card">
                    <strong>Project Inquiry</strong>
                    <p>If you want a polished, premium edit for a reel, campaign, launch, or brand film, this is the section made for direct client contact.</p>
                    <p>The full contact details are placed softly at the bottom of the page with direct icons for email, WhatsApp, and Instagram.</p>
                    <div class="contact-actions">
                        <a class="button-primary" href="mailto:<?= rawurlencode($profile['email']) ?>?subject=Project%20Inquiry">Email Inquiry</a>
                        <a class="button-secondary" href="<?= htmlspecialchars($whatsAppLink) ?>" target="_blank" rel="noopener">WhatsApp Inquiry</a>
                    </div>
                </article>
                <article class="contact-card">
                    <strong>Quick Project Brief</strong>
                    <form class="contact-form" action="<?= htmlspecialchars($whatsAppLink) ?>" method="get" target="_blank" novalidate>
                        <input type="text" name="name" placeholder="Your name">
                        <input type="email" name="email" placeholder="Your email">
                        <input type="text" name="project" placeholder="Project type">
                        <textarea name="text" placeholder="Tell me about your project, style, timeline, and platform."></textarea>
                        <button class="button-primary" type="submit">Send Inquiry</button>
                    </form>
                </article>
            </div>
        </section>

        <footer class="footer">
            <div class="footer-meta">
                <span><?= htmlspecialchars($profile['name']) ?> Portfolio</span>
                <span>Total visits logged: <?= (int) $visitStats['total_visits'] ?> | Today: <?= (int) $visitStats['today_visits'] ?></span>
            </div>
            <div class="social-strip">
                <a class="social-link" href="mailto:<?= htmlspecialchars($profile['email']) ?>" aria-label="Email <?= htmlspecialchars($profile['name']) ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 6h16v12H4z"></path>
                        <path d="m4 7 8 6 8-6"></path>
                    </svg>
                    <span>Email</span>
                </a>
                <a class="social-link" href="<?= htmlspecialchars($profile['whatsapp']) ?>" target="_blank" rel="noopener" aria-label="WhatsApp">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M20.52 3.48A11.8 11.8 0 0 0 12.06 0C5.54 0 .2 5.33.2 11.9c0 2.1.55 4.15 1.6 5.96L0 24l6.31-1.65a11.82 11.82 0 0 0 5.74 1.47h.01c6.52 0 11.86-5.34 11.86-11.91 0-3.18-1.24-6.16-3.4-8.43ZM12.07 21.8a9.8 9.8 0 0 1-4.99-1.37l-.36-.21-3.75.98 1-3.64-.24-.37a9.86 9.86 0 0 1 1.52-12.32A9.75 9.75 0 0 1 12.05 2c2.62 0 5.08 1.03 6.93 2.89a9.83 9.83 0 0 1 2.87 6.98c0 5.47-4.4 9.92-9.78 9.93Zm5.38-7.4c-.29-.15-1.7-.84-1.96-.94-.26-.09-.45-.14-.64.15-.19.29-.73.94-.9 1.13-.16.19-.33.22-.62.08-.29-.15-1.2-.44-2.29-1.42-.85-.76-1.42-1.7-1.58-1.99-.17-.29-.02-.45.12-.6.13-.13.29-.33.44-.5.15-.17.19-.29.29-.49.1-.19.05-.37-.02-.52-.08-.15-.64-1.56-.88-2.13-.23-.55-.47-.47-.64-.48h-.55c-.19 0-.49.07-.75.37s-.98.96-.98 2.34.99 2.72 1.12 2.91c.14.19 1.95 3.03 4.73 4.24.66.29 1.18.47 1.58.6.67.21 1.27.18 1.75.11.53-.08 1.7-.69 1.94-1.36.24-.67.24-1.25.17-1.37-.07-.12-.26-.19-.55-.34Z"></path>
                    </svg>
                    <span>WhatsApp</span>
                </a>
                <a class="social-link" href="<?= htmlspecialchars($profile['instagram']) ?>" target="_blank" rel="noopener" aria-label="Instagram">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="3" width="18" height="18" rx="5"></rect>
                        <circle cx="12" cy="12" r="4"></circle>
                        <circle cx="17.5" cy="6.5" r="1"></circle>
                    </svg>
                    <span>Instagram</span>
                </a>
            </div>
        </footer>
    </div>
    <script>
        (function () {
            const revealItems = document.querySelectorAll('.reveal');
            const revealObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        revealObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.18 });
            revealItems.forEach(function (item) { revealObserver.observe(item); });

            const accordions = document.querySelectorAll('.accordion-card');
            accordions.forEach(function (card) {
                const button = card.querySelector('.accordion-toggle');
                const panel = card.querySelector('.accordion-panel');

                function closeCard(target) {
                    target.classList.remove('is-open');
                    const targetButton = target.querySelector('.accordion-toggle');
                    const targetPanel = target.querySelector('.accordion-panel');
                    targetButton.setAttribute('aria-expanded', 'false');
                    targetPanel.style.maxHeight = '0px';
                }

                function openCard(target) {
                    const targetButton = target.querySelector('.accordion-toggle');
                    const targetPanel = target.querySelector('.accordion-panel');
                    target.classList.add('is-open');
                    targetButton.setAttribute('aria-expanded', 'true');
                    targetPanel.style.maxHeight = targetPanel.scrollHeight + 'px';
                }

                button.addEventListener('click', function () {
                    const isOpen = card.classList.contains('is-open');
                    accordions.forEach(function (other) {
                        if (other !== card) {
                            closeCard(other);
                        }
                    });
                    if (isOpen) {
                        closeCard(card);
                    } else {
                        openCard(card);
                    }
                });
            });

            window.addEventListener('resize', function () {
                document.querySelectorAll('.accordion-card.is-open .accordion-panel').forEach(function (panel) {
                    panel.style.maxHeight = panel.scrollHeight + 'px';
                });
            });
        })();
    </script>
</body>
</html>
