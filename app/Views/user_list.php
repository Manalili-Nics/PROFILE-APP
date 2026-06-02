<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #0d1117;
            color: #e6edf3;
            min-height: 100vh;
            padding: 2rem;
        }
        h1 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: #e6edf3;
        }
        .upload-form {
            background: #161b22;
            border: 1px solid #30363d;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .upload-form input[type="file"] {
            color: #e6edf3;
            font-size: 14px;
        }
        .upload-form button {
            background: #3b82f6;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 8px 20px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }
        .upload-form button:hover { background: #2563eb; }
        .errors {
            background: #fceaea;
            color: #7a1d1d;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
            font-size: 14px;
        }
        .user-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .user-card {
            background: #161b22;
            border: 1px solid #30363d;
            border-radius: 12px;
            padding: 1rem;
            text-align: center;
        }
        .user-card img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: .75rem;
            border: 2px solid #30363d;
        }
        .user-card .name {
            font-size: 14px;
            font-weight: 600;
            color: #e6edf3;
            margin-bottom: .25rem;
        }
        .user-card .email {
            font-size: 11px;
            color: #8b949e;
        }
        .pager {
            display: flex;
            gap: 8px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .pager a, .pager span {
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            background: #161b22;
            border: 1px solid #30363d;
            color: #e6edf3;
        }
        .pager a:hover { background: #3b82f6; border-color: #3b82f6; }
        .pager .active { background: #3b82f6; border-color: #3b82f6; }
    </style>
</head>
<body>
    <h1>👤 User Profile & Picture Upload</h1>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="errors">
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <p><?= esc($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="upload-form">
        <?= form_open_multipart('user/upload') ?>
            <input type="file" name="avatar" required>
            <button type="submit">Upload</button>
        <?= form_close() ?>
    </div>

    <div class="user-grid">
        <?php foreach ($users as $user): ?>
            <div class="user-card">
                <img src="<?= base_url('uploads/' . $user['avatar']) ?>" alt="avatar">
                <div class="name"><?= esc($user['name']) ?></div>
                <div class="email"><?= esc($user['email']) ?></div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="pager">
        <?= $pager->links() ?>
    </div>

</body>
</html>