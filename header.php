<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab10Web - Pemrograman Web</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, -apple-system, sans-serif; background: #f5f7fa; color: #333; line-height: 1.6; }
        .container { max-width: 1100px; margin: 0 auto; padding: 20px; display: flex; gap: 20px; }
        header { background: #2563eb; color: white; padding: 16px 20px; }
        header h1 { font-size: 1.4rem; }
        header a { color: white; text-decoration: none; }
        nav { background: white; border-radius: 8px; padding: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); min-width: 200px; }
        nav a { display: block; padding: 8px 12px; color: #2563eb; text-decoration: none; border-radius: 4px; margin-bottom: 4px; }
        nav a:hover { background: #eff6ff; }
        main { flex: 1; background: white; border-radius: 8px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        h2 { margin-bottom: 16px; color: #1e40af; }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-weight: 600; margin-bottom: 4px; font-size: 0.9rem; }
        input[type="text"], input[type="email"], input[type="password"], textarea {
            width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 1rem;
        }
        input:focus, textarea:focus { outline: none; border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,0.15); }
        button, .btn {
            background: #2563eb; color: white; border: none; padding: 10px 18px; border-radius: 6px;
            cursor: pointer; font-size: 0.95rem; text-decoration: none; display: inline-block;
        }
        button:hover, .btn:hover { background: #1d4ed8; }
        .btn-danger { background: #dc2626; }
        .btn-danger:hover { background: #b91c1c; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { padding: 10px 12px; text-align: left; border-bottom: 1px solid #e5e7eb; }
        th { background: #f8fafc; font-weight: 600; }
        .pesan { padding: 10px 14px; border-radius: 6px; margin-bottom: 16px; }
        .pesan.sukses { background: #dcfce7; color: #166534; }
        .pesan.error { background: #fee2e2; color: #991b1b; }
        .user-info { background: #eff6ff; padding: 12px 16px; border-radius: 6px; margin-bottom: 16px; }
        footer { text-align: center; padding: 20px; color: #6b7280; font-size: 0.9rem; }
    </style>
</head>
<body>
    <header>
        <h1><a href="<?= BASE_URL ?>/artikel/index">praktikum11 — Pemrograman Web</a></h1>
    </header>
    <div class="container">
        <?php include __DIR__ . "/sidebar.php"; ?>
        <main>
