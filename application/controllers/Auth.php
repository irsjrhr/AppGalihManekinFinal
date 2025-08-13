<?php 

class Auth extends CI_Controller{

	public function __construct(){
		parent::__construct();
	}
	public function view( $view, $data = []){
		$this->load->view( "Auth/header", $data );
		$this->load->view( $view, $data );
		$this->load->view( "Auth/footer", $data );
		$this->load->view( "template/alert_flasher", $data );
	}
	public function index(){
		//Tampilan form login
		$data =[];
		$this->view('Auth/index', $data);
	}
	public function sign(){
		//Tampilan form login
		$data =[];
		$this->view('Auth/sign', $data);
	}

	public function set_sesi(){
		$user = $this->input->get('user');
		$level = $this->input->get('level');
		$source_file_profile = $this->input->get('source_file_profile');
		$key_sesi_user = $this->Base_model->key_sesi_user;	
		$key_sesi_level = $this->Base_model->key_sesi_level;
		$key_sesi_img = $this->Base_model->key_sesi_img;

		//Set di sisi server controller
		$this->session->set_userdata($key_sesi_user, $user );
		$this->session->set_userdata($key_sesi_level, $level );
		$this->session->set_userdata($key_sesi_img, $source_file_profile );

		// Set di sisi client 
		echo "<script>
		localStorage.setItem('$key_sesi_user', '$user');
		localStorage.setItem('$key_sesi_level', '$level');
		localStorage.setItem('$key_sesi_img', '$source_file_profile');

		window.location.href = '".base_url()."Panel'
		</script>
		";

	}

	public function logout(){
    	// Hapus semua session di server
		$this->session->sess_destroy();

   		// Hapus localStorage di sisi client dan redirect
		echo "<script>
		localStorage.removeItem('user_login');
		localStorage.removeItem('level_login');
		localStorage.removeItem('source_file_profile');
		window.location.href = '" . base_url('Auth') . "';
		</script>";
	}








}