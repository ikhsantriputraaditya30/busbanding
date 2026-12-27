<?php

namespace App\Services;

use Config\Database;

class FeedbackBox
{
    public function forRoute(string $routeKey): array
    {
        $db    = Database::connect();
        $empty = ['available' => false, 'items' => [], 'avg' => 0.0, 'count' => 0, 'mine' => null];

        if (! $db->tableExists('route_feedback')) {
            return $empty;
        }

        $items = $db->query(
            "SELECT f.id, f.user_id, f.rating, f.comment, f.created_at, u.name
             FROM route_feedback f
             JOIN users u ON u.id = f.user_id
             WHERE f.route_key = ?
             ORDER BY f.created_at DESC
             LIMIT 20",
            [$routeKey]
        )->getResultArray();

        $stat = $db->query(
            "SELECT COUNT(*) AS c, AVG(rating) AS a FROM route_feedback WHERE route_key = ?",
            [$routeKey]
        )->getRowArray();

        $mine = null;
        $uid  = (int) session()->get('user_id');
        if ($uid > 0) {
            $mine = $db->query(
                "SELECT rating, comment FROM route_feedback WHERE route_key = ? AND user_id = ? LIMIT 1",
                [$routeKey, $uid]
            )->getRowArray() ?: null;
        }

        return [
            'available' => true,
            'items'     => $items,
            'avg'       => round((float) ($stat['a'] ?? 0), 1),
            'count'     => (int) ($stat['c'] ?? 0),
            'mine'      => $mine,
        ];
    }
}