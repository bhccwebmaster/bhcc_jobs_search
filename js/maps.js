// Array of all markers. This will be pulled in through php once in Drupal.


(function($, drupalSettings) {

  $(document).ready(function() {

    var markers = [{
      "longitude": parseFloat(drupalSettings.maps.items.longitude),
      "latitude": parseFloat(drupalSettings.maps.items.latitude)
    }];

    // Initiate the map with no markers.
    var map = new ol.Map({
      target: 'map', // ID of the div to target.
      controls: ol.control.defaults({
        attribution: false // Turn off information panel at bottom right of map.
      }),
      layers: [
        new ol.layer.Tile({
          source: new ol.source.OSM()
        })
      ],
      view: new ol.View({
        center: ol.proj.fromLonLat([markers[0].longitude, markers[0].latitude]), // Take the first marker and set the map centre to that marker.
        zoom: 12 // Set defualt zoom level.
      })
    });

    // Loop through the markers array and handle each one individually.
    for (var i = 0; i < markers.length; i++) {
      // Convert the markers longitude and latitude to float types.
      var longitude = parseFloat(markers[i]['longitude']);
      var latitude = parseFloat(markers[i]['latitude']);

      // Create the marker and attach it to the map.
      $('#map-wrapper').append('<div class="marker" id="marker-' + i + '" data-id="' + i + '"></div>');

      var marker = new ol.Overlay({
        position: ol.proj.fromLonLat([longitude, latitude]),
        positioning: 'bottom-center',
        element: document.getElementById('marker-' + i),
        stopEvent: false
      });
      map.addOverlay(marker);

      // Create the popup window and attach it to the map.
      /* 		$('#map-wrapper').append('<div class="popup hidden" id="popup-' + i + '">'+ markers[i].label +'</div>');

      		var popup = new ol.Overlay({
      		  position: ol.proj.fromLonLat([longitude, latitude]),
      		  positioning: 'bottom-center',
      		  element: document.getElementById('popup-'+i),
      		  stopEvent: false
      		});
      		map.addOverlay(popup); */
    }

    // Hide all popups when you click anywhere on the page.
    $('html').on('click', function(event) {
      if (event.target.classList.contains('marker')) {
        return;
      }

      var elements = document.getElementsByClassName('popup');
      for (var i = 0; i < elements.length; i++) {
        elements[i].classList.add("hidden");
      }
    });

    $('.ol-zoom-in').append('<span class="sr-only">Zoom In</span>');
    $('.ol-zoom-out').append('<span class="sr-only">Zoom Out</span>');

    // Open the popup when you click the marker.
    $('.marker').on('click', function(evt) {
      var element = document.getElementById('popup-' + evt.target.getAttribute('data-id'));
      element.classList.remove("hidden");
    });
    // Resize map

    const mapElement = $("#map");
    $('#map').css({
      border: '1px solid green'
    });
    $("#resize-map").click(function() {

      if (mapElement.hasClass("ol-map-small")) {
        mapElement.css("height", "400px");
        mapElement.removeClass("ol-map-small");
        mapElement.addClass("ol-map-large");

        let span = $(this).find('span').removeClass('fa-expand-arrows-alt').addClass('fa-compress-arrows-alt');
        $(this).html('Smaller map').prepend(span);

        map.updateSize();
      } else if (mapElement.hasClass("ol-map-large")) {
        mapElement.css("height", "200px");
        mapElement.removeClass("ol-map-large");
        mapElement.addClass("ol-map-small");

        let span = $(this).find('span').removeClass('fa-compress-arrows-alt').addClass('fa-expand-arrows-alt');
        $(this).html('Larger map').prepend(span);
        map.updateSize();
      }

    });
  });
})(jQuery, drupalSettings);