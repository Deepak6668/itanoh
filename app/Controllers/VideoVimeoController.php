<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use GuzzleHttp\Client;

class VideoController extends Controller
{
    public function uploadToVimeo()
    {
        // Load your Vimeo API credentials from .env or config files
        $clientId = getenv('VIMEO_CLIENT_ID');
        $clientSecret = getenv('VIMEO_CLIENT_SECRET');
        $accessToken = getenv('VIMEO_ACCESS_TOKEN');

        // Set up Guzzle HTTP client
        $client = new Client();

        // Make a request to upload the video
        $response = $client->request('POST', 'https://api.vimeo.com/me/videos', [
            'headers' => [
                'Authorization' => 'Bearer ' . $accessToken,
            ],
            'multipart' => [
                [
                    'name' => 'file_data',
                    'contents' => fopen('path_to_your_video.mp4', 'r'),
                ],
            ],
        ]);

        // Handle the response accordingly
        $body = $response->getBody();
        $videoInfo = json_decode($body);

        // Process $videoInfo, which contains information about the uploaded video

        // Redirect or display appropriate response to the user
    }
}
