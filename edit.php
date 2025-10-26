<?php
$data['icon'] = '<i class="bi bi-pencil-square"></i>';
$data['judul'] = 'Edit Data ';
include('config.php');
include('fungsi.php');


// mendapatkan data edit
if (isset($_GET['jenis']) && isset($_GET['id'])) {
	$id 	= $_GET['id'];
	$jenis	= $_GET['jenis'];

	// hapus record
	$query 	= "SELECT nama FROM $jenis WHERE id=$id";
	$result	= mysqli_query($koneksi, $query);

	while ($row = mysqli_fetch_array($result)) {
		$nama = $row['nama'];
	}
}

if (isset($_POST['update'])) {
	$id 	= $_POST['id'];
	$jenis	= $_POST['jenis'];
	$nama 	= $_POST['nama'];

	$query 	= "UPDATE $jenis SET nama='$nama' WHERE id=$id";
	$result	= mysqli_query($koneksi, $query);

	if (!$result) {
		echo "Update gagal";
		exit();
	} else {
		header('Location: ' . $jenis . '.php');
		exit();
	}
}

include('header.php');
include('sidebar.php');
?>

<div id="content-wrapper" class="d-flex flex-column">

	<div id="content">

		<?php include('topbar.php'); ?>

		<div class="container-fluid">
			<div class="row">
				<div class="col-xl-6 col-md-6 mb-4">
					<div class="card shadow mb-4 ">
						<div class="card-header py-3">
							<h6 class="m-0 font-weight-bold text-primary">Tambah <?= $jenis ?></h6>
						</div>
						<div class="card-body">
							<form class="ui form" method="post" action="edit.php">
								<div class="inline field">
									<label>Nama <?= $jenis ?></label>
									<input type="text" class="form-control" name="nama" value="<?= $nama ?>">
									<input type="hidden" name="id" value="<?= $id ?>">
									<input type="hidden" name="jenis" value="<?= $jenis ?>">
								</div>
								<br>
								<button class="btn btn-success btn-icon-split btn-sm float-right " type="submit" name="update">
									<span class="icon text-white-50">
										<i class="fas fa-check"></i>

									</span>
									<span class="text">UPDATE</span>
								</button>
							</form>
						</div>
					</div>
				</div>
			</div>