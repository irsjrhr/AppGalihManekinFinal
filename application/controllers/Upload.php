<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Upload extends CI_Controller {

    public function index()
    {
        $this->load->view('upload_form'); // form upload
    }

    public function do_upload()
    {
        if (!isset($_FILES['userfile'])) {
            echo "Tidak ada file yang diupload!";
            return;
        }

        $filePath = $_FILES['userfile']['tmp_name'];
        $fileName = $_FILES['userfile']['name'];

        $this->load->library('S3_client');
        $url = $this->s3_client->upload($filePath, 'uploads/' . $fileName);

        echo "File berhasil diupload ke: " . $url;
    }
}
