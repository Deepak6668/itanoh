<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use Config\Database;
use CodeIgniter\I18n\Time;

/**
 * Lightweight visitor counter.
 * Avoids external IP API + heavy DELETE on every request (was making uploads/pages very slow).
 */
class VisitorCountFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Skip AJAX / file uploads / background polls.
        if ($request->isAJAX()) {
            return;
        }
        $method = strtoupper($request->getMethod());
        if ($method !== 'GET') {
            return;
        }

        $session = session();
        // Run at most once per browser session.
        if ($session->get('itanoh_visit_logged')) {
            return;
        }

        try {
            $db = Database::connect();
            $ipAddress = $request->getIPAddress();
            $today = Time::now()->toDateString();

            $exists = $db->table('user_visit')
                ->where('ip', $ipAddress)
                ->where('created_at >=', $today . ' 00:00:00')
                ->countAllResults();

            if (!$exists) {
                $db->table('user_visit')->insert([
                    'ip'         => $ipAddress,
                    'country'    => 'Unknown',
                    'created_at' => Time::now(),
                ]);
            }

            // Cleanup old rows occasionally (1% of requests), not every hit.
            if (random_int(1, 100) === 1) {
                $threeMonthsAgo = Time::now()->subMonths(3)->toDateString();
                $db->table('user_visit')
                    ->where('created_at <', $threeMonthsAgo)
                    ->delete();
            }

            $session->set('itanoh_visit_logged', 1);
        } catch (\Throwable $e) {
            // Never block the page for visitor stats.
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No-op
    }
}
