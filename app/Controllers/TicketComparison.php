<?php

namespace App\Controllers;

use Config\Database;

class TicketComparison extends BaseController
{
    public function index()
    {
        $db = Database::connect();

        $originId      = $this->request->getGet('origin_city_id') ?: $this->request->getGet('origin');
        $destinationId = $this->request->getGet('destination_city_id') ?: $this->request->getGet('destination');
        $departureDate = $this->request->getGet('departure_date') ?: $this->request->getGet('date');
        $sortBy        = $this->request->getGet('sort') ?? 'price_asc';

        $cityFields = $db->getFieldNames('cities');
        $cityCol    = 'city_name';
        foreach (['city_name', 'nama_kota', 'name', 'kota'] as $candidate) {
            if (in_array($candidate, $cityFields, true)) {
                $cityCol = $candidate;
                break;
            }
        }

        $operatorFields  = $db->getFieldNames('bus_operators');
        $operatorNameCol = null;
        foreach (['operator_name', 'name', 'nama_operator', 'nama'] as $candidate) {
            if (in_array($candidate, $operatorFields, true)) {
                $operatorNameCol = $candidate;
                break;
            }
        }

        $defaultUrlCol    = in_array('default_booking_url', $operatorFields, true) ? 'bo.default_booking_url' : 'NULL';
        $operatorNameExpr = $operatorNameCol !== null ? "bo.{$operatorNameCol}" : "'Operator Bus'";

        $busFields   = $db->getFieldNames('buses');
        $busNameExpr = in_array('bus_name', $busFields, true) ? 'b.bus_name' : "''";
        $busTypeExpr = in_array('bus_type', $busFields, true) ? 'b.bus_type' : "''";

        $routeFields     = $db->getFieldNames('routes');
        $originTermExpr  = in_array('origin_terminal', $routeFields, true)
            ? "COALESCE(NULLIF(r.origin_terminal, ''), co.{$cityCol})"
            : "co.{$cityCol}";
        $destTermExpr    = in_array('destination_terminal', $routeFields, true)
            ? "COALESCE(NULLIF(r.destination_terminal, ''), cd.{$cityCol})"
            : "cd.{$cityCol}";
        $durationExpr    = in_array('duration_minutes', $routeFields, true) ? 'r.duration_minutes' : 'NULL';
        $distanceExpr    = in_array('distance_km', $routeFields, true) ? 'r.distance_km' : 'NULL';

        $schedFields     = $db->getFieldNames('schedules');
        $availSeatsExpr  = in_array('available_seats', $schedFields, true) ? 's.available_seats' : 'NULL';
        $totalSeatsExpr  = in_array('total_seats', $schedFields, true) ? 's.total_seats' : 'NULL';
        $ratingExpr      = in_array('rating', $schedFields, true) ? 's.rating' : 'NULL';
        $reviewCntExpr   = in_array('review_count', $schedFields, true) ? 's.review_count' : 'NULL';
        $facilitiesExpr  = in_array('facilities', $schedFields, true) ? 's.facilities' : 'NULL';
        $badgesExpr      = in_array('badges', $schedFields, true) ? 's.badges' : 'NULL';
        $photoExtExpr    = in_array('photo_exterior', $schedFields, true) ? 's.photo_exterior' : 'NULL';
        $photoIntExpr    = in_array('photo_interior', $schedFields, true) ? 's.photo_interior' : 'NULL';
        $extraPhotoExpr  = in_array('extra_photos_count', $schedFields, true) ? 's.extra_photos_count' : '15';
        $hasBookingUrl   = in_array('booking_url', $schedFields, true);
        $bookingUrlExpr  = $hasBookingUrl ? 's.booking_url' : 'NULL';
        $targetUrlExpr   = $hasBookingUrl
            ? "COALESCE(NULLIF(s.booking_url, ''), {$defaultUrlCol})"
            : "{$defaultUrlCol}";

        $cities = $db->table('cities')
            ->select("id, {$cityCol} AS city_label", false)
            ->orderBy($cityCol, 'ASC')
            ->get()
            ->getResultArray();

        $selectSql = "s.id, s.departure_time, s.arrival_time, s.price, s.platform_name, "
            . "{$bookingUrlExpr} AS booking_url, "
            . "{$operatorNameExpr} AS operator_name, {$defaultUrlCol} AS default_booking_url, "
            . "{$busNameExpr} AS bus_name, {$busTypeExpr} AS bus_type, "
            . "{$targetUrlExpr} AS target_url, "
            . "{$durationExpr} AS duration_minutes, {$distanceExpr} AS distance_km, "
            . "co.{$cityCol} AS origin_city, cd.{$cityCol} AS destination_city, "
            . "{$originTermExpr} AS origin_terminal, {$destTermExpr} AS destination_terminal, "
            . "{$availSeatsExpr} AS available_seats, {$totalSeatsExpr} AS total_seats, "
            . "{$ratingExpr} AS rating, {$reviewCntExpr} AS review_count, "
            . "{$facilitiesExpr} AS facilities, {$badgesExpr} AS badges, "
            . "{$photoExtExpr} AS photo_exterior, {$photoIntExpr} AS photo_interior, "
            . "{$extraPhotoExpr} AS extra_photos_count";

        $builder = $db->table('schedules s')
            ->select($selectSql, false)
            ->join('routes r', 'r.id = s.route_id', 'left')
            ->join('cities co', 'co.id = r.origin_city_id', 'left')
            ->join('cities cd', 'cd.id = r.destination_city_id', 'left')
            ->join('buses b', 'b.id = s.bus_id', 'left')
            ->join('bus_operators bo', 'bo.id = b.operator_id', 'left')
            ->where('s.status', 'active');

        if (! empty($originId)) {
            $builder->where('r.origin_city_id', (int) $originId);
        }

        if (! empty($destinationId)) {
            $builder->where('r.destination_city_id', (int) $destinationId);
        }

        if (! empty($departureDate)) {
            $builder->where('DATE(s.departure_time)', $departureDate);
        }

        if ($sortBy === 'departure_asc') {
            $builder->orderBy('s.departure_time', 'ASC');
        } else {
            $builder->orderBy('s.price', 'ASC');
        }

        $schedules = $builder->get()->getResultArray();

        return view('tickets/comparison', [
            'schedules'     => $schedules,
            'cities'        => $cities,
            'originId'      => $originId,
            'destinationId' => $destinationId,
            'departureDate' => $departureDate,
            'sortBy'        => $sortBy,
        ]);
    }
}