<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars(trim($_POST['name']));
    $message = htmlspecialchars(trim($_POST['message']));

    // Validasi
    if (strlen($name) < 3 || strlen($message) < 10) {
        echo "Error: Nama minimal 3 karakter dan pesan minimal 10 karakter.<br>";
        echo "<a href='index.php'>Kembali ke Form</a>";
        exit;
    }

    echo "Terima kasih <strong>$name</strong>, pesan Anda: <em>$message</em>";
}
?>
