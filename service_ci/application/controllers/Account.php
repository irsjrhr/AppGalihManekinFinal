<?php 
class Account extends CI_Controller {

	public function __construct() {
		parent::__construct();

		//Melakukan load model terkait controller
		$this->load->model('User_model');
		$this->load->model('Account_model');

		//Melakukan route untuk API
		header('Content-Type: application/json');
	}
	public function index(){
		//Ini hanya sebagai prasyarat controller
	}



	// endpoint : url_service/account/get_data
	// Mengambil banyak data
	public function get_data(){
		/* 
		Mengembalikan array kosong kalo gak ada 
		Mengembalikan array index multidimensi isi arr assocatif kalo ada 
		*/
		$data = $this->User_model->get_many([]);

		$this->Base_model->send_response($data, 200);
	}

	// endpoint : url_service/account/get_row
	// Mengambil 1 data
	public function get_row(){
		/* 
		Mengembalikan null kalo gak ada 
		Mengembalikan array associatif kalo ada 
		*/

		if (isset($_GET['by_user'])) {
			$by_user = $_GET['by_user'];
			$data = $this->User_model->get_single(['user' => $by_user]);
		}else{
			$data = $this->User_model->get_single([]);

		}

		$this->Base_model->send_response($data, 200);
	}


	// endpoint : url_service/account/post_tambah_data
	// Menambah data baru
	public function post_tambah_data() {
		$result = $this->User_model->tambah();
		$this->Base_model->send_response($result, 200);
	}
	public function post_update_data() {
		$user = $this->input->get('by_user', TRUE);
		$result = $this->Account_model->update_user_byUser( $user );
		$this->Base_model->send_response($result, 200);
	}
	public function post_login(){
		$result = $this->Account_model->login();
		$this->Base_model->send_response($result, 200);
	}
	public function post_sign(){

		$user = $this->input->post('user');
		$row_db = $this->User_model->get_single(['user' => $user]);
		if ( empty( $row_db ) ) {
			$user = $this->input->post('user', TRUE);
			$password = $this->input->post('password', TRUE);
			$id_file_profile = "";
			$source_file_profile = "";
			$nama = $this->input->post('nama', TRUE);
			$email = $this->input->post('email', TRUE);
			$level = "user";
			$alamat = "NULL";
			$waktu = $this->Base_model->waktu();
			$status = $this->Base_model->status();

			$user_pembuat = "";

			$data = array(
				'id_user' => null,
				'user' =>  $user,
				'user_pembuat' =>  $user_pembuat,
				'password' =>  $password,
				'id_file_profile' =>  $id_file_profile,
				'source_file_profile' =>  $source_file_profile,
				'nama' =>  $nama,
				'alamat' =>  $alamat,
				'email' =>  $email,
				'level' =>  $level,
				'waktu' => $waktu,
				'status' => $status,
			);

			$tambah_data = $this->db->insert('data_user', $data);
			if ( $tambah_data == true ) {
				$response['status'] = true ;
				$response['msg'] = "Akun berhasil didaftarkan";
			}else{
				$response['status'] = false;
				$response['msg'] = "Akun gagal didaftarkan, masalah query!!";
			}
		}else{	
			$response['status'] = false;
			$response['msg'] = "Akun gagal didaftarkan, user sudah digunakan!!";
		}

		$result = $response;

		$this->Base_model->send_response($result, 200);
	}




}
