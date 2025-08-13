<?php 

class Manekin extends CI_Controller{

	private 
	$data_manekin_rambut_laki,
	$data_manekin_kepala_laki,
	$data_manekin_rambut_perempuan,
	$data_manekin_kepala_perempuan;

	public function __construct(){
		parent::__construct();

		$this->data_manekin_rambut_laki = [];
		$this->data_manekin_kepala_laki = [];

		//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

		$this->data_manekin_rambut_perempuan = [];
		$this->data_manekin_kepala_perempuan = [];

	}
	public function index(){

		if ( !$this->session->userdata('user_login') ) {
			redirect('Panel');
		}

		$data = [];

		$param_gender = $this->input->get('param_gender');

		//Ambil kepala
		$this->db->where( 'gender', "$param_gender" );
		$this->db->where('kategori', "kepala");
		$data_manekin_kepala = $this->db->get('data_manekin')->result_array();

		//Ambil rambut
		$this->db->where( 'gender', "$param_gender" );
		$this->db->where('kategori', "rambut");
		$data_manekin_rambut = $this->db->get('data_manekin')->result_array();


		$data['data_manekin_kepala'] = $data_manekin_kepala;
		$data['data_manekin_rambut'] = $data_manekin_rambut;
		$data['param_gender'] = $param_gender;
		$this->load->view('Manekin/header', $data);
		$this->load->view('Manekin/index', $data);
		$this->load->view('Manekin/footer', $data);
	}

}
