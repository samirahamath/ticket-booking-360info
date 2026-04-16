<div class="page-head">
    <div>
        <span class="eyebrow">Seat selection</span>
        <h1 class="page-title"><?php echo html_escape($show['movie_title']); ?></h1>
        <p class="lead">Show time: <?php echo date('d M Y, h:i A', strtotime($show['show_time'])); ?> · Price per seat: Rs. <?php echo number_format((float) $show['price'], 2); ?></p>
    </div>
</div>

<div class="seat-shell">
    <form class="page-card" method="post" action="<?php echo base_url('booking/checkout'); ?>">
        <input type="hidden" name="show_id" value="<?php echo (int) $show['id']; ?>">

        <div class="section-head" style="margin-bottom: 12px;">
            <div>
                <h2 class="form-heading">Select seats</h2>
                <p class="section-subtitle">Booked seats are disabled automatically to prevent double booking.</p>
            </div>
        </div>

        <div class="seat-grid">
            <?php foreach ($layout['rows'] as $row): ?>
                <?php for ($i = 1; $i <= $layout['seats_per_row']; $i++): ?>
                    <?php $code = $row . $i; $is_booked = in_array($code, $booked); ?>
                    <label class="seat <?php echo $is_booked ? 'booked' : ''; ?>">
                        <input type="checkbox" name="seat_codes[]" value="<?php echo $code; ?>" <?php echo $is_booked ? 'disabled' : ''; ?>>
                        <span><?php echo $code; ?></span>
                    </label>
                <?php endfor; ?>
            <?php endforeach; ?>
        </div>

        <div style="margin-top: 22px;">
            <h3 class="form-heading" style="font-size: 20px; margin-bottom: 12px;">Your details</h3>
            <div class="form-grid">
                <input type="text" name="customer_name" placeholder="Your name" required>
                <input type="email" name="customer_email" placeholder="Email address" required>
                <input type="text" name="customer_phone" placeholder="Phone number" required>
            </div>
            <button class="btn" type="submit">Continue to payment</button>
        </div>
    </form>

    <aside class="booking-summary">
        <h3 class="summary-title">Booking summary</h3>
        <ul class="summary-list">
            <li><span>Movie</span><strong><?php echo html_escape($show['movie_title']); ?></strong></li>
            <li><span>Show time</span><strong><?php echo date('d M, h:i A', strtotime($show['show_time'])); ?></strong></li>
            <li><span>Price</span><strong>Rs. <?php echo number_format((float) $show['price'], 2); ?></strong></li>
            <li><span>Seat map</span><strong><?php echo count($layout['rows']) * (int) $layout['seats_per_row']; ?> seats</strong></li>
        </ul>
        <p class="small-note" style="margin-top: 16px; line-height: 1.6;">Choose at least one available seat, then proceed to Stripe checkout. After payment, a PDF ticket is emailed automatically.</p>
    </aside>
</div>
