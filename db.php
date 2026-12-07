<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "smartbase";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

/**
 * Render an HTML <img> element for a store banner with a fallback default image.
 */
function renderStoreBanner(?string $bannerUrl, string $storeName): string {
    $src = !empty($bannerUrl) ? htmlspecialchars($bannerUrl, ENT_QUOTES, 'UTF-8') : 'Assets/default-banner.jpg';
    $alt = htmlspecialchars($storeName . ' banner', ENT_QUOTES, 'UTF-8');
    return '<img src="' . $src . '" alt="' . $alt . '" class="img-fluid mb-2 store-banner" onerror="this.onerror=null;this.src=\'Assets/default-banner.jpg\';">';
}

?>