<?php
require_once 'business.php';

$images = getPhotosFromDB();

$perPage = 4; 
$totalImages = count($images);
$totalPages = ceil($totalImages / $perPage);

$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;

if ($currentPage < 1) {
    $currentPage = 1;
} elseif ($currentPage > $totalPages && $totalPages > 0) {
    $currentPage = $totalPages;
}

$offset = ($currentPage - 1) * $perPage;
$paginatedImages = array_slice($images, $offset, $perPage);

include 'views/gallery_view.php';
?>