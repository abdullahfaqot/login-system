<?php
// Data user statis (username & password terenkripsi)
$users = [
    [
        "username" => "admin",
        "password" => password_hash("12345", PASSWORD_DEFAULT),
        "name" => "Administrator"
    ],
    [
        "username" => "user",
        "password" => password_hash("user123", PASSWORD_DEFAULT),
        "name" => "User Biasa"
    ]
];
?>
