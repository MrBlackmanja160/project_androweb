var getInit = function (BASE_URL) {
    initMap(false);

    function initMap(editMode = true) {
        let scope = "hq";
        let controller = "Mapsalesself";

        // -----------------------
        // Basemap providers
        // -----------------------
        // Tile layers
        let open_street_maps = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        });
        // let google_roadmap = L.tileLayer('http://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
        //     maxZoom: 20,
        //     subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
        // });
        // let google_satellite = L.tileLayer('http://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
        //     maxZoom: 20,
        //     subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
        // });
        // let google_hybrid = L.tileLayer('http://{s}.google.com/vt/lyrs=s,h&x={x}&y={y}&z={z}', {
        //     maxZoom: 20,
        //     subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
        // });
        // let google_terrain = L.tileLayer('http://{s}.google.com/vt/lyrs=p&x={x}&y={y}&z={z}', {
        //     maxZoom: 20,
        //     subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
        // });
        let esri_world_imagery = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            attribution: 'Tiles &copy; Esri &mdash; Source: Esri, i-cubed, USDA, USGS, AEX, GeoEye, Getmapping, Aerogrid, IGN, IGP, UPR-EGP, and the GIS User Community',
            maxZoom: 19,
            maxNativeZoom: 19,
        });
        let esri_world_street_map = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
            attribution: 'Tiles &copy; Esri &mdash; Source: Esri, DeLorme, NAVTEQ, USGS, Intermap, iPC, NRCAN, Esri Japan, METI, Esri China (Hong Kong), Esri (Thailand), TomTom, 2012'
        });
        let esri_world_topo_map = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Topo_Map/MapServer/tile/{z}/{y}/{x}', {
            attribution: 'Tiles &copy; Esri &mdash; Esri, DeLorme, NAVTEQ, TomTom, Intermap, iPC, USGS, FAO, NPS, NRCAN, GeoBase, Kadaster NL, Ordnance Survey, Esri Japan, METI, Esri China (Hong Kong), and the GIS User Community'
        });
        let citra_satelit = L.esri.imageMapLayer({
            url: 'https://portal.ina-sdi.or.id/arcgis/rest/services/CITRASATELIT/JawaBaliNusra_2015_ImgServ1/ImageServer',
            attribution: 'Badan Informasi Geospasial'
        });
        let peta_rbi = L.esri.dynamicMapLayer({
            url: 'https://portal.ina-sdi.or.id/arcgis/rest/services/IGD/RupabumiIndonesia/MapServer',
            attribution: 'Badan Informasi Geospasial'
        });
        let peta_rbi_opensource = L.tileLayer.wms('http://palapa.big.go.id:8080/geoserver/gwc/service/wms', {
            maxZoom: 20,
            layers: "basemap_rbi:basemap",
            format: "image/png",
            attribution: 'Badan Informasi Geospasial'
        });

        // Google Mutant
        // let google_mutant_roadmap = L.gridLayer
        //     .googleMutant({
        //         type: "roadmap", // valid values are 'roadmap', 'satellite', 'terrain' and 'hybrid'
        //     });
        // let google_mutant_satellite = L.gridLayer
        //     .googleMutant({
        //         type: "satellite", // valid values are 'roadmap', 'satellite', 'terrain' and 'hybrid'
        //     });
        // let google_mutant_hybrid = L.gridLayer
        //     .googleMutant({
        //         type: "hybrid", // valid values are 'roadmap', 'satellite', 'terrain' and 'hybrid'
        //     });
        // let google_mutant_terrain = L.gridLayer
        //     .googleMutant({
        //         type: "terrain", // valid values are 'roadmap', 'satellite', 'terrain' and 'hybrid'
        //     });/

        // Basemaps
        let baseMaps = {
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
        let map = L.map('map', {
            center: [-7.527317, 110.667700],
            zoom: 15,
            layers: open_street_maps,
        });

        // Layer controls (top right corner)
        let controlLayer = L.control.layers(baseMaps).addTo(map);

        // Fullscreen controls (top left corner)
        L.control.fullscreen({
            position: 'topleft', // change the position of the button can be topleft, topright, bottomright or bottomleft, default topleft
            title: 'Enter Fullscreen mode', // change the title of the button, default Full Screen
            titleCancel: 'Exit Fullscreen mode', // change the title of the button when fullscreen is on, default Exit Full Screen
            content: null, // change the content of the button, can be HTML, default null
            forceSeparateButton: true, // force separate button to detach from zoom buttons, default false
            forcePseudoFullscreen: true, // force use of pseudo full screen even if full screen API is available, default false
            fullscreenElement: false // Dom element to render in full screen, false by default, fallback to map._container
        }).addTo(map);

        // -----------------------
        // Coords
        // -----------------------
        let inputLatLngs = [];
        let inputMarkers = [];

        loadPixiOverlay();

        // -----------------------
        // Main functions
        // -----------------------
        let loader;
        let pixiOverlay;

        function loadPixiOverlay(data) {
            if (!data) {
                return;
            }

            // Reset
            inputMarkers = [];
            inputLatLngs = [];

            // Loader, load once only
            if (!loader) {
                loader = new PIXI.Loader();
                loader.add('marker', BASE_URL + 'assets/leaflet/images/marker-icon-grey.png');
            }

            loader.load(function (loader, resources) {
                // alert("woyoo");
                let markerTexture = resources.marker.texture;

                if (pixiOverlay) {
                    map.removeLayer(pixiOverlay);
                    map.closePopup();
                    pixiOverlay = null;
                }
                pixiOverlay = (function () {
                    let frame = null;
                    let firstDraw = true;
                    let prevZoom;

                    let pixiContainer = new PIXI.Container();

                    let zeroColor = 0xff6c47;
                    let minColor = 0xb9ff00;
                    let maxColor = 0x00ec52;

                    // // Get max penjualan
                    // let maxPenjualan = 0;
                    // data.forEach(element => {
                    //     let jmlpenjualan = parseInt(element["jmlpenjualan"]);
                    //     maxPenjualan = jmlpenjualan > maxPenjualan ? jmlpenjualan : maxPenjualan;
                    // });

                    let totalkunjungan = data.length;
                    $("#sum-kunjungan").html(totalkunjungan);

                    // Create markers
                    data.forEach(element => {
                        // let idtoko = element["idtoko"];
                        // let toko = element["toko"];
                        // let alamat = element["alamat"];
                        // let kelurahan = element["kelurahan"];
                        // let kecamatan = element["kecamatan"];
                        // let kabupaten = element["kabupaten"];
                        // let provinsi = element["provinsi"];
                        // let typelokasi = element["typelokasi"];
                        // let lat = element["lat_toko"];
                        // let lng = element["lng_toko"];
                        // let jmlpenjualan = parseInt(element["jmlpenjualan"]);

                        // let nama = element.nama;
                        let sales = element.sales;
                        let lat_check_in = element.lat_check_in;
                        let lng_check_in = element.lng_check_in;
                        let lat_check_out = element.lat_check_out;
                        let lng_check_out = element.lng_check_out;
                        let distance_check_in = element.distance_check_in;
                        let distance_check_out = element.distance_check_out;
                        let time_check_in = element.time_check_in;
                        let time_check_out = element.time_check_out;
                        let work_duration = element.work_duration;
                        let foto_check_in = element.foto_check_in;
                        let foto_check_out = element.foto_check_out;
                        let address_data_check_in = element.address_data_check_in;
                        let address_data_check_out = element.address_data_check_out;
                        let toko = element.toko;
                        let kelurahantoko = element.kelurahantoko;
                        let kecamatantoko = element.kecamatantoko;
                        let kabupatentoko = element.kabupatentoko;
                        let provinsitoko = element.provinsitoko;
                        let alamat = element.alamat;

                        let alamattoko = `${alamat}, <br>${kelurahantoko},<br>${kecamatantoko},<br>${kabupatentoko},<br>${provinsitoko}`;




                        // Get positions
                        let markerLatLng = L.latLng(lat_check_in, lng_check_in);
                        inputLatLngs.push(markerLatLng);

                        // Marker sprite
                        let marker = new PIXI.Sprite(markerTexture);

                        // Colorize marker sprite
                        // let tintColor = zeroColor;
                        // if (jmlpenjualan > 0) {
                        //     let lerpValue = maxPenjualan == 0 ? 1 : jmlpenjualan / maxPenjualan;
                        //     tintColor = hexColorLerp(minColor, maxColor, lerpValue);
                        // }
                         tintColor = hexColorLerp(minColor, maxColor,0.5);

                        marker.tint = tintColor;

                        // Get map viewport size
                        let vw = $("#map").width();
                        let vh = $("#map").height();
                        let popupW = Math.min((vw * 0.8), 500);
                        let popupH = Math.min((vh * 0.8), 500);

                        // Set popup
                        marker.popup = L.popup(
                            {
                                offset: [0, -20],
                                minWidth: popupW,
                                maxWidth: popupW,
                                maxHeight: popupH,
                                // minWidth: 500,
                                // maxWidth: 500,
                                // maxHeight: 500,
                            })
                            .setLatLng(markerLatLng)
                            .setContent(`
                                <div class="text-center">
                                    <i class="fas fa-circle-notch fa-spin"></i>
                                </div>
                            `);

                        // Tooltips
                        marker.on("mouseover", function () {
                            let badgeColor = "badge-warning" ;//typelokasi == "TOKO" ? "badge-warning" : "badge-danger";
                            map.openTooltip(
                                `<span class="badge m-r-5 ${badgeColor}">${sales}</span>`,
                                markerLatLng);
                        })
                        // Close all tooltips
                        marker.on("mouseout", function () {
                            map.eachLayer(function (layer) {
                                if (layer.options.pane === "tooltipPane") layer.removeFrom(map);
                            });
                        })

                        // Marker click events
                        // 'click' only works on desktop
                        // 'tap' only works on mobile
                        // Use 'pointerdown' to capture click event whether on desktop / mobile
                        marker.interactive = true;
                        marker.on("pointerup", function () {


                            marker.popup.setContent(
                                `
                                <div class="row">
                                    <div class="col-auto"><b>${toko}</b><br>${alamattoko}</div>
                                    <div class="col text-right"><b>Lokasi Check In</b><br>${address_data_check_in}</div> <br>
                                    <div class="col-auto"><b>${time_check_in}</b><br>
                                    <div class="row text-right">
                                    <a href="${BASE_URL+foto_check_in}" data-lightbox="gallery-group-1">
                                         <img src="${BASE_URL+foto_check_in}" alt="check-out" width="50px" height="50px" style="object-fit:cover" onerror="onImageError(this, '${BASE_URL}');">
                                     </a>
                                    </div>
                                    
                                    </div>
                               </div>
                              
                                `
                            );
                            // $(".leaflet-popup-content").attr("class", "leaflet-popup-content leaflet-popup-scrolled");
                            // $(".leaflet-popup-content").css("max-height", `${popupH}px`);



                            // let filter = {
                            //     datefrom: $("#date-from").val(),
                            //     dateto: $("#date-to").val(),
                            //     idregional: FilterRegional.val(),
                            //     idarea: FilterArea.val(),
                            //     idteamleader: FilterTeamLeader.val(),
                            //     idsales: FilterSales.val(),
                            //     opsitampil: OpsiTampil,
                            //     idprovinsi: FilterProvinsi.val(),
                            //     idkabupaten: FilterKabupaten.val(),
                            //     idkecamatan: FilterKecamatan.val(),
                            //     idkelurahan: FilterKelurahan.val(),
                            //     toko: toko,
                            //     alamat: alamat,
                            //     kelurahan: kelurahan,
                            //     kecamatan: kecamatan,
                            //     kabupaten: kabupaten,
                            //     provinsi: provinsi,
                            //     typelokasi: typelokasi,
                            //     idtoko: idtoko,
                            // };

                            // $.ajax({
                            //     url: BASE_URL + scope + "/" + controller + "/getDetailActivity",
                            //     type: "POST",
                            //     cache: true,
                            //     data: filter,
                            //     success: function (response) {
                            //         marker.popup.setContent(response);
                            //         $("#" + idtoko).DataTable({
                            //             retrieve: true,
                            //             lengthMenu: [5, 10],
                            //             pageLength: 5,
                            //         });

                            //         // Set popup always scrolled
                            //         marker.popup.setContent(response);
                            //         $(".leaflet-popup-content").attr("class", "leaflet-popup-content leaflet-popup-scrolled");
                            //         $(".leaflet-popup-content").css("max-height", `${popupH}px`);
                            //     }
                            // });
                        });

                        // Add to pixi container
                        pixiContainer.addChild(marker);

                        // Save markers
                        inputMarkers.push(marker);
                    });

                    pixiContainer.interactive = true;
                    pixiContainer.buttonMode = true;

                    let doubleBuffering = /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;

                    return L.pixiOverlay(function (utils) {
                        if (frame) {
                            cancelAnimationFrame(frame);
                            frame = null;
                        }
                        let zoom = utils.getMap().getZoom();
                        let container = utils.getContainer();
                        let renderer = utils.getRenderer();
                        let project = utils.latLngToLayerPoint;
                        let scale = utils.getScale();

                        if (firstDraw) {
                            let getRenderer = utils.getRenderer;
                            utils.getMap().on('click', function (e) {
                                // not really nice but much better than before
                                // good starting point for improvements
                                let interaction = utils.getRenderer().plugins.interaction;
                                let pointerEvent = e.originalEvent;
                                let pixiPoint = new PIXI.Point();
                                // get global click position in pixiPoint:
                                interaction.mapPositionToPoint(pixiPoint, pointerEvent.clientX, pointerEvent.clientY);
                                // get what is below the click if any:
                                let target = interaction.hitTest(pixiPoint, container);
                                if (target && target.popup) {
                                    target.popup.openOn(map);
                                }
                            });

                            inputMarkers.forEach((marker, i) => {
                                let markerCoords = project(inputLatLngs[i]);
                                marker.x = markerCoords.x;
                                marker.y = markerCoords.y;
                                marker.anchor.set(0.5, 1);
                                marker.scale.set(1 / scale);
                                marker.currentScale = 1 / scale;
                            });
                        }
                        if (firstDraw || prevZoom !== zoom) {
                            inputMarkers.forEach(marker => {
                                marker.currentScale = marker.scale.x;
                                marker.targetScale = 1 / scale;
                            });
                        }

                        let duration = 100;
                        let start;
                        function animate(timestamp) {
                            let progress;
                            if (start === null) start = timestamp;
                            progress = timestamp - start;
                            let lambda = progress / duration;
                            if (lambda > 1) lambda = 1;
                            lambda = lambda * (0.4 + lambda * (2.2 + lambda * -1.6));

                            inputMarkers.forEach(marker => {
                                marker.scale.set(marker.currentScale + lambda * (marker.targetScale - marker.currentScale));
                            });

                            renderer.render(container);
                            if (progress < duration) {
                                frame = requestAnimationFrame(animate);
                            }
                        }

                        if (!firstDraw && prevZoom !== zoom) {
                            start = null;
                            frame = requestAnimationFrame(animate);
                        }

                        firstDraw = false;
                        prevZoom = zoom;
                        renderer.render(container);
                    }, pixiContainer, {
                        doubleBuffering: doubleBuffering,
                        autoPreventDefault: false
                    });
                })();
                pixiOverlay.addTo(map);

                // Zoom map to bounds
                if (inputLatLngs.length > 0) {
                    map.fitBounds(inputLatLngs, {
                        padding: [50, 50],
                    });
                }
            });
        }

        // function drawMarkerAndPolygon(data) {
        //     // Clear markers
        //     inputLatLngs = [];
        //     if (inputMarkers.length > 0) {
        //         for (let i = 0; i < inputMarkers.length; i++) {
        //             inputMarkers[i].remove();
        //         }
        //         inputMarkers = [];
        //     }

        //     // Get points from data
        //     data.forEach(element => {
        //         let idtoko = element["idtoko"];
        //         let toko = element["toko"];
        //         let alamat = element["alamat"];
        //         let kelurahan = element["kelurahan"];
        //         let kecamatan = element["kecamatan"];
        //         let kabupaten = element["kabupaten"];
        //         let provinsi = element["provinsi"];
        //         let typelokasi = element["typelokasi"];
        //         let lat = element["lat_toko"];
        //         let lng = element["lng_toko"];

        //         let latLng = L.latLng(lat, lng);

        //         // Save points            
        //         inputLatLngs.push(latLng);

        //         // Icon for marker
        //         // let myIcon = L.icon({
        //         //     iconUrl: BASE_URL + 'assets/leaflet/leaflet/images/marker-icon-orange.png',
        //         //     iconSize: [25, 41],
        //         //     iconAnchor: [13, 41],
        //         //     popupAnchor: [0, -25],
        //         //     shadowUrl: BASE_URL + 'assets/leaflet/leaflet/images/marker-shadow.png',
        //         //     shadowSize: [41, 41],
        //         //     shadowAnchor: [13, 41]
        //         // });

        //         // New marker
        //         let marker = L.marker(latLng, {
        //             title: toko,
        //             // icon: myIcon,
        //             draggable: editMode,
        //             autoPan: true,
        //         }).addTo(map);

        //         // Bind popup
        //         marker.bindPopup(toko, {
        //             minWidth: 500,
        //             maxWidth: 500,
        //         });
        //         marker.on("click", function () {
        //             marker.setPopupContent(`
        //                 <div class="text-center">
        //                     <i class="fas fa-circle-notch fa-spin"></i>
        //                 </div>
        //             `);

        //             console.log(idtoko);

        //             let filter = {
        //                 datefrom: $("#date-from").val(),
        //                 dateto: $("#date-to").val(),
        //                 idregional: FilterRegional.val(),
        //                 idarea: FilterArea.val(),
        //                 idteamleader: FilterTeamLeader.val(),
        //                 idsales: FilterSales.val(),
        //                 opsitampil: OpsiTampil,
        //                 idprovinsi: FilterProvinsi.val(),
        //                 idkabupaten: FilterKabupaten.val(),
        //                 idkecamatan: FilterKecamatan.val(),
        //                 idkelurahan: FilterKelurahan.val(),
        //                 toko: toko,
        //                 alamat: alamat,
        //                 kelurahan: kelurahan,
        //                 kecamatan: kecamatan,
        //                 kabupaten: kabupaten,
        //                 provinsi: provinsi,
        //                 typelokasi: typelokasi,
        //                 idtoko: idtoko,
        //             };

        //             $.ajax({
        //                 url: BASE_URL + scope + "/" + controller + "/getDetailActivity",
        //                 type: "POST",
        //                 cache: true,
        //                 data: filter,
        //                 success: function (response) {
        //                     marker.setPopupContent(response);
        //                     $("#" + idtoko).DataTable({
        //                         retrieve: true,
        //                         lengthMenu: [5, 10],
        //                         pageLength: 5,
        //                     });
        //                 }
        //             });
        //         });

        //         inputMarkers.push(marker);
        //     });

        //     // Zoom map to bounds
        //     if (inputLatLngs.length > 0) {
        //         map.fitBounds(inputLatLngs, { padding: [50, 50] });
        //     }
        // }

        // ------------------
        // FILTERS
        // ------------------
        // Get DOMs
        let dateInitialized = false;

        let FilterDateFrom = $("#date-from");
        let FilterDateTo = $("#date-to");

        let FilterRegional = $("#regional");
        let FilterArea = $("#area");
        let FilterTeamLeader = $("#team-leader");
        let FilterSales = $("#sales");

        let FilterProvinsi = $("#idprovinsi");
        let FilterKabupaten = $("#idkabupaten");
        let FilterKecamatan = $("#idkecamatan");
        let FilterKelurahan = $("#idkelurahan");
        let OpsiTampil = "team";

        // Datepickers
        FilterDateFrom.datepicker({
            todayHighlight: true,
            autoclose: true,
            format: "yyyy-mm-dd",
        }).on("changeDate", function (e) {
            if (!dateInitialized) {
                return;
            }

            filter();
        });

        FilterDateTo.datepicker({
            todayHighlight: true,
            autoclose: true,
            format: "yyyy-mm-dd",
        }).on("changeDate", function (e) {
            if (!dateInitialized) {
                return;
            }
            // FilterRegional.empty();
            // FilterArea.empty();
            // FilterTeamLeader.empty();
            // FilterSales.empty();
            filter();
        });

        let initialDateFrom = new Date();
        initialDateFrom.setMonth(initialDateFrom.getMonth());
        initialDateFrom.setDate("1");

        FilterDateFrom.datepicker("setDate", initialDateFrom);
        FilterDateTo.datepicker("setDate", new Date());
        dateInitialized = true;

        // Radio 
        $("input:radio[name='opsitampil']").change(function () {
            let id = $(this).attr("id");
            switch (id) {
                case "radio-wilayah":
                    $("#filter-team").hide();
                    $("#filter-wilayah").show();
                    break;
                default:
                    $("#filter-team").show();
                    $("#filter-wilayah").hide();
                    break;
            }
        });

        // Select2
        FilterRegional.select2({
            ajax: {
                method: "POST",
                url: BASE_URL + scope + "/" + controller + "/getRegional",
                dataType: "json",
                delay: 250,
                data: function (params) {
                    let query = {
                        q: params.term,
                        datefrom: FilterDateFrom.val(),
                        dateto: FilterDateTo.val(),
                    }

                    // Query parameters will be ?search=[term]&type=public
                    return query;
                }
            },
            placeholder: "Cari Regional",
            allowClear: true
        }).change(function () {
            OpsiTampil = "team";
            FilterArea.empty();
            FilterTeamLeader.empty();
            FilterSales.empty();
            filter();
        });

        FilterArea.select2({
            ajax: {
                method: "POST",
                url: BASE_URL + scope + "/" + controller + "/getArea",
                dataType: "json",
                delay: 250,
                data: function (params) {
                    let query = {
                        q: params.term,
                        datefrom: FilterDateFrom.val(),
                        dateto: FilterDateTo.val(),
                        idregional: FilterRegional.val() ? FilterRegional.val() : "none",
                    }

                    // Query parameters will be ?search=[term]&type=public
                    return query;
                }
            },
            placeholder: "Cari Area",
            allowClear: true
        }).change(function () {
            OpsiTampil = "team";
            FilterTeamLeader.empty();
            FilterSales.empty();
            filter();
        });

        FilterTeamLeader.select2({
            ajax: {
                method: "POST",
                url: BASE_URL + scope + "/" + controller + "/getTeamLeader",
                dataType: "json",
                delay: 250,
                data: function (params) {
                    let query = {
                        q: params.term,
                        datefrom: FilterDateFrom.val(),
                        dateto: FilterDateTo.val(),
                        idarea: FilterArea.val() ? FilterArea.val() : "none",
                    }

                    // Query parameters will be ?search=[term]&type=public
                    return query;
                }
            },
            placeholder: "Cari Team Leader",
            allowClear: true
        }).change(function () {
            OpsiTampil = "team";
            FilterSales.empty();
            filter();
        });

        FilterSales.select2({
            ajax: {
                method: "POST",
                url: BASE_URL + scope + "/" + controller + "/getSales",
                dataType: "json",
                delay: 250,
                data: function (params) {
                    let query = {
                        q: params.term,
                        datefrom: FilterDateFrom.val(),
                        dateto: FilterDateTo.val(),
                        idteamleader: FilterTeamLeader.val() ? FilterTeamLeader.val() : "none",
                    }

                    // Query parameters will be ?search=[term]&type=public
                    return query;
                }
            },
            placeholder: "Cari Sales",
            allowClear: true
        }).change(function () {
            OpsiTampil = "team";
            filter();
        });


        FilterProvinsi.select2({
            ajax: {
                method: "POST",
                url: BASE_URL + "Tools" + "/getProvinsi",
                dataType: "json",
                delay: 250,
                data: function (params) {
                    let query = {
                        q: params.term,
                    }
                    // Query parameters will be ?search=[term]&type=public
                    return query;
                }
            },
            placeholder: "Cari Provinsi",
            allowClear: true
        }).change(function () {
            OpsiTampil = "wilayah";
            FilterKabupaten.empty();
            FilterKecamatan.empty();
            FilterKelurahan.empty();
            // alert("here");
            filter();
        });

        FilterKabupaten.select2({
            ajax: {
                method: "POST",
                url: BASE_URL + "Tools" + "/getKabupaten",
                dataType: "json",
                delay: 250,
                data: function (params) {
                    let query = {
                        q: params.term,
                        idprovinsi: FilterProvinsi.val() ? FilterProvinsi.val() : "none",
                    }

                    // Query parameters will be ?search=[term]&type=public
                    return query;
                }
            },
            placeholder: "Cari Kabupaten",
            allowClear: true
        }).change(function () {
            OpsiTampil = "wilayah";
            FilterKecamatan.empty();
            FilterKelurahan.empty();
            filter();
        });

        FilterKecamatan.select2({
            ajax: {
                method: "POST",
                url: BASE_URL + "Tools" + "/getKecamatan",
                dataType: "json",
                delay: 250,
                data: function (params) {
                    let query = {
                        q: params.term,
                        idkabupaten: FilterKabupaten.val() ? FilterKabupaten.val() : "none",
                    }

                    // Query parameters will be ?search=[term]&type=public
                    return query;
                }
            },
            placeholder: "Cari Kecamatan",
            allowClear: true
        }).change(function () {
            OpsiTampil = "wilayah";
            FilterKelurahan.empty();
            filter();
        });

        FilterKelurahan.select2({
            ajax: {
                method: "POST",
                url: BASE_URL + "Tools" + "/getKelurahan",
                dataType: "json",
                delay: 250,
                data: function (params) {
                    let query = {
                        q: params.term,
                        idkecamatan: FilterKecamatan.val() ? FilterKecamatan.val() : "none",
                    }

                    // Query parameters will be ?search=[term]&type=public
                    return query;
                }
            },
            placeholder: "Cari Kecamatan",
            allowClear: true
        }).change(function () {
            OpsiTampil = "wilayah";
            FilterKelurahan.empty();
            filter();
        });

        // filter();

        // Resolve filters
        function filter() {
            let filter = {
                datefrom: $("#date-from").val(),
                dateto: $("#date-to").val(),
                // idregional: FilterRegional.val(),
                // idarea: FilterArea.val(),
                // idteamleader: FilterTeamLeader.val(),
                idsales: FilterSales.val(),
                // opsitampil: OpsiTampil,
                // idprovinsi: FilterProvinsi.val(),
                // idkabupaten: FilterKabupaten.val(),
                // idkecamatan: FilterKecamatan.val(),
                // idkelurahan: FilterKelurahan.val(),
            };

            requestData(filter);
        }

        function requestData(filter) {
            $.LoadingOverlay("show");
            $.ajax({
                url: BASE_URL + scope + "/" + controller + "/getDataActivity",
                type: "POST",
                cache: true,
                data: filter,
                success: function (response) {
                    $.LoadingOverlay("hide");

                //    console.log(response);
                    // alert("woy");
                    // Update map
                    // drawMarkerAndPolygon(response.toko);
                   loadPixiOverlay(response.sales);

                    // Update summary
                    // updateSummary({
                    //     sales: response.sales,
                    //     kunjungan: response.kunjungan,
                    //     toko: response.toko.length,
                    // });

                }
            });
        }

        function updateSummary({ sales = 0, kunjungan = 0, toko = 0 }) {
            $("#summary").show();

            $("#sum-sales").text(sales);
            $("#sum-kunjungan").text(kunjungan);
            $("#sum-toko").text(toko);
        }
    }
}

// Placeholder image on image error (file not found / invalid src)
function onImageError(elem, base_url) {
    let noImageUrl = base_url + "assets/images/no-image.png";
    elem.src = noImageUrl;
    elem.parentElement.href = noImageUrl;
}

// Click on popup table row
function onRowClick(elem, base_url) {
    let row = $(elem).parent().parent();
    let tempid = row.data("temp-id");
    let DOMId = "sub-detail-" + tempid;

    // Find already opened (appended) row
    let detailRow = $("#" + DOMId);
    if (detailRow.length) {
        // Remove detail row
        detailRow.remove();
        return;
    } else {
    }

    // Append new row after this row
    detailRow = `
        <tr id="`+ DOMId + `">
            <td colspan="9999" class="p-0">
                <div class="text-center p-5">
                    <i class="fas fa-circle-notch fa-spin"></i>
                </div>
            </td>
        </tr>
    `;
    row.after(detailRow);

    // Request data
    let filter = {
        tempid: tempid,
    }

    $.ajax({
        url: base_url + "hq/Mapactivity/getDetailActivityPenjualanDet",
        type: "POST",
        cache: true,
        data: filter,
        success: function (response) {
            $("#" + DOMId).find("td").html(response);
        }
    });
}

function hexColorLerp(colorA, colorB, value) {
    let a = colorA.toString(16).padStart(6, '0');
    let b = colorB.toString(16).padStart(6, '0');

    let aR = Number("0x" + a.substring(0, 2));
    let aG = Number("0x" + a.substring(2, 4));
    let aB = Number("0x" + a.substring(4, 6));

    let bR = Number("0x" + b.substring(0, 2));
    let bG = Number("0x" + b.substring(2, 4));
    let bB = Number("0x" + b.substring(4, 6));

    let deltaR = bR - aR;
    let deltaG = bG - aG;
    let deltaB = bB - aB;

    deltaR = Math.round(deltaR * value);
    deltaG = Math.round(deltaG * value);
    deltaB = Math.round(deltaB * value);

    let resultR = deltaR + aR;
    let resultG = deltaG + aG;
    let resultB = deltaB + aB;

    let result = "0x" +
        resultR.toString(16).padStart(2, '0') +
        resultG.toString(16).padStart(2, '0') +
        resultB.toString(16).padStart(2, '0');

    return Number(result);
}

var Mapsalesself = function () {
    "use strict";
    return {
        //main function
        init: function (base_url) {
            getInit(base_url);
        }
    };
}();