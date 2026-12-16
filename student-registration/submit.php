<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

function clean($v) { return trim(strip_tags((string)$v)); }
function e($v) { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }

$fullName = clean($_POST['fullName'] ?? '');
$dob      = clean($_POST['dob'] ?? '');
$gender   = clean($_POST['gender'] ?? '');
$phone    = clean($_POST['phone'] ?? '');
$email    = clean($_POST['email'] ?? '');
$address  = clean($_POST['address'] ?? '');
$course   = clean($_POST['course'] ?? '');
$year     = clean($_POST['year'] ?? '');
$hobbies  = isset($_POST['hobbies']) && is_array($_POST['hobbies'])
            ? array_map('clean', $_POST['hobbies']) : [];

$allowedCourses = ['B.Tech Computer Science','B.Tech Electronics','B.Sc Mathematics','BBA','BCA','MCA','MBA'];
$allowedHobbies = ['Reading','Sports','Music','Coding','Art'];
$errors = [];

if (!preg_match("/^[A-Za-z][A-Za-z .'-]{1,59}$/", $fullName)) $errors['fullName'] = 'Enter a valid full name.';
$d = DateTime::createFromFormat('Y-m-d', $dob);
if (!$d || $d->format('Y-m-d') !== $dob || $d > new DateTime()) $errors['dob'] = 'Enter a valid date of birth.';
if (!in_array($gender, ['Male','Female','Other'], true)) $errors['gender'] = 'Select a gender.';
if (!preg_match('/^[6-9]\d{9}$/', $phone)) $errors['phone'] = 'Enter a valid 10-digit mobile number.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email address.';
if (mb_strlen($address) < 10 || mb_strlen($address) > 300) $errors['address'] = 'Address must be 10 to 300 characters.';
if (!in_array($course, $allowedCourses, true)) $errors['course'] = 'Select a valid course.';
if (!in_array($year, ['2026','2027'], true)) $errors['year'] = 'Select a valid year.';
$hobbies = array_values(array_intersect($hobbies, $allowedHobbies));

if ($errors) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Please correct the errors below.', 'errors' => $errors]);
    exit;
}

date_default_timezone_set('Asia/Kolkata');
$regNo = 'STU' . date('Y') . str_pad((string)random_int(1, 99999), 5, '0', STR_PAD_LEFT);
$submitted = date('d M Y, h:i A');
$dobNice = $d->format('d M Y');
$hobbyText = $hobbies ? implode(', ', $hobbies) : 'None selected';

$rows = [
    'Registration number' => $regNo,
    'Full name'           => $fullName,
    'Date of birth'       => $dobNice,
    'Gender'              => $gender,
    'Phone'               => $phone,
    'Email'               => $email,
    'Address'             => nl2br(e($address), false),
    'Course'              => $course,
    'Year of admission'   => $year,
    'Hobbies'             => $hobbyText,
];

$html  = '<div class="result-head"><h2>Registration successful</h2>';
$html .= '<p>Submitted on ' . e($submitted) . '</p></div><table>';
foreach ($rows as $label => $value) {
    // Address is already escaped and converted via nl2br; escape the rest.
    $cell = ($label === 'Address') ? $value : e($value);
    $html .= '<tr><th>' . e($label) . '</th><td>' . $cell . '</td></tr>';
}
$html .= '</table><div class="result-foot">'
       . '<button type="button" id="printBtn">Print</button>'
       . '<button type="button" id="newBtn" class="ghost">Register another student</button></div>';

echo json_encode(['success' => true, 'html' => $html]);
