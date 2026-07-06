<!DOCTYPE html>
<html>
<head>
    <title>SEO Audit Tool</title>
</head>
<body>

<h2>Start SEO Audit</h2>

<?php if (session()->getFlashdata('error')): ?>
    <p style="color:red"><?= session()->getFlashdata('error') ?></p>
<?php endif; ?>

<form method="post" action="<?= site_url('start') ?>">
    <?= csrf_field() ?>

    <input type="url" name="url" placeholder="https://example.com" required>
    <br><br>

    <input type="number" name="depth" value="2" min="1" max="5">
    <br><br>

    <button type="submit">Start Audit</button>
</form>

</body>
</html>