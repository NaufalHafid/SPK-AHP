<?php
$data['icon'] = '<i class="bi bi-plus-square-fill"></i>';
$data['judul'] = 'Tambah Data ';
include('config.php');
include('fungsi.php');

// mendapatkan data edit
if (isset($_GET['jenis'])) {
	$jenis	= $_GET['jenis'];
}

if (isset($_POST['tambah'])) {
	$jenis	= $_POST['jenis'];
	$nama 	= $_POST['nama'];

	tambahData($jenis, $nama);

	header('Location: ' . $jenis . '.php');
}

include('header.php');
include('sidebar.php');
?>
<?php include('topbar.php'); ?>

<div class="container-fluid">
	<div class="row">
		<div class="col-xl-6 col-md-6 mb-4">
			<div class="card shadow mb-4 ">
				<div class="card-header py-3">
					<h6 class="m-0 font-weight-bold text-primary">Tambah <?= $jenis ?></h6>
				</div>
				<div class="card-body">
					<form method="post" action="tambah.php">
						<div class="inline field">
							<label>Nama <?= $jenis ?></label>
							<input type="text" class="form-control" name="nama" placeholder="<?= $jenis ?> baru">
							<input type="hidden" name="jenis" value="<?= $jenis ?>">
						</div>
						<br>
						<button class="btn btn-success btn-icon-split btn-sm float-right " type="submit" name="tambah">
							<span class="icon text-white-50">
								<i class="fas fa-check"></i>
							</span>
							<span class="text">SIMPAN</span>
						</button>
					</form>
				</div>
			</div>
		</div>
	</div>