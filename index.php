<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/views.php';

$flash = pull_flash();

if (is_post_request()) {
    try {
        verify_csrf();

        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $message = trim((string) ($_POST['message'] ?? ''));

        if ($name === '' || $message === '') {
            throw new RuntimeException('Please complete every required contact field.');
        }

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new RuntimeException('Please enter a valid contact email address.');
        }

        persist_contact_message($name, $email, $message);
        flash('success', 'Thank you. Your message has been recorded successfully.');
        redirect('index.php#contact');
    } catch (RuntimeException $exception) {
        $flash = [
            'type' => 'error',
            'message' => $exception->getMessage(),
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(APP_NAME); ?> | Smart Coffee Storage Monitoring</title>
    <meta name="description" content="Professional coffee storage monitoring with live sensing, reporting, and role-based dashboards.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="<?= e(asset_url('css/app.css')); ?>">
</head>
<body>
<div class="loader" data-loader>Loading <?= e(APP_NAME); ?>...</div>
<?php render_public_nav(); ?>

<main class="site-main">
    <section class="hero reveal">
        <article class="hero-panel panel">
            <p class="eyebrow">Warehouse intelligence</p>
            <h1>Protect coffee quality with clearer visibility and faster response.</h1>
            <p class="hero-copy">yieldGUARD brings temperature and humidity monitoring, live reporting, and role-based oversight into one maintainable workflow for farmers, managers, and administrators.</p>
            <div class="hero-badges">
                <span class="badge">Live sensor polling</span>
                <span class="badge">Role-based dashboards</span>
                <span class="badge">Exportable reports</span>
            </div>
            <div class="hero-actions" style="margin-top: 1.6rem;">
                <a class="button" href="<?= e(app_url('login.php')); ?>">Open secure portal</a>
                <a class="button button-outline" href="#features">Explore features</a>
            </div>
        </article>
        <aside class="hero-aside">
            <article class="panel stat-card">
                <strong>24/7</strong>
                <p>Continuous environmental tracking for critical storage conditions.</p>
            </article>
            <article class="panel stat-card">
                <strong>3 Roles</strong>
                <p>Tailored views for farmers, warehouse managers, and administrators.</p>
            </article>
            <article class="panel stat-card">
                <strong>CSV + PDF</strong>
                <p>Operational reporting that is simple to export and share.</p>
            </article>
        </aside>
    </section>

    <section class="section reveal">
        <div class="stat-grid">
            <article class="panel stat-card">
                <strong>99%</strong>
                <p>Clearer visibility into storage performance and alerting.</p>
            </article>
            <article class="panel stat-card">
                <strong>8640+</strong>
                <p>Potential daily samples when running at short polling intervals.</p>
            </article>
            <article class="panel stat-card">
                <strong>2 Core Metrics</strong>
                <p>Temperature and humidity tracked in one lightweight workflow.</p>
            </article>
            <article class="panel stat-card">
                <strong>1 Platform</strong>
                <p>Landing page, authentication, dashboards, and exports aligned.</p>
            </article>
        </div>
    </section>

    <section class="section reveal" id="features">
        <p class="eyebrow">Core features</p>
        <h2 class="section-title">Built for dependable operations, not just demos.</h2>
        <p class="section-copy">The project now follows a more maintainable PHP structure, with shared assets, centralized helpers, role-aware access checks, and cleaner front-end behavior.</p>
        <div class="feature-grid">
            <article class="panel card">
                <span class="feature-icon"><i class="fa-solid fa-temperature-three-quarters"></i></span>
                <h3>Live temperature tracking</h3>
                <p>Warehouse heat conditions are sampled continuously and surfaced in clear dashboard cards and charts.</p>
            </article>
            <article class="panel card">
                <span class="feature-icon"><i class="fa-solid fa-droplet"></i></span>
                <h3>Humidity oversight</h3>
                <p>Moisture trends are monitored alongside configured thresholds to support faster intervention.</p>
            </article>
            <article class="panel card">
                <span class="feature-icon"><i class="fa-solid fa-shield-halved"></i></span>
                <h3>Role-based access</h3>
                <p>Each user type lands in a dashboard shaped around the same professional UI foundation.</p>
            </article>
            <article class="panel card">
                <span class="feature-icon"><i class="fa-solid fa-chart-line"></i></span>
                <h3>Visual analytics</h3>
                <p>Short-term trends are available immediately through responsive charting and status indicators.</p>
            </article>
            <article class="panel card">
                <span class="feature-icon"><i class="fa-solid fa-file-arrow-down"></i></span>
                <h3>Reporting exports</h3>
                <p>CSV and printable PDF output make it easier to share evidence and archive readings.</p>
            </article>
            <article class="panel card">
                <span class="feature-icon"><i class="fa-solid fa-comments"></i></span>
                <h3>Guided assistant prompts</h3>
                <p>A lightweight advisor panel answers operational questions using the latest fetched readings.</p>
            </article>
        </div>
    </section>

    <section class="section reveal" id="benefits">
        <p class="eyebrow">Why it matters</p>
        <h2 class="section-title">A cleaner project structure improves both delivery and trust.</h2>
        <div class="highlights-grid">
            <article class="panel card media-card">
                <img src="<?= e(app_url('images/advanced.png')); ?>" alt="Advanced system overview">
            </article>
            <article class="panel card">
                <h3>Professional baseline</h3>
                <p>The application now separates shared PHP helpers, reusable front-end assets, and page-specific responsibilities more cleanly.</p>
                <h3>Safer workflows</h3>
                <p>Authentication, redirects, form validation, and CSRF protection are handled more consistently across the project.</p>
                <h3>Better maintainability</h3>
                <p>Repeated code has been reduced so future UI and logic changes can be made once and propagated predictably.</p>
            </article>
        </div>
    </section>

    <section class="section reveal" id="team">
        <p class="eyebrow">Project team</p>
        <h2 class="section-title">A multidisciplinary group behind the monitoring workflow.</h2>
        <div class="team-grid">
            <article class="panel team-card">
                <img src="<?= e(app_url('images/red pp.jpg')); ?>" alt="Justin Arwai">
                <h3>Justin Arwai</h3>
                <p>Project Lead and Software Developer</p>
            </article>
            <article class="panel team-card">
                <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&amp;fit=crop&amp;w=800&amp;q=80" alt="Kiiza David">
                <h3>Kiiza David</h3>
                <p>Embedded Systems Engineer</p>
            </article>
            <article class="panel team-card">
                <img src="<?= e(app_url('images/NELSON.JPEG')); ?>" alt="Kusiima Nelson">
                <h3>Kusiima Nelson</h3>
                <p>Hardware Design Specialist</p>
            </article>
            <article class="panel team-card">
                <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&amp;fit=crop&amp;w=800&amp;q=80" alt="Gracious Tenywa">
                <h3>Gracious Tenywa</h3>
                <p>AI and Data Analyst</p>
            </article>
            <article class="panel team-card">
                <img src="<?= e(app_url('images/JONARD.JPEG')); ?>" alt="Jonard Mbalibula">
                <h3>Jonard Mbalibula</h3>
                <p>Documentation and QA Officer</p>
            </article>
            <article class="panel team-card">
                <img src="<?= e(app_url('images/group.png')); ?>" alt="Project collaboration">
                <h3>Systems Collaboration</h3>
                <p>Integrated work across embedded hardware, sensing, and reporting.</p>
            </article>
            <article class="panel team-card">
                <img src="<?= e(app_url('images/group2.jpg')); ?>" alt="Project team">
                <h3>Implementation Team</h3>
                <p>Focused on warehouse monitoring, quality assurance, and documentation.</p>
            </article>
        </div>
    </section>

    <section class="section reveal" id="contact">
        <p class="eyebrow">Contact</p>
        <h2 class="section-title">Send the team a message.</h2>
        <p class="section-copy">Messages submitted here are recorded locally for follow-up, which makes the page useful during development without depending on a mail server.</p>
        <article class="panel auth-card">
            <?php render_flash_banner($flash); ?>
            <form method="post" class="form-grid">
                <?= csrf_input(); ?>
                <div class="input-group">
                    <label for="name">Name</label>
                    <input id="name" name="name" type="text" required>
                </div>
                <div class="input-group">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" required>
                </div>
                <div class="input-group">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" required></textarea>
                </div>
                <div class="inline-row">
                    <p>Phone: +256 761 038 550</p>
                    <button type="submit" class="button">Send message</button>
                </div>
            </form>
        </article>
    </section>
</main>

<?php render_site_footer(); ?>
<script src="<?= e(asset_url('js/site.js')); ?>"></script>
</body>
</html>
