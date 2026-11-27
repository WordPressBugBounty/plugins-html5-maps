<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

free_map_require_admin();

$free_map_options  = get_site_option('freehtml5map_options', array());
$free_map_update   = false;




// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- The delete confirmation is read-only; mutations verify their nonce below.
$free_map_action = isset($_REQUEST['action']) && is_string($_REQUEST['action']) ? sanitize_key(stripslashes_deep($_REQUEST['action'])) : '';
if ($free_map_action) {
    switch ($free_map_action) {
        case 'new':
            check_admin_referer('new');
            $free_map_type = isset($_POST['map_type']) && is_scalar($_POST['map_type']) ? absint(stripslashes_deep($_POST['map_type'])) : 0;
            $free_map_name = isset($_POST['name']) && is_string($_POST['name']) ? sanitize_text_field(stripslashes_deep($_POST['name'])) : '';
            if ( ! $free_map_type ) {
                break;
            }
            $free_map_defaults  = free_map_plugin_map_defaults($free_map_name,$free_map_type);

            if (is_array($free_map_defaults)) {
                $free_map_options[] = $free_map_defaults;
                $free_map_update    = true;
            }
            break;
        case 'delete':
            free_map_plugin_delete_action();
            break;
    }
}

if ($free_map_update) update_site_option('freehtml5map_options',$free_map_options);

function free_map_plugin_delete_action() {
    $free_map_options  = get_site_option('freehtml5map_options', array());
    free_map_require_admin();
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only confirmation; deletion requires the POST nonce below.
    $free_map_map_id = isset($_REQUEST['map_id']) && is_scalar($_REQUEST['map_id']) ? absint(stripslashes_deep($_REQUEST['map_id'])) : null;
    if ( ! isset($free_map_options[$free_map_map_id])) {
        echo '<script>document.location.href="?page=free-map-plugin-maps"</script>';
        exit;
    }
    if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
        check_admin_referer('delete');
        unset($free_map_options[$free_map_map_id]);
        update_site_option('freehtml5map_options', $free_map_options);
        echo '<script>document.location.href="?page=free-map-plugin-maps"</script>';
        exit;
    } else {
?>
<form method="post">
<?php wp_nonce_field('delete'); ?>
<input type="hidden" name="<?php echo esc_attr($free_map_map_id) ?>">
<h1><?php esc_html_e('Delete map', 'html5-maps') ?></h1>
<p><?php
// translators: %s: name of the map being deleted.
echo wp_kses_post(sprintf(__('You are going to delete following map: <b>%s</b>.', 'html5-maps'), esc_html($free_map_options[$free_map_map_id]['name']))); ?></p>
<p><?php echo wp_kses_post(__('<b style="color: red">Attention!</b> All settings for the map will be deleted permanently!', 'html5-maps')) ?></p>
<p><?php esc_html_e('Are you sure?', 'html5-maps') ?></p>
<br><br><br><br>
<a class="button button-primary" href="?page=free-map-plugin-maps"><?php esc_html_e('No, return back', 'html5-maps'); ?></a>&nbsp;&nbsp;&nbsp;&nbsp;<button class="button deletion"><?php esc_html_e('Yes, delete', 'html5-maps') ?></button>
</form>
<?php
    exit;
    }
}

class Free_Map_List_Table extends WP_List_Table {

    protected function display_tablenav( $free_map_which )
    {
        if ( 'bottom' === $free_map_which && ! $this->get_bulk_actions() && ! $this->get_pagination_arg( 'total_pages' ) ) {
            return;
        }

        parent::display_tablenav( $free_map_which );
    }

    public function prepare_items()
    {
        $free_map_columns  = $this->get_columns();
        $free_map_hidden   = $this->get_hidden_columns();
        $free_map_sortable = $this->get_sortable_columns();

        $free_map_data     = $this->table_data();
        usort( $free_map_data, array( &$this, 'sort_data' ) );

        $this->_column_headers = array($free_map_columns, $free_map_hidden, $free_map_sortable);
        $this->items = $free_map_data;
    }

    public function get_columns()
    {
        $free_map_columns = array(
            'checkbox'  => '<input type="checkbox" class="maps_toggle" autocomplete="off" />',
            'name'      => __( 'Name', 'html5-maps' ),
            'type'      => __( 'Map', 'html5-maps' ),
            'shortcode' => __( 'Shortcode', 'html5-maps' ),
            'edit'      => __( 'Edit', 'html5-maps' ),
        );

        return $free_map_columns;
    }

    public function get_hidden_columns()
    {
        return array();
    }

    public function get_sortable_columns()
    {
        return array('name' => array('name', false));
    }

    private function table_data()
    {

        $free_map_data      = array();
        $free_map_options   = get_site_option('freehtml5map_options');

        if (is_array($free_map_options) && count($free_map_options)) {
            foreach ($free_map_options as $free_map_map_id => $free_map_map_data) {

                $free_map_data[] = array(
                                'id'        => $free_map_map_id,
                                'name'      => $free_map_map_data['name'],
                                'type'      => isset($free_map_map_data['type']) ? $free_map_map_data['type'] : '',
                                'shortcode' => '[freehtml5map id="'.$free_map_map_id.'"]',
                                'edit'      => '<div style="float: left"><a href="admin.php?page=free-map-plugin-options&map_id='.absint($free_map_map_id).'">'.esc_html__( 'Map settings', 'html5-maps' ).'</a><br />
                                                <a href="admin.php?page=free-map-plugin-states&map_id='.absint($free_map_map_id).'">'.esc_html__( 'Map detailed settings', 'html5-maps' ).'</a><br />
                                                <a href="admin.php?page=free-map-plugin-view&map_id='.absint($free_map_map_id).'">'.esc_html__( 'Preview', 'html5-maps' ).'</a><br /></div>
                                                <div style="float: right; padding-right: 20px;">
                                                <a href="admin.php?page=free-map-plugin-maps&action=delete&map_id='.absint($free_map_map_id).'" class="delete" style="color:#FF0000">'.esc_html__( 'Delete', 'html5-maps' ).'</a>
                                                </div>
                                                ',
                                );
            }
        }

        return $free_map_data;
    }

    public function column_default( $free_map_item, $free_map_column_name )
    {

        switch( $free_map_column_name ) {
            case 'checkbox':
                echo '&nbsp;<input type="checkbox" value="'.esc_attr($free_map_item['id']).'" class="map_checkbox" autocomplete="off" />';
                break;
            case 'name':
            case 'type':
            case 'shortcode':
                return esc_html($free_map_item[$free_map_column_name]);
            case 'edit':
                return wp_kses_post($free_map_item[$free_map_column_name]);
        }
    }

    private function sort_data( $free_map_a, $free_map_b )
    {
        // Set defaults
        $free_map_orderby = 'name';
        $free_map_order   = 'asc';

        // If order is set use this as the order
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only table sorting.
        if(!empty($_GET['order']) && is_string($_GET['order']))
        {
            // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only table sorting.
            $free_map_order = sanitize_key(stripslashes_deep($_GET['order'])) === 'desc' ? 'desc' : 'asc';
        }

        $free_map_result = strcmp( $free_map_a[$free_map_orderby], $free_map_b[$free_map_orderby] );

        if($free_map_order === 'asc')
        {
            return $free_map_result;
        }

        return -$free_map_result;
    }

}


$free_map_listtable = new Free_Map_List_Table();
$free_map_listtable->prepare_items();

?>

    <?php // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display-only notice.
    if (isset($_GET['msg']) && ! $free_map_action) { ?>
        <div class="error"><p><?php esc_html_e( 'You need to create your first map. Select a map from the drop-down list below and click "Add a new map"', 'html5-maps' ); ?></p></div>
    <?php } ?>
    <style>
        .column-shortcode {
            min-width: 150px
        }
        .column-edit {
            width: 220px;
        }

    </style>
    <div class="wrap free-html5-map full">
        <div id="icon-users" class="icon32"></div>
        <h2><?php echo esc_html__( 'HTML5 Maps', 'html5-maps' ); ?></h2>

        <div class="left-block">
            <form name="action_form" action="" method="POST" enctype="multipart/form-data" class="html5-map full free-map-create">
                <input type="hidden" name="action" value="new" />
                <input type="hidden" name="maps" value="" />
                <?php wp_nonce_field('new'); wp_nonce_field('free_map_export', 'free_map_export_nonce'); ?>

                <fieldset>
                    <legend><?php esc_html_e( 'Add a new map', 'html5-maps' ) ?></legend>
                    <div class="free-map-create-layout">
                    <div class="free-map-create-controls">
                    <label for="free-map-name"><?php esc_html_e( 'New map name:', 'html5-maps' ) ?></label>
                    <input type="text" id="free-map-name" name="name" value="<?php esc_attr_e( 'New map', 'html5-maps' ) ?>" />

                    <?php

                       $free_map_types = free_map_get_map_types();

                    ?>

                    <select name="map_type" class="chosen-select">
                        <option value=""><?php esc_html_e( 'Please select the map', 'html5-maps' ) ?></option>

                        <?php

                            $free_map_last_group = ''; $free_map_n=0;
                            foreach($free_map_types as $free_map_id => $free_map_type) {

                                $free_map_n++;

                                if ($free_map_type->group!=$free_map_last_group) {
                                    if ($free_map_n>1) { echo '</optgroup>'; }
                                    echo '<optgroup label="'.esc_attr($free_map_type->group).'">';
                                }

                                $free_map_last_group = $free_map_type->group;

                                $free_map_type->name_html        = str_replace('+','%20',urlencode($free_map_type->name_html));
                                $free_map_type->onselect_content = str_replace('+','%20',urlencode($free_map_type->onselect_content));

                        ?>
                            <option value="<?php echo esc_attr($free_map_id); ?>" data-name-html="<?php echo esc_attr($free_map_type->name_html); ?>" data-onselect-content="<?php echo esc_attr($free_map_type->onselect_content); ?>" data-license="<?php echo esc_attr($free_map_type->license); ?>"><?php echo esc_html($free_map_type->name); ?></option>

                        <?php } ?>

                    </select>

                    <input type="submit" class="button button-primary" value="<?php esc_attr_e( 'Add a new map', 'html5-maps' ); ?>" />
                    </div>

                    <div class="onselect_content"></div>
                    </div>

                </fieldset>
            </form>
            <?php $free_map_listtable->display(); ?>
            <form name="action_form2" action="" method="POST" enctype="multipart/form-data" class="html5-map full free-map-transfer">
                <fieldset>
                    <legend><?php esc_html_e( 'Export/import Map Settings', 'html5-maps' ) ?></legend>
                    <p><?php esc_html_e( 'To export please select a checkbox of one or more maps, and press Export button', 'html5-maps' ); ?></p>
                    <input type="button" class="button button-secondary export" value="<?php esc_attr_e( 'Export', 'html5-maps' ); ?>"/>
                    <input type="button" class="button button-secondary import" value="<?php esc_attr_e( 'Import', 'html5-maps' ); ?>" disabled />

                    <p>
                        <?php echo wp_kses_post(__( 'The Import function is only available in <a href="https://www.fla-shop.com/wordpressmaps.php">Premium plugins</a> ', 'html5-maps' )); ?>
                    </p>

                </fieldset>

            </form>

        </div>

        <div class="qanner">
        <a href="https://www.fla-shop.com/wordpressmaps.php?utm_source=html5-maps-plugin&utm_medium=dashboard&utm_campaign=banner" target="_blank"><img src="<?php echo esc_url(plugins_url('static/html5maps_img.png', __FILE__) . '?r=' . time());?>" border="0" width="161" height="601"></a>
        </div>

        <div class="clear"></div>

    </div>


    <script type="text/javascript">
        jQuery(document).ready(function($) {

            $('.maps_toggle').click(function() {
                $('.map_checkbox,.maps_toggle').not($(this)).each(function() {
                    $(this).prop('checked', !($(this).is(':checked')));
                });
            });

            $('input.export').click(function() {
                if (!$('.map_checkbox:checked').length) {
                    alert(<?php
                    // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Script-safe JSON; preserves translated quotes and prevents closing the script tag.
                    echo free_map_json_encode(__('Select maps you want to export first!', 'html5-maps')); ?>);
                    return false;
                }
                $('input[name=action]').val('free_map_export');

                var maps = '';
                $('.map_checkbox:checked').each(function() {
                    if (maps!='') maps+=',';
                    maps+=$(this).val();
                });

                $('input[name=maps]').val(maps);

                $('form[name=action_form]').submit();
                return false;
            });


            var onMapSelect = function(e) {

                var content = $(this).find('option:selected').data('onselect-content');
                content = content ? decodeURIComponent(content) : '';
                var license = $(this).find('option:selected').data('license');

                if (license=="free") {
                    $('.free-map-create input[type=submit]').prop("disabled",false);
                } else {
                    $('.free-map-create input[type=submit]').prop("disabled",true);
                }

                $('.onselect_content').html(content);
                $('.onselect_content .map_notice .butt').addClass('button button-primary');

            };
            $('.chosen-select').chosen().change(onMapSelect);
            onMapSelect();


        });
    </script>

<?php

?>
