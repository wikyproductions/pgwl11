@extends('layouts.template')

@section('styles')
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <!-- Leaflet Draw CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        /* Map height = full screen - navbar */
        #map {
            height: calc(100vh - 60px);
            width: 100%;
        }
    </style>
@endsection

@section('content')
    <div id="map"></div>

    {{-- Modal form Input Point --}}
    <div class="modal" tabindex="-1" id="modalInputPoint">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Input Point</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('points.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name"
                                placeholder="Fill name here...">
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="geometry_point" class="form-label">Geometry</label>
                            <textarea class="form-control" id="geometry_point" name="geometry_point" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label">Image</label>
                            <input class="form-control" type="file" id="image" name="image"
                                onchange="document.getElementById('preview-image-point').src = window.URL.createObjectURL(this.files[0])">
                        </div>
                        <div>
                            <img src="" alt="" id="preview-image-point" class="img-thumbnail"
                                width="400">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal form Input Polyline --}}
    <div class="modal" tabindex="-1" id="modalInputPolyline">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Input Polyline</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('polylines.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name"
                                placeholder="Fill name here...">
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="geometry_polyline" class="form-label">Geometry</label>
                            <textarea class="form-control" id="geometry_polyline" name="geometry_polyline" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label">Image</label>
                            <input class="form-control" type="file" id="image" name="image"
                                onchange="document.getElementById('preview-image-polyline').src = window.URL.createObjectURL(this.files[0])">
                        </div>
                        <div>
                            <img src="" alt="" id="preview-image-polyline" class="img-thumbnail"
                                width="400">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal form Input Polygon --}}
    <div class="modal" tabindex="-1" id="modalInputPolygon">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Input Polygon</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('polygon.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name"
                                placeholder="Fill name here...">
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="geometry_polygon" class="form-label">Geometry</label>
                            <textarea class="form-control" id="geometry_polygon" name="geometry_polygon" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label">Image</label>
                            <input class="form-control" type="file" id="image" name="image"
                                onchange="document.getElementById('preview-image-polygon').src = window.URL.createObjectURL(this.files[0])">
                        </div>
                        <div>
                            <img src="" alt="" id="preview-image-polygon" class="img-thumbnail"
                                width="400">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <!-- Leaflet Draw JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js"></script>
    <!-- Terraformer -->
    <script src="https://unpkg.com/@terraformer/wkt"></script>
    <!-- JQUERY -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
        // Inisialisasi peta
        var map = L.map('map').setView([-7.7956, 110.3695], 10);

        // Basemap OSM
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        /* Digitize Function */
        var drawnItems = new L.FeatureGroup();
        map.addLayer(drawnItems);

        var drawControl = new L.Control.Draw({
            draw: {
                position: 'topleft',
                polyline: true,
                polygon: true,
                rectangle: true,
                circle: false,
                marker: true,
                circlemarker: false
            },
            edit: false
        });

        map.addControl(drawControl);

        map.on('draw:created', function(e) {
            var type = e.layerType,
                layer = e.layer;

            console.log(type);

            var drawnJSONObject = layer.toGeoJSON();
            var objectGeometry = Terraformer.geojsonToWKT(drawnJSONObject.geometry);

            console.log(drawnJSONObject);
            console.log(objectGeometry);

            if (type === 'polyline') {
                //set value geometry to geometry_polyline textarea
                $('#geometry_polyline').val(objectGeometry);

                //show modal input polyline
                $('#modalInputPolyline').modal('show');

                //modal dismiss reload page
                $('#modalInputPolyline').on('hidden.bs.modal', function() {
                    location.reload();
                });

            } else if (type === 'polygon' || type === 'rectangle') {
                //set value geometry to geometry_polygon textarea
                $('#geometry_polygon').val(objectGeometry);

                //show modal input polygon
                $('#modalInputPolygon').modal('show');

                //modal dismiss reload page
                $('#modalInputPolygon').on('hidden.bs.modal', function() {
                    location.reload();
                });
            } else if (type === 'marker') {
                //set value geometry to geometry_input textarea
                $('#geometry_point').val(objectGeometry);

                //show modal input point
                $('#modalInputPoint').modal('show');

                //modal dismiss reload page
                $('#modalInputPoint').on('hidden.bs.modal', function() {
                    location.reload();
                });
            } else {
                console.log('undefined');
            }

            drawnItems.addLayer(layer);
        });

        // Marker contoh
        //var marker = L.marker([-7.7956, 110.3695]).addTo(map);
        //marker.bindPopup("<b>Kota Yogyakarta</b><br>Pusat Provinsi DIY").openPopup();

        // Layer control contoh
        var satellite = L.tileLayer(
            'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}'
        );

        //Point Layer
        var points = L.geoJSON(null, {
            // onEachFeature
            onEachFeature: function(feature, layer) {

                //Route Delete Point
                var routedelete = "{{ route('points.delete', ':id') }}";
                routedelete = routedelete.replace(':id', feature.properties.id);

                //Route Edit Point
                var routeedit = "{{ route('points.edit', ':id') }}";
                routeedit = routeedit.replace(':id', feature.properties.id);

                var popup_content = "Nama: " + feature.properties.name + "<br>" +
                    "Deskripsi: " + feature.properties.description + "<br>" +
                    "Dibuat: " + feature.properties.created_at + "<br>" +
                    "<img src='{{ asset('storage/images/') }}/" + feature.properties.image +
                    "' alt='' class='img-thumbnail' width='400'>" +
                    "<br><br>" +
                    "<div class= 'row'>"+
                        "<div class= 'col-6'>" +
                            "<form action='" + routedelete + "' method='post'>" +
                            "<input type='hidden' name='_token' value='{{ csrf_token() }}'>" +
                            "<input type='hidden' name='_method' value='DELETE'>" +
                            "<button type='submit' class='btn btn-sm btn-danger' title='Hapus Feature' " +
                            "onclick='return confirm('Apakah anda ingin menghapus data ini?')>" +
                            "<i class='fa-solid fa-trash-can'></i> Hapus</button>" +
                            "</form>" +
                        "</div>" +
                        "<div class= 'col-6'>" +
                            "<a href='" +routeedit + "' class='btn btn-warning btn-sm' title='Edit Point'><i class='fa-solid fa-pen-to-square'></i>Edit Point</a>"
                        "</div>";
                            layer.on({
                    click: function(e) {
                        points.bindPopup(popup_content);
                    },
                });
            },
        });

        // Polyline Layer
        var polylines = L.geoJSON(null, {
            style: function(feature) {
                return {
                    color: '#ff0000', // warna garis
                    weight: 3,
                    opacity: 1
                };
            },

            onEachFeature: function(feature, layer) {
                //Route Delete Polyline
                var routedelete = "{{ route('polylines.delete', ':id') }}";
                routedelete = routedelete.replace(':id', feature.properties.id);

                 //Route Edit Polyline
                var routeedit = "{{ route('polylines.edit', ':id') }}";
                routeedit = routeedit.replace(':id', feature.properties.id);

                var popup_content = "Nama: " + feature.properties.name + "<br>" +
                    "Deskripsi: " + feature.properties.description + "<br>" +
                    "Dibuat: " + feature.properties.created_at + "<br>" +
                    "<img src='{{ asset('storage/images/') }}/" + feature.properties.image +
                    "' alt='' class='img-thumbnail' width='400'>" +
                    "<br><br>" +
                    "<div class= 'row'>"+
                        "<div class= 'col-6'>" +
                            "<form action='" + routedelete + "' method='post'>" +
                            "<input type='hidden' name='_token' value='{{ csrf_token() }}'>" +
                            "<input type='hidden' name='_method' value='DELETE'>" +
                            "<button type='submit' class='btn btn-sm btn-danger' title='Hapus Feature' " +
                            "onclick='return confirm('Apakah anda ingin menghapus data ini?')>" +
                            "<i class='fa-solid fa-trash-can'></i> Hapus</button>" +
                            "</form>" +
                        "</div>" +
                        "<div class= 'col-6'>" +
                            "<a href='" +routeedit + "' class='btn btn-warning btn-sm' title='Edit Polyline'><i class='fa-solid fa-pen-to-square'></i>Edit Polyline</a>"
                        "</div>";

                layer.on({
                    click: function(e) {
                        polylines.bindPopup(popup_content);
                    },
                });
            },
        });

        // Polygon Layer
        var polygon = L.geoJSON(null, {
            style: function(feature) {
                return {
                    color: '#0000ff', // warna border
                    fillColor: '#0000ff', // warna isi
                    fillOpacity: 0.3,
                    weight: 2,
                    opacity: 1
                };
            },
            onEachFeature: function(feature, layer) {
                //Route Delete Point
                var routedelete = "{{ route('polygon.delete', ':id') }}";
                routedelete = routedelete.replace(':id', feature.properties.id);

                //Route Edit Polygons
                var routeedit = "{{ route('polygon.edit', ':id') }}";
                routeedit = routeedit.replace(':id', feature.properties.id);

                var popup_content = "Nama: " + feature.properties.name + "<br>" +
                    "Deskripsi: " + feature.properties.description + "<br>" +
                    "Dibuat: " + feature.properties.created_at + "<br>" +
                    "<img src='{{ asset('storage/images/') }}/" + feature.properties.image +
                    "' alt='' class='img-thumbnail' width='400'>" +
                    "<br><br>" +
                    "<div class= 'row'>"+
                        "<div class= 'col-6'>" +
                            "<form action='" + routedelete + "' method='post'>" +
                            "<input type='hidden' name='_token' value='{{ csrf_token() }}'>" +
                            "<input type='hidden' name='_method' value='DELETE'>" +
                            "<button type='submit' class='btn btn-sm btn-danger' title='Hapus Feature' " +
                            "onclick='return confirm('Apakah anda ingin menghapus data ini?')>" +
                            "<i class='fa-solid fa-trash-can'></i> Hapus</button>" +
                            "</form>" +
                        "</div>" +
                        "<div class= 'col-6'>" +
                            "<a href='" +routeedit + "' class='btn btn-warning btn-sm' title='Edit Polygon'><i class='fa-solid fa-pen-to-square'></i>Edit Polygon</a>"
                        "</div>";

                layer.on({
                    click: function(e) {
                        polygon.bindPopup(popup_content);
                    },
                });
            },
        });

        $.getJSON("{{ route('geojson.points') }}", function(data) {
            points.addData(data); // Menambahkan data ke dalam GeoJSON Point Sarana Prasarana
            map.addLayer(points); // Menambahkan GeoJSON Point Sarana Prasarana ke dalam peta
        });

        $.getJSON("{{ route('geojson.polylines') }}", function(data) {
            polylines.addData(data); // Menambahkan data ke dalam GeoJSON Point Sarana Prasarana
            map.addLayer(polylines); // Menambahkan GeoJSON Point Sarana Prasarana ke dalam peta
        });

        $.getJSON("{{ route('geojson.polygon') }}", function(data) {
            polygon.addData(data); // Menambahkan data ke dalam GeoJSON Point Sarana Prasarana
            map.addLayer(polygon); // Menambahkan GeoJSON Point Sarana Prasarana ke dalam peta
        });

        //Control Layer
        var baseMaps = {
            "OpenStreetMap": map._layers[Object.keys(map._layers)[0]],
            "Satellite": satellite
        };

        var overlayMaps = {
            "Point": points,
            "Polyline": polylines,
            "Polygon": polygon
        };

        L.control.layers(baseMaps, overlayMaps).addTo(map);
    </script>
@endsection
