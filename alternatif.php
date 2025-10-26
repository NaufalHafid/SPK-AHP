<?php
$data['icon'] = '<i class="bi bi-person-fill"></i>';
$data['judul'] = 'ALTERNATIF';
include('config.php');
include('fungsi.php');


// menjalankan perintah edit
if (isset($_POST['edit'])) {
	$id = $_POST['id'];

	header('Location: edit.php?jenis=alternatif&id=' . $id);
	exit();
}

// menjalankan perintah delete
if (isset($_POST['delete'])) {
	$id = $_POST['id'];
	deleteAlternatif($id);
}

// menjalankan perintah tambah
if (isset($_POST['tambah'])) {
	$nama = $_POST['nama'];
	tambahData('alternatif', $nama);
}

include('header.php');
include('sidebar.php');
include('topbar.php');
?>
<div class="container-fluid">

	<div class="card shadow mb-4">
		<div class="card-header py-3">
			<h6 class="m-0 font-weight-bold text-primary">Table Alternatif</h6>
		</div>

		<div class="card-body text-center">
			<div class="table-responsive">
				<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
					<thead>
						<tr>
							<th>No</th>
							<th>Nama Alternatif</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody>

						<?php
						// Menampilkan list alternatif
						$query = "SELECT id,nama FROM alternatif ORDER BY id";
						$result	= mysqli_query($koneksi, $query);

						$i = 0;
						while ($row = mysqli_fetch_array($result)) {
							$i++;
						?>
							<tr>
								<td><?= $i ?></td>
								<td><?= $row['nama'] ?></td>
								<td class="right aligned collapsing">
									<form method="post" action="alternatif.php">
										<input type="hidden" name="id" value="<?= $row['id'] ?>">
										<button type="submit" name="edit" class=" mt-1 btn btn-warning btn-icon-split btn-sm"><span class="icon text-white-50">
												<i class="bi bi-pencil-square"></i>
											</span>
											<span class="text d-none d-lg-inline">EDIT</span>
										</button>

										<button type="submit" name="delete" class="mt-1 btn btn-danger btn-icon-split btn-sm"> <span class="icon text-white-50">
												<i class="fas fa-trash"></i>
											</span>
											<span class="text d-none d-lg-inline">DELETE</span>
										</button>
									</form>
								</td>
							</tr>

						<?php } ?>
					</tbody>
					<tfoot>
						<tr>
							<th colspan="3">
								<a href="tambah.php?jenis=alternatif" class="btn btn-primary btn-icon-split btn-sm float-right ">
									<span class="icon text-white-50">
										<i class="bi bi-plus-square-fill"></i>
									</span>
									<span class="text">TAMBAH</span>
								</a>
							</th>
						</tr>
					</tfoot>
				</table>

				<form action="bobot_kriteria.php">
					<button class="btn btn-secondary btn-icon-split btn-sm float-right">
						<span class="icon text-white-50">
							<i class="fas fa-arrow-right"></i>
						</span>
						<span class="text">Lanjut</span>
					</button>
				</form>
			</div>
		</div>
	</div>

	<?php include('footer.php'); ?>