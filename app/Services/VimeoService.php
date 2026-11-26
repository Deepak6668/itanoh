<?php

namespace App\Services;

use Vimeo\Vimeo;
use App\Config\Vimeos;

class VimeoService
{
    protected $vimeo;
    // private $client;

    public function __construct()
    {
        $config = new Vimeos();
        $this->vimeo = new Vimeo($config->clientId, $config->clientSecret);
        $this->vimeo->setToken($config->accessToken);
        
       /* $client_id = $config->clientId;
        $client_secret = $config->clientSecret;
        $access_token = $config->accessToken;

        $this->client = new Vimeo($client_id, $client_secret, $access_token);*/
    }

    public function uploadVideo($filePath)
    {
        try {
            $uri = $this->vimeo->upload($filePath);
            $videoData = $this->vimeo->request($uri . '?fields=link');
            return $videoData['body']['link'];
        } catch (\Exception $e) {
            return 'Error uploading video: ' . $e->getMessage();
        }
    }
    
    public function getVideo($video_id)
    {
        $response = $this->vimeo->request("/videos/{$video_id}", [], 'GET');
    
        if ($response['status'] === 200) {
            $videoDetails = $response['body'];
    
            // Check if 'files' array exists in the response
            if (isset($videoDetails['files']) && is_array($videoDetails['files'])) {
                $lowestQualityFile = null;
    
                // Loop through the files to find the one with the lowest resolution
                foreach ($videoDetails['files'] as $file) {
                    if (isset($file['height'])) {
                        if (is_null($lowestQualityFile) || $file['height'] < $lowestQualityFile['height']) {
                            $lowestQualityFile = $file;
                        }
                    }
                }
    
                // Return the URL of the lowest quality video
                if ($lowestQualityFile) {
                    return $lowestQualityFile['link']; // Return the lowest quality video link
                }
            }
    
            return 'No video files found.';
        } elseif ($response['status'] === 404) {
            return 'Video not found.';
        } else {
            return 'Error fetching video details: ' . $response['status'];
        }
    }

}
