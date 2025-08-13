
<?php 

//Controller ini butuh parameter GET wajib id_course untuk semua method dan id_course dan id_lesson untuk method lesson() 
class Panel extends CI_Controller{


	public function __construct(){
		parent::__construct();
		if ( !$this->session->userdata('user_login') ) {
			redirect('Auth');
		}
	}

	//View untuk sidebar main container 
	public function view( $page, $data = [] ){

		$data['data_modal_menu'] = $this->Base_model->data_modalMenu_user;

		//Parameter wajib untuk atribut di body
		$data['data_sidebar_panel'] = $this->Base_model->data_sidebar_panel;
		$this->load->view('Panel/header', $data ); //Letak sidebar
		$this->load->view($page, $data);

		if ( !isset($data['script_add'] ) ){
			$data['script_add'] = "";
		}
		$this->load->view('Panel/footer', $data);
		$this->load->view('template/alert_flasher');
		$this->load->view('template/modal_menu_user', $data);
		$this->load->view('File/modal_select_file', $data);
	}
	//++++++++++ Route Utama User Membuka Aplikasi +++++++++++++ 
	public function index(){
		//Koridor
		$data = [];
		$this->view('Panel/index', $data);
	}
	public function profile(){
		//Koridor
		$data = [];
		$this->view('Panel/profile', $data);
	}
	public function atur_manekin(){
		//Koridor
		$data = [];

		$this->view('Panel/atur_manekin', $data);
	}

}







