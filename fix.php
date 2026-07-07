<?php
$files = ['admin.php', 'admin_paket.php', 'admin_data_booking.php', 'admin_edit_paket.php'];
foreach ($files as $file) {
    $c = file_get_contents($file);
    $pos = strrpos($c, "exit;\n}");
    if ($pos === false) {
        $pos = strrpos($c, "exit;\r\n}");
    }
    if ($pos !== false) {
        $pos2 = strpos($c, "require_once", $pos);
        if ($pos2 !== false) {
            $rest = substr($c, $pos2);
            $new = "<?php\nsession_start();\nif (!isset(\$_SESSION['admin_logged_in']) || \$_SESSION['admin_logged_in'] !== true) {\n    header('Location: login.php');\n    exit;\n}\n" . $rest;
            file_put_contents($file, $new);
            echo "Fixed $file\n";
        }
    }
}
