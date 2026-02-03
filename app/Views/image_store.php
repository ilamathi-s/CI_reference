<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Image Storage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <div class="container mt-4">
    <form class="row g-3" action="<?= base_url('gallery_dash') ?>" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="formFile" class="form-label">Upload the File</label>
            <input class="form-control" style="width:250px" type="file" id="formFile" name="file">
        </div>
        <div class="col-md-6">
            <label for="inputPassword4" class="form-label">Type of the file</label>
            <input type="text" class="form-control" id="inputPassword4" name="type">
        </div>
        <div class="col-md-4">
            <label for="inputState" class="form-label">Category</label>
            <select id="inputState" class="form-select" name="category">
            <option>Camera</option>
            <option>Whatsapp</option>
            <option>Screenshot/Screenrecord</option>
            <option>pdf/doc</option>
            </select>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary">Store</button>
        </div>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>