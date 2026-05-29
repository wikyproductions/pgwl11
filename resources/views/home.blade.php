@extends('layouts.template')

@section('styles')
    <style>
        body {
            background-color: #f5f7fb;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .card-header {
            background: #962e02;
            color: white;
            font-weight: 600;
            border-radius: 12px 12px 0 0;
        }

        thead {
            background-color: #e9f2ff;
        }

        th {
            text-align: center;
            font-weight: 600;
        }

        td {
            vertical-align: middle;
        }

        tbody tr:hover {
            background-color: #f1f7ff;
            transition: 0.2s;
        }
    </style>
@endsection

@section('content')
    <!-- Content -->
    <div class="container mt-4">

        <div class="card">

            <div class="card-header">
                <h3 class="mb-0">Aplikasi Geospasial CRUD</h3>
            </div>

            <div class="card-body">
                <p> ini dibuat untuk memenuhi tugas mata kuliah Pemrograman Geospasial Web Lanjut. Aplikasi ini
                    menampilkan peta interaktif yang menunjukkan objek dengan geometri titik, garis, dan area yang dapat
                    ditambah, ditampilkan, diubah, dan dihapus. Aplikasi ini dikembangkan dengan teknologi Laravel,
                    PostgreSQL - PostGIS. </p>
            </div>
        </div> <br>

        <div class="row">
            <div class="col-3">
                <div class="card mb-4 border-primary">
                    <div class="card-header">
                        <h3>Jumlah Point</h3>
                    </div>
                    <div class="card-body text-center">
                        <h1>
                            {{ $points_count }}
                        </h1>
                    </div>
                </div>
            </div>
            <div class="col-3">
                <div class="card mb-4 border-primary">
                    <div class="card-header">
                        <h3>Jumlah Polyline</h3>
                    </div>
                    <div class="card-body text-center">
                        <h1>
                            {{ $polylines_count }}
                        </h1>
                    </div>
                </div>
            </div>
            <div class="col-3">
                <div class="card mb-4 border-primary">
                    <div class="card-header">
                        <h3>Jumlah Polygon</h3>
                    </div>
                    <div class="card-body text-center">
                        <h1>
                            {{ $polygon_count }}
                        </h1>
                    </div>
                </div>
            </div>
            <div class="col-3">
                <div class="card mb-4 border-primary">
                    <div class="card-header">
                        <h3>
                            Jumlah User
                        </h3>
                    </div>
                    <div class="card-body text-center">
                        <h1>
                            {{ $user_count }}
                        </h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
