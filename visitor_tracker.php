<?php
/**
 * Visitor Tracking System
 * Tracks website visitors and their statistics
 */

require_once 'config/config.php';

class VisitorTracker {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Track a visitor visit
     */
    public function trackVisit($pageUrl = null, $referrer = null) {
        try {
            // Get visitor information
            $ip = $this->getClientIP();
            $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
            $sessionId = session_id();
            $pageUrl = $pageUrl ?: ($_SERVER['REQUEST_URI'] ?? '/');

            // Skip tracking for admin, api, and asset requests
            if ($this->shouldSkipTracking($pageUrl)) {
                return;
            }

            // Parse user agent for browser/OS info
            $browserInfo = $this->parseUserAgent($userAgent);

            // Check if this is a unique visitor today
            $isUnique = $this->isUniqueVisitor($ip);

            // Insert visit record
            $stmt = $this->db->prepare("
                INSERT INTO visitors
                (ip_address, user_agent, page_url, referrer, session_id, is_unique, browser, os, device_type)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $ip,
                $userAgent,
                $pageUrl,
                $referrer,
                $sessionId,
                $isUnique ? 1 : 0,
                $browserInfo['browser'],
                $browserInfo['os'],
                $browserInfo['device']
            ]);

            // Update daily stats
            $this->updateDailyStats();

        } catch(Exception $e) {
            // Log error but don't break the page
            error_log("Visitor tracking error: " . $e->getMessage());
        }
    }

    /**
     * Get client IP address
     */
    private function getClientIP() {
        $ipHeaders = [
            'HTTP_CF_CONNECTING_IP',
            'HTTP_CLIENT_IP',
            'HTTP_X_FORWARDED_FOR',
            'HTTP_X_FORWARDED',
            'HTTP_X_CLUSTER_CLIENT_IP',
            'HTTP_FORWARDED_FOR',
            'HTTP_FORWARDED',
            'REMOTE_ADDR'
        ];

        foreach ($ipHeaders as $header) {
            if (!empty($_SERVER[$header])) {
                $ip = $_SERVER[$header];
                // Handle comma-separated IPs (X-Forwarded-For)
                if (strpos($ip, ',') !== false) {
                    $ip = trim(explode(',', $ip)[0]);
                }
                // Validate IP
                if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                    return $ip;
                }
            }
        }

        return $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    }

    /**
     * Check if visitor is unique today
     */
    private function isUniqueVisitor($ip) {
        $today = date('Y-m-d');

        $stmt = $this->db->prepare("
            SELECT COUNT(*) as count FROM visitors
            WHERE ip_address = ? AND DATE(visit_date) = ?
        ");

        $stmt->execute([$ip, $today]);
        $result = $stmt->fetch();

        return $result['count'] == 0;
    }

    /**
     * Parse user agent string
     */
    private function parseUserAgent($userAgent) {
        $browser = 'Unknown';
        $os = 'Unknown';
        $device = 'desktop';

        // Detect mobile
        if (preg_match('/Mobile|Android|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i', $userAgent)) {
            $device = 'mobile';
        } elseif (preg_match('/Tablet|iPad/i', $userAgent)) {
            $device = 'tablet';
        }

        // Detect OS
        if (preg_match('/Windows/i', $userAgent)) {
            $os = 'Windows';
        } elseif (preg_match('/Macintosh|Mac OS X/i', $userAgent)) {
            $os = 'macOS';
        } elseif (preg_match('/Linux/i', $userAgent)) {
            $os = 'Linux';
        } elseif (preg_match('/Android/i', $userAgent)) {
            $os = 'Android';
        } elseif (preg_match('/iPhone|iPad|iPod/i', $userAgent)) {
            $os = 'iOS';
        }

        // Detect browser
        if (preg_match('/Chrome/i', $userAgent) && !preg_match('/Edg|OPR/i', $userAgent)) {
            $browser = 'Chrome';
        } elseif (preg_match('/Firefox/i', $userAgent)) {
            $browser = 'Firefox';
        } elseif (preg_match('/Safari/i', $userAgent) && !preg_match('/Chrome/i', $userAgent)) {
            $browser = 'Safari';
        } elseif (preg_match('/Edg/i', $userAgent)) {
            $browser = 'Edge';
        } elseif (preg_match('/OPR|Opera/i', $userAgent)) {
            $browser = 'Opera';
        } elseif (preg_match('/MSIE|Trident/i', $userAgent)) {
            $browser = 'Internet Explorer';
        }

        return [
            'browser' => $browser,
            'os' => $os,
            'device' => $device
        ];
    }

    /**
     * Check if tracking should be skipped
     */
    private function shouldSkipTracking($url) {
        $skipPatterns = [
            '/admin/',
            '/api/',
            '/assets/',
            '/uploads/',
            '/favicon.ico',
            '/robots.txt',
            '/sitemap.xml'
        ];

        foreach ($skipPatterns as $pattern) {
            if (strpos($url, $pattern) === 0) {
                return true;
            }
        }

        return false;
    }

    /**
     * Update daily statistics
     */
    private function updateDailyStats() {
        $today = date('Y-m-d');

        // Get today's stats
        $stats = $this->getDailyStats($today);

        // Update or insert
        $stmt = $this->db->prepare("
            INSERT INTO visitor_stats (date, total_visits, unique_visitors, page_views)
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
            total_visits = VALUES(total_visits),
            unique_visitors = VALUES(unique_visitors),
            page_views = VALUES(page_views)
        ");

        $stmt->execute([
            $today,
            $stats['total_visits'],
            $stats['unique_visitors'],
            $stats['page_views']
        ]);
    }

    /**
     * Get daily statistics
     */
    public function getDailyStats($date) {
        // Total visits
        $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM visitors WHERE DATE(visit_date) = ?");
        $stmt->execute([$date]);
        $totalVisits = $stmt->fetch()['count'];

        // Unique visitors
        $stmt = $this->db->prepare("SELECT COUNT(DISTINCT ip_address) as count FROM visitors WHERE DATE(visit_date) = ? AND is_unique = 1");
        $stmt->execute([$date]);
        $uniqueVisitors = $stmt->fetch()['count'];

        // Page views (same as total visits for now)
        $pageViews = $totalVisits;

        return [
            'total_visits' => $totalVisits,
            'unique_visitors' => $uniqueVisitors,
            'page_views' => $pageViews
        ];
    }

    /**
     * Get visitor statistics for admin panel
     */
    public function getVisitorStats($days = 30) {
        $startDate = date('Y-m-d', strtotime("-{$days} days"));

        $stats = [];

        // Daily stats for the period
        $stmt = $this->db->prepare("
            SELECT date, total_visits, unique_visitors, page_views
            FROM visitor_stats
            WHERE date >= ?
            ORDER BY date DESC
        ");
        $stmt->execute([$startDate]);
        $stats['daily'] = $stmt->fetchAll();

        // Overall totals
        $stmt = $this->db->prepare("
            SELECT
                COUNT(*) as total_visits,
                COUNT(DISTINCT ip_address) as total_unique,
                COUNT(DISTINCT DATE(visit_date)) as total_days
            FROM visitors
            WHERE visit_date >= ?
        ");
        $stmt->execute([$startDate]);
        $stats['totals'] = $stmt->fetch();

        // Top pages
        $stmt = $this->db->prepare("
            SELECT page_url, COUNT(*) as visits
            FROM visitors
            WHERE visit_date >= ?
            GROUP BY page_url
            ORDER BY visits DESC
            LIMIT 10
        ");
        $stmt->execute([$startDate]);
        $stats['top_pages'] = $stmt->fetchAll();

        // Browser stats
        $stmt = $this->db->prepare("
            SELECT browser, COUNT(*) as count
            FROM visitors
            WHERE visit_date >= ? AND browser != 'Unknown'
            GROUP BY browser
            ORDER BY count DESC
        ");
        $stmt->execute([$startDate]);
        $stats['browsers'] = $stmt->fetchAll();

        // OS stats
        $stmt = $this->db->prepare("
            SELECT os, COUNT(*) as count
            FROM visitors
            WHERE visit_date >= ? AND os != 'Unknown'
            GROUP BY os
            ORDER BY count DESC
        ");
        $stmt->execute([$startDate]);
        $stats['os'] = $stmt->fetchAll();

        // Device stats
        $stmt = $this->db->prepare("
            SELECT device_type, COUNT(*) as count
            FROM visitors
            WHERE visit_date >= ?
            GROUP BY device_type
            ORDER BY count DESC
        ");
        $stmt->execute([$startDate]);
        $stats['devices'] = $stmt->fetchAll();

        return $stats;
    }
}

// Initialize tracking if not in admin area
if (!defined('ADMIN_AREA') && !isset($_GET['no_track'])) {
    $tracker = new VisitorTracker();
    $referrer = $_SERVER['HTTP_REFERER'] ?? null;
    $tracker->trackVisit(null, $referrer);
}
?>
