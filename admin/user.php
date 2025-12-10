<?php
	include 'header.php';
?>


<div class="container">
	<div class=" panel">
		<div class="panel panel-heading">
			<h4>Data User</h4>
		</div>
		
				<table class="table table-bordered">
					<tr>
						<th width="1%">No</th>
						<th>Username</th>
						<th>Nama</th>
						<th>Alamat</th>
						<th>Status</th>
						<th width="15%">Opsi</th>
					</tr>
					<?php
						include '../koneksi.php';
						$data = mysqli_query($koneksi, "select * from user");
						$no =1;
						while ($d=mysqli_fetch_array($data)){
					?>
						<tr>
							<td><?php echo $no++;?></td>
							<td><?php echo $d['username'];?></td>
							<td><?php echo $d['user_nama'];?></td>
							<td><?php echo $d['user_alamat'];?></td>
							<td><?php echo $d['user_status'];?></td>
							<td>
								<a href="user_edit.php?id=<?php echo $d['user_id'];?>" class="btn btn-sm btn-info">Edit</a>
								<a href="user_hapus.php?id=<?php echo $d['user_id']; ?>" class="btn btn-danger btn-sm"  onclick="return confirm('Apakah Anda yakin ingin menghapus?')">Hapus</a>
					<div class="panel-body">
							
						</td>   
						
						</tr>
						<?php
							}
						?>
				</table>
				<a href="user_tambah.php" class="btn btn-sm btn-info ">Tambah</a>
			</div>
		</div>
	</div>
</div>