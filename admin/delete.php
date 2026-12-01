<?php
require __DIR__ . '/config.php';

app_require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['admin_flash'] = 'Invalid delete request method.';
    header('Location: index.php');
    exit;
}

$csrfToken = (string) ($_POST['csrf_token'] ?? '');
if (!app_verify_csrf_token($csrfToken)) {
    $_SESSION['admin_flash'] = 'Security token mismatch. Please try again.';
    header('Location: index.php');
    exit;
}

$id = trim((string) ($_POST['id'] ?? ''));

if ($id !== '' && app_delete_lead($id)) {
    $_SESSION['admin_flash'] = 'Lead deleted successfully.';
} else {
    $_SESSION['admin_flash'] = 'Unable to delete lead.';
}

header('Location: index.php');
exit;
