<section class="hero">
    <div class="hero-panel">
        <span class="eyebrow">Movie booking experience</span>
        <h1>Book seats for tonight’s best shows.</h1>
        <p class="hero-copy">Browse the curated movie lineup, compare show timings, pick seats in a clean seat map, and pay securely through Stripe. Your ticket arrives by email with a PDF attachment after payment.</p>
        <div class="hero-actions">
            <a class="btn" href="#movies">Explore movies</a>
            <a class="btn-secondary" href="<?php echo base_url('admin/login'); ?>">Admin login</a>
        </div>
    </div>

    <aside class="hero-aside">
        <div class="hero-stats">
            <div class="stat-card">
                <strong><?php echo count($movies); ?></strong>
                <span>Featured movies</span>
            </div>
            <div class="stat-card">
                <strong><?php echo array_sum(array_map(function ($movie) { return count($movie['shows']); }, $movies)); ?></strong>
                <span>Upcoming shows</span>
            </div>
        </div>
        <ul class="hero-list">
            <li><span>Seat locking</span><strong>Live</strong></li>
            <li><span>Payment gateway</span><strong>Stripe</strong></li>
            <li><span>Ticket delivery</span><strong>Email + PDF</strong></li>
        </ul>
    </aside>
</section>

<section id="movies" class="section-card">
    <div class="section-head">
        <div>
            <h2 class="section-title">Now showing</h2>
            <p class="section-subtitle">Choose a movie and jump directly into the available timing slots.</p>
        </div>
    </div>

    <div class="movie-grid">
        <?php foreach ($movies as $movie): ?>
            <article class="movie-card">
                <img src="<?php echo $movie['poster_url'] ?: 'https://picsum.photos/900/600?random=' . $movie['id']; ?>" alt="<?php echo html_escape($movie['title']); ?> poster">
                <div class="movie-content">
                    <div class="movie-topline">
                        <div>
                            <h3 class="movie-title"><?php echo html_escape($movie['title']); ?></h3>
                            <p class="movie-desc"><?php echo html_escape($movie['description']); ?></p>
                        </div>
                        <span class="meta-pill"><?php echo (int) $movie['duration_minutes']; ?> min</span>
                    </div>

                    <div class="movie-meta">
                        <span class="meta-pill"><?php echo count($movie['shows']); ?> timings</span>
                        <span class="meta-pill">Seamless checkout</span>
                    </div>

                    <div class="timings">
                        <?php if (empty($movie['shows'])): ?>
                            <span class="muted">No upcoming shows</span>
                        <?php else: ?>
                            <?php foreach ($movie['shows'] as $show): ?>
                                <a class="chip" href="<?php echo base_url('booking/seats/' . $show['id']); ?>">
                                    <?php echo date('d M, h:i A', strtotime($show['show_time'])); ?>
                                </a>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
