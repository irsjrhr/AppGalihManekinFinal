
<?php  


class Base_model extends CI_Model{

	public 
	$key_sesi_user = "user_login",	
	$key_sesi_level = "level_login",
	$key_sesi_img = "source_file_profile",
	$data_sidebar_admin,
	$data_sidebar_user,
	$data_modalMenu_admin,
	$data_modalMenu_user,
	$data_tipe_upload;
	

	public function __construct(){

		//Untuk menjadi pilihan section
		$this->data_tipe_upload = ["video", "file"];


		//+++++++++ Admin +++++++++


		
		//Menu untuk sidebar admin 
		$this->data_sidebar_admin = [ 
			[ "menu" => "Dashboard", "icon" => "fas fa-th-large", "url" => base_url("Admin/dashboard") ],
			[ "menu" => "Atur Level", "icon" => "fas fa-key", "url" => base_url("Admin/level") ],
			[ "menu" => "Atur Account", "icon" => "fas fa-users", "url" => base_url("Admin/account") ],
			// [ "menu" => "Atur Course", "icon" => "fas fa-book", "url" => base_url("Admin/course") ],
		];
		$this->data_sidebar_panel = [ 
			[ "menu" => "Dashboard", "icon" => "fas fa-th-large", "url" => base_url("Panel") ],
			[ "menu" => "Profile", "icon" => "fas fa-user", "url" => base_url("Panel/profile") ],
			[ "menu" => "Atur Manekin", "icon" => "fas fa-pen", "url" => base_url("Panel/atur_manekin") ],
		];
		//Menu untuk sidebar user ( )
		$this->data_sidebar_user =  [
			[ "menu" => "Dashboard", "icon" => "fas fa-th-large", "url" => base_url("Panel") ],
			// [ "menu" => "My Course", "icon" => "fas fa-book", "url" => base_url("Panel/my_course") ],
			[ "menu" => "Setting", "icon" => "fas fa-cog", "url" => base_url("Panel/setting") ],
		]; 
		//Menu untuk modal menu nav admin 
		$this->data_modalMenu_admin =  [
			[ "menu" => "Panel User", "icon" => "fas fa-users", "url" => base_url("Panel") ],
			[ "menu" => "Logout", "icon" => "fas fa-sign-out-alt", "url" => base_url("Auth/logout") ],
		];
		//Menu untuk modal menu nav landing 
		$this->data_modalMenu_landing =  [
			[ "menu" => "Home", "icon" => "fas fa-th-large", "url" => base_url() ],
			[ "menu" => "Daftar Disini", "icon" => "fas fa-pen", "url" => base_url("pendaftaran-course") ],
			[ "menu" => "Konsul Dulu", "icon" => "fab fa-whatsapp", "url" => base_url("konsul") ],
		];
		//Menu untuk modal menu nav user

		$this->data_modalMenu_user =  [
			[ "menu" => "Home", "icon" => "fas fa-users", "url" => base_url() ],
			[ "menu" => "Panel User", "icon" => "fas fa-users", "url" => base_url("Panel") ],
			[ "menu" => "Logout", "icon" => "fas fa-sign-out-alt", "url" => base_url("Auth/logout") ],
		];
		if ( $this->session->userdata('level_login') == "admin" ) {
			$this->data_modalMenu_user[] = [ "menu" => "Panel Admin", "icon" => "fas fa-key", "url" => base_url("admin") ];
		}


		
	}	

	public function get_icon_img( $source_file ){

		$source_file = explode(".", $source_file);
		$last_index = count($source_file) - 1;

		$file_eks = $source_file[$last_index];
		$ico_eks = [
			"dokumen.png" => ["pdf", "docx", "xlsx", "pptx", "txt"],
			"video.png" => ["mp4", "avi", "mkv", "mov", "flv"],
			"gambar.png" => ["jpg", "png", "gif", "bmp", "svg"]
		];	

		$icon_src = false;
		foreach ($ico_eks as $key => $row_eks) {
			if ( in_array($file_eks, $row_eks) == true ) {
				$icon_src = $key; //Karena keynya adalah nama gambar
				break;
			}
		}


		return base_url() . "asset/gam/" . $icon_src;

	}

	public function random_persen($i){

		$rand_p = rand( 0, 100 );
		if ( $rand_p >= 100 ) {
			return $rand_p;
		}else{
			$hasil = $rand_p + $i;
			$kelebihan = $hasil - 100;
			if ( $kelebihan >= 0 ) {
            //Biar dipasin jadi 100 batas maksimal progress 
				$hasil = $hasil - $kelebihan;
			}
			return $hasil;

		}
	}
	//=========== Berkaitan dengan nilai dan data statis aplikasi =========================


	public function get_userLogin(){
		return "admin";
	}
	public function set_url( $controller ){
		//Method untuk membuat url pada data basis menu
		return base_url() . $controller;
	}
	public function waktu(){
		return date('Y-m-d');
	}
	public function status(){
		return 'ACTIVE';
	}

	//++++++ Method untuk menampilkan listing url option pada setiap row data di table controller fitur admin
	private 
	$target_controller, 
	$id_row_param;
	private function set_url_menuOpt( $method ){
		$url = base_url() . $this->target_controller . $method  . $this->id_row_param;
		return $url;
	}
	
	//=========== Berkaitan dengan akun sesi aplikasi =========================
	private $key_sesiUser = "login_user";
	// public function get_userLogin(){

	// 	//Nantinya ini akan diambil dari session user yang sedang login 
	// 	$login = false;
	// 	if ( $this->session->userdata($this->key_sesiUser) ) {
	// 		$login = $this->session->userdata($this->key_sesiUser);
	// 	}
	// 	return $login;
	// }

	public function set_sesi_loginUser( $row_db = [] ){
		$this->session->set_userdata( 'login_user', $row_db['user'] );
		$this->session->set_userdata( 'login_level', $row_db['level'] );
	}
	public function cek_sesi_loginUser(){
		// return 1;
		//Jika tidak ada sesi user login, maka tidak boleh masuk ke fitur fitur end user
		if ( !$this->session->userdata($this->key_sesiUser) ) {
			$this->session->set_flashdata('msg_login', 'Harap login terlebih dahulu!');
			redirect('Auth');	
		}
	}



}


































