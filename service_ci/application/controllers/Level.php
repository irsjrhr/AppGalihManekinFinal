<?php 
class Level extends CI_Controller {

	public function __construct() {
		parent::__construct();

		//Melakukan load model terkait controller
		$this->load->model('Level_model');

		//Melakukan route untuk API
		header('Content-Type: application/json');
	}
	public function index(){
		//Ini hanya sebagai prasyarat controller
	}

	// endpoint : url_service/level/get_data
	// Mengambil banyak data
	public function get_data(){
		/* 
		Mengembalikan array kosong kalo gak ada 
		Mengembalikan array index multidimensi isi arr assocatif kalo ada 
		*/
		$data = $this->Level_model->get_many([]);

		$this->Base_model->send_response($data, 200);
	}

	// endpoint : url_service/level/get_row
	// Mengambil 1 data
	public function get_row(){
		/* 
		Mengembalikan null kalo gak ada 
		Mengembalikan array associatif kalo ada 
		*/
		$data = $this->Level_model->get_single([]);

		$this->Base_model->send_response($data, 200);
	}

	// endpoint : url_service/level/post_tambah_data
	// Menambah data baru
	public function post_tambah_data() {
		$result = $this->Level_model->tambah();
		$this->Base_model->send_response($result, 200);
	}
}
