<?php
// login message
if (isset($_GET['err']) && $_GET['err'] == "empty") {
	echo '<div class="alert alert-warning alert-dismissable">';
	echo '<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>';
	echo "Maaf, Username atau Password belum di isi.";
	echo '</div>';
} elseif (isset($_GET['err']) && $_GET['err'] == "not_found") {
	echo '<div class="alert alert-danger alert-dismissable">';
	echo '<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>';
	echo "Maaf, Username atau Password salah.";
	echo '</div>';
}

// insert message
if (isset($_GET['act']) && $_GET['act'] == "add" && $_GET['msg'] == "success") {
	echo '<div class="alert alert-success alert-dismissable">';
	echo '<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>';
	echo "Data berhasil disimpan.";
	echo '</div>';
} elseif (isset($_GET['act']) && $_GET['act'] == "add" && $_GET['msg'] == "fail") {
	echo '<div class="alert alert-danger alert-dismissable">';
	echo '<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>';
	echo "Gagal menyimpan data.";
	echo '</div>';
} elseif (isset($_GET['act']) && $_GET['act'] == "add" && $_GET['msg'] == "double") {
	echo '<div class="alert alert-danger alert-dismissable">';
	echo '<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>';
	echo "Nama OPD sudah dipakai!";
	echo '</div>';
}

// update message
if (isset($_GET['act']) && $_GET['act'] == "update" && $_GET['msg'] == "success") {
	echo '<div class="alert alert-success alert-dismissable">';
	echo '<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>';
	echo "Data berhasil diperbarui.";
	echo '</div>';
} elseif (isset($_GET['act']) && $_GET['act'] == "update" && $_GET['msg'] == "fail") {
	echo '<div class="alert alert-danger alert-dismissable">';
	echo '<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>';
	echo "Gagal memperbarui data.";
	echo '</div>';
} elseif (isset($_GET['act']) && $_GET['act'] == "update" && $_GET['msg'] == "pwd_err_1") {
	echo '<div class="alert alert-danger alert-dismissable">';
	echo '<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>';
	echo "Gagal memperbarui data, password lama tidak sesuai.";
	echo '</div>';
} elseif (isset($_GET['act']) && $_GET['act'] == "update" && $_GET['msg'] == "pwd_err_2") {
	echo '<div class="alert alert-danger alert-dismissable">';
	echo '<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>';
	echo "Gagal memperbarui data, password baru tidak sesuai.";
	echo '</div>';
}

// delete message
if (isset($_GET['act']) && $_GET['act'] == "delete" && $_GET['msg'] == "success") {
	echo '<div class="alert alert-success alert-dismissable">';
	echo '<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>';
	echo "Data berhasil dihapus.";
	echo '</div>';
} elseif (isset($_GET['act']) && $_GET['act'] == "delete" && $_GET['msg'] == "fail") {
	echo '<div class="alert alert-danger alert-dismissable">';
	echo '<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>';
	echo "Gagal menghapus data.";
	echo '</div>';
}

