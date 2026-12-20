<?php
// Hanya menerima POST, akses sudah dibatasi untuk admin di index.php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        $db = new Database();
        $db->deleteArtikel((int) ($_POST["id"] ?? 0));
    } catch (Throwable $e) {
        error_log($e->getMessage());
    }
}
header("Location: /Lab10Web/artikel/index");
exit;
