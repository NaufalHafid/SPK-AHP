<?php
$data['icon'] = '<i class="bi bi-front"></i>';
$data['judul'] = 'Perbandingan Kriteria';
include('config.php');
include('fungsi.php');

include('header.php');
include('sidebar.php');

?>
<div id="content-wrapper" class="d-flex flex-column">

	<div id="content">

		<?php include('topbar.php'); ?>

		<div class="container-fluid">
			<?php showTabelPerbandingan('kriteria', 'kriteria'); ?>
		</div>

		<?php include('footer.php'); ?>