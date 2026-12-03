<?php
/*
Plugin Name: HTML5 Maps
Plugin URI: https://www.fla-shop.com
Description: Add interactive maps to WordPress with clickable regions, custom colors, links and tooltips. Embed world, country and regional maps with a shortcode.
Version: 1.7.2.1
Author: Fla-shop.com
Author URI: https://www.fla-shop.com
Text Domain: html5-maps
Domain Path: /languages
License: GPLv2 or later
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action('admin_init', 'free_map_maybe_export');

add_action('plugins_loaded', 'free_map_plugin_load_domain' );

function free_map_plugin_load_domain() {
    // phpcs:ignore PluginCheck.CodeAnalysis.DiscouragedFunctions.load_plugin_textdomainFound -- Keep bundled translations available, including on older WordPress installations.
    load_plugin_textdomain( 'html5-maps', false, basename( dirname( __FILE__ ) ) . '/languages/' );
}

function free_map_sanitize_color($color) {
    return is_string($color) && preg_match('/^#(?:[a-fA-F0-9]{3}){1,2}$/', $color) ? $color : null;
}

// Script-safe JSON without requiring JSON_HEX_* flags introduced in PHP 5.3.
function free_map_json_encode($data) {
    return str_replace(array('<', '>', '&', "'"), array('\\u003C', '\\u003E', '\\u0026', '\\u0027'), json_encode($data));
}

function free_map_asset_version($path) {
    return (string) filemtime(dirname(__FILE__) . '/' . $path);
}

function free_map_require_admin() {
    if ( ! current_user_can('manage_options') ) {
        wp_die(esc_html__('You do not have permission to manage maps.', 'html5-maps'), '', array('response' => 403));
    }
}

function free_map_selected_map_id($options) {
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only selection; each save verifies its own nonce.
    $map_id = isset($_REQUEST['map_id']) && is_scalar($_REQUEST['map_id']) ? absint(stripslashes_deep($_REQUEST['map_id'])) : null;
    if ($map_id === null) {
        $keys = is_array($options) ? array_keys($options) : array();
        $map_id = array_shift($keys);
    }
    if ( ! is_array($options) || ! isset($options[$map_id]) ) {
        wp_die(esc_html__('Map not found.', 'html5-maps'), '', array('response' => 404));
    }
    return $map_id;
}

function free_map_post_region_value($field, $id) {
    // Called only by the region save form, with its own nonce verified as well.
    check_admin_referer('free_map_plugin_states_save');
    if ( ! isset($_POST[$field][$id]) || ! is_string($_POST[$field][$id]) ) {
        return null;
    }
    if (in_array($field, array('shortname', 'info', 'descr'), true)) {
        $value = wp_kses_post(stripslashes_deep($_POST[$field][$id]));
        return $field === 'shortname' ? str_replace('\\n', "\n", $value) : $value;
    }
    if ($field === 'URL' || $field === 'image') {
        return esc_url_raw(stripslashes_deep($_POST[$field][$id]));
    }
    $value = sanitize_text_field(stripslashes_deep($_POST[$field][$id]));
    if ($field === 'color' || $field === 'color_') {
        $color = free_map_sanitize_color('#' . ltrim($value, '#'));
        return $color ? $color : null;
    }
    return $value;
}

add_action('admin_menu', 'free_map_plugin_menu');

function free_map_plugin_menu() {

    add_menu_page(__('HTML5 Maps','html5-maps'), __('HTML5 Maps','html5-maps'), 'manage_options', 'free-map-plugin-main', 'free_map_plugin_maps' );

    add_submenu_page('free-map-plugin-main', __('Maps','html5-maps'), __('Maps','html5-maps'), 'manage_options', 'free-map-plugin-maps', 'free_map_plugin_maps');

    add_submenu_page('free-map-plugin-main', __('Main settings','html5-maps'), __('Main settings','html5-maps'), 'manage_options', 'free-map-plugin-options', 'free_map_plugin_options');
    add_submenu_page('free-map-plugin-main', __('Detailed settings','html5-maps'), __('Detailed settings','html5-maps'), 'manage_options', 'free-map-plugin-states', 'free_map_plugin_states');
    add_submenu_page('free-map-plugin-main', __('Map Preview','html5-maps'), __('Map Preview','html5-maps'), 'manage_options', 'free-map-plugin-view', 'free_map_plugin_view');
    add_submenu_page('free-map-plugin-main', __('Premium benefits','html5-maps'), __('Premium benefits','html5-maps'), 'manage_options', 'free-map-plugin-prem', 'free_map_plugin_premium_demo');

    remove_submenu_page('free-map-plugin-main','free-map-plugin-main');

}

function free_map_plugin_options() {
    include('editmainconfig.php');
}

function free_map_plugin_states() {
    include('editstatesconfig.php');
}

function free_map_plugin_maps() {
    include('mapslist.php');
}

function free_map_plugin_nav_tabs($page, $map_id = 0)
{
?>
<h2 class="nav-tab-wrapper">
    <a href="?page=free-map-plugin-options&map_id=<?php echo esc_attr($map_id) ?>" class="nav-tab <?php echo $page == 'options' ? 'nav-tab-active' : '' ?>"><?php esc_html_e('General settings', 'html5-maps') ?></a>
    <a href="?page=free-map-plugin-states&map_id=<?php echo esc_attr($map_id) ?>" class="nav-tab <?php echo $page == 'states' ? 'nav-tab-active' : '' ?>"><?php esc_html_e('Detailed settings', 'html5-maps') ?></a>
    <a href="?page=free-map-plugin-view&map_id=<?php echo esc_attr($map_id) ?>" class="nav-tab <?php echo $page == 'view' ? 'nav-tab-active' : '' ?>"><?php esc_html_e('Preview', 'html5-maps') ?></a>
    <a href="?page=free-map-plugin-prem" class="nav-tab <?php echo $page == 'prem' ? 'nav-tab-active' : '' ?> nav-tab-free-map-premium"><?php esc_html_e('Premium benefits', 'html5-maps') ?></a>
</h2>
<?php
}

function free_map_plugin_view() {

    free_map_require_admin();
    free_map_check_map_exists();

    $options = get_site_option('freehtml5map_options');
    $map_id = free_map_selected_map_id($options);

?>
<div class="wrap">
    <div style="clear: both"></div>

    <h2><?php esc_html_e('Map Preview', 'html5-maps') ?></h2>

    <script type="text/javascript">
        jQuery(function(){

            jQuery('select[name=map_id]').change(function() {
                location.href='admin.php?page=free-map-plugin-view&map_id='+jQuery(this).val();
            });

        });
    </script>
    <form method="POST" class="free-html5-map main">
    <span class="title" style="width: 200px;"><?php esc_html_e( 'Map:', 'html5-maps' ) ?> </span>
    <select name="map_id" style="width: 285px;">
        <?php foreach($options as $id => $map_data) { ?>
            <option value="<?php echo esc_attr($id); ?>" <?php echo ($id==$map_id)?'selected':'';?>><?php echo esc_html("$map_data[name] ($map_data[type])"); ?></option>
        <?php } ?>
    </select>
    <span class="tipsy-q" original-title="<?php esc_attr_e( 'The map', 'html5-maps' ) ?>">[?]</span>
    <a href="admin.php?page=free-map-plugin-maps" class="page-title-action" style="top: 2px"><?php
    esc_html_e('Maps list', 'html5-maps') ?></a>
    <br /><br />
    </form>
    <style type="text/css">
        .html5-map-bold {font-weight: bold}
    </style>

<?php

    free_map_plugin_nav_tabs('view', $map_id);

    // translators: %s: shortcode used to embed the selected map.
    echo '<p>'.sprintf(esc_html__('Use shortcode %s for install this map', 'html5-maps'), '<span class="html5-map-bold">[freehtml5map id="'.absint($map_id).'"]</span>').'</p>';

    echo do_shortcode('<div style="width: 99%">[freehtml5map id="'.$map_id.'"]</div>');
    $map_data = isset($options[$map_id]) ? $options[$map_id] : array();
    if ($map_data) {
        $maps = (array)free_map_get_map_types();
        $def = null;
        foreach ($maps as $map) {
            if ($map->name == $map_data['type']) {
                $def = $map;
            }
        }
        if ($def and $def->onselect_content) {
            echo "<br /><br /><div class='html5-map'><div class='onselect_content'>" . wp_kses_post($def->onselect_content).'</div></div>';
        }
    }
    echo "</div>";

}

add_action('admin_enqueue_scripts', 'free_map_plugin_scripts');

function free_map_plugin_scripts($hook) {
    if (strpos($hook, 'free-map-plugin-') === false) {
        return;
    }
    wp_enqueue_style('free-html5-mapadm', plugins_url('static/css/mapadm.css', __FILE__), array(), free_map_asset_version('static/css/mapadm.css'));
    wp_enqueue_style('free-html5-map-style', plugins_url('static/css/map.css', __FILE__), array(), free_map_asset_version('static/css/map.css'));
    wp_enqueue_style('free-map-tipsy', plugins_url('static/css/tipsy.css', __FILE__), array(), free_map_asset_version('static/css/tipsy.css'));
    wp_enqueue_style('farbtastic');
    wp_enqueue_script('farbtastic');
    wp_enqueue_script('jquery-ui-core');
    wp_enqueue_script('free-map-tipsy', plugins_url('static/js/jquery.tipsy.js', __FILE__), array('jquery'), free_map_asset_version('static/js/jquery.tipsy.js'), true);
    wp_enqueue_script('free-map-chosen', plugins_url('static/js/chosen/chosen.jquery.js', __FILE__), array('jquery'), free_map_asset_version('static/js/chosen/chosen.jquery.js'), true);
    wp_enqueue_style('free-map-chosen', plugins_url('static/js/chosen/chosen.min.css', __FILE__), array(), free_map_asset_version('static/js/chosen/chosen.min.css'));
}

add_action('wp_enqueue_scripts', 'free_map_plugin_scripts_method');

function free_map_plugin_scripts_method() {
    wp_enqueue_script('jquery');
    wp_enqueue_style('free-html5-map-style', plugins_url('static/css/map.css', __FILE__), array(), free_map_asset_version('static/css/map.css'));
}

add_shortcode( 'freehtml5map', 'free_map_plugin_content' );

function free_map_plugin_content($atts, $content = null) {
    global $wp_scripts;
    $maps = get_site_option('freehtml5map_options', array());
    if ( ! is_array($maps) || ! $maps ) {
        return '';
    }
    $keys = array_keys($maps);
    $map_id = isset($atts['id']) ? absint($atts['id']) : array_shift($keys);
    if ( ! isset($maps[$map_id]) ) {
        return '';
    }
    $options = $maps[$map_id];
    static $count = 0;
    static $previous_handle = '';
    $instance = $count++;
    $handle = 'free-map-library-' . $instance;
    $path_js = ! empty($options['df_type']) && isset($options['data_file']) ? $options['data_file'] : $options['defaultDataFile'];
    $path_js = esc_url_raw(str_replace('http://cdn.html5maps.com', 'https://cdn.html5maps.com', $path_js));
    if ( ! $path_js ) {
        return '';
    }

    // Catalog libraries extend Raphael differently. Preserve a separate copy per
    // map, as in the original embeds, so their element methods cannot collide.
    $raphael_handle = 'free-map-raphael-' . $instance;
    $raphael_deps = $previous_handle ? array($previous_handle) : array();
    // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Preserve the external Raphael URL without a WordPress/plugin version query.
    wp_enqueue_script($raphael_handle, 'https://cdn.html5maps.com/3d_party/raphael.min.js', $raphael_deps, null, true);
    $deps = array('jquery', $raphael_handle);
    if ($previous_handle) {
        $deps[] = $previous_handle;
    }
    // Each library must consume its own map_cfg before the next library is executed.
    // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Catalog map URLs already contain their library version; custom URLs retain their own caching policy.
    wp_enqueue_script($handle, $path_js, $deps, null, true);
    // The data API works on WordPress 3.3 as well as current versions.
    $wp_scripts->add_data($handle, 'data', 'var map_cfg = ' . free_map_json_encode(free_map_build_config($options)) . ';');
    $settings = array(
        'instance' => $instance,
        'infoUrl' => add_query_arg('map_id', $map_id, site_url('/index.php')),
        'loading' => __('Loading...', 'html5-maps'),
    );
    $init_handle = $handle . '-init';
    wp_enqueue_script($init_handle, plugins_url('static/js/map-init.js', __FILE__), array($handle), free_map_asset_version('static/js/map-init.js'), true);
    $wp_scripts->add_data($init_handle, 'data', 'var free_map_settings = ' . free_map_json_encode($settings) . ';');
    $previous_handle = $init_handle;

    $responsive = ! empty($options['isResponsive']);
    $area = isset($options['statesInfoArea']) && $options['statesInfoArea'] === 'right' ? 'right' : 'bottom';
    $class = 'freeHtmlMap' . $area . ($responsive ? ' htmlMapResponsive' : '');
    $style = ! empty($options['maxWidth']) && $responsive ? 'max-width:' . absint($options['maxWidth']) . 'px; width: 100%' : '';
    $color = free_map_sanitize_color($options['popupNameColor']);
    $color = $color ? $color : '#000000';
    $font_size = absint($options['popupNameFontSize']);
    return "<!-- start Fla-shop.com HTML5 Map -->" .
        '<div class="' . esc_attr($class) . '" style="' . esc_attr($style) . '">' .
        '<div id="map-container-' . absint($instance) . '" class="freeHtmlMapContainer" data-map-variable="map' . absint($instance) . '"></div>' .
        '<style>body .fm-tooltip {color:' . esc_html($color) . ';font-size:' . absint($font_size) . 'px;}</style>' .
        '<div id="freeHtmlMapStateInfo' . absint($instance) . '" class="freeHtmlMapStateInfo"></div></div>' .
        '<div style="clear: both"></div><!-- end HTML5 Map -->';
}

add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'free_map_plugin_settings_link');

function free_map_plugin_settings_link($links) {
    $settings_link = '<a href="admin.php?page=free-map-plugin-options">'.esc_html__('Settings', 'html5-maps').'</a>';
    array_push($links, $settings_link);
    return $links;
}


add_action( 'parse_request', 'free_map_plugin_wp_request' );

function free_map_build_config($options) {
    $data = json_decode($options['map_data'], true);
    if ( ! is_array($data) ) {
        // Accept legacy HTML-encoded JSON without decoding entities inside valid JSON strings.
        $data = json_decode(htmlspecialchars_decode($options['map_data']), true);
    }
    if ( ! is_array($data) ) {
        $data = array();
    }
    foreach ($data as &$region) {
        foreach (array('name', 'shortname') as $field) {
            if (isset($region[$field])) {
                $region[$field] = wp_kses_post($region[$field]);
            }
        }
        if ( ! empty($region['comment']) ) {
            $region['comment'] = do_shortcode(wp_kses_post($region['comment']));
        }
        $region['link'] = isset($region['link']) && stripos(ltrim($region['link']), 'javascript:') === 0 ? '#info' : esc_url_raw(isset($region['link']) ? $region['link'] : '');
        if (isset($region['image'])) {
            $region['image'] = esc_url_raw($region['image']);
        }
    }
    unset($region);
        if(!$options['isResponsive']) {
            $mapCfg = array(
                'mapWidth'      => (int)$options['mapWidth'],
                'mapHeight'     => (int)$options['mapHeight']
            );
        } else {
            $mapCfg = array(
                'mapWidth'      => 0
            );
        }
        $mapCfg += array(
            'shadowAllow'       => isset($options['shadowAllow']) && !!$options['shadowAllow'],
            'shadowWidth'       => (float)$options['shadowWidth'],
            'shadowOpacity'     => (float)$options['shadowOpacity'],
            'shadowColor'       => $options['shadowColor'],
            'shadowX'           => (int)$options['shadowX'],
            'shadowY'           => (int)$options['shadowY'],

            'iPhoneLink'        => ($options['iPhoneLink'] === 'true' || (is_bool($options['iPhoneLink']) && $options['iPhoneLink']))  ? true : false,

            'isNewWindow'       => ($options['isNewWindow'] === 'true' || (is_bool($options['isNewWindow']) && $options['isNewWindow']))  ? true : false,

            'borderColor'       => $options['borderColor'],
            'borderColorOver'   => $options['borderColorOver'],

            'nameColor'         => $options['nameColor'],
            'popupNameColor'    => $options['popupNameColor'],
            'popupNameFontSize' => $options['popupNameFontSize'] . 'px',
            'nameFontWeight'    => $options['nameFontWeight'],
            
            'overDelay'         => $options['overDelay'],
            'nameStroke'        => $options['nameStroke'],
            'nameStrokeColor'   => $options['nameStrokeColor'],

            'map_data' => $data
        );
    return $mapCfg;
}

function free_map_plugin_wp_request($wp) {
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public, read-only map data endpoints used by existing embeds.
    if ( ! isset($_GET['freemap_js_data']) && ! isset($_GET['freemap_get_state_info']) ) {
        return;
    }
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public read-only map selection.
    $map_id = isset($_GET['map_id']) && is_scalar($_GET['map_id']) ? absint(stripslashes_deep($_GET['map_id'])) : null;
    $maps = get_site_option('freehtml5map_options', array());
    if ($map_id === null || ! isset($maps[$map_id])) {
        status_header(404);
        exit;
    }
    $options = $maps[$map_id];
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public read-only JavaScript endpoint, retained for backwards compatibility.
    if (isset($_GET['freemap_js_data'])) {
        header('Content-Type: application/javascript; charset=' . get_option('blog_charset'));
        header('X-Content-Type-Options: nosniff');
        // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- free_map_json_encode encodes JSON and escapes HTML-sensitive characters for a script context.
        echo 'var map_cfg = ' . free_map_json_encode(free_map_build_config($options)) . ';';
        exit;
    }
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public read-only region information.
    $state_id = isset($_GET['freemap_get_state_info']) && is_scalar($_GET['freemap_get_state_info']) ? absint(stripslashes_deep($_GET['freemap_get_state_info'])) : 0;
    if ( ! isset($options['state_info'][$state_id]) ) {
        status_header(404);
        exit;
    }
    header('Content-Type: text/html; charset=' . get_option('blog_charset'));
    // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Core the_content hook: stored HTML is sanitized before the_content so trusted shortcode/filter output remains functional, as in post content.
    echo apply_filters('the_content', nl2br(wp_kses_post($options['state_info'][$state_id])));
    exit;
}


function free_map_plugin_map_defaults($name='New map',$type=0) {

    $type = free_map_get_map_types($type);

    if ( ! $type || empty($type->defaultSettings) || $type->license !== 'free' ) {
        return false;
    }

    $initialStatesPath = dirname(__FILE__).'/static/settings/'.$type->defaultSettings;

    if (!file_exists($initialStatesPath)) {
        // translators: %s: map type name.
        echo '<div class="error"><p>'.sprintf(esc_html__( 'Settings file not found for map of %s', 'html5-maps' ), esc_html($type->name)).'</p></div>';
        return false;
    }

    $map_data = file_get_contents($initialStatesPath);

    $defaults = array(
                        'name'              => $name,
                        'type'              => "",
                        'map_data'          => $map_data,
                        'mapWidth'          => 500,
                        'mapHeight'         => 400,
                        'maxWidth'          => 780,
                        'shadowAllow'       => false,
                        'shadowWidth'       => 1.5,
                        'shadowOpacity'     => 0.3,
                        'shadowColor'       => "black",
                        'shadowX'           => 0,
                        'shadowY'           => 0,
                        'iPhoneLink'        => "true",
                        'isNewWindow'       => "false",
                        'borderColor'       => "#ffffff",
                        'borderColorOver'   => "#ffffff",
                        'nameColor'         => "#ffffff",
                        'popupNameColor'    => "#000000",
                        'nameFontSize'      => "10",
                        'popupNameFontSize' => "20",
                        'nameFontWeight'    => "bold",
                        'overDelay'         => 300,
                        'statesInfoArea'    => "bottom",
                        'isResponsive'      => "1",
                        'nameStroke'        => true,
                        'nameStrokeColor'   => "#000000",
                        'defaultDataFile'   => "",
                    );


    $type->type = $type->name;
    $type->name = $name;
    $defaults   = wp_parse_args( (array)$type, $defaults );

    $map_data   = json_decode($map_data);
    $count      = count((array)$map_data);

    for($i = 1; $i <= $count; $i++) {
        $defaults['state_info'][$i] = '';
    }

    return $defaults;
}


register_activation_hook( __FILE__, 'free_map_plugin_activation' );

function free_map_plugin_activation() {

    $options = get_site_option('freehtml5map_options', array());
    add_site_option('freehtml5map_options', $options);

}

register_deactivation_hook( __FILE__, 'free_map_plugin_deactivation' );

function free_map_plugin_deactivation() {

}

register_uninstall_hook( __FILE__, 'free_map_plugin_uninstall' );

function free_map_plugin_uninstall() {
    delete_site_option('freehtml5map_options');
    // Clean up the notification preference left by older versions.
    delete_option('freehtml5map_notifications');
}

add_filter('widget_text', 'do_shortcode');

function free_map_maybe_export() {
    // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Dispatcher only; free_map_export verifies capability and nonce before accessing any export data.
    if (isset($_POST['action']) && $_POST['action'] === 'free_map_export') {
        free_map_export();
    }
}

function free_map_export() {
    free_map_require_admin();
    check_admin_referer('free_map_export', 'free_map_export_nonce');
    $maps = isset($_POST['maps']) && is_string($_POST['maps']) ? explode(',', sanitize_text_field(stripslashes_deep($_POST['maps']))) : array();
    $maps = array_map('absint', $maps);
    $options = get_site_option('freehtml5map_options', array());
    $export = array();
    foreach ($options as $map_id => $option) {
        if (in_array((int)$map_id, $maps, true)) {
            $export[$map_id] = $option;
        }
    }
    if ($export) {
        nocache_headers();
        header('Content-Type: application/json; charset=' . get_option('blog_charset'));
        header('X-Content-Type-Options: nosniff');
        header('Content-Disposition: attachment; filename="maps.json"');
        echo json_encode($export);
        exit;
    }
}

function free_map_check_map_exists($redirect=true) {

    $options  = get_site_option('freehtml5map_options');
    $exists   = (is_array($options) && count($options));

    if ($redirect && !$exists) {

        echo '<script type="text/javascript">location.href = "admin.php?page=free-map-plugin-maps&msg=1";</script>';
        exit();

    } else {
        return $exists;
    }

}

function free_map_get_map_types($id='') {

    $types = dirname(__FILE__).'/static/map_types.json';
    $types = file_get_contents($types);
    $types = json_decode($types);

    if (empty($id)) {
        return $types;
    } else {
        return isset($types->{$id}) ? $types->{$id} : false;
    }

}

function free_map_get_pb_maps() {

    $data = file_get_contents(dirname(__FILE__).'/static/pb.json');
    $data = json_decode($data);

    return $data;

}

function free_map_plugin_premium_demo() {
    free_map_require_admin();
?>
<div class="wrap free-html5-map">
    <div style="clear: both"></div>

    <h2><?php esc_html_e('Premium benefits', 'html5-maps') ?></h2>

<?php

    free_map_plugin_nav_tabs('prem');
    include('pb.php');
?>
</div>
<?php

}
