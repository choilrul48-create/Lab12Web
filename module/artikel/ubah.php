<?php
$pesan = "";
$artikel = null;
$id = (int) ($_GET["id"] ?? 0);

try {
    $db = new Database();
    $artikel = $db->findArtikel($id);

    if ($artikel && $_SERVER["REQUEST_METHOD"] === "POST") {
        $artikel["judul"] = trim($_POST["judul"] ?? "");
        $artikel["isi"] = trim($_POST["isi"] ?? "");

        if ($artikel["judul"] === "" || $artikel["isi"] === "") {
            $pesan = "Judul dan isi wajib diisi.";
        } elseif ($db->updateArtikel($id, $artikel["judul"], $artikel["isi"])) {
            header("Location: /Lab10Web/artikel/index");
            exit;
        } else {
            $pesan = "Data gagal diubah.";
        }
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    $pesan = "Terjadi kesalahan pada database.";
}

if (!$artikel) {
    http_response_code(404);
    echo "<h2>Artikel tidak ditemukan</h2>";
    return;
}

$form = new Form("", "Simpan Perubahan");
$form->addField("judul", "Judul", "text", [], $artikel["judul"]);
$form->addField("isi", "Isi", "textarea", [], $artikel["isi"]);
?>
<h2>Ubah Artikel</h2>
<p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php $form->displayForm(); ?>
