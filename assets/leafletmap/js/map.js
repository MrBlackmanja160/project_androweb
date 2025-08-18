var map;
function initMap() {
    // ------------------
    // Basemap providers
    // ------------------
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

    // ------------------
    // Basemaps
    // ------------------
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

    // ------------------
    // Init map
    // ------------------
    map = L.map('map', {
        center: [-7.532591706953738, 110.60132807948648],
        zoom: 15,
        layers: open_street_maps,
    });

    // ------------------
    // Layer controls (top right corner)
    // ------------------
    var controlLayer = L.control.layers(baseMaps).addTo(map);

    // ------------------
    // Fullscreen controls (top left corner)
    // ------------------

    var isMobile = false; //initiate as false
// device detection
    if(/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|ipad|iris|kindle|Android|Silk|lge |maemo|midp|mmp|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows (ce|phone)|xda|xiino/i.test(navigator.userAgent) 
        || /1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i.test(navigator.userAgent.substr(0,4))) { 
        isMobile 
        = true;
    }
    
    if(!isMobile){
        L.control.fullscreen({
            position: 'topleft', // change the position of the button can be topleft, topright, bottomright or bottomleft, default topleft
            title: 'Enter Fullscreen mode', // change the title of the button, default Full Screen
            titleCancel: 'Exit Fullscreen mode', // change the title of the button when fullscreen is on, default Exit Full Screen
            content: null, // change the content of the button, can be HTML, default null
            forceSeparateButton: true, // force separate button to detach from zoom buttons, default false
            forcePseudoFullscreen: true, // force use of pseudo full screen even if full screen API is available, default false
            fullscreenElement: false // Dom element to render in full screen, false by default, fallback to map._container
        }).addTo(map);

    }
   
}



function dotConnect({latlngs}){
    
    
    var polyline = L.polyline(latlngs, {color: 'red'}).addTo(map);
    
    // zoom the map to the polyline
    map.fitBounds(polyline.getBounds());
}




function placeMarkerAt({ position, title, description,markertype,url }) {
    var latLng = L.latLng(position[0], position[1]);

    var LeafIcon = L.Icon.extend({
        options: {
           iconSize:     [50, 50],
           shadowSize:   [50, 64],
           iconAnchor:   [22, 94],
           shadowAnchor: [4, 62],
           popupAnchor:  [-3, -76]
        }
    });

    var icon = new LeafIcon({
        iconUrl: url,
      
    });
    if(markertype=="user"){
        icon = new LeafIcon({
            iconUrl: url,
          
        })
    }
    // New marker
    var marker = L.marker(latLng, {
        title: title,
        autoPan: true,
        // icon : icon,
    }).addTo(map);

    // Pop up
    var popupContent = `
            <h3 style="margin:0;">`+ title + `</h3>
            <p style="margin:0;">`+ description + `</p>
        `;
    marker.bindPopup(popupContent);
}

function panTo(position){
    var latlng = L.latLng(position);
    map.flyTo(latlng,18,{duration : 1});
}

const arr = [
    'this', [
       'is', 'an', [
          'example', 'of', [
             'nested', 'array'
          ]
       ]
    ]
 ];
 const arrayToString = (arr) => {
    
    let str = '';
    for(let i = 0; i < arr.length; i++){
       if(Array.isArray(arr[i])){
          str += `${arrayToString(arr[i])} `;
       }else{
          str += `${arr[i]} `;
       };
    };
    return str;
 };

function getAddress(lat,lng){
    $.get('https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat='+lat+'&lon='+lng, function(data){
    // console.log(data.address.road);
    console.log(data);

    var dataX = JSON.stringify(data);
    console.log(dataX);

    // console.log(arrayToString(data));

    // var attribut_address = data.toString();
    // console.log(attribut_address);

    var address = data.address;
    var city = address.city;
    var city_district = address.city_district;
    var country = address.country;
    var country_code = address.country_code;
    var neighbourhood = address.neighbourhood;
    var postcode = address.postcode;
    var road = address.road;
    var state = address.state;
    var village = address.village;
    var addresstype = data.addresstype;
    var category = data.category;
    var licence = data.licence;
    var display_name = data.display_name;
    var name = data.name;
    var osm_id = data.osm_id;
    var osm_type = data.osm_type;
    var place_id = data.place_id;
    var place_rank = data.place_rank;
    var type = data.type;

    var address_data = 
                        city    +"|"+ 
                        city_district +"|"+ 
                        country +"|"+  
                        country_code +"|"+  
                        neighbourhood +"|"+  
                        postcode +"|"+  
                        road +"|"+  
                        state +"|"+  
                        village +"|"+  
                        addresstype +"|"+  
                        category +"|"+  
                        licence +"|"+  
                        display_name +"|"+  
                        name +"|"+  
                        osm_id +"|"+  
                        osm_type +"|"+  
                        place_id +"|"+  
                        place_rank +"|"+  
                        type ;

      $("#address_data").val(dataX);



    
});
}

