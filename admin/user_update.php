<?php
	include '../koneksi.php';
	$id = $_POST['user_id'];
	$username = $_POST['username'];
	$pw = md5($_POST['password']);
	$nama = $_POST['user_nama'];
	$alamat = $_POST['user_alamat'];
	$status = $_POST['user_status'];

	mysqli_query($koneksi, "update user set username='$username',password='$pw' , user_nama='$nama', user_alamat='$alamat', user_status='$status' where user_id='$id'");

	echo "<script>alert('Data sudah diubah'); window.location.href='user.php'</script>";
?>