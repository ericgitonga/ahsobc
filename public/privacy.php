<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy · <?= htmlspecialchars(AHSOBC_SITE_NAME, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/assets/css/main.css">
</head>
<body>
    <header class="site-topbar">
        <a class="site-brand" href="/">
            <img src="/assets/img/obc-logo.jpg" alt="Alliance High School Old Boys Club">
            <span class="site-brand-name">AHSOBC</span>
        </a>
        <nav class="site-nav" aria-label="Main Navigation">
            <a class="site-nav-link" href="/">Home</a>
            <a class="site-nav-link site-nav-cta" href="<?= htmlspecialchars(AHSOBC_GALLERY_PATH, ENT_QUOTES, 'UTF-8') ?>">Centennial Photo Gallery</a>
        </nav>
    </header>

    <main class="card" style="max-width:780px;text-align:left;line-height:1.65;">
        <h1>Privacy Policy</h1>
        <p style="font-size:0.85rem;color:#555;">Issued under Section 29 of the Kenya Data Protection Act, 2019 (No. 24 of 2019) &amp; the Data Protection (General) Regulations, 2021.</p>

        <h2>1. Data Controller &amp; ODPC Registration (s.18, s.29(a))</h2>
        <p>The <strong>Alliance High School Old Boys Club (AHSOBC)</strong> is the data controller for the AHSOBC website and Centennial Photo Gallery archive (<strong>ahsobc.or.ke</strong>). Club secretariat registration with the Office of the Data Protection Commissioner (ODPC) under Section 18 is maintained under institutional governance records.</p>

        <h2>2. Personal Data Collected &amp; Archival Purpose (s.29(b)–(c))</h2>
        <ul>
            <li><strong>Archival Records:</strong> Historical photographs, captions, graduation cohort years, Houses, and verified face-identification tags curated for the Centennial archive.</li>
            <li><strong>Crowdsourcing Submissions (Forms A &amp; B):</strong> Submitter name, email address, caption details, and face-tag notes submitted for archivist moderation.</li>
            <li><strong>Privacy &amp; Takedown Requests (Form C):</strong> Requester name, email address, target item identifier, and objection details.</li>
            <li><strong>Security Logs:</strong> Daily-salted HMAC-SHA256 hashes of client IP addresses used strictly for sliding-window rate limiting (no raw IPs stored).</li>
        </ul>

        <h2>3. Protection of Children's Data (s.33)</h2>
        <p>Submissions involving recent student cohorts (within 3 years of the current calendar year) or anyone who may be under 18 require verified parental or legal guardian consent before processing or publication.</p>

        <h2>4. Access, Face Tags &amp; Bulk API Safeguards (s.25, s.41)</h2>
        <p>Pending face-identification tags remain isolated from the public gallery until approved by an archivist. Direct metadata updates and archival school numbers on the gallery API require an authenticated archivist editor token.</p>

        <h2>5. Cross-Border Hosting &amp; Transfers (s.48)</h2>
        <p>Website hosting is operated via Angryhosting infrastructure and deployment automation runs via GitHub Actions with verified TLS transport. Submitter emails and archival records are protected by strict access controls and encrypted transport.</p>

        <h2>6. Data Retention &amp; Minimization (s.39)</h2>
        <p>Submitter names and email addresses are stored separately from public archival metadata (never duplicated inside <code>payload_json</code>) and are purged from moderated submissions <strong>90 days</strong> after review via automated retention cleanup (<code>omeka/scripts/purge_submitter_pii.php</code>).</p>

        <h2>7. Your Rights &amp; Takedown SLA (ss.26, 40)</h2>
        <p>You may request access (within <strong>7 days</strong>), rectification or erasure (within <strong>14 days</strong>), or immediate quarantine/objection for any archival photograph or tag using <strong>Form C (Kenya DPA Takedown Request)</strong> in the <a href="<?= htmlspecialchars(AHSOBC_GALLERY_PATH, ENT_QUOTES, 'UTF-8') ?>">Centennial Photo Gallery</a>. Form C submissions are immediately flagged as <code>quarantined_dpa</code> pending archivist review.</p>

        <p style="margin-top:1.5rem;"><a href="/">← Back to Home</a> · <a href="<?= htmlspecialchars(AHSOBC_GALLERY_PATH, ENT_QUOTES, 'UTF-8') ?>">Explore Gallery</a></p>
    </main>
</body>
</html>
