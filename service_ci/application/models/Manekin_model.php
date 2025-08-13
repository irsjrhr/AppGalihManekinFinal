<?php 

class Manekin_model extends CI_Model{

	// Tabel model : data_manekin
	// Tabel relasi : data_level
	public function __construct(){
		parent::__construct();
		
	}

	public function get_many( $where = [] ){

		//Karena berelasi maka kita ambil dari pk nya di tabel data level
		$this->db->select("*");
		// $where itu adalah array associatif [ "nama_kolom" => "value" ]
		// Mengembalikan 2 dimensi dengan banyak data dengan method ->result_array()
		//Where disini bertindak sebagai filter dengan logika AND yang optional atau jika misalnya tidak ada where data tetap diambil tanpa filter
		foreach ($where as $key_kolom => $value) {
			$this->db->where($key_kolom, $value);
		}

		//Mengurutkan berdasrkan status yang ACTIVE dan waktunya yang terbaru/terbesar
		// $this->db->order_by("CASE WHEN status = 'ACTIVE' THEN 1 ELSE 2 END", 'ASC'); //Mengurutkan berdasrkan status yang ACTIVE
		$this->db->order_by('data_manekin.waktu', 'DESC');  // Mengurutkan berdasarkan kolom waktu


		$result = $this->db->get('data_manekin')->result_array();
			//Lakukan agar menjadi suatu penyetaraan yang dapat dihitung, jadi yang keluar itu pasti array
		if ( $result == null ) {
			
			$result = [];
		}
		return $result; //Mengembalikan pasti array multi dimensi,
	}
	public function get_single( $where = []   ){
		// $where itu adalah array associatif [ "nama_kolom" => "value" ]
		// Jadi untuk mengambil single ini harus ada kondisi, gak boleh tidak ada 
		//Mengembalikan 1 dimensi dengan methode ->row_array()

		$this->db->select('*');

		if ( count($where) > 0 ) {
					//Jika ada kondisinya 
			foreach ($where as $key => $value) {
				$this->db->where( $key, $value );
			}
			$result = $this->db->get('data_manekin')->row_array(); 
		}else{
			$result = [];
		}
		
		
		//Kalo datanya kosong, maka kembalikan menjadi null
		if ( is_array($result) && empty($result) ) {
			$result = null;
		}
		return $result; 
	}



	public function tambah(){

		/*
		- Validasi konfirmasi password
		- Validasi user dan email double dengan aturan user dan email belum pernah digunakan di akun manapun
		*/




		$response = $this->tambah_manekin();

		return $response;
	}




	public function tambah_manekin(){

		$nama_model = $this->input->post('nama_model', TRUE);
		$kategori = $this->input->post('kategori', TRUE);
		$gender = $this->input->post('gender', TRUE);
		$id_file_thumb = $this->input->post('id_file_thumb', TRUE);
		$source_file_thumb = $this->input->post('source_file_thumb', TRUE);
		$id_file_model = $this->input->post('id_file_model', TRUE);
		$source_file_model = $this->input->post('source_file_model', TRUE);
		$waktu = $this->Base_model->waktu();
		$status = $this->Base_model->status();


		$data = array(
			'id_model' => null,
			'nama_model' => $nama_model,
			'kategori' => $kategori,
			'gender' => $gender,
			'id_file_thumb' => $id_file_thumb,
			'source_file_thumb' => $source_file_thumb,
			'id_file_model' => $id_file_model,
			'source_file_model' => $source_file_model,
			'waktu' => $waktu,
			'status' => $status,
		);

		$tambah_data = $this->db->insert('data_manekin', $data);
		if ( $tambah_data == true ) {
			$response['status'] = true ;
			$response['msg'] = "Model berhasil ditambahkan";
		}else{
			$response['status'] = false;
			$response['msg'] = "Model gagal ditambahkan, masalah query!!";
		}
		return $response;

	}



}