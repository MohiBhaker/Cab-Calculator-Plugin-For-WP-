<?php

add_shortcode('tour_calculator_new', function() {
ob_start();

$cabs = get_field('cab_list', 'option');
$pickup_locations = get_field('pickup_locations', 'option');
$tours_list = get_field('tours_list', 'option');
?>
<style>
.calculator {
    margin: auto;
}

.calculator h2 {
    text-align: center;
    color: #222;
}

.calculator .form-group {
    margin-bottom: 15px;
}

.calculator select,
.calculator input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 8px;
    box-sizing: border-box;
}

/* placeholder styles for wide browser support (mobile included) */
.calculator input::placeholder {
    color: #999 !important;
    opacity: 1 !important;
}

.calculator input::-webkit-input-placeholder {
    color: #999 !important;
}

.calculator input:-ms-input-placeholder {
    color: #999 !important;
}

.submit-btn {
    width: 100%;
    padding: 12px;
    background: #fff !important;
    color: #000 !important;
    border: 2px solid #222;
    font-size: 16px;
    border-radius: 100px;
    cursor: pointer;
}

.submit-btn:hover,
.call-button:hover,
.close-button:hover {
    background: #222 !important;
    color: #fff !important;
}

.modal {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.6);
    justify-content: center;
    align-items: center;
    z-index: 999;
}

#resultModal .modal-content {
    background: #000;
    padding: 20px;
    border-radius: 15px;
    max-width: 90%;
    text-align: center;
    color: #fff;
}

#resultModal img#resImage {
    height: 240px;
    width: auto;
    border-radius: 10px;
    margin-bottom: 10px;
}

.buttons {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-top: 10px;
}

.call-button,
.close-button {
    padding: 10px 20px;
    border-radius: 100px;
    font-size: 16px;
    border: 2px solid #222;
}

.call-button {
    background: #fff;
    color: #222;
}

.close-button {
    background: #222 !important;
    color: #fff;
}

span.flatpickr-day.selected {
    background: #222 !important;
    border-color: #222 !important;
}

.calculator input,
.calculator select {
    background: transparent !important;
}

/* small screens - ensure placeholder text contrasts if background changes */
@media (max-width: 480px) {

    .calculator input,
    .calculator select {
        font-size: 16px;
    }
}
</style>

<div class="calculator">
    <h2>Quick Price Calculator</h2>

    <div class="form-group">
        <select id="tour" required>
            <option value="">-- Tour Packages --</option>
            <?php if ( $tours_list ) : ?>
            <?php foreach ( $tours_list as $tour_item ) : 
          if ( empty( $tour_item['tour_name'] ) ) continue;
          $tour_name = $tour_item['tour_name'];
        ?>
            <option value="<?php echo esc_attr( $tour_name ); ?>">
                <?php echo esc_html( $tour_name ); ?>
            </option>
            <?php endforeach; ?>
            <?php endif; ?>
        </select>
    </div>

    <div class="form-group">
        <select id="pickup" required>
            <option value="">-- Pickup Location --</option>
            <?php if ( $pickup_locations ) : ?>
            <?php foreach ( $pickup_locations as $pickup_item ) : 
          if ( empty( $pickup_item['pickup_name'] ) ) continue;
          $pickup_name = $pickup_item['pickup_name'];
        ?>
            <option value="<?php echo esc_attr( $pickup_name ); ?>">
                <?php echo esc_html( $pickup_name ); ?>
            </option>
            <?php endforeach; ?>
            <?php endif; ?>
        </select>
    </div>

    <div class="form-group">
        <select id="cab" required>
            <option value="">-- Select Cab --</option>
            <?php if ($cabs): foreach ($cabs as $cab):
        $image_url = '';
        if (isset($cab['cab_image']) && is_array($cab['cab_image']) && isset($cab['cab_image']['url'])) {
          $image_url = esc_url($cab['cab_image']['url']);
        } elseif (is_string($cab['cab_image'])) {
          $image_url = esc_url($cab['cab_image']);
        }
      ?>
            <option value="<?= esc_attr($cab['cab_name']); ?>" data-price="<?= esc_attr($cab['price_per_day']); ?>"
                data-image="<?= esc_attr($image_url); ?>">
                <?= esc_html($cab['cab_name']); ?>
            </option>
            <?php endforeach; endif; ?>
        </select>
    </div>

    <div class="form-group"><input type="text" id="name" placeholder="Your Name" required /></div>
    <div class="form-group"><input type="text" id="phone" placeholder="Phone No." required pattern="[0-9]{10}"
            title="Enter 10-digit phone number" /></div>
    <div class="form-group"><input type="email" id="email" placeholder="Email Id" required /></div>
    <div class="form-group"><input type="number" id="persons" placeholder="No. of Persons" required min="1" /></div>

    <div class="form-group"><input type="text" id="pickupDate" placeholder="Pickup Date" required autocomplete="off" />
    </div>
    <div class="form-group"><input type="text" id="dropDate" placeholder="Drop Date" required autocomplete="off" />
    </div>

    <button class="submit-btn" id="calculateBtn">Get Estimate</button>
</div>

<div class="modal" id="resultModal">
    <div class="modal-content">
        <h3>🚖 Booking Summary</h3>
        <img id="resImage" src="https://via.placeholder.com/400x240?text=No+Image" alt="Cab Image" />
        <p><strong>Tour:</strong> <span id="resTour"></span></p>
        <p><strong>Pickup:</strong> <span id="resPickup"></span></p>
        <p><strong>Car:</strong> <span id="resCar"></span></p>
        <p><strong>Persons:</strong> <span id="resPersons"></span></p>
        <p><strong>Days:</strong> <span id="resDays"></span></p>
        <h3>Estimated Price: ₹<span id="resPrice"></span></h3>
        <div class="buttons">
            <button id="popup-call" class="call-button" onclick="window.location.href='tel:+916283179997'">📞
                +91-6283-179-997</button>
            <button id="close-button" class="close-button"
                onclick="document.getElementById('resultModal').style.display='none'">Close</button>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
jQuery(document).ready(function($) {
    // Force placeholders visible on mobile and prevent readonly behavior
    $('#pickupDate, #dropDate').prop('readonly', false);

    const fpOptions = {
        dateFormat: "Y-m-d",
        minDate: "today",
        allowInput: true,
        disableMobile: true, // ✅ Force Flatpickr UI even on mobile to keep placeholders visible
        onReady: function(selectedDates, dateStr, instance) {
            try {
                instance._input.removeAttribute('readonly');
            } catch (e) {}
        }
    };

    // Initialize Flatpickr for both date fields
    flatpickr("#pickupDate", fpOptions);
    flatpickr("#dropDate", fpOptions);

    // Handle button click
    $('#calculateBtn').on('click', function(e) {
        e.preventDefault();

        let valid = true;
        $('.calculator select[required], .calculator input[required]').each(function() {
            if (!$(this).val()) {
                valid = false;
                $(this).css('border-color', 'red');
            } else {
                $(this).css('border-color', '#ccc');
            }
        });

        if (!valid) {
            alert('⚠️ Please fill in all required fields correctly.');
            return;
        }

        calculate();
    });

    // Main calculate + send function
    window.calculate = function() {
        const cabSelect = $('#cab')[0];
        const selected = cabSelect.options[cabSelect.selectedIndex];
        const cabImage = selected?.dataset?.image || 'https://via.placeholder.com/400x240?text=No+Image';
        const cab = cabSelect.value;
        const pricePerDay = parseFloat(selected?.dataset?.price) || 0;
        const persons = +$('#persons').val();
        const pickup = $('#pickup').val();
        const tour = $('#tour').val();

        const pickupDateStr = $('#pickupDate').val();
        const dropDateStr = $('#dropDate').val();
        const pickupDateObj = new Date(pickupDateStr);
        const dropDateObj = new Date(dropDateStr);
        const days = Math.ceil((dropDateObj - pickupDateObj) / (1000 * 60 * 60 * 24));

        if (isNaN(days) || days <= 0) {
            return alert("⚠️ Please select valid pickup and drop dates.");
        }

        const total = pricePerDay * days;
        const name = $('#name').val();
        const phone = $('#phone').val();
        const email = $('#email').val();

        // Update modal content
        $('#resImage').attr('src', cabImage).attr('alt', cab);
        $('#resTour').text(tour);
        $('#resPickup').text(pickup);
        $('#resCar').text(cab);
        $('#resPersons').text(persons);
        $('#resDays').text(days);
        $('#resPrice').text(total);

        $('#resultModal').css('display', 'flex');

        // Send all data to admin email via AJAX
        $.post(
            '<?php echo admin_url('admin-ajax.php'); ?>', {
                action: 'send_tour_booking',
                tour,
                pickup,
                cab,
                persons,
                pickupDate: pickupDateStr,
                dropDate: dropDateStr,
                days,
                total,
                name,
                phone,
                email
            }
        ).done(function(response) {
            console.log('Booking response:', response);
        }).fail(function() {
            console.error('Ajax request failed');
        });
    };
});
</script>

<?php
    return ob_get_clean();
});