<?php
$pesan = "";
$judul = "";
$isi = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi = trim($_POST["isi"] ?? "");

    if ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi wajib diisi.";
    } else {
        try {
            $db = new Database();
            if ($db->insertArtikel($judul, $isi)) {
                header("Location: /Lab10Web/artikel/index");
                exit;
            }
            $pesan = "Data gagal disimpan.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat menyimpan data.";
        }
    }
}

$form = new Form("", "Simpan");
$form->addField("judul", "Judul", "text", [], $judul);
$form->addField("isi", "Isi", "textarea", [], $isi);
?>
<h2>Tambah Artikel</h2>
<p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php $form->displayForm(); ?>
