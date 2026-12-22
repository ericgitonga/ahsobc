<?php
/**
 * Purges expired submitter PII (submitter_name, submitter_email) from moderated
 * collecting_submissions rows older than 90 days (Kenya DPA 2019 s.39, AHS-06).
 *
 * Usage:
 *   php omeka/scripts/purge_submitter_pii.php [days=90]
 */

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/public/includes/crowdsourcing_guard.php';
require_once dirname(__DIR__, 2) . '/public/includes/headless_gallery.php';

$days = isset($argv[1]) && ctype_digit((string) $argv[1]) ? max(1, (int) $argv[1]) : 90;
$conn = ahsobc_open_archive_db(
    getenv('AHSOBC_ARCHIVE_DB') ?: null,
    dirname(__DIR__) . '/config/database.ini'
);

$purged = ahsobc_purge_expired_submitter_pii($conn['pdo'], $days);
echo "Purged submitter PII from {$purged} moderated submission(s) older than {$days} days.\n";
