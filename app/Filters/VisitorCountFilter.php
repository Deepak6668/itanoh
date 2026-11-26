<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use Config\Database;
use CodeIgniter\I18n\Time;
use Config\Services;
use CodeIgniter\Database\BaseConnection;

class VisitorCountFilter implements FilterInterface
{
    protected $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        $ipAddress = $request->getIPAddress();
        $threeMonthsAgo = Time::now()->subMonths(3)->toDateString();
        $today = Time::now()->toDateString();

        // Delete records older than three months
        $this->db->table('user_visit')
            ->where('created_at <', $threeMonthsAgo)
            ->delete();

        // Check if the IP exists in the last 3 months
        $exists = $this->db->table('user_visit')
            ->where('ip', $ipAddress)
            ->where('created_at >=', $threeMonthsAgo)
            ->where('created_at <=', $today)
            ->countAllResults();

        if (!$exists) {
            // Get country using an external service (optional)
            $country = $this->getCountryFromIP($ipAddress);

            // Insert new visit
            $this->db->table('user_visit')->insert([
                'ip' => $ipAddress,
                'country' => $country,
                'created_at' => Time::now()
            ]);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No action needed after response
    }

    private function getCountryFromIP($ip)
    {
        // Example of using an external API (replace with your own logic)
        /*$json = @file_get_contents("http://ip-api.com/json/{$ip}");
        $data = json_decode($json, true);
        return $data && isset($data['country']) ? $data['country'] : 'Unknown';*/
        $url = "http://ip-api.com/json/{$ip}";
    
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        
        $response = curl_exec($ch);
        curl_close($ch);

        $data = json_decode($response, true);
        
        return ($data && isset($data['country'])) ? $data['country'] : 'Unknown';
    }
}