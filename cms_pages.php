<?php
// =============================================================================
// UMP | Dental CAx Technology - Course Portal
// Trang CMS công khai
// =============================================================================

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

$slug = $_GET['slug'] ?? 'home';
$pageTitle = 'Trang';
$breadcrumb = [
    ['label' => 'Trang chủ', 'url' => BASE_URL . '/index.php', 'active' => $slug === 'home'],
];

$db = getDb();
$stmt = $db->prepare("SELECT * FROM cms_pages WHERE slug = ? AND status = 'published' LIMIT 1");
$stmt->execute([$slug]);
$page = $stmt->fetch();

if (!$page) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$pageTitle = $page['title'];
$breadcrumb[] = ['label' => $page['title'], 'url' => BASE_URL . '/cms_pages.php?slug=' . $slug, 'active' => true];

include __DIR__ . '/header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <h1><?php echo h($page['title']); ?></h1>
        <div class="content"><?php echo $page['content']; ?></div>
    </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
