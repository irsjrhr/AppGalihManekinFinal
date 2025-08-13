<?php 
class File extends CI_Controller {

	public function __construct() {
		parent::__construct();

		//Melakukan load model terkait controller
		$this->load->model('File_model');

		//Melakukan route untuk API
		header('Content-Type: application/json');
	}
	public function index(){
		//Ini hanya sebagai prasyarat controller
	}

	public function get_data() {
		$data = $this->File_model->get_many([]);
		$this->Base_model->send_response($data, 200);
	}
	
	// endpoint : url_service/file/post_tambah_file
	// Menambah data baru
	public function post_tambah_file() {
		$tambah_file = $this->File_model->tambah();
		$this->Base_model->send_response($tambah_file, 200);
	}

}
