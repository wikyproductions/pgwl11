@extends('layouts.template')

@section('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.8/css/dataTables.dataTables.css">
    <style>
        body {
            background-color: #f5f7fb;
        }

        .card {
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
            background: #ffffff;
        }

        .card-header {
            background: #0d6efd;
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
        .table img {
            max-width: 100px;
            height: auto;
            border-radius: 6px;
            display: block;
            margin: 0 auto;
        }
    </style>
    @endsection

@section('content')

    <!-- Content -->
    <div class="container mt-4">

        <div class="card">

            <div class="card-header">
                <h3 class="mb-0">Tabel Data Point</h3>
            </div>

            <div class="card-body">

                <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle" id="tabledatapoints">

                    <thead>
                        <tr>
                            <th style="width:60px;">No</th>
                            <th>Nama</th>
                            <th>Deskripsi</th>
                            <th>Foto</th>
                            <th>Tanggal Dibuat</th>
                        </tr>
                    </thead>

                    <tbody>
                        @php
                            $no = 1;
                        @endphp
                        @foreach ($points as $p)
                            <tr>
                                <td>{{ $no++ }}</td>
                                <td>{{ $p['name'] }}</td>
                                <td>{{ $p['description'] }}</td>
                                <td>
                                    @if(!empty($p['image']))
                                        <img src="{{ asset('storage/images/' . $p['image']) }}" alt="{{ $p['name'] }}">
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $p['created_at'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
                </div>

            </div>
        </div>


        <div class="card mt-4">

            <div class="card-header">
                <h3 class="mb-0">Tabel Data Polyline</h3>
            </div>

            <div class="card-body">

                <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle" id="tabledatapolyline">

                    <thead>
                        <tr>
                            <th style="width:60px;">No</th>
                            <th>Nama</th>
                            <th>Deskripsi</th>
                            <th>Foto</th>
                            <th>Tanggal Dibuat</th>
                        </tr>
                    </thead>

                    <tbody>
                        @php
                            $no = 1;
                        @endphp
                        @foreach ($polylines as $p)
                            <tr>
                                <td>{{ $no++ }}</td>
                                <td>{{ $p['name'] }}</td>
                                <td>{{ $p['description'] }}</td>
                                <td>@if(!empty($p['image']))
                                        <img src="{{ asset('storage/images/' . $p['image']) }}" alt="{{ $p['name'] }}">
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $p['created_at'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
                </div>

            </div>
        </div>


        <div class="card mt-4">

            <div class="card-header">
                <h3 class="mb-0">Tabel Data Polygon</h3>
            </div>

            <div class="card-body">

                <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle" id="tabledatapolygon">

                    <thead>
                        <tr>
                            <th style="width:60px;">No</th>
                            <th>Nama</th>
                            <th>Deskripsi</th>
                            <th>Foto</th>
                            <th>Tanggal Dibuat</th>
                        </tr>
                    </thead>

                    <tbody>
                        @php
                            $no = 1;
                        @endphp
                        @foreach ($polygon as $p)
                            <tr>
                                <td>{{ $no++ }}</td>
                                <td>{{ $p['name'] }}</td>
                                <td>{{ $p['description'] }}</td>
                                <td>
                                    @if(!empty($p['image']))
                                        <img src="{{ asset('storage/images/' . $p['image']) }}" alt="{{ $p['name'] }}">
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $p['created_at'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
                </div>

            </div>
        </div>

    </div>
    @endsection

    @section('scripts')
        <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
        <script src="https://cdn.datatables.net/2.3.8/js/dataTables.js"></script>

        <script>
            new DataTable('#tabledatapoints');
            new DataTable('#tabledatapolyline');
            new DataTable('#tabledatapolygon');
        </script>
    @endsection
