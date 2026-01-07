<?php
session_start();
include("sess_check.php");
include_once("function.php");


if ($_SERVER["REQUEST_METHOD"] == "POST") {
	// Database connection parameters
	$servername = "localhost";
	$username = "root";
	$password = "";
	$dbname = "approval";

	// Create connection
	$conn = new mysqli($servername, $username, $password, $dbname);

	// Check connection
	if ($conn->connect_error) {
		die("Connection failed: " . $conn->connect_error);
	}
	// Menutup koneksi
	$conn->close();
}

include("dist/config/koneksi.php");

// query database memperbarui data pada database
if (isset($_POST['perbarui'])) {
	$id_admin = $_POST['id_admin'];
	$password_old = $_POST['password_old'];
	$password_old2 = $_POST['password_old2'];
	$password_new = $_POST['password_new'];
	$password_new2 = $_POST['password_new2'];

	if ($password_old == $password_old2) {
		if ($password_new == $password_new2) {
			$sql = "UPDATE admin SET password='" . $password_new . "' WHERE id_admin='" . $id_admin . "'";
			$ress = mysqli_query($conn, $sql);

			if ($ress) {
				// Password berhasil diubah
				header("location: pengaturan.php?act=update&msg=success");
				exit(); // Menambahkan exit() agar skrip berhenti setelah melakukan redirect
			} else {
				// Ada kesalahan dalam query SQL
				header("location: pengaturan.php?act=update&msg=error&details=" . mysqli_error($conn));
				exit(); // Menambahkan exit() agar skrip berhenti setelah melakukan redirect
			}
		} else {
			// Password baru tidak cocok
			header("location: pengaturan.php?act=update&msg=pwd_err_2");
		}
	} else {
		// Password lama tidak cocok
		header("location: pengaturan.php?act=update&msg=pwd_err_1");
	}
}
