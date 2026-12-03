<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<style>
ul.free-map-pb {
    list-style-type: disc;
    padding-left: 40px;
}
ul.free-map-pb ul.free-map-pb {
    list-style-type: circle;
}
small.free-map-pb {
    font-size: 70%;
    vertical-align: super;
	color: #00a650;
}
fieldset.free-html-pb {
    margin-top: 20px;
	margin-bottom: 10px;
}

fieldset.free-html-pb a.button{
    margin-top: -6px;
    padding: 0 20px 1px;
}

.free-map-exemple {
    margin-top: 100px;
}
fieldset.offer {
  font-size: 16px;
  padding: 10px;
  background: #fffde6;
  border: 1px solid #e6e6ce;
}
</style>
<fieldset class="free-html-pb">
<strong style="float: left">Select your premium map</strong>
<div style="float: left; margin-left: 50px">
<select name="map_type" class="chosen-select">
    <option value=""><?php esc_html_e( 'Please select the map', 'html5-maps' ) ?></option>

    <?php
        $free_map_maps = free_map_get_pb_maps();
        $free_map_last_group = ''; $free_map_n=0;
        foreach($free_map_maps as $free_map_id => $free_map_map) {

            $free_map_n++;

            if ($free_map_map->group!=$free_map_last_group) {
                if ($free_map_n>1) { echo '</optgroup>'; }
                echo '<optgroup label="'.esc_attr($free_map_map->group).'">';
            }

            $free_map_last_group = $free_map_map->group;
            $free_map_map->name_html        = str_replace('+','%20',urlencode($free_map_map->name_html));

    ?>
        <option value="<?php echo esc_attr($free_map_id); ?>" data-name-html="<?php echo esc_attr($free_map_map->name_html); ?>" data-href="<?php echo esc_url($free_map_map->href) ?>"><?php echo esc_html($free_map_map->name); ?></option>

    <?php } ?>

</select> &nbsp;&nbsp;&nbsp;&nbsp; <a class="button button-primary" target="_blank" ><?php esc_html_e( 'Go', 'html5-maps' ) ?></a>
</div>
<div class="clear"></div>
</fieldset>
<!-- <fieldset class="offer"><strong>BLACK FRIDAY OFFER!</strong> USE COUPON CODE <strong>BLACKFRIDAY</strong> AND GET 25% OFF</fieldset> -->
<p>
<?php esc_html_e('Compare the features of this free HTML5 Maps plugin with separately purchased Premium map plugins. Features marked Premium require a Premium plugin. Available features vary by map; check the selected product page for details.', 'html5-maps'); ?>
</p>

<div style="float: left; width: 50%">
<h3><?php esc_html_e('Map layout and appearance', 'html5-maps'); ?></h3>

<ul class="free-map-pb">
<li><?php esc_html_e('Responsive layout or fixed map dimensions', 'html5-maps'); ?></li>
<li><?php esc_html_e('Create multiple maps with individual settings and shortcodes', 'html5-maps'); ?></li>
<li><?php esc_html_e('Embed multiple maps on the same page', 'html5-maps'); ?></li>
<li><?php esc_html_e('Customize region and border colors', 'html5-maps'); ?></li>
<li><?php esc_html_e('Set a maximum width for responsive maps', 'html5-maps'); ?></li>
<li><?php esc_html_e('Zoom controls, mouse-wheel zoom, zoom limits and zoom steps', 'html5-maps'); ?> <small class="free-map-pb">premium</small></li>
<li><?php esc_html_e('Enable and customize map shadows', 'html5-maps'); ?> <small class="free-map-pb">premium</small></li>
<li><?php esc_html_e('Show or hide region labels and customize their fonts', 'html5-maps'); ?> <small class="free-map-pb">premium</small></li>
<li><?php esc_html_e('Customize tooltip text colors and fonts', 'html5-maps'); ?> <small class="free-map-pb">premium</small></li>
<li><?php esc_html_e('Pin tooltips when a region is clicked', 'html5-maps'); ?> <small class="free-map-pb">premium</small></li>
<li><?php esc_html_e('Display region information beside or below the map', 'html5-maps'); ?></li>
<li><?php esc_html_e('Scroll to the information panel when a region is clicked', 'html5-maps'); ?> <small class="free-map-pb">premium</small></li>
<li><?php esc_html_e('Show default information when the map loads', 'html5-maps'); ?> <small class="free-map-pb">premium</small></li>
</ul>

<h3><?php esc_html_e('Individual region settings', 'html5-maps'); ?></h3>
<ul class="free-map-pb">
<li><?php esc_html_e('Edit region names and map abbreviations', 'html5-maps'); ?></li>
<li><?php esc_html_e('Set region colors and hover colors', 'html5-maps'); ?></li>
<li><?php esc_html_e('Apply the selected colors to all regions', 'html5-maps'); ?></li>
<li><?php esc_html_e('Add tooltip text and images', 'html5-maps'); ?></li>
<li><?php esc_html_e('Open a link or display additional region information on click', 'html5-maps'); ?></li>
<li><?php esc_html_e('Open popups with Popup Builder or any popup plugin that supports CSS class triggers', 'html5-maps'); ?> <small class="free-map-pb">premium</small></li>
</ul>

<h3><?php esc_html_e('Groups and bulk editing', 'html5-maps'); ?> <small class="free-map-pb">premium</small></h3>
<ul class="free-map-pb">
<li><?php esc_html_e('Combine countries, states or other areas into custom regions', 'html5-maps'); ?> <small class="free-map-pb">premium</small></li>
<li><?php esc_html_e('Select regions visually and apply shared colors, tooltips and click actions', 'html5-maps'); ?> <small class="free-map-pb">premium</small></li>
<li><?php esc_html_e('Assign one link to several regions in a single operation', 'html5-maps'); ?> <small class="free-map-pb">premium</small></li>
</ul>

<h3><?php esc_html_e('Points and markers', 'html5-maps'); ?> <small class="free-map-pb">premium</small></h3>
<ul class="free-map-pb">
<li><?php esc_html_e('Add and position points in a visual editor', 'html5-maps'); ?> <small class="free-map-pb">premium</small></li>
<li><?php esc_html_e('Customize point sizes, colors and hover colors', 'html5-maps'); ?> <small class="free-map-pb">premium</small></li>
<li><?php esc_html_e('Set point names, labels, label fonts and label positions', 'html5-maps'); ?> <small class="free-map-pb">premium</small></li>
<li><?php esc_html_e('Add tooltips with text and images to points', 'html5-maps'); ?> <small class="free-map-pb">premium</small></li>
<li><?php esc_html_e('Open links or display additional information when a point is clicked', 'html5-maps'); ?> <small class="free-map-pb">premium</small></li>
<li><?php esc_html_e('Open popups with Popup Builder or any popup plugin that supports CSS class triggers', 'html5-maps'); ?> <small class="free-map-pb">premium</small></li>
</ul>

<h3><?php esc_html_e('Settings, libraries and attribution', 'html5-maps'); ?></h3>
<ul class="free-map-pb">
<li><?php esc_html_e('Export map settings from the Maps list', 'html5-maps'); ?></li>
<li><?php esc_html_e('Import saved map settings', 'html5-maps'); ?> <small class="free-map-pb">premium</small></li>
<li><?php esc_html_e('Export and import region settings using CSV spreadsheets', 'html5-maps'); ?> <small class="free-map-pb">premium</small></li>
<li><?php esc_html_e('Host the included map libraries on your own server', 'html5-maps'); ?> <small class="free-map-pb">premium</small></li>
<li><?php esc_html_e('Display maps without the Fla-shop.com attribution link', 'html5-maps'); ?> <small class="free-map-pb">premium</small></li>
</ul>
</div>
<div style="float: left; width: 40%">
    <div style="width: 480px; height: 270px;" class="free-map-exemple"></div>

    <div style="width: 480px; height: 270px;" class="free-map-exemple"></div>
</div>
<div class="clear">
<fieldset class="free-html-pb">
<strong style="float: left">Select your premium map</strong>
<div style="float: left; margin-left: 50px">
<select name="map_type2" class="chosen-select">
    <option value=""><?php esc_html_e( 'Please select the map', 'html5-maps' ) ?></option>

    <?php
        $free_map_last_group = ''; $free_map_n=0;
        foreach($free_map_maps as $free_map_id => $free_map_map) {

            $free_map_n++;

            if ($free_map_map->group!=$free_map_last_group) {
                if ($free_map_n>1) { echo '</optgroup>'; }
                echo '<optgroup label="'.esc_attr($free_map_map->group).'">';
            }

            $free_map_last_group = $free_map_map->group;

//            $map->name_html        = str_replace('+','%20',urlencode($map->name_html));

    ?>
        <option value="<?php echo esc_attr($free_map_id); ?>" data-name-html="<?php echo esc_attr($free_map_map->name_html); ?>" data-href="<?php echo esc_url($free_map_map->href) ?>"><?php echo esc_html($free_map_map->name); ?></option>

    <?php } ?>

</select> &nbsp;&nbsp;&nbsp;&nbsp; <a class="button button-primary" target="_blank" ><?php esc_html_e( 'Go', 'html5-maps' ) ?></a>
</div>
<div class="clear"></div>
</fieldset>
<!-- <fieldset class="offer"><strong>BLACK FRIDAY OFFER!</strong> USE COUPON CODE <strong>BLACKFRIDAY</strong> AND GET 25% OFF</fieldset> -->
<script>
jQuery(document).ready(function($) {
    $('.chosen-select').each(function () {
        var a = $(this).next('a');
        a.addClass('disabled');
        $(this).chosen().change(function() {
            var s = $(this).find(':selected');
            var link = s.data('href');
            !!link ? a.prop('href', link) : a.removeAttr('href');
            !!link ? a.removeClass('disabled') : a.addClass('disabled')
        });
    });
});
</script>
