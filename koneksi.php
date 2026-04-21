<?php
$conn = mysqli_connect("localhost", "root", "", "gobarbershop");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>