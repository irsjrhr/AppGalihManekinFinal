</div>
<!-- End Content Prime  -->

<!-- Sidebar Cart -->
<div class="sidebar sidebar_right" style="display: none;">
	<div class="content_sidebar">
		<button class="btn btn-default btn_close">
			<i class="fas fa-times"></i>
		</button>
		<!-- container header -->
		<div class="container-fluid container_header">
			<div class="row row_header">
				<div class="col-12 text-left">
					<h4> 
						Cart
					</h4>
				</div>
			</div>
		</div>
		<!-- End Of container header -->

		<!-- Container Sidebar menu data -->
		<div class="container-fluid container_menu_data">
			<?php foreach ($data_sidebar_app as $key_index => $row_sidebar_menu ){?>
				<!-- Row Menu -->
				<div class="row row_menu bg-danger">


				</div>
				<!-- End Of Row Data Menu -->

			<?php  } ?>
		</div>
		<!-- End Of Container menu data -->

	</div>
	<!-- End Of Content Sidebar -->

</div>
<!-- End Of Sidebar -->


</div>
<!-- End Of Row  -->

</div>
<!-- End Of Container fluid sidebar -->


<script type="text/javascript">

</script>
<script src="<?= base_url() ?>asset/js/jquery.min.js"></script>
<script src="<?= base_url() ?>asset/js/bootstrap.min.js"></script>
<script src="<?= base_url() ?>asset/js/app.js"></script>
<script src="<?= base_url() ?>asset/js/api.js"></script>
<script src="<?= base_url() ?>asset/js/file.js"></script>
<script src="<?= base_url() ?>asset/js/panel.js"></script>

<!-- Container Sidebar menu data -->
<!-- <script type="text/javascript">
	$(function(e) {
		$('.container_menu_data').find('.row_menu_user').eq(0).find('.header_menu_data').addClass('active');
	});
</script> -->

</body>
</html>