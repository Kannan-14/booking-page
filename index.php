<?php
/**
 * ================================================================
 * index.php
 * Landing page + Booking Form for the Tour & Travels Booking
 * Management System.
 * ================================================================
 */
session_start();

// Pull any validation errors / old input passed back from book.php
$errors   = $_SESSION['errors']    ?? [];
$old      = $_SESSION['old_input'] ?? [];
unset($_SESSION['errors'], $_SESSION['old_input']);

// Helper to safely re-fill form fields after a failed submission
function old($key, $old) {
    return isset($old[$key]) ? htmlspecialchars($old[$key]) : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TravelEase | Tour &amp; Travels Booking</title>

<!-- Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<!-- Custom Stylesheet -->
<link rel="stylesheet" href="style.css">
</head>
<body>

<!-- ============ HEADER ============ -->
<header class="header">
    <div class="container header-inner">
        <div class="logo"><i class="fas fa-plane-departure"></i> TravelEase</div>

        <nav class="navbar" id="navbar">
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#packages">Packages</a></li>
                <li><a href="#destinations">Destinations</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>

        <div class="hamburger" id="hamburger">
            <span></span><span></span><span></span>
        </div>
    </div>
</header>

<!-- ============ HERO ============ -->
<section class="hero" id="home">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1>Discover Your Next Adventure</h1>
        <p>Book your dream vacation with the best travel experts.</p>
        <a href="#booking" class="btn btn-primary">Book Now <i class="fas fa-arrow-right"></i></a>
    </div>
</section>

<!-- ============ PACKAGES ============ -->
<section class="packages" id="packages">
    <div class="container">
        <h2 class="section-title">Our Travel Packages</h2>
        <p class="section-subtitle">Choose a package that fits your style and budget — every trip is crafted with care.</p>

        <div class="package-grid">
            <div class="package-card">
                <div class="package-icon"><i class="fas fa-suitcase-rolling"></i></div>
                <h3>Standard</h3>
                <p>Comfortable stays &amp; guided tours for budget travellers.</p>
                <div class="package-price">₹15,000 <span>/ adult</span></div>
            </div>
            <div class="package-card">
                <div class="package-icon"><i class="fas fa-hotel"></i></div>
                <h3>Deluxe</h3>
                <p>Upgraded hotels with select premium experiences.</p>
                <div class="package-price">₹25,000 <span>/ adult</span></div>
            </div>
            <div class="package-card">
                <div class="package-icon"><i class="fas fa-crown"></i></div>
                <h3>Premium</h3>
                <p>4-star luxury with private transfers &amp; curated dining.</p>
                <div class="package-price">₹35,000 <span>/ adult</span></div>
            </div>
            <div class="package-card">
                <div class="package-icon"><i class="fas fa-gem"></i></div>
                <h3>Luxury</h3>
                <p>5-star resorts, exclusive access &amp; personal concierge.</p>
                <div class="package-price">₹50,000 <span>/ adult</span></div>
            </div>
        </div>
    </div>
</section>

<!-- ============ DESTINATIONS ============ -->
<section class="destinations" id="destinations">
    <div class="container">
        <h2 class="section-title">Popular Destinations</h2>
        <p class="section-subtitle">From tropical beaches to snow-capped mountains — pick your paradise.</p>

        <div class="destination-grid">
            <?php
            // name => unsplash image url (replace with your own images/xyz.jpg if you prefer)
            $destinations = [
                'Goa'       => 'https://images.unsplash.com/photo-1512343879784-a960bf40e7f2?auto=format&fit=crop&w=500&q=70',
                'Manali'    => 'https://images.unsplash.com/photo-1626621341517-bbf3d9990a23?auto=format&fit=crop&w=500&q=70',
                'Kashmir'   => 'https://images.unsplash.com/photo-1566837945700-30057527ade0?auto=format&fit=crop&w=500&q=70',
                'Dubai'     => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?auto=format&fit=crop&w=500&q=70',
                'Thailand'  => 'https://images.unsplash.com/photo-1552465011-b4e21bf6e79a?auto=format&fit=crop&w=500&q=70',
                'Singapore' => 'https://images.unsplash.com/photo-1525625293386-3f8f99389edd?auto=format&fit=crop&w=500&q=70',
                'Maldives'  => 'https://images.unsplash.com/photo-1514282401047-d79a71a590e8?auto=format&fit=crop&w=500&q=70',
                'Bali'      => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=500&q=70',
            ];
            foreach ($destinations as $name => $img) {
                echo '<div class="destination-card">
                        <img src="' . $img . '" alt="' . $name . '" loading="lazy">
                        <div class="destination-overlay"><h4>' . $name . '</h4></div>
                      </div>';
            }
            ?>
        </div>
    </div>
</section>

<!-- ============ BOOKING FORM ============ -->
<section class="booking-section" id="booking">
    <div class="container">
        <h2 class="section-title">Book Your Trip</h2>
        <p class="section-subtitle">Fill in the details below and our travel experts will confirm your booking shortly.</p>

        <div class="booking-card">

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <strong><i class="fas fa-circle-exclamation"></i> Please fix the following errors:</strong>
                    <ul>
                        <?php foreach ($errors as $err): ?>
                            <li><?= htmlspecialchars($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form class="form-grid" id="bookingForm" action="book.php" method="POST" novalidate>

                <!-- Full Name -->
                <div class="form-group">
                    <label for="fullname"><i class="fas fa-user"></i> Full Name</label>
                    <input type="text" id="fullname" name="fullname" placeholder="Enter your full name"
                           value="<?= old('fullname', $old) ?>" pattern="[A-Za-z\s]{3,100}"
                           title="Name should be 3-100 letters" required>
                </div>

                <!-- Mobile Number -->
                <div class="form-group">
                    <label for="mobile"><i class="fas fa-phone"></i> Mobile Number</label>
                    <input type="tel" id="mobile" name="mobile" placeholder="10-digit mobile number"
                           value="<?= old('mobile', $old) ?>" pattern="[0-9]{10}"
                           title="Enter a valid 10-digit mobile number" required>
                </div>

                <!-- Email Address -->
                <div class="form-group">
                    <label for="email"><i class="fas fa-envelope"></i> Email Address</label>
                    <input type="email" id="email" name="email" placeholder="you@example.com"
                           value="<?= old('email', $old) ?>" required>
                </div>

                <!-- Destination -->
                <div class="form-group">
                    <label for="destination"><i class="fas fa-map-location-dot"></i> Destination</label>
                    <select id="destination" name="destination" required>
                        <option value="" disabled <?= old('destination',$old)==''?'selected':'' ?>>Select destination</option>
                        <?php foreach (['Goa','Manali','Kashmir','Dubai','Thailand','Singapore','Maldives','Bali'] as $d): ?>
                            <option value="<?= $d ?>" <?= old('destination',$old)===$d?'selected':'' ?>><?= $d ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Package Type -->
                <div class="form-group">
                    <label for="package_name"><i class="fas fa-box-open"></i> Package Type</label>
                    <select id="package_name" name="package_name" required>
                        <option value="" disabled <?= old('package_name',$old)==''?'selected':'' ?>>Select package</option>
                        <option value="Standard" data-price="15000" <?= old('package_name',$old)==='Standard'?'selected':'' ?>>Standard — ₹15,000/adult</option>
                        <option value="Deluxe" data-price="25000" <?= old('package_name',$old)==='Deluxe'?'selected':'' ?>>Deluxe — ₹25,000/adult</option>
                        <option value="Premium" data-price="35000" <?= old('package_name',$old)==='Premium'?'selected':'' ?>>Premium — ₹35,000/adult</option>
                        <option value="Luxury" data-price="50000" <?= old('package_name',$old)==='Luxury'?'selected':'' ?>>Luxury — ₹50,000/adult</option>
                    </select>
                </div>

                <!-- Departure Date -->
                <div class="form-group">
                    <label for="departure_date"><i class="fas fa-plane-departure"></i> Departure Date</label>
                    <input type="date" id="departure_date" name="departure_date"
                           value="<?= old('departure_date', $old) ?>" required>
                </div>

                <!-- Return Date -->
                <div class="form-group">
                    <label for="return_date"><i class="fas fa-plane-arrival"></i> Return Date</label>
                    <input type="date" id="return_date" name="return_date"
                           value="<?= old('return_date', $old) ?>" required>
                    <span class="field-hint" id="dateHint"></span>
                </div>

                <!-- Adults -->
                <div class="form-group">
                    <label for="adults"><i class="fas fa-person"></i> Adults</label>
                    <div class="counter-group">
                        <button type="button" class="counter-btn" data-target="adults" data-step="-1">−</button>
                        <input type="number" id="adults" name="adults" min="1" max="20"
                               value="<?= old('adults',$old) ?: 1 ?>" required>
                        <button type="button" class="counter-btn" data-target="adults" data-step="1">+</button>
                    </div>
                </div>

                <!-- Children -->
                <div class="form-group">
                    <label for="children"><i class="fas fa-child"></i> Children</label>
                    <div class="counter-group">
                        <button type="button" class="counter-btn" data-target="children" data-step="-1">−</button>
                        <input type="number" id="children" name="children" min="0" max="20"
                               value="<?= old('children',$old) ?: 0 ?>" required>
                        <button type="button" class="counter-btn" data-target="children" data-step="1">+</button>
                    </div>
                </div>

                <!-- Pickup Location -->
                <div class="form-group">
                    <label for="pickup_location"><i class="fas fa-location-dot"></i> Pickup Location</label>
                    <input type="text" id="pickup_location" name="pickup_location"
                           placeholder="Eg. Mumbai Airport" value="<?= old('pickup_location', $old) ?>" required>
                </div>

                <!-- Payment Method -->
                <div class="form-group">
                    <label for="payment_method"><i class="fas fa-credit-card"></i> Payment Method</label>
                    <select id="payment_method" name="payment_method" required>
                        <option value="" disabled <?= old('payment_method',$old)==''?'selected':'' ?>>Select payment method</option>
                        <?php foreach (['Cash','UPI','Credit Card','Debit Card','Net Banking'] as $p): ?>
                            <option value="<?= $p ?>" <?= old('payment_method',$old)===$p?'selected':'' ?>><?= $p ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Special Request -->
                <div class="form-group full">
                    <label for="special_request"><i class="fas fa-comment-dots"></i> Special Request</label>
                    <textarea id="special_request" name="special_request"
                              placeholder="Any special requirements? (optional)"><?= old('special_request', $old) ?></textarea>
                </div>

                <!-- Total Amount (live calculated) -->
                <div class="total-box">
                    <span class="label"><i class="fas fa-calculator"></i> Estimated Total Amount</span>
                    <span class="amount" id="totalDisplay">₹0</span>
                </div>
                <input type="hidden" id="total_amount" name="total_amount" value="0">

                <!-- Terms & Conditions -->
                <div class="form-group full terms-group">
                    <input type="checkbox" id="terms" name="terms" required>
                    <label for="terms">I agree to the <a href="#">Terms &amp; Conditions</a> and cancellation policy.</label>
                </div>

                <!-- Submit -->
                <button type="submit" class="btn btn-primary btn-block submit-btn" id="submitBtn">
                    <span class="btn-text"><i class="fas fa-paper-plane"></i> Confirm Booking</span>
                    <span class="spinner"></span>
                </button>

            </form>
        </div>
    </div>
</section>

<!-- ============ ABOUT ============ -->
<section class="about" id="about">
    <div class="container">
        <h2 class="section-title">Why Travel With Us</h2>
        <p>TravelEase has been curating unforgettable journeys for over a decade. Our expert
        planners, handpicked stays and 24x7 support make sure every trip is smooth, safe and
        truly memorable.</p>

        <div class="about-stats">
            <div class="stat"><h3>12+</h3><p>Years of Experience</p></div>
            <div class="stat"><h3>25K+</h3><p>Happy Travellers</p></div>
            <div class="stat"><h3>50+</h3><p>Destinations</p></div>
            <div class="stat"><h3>4.9★</h3><p>Average Rating</p></div>
        </div>
    </div>
</section>

<!-- ============ FOOTER ============ -->
<footer class="footer" id="contact">
    <div class="container footer-grid">
        <div>
            <div class="footer-logo"><i class="fas fa-plane-departure"></i> TravelEase</div>
            <p>Your trusted partner for curated tours, honeymoon packages, and luxury getaways
            across the globe.</p>
            <div class="social-icons">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
            </div>
        </div>
        <div>
            <h4>Quick Links</h4>
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#packages">Packages</a></li>
                <li><a href="#destinations">Destinations</a></li>
                <li><a href="#about">About</a></li>
            </ul>
        </div>
        <div>
            <h4>Destinations</h4>
            <ul>
                <li><a href="#destinations">Goa</a></li>
                <li><a href="#destinations">Dubai</a></li>
                <li><a href="#destinations">Maldives</a></li>
                <li><a href="#destinations">Bali</a></li>
            </ul>
        </div>
        <div>
            <h4>Contact Us</h4>
            <p><i class="fas fa-location-dot"></i> 123 Travel Street, Mumbai, India</p>
            <p><i class="fas fa-phone"></i> +91 98765 43210</p>
            <p><i class="fas fa-envelope"></i> support@travelease.com</p>
        </div>
    </div>
    <div class="footer-bottom">
        &copy; <?= date('Y') ?> TravelEase. All Rights Reserved.
    </div>
</footer>

<!-- ============ SCRIPTS ============ -->
<script>
// ---------- Mobile navigation toggle ----------
const hamburger = document.getElementById('hamburger');
const navbar = document.getElementById('navbar');
hamburger.addEventListener('click', () => navbar.classList.toggle('active'));

document.querySelectorAll('.navbar a').forEach(link => {
    link.addEventListener('click', () => navbar.classList.remove('active'));
});

// ---------- Date validation: return date can't be before departure ----------
const departureInput = document.getElementById('departure_date');
const returnInput = document.getElementById('return_date');
const dateHint = document.getElementById('dateHint');

// Prevent selecting a departure date in the past
const today = new Date().toISOString().split('T')[0];
departureInput.setAttribute('min', today);

function syncReturnMin() {
    if (departureInput.value) {
        returnInput.setAttribute('min', departureInput.value);
        if (returnInput.value && returnInput.value < departureInput.value) {
            returnInput.value = '';
            dateHint.textContent = 'Return date cannot be before departure date.';
            dateHint.style.color = '#dc3545';
        } else {
            dateHint.textContent = '';
        }
    }
}
departureInput.addEventListener('change', syncReturnMin);
returnInput.addEventListener('change', () => {
    if (departureInput.value && returnInput.value < departureInput.value) {
        dateHint.textContent = 'Return date cannot be before departure date.';
        dateHint.style.color = '#dc3545';
        returnInput.value = '';
    } else {
        dateHint.textContent = '';
    }
});

// ---------- Adults / Children counter buttons ----------
document.querySelectorAll('.counter-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const target = document.getElementById(btn.dataset.target);
        const step = parseInt(btn.dataset.step, 10);
        const min = parseInt(target.min || 0, 10);
        const max = parseInt(target.max || 99, 10);
        let val = (parseInt(target.value, 10) || 0) + step;
        if (val < min) val = min;
        if (val > max) val = max;
        target.value = val;
        calculateTotal();
    });
});

// ---------- Live total amount calculation ----------
const packageSelect = document.getElementById('package_name');
const adultsInput = document.getElementById('adults');
const childrenInput = document.getElementById('children');
const totalDisplay = document.getElementById('totalDisplay');
const totalHidden = document.getElementById('total_amount');

function calculateTotal() {
    const selectedOption = packageSelect.options[packageSelect.selectedIndex];
    const price = parseFloat(selectedOption ? selectedOption.dataset.price : 0) || 0;
    const adults = parseInt(adultsInput.value, 10) || 0;
    const children = parseInt(childrenInput.value, 10) || 0;

    const total = (price * adults) + (price * 0.5 * children);
    totalDisplay.textContent = '₹' + total.toLocaleString('en-IN');
    totalHidden.value = total;
}

[packageSelect, adultsInput, childrenInput].forEach(el => {
    el.addEventListener('input', calculateTotal);
    el.addEventListener('change', calculateTotal);
});
calculateTotal(); // initial run

// ---------- Loading animation on submit ----------
const bookingForm = document.getElementById('bookingForm');
const submitBtn = document.getElementById('submitBtn');

bookingForm.addEventListener('submit', function (e) {
    if (!bookingForm.checkValidity()) {
        return; // let native validation messages show
    }
    submitBtn.classList.add('loading');
    submitBtn.disabled = true;
});
</script>

</body>
</html>
