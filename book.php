<?php
/**
 * ================================================================
 * book.php
 * Receives booking form data, validates it, and inserts it into
 * the `bookings` table using a prepared statement (SQL-injection safe).
 * ================================================================
 */
session_start();
require_once 'config.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$errors = [];

/* ----------------------------------------------------------------
   1. Collect + sanitize raw input
   ---------------------------------------------------------------- */
$fullname        = trim($_POST['fullname'] ?? '');
$mobile          = trim($_POST['mobile'] ?? '');
$email           = trim($_POST['email'] ?? '');
$destination     = trim($_POST['destination'] ?? '');
$package_name    = trim($_POST['package_name'] ?? '');
$departure_date  = trim($_POST['departure_date'] ?? '');
$return_date     = trim($_POST['return_date'] ?? '');
$adults          = trim($_POST['adults'] ?? '');
$children        = trim($_POST['children'] ?? '');
$pickup_location = trim($_POST['pickup_location'] ?? '');
$special_request = trim($_POST['special_request'] ?? '');
$payment_method  = trim($_POST['payment_method'] ?? '');
$terms           = isset($_POST['terms']);

// Keep a copy so index.php can refill the form if validation fails
$_SESSION['old_input'] = $_POST;

/* ----------------------------------------------------------------
   2. Whitelists (must match the <select> options in index.php)
   ---------------------------------------------------------------- */
$allowedDestinations = ['Goa','Manali','Kashmir','Dubai','Thailand','Singapore','Maldives','Bali'];
$allowedPayments     = ['Cash','UPI','Credit Card','Debit Card','Net Banking'];
$packagePrices       = ['Standard' => 15000, 'Deluxe' => 25000, 'Premium' => 35000, 'Luxury' => 50000];

/* ----------------------------------------------------------------
   3. Validation
   ---------------------------------------------------------------- */

// Full Name
if ($fullname === '' || !preg_match('/^[A-Za-z\s]{3,100}$/', $fullname)) {
    $errors[] = 'Please enter a valid full name (letters only, 3-100 characters).';
}

// Mobile Number
if ($mobile === '' || !preg_match('/^[0-9]{10}$/', $mobile)) {
    $errors[] = 'Please enter a valid 10-digit mobile number.';
}

// Email
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}

// Destination
if (!in_array($destination, $allowedDestinations, true)) {
    $errors[] = 'Please select a valid destination.';
}

// Package
if (!array_key_exists($package_name, $packagePrices)) {
    $errors[] = 'Please select a valid package type.';
}

// Dates
$today = date('Y-m-d');
$depDateObj = DateTime::createFromFormat('Y-m-d', $departure_date);
$retDateObj = DateTime::createFromFormat('Y-m-d', $return_date);

if (!$depDateObj || $departure_date < $today) {
    $errors[] = 'Please select a valid departure date (today or later).';
}
if (!$retDateObj) {
    $errors[] = 'Please select a valid return date.';
}
if ($depDateObj && $retDateObj && $return_date < $departure_date) {
    $errors[] = 'Return date cannot be before the departure date.';
}

// Adults / Children
if (!ctype_digit((string)$adults) || (int)$adults < 1 || (int)$adults > 20) {
    $errors[] = 'Number of adults must be between 1 and 20.';
}
if (!ctype_digit((string)$children) || (int)$children < 0 || (int)$children > 20) {
    $errors[] = 'Number of children must be between 0 and 20.';
}

// Pickup Location
if ($pickup_location === '' || strlen($pickup_location) > 150) {
    $errors[] = 'Please enter a valid pickup location.';
}

// Special Request (optional, just cap length)
if (strlen($special_request) > 1000) {
    $errors[] = 'Special request must be under 1000 characters.';
}

// Payment Method
if (!in_array($payment_method, $allowedPayments, true)) {
    $errors[] = 'Please select a valid payment method.';
}

// Terms & Conditions
if (!$terms) {
    $errors[] = 'You must agree to the Terms & Conditions to proceed.';
}

/* ----------------------------------------------------------------
   4. If validation failed, bounce back to the form with errors
   ---------------------------------------------------------------- */
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    header('Location: index.php#booking');
    exit;
}

/* ----------------------------------------------------------------
   5. Recalculate total amount server-side (never trust client value)
   ---------------------------------------------------------------- */
$adults   = (int) $adults;
$children = (int) $children;
$pricePerAdult = $packagePrices[$package_name];
$total_amount  = ($pricePerAdult * $adults) + ($pricePerAdult * 0.5 * $children);

/* ----------------------------------------------------------------
   6. Insert into database using a prepared statement
   ---------------------------------------------------------------- */
$sql = "INSERT INTO bookings
        (fullname, mobile, email, destination, package_name, departure_date, return_date,
         adults, children, pickup_location, special_request, payment_method, total_amount)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    $_SESSION['errors'] = ['Something went wrong while preparing your booking. Please try again.'];
    header('Location: index.php#booking');
    exit;
}

mysqli_stmt_bind_param(
    $stmt,
    'sssssssiisssd',
    $fullname,
    $mobile,
    $email,
    $destination,
    $package_name,
    $departure_date,
    $return_date,
    $adults,
    $children,
    $pickup_location,
    $special_request,
    $payment_method,
    $total_amount
);

if (mysqli_stmt_execute($stmt)) {
    // Success — clear old input and redirect to confirmation page
    unset($_SESSION['old_input']);
    $_SESSION['booking_success'] = [
        'fullname'      => $fullname,
        'destination'   => $destination,
        'package_name'  => $package_name,
        'total_amount'  => $total_amount,
    ];
    mysqli_stmt_close($stmt);
    header('Location: success.php');
    exit;
} else {
    $_SESSION['errors'] = ['Booking could not be saved: ' . mysqli_error($conn)];
    mysqli_stmt_close($stmt);
    header('Location: index.php#booking');
    exit;
}
