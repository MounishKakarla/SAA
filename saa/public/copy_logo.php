<?php
$src = "C:\\Users\\DELL\\.gemini\\antigravity\\brain\\1621ad4c-2aa6-4505-bb15-8979bb247a55\\media__1776683420155.png";
$dst = __DIR__ . "/images/logo.png";
if (!is_dir(__DIR__ . "/images")) {
    mkdir(__DIR__ . "/images", 0777, true);
}
if (copy($src, $dst)) {
    echo "Success";
} else {
    $err = error_get_last();
    echo "Fail: " . ($err ? $err['message'] : 'unknown error');
}
