<div class="content">  
  <div id="map" style="width: 100%; height: 530px; color:black;"></div>  
</div>

<script>  
  var kuliner = new L.LayerGroup(); 
  var jalan = new L.LayerGroup(); 
  var tangerangselatan = new L.LayerGroup(); 
  var ciputattimur = new L.LayerGroup(); 
  var rempoa = new L.LayerGroup(); 

  var map = L.map('map', {  
    center: [-1.7912604466772375, 116.42311966554416],  
    zoom: 5,  
    zoomControl: false,
    layers:[]  
  });  

  var GoogleSatelliteHybrid= L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {  
    maxZoom: 22,  
    attribution: 'Latihan Web GIS'  
  }).addTo(map); 

  var Esri_NatGeoWorldMap = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/NatGeo_World_Map/MapServer/tile/{z}/{y}/{x}', {
    attribution: 'Tiles &copy; Esri &mdash; National Geographic, Esri, DeLorme, NAVTEQ, UNEP-WCMC, USGS, NASA, ESA, METI, NRCAN, GEBCO, NOAA, iPC',
    maxZoom: 16
  });

  var GoogleMaps = new L.TileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', { 
    opacity: 1.0, 
    attribution: 'Latihan Web GIS'  
  }); 
  
  var GoogleRoads = new L.TileLayer('https://mt1.google.com/vt/lyrs=h&x={x}&y={y}&z={z}',{ 
    opacity: 1.0, 
    attribution: 'Latihan Web GIS'  
  }); 

  var baseLayers = {
    'Google Satellite Hybrid': GoogleSatelliteHybrid, 
    'Esri_NatGeoWorldMap': Esri_NatGeoWorldMap,
    'GoogleMaps': GoogleMaps,
    'GoogleRoads': GoogleRoads,
  };

  var groupedOverlays = { 
    "Data Kuliner":{ 
      'Kuliner Rempoa': kuliner,
    },
    "Jaringan Jalan":{ 
      'Jalan Tangerang Selatan': jalan,
    },
    "Batas Administrasi":{ 
      'Tangerang Selatan': tangerangselatan,
      'Ciputat Timur': ciputattimur,
      'Rempoa': rempoa,
    }  
  }; 

  L.control.groupedLayers(baseLayers, groupedOverlays).addTo(map);  

  var osmUrl = 'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}';  
  var osmAttrib = 'Map data &copy; OpenStreetMap contributors';  
  var osm2 = new L.TileLayer(osmUrl, {minZoom: 0, maxZoom: 13, attribution: osmAttrib });  
  var rect1 = {color: "#ff1100", weight: 3};  
  var rect2 = {color: "#0000AA", weight: 1, opacity:0, fillOpacity:0};  
  var miniMap = new L.Control.MiniMap(osm2, {toggleDisplay: true, position : "bottomright", aimingRectOptions : rect1, shadowRectOptions: rect2}).addTo(map); 
  
  L.Control.geocoder({position :"topleft", collapsed:true}).addTo(map);

  /* GPS enabled geolocation control set to follow the user's location */  
  var locateControl = L.control.locate({  
    position: "topleft",  
    drawCircle: true,  
    follow: true,  
    setView: true,  
    keepCurrentZoomLevel: true,  
    markerStyle: {  
      weight: 1,  
      opacity: 0.8,  
      fillOpacity: 0.8  
    },  
    circleStyle: {  
      weight: 1,  
      clickable: false  
    },  
    icon: "fa fa-location-arrow",  
    metric: false,  
    strings: {  
      title: "My location",  
      popup: "You are within {distance} {unit} from this point",  
      outsideMapBoundsMsg: "You seem located outside the boundaries of the map"  
    },  
    locateOptions: {  
      maxZoom: 18,  
      watch: true,  
      enableHighAccuracy: true,  
      maximumAge: 10000,  
      timeout: 10000  
    }  
  }).addTo(map); 

  var zoom_bar = new L.Control.ZoomBar({position: 'topleft'}).addTo(map); 

  L.control.coordinates({  
    position:"bottomleft",  
    decimals:2,  
    decimalSeperator:",",  
    labelTemplateLat:"Latitude: {y}",  
    labelTemplateLng:"Longitude: {x}"  
  }).addTo(map); 
  /* scala */ 
  L.control.scale({metric: true, position: "bottomleft"}).addTo(map); 

  var north = L.control({position: "bottomleft"});  
  north.onAdd = function(map) { 
    var div = L.DomUtil.create("div", "info legend");  
    div.innerHTML = '<img src="<?=base_url()?>assets/arah-mata-angin.png"style=width:200px;>';  
    return div; 
  }  
  north.addTo(map); 

  $.getJSON("<?=base_url()?>assets/data-kuliner.geojson",function(data){  
    var markerMie = L.icon({
        iconUrl: '<?=base_url()?>assets/marker-1.png',
        iconSize: [20, 25]
    });

    var markerBakso = L.icon({
        iconUrl: '<?=base_url()?>assets/marker-2.png',
        iconSize: [20, 25]
    });

    var markerSeafood = L.icon({
        iconUrl: '<?=base_url()?>assets/marker-3.png',
        iconSize: [20, 25]
    });

    var markerSoto = L.icon({
        iconUrl: '<?=base_url()?>assets/marker-4.png',
        iconSize: [20, 25]
    });

    var markerPempek = L.icon({
        iconUrl: '<?=base_url()?>assets/marker-5.png',
        iconSize: [20, 25]
    });

    var markerKafe = L.icon({
        iconUrl: '<?=base_url()?>assets/marker-6.png',
        iconSize: [20, 25]
    });

    var markerAyam = L.icon({
        iconUrl: '<?=base_url()?>assets/marker-7.png',
        iconSize: [20, 25]
    });

    var markerEsKrim = L.icon({
        iconUrl: '<?=base_url()?>assets/marker-8.png',
        iconSize: [20, 25]
    });

    var markerLainnya = L.icon({
        iconUrl: '<?=base_url()?>assets/marker.png',
        iconSize: [20, 25]
    });

    L.geoJson(data,{ 
      pointToLayer: function(feature, latlng){ 
        var kategori = feature.properties.kategori;
        var icon;

        if (kategori == "Mie") {
            icon = markerMie;
        } else if (kategori == "Bakso") {
            icon = markerBakso;
        } else if (kategori == "Seafood") {
            icon = markerSeafood;
        } else if (kategori == "Soto") {
            icon = markerSoto;
        } else if (kategori == "Pempek") {
            icon = markerPempek;
        } else if (kategori == "Kafe") {
            icon = markerKafe;
        } else if (kategori == "Nasi & Ayam") {
            icon = markerAyam;
        } else if (kategori == "Es Krim & Minuman") {
            icon = markerEsKrim;
        } else {
            icon = markerLainnya;
        }

        var marker = L.marker(latlng,{icon: icon});
        marker.bindPopup(
          "<b>" + feature.properties.nama_kuliner + "</b><br>" +
          "Kategori: " + feature.properties.kategori
        ); 
        
        return marker;  
      } 
    }).addTo(kuliner);  
  });

  $.getJSON("<?=base_url()?>/assets/jalan-tangerangselatan.geojson",function(kode){  
    L.geoJson( kode, {  
      style: function(feature){  
        var color,  
        kode = feature.properties.kode;  
        if ( kode < 2 ) color = "#f2051d";  
        else if ( kode > 0 ) color = "#f2051d";  
        else color = "#f2051d"; // no data  
        return { color: "#999", weight: 5, color: color, fillOpacity: .8 };  
      },  
      onEachFeature: function( feature, layer ){  
        layer.bindPopup(feature.properties.REMARK)  
      } 
    }).addTo(jalan);  
  }); 

  $.getJSON("<?=base_url()?>/assets/poly-tangerangselatan.geojson",function(kode){ 
    L.geoJson( kode, { 
      style: function(feature){ 
        var fillColor, 
            kode = feature.properties.kode; 
        if ( kode > 21 ) fillColor = "#006837";       
        else if (kode>20) fillColor="#fec44f" 
        else if (kode>19) fillColor="#c2e699" 
        else if (kode>18) fillColor="#fee0d2" 
        else if (kode>17) fillColor="#756bb1" 
        else if (kode>16) fillColor="#8c510a" 
        else if (kode>15) fillColor="#01665e" 
        else if (kode>14) fillColor="#e41a1c" 
        else if (kode>13) fillColor="#636363" 
        else if (kode>12) fillColor= "#762a83" 
        else if (kode>11) fillColor="#1b7837" 
        else if (kode>10) fillColor="#d53e4f" 
        else if (kode>9) fillColor="#67001f" 
        else if (kode>8) fillColor="#c994c7" 
        else if (kode>7) fillColor="#fdbb84" 
        else if (kode>6) fillColor="#dd1c77" 
        else if (kode>5) fillColor="#3182bd" 
        else if ( kode > 4 ) fillColor ="#f03b20" 
        else if ( kode > 3 ) fillColor = "#31a354"; 
        else if ( kode > 2 ) fillColor = "#78c679"; 
        else if ( kode > 1 ) fillColor = "#c2e699"; 
        else if ( kode > 0 ) fillColor = "#ffffcc"; 
        else fillColor = "#f7f7f7";  // no data 
        return { color: "#999", weight: 1, fillColor: fillColor, fillOpacity: .6 }; 
      }, 
      onEachFeature: function( feature, layer ){ 
        layer.bindPopup(
          "<b>Kota " + feature.properties.nama_kota + "</b><br>" +
          "<b>Provinsi:</b> " + feature.properties.nama_prov + "<br>" +
          "<b>Kode Kota:</b> " + feature.properties.kode_kota + "<br>" +
          "<b>Luas:</b> " + feature.properties.luas_km2 + " km²<br>" +
          "<b>Jumlah Kecamatan:</b> " + feature.properties.jml_kec + "<br>" +
          "<b>Jumlah Kelurahan:</b> " + feature.properties.jml_kel + "<br>" +
          "<b>Jumlah Penduduk:</b> " + feature.properties.jml_pend.toLocaleString() + " jiwa<br>" +
          "<b>Kepadatan:</b> " + feature.properties.kepadatan + " jiwa/km²<br>" +
          "<b>Rasio Jenis Kelamin:</b> " + feature.properties.rasio_jk + "<br>" +
          "<b>Laju Pertumbuhan:</b> " + feature.properties.laju_pert + "%"
        );
      } 
    }).addTo(tangerangselatan); 
  }); 

  $.getJSON("<?=base_url()?>/assets/poly-ciputattimur.geojson",function(kode){ 
    L.geoJson( kode, { 
      style: function(feature){ 
        var fillColor, 
            kode = feature.properties.kode; 
        if ( kode > 21 ) fillColor = "#006837";       
        else if (kode>20) fillColor="#fec44f" 
        else if (kode>19) fillColor="#c2e699" 
        else if (kode>18) fillColor="#fee0d2" 
        else if (kode>17) fillColor="#756bb1" 
        else if (kode>16) fillColor="#8c510a" 
        else if (kode>15) fillColor="#01665e" 
        else if (kode>14) fillColor="#e41a1c" 
        else if (kode>13) fillColor="#636363" 
        else if (kode>12) fillColor= "#762a83" 
        else if (kode>11) fillColor="#1b7837" 
        else if (kode>10) fillColor="#d53e4f" 
        else if (kode>9) fillColor="#67001f" 
        else if (kode>8) fillColor="#c994c7" 
        else if (kode>7) fillColor="#fdbb84" 
        else if (kode>6) fillColor="#dd1c77" 
        else if (kode>5) fillColor="#3182bd" 
        else if ( kode > 4 ) fillColor ="#f03b20" 
        else if ( kode > 3 ) fillColor = "#31a354"; 
        else if ( kode > 2 ) fillColor = "#78c679"; 
        else if ( kode > 1 ) fillColor = "#c2e699"; 
        else if ( kode > 0 ) fillColor = "#ffffcc"; 
        else fillColor = "#f7f7f7";  // no data 
        return { color: "#999", weight: 1, fillColor: fillColor, fillOpacity: .6 }; 
      }, 
      onEachFeature: function( feature, layer ){ 
        layer.bindPopup(
          "<b>Kecamatan " + feature.properties.nama_kec + "</b><br>" +
          "<b>Kode Kecamatan:</b> " + feature.properties.kode_kec + "<br>" +
          "<b>Kota:</b> " + feature.properties.nama_kota + "<br>" +
          "<b>Provinsi:</b> " + feature.properties.nama_prov + "<br>" +
          "<b>Luas:</b> " + feature.properties.luas_km2 + " km²<br>" +
          "<b>Jumlah Kelurahan:</b> " + feature.properties.jml_kel + "<br>" +
          "<b>Jumlah Penduduk:</b> " + feature.properties.jml_pend.toLocaleString() + " jiwa<br>" +
          "<b>Kepadatan:</b> " + feature.properties.kepadatan + " jiwa/km²<br>" +
          "<b>Rasio Jenis Kelamin:</b> " + feature.properties.rasio_jk + "<br>" +
          "<b>Laju Pertumbuhan:</b> " + feature.properties.laju_pert + "%"
        );

      } 
    }).addTo(ciputattimur); 
  }); 

  $.getJSON("<?=base_url()?>/assets/poly-rempoa.geojson",function(kode){ 
    L.geoJson( kode, { 
      style: function(feature){ 
        var fillColor, 
            kode = feature.properties.kode; 
        if ( kode > 21 ) fillColor = "#006837";       
        else if (kode>20) fillColor="#fec44f" 
        else if (kode>19) fillColor="#c2e699" 
        else if (kode>18) fillColor="#fee0d2" 
        else if (kode>17) fillColor="#756bb1" 
        else if (kode>16) fillColor="#8c510a" 
        else if (kode>15) fillColor="#01665e" 
        else if (kode>14) fillColor="#e41a1c" 
        else if (kode>13) fillColor="#636363" 
        else if (kode>12) fillColor= "#762a83" 
        else if (kode>11) fillColor="#1b7837" 
        else if (kode>10) fillColor="#d53e4f" 
        else if (kode>9) fillColor="#67001f" 
        else if (kode>8) fillColor="#c994c7" 
        else if (kode>7) fillColor="#fdbb84" 
        else if (kode>6) fillColor="#dd1c77" 
        else if (kode>5) fillColor="#3182bd" 
        else if ( kode > 4 ) fillColor ="#f03b20" 
        else if ( kode > 3 ) fillColor = "#31a354"; 
        else if ( kode > 2 ) fillColor = "#78c679"; 
        else if ( kode > 1 ) fillColor = "#c2e699"; 
        else if ( kode > 0 ) fillColor = "#ffffcc"; 
        else fillColor = "#f7f7f7";  // no data 
        return { color: "#999", weight: 1, fillColor: fillColor, fillOpacity: .6 }; 
      }, 
      onEachFeature: function( feature, layer ){ 
        layer.bindPopup(
          "<b>Kelurahan " + feature.properties.nama_kel + "</b><br>" +
          "<b>Kode Kelurahan:</b> " + feature.properties.kode_kel + "<br>" +
          "<b>Kecamatan:</b> " + feature.properties.nama_kec + "<br>" +
          "<b>Kota:</b> " + feature.properties.nama_kota + "<br>" +
          "<b>Provinsi:</b> " + feature.properties.nama_prov + "<br>" +
          "<b>Kode Pos:</b> " + feature.properties.kode_pos + "<br>" +
          "<b>Luas:</b> " + feature.properties.luas_km2 + " km²<br>" +
          "<b>Jumlah Penduduk:</b> " + feature.properties.jml_pend.toLocaleString() + " jiwa<br>" +
          "<b>Kepadatan:</b> " + feature.properties.kepadatan + " jiwa/km²<br>" +
          "<b>Jumlah RW:</b> " + feature.properties.jml_rw
        );

      } 
    }).addTo(rempoa); 
  }); 

</script> 