<?php
$pageTitle = 'Settings - Admin Panel';
require_once '../config/config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('/admin/login.php');
}

$db = Database::getInstance()->getConnection();

// Handle settings update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_settings'])) {
    foreach ($_POST['settings'] as $key => $value) {
        $stmt = $db->prepare("
            INSERT INTO settings (setting_key, setting_value) 
            VALUES (?, ?) 
            ON DUPLICATE KEY UPDATE setting_value = ?
        ");
        $stmt->execute([$key, $value, $value]);
    }
    $_SESSION['success_message'] = 'Settings updated successfully';
    redirect('/admin/settings.php');
}

// Get current settings
$stmt = $db->query("SELECT * FROM settings");
$settingsData = $stmt->fetchAll();
$settings = [];
foreach ($settingsData as $setting) {
    $settings[$setting['setting_key']] = $setting['setting_value'];
}

include 'includes/admin-header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1"><i class="fas fa-cog me-2"></i>Settings</h2>
            <p class="text-muted mb-0">Configure platform settings</p>
        </div>
    </div>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= $_SESSION['success_message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>

    <form method="POST">
        <div class="row">
            <!-- General Settings -->
            <div class="col-md-6 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>General Settings</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Site Name</label>
                            <input type="text" name="settings[site_name]" class="form-control" 
                                   value="<?= htmlspecialchars($settings['site_name'] ?? 'Aditi Yoga') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Site Tagline</label>
                            <input type="text" name="settings[site_tagline]" class="form-control" 
                                   value="<?= htmlspecialchars($settings['site_tagline'] ?? 'Transform Your Life Through Yoga') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Contact Email</label>
                            <input type="email" name="settings[contact_email]" class="form-control" 
                                   value="<?= htmlspecialchars($settings['contact_email'] ?? 'info@aditiyoga.com') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Contact Phone</label>
                            <input type="text" name="settings[contact_phone]" class="form-control" 
                                   value="<?= htmlspecialchars($settings['contact_phone'] ?? '+91 1234567890') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea name="settings[address]" class="form-control" rows="3"><?= htmlspecialchars($settings['address'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Email Settings -->
            <div class="col-md-6 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-envelope me-2"></i>Email Settings</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">SMTP Host</label>
                            <input type="text" name="settings[smtp_host]" class="form-control" 
                                   value="<?= htmlspecialchars($settings['smtp_host'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">SMTP Port</label>
                            <input type="text" name="settings[smtp_port]" class="form-control" 
                                   value="<?= htmlspecialchars($settings['smtp_port'] ?? '587') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">SMTP Username</label>
                            <input type="text" name="settings[smtp_username]" class="form-control" 
                                   value="<?= htmlspecialchars($settings['smtp_username'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">SMTP Password</label>
                            <input type="password" name="settings[smtp_password]" class="form-control" 
                                   value="<?= htmlspecialchars($settings['smtp_password'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">From Email</label>
                            <input type="email" name="settings[from_email]" class="form-control" 
                                   value="<?= htmlspecialchars($settings['from_email'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">From Name</label>
                            <input type="text" name="settings[from_name]" class="form-control" 
                                   value="<?= htmlspecialchars($settings['from_name'] ?? 'Aditi Yoga') ?>">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Settings -->
            <div class="col-md-6 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-credit-card me-2"></i>Payment Settings</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Currency</label>
                            <select name="settings[currency]" class="form-select">
                                <option value="INR" <?= ($settings['currency'] ?? 'INR') === 'INR' ? 'selected' : '' ?>>INR (₹)</option>
                                <option value="USD" <?= ($settings['currency'] ?? '') === 'USD' ? 'selected' : '' ?>>USD ($)</option>
                                <option value="EUR" <?= ($settings['currency'] ?? '') === 'EUR' ? 'selected' : '' ?>>EUR (€)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Razorpay Key ID</label>
                            <input type="text" name="settings[razorpay_key]" class="form-control" 
                                   value="<?= htmlspecialchars($settings['razorpay_key'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Razorpay Secret</label>
                            <input type="password" name="settings[razorpay_secret]" class="form-control" 
                                   value="<?= htmlspecialchars($settings['razorpay_secret'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tax Rate (%)</label>
                            <input type="number" name="settings[tax_rate]" class="form-control" step="0.01"
                                   value="<?= htmlspecialchars($settings['tax_rate'] ?? '18') ?>">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Social Media -->
            <div class="col-md-6 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-share-alt me-2"></i>Social Media</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label"><i class="fab fa-facebook me-2"></i>Facebook URL</label>
                            <input type="url" name="settings[facebook_url]" class="form-control" 
                                   value="<?= htmlspecialchars($settings['facebook_url'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><i class="fab fa-instagram me-2"></i>Instagram URL</label>
                            <input type="url" name="settings[instagram_url]" class="form-control" 
                                   value="<?= htmlspecialchars($settings['instagram_url'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><i class="fab fa-twitter me-2"></i>Twitter URL</label>
                            <input type="url" name="settings[twitter_url]" class="form-control" 
                                   value="<?= htmlspecialchars($settings['twitter_url'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><i class="fab fa-youtube me-2"></i>YouTube URL</label>
                            <input type="url" name="settings[youtube_url]" class="form-control" 
                                   value="<?= htmlspecialchars($settings['youtube_url'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><i class="fab fa-linkedin me-2"></i>LinkedIn URL</label>
                            <input type="url" name="settings[linkedin_url]" class="form-control" 
                                   value="<?= htmlspecialchars($settings['linkedin_url'] ?? '') ?>">
                        </div>
                    </div>
                </div>
            </div>

            <!-- SEO Settings -->
            <div class="col-md-12 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-search me-2"></i>SEO Settings</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Meta Description</label>
                                <textarea name="settings[meta_description]" class="form-control" rows="3"><?= htmlspecialchars($settings['meta_description'] ?? '') ?></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Meta Keywords</label>
                                <textarea name="settings[meta_keywords]" class="form-control" rows="3"><?= htmlspecialchars($settings['meta_keywords'] ?? '') ?></textarea>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Google Analytics ID</label>
                            <input type="text" name="settings[google_analytics]" class="form-control" 
                                   value="<?= htmlspecialchars($settings['google_analytics'] ?? '') ?>">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-end">
            <button type="submit" name="update_settings" class="btn btn-primary btn-lg">
                <i class="fas fa-save me-2"></i>Save Settings
            </button>
        </div>
    </form>
</div>

<?php include 'includes/admin-footer.php'; ?>
