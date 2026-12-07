<?php
$user = Auth::user();
?>
<h2>Dashboard</h2>
<div class="user-info">
    <p><strong>Selamat datang,</strong> <?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?>.</p>
    <p>Email: <?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></p>
    <p>Role: <?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></p>
</div>
<p>
    <a class="btn" href="<?= BASE_URL ?>/artikel/index">Lihat Artikel</a>
    <a class="btn" href="<?= BASE_URL ?>/auth/logout" style="background:#dc2626;margin-left:8px">Logout</a>
</p>
