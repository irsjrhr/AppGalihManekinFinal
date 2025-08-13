
$(document).ready(function() {

	load_profile();
	load_manekin_data();


	//Event update profile
	$('body').on('submit', '#modal_update_profile form', function(e) {
		e.preventDefault(); //Menghentikan laju fungsi submit pada form
		var form = $(this);
		var data_post = form.serialize();
		var url_endpoint = URL_SERVICE_CI + "account";
		var data_param_url = `?by_user=${get_userLogin()}`;
		loader_page('show', null);
		post_update_data( url_endpoint, data_param_url, data_post, function( response ) {
			loader_page('hide', null);
			console.log(response);
			var msg = response.msg;
			Swal.fire( msg );
			load_profile();
			$('#modal_update_profile').modal('hide');
		} );
	});
	//Event Menambah mentor course 
	$('body').on('submit', '#modal_tambah form', function(e) {
		e.preventDefault(); //Menghentikan laju fungsi submit pada form

		var form = $(this);

		//Ambil source model 
		var form_source_model = $('#form_source_model');
		var id_file_model = form_source_model.find('[name=id_file]').val();
		var source_file_model = form_source_model.find('[name=source_file]').val();

		var form_source_thumb = $('#form_source_thumb');
		var id_file_thumb = form_source_thumb.find('[name=id_file]').val();
		var source_file_thumb = form_source_thumb.find('[name=source_file]').val();

		//Implementasikan ke form yang akan di submit 
		form.find('[name="id_file_model"]').val( id_file_model );
		form.find('[name="source_file_model"]').val( source_file_model );
		form.find('[name="id_file_thumb"]').val( id_file_thumb );
		form.find('[name="source_file_thumb"]').val( source_file_thumb );

		var form_data = form.serialize();

		loader_page('show', null);
		var url_endpoint = URL_SERVICE_CI + "manekin";
		post_tambah_data( url_endpoint, form_data, function( response ) {
			loader_page('hide', null);
			console.log(response);
			var msg = response.msg;
			Swal.fire( msg );
			//Refresh data di table load 
			$('.btn_load').click();
			load_manekin_data();
		} );
	});



});


function load_profile() {
	var url_endpoint = URL_SERVICE_CI + "account";
	loader_page('show', null);
	get_row( url_endpoint, { by_user : get_userLogin() }, function( response ) {
		console.log(response);
		if ( response != null ) {
			loader_page('hide', null);
			$('#nama').text(response.nama);
			$('#user').text(response.user);
			$('#level').text(response.level);
			$('#email').text(response.email);
			$('#alamat').text(response.alamat);
			//Implementasikan ke gambar profile
			$('#source_file_profile').attr('src', response.source_file_profile);
			var modal_update_profile = $('#modal_update_profile');
			modal_update_profile.find('[name=nama]').val(response.nama);
			modal_update_profile.find('[name=email]').val(response.email);
			modal_update_profile.find('[name=alamat]').val(response.alamat);

			DATA_AUTH.source_file_profile = response.source_file_profile;
		}

	});
}
function load_manekin_data() {

	var url_endpoint = URL_SERVICE_CI + "manekin";
	var manekin_data = $('#manekin_data');
	loader_page('show', null);
	manekin_data.html(" ");

	get_data( url_endpoint, { by_user : get_userLogin() }, function( response ) {

		loader_page('hide', null);

		if ( response != null ) {
			for (var i = 0; i < response.length; i++) {
				var row_course = response[i];
				var el_row_box = `<div class="col-sm-5 box_course">
				<div class="card">
				<div class="course_thumb">
				<img src="${ row_course.source_file_thumb }">
				</div>
				<div class="course_detail">

				<div class="course_title text_flow_multi2">
				${ row_course.nama_model }  
				</div>
				<div class="course_subtitle">
				ID : ${row_course.id_model}
				</div>
				<div class="course_subtitle">
				Kategori : ${row_course.kategori}
				</div>
				<div class="course_subtitle">
				Gender : ${row_course.gender}
				</div>
				<div class="course_subtitle">
				Source Model : ${row_course.source_file_model}
				</div>
				<div class="course_subtitle">
				Status : ${row_course.status}
				</div>
				<div class="form-group">
				<button class="btn btn-danger" id="hapus_manekin">
				<i class="fas fa-pen"></i>
				<span> Hapus Manekin </span>
				</button>

				</div>
				</div>
				</div>
				</div>`;

				manekin_data.append( el_row_box );
			}
		}

	});


}
