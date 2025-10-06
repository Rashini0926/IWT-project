<!DOCTYPE html>
<html>
    <header>
    <link rel="stylesheet" href="styles/footerStyle.css">
    <link rel="stylesheet" href="styles/headerStyle.css">
    <link rel="stylesheet" href="styles/terms.css">


    </header>
   <body>
   <?php
   include_once 'header2.php';
?>
        <div class="terms-section">
            <h2>Terms and Services</h2>
            <p>By making a reservation, guests agree to provide accurate and valid information,
                 including contact details and payment information. Reservations are subject to availability,
                  and the hotel reserves the right to modify or cancel bookings in case of unforeseen circumstances. 
                  A valid ID and credit card must be presented at check-in, and a deposit may be required for incidentals.
                  By making a reservation, guests agree to provide accurate and valid information,including contact details and payment information. Reservations are subject to availability,
                   and the hotel reserves the right to modify or cancel bookings in case of unforeseen circumstances. 
                   A valid ID and credit card must be presented at check-in, and a deposit may be required for incidentals.</p>
            
            <h2>Conditions</h2>
            <p>Cancellations made within the specified time frame (usually 24-48 hours before check-in) will receive a full refund. 
                Late cancellations or no-shows may incur charges up to the full cost of the reservation. Refunds, if applicable, will be processed within 7-10 business days,
                 depending on the payment method used.Cancellations made within the specified time 
                frame (usually 24-48 hours before check-in) will receive a full refund. Late cancellations or no-shows may incur charges up to the full cost of the reservation.
                Refunds, if applicable, will be processed within 7-10 business days, depending on the payment method used.</p>

            <div class="agreement">
                <input type="checkbox" id="agree" name="agree">
                <label for="agree">I agree to the terms and conditions</label>
            </div>
            
            <div class="action-buttons">
                <button class="decline-btn">Decline</button>
                <button class="accept-btn">Accept the Terms</button>
            </div>
        </div>
        </section>
</body>
<?php
   include_once 'footer2.php';
?>
        <script src="js/terms.js"></script>

 </body>

</html>