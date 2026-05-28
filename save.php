<?php

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

file_put_contents(
    "data.txt",
    "Username: $username | Password: $password\n",
    FILE_APPEND
);

echo "Saved locally on your PC";
