<?php
$data['icon'] = '<i class="bi bi-star-fill"></i>';
$data['judul'] = 'Hasil ';
include('config.php');
include('fungsi.php');



// menghitung perangkingan
$jmlKriteria 	= getJumlahKriteria();
$jmlAlternatif	= getJumlahAlternatif();
$nilai			= array();

// mendapatkan nilai tiap alternatif
for ($x = 0; $x <= ($jmlAlternatif - 1); $x++) {
	// inisialisasi
	$nilai[$x] = 0;

	for ($y = 0; $y <= ($jmlKriteria - 1); $y++) {
		$id_alternatif 	= getAlternatifID($x);
		$id_kriteria	= getKriteriaID($y);

		$pv_alternatif	= getAlternatifPV($id_alternatif, $id_kriteria);
		$pv_kriteria	= getKriteriaPV($id_kriteria);

		$nilai[$x]	 	+= ($pv_alternatif * $pv_kriteria);
	}
}

// update nilai ranking
for ($i = 0; $i <= ($jmlAlternatif - 1); $i++) {
	$id_alternatif = getAlternatifID($i);
	$query = "INSERT INTO ranking VALUES ($id_alternatif,$nilai[$i]) ON DUPLICATE KEY UPDATE nilai=$nilai[$i]";
	$result = mysqli_query($koneksi, $query);
	if (!$result) {
		echo "Gagal mengupdate ranking";
		exit();
	}
}

include('header.php');
include('sidebar.php');

?>
<style>
	@media print {
		.sidebar {
			display: none;
		}
	}
</style>

<div id="content-wrapper" class="d-flex flex-column">

	<div id="content">

		<?php include('topbar.php'); ?>
		<div class="container-fluid">

			<div class="card shadow mb-4">
				<div class="card-header py-3">
					<h6 class="m-0 font-weight-bold text-primary">Hasil Perhitungan</h6>
				</div>

				<div class="card-body">
					<div class="table-responsive">
						<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
							<thead>
								<tr>
									<th>Overall Composite Height</th>
									<th>Priority Vector (rata-rata)</th>
									<?php
									for ($i = 0; $i <= (getJumlahAlternatif() - 1); $i++) {
										echo "<th>" . getAlternatifNama($i) . "</th>\n";
									}
									?>
								</tr>
							</thead>
							<tbody>

								<?php
								for ($x = 0; $x <= (getJumlahKriteria() - 1); $x++) {
									echo "<tr>";
									echo "<td>" . getKriteriaNama($x) . "</td>";
									echo "<td>" . round(getKriteriaPV(getKriteriaID($x)), 5) . "</td>";

									for ($y = 0; $y <= (getJumlahAlternatif() - 1); $y++) {
										echo "<td>" . round(getAlternatifPV(getAlternatifID($y), getKriteriaID($x)), 5) . "</td>";
									}


									echo "</tr>";
								}
								?>
							</tbody>

							<tfoot>
								<tr>
									<th colspan="2">Total</th>
									<?php
									for ($i = 0; $i <= ($jmlAlternatif - 1); $i++) {
										echo "<th>" . round($nilai[$i], 5) . "</th>";
									}
									?>
								</tr>
							</tfoot>

						</table>
					</div>
				</div>
			</div>


			<div class="card shadow mb-4">
				<div class="card-header py-3">
					<h6 class="m-0 font-weight-bold text-primary">Perangkingan</h6>
				</div>

				<div class="card-body">
					<div class="table-responsive">
						<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
							<thead>
								<tr>
									<th>Peringkat</th>
									<th>Alternatif</th>
									<th>Nilai</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$query  = "SELECT id,nama,id_alternatif,nilai FROM alternatif,ranking WHERE alternatif.id = ranking.id_alternatif ORDER BY nilai DESC";
								$result = mysqli_query($koneksi, $query);

								$i = 0;
								while ($row = mysqli_fetch_array($result)) {
									$i++;
								?>
									<tr>
										<?php if ($i == 1) {
											echo "<td><i class=\"bi bi-star-fill\"></i>
											Pertama</td>";
										} else {
											echo "<td>" . $i . "</td>";
										}

										?>

										<td><?php echo $row['nama'] ?></td>
										<td><?php echo $row['nilai'] ?></td>
									</tr>

								<?php
								}


								?>
							</tbody>
						</table>
					</div>
					<a class="btn btn-success btn-icon-split btn-sm float-right" href="cetak.php" target="_blank">
						<span class="icon text-white-50">
							<i class="bi bi-printer-fill"></i>
						</span>
						<span class="text">CETAK</span>
					</a>
				</div>
			</div>

			<?php include('footer.php'); ?>