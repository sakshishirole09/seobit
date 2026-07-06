<!DOCTYPE html>
<html>
<head>
    <title>SEO Report</title>
    <style>
        body { font-family: Arial; }
        table { border-collapse: collapse; width: 100%; font-size: 12px; }
        th, td { border: 1px solid #ccc; padding: 8px; }
        th { background: #f4f4f4; }
        .good { color: green; font-weight: bold; }
        .avg { color: orange; font-weight: bold; }
        .bad { color: red; font-weight: bold; }
        .box { padding:10px; background:#f4f4f4; margin-bottom:10px; }
    </style>
</head>
<body>

<h2>SEO Audit Report</h2>

<?php if (session()->getFlashdata('success')): ?>
    <p style="color:green"><?= session()->getFlashdata('success') ?></p>
<?php endif; ?>

<!-- ✅ SUMMARY -->
<div class="box">
    <strong>Total Pages Crawled:</strong> <?= $total_pages ?> |
    <strong>Avg SEO Score:</strong> <?= round($avg_score) ?> |
    <strong>Avg Performance:</strong> <?= round($avg_performance) ?>
</div>

<div style="overflow:auto; max-height:600px;">
<table>
    <tr>
        <th>URL</th>
        <th>Title</th>
        <th>Meta</th>
        <th>H1</th>
        <th>Words</th>
        <th>Images</th>
        <th>Missing ALT</th>
        <th>Internal</th>
        <th>External</th>
        <th>Broken</th>
        <th>Depth</th>
        <th>HTTPS</th>
        <th>Schema</th>
        <th>OG</th>
        <th>Twitter</th>
        <th>Mobile</th>
        <th>Performance</th>
        <th>SEO Score</th>
    </tr>

    <?php foreach ($report as $row): ?>
    <tr>
        <td><?= esc($row['url']) ?></td>
        <td><?= esc($row['title']) ?></td>
        <td><?= esc($row['meta_description']) ?></td>
        <td><?= esc($row['h1']) ?></td>
        <td><?= $row['word_count'] ?></td>
        <td><?= $row['images'] ?></td>
        <td><?= $row['images_without_alt'] ?></td>
        <td><?= $row['internal_links'] ?></td>
        <td><?= $row['external_links'] ?></td>
        <td><?= $row['broken_links'] ?></td>
        <td><?= $row['depth'] ?></td>
        <td><?= $row['https'] ? 'Yes' : 'No' ?></td>
        <td><?= $row['schema_detected'] ? 'Yes' : 'No' ?></td>
        <td><?= $row['og_tags'] ?></td>
        <td><?= $row['twitter_tags'] ?></td>
        <td><?= $row['mobile_friendly'] ? 'Yes' : 'No' ?></td>
        <td><?= $row['performance_score'] ?></td>

        <td class="<?= $row['seo_score'] >= 80 ? 'good' : ($row['seo_score'] >= 50 ? 'avg' : 'bad') ?>">
            <?= $row['seo_score'] ?>
        </td>
    </tr>
    <?php endforeach; ?>

</table>
</div>

<!-- ✅ PAGINATION -->
<div style="margin-top:20px;">
    <?= $pager->links() ?>
</div>

</body>
</html>