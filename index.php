<?php
$data['icon'] = '<i class="bi bi-house-fill"></i>';
$data['judul'] = 'HOME';
include('config.php');
include('fungsi.php');

// header
include('header.php');
include('sidebar.php');
include('topbar.php');
?>

<!-- Begin Page Content -->
<div class="container-fluid">

	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h1 class="h3 mb-0 text-gray-800">Analitycal Hierarchy Process (AHP)</h1>
	</div>

	<div class="row">
		<div class="col-xl-12 col-md-12 mb-4">
			<div class="card shadow mb-4">
				<div class="card-header py-3">
					<h6 class="m-0 font-weight-bold text-primary">Pengertian</h6>
				</div>
				<div class="card-body">
					<p>Analytic Hierarchy Process (AHP) merupakan suatu model pendukung keputusan yang dikembangkan oleh Thomas L. Saaty. Model pendukung keputusan ini akan menguraikan masalah multi faktor atau multi kriteria yang kompleks menjadi suatu hirarki. Hirarki didefinisikan sebagai suatu representasi dari sebuah permasalahan yang kompleks dalam suatu struktur multi level dimana level pertama adalah tujuan, yang diikuti level faktor, kriteria, sub kriteria, dan seterusnya ke bawah hingga level terakhir dari alternatif.</p>
					<p class="mb-0">AHP membantu para pengambil keputusan untuk memperoleh solusi terbaik dengan mendekomposisi permasalahan kompleks ke dalam bentuk yang lebih sederhana untuk kemudian melakukan sintesis terhadap berbagai faktor yang terlibat dalam permasalahan pengambilan keputusan tersebut. AHP mempertimbangkan aspek kualitatif dan kuantitatif dari suatu keputusan dan mengurangi kompleksitas suatu keputusan dengan membuat perbandingan satu-satu dari berbagai kriteria yang dipilih untuk kemudian mengolah dan memperoleh hasilnya.</p>
				</div>
			</div>

			<div class="card shadow mb-4">
				<div class="card-header py-3">
					<h6 class="m-0 font-weight-bold text-primary">Fungsi</h6>
				</div>
				<div class="card-body">
					<p>AHP sering digunakan sebagai metode pemecahan masalah dibanding dengan metode yang lain karena alasan-alasan sebagai berikut :</p>
					<p class="mb-0">
						<li>Struktur yang berhirarki, sebagai konsekuesi dari kriteria yang dipilih, sampai pada subkriteria yang paling dalam.</li>
						<li>Memperhitungkan validitas sampai dengan batas toleransi inkonsistensi berbagai kriteria dan alternatif yang dipilih oleh pengambil keputusan.</li>
						<li>Memperhitungkan daya tahan output analisis sensitivitas pengambilan keputusan.</li>
					</p>
				</div>
			</div>
		</div>
	</div>

	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h1 class="h3 mb-0 text-gray-800">Tabel Tingkat Kepentingan menurut Saaty (1980)</h1>
	</div>

	<div class="row">
		<div class="col-xl-12 col-md-12 col-xs-12 mb-4">
			<div class="card shadow mb-4">
				<div class="card-header py-3">
					<h6 class="m-0 font-weight-bold text-primary">Skala Penilaian Perbandingan Berpasangan</h6>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
							<thead>
								<tr>
									<th>Nilai Numerik</th>
									<th>Tingkat Kepentingan <em>(Preference)</em></th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<td>1</td>
									<td>Sama pentingnya <em>(Equal Importance)</em></td>
								</tr>
								<tr>
									<td>2</td>
									<td>Sama hingga sedikit lebih penting</td>
								</tr>
								<tr>
									<td>3</td>
									<td>Sedikit lebih penting <em>(Slightly more importance)</em></td>
								</tr>
								<tr>
									<td>4</td>
									<td>Sedikit lebih hingga jelas lebih penting</td>
								</tr>
								<tr>
									<td>5</td>
									<td>Jelas lebih penting <em>(Materially more importance)</em></td>
								</tr>
								<tr>
									<td>6</td>
									<td>Jelas hingga sangat jelas lebih penting</td>
								</tr>
								<tr>
									<td>7</td>
									<td>Sangat jelas lebih penting <em>(Significantly more importance)</em></td>
								</tr>
								<tr>
									<td>8</td>
									<td>Sangat jelas hingga mutlak lebih penting</td>
								</tr>
								<tr>
									<td>9</td>
									<td>Mutlak lebih penting <em>(Absolutely more importance)</em></td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>

			</div>
		</div>
		<div class="col-xl-12 col-md-12 col-xs-12 mb-4">
			<div class="card shadow mb-4">
				<div class="card-header py-3">
					<h6 class="m-0 font-weight-bold text-primary">Sub Kriteria/Keterangan
					</h6>
				</div>


				<div class="card-body">
					<div class="table-responsive">
						<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
							<thead>
								<th>Penghasilan Perbulan (C1)</th>
								<th>Bobot</th>
							</thead>
							<tbody>
								<tr>
									<td>
										< 500000</td>
									<td>4</td>
								</tr>
								<tr>
									<td>
										>= 500000 s/d 1000000</td>
									<td>3</td>
								</tr>
								<tr>
									<td>
										>1000000 s/d <=1500000 </td>
									<td>2</td>
								</tr>
								<tr>
									<td>
										> 1500000</td>
									<td>1</td>
								</tr>
							</tbody>

							<thead>
								<th>Jenis Pekerjaan (C2)</th>
								<th>Bobot</th>
							</thead>
							<tbody>
								<tr>
									<td>Belum / tidak bekerja</td>
									<td>4</td>
								</tr>
								<tr>
									<td>Buruh</td>
									<td>3</td>
								</tr>
								<tr>
									<td>Wiraswasta</td>
									<td>2</td>
								</tr>
								<tr>
									<td>Swasta</td>
									<td>1</td>
								</tr>
							</tbody>

							<thead>
								<th>Jumlah Tanggungan (C3)</th>
								<th>Bobot</th>
							</thead>
							<tbody>
								<tr>
									<td>4 Orang/lebih</td>
									<td>4</td>
								</tr>
								<tr>
									<td>3 Orang</td>
									<td>3</td>
								</tr>
								<tr>
									<td>2 Orang</td>
									<td>2</td>
								</tr>
								<tr>
									<td>1 Orang</td>
									<td>1</td>
								</tr>
							</tbody>

							<thead>
								<th>Jenis Rumah (C4)</th>
								<th>Bobot</th>
							</thead>
							<tbody>
								<tr>
									<td>Kayu</td>
									<td>4</td>
								</tr>
								<tr>
									<td>Semi permanen</td>
									<td>3</td>
								</tr>
								<tr>
									<td>Permanen</td>
									<td>2</td>
								</tr>
							</tbody>

							<thead>
								<th>Kepemilikan Rumah (C5)</th>
								<th>Bobot</th>
							</thead>
							<tbody>
								<tr>
									<td>Numpang/Bebas Sewa</td>
									<td>4</td>
								</tr>
								<tr>
									<td>Kontrak</td>
									<td>3</td>
								</tr>
								<tr>
									<td>Milik sendiri</td>
									<td>2</td>
								</tr>
							</tbody>

							<thead>
								<th>Sumber Air (C6)</th>
								<th>Bobot</th>
							</thead>
							<tbody>
								<tr>
									<td>Air Dap</td>
									<td>4</td>
								</tr>
								<tr>
									<td>Air sumur</td>
									<td>3</td>
								</tr>
								<tr>
									<td>PDAM</td>
									<td>2</td>
								</tr>
							</tbody>

							<thead>
								<th>Jaringan Listrik (C7)</th>
								<th>Bobot</th>
							</thead>
							<tbody>
								<tr>
									<td>450 wat</td>
									<td>4</td>
								</tr>
								<tr>
									<td>900 wat</td>
									<td>3</td>
								</tr>
							</tbody>

						</table>
					</div>
				</div>

			</div>
		</div>
	</div>

</div>
<!-- /.container-fluid -->

<?php include('footer.php'); ?>