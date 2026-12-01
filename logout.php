<?php
require_once "includes/csrf.php";
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header("Allow: POST");
    exit("Method not allowed.");
}
if (!csrf_is_valid()) {
    http_response_code(403);
    exit("Your session expired. Refresh the page and try again.");
}

$_SESSION = [];
session_destroy();
header("Location: index.php");
exit;