<?php
$data['icon'] = '<i class="bi bi-people-fill"></i>';
$data['judul'] = 'Perbandingan Alternatif';
include('config.php');
include('fungsi.php');


$jenis = $_GET['c'];

include('header.php');
include('sidebar.php');
?>

<div id="content-wrapper" class="d-flex flex-column">

	<div id="content">

		<?php include('topbar.php'); ?>

		<div class="container-fluid">
			<div class="d-sm-flex align-items-center justify-content-between mb-4">
				<h1 class="h3 mb-0 text-gray-800"><?= getKriteriaNama($jenis - 1) ?></h1>
			</div>
			<?= showTabelPerbandingan($jenis, 'alternatif'); ?>
		</div>

		<?php include('footer.php'); ?>