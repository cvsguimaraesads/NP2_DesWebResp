<?php
$hash = '$2y$10$eImiTXuWVxfM37uY4JANj.Q6G6z8y5a6sF6x5rqP3z/.2X/4urv6a';
echo password_verify('admin123', $hash) ? "OK\n" : "FAIL\n";
