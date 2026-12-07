<?php
$id = (int)($_GET["id"] ?? 0);

try {
    $db = new Database();
    $db->deleteArtikel($id);
} catch (Throwable $e) {
    // diamkan, tetap redirect
}
header("Location: " . BASE_URL . "/artikel/index");
exit;
