<?php
$hash = password_hash('admin123', PASSWORD_DEFAULT);
file_put_contents(__DIR__ . '/temp_hash.txt', $hash);
