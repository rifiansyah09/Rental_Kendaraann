<?php
	include '../koneksi.php';

	$id = $_POST['user_id'];
	$username = $_POST['username'];
	$pw = md5($_POST['password']);
	$nama = $_POST['user_nama'];
	$alamat = $_POST['user_alamat'];
	$status = $_POST['user_status'];

	mysqli_query($koneksi,"insert into user value('$id','$username','$pw','$nama','$alamat','$status')");
	
	echo "<script>alert('Data Tersimpan'); window.location.href='user.php'</script>";

?>