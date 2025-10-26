<?php
$data['icon'] = '<i class="bi bi-braces"></i>';
$data['judul'] = 'Matriks Perbandingan ';
include('header.php');
include('sidebar.php');
include('topbar.php');
?>

<div class="container-fluid">

	<div class="row">
		<div class="col-xl-12 col-md-12 mb-4">
			<div class="card shadow mb-4">

				<div class="card-header py-3">
					<h6 class="m-0 font-weight-bold text-primary">Matriks Perbandingan Berpasangan</h6>
				</div>

				<div class="card-body">
					<div class="table-responsive">
						<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
							<thead>
								<tr>
									<th>Kriteria</th>
									<?php
									for ($i = 0; $i <= ($n - 1); $i++) {
										echo "<th>" . getAlternatifNama($i) . "</th>";
									}
									?>
								</tr>
							</thead>
							<tbody>
								<?php
								for ($x = 0; $x <= ($n - 1); $x++) {
									echo "<tr>";
									echo "<td>" . getAlternatifNama($x) . "</td>";
									for ($y = 0; $y <= ($n - 1); $y++) {
										echo "<td>" . round($matrik[$x][$y], 5) . "</td>";
									}

									echo "</tr>";
								}
								?>
							</tbody>
							<tfoot>
								<tr>
									<th>Jumlah</th>
									<?php
									for ($i = 0; $i <= ($n - 1); $i++) {
										echo "<th>" . round($jmlmpb[$i], 5) . "</th>";
									}
									?>
								</tr>
							</tfoot>
						</table>
					</div>
				</div>
			</div>
		</div>

		<div class="col-xl-12 col-md-12 mb-4">
			<div class="card shadow mb-4">
				<div class="card-header py-3">
					<h6 class="m-0 font-weight-bold text-primary">Matriks Nilai Kriteria</h6>
				</div>

				<div class="card-body">
					<div class="table-responsive">
						<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
							<thead>
								<tr>
									<th>Kriteria</th>
									<?php
									for ($i = 0; $i <= ($n - 1); $i++) {
										echo "<th>" . getAlternatifNama($i) . "</th>";
									}
									?>
									<th>Jumlah</th>
									<th>Priority Vector</th>
								</tr>
							</thead>
							<tbody>
								<?php
								for ($x = 0; $x <= ($n - 1); $x++) {
									echo "<tr>";
									echo "<td>" . getAlternatifNama($x) . "</td>";
									for ($y = 0; $y <= ($n - 1); $y++) {
										echo "<td>" . round($matrikb[$x][$y], 5) . "</td>";
									}

									echo "<td>" . round($jmlmnk[$x], 5) . "</td>";
									echo "<td>" . round($pv[$x], 5) . "</td>";

									echo "</tr>";
								}
								?>

							</tbody>
							<tfoot>
								<tr>
									<th colspan="<?= ($n + 2) ?>">Principe Eigen Vector (λ maks)</th>
									<th><?= (round($eigenvektor, 5)) ?></th>
								</tr>
								<tr>
									<th colspan="<?= ($n + 2) ?>">Consistency Index</th>
									<th><?= (round($consIndex, 5)) ?></th>
								</tr>
								<tr>
									<th colspan="<?= ($n + 2) ?>">Consistency Ratio</th>
									<th><?= (round(($consRatio * 100), 2)) ?> %</th>
								</tr>
							</tfoot>
						</table>

						<?php
						if ($consRatio > 0.1) {
						?>
							<div class="alert alert-danger" role="alert">
								<h4 class="alert-heading">Warning!</h4>
								<p>Nilai Consistency Ratio melebihi 10% !!!</p>
								<hr>
								<p class="mb-0">Mohon input kembali tabel perbandingan...</p>
							</div>

							<br>

							<a href='javascript:history.back()'>
								<button class="btn btn-secondary btn-icon-split btn-sm float-right">
									<span class="icon text-white-50">
										<i class="fas fa-arrow-left"></i>
									</span>
									<span class="text">Kembali</span>
								</button>
							</a>

							<?php
						} else {
							if ($jenis == getJumlahKriteria()) {
							?>
								<a href='javascript:history.back()'>
									<button class="btn btn-secondary btn-icon-split btn-sm float-left">
										<span class="icon text-white-50">
											<i class="fas fa-arrow-left"></i>
										</span>
										<span class="text">Kembali</span>
									</button>
								</a>
								<form action="hasil.php" class="btn btn-secondary btn-icon-split btn-sm float-right">
									<button class="btn btn-secondary btn-icon-split btn-sm float-right">
										<span class="icon text-white-50">
											<i class="fas fa-arrow-right"></i>
										</span>
										<span class="text">Lanjut</span>
									</button>
								</form>

							<?php
							} else {
							?>
								<a href='javascript:history.back()'>
									<button class="btn btn-secondary btn-icon-split btn-sm float-left">
										<span class="icon text-white-50">
											<i class="fas fa-arrow-left"></i>
										</span>
										<span class="text">Kembali</span>
									</button>
								</a>
								<a href="<?= "bobot.php?c=" . ($jenis + 1) ?>" class="btn btn-secondary btn-icon-split btn-sm float-right">
									<span class="icon text-white-50">
										<i class="fas fa-arrow-right"></i>
									</span>
									<span class="text">Lanjut</span>
								</a>
					</div>
				</div>

			</div>
		</div>
	</div>

</div>

<?php
							}
						}
						include('footer.php');
?>