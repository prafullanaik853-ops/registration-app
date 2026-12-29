<?php
header('Content-Type: application/json');

function fail($code, $errors) {
    http_response_code($code);
    echo json_encode(['errors' => $errors]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail(405, ['Only POST is allowed.']);

function field($key) {
    $v = $_POST[$key] ?? '';
    return is_string($v) ? trim($v) : '';
}

$name = field('name');     $email = field('email');
$phone = field('phone');   $dob = field('dob');
$gender = field('gender'); $course = field('course');
$address = field('address');

// Server-side validation (never trust the browser)
$errors = [];
if (!preg_match("/^[\p{L}\p{M} .'-]{1,60}$/u", $name)) $errors[] = 'Enter a valid name.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email.';
if (!preg_match('/^[6-9][0-9]{9}$/', $phone)) $errors[] = 'Enter a valid 10-digit mobile number.';
$d = DateTime::createFromFormat('Y-m-d', $dob);
if (!$d || $d->format('Y-m-d') !== $dob || $d > new DateTime()) $errors[] = 'Enter a valid date of birth.';
if (!in_array($gender, ['Female', 'Male', 'Other'], true)) $errors[] = 'Select a gender.';
if (!in_array($course, ['BCA', 'MCA', 'B.Tech', 'M.Tech'], true)) $errors[] = 'Select a course.';
if ($address === '' || strlen($address) > 800) $errors[] = 'Enter an address.';
if ($errors) fail(422, $errors);

echo json_encode([
    'id' => 'REG-' . strtoupper(bin2hex(random_bytes(3))),
    'data' => [
        'Full name' => $name, 'Email' => $email, 'Mobile' => $phone,
        'Date of birth' => $d->format('d-m-Y'), 'Gender' => $gender,
        'Course' => $course, 'Address' => $address,
    ],
]);
