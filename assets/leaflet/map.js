// Resize Map
// resizeMap();
// $(window).resize(resizeMap);
// function resizeMap() {
//     var windowH = $(window).height();
//     var headerH = $("#header").height();
//     var h = windowH - headerH - 40;
//     $("#map").height(h);
// }

function initMap(editMode = true, showCoordTable = false) {
    // -----------------------
    // Basemap providers
    // -----------------------
    // Tile layers
    var open_street_maps = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    });
    // var google_roadmap = L.tileLayer('http://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
    //     maxZoom: 20,
    //     subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
    // });
    // var google_satellite = L.tileLayer('http://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
    //     maxZoom: 20,
    //     subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
    // });
    // var google_hybrid = L.tileLayer('http://{s}.google.com/vt/lyrs=s,h&x={x}&y={y}&z={z}', {
    //     maxZoom: 20,
    //     subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
    // });
    // var google_terrain = L.tileLayer('http://{s}.google.com/vt/lyrs=p&x={x}&y={y}&z={z}', {
    //     maxZoom: 20,
    //     subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
    // });
    var esri_world_imagery = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        attribution: 'Tiles &copy; Esri &mdash; Source: Esri, i-cubed, USDA, USGS, AEX, GeoEye, Getmapping, Aerogrid, IGN, IGP, UPR-EGP, and the GIS User Community',
        maxZoom: 19,
        maxNativeZoom: 19,
    });
    var esri_world_street_map = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
        attribution: 'Tiles &copy; Esri &mdash; Source: Esri, DeLorme, NAVTEQ, USGS, Intermap, iPC, NRCAN, Esri Japan, METI, Esri China (Hong Kong), Esri (Thailand), TomTom, 2012'
    });
    var esri_world_topo_map = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Topo_Map/MapServer/tile/{z}/{y}/{x}', {
        attribution: 'Tiles &copy; Esri &mdash; Esri, DeLorme, NAVTEQ, TomTom, Intermap, iPC, USGS, FAO, NPS, NRCAN, GeoBase, Kadaster NL, Ordnance Survey, Esri Japan, METI, Esri China (Hong Kong), and the GIS User Community'
    });
    var citra_satelit = L.esri.imageMapLayer({
        url: 'https://portal.ina-sdi.or.id/arcgis/rest/services/CITRASATELIT/JawaBaliNusra_2015_ImgServ1/ImageServer',
        attribution: 'Badan Informasi Geospasial'
    });
    var peta_rbi = L.esri.dynamicMapLayer({
        url: 'https://portal.ina-sdi.or.id/arcgis/rest/services/IGD/RupabumiIndonesia/MapServer',
        attribution: 'Badan Informasi Geospasial'
    });
    var peta_rbi_opensource = L.tileLayer.wms('http://palapa.big.go.id:8080/geoserver/gwc/service/wms', {
        maxZoom: 20,
        layers: "basemap_rbi:basemap",
        format: "image/png",
        attribution: 'Badan Informasi Geospasial'
    });

    // Google Mutant
    // var google_mutant_roadmap = L.gridLayer
    //     .googleMutant({
    //         type: "roadmap", // valid values are 'roadmap', 'satellite', 'terrain' and 'hybrid'
    //     });
    // var google_mutant_satellite = L.gridLayer
    //     .googleMutant({
    //         type: "satellite", // valid values are 'roadmap', 'satellite', 'terrain' and 'hybrid'
    //     });
    // var google_mutant_hybrid = L.gridLayer
    //     .googleMutant({
    //         type: "hybrid", // valid values are 'roadmap', 'satellite', 'terrain' and 'hybrid'
    //     });
    // var google_mutant_terrain = L.gridLayer
    //     .googleMutant({
    //         type: "terrain", // valid values are 'roadmap', 'satellite', 'terrain' and 'hybrid'
    //     });/

    // Basemaps
    var baseMaps = {
        "Open Street Maps": open_street_maps,
        // "Google Roadmap": google_roadmap,
        // "Google Satellite": google_satellite,
        // "Google Hybrid": google_hybrid,
        // "Google Terrain": google_terrain,
        "ESRI World Imagery": esri_world_imagery,
        "ESRI World Street Map": esri_world_street_map,
        "ESRI World Topo Map": esri_world_topo_map,
        "Citra Satelit": citra_satelit,
        "Peta RBI": peta_rbi,
        "Peta RBI Open Source": peta_rbi_opensource,
        // "Google Mutant Roadmap": google_mutant_roadmap,
        // "Google Mutant Satellite": google_mutant_satellite,
        // "Google Mutant Hybrid": google_mutant_hybrid,
        // "Google Mutant Terrain": google_mutant_terrain
    };

    // Init map
    var map = L.map('map', {
        center: [-7.527317, 110.667700],
        zoom: 15,
        layers: open_street_maps,
    });

    // Layer controls (top right corner)
    var controlLayer = L.control.layers(baseMaps).addTo(map);

    // -----------------------
    // Test geoJSON
    // -----------------------
    var geoJSONString = `{"type":"FeatureCollection","features":[{"type":"Feature","properties":{"title":"Wow GeoJSON Polygon","description":"Wowowowow sip sip"},"geometry":{"type":"Polygon","coordinates":[[[110.66866278648376,-7.529356181230767],[110.66869497299194,-7.531196262497182],[110.6729918718338,-7.531276034629749],[110.67325472831726,-7.529292363243226],[110.66866278648376,-7.529356181230767]]]}},{"type":"Feature","properties":{"title":"Wow GeoJSON Marker","description":"Muaaaarkkkeerrr"},"geometry":{"type":"Point","coordinates":[110.67160248756409,-7.531361124888286]}}]}`;
    var geoJSON = JSON.parse(geoJSONString);

    var geoJSONLayer = L.geoJSON(geoJSON,
        {
            onEachFeature: function (feature, layer) {
                // Pop up
                var popupContent = "<table>";
                for (var key in feature.properties) {
                    popupContent += `
                <tr>
                    <td><b>`+ key + `</b></td>
                    <td>: `+ feature.properties[key] + `</td>
                </tr>
                `;
                }
                popupContent += "</table>";
                layer.bindPopup(popupContent);

                // Hover on polygon
                if (feature.geometry.type == "Polygon") {
                    layer.on("mouseover", function (e) {
                        this.setStyle({ weight: 5 });
                    });
                    layer.on("mouseout", function (e) {
                        geoJSONLayer.resetStyle(this);
                    });
                }
            }
        }
    );

    // Add to control layer
    // controlLayer.addOverlay(geoJSONLayer, "GeoJSON").addTo(map);
    // -----------------------

    // -----------------------
    // Test coord input
    // -----------------------
    var inputLatLngs = [];
    var inputMarkers = [];
    var inputPolygon = L.polygon(inputLatLngs, { color: 'red' }).addTo(map);

    // DOM events
    $("#btn-apply-coord").click(drawMarkerAndPolygon);
    $("#btn-add-coord").click(addInput);
    $("#btn-remove-coord").click(removeInput);

    $(".input-coord input").change(drawMarkerAndPolygon);
    $(".input-coord input").focus(openPopupOnFocusInput);

    // Initial draw
    drawMarkerAndPolygon();

    // -----------------------
    // Main functions
    // -----------------------
    function drawMarkerAndPolygon() {
        // Clear marker and polygon
        inputLatLngs = [];
        if (inputMarkers.length > 0) {
            for (var i = 0; i < inputMarkers.length; i++) {
                inputMarkers[i].remove();
            }
            inputMarkers = [];
        }

        // Get points from input
        $(".input-coord").each(function (index) {
            var dom = $(this);
            var domLat = dom.find("input[data-type='lat']");
            var domLng = dom.find("input[data-type='lng']");
            var latLng = L.latLng(domLat.val(), domLng.val());

            // Save points
            inputLatLngs.push(latLng);

            // Icon for marker
            var myIcon = L.icon({
                iconUrl: BASE_URL + 'assets/leaflet/leaflet/images/marker-icon-orange.png',
                iconSize: [25, 41],
                iconAnchor: [13, 41],
                popupAnchor: [0, -25],
                shadowUrl: BASE_URL + 'assets/leaflet/leaflet/images/marker-shadow.png',
                shadowSize: [41, 41],
                shadowAnchor: [13, 41]
            });

            // New marker
            var marker = L.marker(latLng, {
                title: "Koordinat " + (index + 1),
                icon: myIcon,
                draggable: editMode,
                autoPan: true,
            }).addTo(map);

            // Bind popup
            marker.bindPopup("Koordinat " + (index + 1));

            // Update input on marker drag
            marker.on('move', function (e) {
                inputLatLngs[index] = e.latlng;

                // Update polygon
                inputPolygon.setLatLngs(inputLatLngs);

                // Update input fields
                domLat.val(e.latlng.lat);
                domLng.val(e.latlng.lng);

                // Coord table
                addCoordControl();
            })
            inputMarkers.push(marker);
        });

        // Update polygon
        inputPolygon.setLatLngs(inputLatLngs);

        // Zoom map to bounds
        map.fitBounds(inputLatLngs, { padding: [50, 50] });

        // Coord table
        addCoordControl();
    }

    var controlTableCoord;

    function addCoordControl() {
        if (!showCoordTable)
            return;

        if (controlTableCoord) {
            controlTableCoord.remove();
        }

        let coords = ``;

        $(".input-coord").each(function (index) {
            let dom = $(this);
            let domLat = dom.find("input[data-type='lat']");
            let domLng = dom.find("input[data-type='lng']");

            coords += `
                <tr>
                    <td>`+ domLat.val() + `</td>
                    <td>`+ domLng.val() + `</td>
                </tr>
            `;
        });

        L.Control.Watermark = L.Control.extend({
            onAdd: function (map) {
                var img = L.DomUtil.create('div');

                img.innerHTML = `
                    <table id="coord-table" class="table text-center">
                        <thead class="thead-dark">
                            <tr class="text-center">
                                <th>POINT X</th>
                                <th>POINT Y</th>
                            </tr>
                        </thead>
                        <tbody class="bg-light">
                            `+ coords + `
                        </tbody>
                    </table>
                `;

                return img;
            },

            onRemove: function (map) {
                // Nothing to do here
            }
        });

        L.Control.watermark = function (opts) {
            return new L.Control.Watermark(opts);
        }

        controlTableCoord = L.Control.watermark({
            position: 'topleft'
        }).addTo(map);
    }

    function addInput() {
        var inputCount = $(".input-coord").length;
        var lastInput = $(".input-coord").last();

        // Clone element
        var clone = lastInput.clone();
        clone.find(".input-coord-label").text("#" + (inputCount + 1));

        // Set new position between last and first input latlng
        var domLat = clone.find("input[data-type='lat']");
        var domLng = clone.find("input[data-type='lng']");

        var currLatLng = L.latLng(domLat.val(), domLng.val());
        var newPos = getPointBetween(currLatLng, inputLatLngs[0]);
        domLat.val(newPos.lat);
        domLng.val(newPos.lng);

        // Add events
        clone.change(drawMarkerAndPolygon);
        clone.find("input").focus(openPopupOnFocusInput);

        // Append after last input coord
        lastInput.after(clone);

        // Update map
        drawMarkerAndPolygon();

        // Open last added marker's tooltip
        inputMarkers[inputMarkers.length - 1].openPopup();
    }

    function removeInput() {
        var inputCount = $(".input-coord").length;

        // Minimum input count
        if (inputCount <= 3) {
            return;
        }
        // Remove input element
        $(".input-coord").last().remove();

        // Update map
        drawMarkerAndPolygon();
    }

    function openPopupOnFocusInput() {
        // Find which marker index is this input on
        var index = $('.input-coord input').index($(this));
        var markerIndex = parseInt(Math.floor(index / 2));

        // Show popup
        inputMarkers[markerIndex].openPopup();
    }

    function getPointBetween(a, b) {
        var lat = a.lat + ((b.lat - a.lat) / 2);
        var lng = a.lng + ((b.lng - a.lng) / 2);
        var result = L.latLng(lat, lng);
        return result;
    }

    function getGeoJSONLayers() {
        var url = BASE_URL + "hq/Permohonan/getGeoJSONRTRW";

        // Loading on layer control
        // Automatically removed on control add overlay
        var controlLayerContainer = controlLayer.getContainer();
        controlLayerContainer = $(controlLayerContainer); // Convert to jQuery obj for convenience
        var separator = controlLayerContainer.find(".leaflet-control-layers-separator").first();
        separator.after(`
            <hr>
            <p>Memuat layer RTRW...</p>
            <div class="lds-ellipsis"><div></div><div></div><div></div><div></div></div>
        `);

        console.log("Fetching GeoJSON layers");

        $.ajax({
            url: url,
            type: "POST",
            success: function (response) {
                // Store to IndexedDB
                addIndexedDBData(response);

                // Add overlay to map
                addOverlayLayers(response);

            }
        });
    }

    function addOverlayLayers(geoJson) {
        $.each(geoJson, function (index, elem) {
            var layerName = elem.name;
            var geoJSON = elem.geojson;

            // Generate colors
            var styleColor = selectColor(index, geoJson.length);

            var geoJSONLayer = L.geoJSON(geoJSON,
                {
                    onEachFeature: function (feature, layer) {
                        // Pop up
                        var popupContent = "<table>";
                        for (var key in feature.properties) {
                            popupContent += `
                        <tr>
                            <td><b>`+ key + `</b></td>
                            <td>: </td>
                            <td>`+ feature.properties[key] + `</td>
                        </tr>
                        `;
                        }
                        popupContent += "</table>";
                        layer.bindPopup(popupContent);

                        // Hover on polygon
                        if (
                            feature.geometry.type == "Polygon" ||
                            feature.geometry.type == "MultiPolygon" ||
                            feature.geometry.type == "LineString" ||
                            feature.geometry.type == "MultiLineString"
                        ) {
                            layer.on("mouseover", function (e) {
                                this.setStyle({ weight: 5 });
                            });
                            layer.on("mouseout", function (e) {
                                geoJSONLayer.resetStyle(this);
                            });
                        }
                    },
                    style: function (feature) {
                        return { color: styleColor };
                    }
                }
            );

            // Add to control layer
            controlLayer.addOverlay(geoJSONLayer, layerName).addTo(map);

            console.log("Fetching GeoJSON layers finished");
        });

        // Add title
        var controlLayerContainer = controlLayer.getContainer();
        controlLayerContainer = $(controlLayerContainer); // Convert to jQuery obj for convenience
        var separator = controlLayerContainer.find(".leaflet-control-layers-separator").first();
        separator.after(`
            <label class="pt-1">
                <div>
                    <input type="checkbox" id="overlay-check-all">
                    <span> Layer RTRW</span>
                </div>
            </label>
            <div class="leaflet-control-layers-separator"></div>
        `);

        // Check / uncheck all layers
        $("#overlay-check-all").change(function () {
            var checkAll = $(this).is(":checked");

            var inputOverlays = $("input[type=checkbox].leaflet-control-layers-selector");
            inputOverlays.prop('checked', !checkAll).trigger('click');
        });
    }

    function selectColor(index, colorsCount) {
        if (colorsCount < 1) colorsCount = 1; // defaults to one color - avoid divide by zero
        return "hsl(" + (index * (360 / colorsCount) % 360) + ", 100%, 40%)";
    }

    // ------------------
    // INDEXED DB
    // ------------------
    // Used for storing geojson layers instead of
    // downloading everytime page load
    // ------------------
    var DB;
    var objStoreName = "geojson";

    initIndexedDB();
    function initIndexedDB() {
        // Check for IndexedDB support
        if (!window.indexedDB) {
            alert(`Your browser doesn't support IndexedDB`);
            return;
        }

        // Open the puboyolali database with the version 1
        const request = indexedDB.open('puboyolali', 1);

        // Error handling
        request.onerror = function (event) {
            console.log("Init IndexedDB error");
        };

        // Success handling
        request.onsuccess = function (event) {
            DB = event.target.result;
            getIndexedDBData();
        };

        // Create the GeoJSON object store and indexes
        request.onupgradeneeded = (event) => {
            console.log("IndexedDB puboyolali update");

            // Save the IDBDatabase interface
            var db = event.target.result;

            // Create an objectStore for this database
            db.createObjectStore(objStoreName, { autoIncrement: true });

        };
    }

    function getIndexedDBData() {
        if (!DB)
            return;

        // Get all data from objectStore
        var request = DB.transaction([objStoreName], "readonly").objectStore(objStoreName).getAll();

        request.onsuccess = function (event) {
            console.log("Get all data from IndexedDB");

            var result = event.target.result;

            // If empty, fetch data
            if (result.length == 0) {
                getGeoJSONLayers();
            } else {
                addOverlayLayers(result[0]);
            }
        };
    }

    function addIndexedDBData(data) {
        if (!DB)
            return;

        // Insert data
        var request = DB.transaction(objStoreName, "readwrite").objectStore(objStoreName).add(data);

        request.onsuccess = function (event) {
            console.log("Add data to IndexedDB");
            getIndexedDBData();
        };
    }

    function clearIndexedDBData() {
        if (!DB)
            return;

        // Clear all data
        var request = DB.transaction(objStoreName, "readwrite").objectStore(objStoreName).clear();

        request.onsuccess = function (event) {
            console.log("Clear all data from IndexedDB");
        };
    }
}