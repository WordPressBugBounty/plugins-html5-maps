(function(settings) {
    var instance = settings.instance;
    var map = new FlaMap(map_cfg);
    window['map' + instance] = map;
    // Footer scripts run after their containers exist. Finish drawing before
    // the next map loads its own Raphael and catalog library.
    map.draw('map-container-' + instance);
    map.on('click', function(ev, sid, currentMap) {
        var info = jQuery('#freeHtmlMapStateInfo' + instance);
        info.empty();
        var region = currentMap.mapConfig.map_data[sid];
        if (region.link === '#info') {
            info.text(settings.loading);
            jQuery.ajax({
                type: 'POST',
                url: settings.infoUrl + '&freemap_get_state_info=' + encodeURIComponent(region.id),
                success: function(data) {
                    info.html(data);
                },
                dataType: 'text'
            });
        }
    });
})(free_map_settings);
