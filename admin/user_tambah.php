<?php
	include 'header.php';
?>
<div class="d-flex justify-content-center align-items-center vh-100">
	<br/>
	<br/>
	<br/>
	<div class="col-md-5 col-md-offset-3">

		<div class="panel">
			<div class="panel-heading">
				<h4> Tambah User</h4>
			</div>
			<div class="panel-body">

				<form method="post" action="user_aksi.php">
					<div class="mb-3">
						<label>ID</label>
						<input type="number" class="form-control" name="user_id" placeholder="Masukkan ID...">
					</div>
					<div class="mb-3">
						<label>Username</label>
						<input type="text" class="form-control" name="username" placeholder="Masukkan Username...">
					</div>
					<div class="mb-3">
						<label>Password</label>
						<input type="password" class="form-control" name="password" placeholder="Masukkan Password...">
					</div>
				<div class="mb-3">
						<label>Nama</label>
						<input type="text" class="form-control" name="user_nama" placeholder="Masukkan Nama...">
					</div>
					
					<div class="mb-3">
						<label>Alamat</label>
						<input type="text" class="form-control" name="user_alamat" placeholder="Masukkan Alamat...">
					</div>	
					<div class="mb-3">
						<label>Status</label>
						<input type="number" class="form-control" name="user_status" placeholder="Masukkan Status...">
					</div>
					

					<br/>
					<button type="submit" class="btn btn-primary text-center">Simpan</button>
				</form>	
			</div>
		</div>
	</div>
</div>	