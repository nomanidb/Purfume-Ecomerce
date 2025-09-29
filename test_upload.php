<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!is_dir(__DIR__.'/assets/images')) mkdir(__DIR__.'/assets/images', 0775, true);
  $ok = move_uploaded_file($_FILES['f']['tmp_name'], __DIR__.'/assets/images/_test.jpg');
  var_dump($ok, error_get_last(), $_FILES['f']['error']);
  exit;
}
?>
<form method="post" enctype="multipart/form-data">
  <input type="file" name="f">
  <button>Upload</button>
</form>
