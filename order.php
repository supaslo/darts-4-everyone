<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: orderform.php');
    exit;
}

function back_with_errors(array $errors, array $old): void
{
    $_SESSION['form_errors'] = $errors;
    unset($old['csrf_token']);
    $_SESSION['form_old'] = $old;
    header('Location: orderform.php');
    exit;
}

// CSRF check.
$token = $_POST['csrf_token'] ?? '';
if (!is_string($token) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
    back_with_errors(['Your session expired. Please try again.'], $_POST);
}

$errors = [];

$size = trim((string) ($_POST['size'] ?? ''));
$collar = trim((string) ($_POST['collar'] ?? ''));
$pocket = trim((string) ($_POST['pocket'] ?? ''));
$front_name = trim((string) ($_POST['front_name'] ?? ''));
$back_name = trim((string) ($_POST['back_name'] ?? ''));
$contact_name = trim((string) ($_POST['contact_name'] ?? ''));
$contact_email = trim((string) ($_POST['contact_email'] ?? ''));
$contact_phone = trim((string) ($_POST['contact_phone'] ?? ''));

if ($size === '') {
    $errors[] = 'Please select a size.';
}
if ($collar === '') {
    $errors[] = "Please select collar type.";
}
if ($pocket === '') {
    $errors[] = "Please select if you want a pocket.";
}
if ($contact_name === '') {
    $errors[] = "Name is required.";
}
if ($contact_phone === '' || !preg_match('/^[0-9()+\-.\s]{7,20}$/', $contact_phone)) {
    $errors[] = 'Please enter a valid phone number.';
}
if ($contact_email === '' || !filter_var($contact_email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}

$pdo = get_db();

if (!empty($errors)) {
    back_with_errors($errors, $_POST);
}

$stmt = $pdo->prepare('
    INSERT INTO orders (size, collar, pocket, front_name, back_name, contact_name, contact_email, contact_phone)
    VALUES (:size, :collar, :pocket, :front_name, :back_name, :contact_name, :contact_email, :contact_phone)
');
$stmt->execute([
    'size' => $size,
    'collar' => $collar,
    'pocket' => $pocket,
    'front_name' => $front_name,
    'back_name' => $back_name,
    'contact_name' => $contact_name,
    'contact_email' => $contact_email,
    'contact_phone' => $contact_phone,
]);

// Rotate the CSRF token after successful use.
unset($_SESSION['csrf_token']);
header('Location: index.html');
exit;
