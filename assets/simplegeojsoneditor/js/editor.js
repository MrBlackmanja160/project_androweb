// The Google Map.
var map;

// The HTML element that contains the drop container.
var dropContainer;
var panel;
var geoJsonInput;
var downloadLink;

var infoWindow;
var clickedFeature;
var showControls = false;

function init() {
    // Initialise the map.
    map = new google.maps.Map(document.getElementById('map-holder'), {
        zoom: 12,
        center: {
            lat: -6.034054,
            lng: 106.0420639
        }
    });

    bindDataLayerListeners(map.data);

    const centerControlDiv = document.createElement("div");
    ThemeControl(centerControlDiv, map);
    map.controls[google.maps.ControlPosition.BOTTOM_LEFT].push(centerControlDiv);

    // Init feature event
    initFeatureEvents();

    // Retrieve HTML elements.
    dropContainer = document.getElementById('drop-container');
    panel = document.getElementById('panel');
    var mapContainer = document.getElementById('map-holder');
    geoJsonInput = document.getElementById('geojson-input');
    downloadLink = document.getElementById('download-link');

    // Resize the geoJsonInput textarea.
    resizeGeoJsonInput();

    /* // Set up the drag and drop events.
    // First on common events.
    [mapContainer, dropContainer].forEach(function (container) {
        google.maps.event.addDomListener(container, 'drop', handleDrop);
        google.maps.event.addDomListener(container, 'dragover', showPanel);
    });

    // Then map-specific events.
    google.maps.event.addDomListener(mapContainer, 'dragstart', showPanel);
    google.maps.event.addDomListener(mapContainer, 'dragenter', showPanel);

    // Then the overlay specific events (since it only appears once drag starts).
    google.maps.event.addDomListener(dropContainer, 'dragend', hidePanel);
    google.maps.event.addDomListener(dropContainer, 'dragleave', hidePanel); */

    // Set up events for changing the geoJson input.
    google.maps.event.addDomListener(
        geoJsonInput,
        'input',
        refreshDataFromGeoJson);
    google.maps.event.addDomListener(
        geoJsonInput,
        'input',
        refreshDownloadLinkFromGeoJson);

    // Set up events for styling.
    google.maps.event.addDomListener(window, 'resize', resizeGeoJsonInput);
}
google.maps.event.addDomListener(window, 'load', init);

// Refresh different components from other components.
function refreshGeoJsonFromData() {
    map.data.toGeoJson(function (geoJson) {
        geoJsonInput.value = JSON.stringify(geoJson, null, 2);
        refreshDownloadLinkFromGeoJson();
    });
}

// Replace the data layer with a new one based on the inputted geoJson.
function refreshDataFromGeoJson() {
    var controls = showControls ? ['Polygon'] : null;
    var newData = new google.maps.Data({
        map: map,
        style: map.data.getStyle(),
        controls: controls
    });

    try {
        var userObject = JSON.parse(geoJsonInput.value);
        var newFeatures = newData.addGeoJson(userObject);
    } catch (error) {
        newData.setMap(null);
        if (geoJsonInput.value !== "") {
            setGeoJsonValidity(false);
        } else {
            setGeoJsonValidity(true);
        }
        return;
    }
    // Close any infowindow
    infowindow.close();

    // No error means GeoJSON was valid!
    map.data.setMap(null);
    map.data = newData;
    bindDataLayerListeners(newData);
    setGeoJsonValidity(true);

    // Set map to contain all features
    var bounds = new google.maps.LatLngBounds();
    map.data.forEach(function (feature) {
        feature.getGeometry().forEachLatLng(function (latLng) {
            bounds.extend(latLng);
        })
        map.fitBounds(bounds);
    });

    // Init feature event
    initFeatureEvents();
}

// Refresh download link.
function refreshDownloadLinkFromGeoJson() {
    downloadLink.href = "data:;base64," + btoa(geoJsonInput.value);
}

// Apply listeners to refresh the GeoJson display on a given data layer.
function bindDataLayerListeners(dataLayer) {
    dataLayer.addListener('addfeature', refreshGeoJsonFromData);
    dataLayer.addListener('removefeature', refreshGeoJsonFromData);
    dataLayer.addListener('setgeometry', refreshGeoJsonFromData);

    // Set new feature to editable
    dataLayer.addListener('addfeature', setNewFeatureEditable);
}

// Enable editable on newly added features
function setNewFeatureEditable(evt) {
    evt.feature.setProperty("editable", true);

    // Add properties
    var provinsi = document.getElementById("provinsi");
    var kabupaten = document.getElementById("kabupaten");
    var kecamatan = document.getElementById("kecamatan");
    var kelurahan = document.getElementById("kelurahan");

    if (provinsi && kabupaten && kecamatan && kelurahan) {
        evt.feature.setProperty("NAME_1", provinsi.value);
        evt.feature.setProperty("NAME_2", kabupaten.value);
        evt.feature.setProperty("NAME_3", kecamatan.value);
        evt.feature.setProperty("NAME_4", kelurahan.value);
    }
}

// Display the validity of geoJson.
function setGeoJsonValidity(newVal) {
    if (!newVal) {
        geoJsonInput.className = 'invalid';
    } else {
        geoJsonInput.className = '';
    }
}

// Control the drag and drop panel. Adapted from this code sample:
// https://developers.google.com/maps/documentation/javascript/examples/layer-data-dragndrop
function showPanel(e) {
    e.stopPropagation();
    e.preventDefault();
    dropContainer.className = 'visible';
    return false;
}

function hidePanel() {
    dropContainer.className = '';
}

function handleDrop(e) {
    e.preventDefault();
    e.stopPropagation();
    hidePanel();

    var files = e.dataTransfer.files;
    if (files.length) {
        // process file(s) being dropped
        // grab the file data from each file
        for (var i = 0, file; file = files[i]; i++) {
            var reader = new FileReader();
            reader.onload = function (e) {
                map.data.addGeoJson(JSON.parse(e.target.result));
            };
            reader.onerror = function (e) {
                console.error('reading failed');
            };
            reader.readAsText(file);
        }
    } else {
        // process non-file (e.g. text or html) content being dropped
        // grab the plain text version of the data
        var plainText = e.dataTransfer.getData('text/plain');
        if (plainText) {
            map.data.addGeoJson(JSON.parse(plainText));
        }
    }
    // prevent drag event from bubbling further
    return false;
}

// Styling related functions
function resizeGeoJsonInput() {
    var geoJsonInputRect = geoJsonInput.getBoundingClientRect();
    var panelRect = panel.getBoundingClientRect();
    geoJsonInput.style.height = panelRect.bottom - geoJsonInputRect.top - 8 + "px";
}

// Custom JS by tomscholz

var mapResized = false;

// Toggle the visibility of the left panel
function toggle_visibility(id) {
    var displayState = document.getElementById(id);
    if (displayState.style.display == 'block') {
        displayState.style.display = 'none';
    } else {
        displayState.style.display = 'block';
    }
}

// Change width of the map when panel toggels
function changeWidth(id) {
    var width = document.getElementById(id);
    if (width.style.width == '64.9%') {
        width.style.width = '100%';
    } else {
        width.style.width = '64.9%';
    }
}

// Resize the map
function resizeMap(map) {
    google.maps.event.trigger(map, 'resize');
    mapResized = true;
}

// Call all functions at once
function panelToggle() {
    toggle_visibility('panel');
    changeWidth('map-container');
    resizeMap(map);
}

// Alert on unload
// window.onbeforeunload = function () {
//     return 'Yakin ingin meninggalkan halaman ini?';
// };

//----------- GUSTOV ------------

// Delete clicked feature
function deleteFeature() {
    // if (confirm("Yakin Hapus?")) {
    //     infowindow.close();
    //     map.data.remove(clickedFeature);
    // }
    infowindow.close();
    map.data.remove(clickedFeature);
}

function initFeatureEvents() {
    // Reset info window
    infowindow = new google.maps.InfoWindow();

    // Click on map close info window
    map.addListener("click", function () {
        infowindow.close();
    })

    // Click on feature, show infowindow
    map.data.addListener('click', function (evt) {
        // Save clicked feature for delete
        clickedFeature = evt.feature;

        var provinsi = evt.feature.getProperty('NAME_1');
        var kabupaten = evt.feature.getProperty('NAME_2');
        var kecamatan = evt.feature.getProperty('NAME_3');
        var kelurahan = evt.feature.getProperty('NAME_4');
        var location = kelurahan + ', ' + kecamatan + ', ' + kabupaten + ', ' + provinsi;

        var title = evt.feature.getProperty('title');

        // Image
        var thumbnail = evt.feature.getProperty('thumbnail');
        var img = thumbnail ? `
            <td style="padding-right:20px">
                <img src="` + thumbnail + `" alt="` + title + `" data-description="` + location + `" onclick="showLightbox(this)" style="width:80px; height:80px; object-fit:cover; cursor:pointer;">
            </td>` :
            '';

        // Contents are based on edit or show mode
        var content = '';
        if (showControls) {
            // Delete button (for edit mode only)
            var btnDelete = evt.feature.getProperty('editable') ?
                '<div style="text-align:center"><button class="btn btn-xs btn-danger" onclick="deleteFeature()">HAPUS</button></div><br>'
                : '';

            content = `
                <h4 class="text-center">` + title + `</h4>
                <div><i class="fa fa-map-marker-alt"></i> ` + location + `</div>
                <br>
                ` + btnDelete + `
            `;
        } else {
            content = `
            <table>
                <tr>
                    ` + img + `
                    <td>
                        <h4>` + title + `</h4>
                        <div><i class="fa fa-map-marker-alt"></i> ` + location + `</div>
                    </td>
                </tr>
            </table>
            <hr>
            `;
        }

        // Get detail with ajax
        var ajaxurl = evt.feature.getProperty('ajaxurl');
        var ajaxdata = evt.feature.getProperty('ajaxdata');
        if (ajaxurl) {
            // Show loading infowindow
            var loadingContent = `
                <div class="lds-ring">
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                </div>
                <div class="text-center">memuat data...</div>
            `;

            showInfoWindow(content + loadingContent, evt.latLng, map);

            // Start ajax request to get details
            $.ajax({
                url: ajaxurl,
                type: "POST",
                data: ajaxdata,
                success: function (msg) {
                    content += msg;
                    showInfoWindow(content, evt.latLng, map);
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    content += textStatus + " : " + errorThrown;
                    showInfoWindow(content, evt.latLng, map);
                }
            });
        } else {
            showInfoWindow(content, evt.latLng, map);
        }
    });

    // Hover event, increase stroke
    map.data.addListener('mouseover', function (event) {
        map.data.revertStyle();
        map.data.overrideStyle(event.feature, { strokeWeight: 3 });
    });
    map.data.addListener('mouseout', function (event) {
        map.data.revertStyle();
    });

    // Set styles from geoJSON properties
    map.data.setStyle(function (feature) {
        var color = feature.getProperty('fillcolor');
        var editable = feature.getProperty('editable');
        var icon = feature.getProperty('icon');

        return {
            fillColor: color,
            strokeColor: color,
            strokeWeight: 1,
            editable: editable,
            draggable: editable,
            icon: { url: icon, scaledSize: new google.maps.Size(40, 40) }
        };
    });

    // Right click to delete vertex (editor only)
    if (showControls) {
        map.data.addListener('rightclick', function (ev) {
            //array to hold all LatLng in the new polygon, except the clicked one
            var newPolyPoints = [];

            //iterating over LatLng in features geometry
            ev.feature.getGeometry().forEachLatLng(function (latlng) {
                //excluding the clicked one
                if (latlng.lat() == ev.latLng.lat() && latlng.lng() == ev.latLng.lng()) {
                    console.log('This one will be removed: lat: ' + latlng.lat() + ', lng: ' + latlng.lng());
                } else {
                    //keeping not matching LatLng
                    newPolyPoints.push(latlng);
                }
            });

            //creating new linear ring
            var newLinearRing = new google.maps.Data.LinearRing(newPolyPoints);

            //creating a new polygon out of the new linear ring
            var newPoly = new google.maps.Data.Polygon([newLinearRing]);

            //apply the new polygon to the clicked feature
            ev.feature.setGeometry(newPoly);
        });
    }

    function showInfoWindow(content, position, map) {
        infowindow.setContent(content);
        infowindow.setPosition(position);
        infowindow.open(map);
    }
}

function showLightbox(elem) {
    const title = elem.alt;
    const description = elem.dataset.description;
    const tempid = elem.dataset.tempid;

    const lightbox = GLightbox({
        touchNavigation: true,
        loop: true,
        elements: [
            {
                'href': elem.src,
                'type': 'image',
                'title': title,
                'description': description
            },
        ],
    });

    // Add other elements (album)
    if (tempid) {
        // Find other elements with same temp id
        var newElements = [];
        var allImages = document.getElementsByClassName("tempid-" + tempid);
        var openIndex = 0;

        for (var i = 0; i < allImages.length; i++) {
            var img = allImages[i];
            var newElement = {
                'href': img.src,
                'type': 'image',
                'title': img.alt,
                'description': img.dataset.description
            };
            newElements.push(newElement);

            // Set open index if element is the one clicked
            if (img == elem) {
                openIndex = i;
            }
        };

        // Set new elements
        lightbox.setElements(newElements);

        // Open at clicked index
        lightbox.openAt(openIndex)
    } else {
        lightbox.open();
    }
}

function getRandomColor() {
    var letters = '0123456789ABCDEF';
    var color = '#';
    for (var i = 0; i < 6; i++) {
        color += letters[Math.floor(Math.random() * 16)];
    }
    return color;
}

function showMapEditorControls(val) {
    showControls = val;
}

// ----------------------------
// MAP THEMES
var defaultMapStyles = [];
var flatMapStyles = [{ "stylers": [{ "visibility": "off" }] }, { "featureType": "road", "stylers": [{ "visibility": "on" }, { "color": "#ffffff" }] }, { "featureType": "road.arterial", "stylers": [{ "visibility": "on" }, { "color": "#fee379" }] }, { "featureType": "road.highway", "stylers": [{ "visibility": "on" }, { "color": "#fee379" }] }, { "featureType": "landscape", "stylers": [{ "visibility": "on" }, { "color": "#f3f4f4" }] }, { "featureType": "water", "stylers": [{ "visibility": "on" }, { "color": "#7fc8ed" }] }, {}, { "featureType": "road", "elementType": "labels", "stylers": [{ "visibility": "off" }] }, { "featureType": "poi.park", "elementType": "geometry.fill", "stylers": [{ "visibility": "on" }, { "color": "#83cead" }] }, { "elementType": "labels", "stylers": [{ "visibility": "off" }] }, { "featureType": "landscape.man_made", "elementType": "geometry", "stylers": [{ "weight": 0.9 }, { "visibility": "off" }] }];
var turquoiseWaterStyles = [{ "featureType": "landscape.natural", "elementType": "geometry.fill", "stylers": [{ "visibility": "on" }, { "color": "#e0efef" }] }, { "featureType": "poi", "elementType": "geometry.fill", "stylers": [{ "visibility": "on" }, { "hue": "#1900ff" }, { "color": "#c0e8e8" }] }, { "featureType": "landscape.man_made", "elementType": "geometry.fill" }, { "featureType": "road", "elementType": "geometry", "stylers": [{ "lightness": 100 }, { "visibility": "simplified" }] }, { "featureType": "road", "elementType": "labels", "stylers": [{ "visibility": "off" }] }, { "featureType": "water", "stylers": [{ "color": "#7dcdcd" }] }, { "featureType": "transit.line", "elementType": "geometry", "stylers": [{ "visibility": "on" }, { "lightness": 700 }] }];
var icyBlueStyles = [{ "stylers": [{ "hue": "#2c3e50" }, { "saturation": 250 }] }, { "featureType": "road", "elementType": "geometry", "stylers": [{ "lightness": 50 }, { "visibility": "simplified" }] }, { "featureType": "road", "elementType": "labels", "stylers": [{ "visibility": "off" }] }];
var oldDryMudStyles = [{ "featureType": "landscape", "stylers": [{ "hue": "#FFAD00" }, { "saturation": 50.2 }, { "lightness": -34.8 }, { "gamma": 1 }] }, { "featureType": "road.highway", "stylers": [{ "hue": "#FFAD00" }, { "saturation": -19.8 }, { "lightness": -1.8 }, { "gamma": 1 }] }, { "featureType": "road.arterial", "stylers": [{ "hue": "#FFAD00" }, { "saturation": 72.4 }, { "lightness": -32.6 }, { "gamma": 1 }] }, { "featureType": "road.local", "stylers": [{ "hue": "#FFAD00" }, { "saturation": 74.4 }, { "lightness": -18 }, { "gamma": 1 }] }, { "featureType": "water", "stylers": [{ "hue": "#00FFA6" }, { "saturation": -63.2 }, { "lightness": 38 }, { "gamma": 1 }] }, { "featureType": "poi", "stylers": [{ "hue": "#FFC300" }, { "saturation": 54.2 }, { "lightness": -14.4 }, { "gamma": 1 }] }];
var cobaltStyles = [{ "featureType": "all", "elementType": "all", "stylers": [{ "invert_lightness": true }, { "saturation": 10 }, { "lightness": 10 }, { "gamma": 0.8 }, { "hue": "#293036" }] }, { "featureType": "water", "stylers": [{ "visibility": "on" }, { "color": "#293036" }] }];
var darkRedStyles = [{ "featureType": "all", "elementType": "all", "stylers": [{ "invert_lightness": true }, { "saturation": 10 }, { "lightness": 10 }, { "gamma": 0.8 }, { "hue": "#000000" }] }, { "featureType": "water", "stylers": [{ "visibility": "on" }, { "color": "#293036" }] }];

var mapThemes = [
    defaultMapStyles,
    flatMapStyles,
    turquoiseWaterStyles,
    icyBlueStyles,
    oldDryMudStyles,
    cobaltStyles,
    darkRedStyles
];

function setMapTheme(themeId) {
    if (map)
        map.setOptions({ styles: mapThemes[themeId] });
}

function ThemeControl(controlDiv, map) {
    // Set CSS for the control
    const selectTheme = document.createElement("select");

    selectTheme.style.backgroundColor = "#fff";
    selectTheme.style.border = "0px";
    selectTheme.style.borderRadius = "3px";
    selectTheme.style.boxShadow = "rgb(0 0 0 / 30%) 0px 1px 4px -1px";
    selectTheme.style.cursor = "pointer";
    selectTheme.style.marginBottom = "5px";
    selectTheme.style.textAlign = "center";
    selectTheme.style.padding = "5px";
    selectTheme.style.fontSize = "12px";
    selectTheme.classList.add('theme-control');

    controlDiv.appendChild(selectTheme);

    // Add options
    var options = [
        { id: 0, text: "Tema Default" },
        { id: 1, text: "Flat" },
        { id: 2, text: "Turqoise Water" },
        { id: 3, text: "Icy Blue" },
        { id: 4, text: "Old Dry Mud" },
        { id: 5, text: "Cobalt" },
        { id: 6, text: "Dark Red" },
    ];
    for (var i = 0; i < options.length; i++) {
        var opt = document.createElement("option");
        opt.value = options[i].id;
        opt.text = options[i].text;
        selectTheme.appendChild(opt);
    }

    // Setup the change event
    selectTheme.addEventListener("change", () => {
        setMapTheme(selectTheme.value);
    });
}

function numberWithCommas(x) {
    return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}