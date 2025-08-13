<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use Aws\S3\S3Client;
use Aws\Exception\AwsException;

class S3_client {

    protected $client;
    protected $bucket;

    public function __construct()
    {
        $CI =& get_instance();
        $CI->config->load('s3');
        $config = $CI->config->item('s3');

        $this->bucket = $config['bucket'];

        $this->client = new S3Client([
            'version'     => $config['version'],
            'region'      => $config['region'],
            'endpoint'    => $config['endpoint'],
            'credentials' => $config['credentials'],
            'use_path_style_endpoint' => true,
            'http' => [
                'verify' => false // <<< tambahkan ini
            ]
        ]);
    }

    public function upload($filePath, $keyName, $acl = 'public-read')
    {
        try {
            $result = $this->client->putObject([
                'Bucket'     => $this->bucket,
                'Key'        => $keyName,
                'SourceFile' => $filePath,
                'ACL'        => $acl
            ]);
            return $result['ObjectURL'];
        } catch (AwsException $e) {
            return $e->getMessage();
        }
    }

    public function delete($keyName)
    {
        try {
            $this->client->deleteObject([
                'Bucket' => $this->bucket,
                'Key'    => $keyName
            ]);
            return true;
        } catch (AwsException $e) {
            return $e->getMessage();
        }
    }
}
