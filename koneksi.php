<?php
$conn = mysqli_connect("localhost", "root", "", "sia_motor");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>