<?php
$pageTitle = 'Practice Library Management - Admin Panel';
require_once '../config/config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('/admin/login.php');
}

$db = Database::getInstance()->getConnection();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'delete') {
        $itemType = $_POST['item_type'];
        $itemId = $_POST['item_id'];
        
        // Delete from appropriate table
        if ($itemType === 'asana') {
            $stmt = $db->prepare("DELETE FROM asanas WHERE id = ?");
        } elseif ($itemType === 'pranayama') {
            $stmt = $db->prepare("DELETE FROM pranayama WHERE id = ?");
        } elseif ($itemType === 'meditation') {
            $stmt = $db->prepare("DELETE FROM meditation WHERE id = ?");
        } else {
            $stmt = $db->prepare("DELETE FROM practice_library WHERE id = ?");
        }
        $stmt->execute([$itemId]);
        $_SESSION['success_message'] = 'Item deleted successfully';
        redirect('/admin/practice-library.php');
    }
}

$typeFilter = $_GET['type'] ?? '';

// Fetch items from all tables and combine
$items = [];

// Fetch asanas
if (!$typeFilter || $typeFilter === 'asana') {
    $stmt = $db->query("SELECT id, name_english as title, name_sanskrit as sanskrit_name, 'asana' as type, level, description, image_url, video_url, status FROM asanas ORDER BY id DESC");
    $asanas = $stmt->fetchAll();
    $items = array_merge($items, $asanas);
}

// Fetch pranayama
if (!$typeFilter || $typeFilter === 'pranayama') {
    $stmt = $db->query("SELECT id, name_english as title, name_sanskrit as sanskrit_name, 'pranayama' as type, 'all' as level, description, NULL as image_url, audio_url as video_url, status FROM pranayama ORDER BY id DESC");
    $pranayamas = $stmt->fetchAll();
    $items = array_merge($items, $pranayamas);
}

// Fetch meditation
if (!$typeFilter || $typeFilter === 'meditation') {
    $stmt = $db->query("SELECT id, title, NULL as sanskrit_name, 'meditation' as type, 'all' as level, description, NULL as image_url, audio_url as video_url, status FROM meditation ORDER BY id DESC");
    $meditations = $stmt->fetchAll();
    $items = array_merge($items, $meditations);
}

// Fetch sequences from practice_library
if (!$typeFilter || $typeFilter === 'sequence') {
    $stmt = $db->query("SELECT id, title, sanskrit_name, type, level, description, image, video_url, 'active' as status FROM practice_library WHERE type = 'sequence' ORDER BY created_at DESC");
    $sequences = $stmt->fetchAll();
    $items = array_merge($items, $sequences);
}

$stats = [
    'asanas' => $db->query("SELECT COUNT(*) FROM asanas WHERE status = 'active'")->fetchColumn(),
    'pranayama' => $db->query("SELECT COUNT(*) FROM pranayama WHERE status = 'active'")->fetchColumn(),
    'meditation' => $db->query("SELECT COUNT(*) FROM meditation WHERE status = 'active'")->fetchColumn(),
    'sequences' => $db->query("SELECT COUNT(*) FROM practice_library WHERE type = 'sequence'")->fetchColumn(),
];

include 'includes/admin-header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1"><i class="fas fa-om me-2"></i>Practice Library Management</h2>
            <p class="text-muted mb-0">Manage asanas, pranayama, meditation, and sequences</p>
        </div>
        <a href="practice-add.php" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Add New Item
        </a>
    </div>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= $_SESSION['success_message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>

    <!-- Statistics -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Asanas</p>
                            <h4 class="mb-0"><?= number_format($stats['asanas']) ?></h4>
                        </div>
                        <div class="text-primary"><i class="fas fa-user fa-2x"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Pranayama</p>
                            <h4 class="mb-0"><?= number_format($stats['pranayama']) ?></h4>
                        </div>
                        <div class="text-success"><i class="fas fa-wind fa-2x"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Meditation</p>
                            <h4 class="mb-0"><?= number_format($stats['meditation']) ?></h4>
                        </div>
                        <div class="text-info"><i class="fas fa-spa fa-2x"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Sequences</p>
                            <h4 class="mb-0"><?= number_format($stats['sequences']) ?></h4>
                        </div>
                        <div class="text-warning"><i class="fas fa-list fa-2x"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <select name="type" class="form-select">
                        <option value="">All Types</option>
                        <option value="asana" <?= $typeFilter === 'asana' ? 'selected' : '' ?>>Asanas</option>
                        <option value="pranayama" <?= $typeFilter === 'pranayama' ? 'selected' : '' ?>>Pranayama</option>
                        <option value="meditation" <?= $typeFilter === 'meditation' ? 'selected' : '' ?>>Meditation</option>
                        <option value="sequence" <?= $typeFilter === 'sequence' ? 'selected' : '' ?>>Sequences</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter me-1"></i>Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Items Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Type</th>
                            <th>Sanskrit Name</th>
                            <th>Level</th>
                            <th>Duration</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= $item['id'] ?></td>
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($item['title']) ?></div>
                                <small class="text-muted"><?= htmlspecialchars(substr($item['description'] ?? '', 0, 50)) ?>...</small>
                            </td>
                            <td><span class="badge bg-primary"><?= ucfirst($item['type']) ?></span></td>
                            <td><?= htmlspecialchars($item['sanskrit_name']) ?></td>
                            <td><?= ucfirst($item['level']) ?></td>
                            <td><?= isset($item['duration']) ? $item['duration'] . ' min' : 'N/A' ?></td>
                            <td>
                                <div class="btn-group">
                                    <a href="practice-edit.php?id=<?= $item['id'] ?>&type=<?= $item['type'] ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
                                        <input type="hidden" name="item_type" value="<?= $item['type'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                onclick="return confirm('Delete this item?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/admin-footer.php'; ?>
