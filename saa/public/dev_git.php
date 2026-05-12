<?php
header('Content-Type: text/plain');
echo "=== GIT STATUS ===\n";
echo shell_exec("git status");
echo "\n=== HEAD APP.CSS ===\n";
echo shell_exec("git show HEAD:resources/css/app.css");
echo "\n=== HEAD APP.BLADE.PHP ===\n";
echo shell_exec("git show HEAD:resources/views/components/layouts/app.blade.php");
