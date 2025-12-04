<?php
require_once '../config/config.php';
require_once '../includes/auth.php';
require_once '../visitor_tracker.php';

// Check if user is admin
if (!isAdmin()) {
    redirect('/login.php');
}

define('ADMIN_AREA', true);

// Get date range from request
$days = isset($_GET['days']) ? (int)$_GET['days'] : 30;
$days = max(1, min(365, $days)); // Limit between 1 and 365 days

// Initialize tracker and get stats
$tracker = new VisitorTracker();
$stats = $tracker->getVisitorStats($days);

$pageTitle = 'Visitor Analytics - Admin Panel';
include 'includes/admin-header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="display-5 fw-bold">Visitor Analytics</h1>
        <p class="text-muted">Track website visitors and their behavior</p>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex gap-2">
        <select class="form-select" id="daysSelect" onchange="changeDays(this.value)">
            <option value="7" <?= $days == 7 ? 'selected' : '' ?>>Last 7 days</option>
            <option value="30" <?= $days == 30 ? 'selected' : '' ?>>Last 30 days</option>
            <option value="90" <?= $days == 90 ? 'selected' : '' ?>>Last 90 days</option>
            <option value="365" <?= $days == 365 ? 'selected' : '' ?>>Last year</option>
        </select>
    </div>
</div>

<!-- Overview Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <div class="display-4 text-primary mb-2">
                    <i class="fas fa-eye"></i>
                </div>
                <h3 class="h4 mb-1"><?= number_format($stats['totals']['total_visits']) ?></h3>
                <p class="text-muted mb-0">Total Visits</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <div class="display-4 text-success mb-2">
                    <i class="fas fa-users"></i>
                </div>
                <h3 class="h4 mb-1"><?= number_format($stats['totals']['total_unique']) ?></h3>
                <p class="text-muted mb-0">Unique Visitors</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <div class="display-4 text-info mb-2">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <h3 class="h4 mb-1"><?= $stats['totals']['total_days'] ?></h3>
                <p class="text-muted mb-0">Active Days</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <div class="display-4 text-warning mb-2">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3 class="h4 mb-1">
                    <?= $stats['totals']['total_days'] > 0 ? round($stats['totals']['total_visits'] / $stats['totals']['total_days'], 1) : 0 ?>
                </h3>
                <p class="text-muted mb-0">Avg Daily Visits</p>
            </div>
        </div>
    </div>
</div>

<!-- Daily Stats Chart -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Daily Visitors</h5>
            </div>
            <div class="card-body">
                <canvas id="dailyChart" height="300"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Detailed Stats -->
<div class="row g-4">
    <!-- Top Pages -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Top Pages</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($stats['top_pages'])): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Page</th>
                                    <th class="text-end">Visits</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($stats['top_pages'] as $page): ?>
                                    <tr>
                                        <td>
                                            <code class="text-truncate d-inline-block" style="max-width: 300px;">
                                                <?= htmlspecialchars($page['page_url']) ?>
                                            </code>
                                        </td>
                                        <td class="text-end">
                                            <span class="badge bg-primary"><?= number_format($page['visits']) ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center py-4">No page data available</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Browser Stats -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Browser Statistics</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($stats['browsers'])): ?>
                    <canvas id="browserChart" height="250"></canvas>
                    <div class="mt-3">
                        <small class="text-muted">
                            <?php foreach ($stats['browsers'] as $browser): ?>
                                <span class="me-3">
                                    <i class="fas fa-circle" style="color: <?= $browser === $stats['browsers'][0] ? '#6366f1' : '#e9ecef' ?>"></i>
                                    <?= htmlspecialchars($browser['browser']) ?> (<?= $browser['count'] ?>)
                                </span>
                            <?php endforeach; ?>
                        </small>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center py-4">No browser data available</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- OS Stats -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Operating System Statistics</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($stats['os'])): ?>
                    <canvas id="osChart" height="250"></canvas>
                    <div class="mt-3">
                        <small class="text-muted">
                            <?php foreach ($stats['os'] as $os): ?>
                                <span class="me-3">
                                    <i class="fas fa-circle" style="color: <?= $os === $stats['os'][0] ? '#10b981' : '#e9ecef' ?>"></i>
                                    <?= htmlspecialchars($os['os']) ?> (<?= $os['count'] ?>)
                                </span>
                            <?php endforeach; ?>
                        </small>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center py-4">No OS data available</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Device Stats -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Device Statistics</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($stats['devices'])): ?>
                    <canvas id="deviceChart" height="250"></canvas>
                    <div class="mt-3">
                        <small class="text-muted">
                            <?php foreach ($stats['devices'] as $device): ?>
                                <span class="me-3">
                                    <i class="fas fa-circle" style="color: <?= $device === $stats['devices'][0] ? '#f59e0b' : '#e9ecef' ?>"></i>
                                    <?= ucfirst(htmlspecialchars($device['device_type'])) ?> (<?= $device['count'] ?>)
                                </span>
                            <?php endforeach; ?>
                        </small>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center py-4">No device data available</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Recent Visitors -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Recent Visitors</h5>
            </div>
            <div class="card-body">
                <?php
                // Get recent visitors
                $db = Database::getInstance()->getConnection();
                $stmt = $db->prepare("
                    SELECT ip_address, page_url, user_agent, browser, os, device_type, visit_date
                    FROM visitors
                    WHERE visit_date >= DATE_SUB(NOW(), INTERVAL ? DAY)
                    ORDER BY visit_date DESC
                    LIMIT 50
                ");
                $stmt->execute([$days]);
                $recentVisitors = $stmt->fetchAll();
                ?>

                <?php if (!empty($recentVisitors)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>IP Address</th>
                                    <th>Page</th>
                                    <th>Browser</th>
                                    <th>OS</th>
                                    <th>Device</th>
                                    <th>Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentVisitors as $visitor): ?>
                                    <tr>
                                        <td>
                                            <code><?= htmlspecialchars($visitor['ip_address']) ?></code>
                                        </td>
                                        <td>
                                            <code class="text-truncate d-inline-block" style="max-width: 200px;" title="<?= htmlspecialchars($visitor['page_url']) ?>">
                                                <?= htmlspecialchars($visitor['page_url']) ?>
                                            </code>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                <?= htmlspecialchars($visitor['browser']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">
                                                <?= htmlspecialchars($visitor['os']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-warning">
                                                <?= ucfirst(htmlspecialchars($visitor['device_type'])) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                <?= date('M d, H:i', strtotime($visitor['visit_date'])) ?>
                                            </small>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center py-4">No recent visitors</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
function changeDays(days) {
    window.location.href = `visitor-analytics.php?days=${days}`;
}

// Daily visitors chart
<?php if (!empty($stats['daily'])): ?>
const dailyData = <?= json_encode($stats['daily']) ?>;
const dailyLabels = dailyData.map(item => {
    const date = new Date(item.date);
    return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
});
const dailyVisits = dailyData.map(item => item.total_visits);
const dailyUnique = dailyData.map(item => item.unique_visitors);

const ctx = document.getElementById('dailyChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: dailyLabels,
        datasets: [{
            label: 'Total Visits',
            data: dailyVisits,
            borderColor: '#6366f1',
            backgroundColor: 'rgba(99, 102, 241, 0.1)',
            tension: 0.4
        }, {
            label: 'Unique Visitors',
            data: dailyUnique,
            borderColor: '#10b981',
            backgroundColor: 'rgba(16, 185, 129, 0.1)',
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top',
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
<?php endif; ?>

// Browser chart
<?php if (!empty($stats['browsers'])): ?>
const browserData = <?= json_encode($stats['browsers']) ?>;
const browserCtx = document.getElementById('browserChart').getContext('2d');
new Chart(browserCtx, {
    type: 'doughnut',
    data: {
        labels: browserData.map(item => item.browser),
        datasets: [{
            data: browserData.map(item => item.count),
            backgroundColor: [
                '#6366f1',
                '#10b981',
                '#f59e0b',
                '#ef4444',
                '#8b5cf6'
            ]
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
<?php endif; ?>

// OS chart
<?php if (!empty($stats['os'])): ?>
const osData = <?= json_encode($stats['os']) ?>;
const osCtx = document.getElementById('osChart').getContext('2d');
new Chart(osCtx, {
    type: 'doughnut',
    data: {
        labels: osData.map(item => item.os),
        datasets: [{
            data: osData.map(item => item.count),
            backgroundColor: [
                '#10b981',
                '#6366f1',
                '#f59e0b',
                '#ef4444',
                '#8b5cf6'
            ]
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
<?php endif; ?>

// Device chart
<?php if (!empty($stats['devices'])): ?>
const deviceData = <?= json_encode($stats['devices']) ?>;
const deviceCtx = document.getElementById('deviceChart').getContext('2d');
new Chart(deviceCtx, {
    type: 'doughnut',
    data: {
        labels: deviceData.map(item => item.device_type.charAt(0).toUpperCase() + item.device_type.slice(1)),
        datasets: [{
            data: deviceData.map(item => item.count),
            backgroundColor: [
                '#f59e0b',
                '#6366f1',
                '#10b981',
                '#ef4444'
            ]
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
<?php endif; ?>
</script>

<?php include 'includes/admin-footer.php'; ?>
