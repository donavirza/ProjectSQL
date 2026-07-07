<?php
$files = ['admin.php', 'admin_paket.php', 'admin_data_booking.php', 'admin_edit_paket.php'];
foreach ($files as $file) {
    $c = file_get_contents($file);
    $c = str_replace("</li>`n                <li><a href=\"index.php\"", "</li>\n                <li><a href=\"index.php\"", $c);
    file_put_contents($file, $c);
    echo "Fixed newlines in $file\n";
}
