<?php
$id = (int)($_GET["id"] ?? 0);
$pesan = "";
$tipe  = "";

try {
    $db = new Database();
    $artikel = $db->getArtikelById($id);
} catch (Throwable $e) {
    $artikel = null;
}

if (!$artikel) {
    echo "<div class='pesan error'>Artikel tidak ditemukan.</div>";
    echo "<p><a href='" . BASE_URL . "/artikel/index'>Kembali</a></p>";
    return;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi   = trim($_POST["isi"] ?? "");

    if ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi wajib diisi.";
        $tipe  = "error";
    } else {
        try {
            if ($db->updateArtikel($id, $judul, $isi)) {
                header("Location: " . BASE_URL . "/artikel/index");
                exit;
            } else {
                $pesan = "Gagal mengubah artikel.";
                $tipe  = "error";
            }
        } catch (Throwable $e) {
            $pesan = "Terjadi kesalahan.";
            $tipe  = "error";
        }
    }
}
?>
<h2>Ubah Artikel</h2>
<?php if ($pesan): ?>
    <div class="pesan <?= $tipe ?>"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></div>
<?php endif; ?>
<form method="post">
    <div class="form-group">
        <label>Judul</label>
        <input type="text" name="judul" required value="<?= htmlspecialchars($_POST['judul'] ?? $artikel['judul'], ENT_QUOTES, 'UTF-8') ?>">
    </div>
    <div class="form-group">
        <label>Isi</label>
        <textarea name="isi" rows="6" required><?= htmlspecialchars($_POST['isi'] ?? $artikel['isi'], ENT_QUOTES, 'UTF-8') ?></textarea>
    </div>
    <button type="submit">Update</button>
    <a class="btn" href="<?= BASE_URL ?>/artikel/index" style="background:#6b7280;margin-left:8px">Batal</a>
</form>
