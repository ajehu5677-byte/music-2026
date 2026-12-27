<?php
$conn = mysqli_init();
mysqli_ssl_set($conn, null, null, "/etc/ssl/certs/ca-certificates.crt", null, null);
mysqli_real_connect(
    $conn,
    getenv("DB_HOST"),
    getenv("DB_USER"),
    getenv("DB_PASS"),
    getenv("DB_NAME"),
    (int)(getenv("DB_PORT") ?: 4000),
    null,
    MYSQLI_CLIENT_SSL
);
