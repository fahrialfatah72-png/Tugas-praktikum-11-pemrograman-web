<?php
$pesan = "";
$tipe  = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi   = trim($_POST["isi"] ?? "");

    if ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi wajib diisi.";
        $tipe  = "error";
    } else {
        try {
            $db = new Database();
            if ($db->insertArtikel($judul, $isi)) {
                header("Location: " . BASE_URL . "/artikel/index");
                exit;
            } else {
                $pesan = "Gagal menambahkan artikel.";
                $tipe  = "error";
            }
        } catch (Throwable $e) {
            $pesan = "Terjadi kesalahan: " . $e->getMessage();
            $tipe  = "error";
        }
    }
}
?>
<h2>Tambah Artikel</h2>
<?php if ($pesan): ?>
    <div class="pesan <?= $tipe ?>"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></div>
<?php endif; ?>
<form method="post">
    <div class="form-group">
        <label>Judul</label>
        <input type="text" name="judul" required value="<?= htmlspecialchars($_POST['judul'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
    </div>
    <div class="form-group">
        <label>Isi</label>
        <textarea name="isi" rows="6" required><?= htmlspecialchars($_POST['isi'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
    </div>
    <button type="submit">Simpan</button>
    <a class="btn" href="<?= BASE_URL ?>/artikel/index" style="background:#6b7280;margin-left:8px">Batal</a>
</form>
