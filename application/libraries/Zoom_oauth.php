<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Zoom_oauth {
    private $client_id = 'd__ylD2JQc27tqK-cl_upw';      // Ganti sesuai milikmu
    private $client_secret = 'sbIzBv_9TB2zFJleZfWEuA';  // Ganti sesuai milikmu
    private $access_token = null;
    private $token_expiry = null;

    private $CI;

    public function __construct() {
        $this->CI =& get_instance();
    }

    public function get_access_token() {
        if ($this->access_token && time() < $this->token_expiry) {
            return $this->access_token;
        }

        $url = 'https://zoom.us/oauth/token?grant_type=client_credentials';
        $headers = [
            'Authorization: Basic ' . base64_encode($this->client_id . ':' . $this->client_secret)
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPGET, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        // Untuk development, bisa dimatikan SSL verify (tidak disarankan di production)
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

        $response = curl_exec($ch);
        if ($response === false) {
            curl_close($ch);
            return false;
        }

        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpcode == 200) {
            $result = json_decode($res_
