<!DOCTYPE html>
<html>
<head>
    <title>Upload ke Biznet S3</title>
</head>
<body>
    <form method="post" action="<?= site_url('upload/do_upload') ?>" enctype="multipart/form-data">
        <input type="file" name="userfile" required>
        <button type="submit">Upload</button>
    </form>
</body>
</html>
