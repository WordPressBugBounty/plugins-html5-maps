<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

free_map_require_admin();

free_map_check_map_exists();

$free_map_options = get_site_option('freehtml5map_options');
$free_map_map_id = free_map_selected_map_id($free_map_options);

if((isset($_POST['act_type']) && $_POST['act_type'] == 'free_map_plugin_main_save') && current_user_can('manage_options')) {
    check_admin_referer('free_map_plugin_main_save');
    if (isset($_POST['options']) && is_array($_POST['options'])) {
        $free_map_input = array_map('sanitize_text_field', stripslashes_deep($_POST['options']));
        $free_map_allowed = array('name', 'borderColor', 'isResponsive', 'mapWidth', 'mapHeight', 'maxWidth', 'statesInfoArea', 'df_type', 'data_file');
        $free_map_input = array_intersect_key($free_map_input, array_flip($free_map_allowed));
        foreach (array('mapWidth', 'mapHeight', 'maxWidth') as $free_map_key) {
            if (isset($free_map_input[$free_map_key])) {
                $free_map_input[$free_map_key] = absint($free_map_input[$free_map_key]);
            }
        }
        foreach (array('isResponsive', 'df_type') as $free_map_key) {
            if (isset($free_map_input[$free_map_key])) {
                $free_map_input[$free_map_key] = $free_map_input[$free_map_key] === '1' ? '1' : '0';
            }
        }
        if (isset($free_map_input['statesInfoArea'])) {
            $free_map_input['statesInfoArea'] = $free_map_input['statesInfoArea'] === 'right' ? 'right' : 'bottom';
        }
        if (isset($free_map_input['data_file'])) {
            $free_map_input['data_file'] = esc_url_raw($free_map_input['data_file']);
        }
        if (isset($free_map_input['borderColor'])) {
            $free_map_color = free_map_sanitize_color($free_map_input['borderColor']);
            if ($free_map_color) {
                $free_map_input['borderColor'] = $free_map_color;
            } else {
                unset($free_map_input['borderColor']);
            }
        }
        $free_map_options[$free_map_map_id] = wp_parse_args($free_map_input, $free_map_options[$free_map_map_id]);
    }
    update_site_option('freehtml5map_options', $free_map_options);

}


echo "<h2>" . esc_html__( 'HTML5 Map Config', 'html5-maps' ) . "</h2>";
?>
<script xmlns="http://www.w3.org/1999/html">
    jQuery(function($){
        $('.tipsy-q').tipsy({gravity: 'w'}).css('cursor', 'default');

        $('.color~.colorpicker').each(function(){
            $(this).farbtastic($(this).prev().prev());
            $(this).hide();
            $(this).prev().prev().bind('focus', function(){
                $(this).next().next().fadeIn();
            });
            $(this).prev().prev().bind('blur', function(){
                $(this).next().next().fadeOut();
            });
        });

        $('select[name=map_id]').change(function() {
            location.href='admin.php?page=free-map-plugin-options&map_id='+$(this).val();
        });

        $('input[name*=isResponsive]').change(function() {

            var resp = $('input[name*=isResponsive]:eq(0)').prop('checked') ? false : true;
            $('input[name*=maxWidth]').prop('disabled',!resp);
            $('input[name*=mapWidth],input[name*=mapHeight]').prop('disabled',resp);

        });
        $('input[name*=isResponsive]').trigger('change');

        $('.radio-block h4').click(function() {
            $(this).prev('input').trigger('click');    
        });

        $('input[name*=df_type]').change(function() {

            var local = $('input[name*=df_type]:eq(0)').prop('checked') ? false : true;
            $('input[name*=data_file]:eq(0)').prop('disabled',!local);
            $('input[name*=data_file]:eq(1)').prop('disabled',local);

        });
        $('input[name*=df_type]').trigger('change');



    });
</script>

<div class="wrap free-html5-map main full">
<div class="left-block">

<form method="POST">

    <span class="title" style="width: 200px;"><?php esc_html_e( 'Map:', 'html5-maps' ) ?> </span>
    <select name="map_id" style="width: 285px;">
        <?php foreach($free_map_options as $free_map_id => $free_map_map_data) { ?>
            <option value="<?php echo esc_attr($free_map_id); ?>" <?php echo ($free_map_id==$free_map_map_id)?'selected':'';?>><?php echo esc_html("$free_map_map_data[name] ($free_map_map_data[type])"); ?></option>
        <?php } ?>
    </select>
    <span class="tipsy-q" original-title="<?php esc_attr_e( 'The map', 'html5-maps' ) ?>">[?]</span>
    <a href="admin.php?page=free-map-plugin-maps" class="page-title-action" style="top: 2px"><?php
    esc_html_e('Maps list', 'html5-maps') ?></a>
    <br /><br/>

    <?php free_map_plugin_nav_tabs('options', $free_map_map_id); ?>

    <br/>

    <p><?php esc_html_e( 'Specify general settings of the map. To choose a color, click a color box, select the desired color in the color selection dialog and click anywhere outside the dialog to apply the chosen color.', 'html5-maps' ) ?></p>

    <fieldset>
        <legend><?php esc_html_e( 'Map Settings', 'html5-maps' ) ?></legend>

        <span class="title"><?php esc_html_e( 'Map name:', 'html5-maps' ) ?> </span><input type="text" name="options[name]" value="<?php echo esc_attr($free_map_options[$free_map_map_id]['name']); ?>" />
        <span class="tipsy-q" original-title="<?php esc_attr_e( 'Name of the map', 'html5-maps' ) ?>">[?]</span><div class="colorpicker"></div>


        <span class="title"><?php esc_html_e( 'Borders Color:', 'html5-maps' ) ?> </span><input class="color" type="text" name="options[borderColor]" value="<?php echo esc_attr($free_map_options[$free_map_map_id]['borderColor']); ?>" style="background-color: #<?php echo esc_attr($free_map_options[$free_map_map_id]['borderColor']); ?>" />
        <span class="tipsy-q" original-title="<?php esc_attr_e( 'The color of borders on the map', 'html5-maps' ) ?>">[?]</span><div class="colorpicker"></div>
        <div class="clear"></div>

        <span class="title"><?php esc_html_e( 'Responsive layout:', 'html5-maps' ) ?> </span>
        <label><?php esc_html_e( 'Disabled:', 'html5-maps' ) ?> <input type="radio" name="options[isResponsive]" value=0 <?php echo !$free_map_options[$free_map_map_id]['isResponsive']?'checked':''?> /></label>&nbsp;&nbsp;&nbsp;&nbsp;
        <label><?php esc_html_e( 'Enabled:', 'html5-maps' ) ?> <input type="radio" name="options[isResponsive]" value=1 <?php echo $free_map_options[$free_map_map_id]['isResponsive']?'checked':''?> /></label>
        <span class="tipsy-q" original-title="<?php esc_attr_e( 'Type of the layout', 'html5-maps' ) ?>">[?]</span>
        <div class="clear" style="margin-bottom: 10px"></div>

        <span class="title"><?php esc_html_e( 'Map width:', 'html5-maps' ) ?> </span><input class="span2" type="text" name="options[mapWidth]" value="<?php echo esc_attr($free_map_options[$free_map_map_id]['mapWidth']); ?>" />
        <span class="tipsy-q" original-title="<?php esc_attr_e( 'The width of the map', 'html5-maps' ) ?>">[?]</span>
        <div class="clear"></div>

        <span class="title"><?php esc_html_e( 'Map height:', 'html5-maps' ) ?> </span><input class="span2" type="text" name="options[mapHeight]" value="<?php echo esc_attr($free_map_options[$free_map_map_id]['mapHeight']); ?>" />
        <span class="tipsy-q" original-title="<?php esc_attr_e( 'The height of the map', 'html5-maps' ) ?>">[?]</span>
        <div class="clear"></div>

        <span class="title"><?php esc_html_e( 'Max width:', 'html5-maps' ) ?> </span><input class="span2" type="text" name="options[maxWidth]" value="<?php echo esc_attr($free_map_options[$free_map_map_id]['maxWidth']); ?>" disabled />
        <span class="tipsy-q" original-title="<?php esc_attr_e( 'The max width of the map', 'html5-maps' ) ?>">[?]</span>
        <div class="clear"></div>

    </fieldset>

    <fieldset>
        <legend><?php esc_html_e( 'Content Info', 'html5-maps' ) ?></legend>
        <span class="title"><?php esc_html_e( 'Additional Info Area:', 'html5-maps' ) ?> </span>
        <label><?php esc_html_e( 'At right:', 'html5-maps' ) ?> <input type="radio" name="options[statesInfoArea]" value="right" <?php echo $free_map_options[$free_map_map_id]['statesInfoArea'] == 'right'?'checked':''?> /></label>&nbsp;&nbsp;&nbsp;&nbsp;
        <label><?php esc_html_e( 'At bottom:', 'html5-maps' ) ?> <input type="radio" name="options[statesInfoArea]" value="bottom" <?php echo $free_map_options[$free_map_map_id]['statesInfoArea'] == 'bottom'?'checked':''?> /></label>
        <span class="tipsy-q" original-title="<?php esc_attr_e( 'Where to place an additional information about state', 'html5-maps' ) ?>">[?]</span><br />
    </fieldset>
    
    <fieldset style="margin-top: 2px;">
        <legend><?php esc_html_e( 'Resource', 'html5-maps' ) ?></legend>

        <span class="title" style="float: left; height: 130px; width: 15%;"><?php esc_html_e( 'Path to map data file:', 'html5-maps' ) ?> </span>

        <div class="radio-block">
            <input type="radio" name="options[df_type]" value="0" <?php echo (!isset($free_map_options[$free_map_map_id]['df_type']) OR $free_map_options[$free_map_map_id]['df_type']==0) ? 'checked' : ''; ?> />
            <h4><?php esc_html_e( 'data file on html5maps.com', 'html5-maps' ) ?></h4><span class="tipsy-q" original-title="<?php esc_attr_e( 'Path to map data file', 'html5-maps' ) ?>">[?]</span>
            <div class="clear"></div>
            <input type="text" value="<?php echo esc_attr($free_map_options[$free_map_map_id]['defaultDataFile']); ?>" readonly />
        </div>

        <div class="radio-block">
            <input type="radio" name="options[df_type]" value="1" <?php echo (isset($free_map_options[$free_map_map_id]['df_type']) AND $free_map_options[$free_map_map_id]['df_type']==1) ? 'checked' : ''; ?> />
            <h4><?php esc_html_e( 'data file on your server', 'html5-maps' ) ?></h4><span class="tipsy-q" original-title="<?php esc_attr_e( 'Path to map data file', 'html5-maps' ) ?>">[?]</span>
            <div class="clear"></div>
            <input type="text" name="options[data_file]" value="<?php echo isset($free_map_options[$free_map_map_id]['data_file']) ? esc_attr($free_map_options[$free_map_map_id]['data_file']) : ''; ?>" />
        </div>

    </fieldset>

    <input type="hidden" name="act_type" value="free_map_plugin_main_save" />
    <?php wp_nonce_field('free_map_plugin_main_save'); ?>
    <p class="submit"><input type="submit" value="<?php esc_attr_e( 'Save Changes', 'html5-maps' ) ?>" class="button-primary" id="submit" name="submit"></p> 

</form>
</div>

<div class="qanner">
            <a href="https://www.fla-shop.com/wordpressmaps.php?utm_source=html5-maps-plugin&utm_medium=dashboard&utm_campaign=banner" target="_blank"><img src="<?php echo esc_url(plugins_url('static/html5maps_img.png', __FILE__) . '?r=' . time());?>" border="0" width="161" height="601"></a>
</div>

<div class="clear"></div>
</div>
