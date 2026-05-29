<?php

namespace App\Http\Controllers;

use App\Models\pointsModel;
use App\Models\polylinesModel;
use App\Models\polygonModel;
use App\Models\User;
use Illuminate\Http\Request;

class PageController extends Controller
{
    protected $points;
    protected $polylines;
    protected $polygon;
    protected $user;

    public function __construct()
    {
        $this->points = new pointsModel();
        $this->polylines = new polylinesModel();
        $this->polygon = new polygonModel();
        $this->user = new User();
    }


    public function landingpage()
    {
        $data = [
            'title' => 'PGWL',
            'points_count' => $this->points->count(),
            'polylines_count' => $this->polylines->count(),
            'polygon_count' => $this->polygon->count(),
            'user_count' => $this->user->count(),
        ];

        return view('home', $data);
    }

    public function tabel()
    {

        $data = [
            'title' => 'Tabel',
            'points' => \App\Models\pointsModel::all(),
            'polylines' => \App\Models\polylinesModel::all(),
            'polygon' => \App\Models\polygonModel::all(),
        ];

        return view('table', $data);
    }

    public function peta()
    {
        $data = [
            'title' => 'Peta',
        ];

        return view('map', $data);
    }
}
