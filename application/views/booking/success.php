<section class="success-box">
    <div class="success-pill">Payment confirmed</div>
    <h1 class="success-title">Your ticket is ready.</h1>
    <p class="lead">The booking has been confirmed and the PDF ticket has been sent to your email address.</p>

    <div class="card-grid" style="margin: 22px 0;">
        <div class="stat-card"><strong style="font-size: 20px;">#<?php echo html_escape($booking['booking_code']); ?></strong><span>Booking code</span></div>
        <div class="stat-card"><strong style="font-size: 20px;"><?php echo html_escape($booking['movie_title']); ?></strong><span>Movie</span></div>
        <div class="stat-card"><strong style="font-size: 20px;"><?php echo html_escape(implode(', ', $booking['seats'])); ?></strong><span>Seats</span></div>
    </div>

    <a class="btn" href="<?php echo base_url('/'); ?>">Back to home</a>
</section>
