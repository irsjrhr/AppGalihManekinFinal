	

$(document).ready(function() {


	// ++++++ Event Terkait Box Indicator Fitur ++++++++=
	$('.row_box_indicator .box_indicator').on('click', function(e) {
		var box_indicator_target = $(this);

		$('.row_box_indicator .box_indicator').removeClass('active');
		box_indicator_target.addClass('active');

		open_box_page();
	});
	$('.row_box_indicator .box_indicator').eq(0).click(); //Membuka box indicator di urutan pertama


	// ++++++++ Event Terkait Container View Page ++++++++++++
	//Event menutup container_view_page
	$('.container_view_page .btn_close_view').on('click', function() {
		container_view_page('hide');
	});
	
	//Event btn download di container_view_page
	$('.container_view_page .btn_download').on('click', function() {
		var btn_download = $(this);
		download_media(btn_download);
	});
	//Event btn_view_page untuk membuka container_view_page dengan container_page berdasarkan id target ataupun parent
	$('.btn_view_page').on('click', function() {
		var btn_view_page = $(this);
		open_container_view_page( btn_view_page );
	});	

	// Menghasilkan qr code untuk semua parent dengan class .container_qr 
	open_qrAll();


	// ++++++ Event Terkait Mentor ++++++++++

	//Mengahapus data row di task
	$('.btn_delete_task').on('click', function() {
		var btn = $(this);
		var box_dataRow = btn.parents('.box_dataRow');
		var box_dashboard_page = box_dataRow.parents('.box_dashboard');
		var data_idRow = box_dataRow.attr('data-idRow');

		// Skema asynchronous
		var msg = "Menghapus data row box task dengan data id " + data_idRow; 
		console.log(msg);
		alert(msg);
		// box_dataRow.hide();
	});
	$('.btn_hapus_lesson').on('click', function() {
		alert('Menghapus Lesson');
	});

	//Memberikan nilai awal pada input slider passing grade
	passing_grade_setData( 0 );
});



function passing_grade_setData( nilai_awal = 0, obj_input = "input[name=passing_grade]" ) {
	// Input passing grade
	var input_passing_grade = $(obj_input);
	var output_passing_grade = input_passing_grade.parents('form').find('.output_passing_grade');

	//Kasih nilai passing grade awal persentase
	input_passing_grade.val(nilai_awal);
	output_passing_grade.text(nilai_awal);

	input_passing_grade.on('input', function () {
		output_passing_grade.text($(this).val());
	});
}
// +++++++++++++ Fungsi Terkait Input Toggle Dinamis ++++++++++
const standar_input_toggle = {
	active : "ACTIVE",
	disabled : "DISABLED"
};
function set_dataInputToggle( input_toggle, value_input_toggle ) {
	input_toggle = $(input_toggle);
	input_toggle.val( value_input_toggle );
}
function add_elToggleSwitch( parent_form_toggle, name_input_toggle = "status_kolom_input", value_input_toggle ) {


	var parent_form_toggle = $(parent_form_toggle);

	//Jika ada form toggle sebelumnya dengan inputnya name yang ingin ditambahkan, maka hapus form_togglenya agar tidak tumpang tindih
	if ( parent_form_toggle.find('.form_toggle').find(`.input_toggle[name=${name_input_toggle}]`).length > 0 ) {
		parent_form_toggle.find('.form_toggle').remove();
	}

	console.log('+++++++ Menambahaan toggle baru dengan name input', name_input_toggle);
	// parent_form_toggle adalah elemen parent form tempat toggle di tambahkan 

	//Menambahkan elemen toggle
	var el_toggleSwitch = `
	<div class="form-group text-center form_toggle" data-toggle="" style="width:60%;border:3px dashed #000;padding:20px;margin-top:30px">
	<!-- Value input diisi oleh jquery berdasarkan data-toggle dan event -->
	<input autosave="off" type="hidden" class="input_toggle" name="${name_input_toggle}" value="${ value_input_toggle }"> 
	<h4 class="mt-3 mb-3"> 
	Tekan tombol dibawah ini untuk membuka atau menutup ${name_input_toggle} lalu simpan 
	</h4>
	<div class="toggle_switch">
	<div class="indicator_toggle"></div>
	</div>
	<div class="content_caption"> 
	<!-- Diisi dengan jquery -->
	Status ${name_input_toggle} : <span class="caption_toggle"></span>
	</div>
	</div>`;	
	parent_form_toggle.prepend( el_toggleSwitch );

	//Lakukan set toggle mode ke form toggle yang baru ditambahkan
	var input_toggle_target = parent_form_toggle.find(`.input_toggle[name='${name_input_toggle}']`);
	var form_toggle = input_toggle_target.parents('.form_toggle');
	form_toggle_mode( form_toggle, value_input_toggle )
}



function form_toggle_mode( form_toggle, nilai_baru_toggle ) {
	console.log('++++ Menjalankan form_toggle_mode');
	//Update mode toggle berdasarkan nilai input togglenya 
	form_toggle = $( form_toggle );
	var indicator_toggle = form_toggle.find('.indicator_toggle');
	var caption_toggle = form_toggle.find('.caption_toggle');
	var input_toggle_target = form_toggle.find('.input_toggle');
	var toggle_switch_target = form_toggle.find('.toggle_switch');

	//Melakukan set ke input nilai toggle 
	set_dataInputToggle( input_toggle_target, nilai_baru_toggle );

	//Update ke Mode Sesuai Dengan Input
	caption_toggle.text( nilai_baru_toggle );
	input_toggle_target.val( nilai_baru_toggle );

	toggle_switch_target.addClass( nilai_baru_toggle );
	if ( nilai_baru_toggle == standar_input_toggle.active ) {
		toggle_switch_target.removeClass( standar_input_toggle.disabled );
	}else {
		toggle_switch_target.removeClass( standar_input_toggle.active );
	}
}
function form_toggle_click( form_toggle ) {
	console.log("+++++ Menjalankan toggle click");
	//Ketika toggle di klik oleh user, maka akan merubah nilai kebalikan berdasarkan nilai activenya 
	// Kalo dia aktif jadikan disable
	// kalo dia disable jadikan aktif
	//Yang jadi penentunya itu dari input hideen dengan class name input_toggle
	var input_toggle_target = form_toggle.find('.input_toggle');
	var input_toggle_param = input_toggle_target.val();

	var nilai_baru_toggle; 
	if ( input_toggle_param == standar_input_toggle.active ) {
		//kalo dia aktif, jadikan disable 
		nilai_baru_toggle = standar_input_toggle.disabled;
	}else if ( input_toggle_param == standar_input_toggle.disabled ) {
		//kalo dia disabled, jadikan active 
		nilai_baru_toggle = standar_input_toggle.active;
	}
	//Melakukan animasi toggle mode berdasarkan nilai input togglenya
	var form_toggle_target = input_toggle_target.parents('.form_toggle');
	form_toggle_mode( form_toggle_target, nilai_baru_toggle );
	console.log(`Toggle yang tadinya ${input_toggle_param} menjadi ${nilai_baru_toggle}`);
}
// +++++++++++++ End Fungsi Terkait Input Toggle Dinamis ++++++++++



// ++++++++++++ Terkait Fitur Absensi +++++++++++++++
function open_qrAll() {
	//Membuat qr code untuk semua element parent yang memiliki parent .container_qr dengan traversing 
	var container_qr_all = $('.container_qr');
	for (var i = 0; i < container_qr_all.length; i++) {
		var container_qr = $('.container_qr').eq(i);
		open_qr( container_qr );
	}
}
function open_qr(container_qr, data_url = 'data_atribut') {
	//container_qr adalah div dengan class .container_qr
	if ( data_url == "data_atribut" ) {
		//Kalo kita tidak mengisi di argumen, maka ambil dari atribut data-url di container_qr
		data_url = container_qr.attr('data-url');
	}else{
		data_url = data_url;
	}

	var qrcode_obj = container_qr.find('.qrcode');
	var text_url = container_qr.find('#text_url');
	//Buat qrnya 
	generateQR( qrcode_obj, data_url);
	//Implementasi ke text url
	text_url.text( data_url );
	text_url.attr( 'href', data_url );
}
function generateQR( qrcode_obj, url, scale_qrcode = 5) {
	console.log('generate qr code dengan url', url)
	/*	
	- qrcode_obj itu object barcode atau kalo di container_qr dengan id qrcode
	- url itu adalah nilai url untuk dijadikan rujukan barcode
	- scale_qrcode adalah nilai ukuran barcode
	*/
	qrcode_obj.html(); 

	var qr = qrcode(0, 'H');
	qr.addData(url);
	qr.make();
	var qr_result = qr.createImgTag(scale_qrcode);
	qrcode_obj.html(qr_result);
}


// ++++++++++++ Terkait Fitur Media +++++++++++++++
function download_media( btn_download ) {
	var data_href = btn_download.attr('data-href');
	downloadFile( data_href );
}
function downloadFile(url, fileName) {
	const link = document.createElement("a");
	link.href = url;
	link.download = fileName;
	document.body.appendChild(link);
	link.click();
	document.body.removeChild(link);
}


//  +++++++++++ Terkait row box indicator fitur +++++++++++++++
function open_box_page() {
	var row_box_indicator = $('.row_box_indicator');
	var box_indicator_active = row_box_indicator.find('.box_indicator').filter('.active');
	var data_target_id = box_indicator_active.attr('data-target-id');

	var row_box_page  = $('.row_box_page');
	var box_page = row_box_page.find('.box_dashboard');
	var box_page_active = box_page.filter('.active');
	var id_page = "#"+data_target_id;
	var box_page_target = box_page.filter(id_page);


	box_page_active.removeClass('active');
	box_page_target.addClass('active');

	console.log('Membuka box page', id_page);
}


//  +++++++++++ Method Terkait container_page dan container_view_page +++++++++++++++
function open_container_view_page( btn_view_page ) {
	console.log("++++++++ Menjalankan open_container_view_page() +++++++++");

	// Evenet ini membuka container page dan container_view_page yang referensinya melalui btn_view_page 
	//Container page akan terbuka dengan 2 pendekatan kondisi jenis btn_view_page
	//Jika btn_view_page tersebut memiliki atribut data-idPage-target, maka container page akan dibuka berdasarkan nilai atribut tersebut
	// Tapi jika kondisi tadi tidak terpenuhi atau btn_view_page tidak punya atribut tersebut, maka container page akan dibuka berdasarkan id parent dari btn_view_page
	//Parentnya ini ada 2 element yaitu .btn_view_page di dalam .box_dashboard dan .btn_view_page di dalam .container_page
	// Untuk btn_view_page yang parentnya .box_dashboard, maka dia akan ambil id targetnya dari id box_dashboard  
	// Untuk btn_view_page yang parentnya .container_page, maka dia akan ambil id targetnya dari id container_page  

	//+++++ Membuka container_view_page sebagai wadah
	container_view_page('show');

	//+++++ Membuka container_page berdasarkan id_page_target 
	var id_page_target;
	//Menentukan sumber id_page_target container_pagenya 
	var parent_boxDashboard = btn_view_page.parents('.box_dashboard');
	var parent_containerPage = btn_view_page.parents('.container_page');
	if ( btn_view_page.attr('data-idPage-target') != undefined ) {
		console.log("btn_view_page membuka berdasarkan data-idPage-target");
		//Jika ada atribut data-idPage-target, maka buka berdasarkan nilai atribut tersebut
		id_page_target = btn_view_page.attr('data-idPage-target');
		id_page_target = "#" + id_page_target;
		// alert(id_page_target);

	}else if ( parent_boxDashboard.length > 0 || parent_containerPage.length > 0 ) {
		//Membuka berdasarkan id parent dan jenis dari btn_view_page ( Tambah Atau Update )
		console.log("btn_view_page membuka berdasarkan id parent_reference");

		var parent_reference;
		if ( parent_boxDashboard.length > 0 ) {
			//Jika btn_view_page ada di dalam atau perentnya .box_dashboard
			parent_reference = parent_boxDashboard;
		}else if ( parent_containerPage.length > 0 ) {
			//Jika btn_view_page ada di dalam atau perentnya .container_page
			parent_reference = parent_containerPage;
		}
		//Mengambil id dari parent nya dan set sebagai id_page_target 
		var id_valFitur = parent_reference.attr('id');
		id_page_target = "#" + id_valFitur; 

		//Mengecek apakah btn_view_page termasuk ke dalam button yang memiliki container_page yang spesifik, jika terpenuhi maka tambahkan prefix untuk id_page target seusai dengan aturannya 
		//Khusus untuk yang ada class .btn_view_tambah maka akan ditambahkan tambah_ jadi : #tambah_{id_page_target}
		//Khusus untuk yang ada class .btn_view_update  maka akan ditambahkan update_ jadi : #update_{id_page_target}
		//Kenapa pengecekan hanya dilakukan ketika dia di dalem .box_dashboard atau .container_page. Karena jenis button tersebut HANYA BOLEH ADA DI DALAM PARENT TERSEBUT.
		if ( btn_view_page.is('.btn_view_tambah') ) {
			id_page_target = "#tambah_" + id_valFitur;
		}else if( btn_view_page.is('.btn_view_update') ) {
			id_page_target = "#update_" + id_valFitur;
		}
	}else{
		console.log('TIDAK DAPAT MEMBUKA CONTAINER_PAGE KARENA TIDAK ADA sumber nilai yang bisa dijadi id target untuk container_pagenya baik dari atribut data-idPage-target ataupun parent box_dashboard atau container_page');
	}


	//Membuka container page berdasarkan id_page_target
	container_page( id_page_target );
	return false;
}
function container_page( id_page = "#id_container_page" ) {
	//Membuka container_page berdasarkan id_page dari container_page itu sendiri

	var container_page_el = $('.container_page');
	container_page_el.removeClass('active');
	container_page_el.filter(id_page).addClass('active');
	console.log("Membuka container_page dengan id", id_page);
}
function container_view_page( param = "show" ) {
	//Kalo mau load integrasi data ada disini 

	var container_view_page_el = $('.container_view_page');
	if ( param == "show" ) {
		var txt = "buka"
		container_view_page_el.addClass('active');

	}else if ( param == "hide") {
		var txt = "tutup"

		container_view_page_el.removeClass('active');
	}
	console.log(txt, "container_view_page");
}




var data = {

	row_lesson : { 
		nama_lesson : "",
		deskripsi : "",
		status_absensi : "",
		id_file_video : "",
		source_file : "", 
		nama_file : "", 
	},

	data_lesson_media : [
	{ id_lesson_media : "", nama_media : "", deskripsi : "", id_file : "", source_file : "", nama_file : ""},  
	{ id_lesson_media : "", nama_media : "", deskripsi : "", id_file : "", source_file : "", nama_file : ""}
	],


	data_lesson_tugas : [
	{ id_lesson_tugas : "", nama_tugas : "", deskripsi : "", batas_waktu: "",id_file_media : "", source_file : "", nama_file : ""},  
	{ id_lesson_tugas : "", nama_tugas : "", deskripsi : "", batas_waktu: "",id_file_media : "", source_file : "", nama_file : ""},  
	],

	data_lesson_quiz : [
	{ id_lesson_quiz : "",  passing_grade: "", durasi_waktu: "", batas_waktu: "", status_quiz : "", id_quiz : "", nama_quiz : "", deskripsi : "" },  
	{ id_lesson_quiz : "",  passing_grade: "", durasi_waktu: "", batas_waktu: "", status_quiz : "", id_quiz : "", nama_quiz : "", deskripsi : "" },  
	],




}


