<div class="page-head">
    <div>
        <span class="eyebrow">Secure checkout</span>
        <h1 class="page-title">Review and pay</h1>
        <p class="lead">You will be redirected to Stripe to complete the payment securely.</p>
    </div>
</div>

<div class="seat-shell">
    <section class="page-card">
        <h2 class="form-heading">Booking details</h2>
        <div class="card-grid" style="margin-top: 18px;">
            <div class="stat-card"><strong style="font-size: 22px;">#<?php echo html_escape($booking['booking_code']); ?></strong><span>Booking code</span></div>
            <div class="stat-card"><strong style="font-size: 22px;">Rs. <?php echo number_format((float) $booking['total_amount'], 2); ?></strong><span>Total amount</span></div>
        </div>

        <div style="margin-top: 18px;" class="summary-list">
            <div class="section-card" style="padding: 18px; box-shadow: none; background: rgba(255,255,255,0.7);">
                <div><strong>Movie</strong><br><span class="muted"><?php echo html_escape($booking['movie_title']); ?></span></div>
                <div style="margin-top: 12px;"><strong>Show time</strong><br><span class="muted"><?php echo date('d M Y, h:i A', strtotime($booking['show_time'])); ?></span></div>
                <div style="margin-top: 12px;"><strong>Seats</strong><br><span class="muted"><?php echo html_escape(implode(', ', $booking['seats'])); ?></span></div>
            </div>
        </div>

        <button id="payNow" class="btn" type="button" style="margin-top: 20px;">Pay with Stripe</button>
    </section>

    <aside class="booking-summary">
        <h3 class="summary-title">What happens next</h3>
        <ul class="summary-list">
            <li><span>1</span><strong>Payment via Stripe</strong></li>
            <li><span>2</span><strong>Booking marked paid</strong></li>
            <li><span>3</span><strong>PDF ticket emailed</strong></li>
        </ul>
        <p class="small-note" style="margin-top: 16px; line-height: 1.6;">If payment succeeds, your ticket is generated automatically and sent to your inbox with the PDF attached.</p>
    </aside>
</div>

<script>
document.getElementById('payNow').addEventListener('click', async function () {
    this.disabled = true;
    this.textContent = 'Opening Stripe...';
    const response = await fetch('<?php echo base_url('payment/create-session/' . $booking['id']); ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' }
    });
    const data = await response.json();
    if (data.url) {
        window.location.href = data.url;
    } else {
        this.disabled = false;
        this.textContent = 'Pay with Stripe';
        alert('Unable to start payment session');
    }
});
</script>
