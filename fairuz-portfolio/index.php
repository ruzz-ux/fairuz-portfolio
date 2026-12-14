<?php
require __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Portofolio';
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
require __DIR__ . '/includes/header.php';
?>

<?php if ($flash): ?>
    <div class="flash-wrap container" role="status">
        <div class="flash flash-<?= e($flash['type'] ?? 'info') ?>">
            <span><?= e($flash['message'] ?? '') ?></span>
            <button type="button" class="flash-close" aria-label="Tutup pemberitahuan">×</button>
        </div>
    </div>
<?php endif; ?>

<section class="hero section" id="home">
    <div class="container hero-grid">
        <div class="hero-copy reveal">
            <div class="eyebrow"><span class="status-dot"></span> Halo, selamat datang di portofolio saya</div>
            <p class="hero-kicker">MOHAMMAD FAIRUZ AMRULLAH</p>
            <h1>Merangkai ide,<br><span>membangun</span> karya.</h1>
            <p class="hero-description"><?= e($config['tagline']) ?></p>
            <div class="hero-actions">
                <a class="button button-primary" href="#projects">Lihat proyek <span>↗</span></a>
                <a class="button button-ghost" href="#about">Kenali saya <span>↓</span></a>
            </div>
            <div class="hero-meta">
                <div><span class="meta-line"></span><span><?= e($config['role']) ?></span></div>
                <div><span class="meta-line"></span><span><?= e($config['location']) ?></span></div>
            </div>
        </div>
        <div class="hero-visual reveal" aria-label="Monogram Mohammad Fairuz Amrullah">
            <div class="visual-orbit orbit-one"></div>
            <div class="visual-orbit orbit-two"></div>
            <div class="visual-glow"></div>
            <div class="profile-tile">
                <div class="tile-top"><span>PERSONAL</span><span>PORTFOLIO / 2026</span></div>
                <div class="monogram">M<span>F</span></div>
                <div class="tile-bottom"><span>MOHAMMAD FAIRUZ<br>AMRULLAH</span><span class="tile-arrow">↗</span></div>
            </div>
            <div class="floating-note note-top"><span class="note-icon">✳</span><span>Curious mind<br><b>Always learning</b></span></div>
            <div class="floating-note note-bottom"><span class="note-code">&lt;/&gt;</span><span>Building with<br><b>PHP Native</b></span></div>
            <span class="visual-caption">01 — CREATIVE JOURNEY</span>
        </div>
    </div>
    <div class="container scroll-cue"><span></span> GULIR UNTUK MENJELAJAH</div>
</section>

<section class="intro-strip">
    <div class="container intro-strip-inner">
        <span class="strip-label">FOKUS SAAT INI</span>
        <div class="strip-items"><span>Web Development</span><i>✳</i><span>UI / UX</span><i>✳</i><span>Continuous Learning</span></div>
    </div>
</section>

<section class="section about-section" id="about">
    <div class="container section-grid">
        <div class="section-heading reveal">
            <p class="section-index">01 / TENTANG SAYA</p>
            <h2>Berawal dari rasa ingin tahu<span>.</span></h2>
        </div>
        <div class="about-content reveal">
            <p class="about-lead"><?= e($config['short_bio']) ?></p>
            <p class="body-copy"><?= e($config['about']) ?></p>
            <div class="about-facts">
                <div class="fact"><span class="fact-number">01</span><span><b>Terus belajar</b><small>Mengembangkan kemampuan sedikit demi sedikit.</small></span></div>
                <div class="fact"><span class="fact-number">02</span><span><b>Berani mencoba</b><small>Mendapat pengalaman dari proyek praktik.</small></span></div>
                <div class="fact"><span class="fact-number">03</span><span><b>Berorientasi proses</b><small>Terbuka pada masukan dan perbaikan.</small></span></div>
            </div>
        </div>
    </div>
</section>

<section class="section skills-section" id="skills">
    <div class="container">
        <div class="section-heading centered-heading reveal">
            <p class="section-index">02 / KEAHLIAN</p>
            <h2>Teknologi yang saya pelajari<span>.</span></h2>
            <p class="section-subtitle">Beberapa tools dan teknologi yang saya gunakan dalam proses belajar serta pengerjaan proyek.</p>
        </div>
        <div class="skills-layout">
            <div class="skill-card reveal">
                <div class="skill-card-head"><span class="skill-symbol">⌘</span><span class="skill-count">01 — 04</span></div>
                <h3>Web Development</h3>
                <p>Dasar membangun halaman website dan mengolah data.</p>
                <div class="skill-tags"><span>HTML</span><span>CSS</span><span>JavaScript</span><span>PHP Native</span><span>MySQL</span></div>
            </div>
            <div class="skill-card reveal">
                <div class="skill-card-head"><span class="skill-symbol">▧</span><span class="skill-count">TOOLS</span></div>
                <h3>Tools & Environment</h3>
                <p>Perangkat lunak yang digunakan untuk menulis dan menjalankan proyek.</p>
                <div class="skill-tags"><span>Visual Studio Code</span><span>Laragon</span><span>phpMyAdmin</span></div>
            </div>
            <div class="skill-note reveal">
                <span class="note-star">✳</span>
                <p>Keahlian bukan sekadar daftar teknologi. Yang terpenting adalah kemauan untuk terus belajar dan menggunakannya untuk menyelesaikan masalah.</p>
                <span class="note-signature">— MY LEARNING PRINCIPLE</span>
            </div>
        </div>
    </div>
</section>

<section class="section projects-section" id="projects">
    <div class="container">
        <div class="projects-heading reveal">
            <div class="section-heading">
                <p class="section-index">03 / PROYEK PILIHAN</p>
                <h2>Belajar lewat<br>karya nyata<span>.</span></h2>
            </div>
            <p class="projects-intro">Kumpulan proyek pembelajaran dan latihan yang menjadi bagian dari perjalanan saya di bidang pengembangan website.</p>
        </div>
        <div class="project-list">
            <?php foreach ($config['projects'] as $project): ?>
                <article class="project-card reveal">
                    <div class="project-visual">
                        <div class="project-visual-grid"></div>
                        <span class="project-visual-symbol" aria-hidden="true"><?= e($project['symbol']) ?></span>
                        <span class="project-visual-number">PROJECT <?= e($project['number']) ?></span>
                        <span class="project-visual-corner">↗</span>
                    </div>
                    <div class="project-details">
                        <div class="project-topline"><span><?= e($project['category']) ?></span><span><?= e($project['status']) ?></span></div>
                        <h3><?= e($project['title']) ?></h3>
                        <p><?= e($project['description']) ?></p>
                        <div class="project-stack">
                            <?php foreach ($project['stack'] as $tech): ?><span><?= e($tech) ?></span><?php endforeach; ?>
                        </div>
                    </div>
                    <div class="project-number"><?= e($project['number']) ?></div>
                </article>
            <?php endforeach; ?>
        </div>
        <p class="project-disclaimer">Catatan: daftar proyek dapat kamu ubah melalui file <code>config.php</code>. Tambahkan tautan demo atau repositori setelah proyek dipublikasikan.</p>
    </div>
</section>

<section class="section education-section" id="education">
    <div class="container education-grid">
        <div class="section-heading reveal">
            <p class="section-index">04 / PENDIDIKAN</p>
            <h2>Tempat saya<br>bertumbuh<span>.</span></h2>
        </div>
        <div class="education-card reveal">
            <div class="education-icon">⌂</div>
            <div class="education-info">
                <span class="education-period"><?= e($config['education_period']) ?></span>
                <h3><?= e($config['school']) ?></h3>
                <p><?= e($config['major']) ?></p>
                <span class="education-status"><span class="status-dot"></span> Sedang menempuh pendidikan</span>
            </div>
            <span class="education-arrow">↗</span>
        </div>
    </div>
</section>

<section class="contact-section section" id="contact">
    <div class="container contact-wrap reveal">
        <div class="contact-orb"></div>
        <p class="section-index">05 / HUBUNGI SAYA</p>
        <h2>Punya ide untuk<br><span>dibicarakan?</span></h2>
        <p class="contact-description">Terbuka untuk berbagi pengalaman, berdiskusi, dan menjalin koneksi baru.</p>
        <div class="contact-links">
            <?php if (!empty($config['email'])): ?>
                <a class="contact-link" href="mailto:<?= e($config['email']) ?>"><span>Email</span><b><?= e($config['email']) ?></b><span>↗</span></a>
            <?php else: ?>
                <div class="contact-link contact-unset"><span>Email</span><b>Tambahkan email di config.php</b><span>—</span></div>
            <?php endif; ?>
            <?php if (!empty($config['whatsapp'])): ?>
                <a class="contact-link" href="https://wa.me/<?= e($config['whatsapp']) ?>" target="_blank" rel="noopener noreferrer"><span>WhatsApp</span><b>Mulai percakapan</b><span>↗</span></a>
            <?php else: ?>
                <div class="contact-link contact-unset"><span>WhatsApp</span><b>Tambahkan nomor di config.php</b><span>—</span></div>
            <?php endif; ?>
        </div>
        <div class="social-row">
            <?php foreach (['github' => 'GitHub', 'instagram' => 'Instagram', 'linkedin' => 'LinkedIn'] as $key => $label): ?>
                <?php if (!empty($config['socials'][$key])): ?>
                    <a href="<?= e($config['socials'][$key]) ?>" target="_blank" rel="noopener noreferrer"><?= e($label) ?> <span>↗</span></a>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
        <div class="contact-form-area">
            <div class="form-heading"><span>ATAU KIRIM PESAN</span><small>Pesan akan disimpan secara lokal di folder storage.</small></div>
            <form class="contact-form" action="contact.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                <div class="form-trap" aria-hidden="true"><label for="website">Jangan isi kolom ini</label><input id="website" type="text" name="website" tabindex="-1" autocomplete="off"></div>
                <div class="form-row">
                    <label>Nama<input type="text" name="name" maxlength="80" placeholder="Nama kamu" required></label>
                    <label>Email<input type="email" name="email" maxlength="120" placeholder="nama@email.com" required></label>
                </div>
                <label>Pesan<textarea name="message" rows="4" maxlength="3000" placeholder="Tuliskan pesan kamu..." required></textarea></label>
                <button class="button button-primary form-submit" type="submit">Kirim pesan <span>↗</span></button>
            </form>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
