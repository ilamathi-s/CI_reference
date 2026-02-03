<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <h1>Dashboard</h1>
    <div style="margin-left:20px;margin-top:15px;">
        <div class="card mb-5" style="width: 18rem; cursor:pointer;" onclick="window.location.href = '<?= base_url('category/Camera') ?>'" method="post">
        <div class="card-body">
            <p class="card-text">Camera </p>
        </div>
        </div>
        <div class="card mb-5" style="width: 18rem; cursor:pointer;" onclick="window.location.href = '<?= base_url('category/Whatsapp') ?>'" method="post">
        <div class="card-body">
            <p class="card-text">Whatsapp</p>
        </div>
        </div>
        <div class="card mb-5" style="width: 18rem; cursor:pointer;" onclick="window.location.href = '<?= base_url('category/Screensavers') ?>'" method="post">
        <div class="card-body">
            <p class="card-text">Screenshot/Screenrecord</p>
        </div>
        </div>
        <div class="card mb-5" style="width: 18rem; cursor:pointer;" onclick="window.location.href = '<?= base_url('category/doc') ?>'" method="post">
        <div class="card-body">
            <p class="card-text">Document</p>
        </div>
        </div>
        <div class="card mb-5" style="width: 18rem; cursor:pointer;" onclick="window.location.href = '<?=base_url('Store') ?>'" method="post">
        <div class="card-body">
            <p class="card-text">Store</p>
        </div>
        </div>
    </div>
    <div>
        <!-- <h1><?=esc($category)?></h1> -->
        <?php if (!empty($file)): ?>
    <div class="row">
        <?php foreach ($file as $img): ?>
            <div class="col-md-3">
                    <div class="card mb-4">
                        <?php if (strpos($img['type'], 'document') !== false): ?>
                        <div class="card-body">  
                        <p> <?= esc($img['file']) ?></p><a href="<?= base_url('uploads/' . $img['file']) ?>" target="_blank">View document</a>
                        </div>
                <?php else: ?>
                    <img src="<?= base_url('uploads/' . $img['file']) ?>" class="card-img-top" alt="Image">
                <?php endif; ?>
                 </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <h3></h3>
<?php endif; ?>
    </div>
</body>
</html>