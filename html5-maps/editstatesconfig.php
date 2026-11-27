<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

free_map_require_admin();

free_map_check_map_exists();

$free_map_options = get_site_option('freehtml5map_options');
$free_map_map_id = free_map_selected_map_id($free_map_options);
$free_map_states = json_decode($free_map_options[$free_map_map_id]['map_data'], true);
$free_map_states = is_array($free_map_states) ? $free_map_states : array();
// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only area selection; saving verifies the nonce below.
$free_map_sId = isset($_GET['s_id']) && is_scalar($_GET['s_id']) ? absint(stripslashes_deep($_GET['s_id'])) : 0;
if ($free_map_sId && ! isset($free_map_states['st'.$free_map_sId])) {
    $free_map_sId = 0;
}

if (isset($_POST['act_type']) && $_POST['act_type'] === 'free_map_plugin_states_save') {
    check_admin_referer('free_map_plugin_states_save');
    if ($free_map_sId) {
        $free_map_s_id = 'st'.$free_map_sId;
        $free_map_vals = $free_map_states[$free_map_s_id];
        foreach (array('name' => 'name', 'shortname' => 'shortname', 'URL' => 'link', 'info' => 'comment', 'image' => 'image', 'color' => 'color_map', 'color_' => 'color_map_over') as $free_map_field => $free_map_property) {
            $free_map_value = free_map_post_region_value($free_map_field, $free_map_vals['id']);
            if ($free_map_value !== null) {
                $free_map_states[$free_map_s_id][$free_map_property] = $free_map_value;
            }
        }
        $free_map_description = free_map_post_region_value('descr', $free_map_vals['id']);
        if ($free_map_description !== null) {
            $free_map_options[$free_map_map_id]['state_info'][$free_map_vals['id']] = $free_map_description;
        }
        foreach (array('colorSimpleCh' => 'color_map', 'colorOverCh' => 'color_map_over') as $free_map_field => $free_map_property) {
            if (isset($_POST[$free_map_field][$free_map_vals['id']])) {
                foreach ($free_map_states as $free_map_key => $free_map_value) {
                    $free_map_states[$free_map_key][$free_map_property] = $free_map_states[$free_map_s_id][$free_map_property];
                }
            }
        }
        $free_map_options[$free_map_map_id]['map_data'] = json_encode($free_map_states);
        update_site_option('freehtml5map_options', $free_map_options);
    }
}

echo '<h2>' . esc_html__('Configuration of Map Areas', 'html5-maps') . '</h2>';
?>
<script>
    var imageFieldId = false;
    jQuery(function(){

	jQuery('select[name=map_id],select[name=state_select]').change(function() {

	    if (jQuery(this).prop('name')=='map_id') {
		s_id = 0;
	    } else {
		s_id = jQuery('select[name=state_select] option:selected').val();
	    }

            location.href='admin.php?page=free-map-plugin-states&map_id='+jQuery('select[name=map_id] option:selected').val()+'&s_id='+s_id;
        });

        jQuery('.tipsy-q').tipsy({gravity: 'w'}).css('cursor', 'default');

        jQuery('.color~.colorpicker').each(function(){
            var me = this;

            jQuery(this).farbtastic(function(color){

                var textColor = this.hsl[2] > 0.5 ? '#000' : '#fff';

                jQuery(me).prev().prev().css({
                    background: color,
                    color: textColor
                }).val(color);

                if(jQuery(me).next().find('input').prop('checked')) {
                    return;
                    var dirClass = jQuery(me).prev().prev().hasClass('colorSimple') ? 'colorSimple' : 'colorOver';

                    jQuery('.'+dirClass).css({
                        background: color,
                        color: textColor
                    }).val(color);
                }

            });

            jQuery.farbtastic(this).setColor(jQuery(this).prev().prev().val());

            jQuery(jQuery(this).prev().prev()[0]).bind('change', function(){
                jQuery.farbtastic(me).setColor(this.value);
            });

            jQuery(this).hide();
            jQuery(this).prev().prev().bind('focus', function(){
                jQuery(this).next().next().fadeIn();
            });
            jQuery(this).prev().prev().bind('blur', function(){
                jQuery(this).next().next().fadeOut();
            });
        });

        jQuery('.stateinfo input:radio').click(function(){
            //alert(jQuery(this).prop('id'));
            var el_id = jQuery(this).prop('id').substring(1);
            if(jQuery(this).prop('id').charAt(0)=='n'){
                jQuery("#URL"+el_id).prop("value", "");
                jQuery("#stateURL"+el_id).fadeOut(0);
                jQuery("#stateDescr"+el_id).fadeOut(0);
            }
            else if(jQuery(this).prop('id').charAt(0)=='d'){
                jQuery("#URL"+el_id).prop("value", "#");
                jQuery("#stateURL"+el_id).fadeOut(0);
                jQuery("#stateDescr"+el_id).fadeOut(0);
            }
            else if(jQuery(this).prop('id').charAt(0)=='o'){
                jQuery("#URL"+el_id).prop("value", "http://");
                //jQuery("#URL"+el_id).prop("readonly", false);
                jQuery("#stateURL"+el_id).fadeIn(0);
                jQuery("#stateDescr"+el_id).fadeOut(0);
            }
            else if(jQuery(this).prop('id').charAt(0)=='m'){
                jQuery("#URL"+el_id).prop("value", "#info");
                //jQuery("#URL"+el_id).prop("readonly", false);
                jQuery("#stateURL"+el_id).fadeOut(0);
                jQuery("#stateDescr"+el_id).fadeIn(0);
            }
        });

        jQuery('.colorSimpleCh').bind('click', function(){
            if(this.checked) {
                jQuery('.colorSimpleCh').prop('checked', false);
                this.checked = true;
            }
        });

        jQuery('.colorOverCh').bind('click', function(){
            if(this.checked) {
                jQuery('.colorOverCh').prop('checked', false);
                this.checked = true;
            }
        });

        window.send_to_editorArea = window.send_to_editor;

        window.send_to_editor = function(html) {
            if(imageFieldId === false) {
                window.send_to_editorArea(html);
            }
            else {
                var imgurl = jQuery('img',html).prop('src');

                jQuery('#'+imageFieldId).val(imgurl);
                imageFieldId = false;

                tb_remove();
            }

        }
        try {
        if (window.tinyMCE) {
            tinyMCE.execCommand('mceAddControl', true, 'descr'+this.value);
        }
		} catch (e) {}

	jQuery('input[type=submit]').prop('disabled',false);

    });

    function clearImage(f) {
        jQuery(f).prev().val('');
    }	

    function adjustSubmit() {
        if(jQuery('.colorOverCh:checked').length > 0) {
            var ch = jQuery('.colorOverCh:checked')[0];
            var color = jQuery(ch).parent().prev().prev().prev().val();
            jQuery('.colorOver').val(color);
        }

        if(jQuery('.colorSimpleCh:checked').length > 0) {
            var ch = jQuery('.colorSimpleCh:checked')[0];
            var color = jQuery(ch).parent().prev().prev().prev().val();
            jQuery('.colorSimple').val(color);
        }
    }
</script>

<div class="wrap free-html5-map main full">
<div class="left-block">
    <form method="POST" onsubmit="adjustSubmit()">
    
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

    <?php free_map_plugin_nav_tabs('states', $free_map_map_id); ?>
    <br>
	<p><?php esc_html_e( 'This tab allows you to add the area-specific information and adjust colors of individual area on the map.', 'html5-maps' ) ?></p>
	    <p class="help"><?php esc_html_e( '* The term "area" means one of the following: region, state, country, province, county or district, depending on the particular plugin.', 'html5-maps' ) ?></p>

	    <br />

	    <select name="state_select" style="width: 285px;">
		<option value=0><?php esc_html_e( 'Select an area', 'html5-maps' ) ?></option>
	    <?php

	    foreach($free_map_states as $free_map_s_id=>$free_map_vals)
	    {
		?>
		<option value="<?php echo esc_attr($free_map_vals['id'])?>" <?php selected($free_map_sId, $free_map_vals['id']); ?>><?php echo esc_html(preg_replace('/^\s?<!--\s*?(.+?)\s*?-->\s?$/', '\1', $free_map_vals['name'])); ?></option>
		<?php
	    }
	    ?>
	    </select>


	    <div style="clear: both; height: 30px;"></div>


	<?php

	    $free_map_mce_options = array(
		//'media_buttons' => false,
		'editor_height'   => 150,
		'textarea_rows'   => 20
	    );

	if($free_map_sId) {
	    $free_map_vals        = $free_map_states['st'.$free_map_sId];
	    $free_map_rad_nill    = "";
	    $free_map_rad_def     = "";
	    $free_map_rad_other   = "";
	    $free_map_rad_more    = "";
	    $free_map_style_input = "";
	    $free_map_style_area  = "";

	    $free_map_vals['shortname'] = str_replace("\n",'\n',$free_map_vals['shortname']);
	    //$vals['shortname'] = str_replace("\\n",'\n',$vals['shortname']);

	    $free_map_mce_options['textarea_name'] = "descr[{$free_map_vals['id']}]";

	    if(trim($free_map_vals['link']) == "") $free_map_rad_nill = "checked";
	    elseif(trim($free_map_vals['link']) == "#") $free_map_rad_def = "checked";
	    elseif(stripos($free_map_vals['link'], "javascript:free_map_set_state_text") !== false OR $free_map_vals['link'] == '#info') $free_map_rad_more = "checked";
	    else $free_map_rad_other = "checked";

	    if(($free_map_rad_nill == "checked")||($free_map_rad_def == "checked")||($free_map_rad_more == "checked")) $free_map_style_input = "display: none;";
	    if(($free_map_rad_nill == "checked")||($free_map_rad_def == "checked")||($free_map_rad_other == "checked")) $free_map_style_area = "display: none;";
	    ?>

	    <fieldset>
		<legend><?php esc_html_e( 'Map area', 'html5-maps' ) ?></legend>

		<div style="" id="stateinfo-<?php echo esc_attr($free_map_vals['id'])?>" class="stateinfo">
		    <span class="title"><?php esc_html_e( 'Name:', 'html5-maps' ) ?> </span><input class="" type="text" name="name[<?php echo esc_attr($free_map_vals['id'])?>]" value="<?php echo esc_attr($free_map_vals['name']) ?>" />
		    <span class="tipsy-q" original-title="<?php esc_attr_e( 'Name of Area', 'html5-maps' ) ?>">[?]</span>
		    <div class="clear"></div>

		    <span class="title"><?php esc_html_e( 'Shortname:', 'html5-maps' ) ?> </span><input class="" type="text" name="shortname[<?php echo esc_attr($free_map_vals['id'])?>]" value="<?php echo esc_attr($free_map_vals['shortname']) ?>" />
		    <span class="tipsy-q" original-title="<?php esc_attr_e( 'Shortname of Area', 'html5-maps' ) ?>">[?]</span>
		    <div class="clear"></div>

		    <span class="title"><?php esc_html_e( 'What to do when the area is clicked:', 'html5-maps' ) ?> </span>
		    <input type="radio" name="URLswitch[<?php echo esc_attr($free_map_vals['id'])?>]" id="n<?php echo esc_attr($free_map_vals['id'])?>" value="nill" <?php echo esc_attr($free_map_rad_nill)?> >&nbsp;<?php esc_html_e( 'Nothing', 'html5-maps' ) ?> <span class="tipsy-q" original-title="<?php esc_attr_e( 'Do not react on mouse clicks', 'html5-maps' ) ?>">[?]</span>
		    <!--input type="radio" name="URLswitch[<?php echo esc_attr($free_map_vals['id'])?>]" id="d<?php echo esc_attr($free_map_vals['id'])?>" value="def" <?php echo esc_attr($free_map_rad_def)?> >&nbsp;<?php esc_html_e( 'Show popup balloon on the map', 'html5-maps' ) ?> <span class="tipsy-q" original-title="<?php esc_attr_e( 'Display a popup balloon with the specified information', 'html5-maps' ) ?>">[?]</span-->
		    <input type="radio" name="URLswitch[<?php echo esc_attr($free_map_vals['id'])?>]" id="o<?php echo esc_attr($free_map_vals['id'])?>" value="other" <?php echo esc_attr($free_map_rad_other)?> >&nbsp;<?php esc_html_e( 'Open a URL', 'html5-maps' ) ?> <span class="tipsy-q" original-title="<?php esc_attr_e( 'A click on this area opens a specified URL', 'html5-maps' ) ?>">[?]</span>
		    <input type="radio" name="URLswitch[<?php echo esc_attr($free_map_vals['id'])?>]" id="m<?php echo esc_attr($free_map_vals['id'])?>" value="more" <?php echo esc_attr($free_map_rad_more)?> >&nbsp;<?php esc_html_e( 'Show more info', 'html5-maps' ) ?> <span class="tipsy-q" original-title="<?php esc_attr_e( 'Displays a side-panel with additional information (contacts, addresses etc.)', 'html5-maps' ) ?>">[?]</span><br />
		    <div style="<?php echo esc_attr($free_map_style_input); ?>" id="stateURL<?php echo esc_attr($free_map_vals['id'])?>">
			<span class="title"><?php esc_html_e( 'URL:', 'html5-maps' ) ?> </span><input style="width: 240px;" class="" type="text" name="URL[<?php echo esc_attr($free_map_vals['id'])?>]" id="URL<?php echo esc_attr($free_map_vals['id'])?>" value="<?php echo esc_attr($free_map_vals['link']) ?>" />
			<span class="tipsy-q" original-title="<?php esc_attr_e( 'The landing page URL', 'html5-maps' ) ?>">[?]</span></br>
		    </div>
		    <div style="<?php echo esc_attr($free_map_style_area); ?>" id="stateDescr<?php echo esc_attr($free_map_vals['id'])?>"><br />
			<span class="title"><?php esc_html_e( 'Description:', 'html5-maps' ) ?> <span class="tipsy-q" original-title="<?php esc_attr_e( 'The description is displayed to the right of the map and contains contacts or some other additional information', 'html5-maps' ) ?>">[?]</span> </span>
			<?php wp_editor($free_map_options[$free_map_map_id]['state_info'][$free_map_vals['id']], 'descr'.$free_map_vals['id'], $free_map_mce_options); ?>
			<!--textarea style="width: 100%" class="" rows="10" cols="45" id="descr<?php echo esc_attr($free_map_vals['id'])?>" name="descr[<?php echo esc_attr($free_map_vals['id'])?>]"><?php echo esc_textarea($free_map_options[$free_map_map_id]['state_info'][$free_map_vals['id']]);  ?></textarea--></br>
		    </div>
		    <span class="title"><?php esc_html_e( 'Info for popup balloon:', 'html5-maps' ) ?> <span class="tipsy-q" original-title="<?php esc_attr_e( 'Info for popup balloon', 'html5-maps' ) ?>">[?]</span> </span><textarea style="width:100%; height: 150px;" class="" rows="10" cols="45" name="info[<?php echo esc_attr($free_map_vals['id'])?>]"><?php echo esc_textarea($free_map_vals['comment'])?></textarea><br />
		    <?php
		    if(1) // just disable if((int)$tariff == 2)
		    {
			?>
			<span class="title"><?php esc_html_e( 'Area color:', 'html5-maps' ) ?> </span><input class="color colorSimple" type="text" name="color[<?php echo esc_attr($free_map_vals['id'])?>]" value="<?php echo esc_attr($free_map_vals['color_map'])?>" style="background-color: #<?php echo esc_attr($free_map_vals['color_map'])?>"  />
			<span class="tipsy-q" original-title='<?php esc_attr_e( 'The color of an area.', 'html5-maps' ) ?>'>[?]</span><div class="colorpicker"></div>
			<label><input name="colorSimpleCh[<?php echo esc_attr($free_map_vals['id'])?>]" class="colorSimpleCh" type="checkbox" /> <?php esc_html_e( 'Apply to all areas', 'html5-maps' ) ?></label>
			<br />
			<span class="title"><?php esc_html_e( 'Area hover color:', 'html5-maps' ) ?> </span><input class="color colorOver" type="text" name="color_[<?php echo esc_attr($free_map_vals['id'])?>]" value="<?php echo esc_attr($free_map_vals['color_map_over'])?>" style="background-color: #<?php echo esc_attr($free_map_vals['color_map_over']) ?>"  />
			<span class="tipsy-q" original-title='<?php esc_attr_e( 'The color of an area when the mouse cursor is over it.', 'html5-maps' ) ?>'>[?]</span><div class="colorpicker"></div>
			<label><input name="colorOverCh[<?php echo esc_attr($free_map_vals['id'])?>]" class="colorOverCh" type="checkbox" /> <?php esc_html_e( 'Apply to all areas', 'html5-maps' ) ?></label>
			<br />
			<?php
		    }


		    ?>
		    <span class="title"><?php esc_html_e( 'Image URL:', 'html5-maps' ) ?> </span>
			<input onclick="imageFieldId = this.id; tb_show('Image', 'media-upload.php?type=image&tab=library&TB_iframe=true');" class="" type="text" id="image-<?php echo esc_attr($free_map_vals['id'])?>" name="image[<?php echo esc_attr($free_map_vals['id'])?>]" value="<?php echo esc_attr($free_map_vals['image']) ?>" />
			<span style="font-size: 10px; cursor: pointer;" onclick="clearImage(this)"><?php esc_html_e( 'clear', 'html5-maps' ) ?></span>
		    <span class="tipsy-q" original-title="<?php esc_attr_e( 'The path to file of the image to display in a popup', 'html5-maps' ) ?>">[?]</span><br />
		</div>

	    </fieldset>
	    <?php
	}
	?>

	<input type="hidden" name="act_type" value="free_map_plugin_states_save" />
	<?php wp_nonce_field('free_map_plugin_states_save'); ?>
	<p class="submit"><input type="submit" value="<?php esc_attr_e( 'Save Changes', 'html5-maps' ) ?>" class="button-primary" id="submit" name="submit" disabled></p>
    </form>
</div>

<div class="qanner" style="margin-top: 27px;">
            <a href="https://www.fla-shop.com/wordpressmaps.php?utm_source=html5-maps-plugin&utm_medium=dashboard&utm_campaign=banner" target="_blank"><img src="<?php echo esc_url(plugins_url('static/html5maps_img.png', __FILE__) . '?r=' . time());?>" border="0" width="161" height="601"></a>
</div>

<div class="clear"></div>
</div>
