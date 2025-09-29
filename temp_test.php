<?php
echo "upload_tmp_dir: ", ini_get("upload_tmp_dir"), "<br>";
echo "sys_temp_dir : ", ini_get("sys_temp_dir"), "<br>";
echo "sys_get_temp_dir(): ", sys_get_temp_dir(), "<br>";
var_dump(is_writable(sys_get_temp_dir()));
$t = tempnam(sys_get_temp_dir(), "chk");
var_dump($t, $t && file_exists($t));
@unlink($t);
