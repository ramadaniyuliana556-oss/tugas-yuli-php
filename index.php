<?php
include 'koneksi.php';

$page = isset($_GET['page']) ? $_GET['page']: 'home';
$halaman_allowed = array('home', 'tentang', 'kontak', 'show', 'edit', 'tambah');
$is_valid_page =in_array($page, $halaman_allowed, true) && file_exists("pages/$page.php");

$litles = array(
    'home' => 'beranda',
    'tentang' => 'tentang',
    'kontak' => 'kontak',
    'show' => 'show',
    'edit' => 'edit',
    'tambah' => 'tambah',
);

if (!$is_valid_page) {
    http_response_code(404);
    $content_file ='pages/404.php';
    $page_title = 'halaman tidak ditemuakan';
} else {
    $content_file = "pages/$page.php";
    $page_title = $titles[$page];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Data Mahasiswa</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<main>
    <?php include $content_file; ?>
</main>

<?php include 'footer.php'; ?>
    
</body>
</html>