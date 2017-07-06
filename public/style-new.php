<?php
if (!defined('ABSPATH'))
    exit;
if (!current_user_can('manage_options')) {
    wp_die(__('You do not have sufficient permissions to access this page.'));
}

if ($_POST['submit'] != '' && $_POST['submit'] == 'Save') {
    if ($_POST['style'] == 'style1') {
        $name = sanitize_text_field($_POST['style-name']);
        $style_name = 'style1';
        $css = 'iheu-item |image-ultimate-responsive-1| image-width |260| image-height |260| image-padding-top-bottom |20|image-padding-left-right |20| open-in-new-tab || background-color |rgba(125, 125, 125, 1)| inner-shadow |0| inner-shadow-color |rgba(209, 209, 209, 0.24)| box-shadow |0| box-shadow-color |rgba(49, 116, 204, 0.75)|heading-font-size |24| heading-font-color |#ffffff| heading-font-familly |Amaranth| heading-font-weight |500| heading-underline |yes| underline-color |#ffffff| heading-padding-top |20| heading-padding-bottom |4| text-shadow-color |rgba(255, 255, 255, 0.15)| desc-font-size |16| desc-font-color |#ffffff| desc-font-familly |Amaranth| desc-font-weight |500| desc-padding-top |5| desc-padding-bottom |5| bottom-font-size |14| bottom-font-color |#ffffff| bottom-font-background |rgba(120, 120, 120, 1)| bottom-font-familly |Annie+Use+Your+Telescope| bottom-font-weight |400| bottom-hover-color |#6b6b6b| bottom-hover-background |rgba(255, 255, 255, 1)| bottom-padding-top-bottom |10| bottom-padding-left-right |15| bottom-align |margin: 0 auto ;| bottom-margin-left |15| bottom-margin-right |23| iheu-css || iheu-image-style || |';
    }
    if ($_POST['style'] == 'style2') {
        $name = sanitize_text_field($_POST['style-name']);
        $style_name = 'style2';
        $css = 'iheu-item |image-ultimate-responsive-1| image-width |260| image-height |260| image-padding-top-bottom |20|image-padding-left-right |20| open-in-new-tab || background-color |rgba(125, 125, 125, 1)| inner-shadow |0| inner-shadow-color |rgba(209, 209, 209, 0.24)| box-shadow |0| box-shadow-color |rgba(49, 116, 204, 0.75)|heading-font-size |24| heading-font-color |#ffffff| heading-font-familly |Amaranth| heading-font-weight |500| heading-underline |yes| underline-color |#ffffff| heading-padding-top |20| heading-padding-bottom |4| text-shadow-color |rgba(255, 255, 255, 0.15)| desc-font-size |16| desc-font-color |#ffffff| desc-font-familly |Amaranth| desc-font-weight |500| desc-padding-top |5| desc-padding-bottom |5| bottom-font-size |14| bottom-font-color |#ffffff| bottom-font-background |rgba(120, 120, 120, 1)| bottom-font-familly |Annie+Use+Your+Telescope| bottom-font-weight |400| bottom-hover-color |#6b6b6b| bottom-hover-background |rgba(255, 255, 255, 1)| bottom-padding-top-bottom |10| bottom-padding-left-right |15| bottom-align |margin: 0 auto ;| bottom-margin-left |15| bottom-margin-right |23| iheu-css || iheu-image-style || |';
    }
    if ($_POST['style'] == 'style3') {
        $name = sanitize_text_field($_POST['style-name']);
        $style_name = sanitize_text_field($_POST['style']);
        $css = 'iheu-item |image-ultimate-responsive-2| image-width |280| image-height |280| image-padding-top-bottom |15|image-padding-left-right |20| open-in-new-tab |_blank| background-color |rgba(0, 130, 163, 1)| inner-shadow |0| inner-shadow-color |rgba(240, 240, 240, 0.29)| box-shadow |0| box-shadow-color |rgba(122, 122, 122, 1)|heading-font-size |24| heading-font-color |#ffffff| heading-font-familly |Artifika| heading-font-weight |500| heading-underline |yes| underline-color |#ffffff| heading-padding-top |23| heading-padding-bottom |4| text-shadow-color |rgba(250, 250, 250, 1)| desc-font-size |16| desc-font-color |#ffffff| desc-font-familly |Allerta+Stencil| desc-font-weight |400| desc-padding-top |4| desc-padding-bottom |10| bottom-font-size |14| bottom-font-color |#ffffff| bottom-font-background |rgba(8, 141, 194, 1)| bottom-font-familly |Anonymous+Pro| bottom-font-weight |300| bottom-hover-color |#ffffff| bottom-hover-background |rgba(20, 168, 158, 1)| bottom-padding-top-bottom |15| bottom-padding-left-right |20| bottom-align |margin: 0 auto ;| bottom-margin-left || bottom-margin-right || iheu-css || iheu-image-style || |';
    }
    if ($_POST['style'] == 'style4') {
        $name = sanitize_text_field($_POST['style-name']);
        $style_name = sanitize_text_field($_POST['style']);
        $css = 'iheu-item |image-ultimate-responsive-1| image-width |260| image-height |260| image-padding-top-bottom |20|image-padding-left-right |20| open-in-new-tab || background-color |rgba(125, 125, 125, 1)| inner-shadow |0| inner-shadow-color |rgba(209, 209, 209, 0.24)| box-shadow |0| box-shadow-color |rgba(49, 116, 204, 0.75)|heading-font-size |24| heading-font-color |#ffffff| heading-font-familly |Amaranth| heading-font-weight |500| heading-underline |yes| underline-color |#ffffff| heading-padding-top |20| heading-padding-bottom |4| text-shadow-color |rgba(255, 255, 255, 0.15)| desc-font-size |16| desc-font-color |#ffffff| desc-font-familly |Amaranth| desc-font-weight |500| desc-padding-top |5| desc-padding-bottom |5| bottom-font-size |14| bottom-font-color |#ffffff| bottom-font-background |rgba(120, 120, 120, 1)| bottom-font-familly |Annie+Use+Your+Telescope| bottom-font-weight |400| bottom-hover-color |#6b6b6b| bottom-hover-background |rgba(255, 255, 255, 1)| bottom-padding-top-bottom |10| bottom-padding-left-right |15| bottom-align |margin: 0 auto ;| bottom-margin-left |15| bottom-margin-right |23| iheu-css || iheu-image-style || |';
    }
    if ($_POST['style'] == 'style5') {
        $name = sanitize_text_field($_POST['style-name']);
        $style_name = sanitize_text_field($_POST['style']);
        $css = 'iheu-item |image-ultimate-responsive-1| image-width |260| image-height |260| image-padding-top-bottom |20|image-padding-left-right |20| open-in-new-tab || background-color |rgba(125, 125, 125, 1)| inner-shadow |0| inner-shadow-color |rgba(209, 209, 209, 0.24)| box-shadow |0| box-shadow-color |rgba(49, 116, 204, 0.75)|heading-font-size |24| heading-font-color |#ffffff| heading-font-familly |Amaranth| heading-font-weight |500| heading-underline |yes| underline-color |#ffffff| heading-padding-top |20| heading-padding-bottom |4| text-shadow-color |rgba(255, 255, 255, 0.15)| desc-font-size |16| desc-font-color |#ffffff| desc-font-familly |Amaranth| desc-font-weight |500| desc-padding-top |5| desc-padding-bottom |5| bottom-font-size |14| bottom-font-color |#ffffff| bottom-font-background |rgba(120, 120, 120, 1)| bottom-font-familly |Annie+Use+Your+Telescope| bottom-font-weight |400| bottom-hover-color |#6b6b6b| bottom-hover-background |rgba(255, 255, 255, 1)| bottom-padding-top-bottom |10| bottom-padding-left-right |15| bottom-align |margin: 0 auto ;| bottom-margin-left |15| bottom-margin-right |23| iheu-css || iheu-image-style || |';
    }
    if ($_POST['style'] == 'style6') {
        $name = sanitize_text_field($_POST['style-name']);
        $style_name = sanitize_text_field($_POST['style']);
        $css = 'iheu-item |image-ultimate-responsive-1| image-width |260| image-height |260| image-padding-top-bottom |20|image-padding-left-right |20| open-in-new-tab || background-color |rgba(125, 125, 125, 1)| inner-shadow |0| inner-shadow-color |rgba(209, 209, 209, 0.24)| box-shadow |0| box-shadow-color |rgba(49, 116, 204, 0.75)|heading-font-size |24| heading-font-color |#ffffff| heading-font-familly |Amaranth| heading-font-weight |500| heading-underline |yes| underline-color |#ffffff| heading-padding-top |20| heading-padding-bottom |4| text-shadow-color |rgba(255, 255, 255, 0.15)| desc-font-size |16| desc-font-color |#ffffff| desc-font-familly |Amaranth| desc-font-weight |500| desc-padding-top |5| desc-padding-bottom |5| bottom-font-size |14| bottom-font-color |#ffffff| bottom-font-background |rgba(120, 120, 120, 1)| bottom-font-familly |Annie+Use+Your+Telescope| bottom-font-weight |400| bottom-hover-color |#6b6b6b| bottom-hover-background |rgba(255, 255, 255, 1)| bottom-padding-top-bottom |10| bottom-padding-left-right |15| bottom-align |margin: 0 auto ;| bottom-margin-left |15| bottom-margin-right |23| iheu-css || iheu-image-style || |';
    }
    if ($_POST['style'] == 'style7') {
        $name = sanitize_text_field($_POST['style-name']);
        $style_name = sanitize_text_field($_POST['style']);
        $css = 'iheu-item |image-ultimate-responsive-1| image-width |260| image-height |260| image-padding-top-bottom |20|image-padding-left-right |20| open-in-new-tab || background-color |rgba(125, 125, 125, 1)| inner-shadow |0| inner-shadow-color |rgba(209, 209, 209, 0.24)| box-shadow |0| box-shadow-color |rgba(49, 116, 204, 0.75)|heading-font-size |24| heading-font-color |#ffffff| heading-font-familly |Amaranth| heading-font-weight |500| heading-underline |yes| underline-color |#ffffff| heading-padding-top |20| heading-padding-bottom |4| text-shadow-color |rgba(255, 255, 255, 0.15)| desc-font-size |16| desc-font-color |#ffffff| desc-font-familly |Amaranth| desc-font-weight |500| desc-padding-top |5| desc-padding-bottom |5| bottom-font-size |14| bottom-font-color |#ffffff| bottom-font-background |rgba(120, 120, 120, 1)| bottom-font-familly |Annie+Use+Your+Telescope| bottom-font-weight |400| bottom-hover-color |#6b6b6b| bottom-hover-background |rgba(255, 255, 255, 1)| bottom-padding-top-bottom |10| bottom-padding-left-right |15| bottom-align |margin: 0 auto ;| bottom-margin-left |15| bottom-margin-right |23| iheu-css || iheu-image-style || |';
    }
    if ($_POST['style'] == 'style8') {
        $name = sanitize_text_field($_POST['style-name']);
        $style_name = sanitize_text_field($_POST['style']);
        $css = 'iheu-item |image-ultimate-responsive-1| image-width |260| image-height |260| image-padding-top-bottom |20|image-padding-left-right |20| open-in-new-tab || background-color |rgba(125, 125, 125, 1)| inner-shadow |0| inner-shadow-color |rgba(209, 209, 209, 0.24)| box-shadow |0| box-shadow-color |rgba(49, 116, 204, 0.75)|heading-font-size |24| heading-font-color |#ffffff| heading-font-familly |Amaranth| heading-font-weight |500| heading-underline |yes| underline-color |#ffffff| heading-padding-top |20| heading-padding-bottom |4| text-shadow-color |rgba(255, 255, 255, 0.15)| desc-font-size |16| desc-font-color |#ffffff| desc-font-familly |Amaranth| desc-font-weight |500| desc-padding-top |5| desc-padding-bottom |5| bottom-font-size |14| bottom-font-color |#ffffff| bottom-font-background |rgba(120, 120, 120, 1)| bottom-font-familly |Annie+Use+Your+Telescope| bottom-font-weight |400| bottom-hover-color |#6b6b6b| bottom-hover-background |rgba(255, 255, 255, 1)| bottom-padding-top-bottom |10| bottom-padding-left-right |15| bottom-align |margin: 0 auto ;| bottom-margin-left |15| bottom-margin-right |23| iheu-css || iheu-image-style || |';
    }
    if ($_POST['style'] == 'style9') {
        $name = sanitize_text_field($_POST['style-name']);
        $style_name = sanitize_text_field($_POST['style']);
        $css = 'iheu-item |image-ultimate-responsive-1| image-width |260| image-height |260| image-padding-top-bottom |20|image-padding-left-right |20| open-in-new-tab || background-color |rgba(125, 125, 125, 1)| inner-shadow |0| inner-shadow-color |rgba(209, 209, 209, 0.24)| box-shadow |0| box-shadow-color |rgba(49, 116, 204, 0.75)|heading-font-size |24| heading-font-color |#ffffff| heading-font-familly |Amaranth| heading-font-weight |500| heading-underline |yes| underline-color |#ffffff| heading-padding-top |20| heading-padding-bottom |4| text-shadow-color |rgba(255, 255, 255, 0.15)| desc-font-size |16| desc-font-color |#ffffff| desc-font-familly |Amaranth| desc-font-weight |500| desc-padding-top |5| desc-padding-bottom |5| bottom-font-size |14| bottom-font-color |#ffffff| bottom-font-background |rgba(120, 120, 120, 1)| bottom-font-familly |Annie+Use+Your+Telescope| bottom-font-weight |400| bottom-hover-color |#6b6b6b| bottom-hover-background |rgba(255, 255, 255, 1)| bottom-padding-top-bottom |10| bottom-padding-left-right |15| bottom-align |margin: 0 auto ;| bottom-margin-left |15| bottom-margin-right |23| iheu-css || iheu-image-style || |';
    }
    if ($_POST['style'] == 'style10') {
        $name = sanitize_text_field($_POST['style-name']);
        $style_name = sanitize_text_field($_POST['style']);
        $css = 'iheu-item |image-ultimate-responsive-1| image-width |260| image-height |260| image-padding-top-bottom |20|image-padding-left-right |20| open-in-new-tab || background-color |rgba(125, 125, 125, 1)| inner-shadow |0| inner-shadow-color |rgba(209, 209, 209, 0.24)| box-shadow |0| box-shadow-color |rgba(49, 116, 204, 0.75)|heading-font-size |24| heading-font-color |#ffffff| heading-font-familly |Amaranth| heading-font-weight |500| heading-underline |yes| underline-color |#ffffff| heading-padding-top |20| heading-padding-bottom |4| text-shadow-color |rgba(255, 255, 255, 0.15)| desc-font-size |16| desc-font-color |#ffffff| desc-font-familly |Amaranth| desc-font-weight |500| desc-padding-top |5| desc-padding-bottom |5| bottom-font-size |14| bottom-font-color |#ffffff| bottom-font-background |rgba(120, 120, 120, 1)| bottom-font-familly |Annie+Use+Your+Telescope| bottom-font-weight |400| bottom-hover-color |#6b6b6b| bottom-hover-background |rgba(255, 255, 255, 1)| bottom-padding-top-bottom |10| bottom-padding-left-right |15| bottom-align |margin: 0 auto ;| bottom-margin-left |15| bottom-margin-right |23| iheu-css || iheu-image-style || |';
    }
    if ($_POST['style'] == 'style11') {
        $name = sanitize_text_field($_POST['style-name']);
        $style_name = sanitize_text_field($_POST['style']);
        $css = 'iheu-item |image-ultimate-responsive-1| image-width |260| image-height |260| image-padding-top-bottom |20|image-padding-left-right |20| open-in-new-tab || background-color |rgba(125, 125, 125, 1)| inner-shadow |0| inner-shadow-color |rgba(209, 209, 209, 0.24)| box-shadow |0| box-shadow-color |rgba(49, 116, 204, 0.75)|heading-font-size |24| heading-font-color |#ffffff| heading-font-familly |Amaranth| heading-font-weight |500| heading-underline |yes| underline-color |#ffffff| heading-padding-top |20| heading-padding-bottom |4| text-shadow-color |rgba(255, 255, 255, 0.15)| desc-font-size |16| desc-font-color |#ffffff| desc-font-familly |Amaranth| desc-font-weight |500| desc-padding-top |5| desc-padding-bottom |5| bottom-font-size |14| bottom-font-color |#ffffff| bottom-font-background |rgba(120, 120, 120, 1)| bottom-font-familly |Annie+Use+Your+Telescope| bottom-font-weight |400| bottom-hover-color |#6b6b6b| bottom-hover-background |rgba(255, 255, 255, 1)| bottom-padding-top-bottom |10| bottom-padding-left-right |15| bottom-align |margin: 0 auto ;| bottom-margin-left |15| bottom-margin-right |23| iheu-css || iheu-image-style || |';
    }
    if ($_POST['style'] == 'style12') {
        $name = sanitize_text_field($_POST['style-name']);
        $style_name = sanitize_text_field($_POST['style']);
        $css = 'iheu-item |image-ultimate-responsive-1| image-width |260| image-height |260| image-padding-top-bottom |20|image-padding-left-right |20| open-in-new-tab || background-color |rgba(125, 125, 125, 1)| inner-shadow |0| inner-shadow-color |rgba(209, 209, 209, 0.24)| box-shadow |0| box-shadow-color |rgba(49, 116, 204, 0.75)|heading-font-size |24| heading-font-color |#ffffff| heading-font-familly |Amaranth| heading-font-weight |500| heading-underline |yes| underline-color |#ffffff| heading-padding-top |20| heading-padding-bottom |4| text-shadow-color |rgba(255, 255, 255, 0.15)| desc-font-size |16| desc-font-color |#ffffff| desc-font-familly |Amaranth| desc-font-weight |500| desc-padding-top |5| desc-padding-bottom |5| bottom-font-size |14| bottom-font-color |#ffffff| bottom-font-background |rgba(120, 120, 120, 1)| bottom-font-familly |Annie+Use+Your+Telescope| bottom-font-weight |400| bottom-hover-color |#6b6b6b| bottom-hover-background |rgba(255, 255, 255, 1)| bottom-padding-top-bottom |10| bottom-padding-left-right |15| bottom-align |margin: 0 auto ;| bottom-margin-left |15| bottom-margin-right |23| iheu-css || iheu-image-style || |';
    }
    if ($_POST['style'] == 'style13') {
        $name = sanitize_text_field($_POST['style-name']);
        $style_name = sanitize_text_field($_POST['style']);
        $css = 'iheu-item |image-ultimate-responsive-1| image-width |260| image-height |260| image-padding-top-bottom |20|image-padding-left-right |20| open-in-new-tab || background-color |rgba(125, 125, 125, 1)| inner-shadow |0| inner-shadow-color |rgba(209, 209, 209, 0.24)| box-shadow |0| box-shadow-color |rgba(49, 116, 204, 0.75)|heading-font-size |24| heading-font-color |#ffffff| heading-font-familly |Amaranth| heading-font-weight |500| heading-underline |yes| underline-color |#ffffff| heading-padding-top |20| heading-padding-bottom |4| text-shadow-color |rgba(255, 255, 255, 0.15)| desc-font-size |16| desc-font-color |#ffffff| desc-font-familly |Amaranth| desc-font-weight |500| desc-padding-top |5| desc-padding-bottom |5| bottom-font-size |14| bottom-font-color |#ffffff| bottom-font-background |rgba(120, 120, 120, 1)| bottom-font-familly |Annie+Use+Your+Telescope| bottom-font-weight |400| bottom-hover-color |#6b6b6b| bottom-hover-background |rgba(255, 255, 255, 1)| bottom-padding-top-bottom |10| bottom-padding-left-right |15| bottom-align |margin: 0 auto ;| bottom-margin-left |15| bottom-margin-right |23| iheu-css || iheu-image-style || |';
    }
    if ($_POST['style'] == 'style14') {
        $name = sanitize_text_field($_POST['style-name']);
        $style_name = sanitize_text_field($_POST['style']);
        $css = 'iheu-item |image-ultimate-responsive-1| image-width |260| image-height |260| image-padding-top-bottom |20|image-padding-left-right |20| open-in-new-tab || background-color |rgba(125, 125, 125, 1)| inner-shadow |0| inner-shadow-color |rgba(209, 209, 209, 0.24)| box-shadow |0| box-shadow-color |rgba(49, 116, 204, 0.75)|heading-font-size |24| heading-font-color |#ffffff| heading-font-familly |Amaranth| heading-font-weight |500| heading-underline |yes| underline-color |#ffffff| heading-padding-top |20| heading-padding-bottom |4| text-shadow-color |rgba(255, 255, 255, 0.15)| desc-font-size |16| desc-font-color |#ffffff| desc-font-familly |Amaranth| desc-font-weight |500| desc-padding-top |5| desc-padding-bottom |5| bottom-font-size |14| bottom-font-color |#ffffff| bottom-font-background |rgba(120, 120, 120, 1)| bottom-font-familly |Annie+Use+Your+Telescope| bottom-font-weight |400| bottom-hover-color |#6b6b6b| bottom-hover-background |rgba(255, 255, 255, 1)| bottom-padding-top-bottom |10| bottom-padding-left-right |15| bottom-align |margin: 0 auto ;| bottom-margin-left |15| bottom-margin-right |23| iheu-css || iheu-image-style || |';
    }
    if ($_POST['style'] == 'style15') {
        $name = sanitize_text_field($_POST['style-name']);
        $style_name = sanitize_text_field($_POST['style']);
        $css = 'iheu-item |image-ultimate-responsive-1| image-width |260| image-height |260| image-padding-top-bottom |20|image-padding-left-right |20| open-in-new-tab || background-color |rgba(125, 125, 125, 1)| inner-shadow |0| inner-shadow-color |rgba(209, 209, 209, 0.24)| box-shadow |0| box-shadow-color |rgba(49, 116, 204, 0.75)|heading-font-size |24| heading-font-color |#ffffff| heading-font-familly |Amaranth| heading-font-weight |500| heading-underline |yes| underline-color |#ffffff| heading-padding-top |20| heading-padding-bottom |4| text-shadow-color |rgba(255, 255, 255, 0.15)| desc-font-size |16| desc-font-color |#ffffff| desc-font-familly |Amaranth| desc-font-weight |500| desc-padding-top |5| desc-padding-bottom |5| bottom-font-size |14| bottom-font-color |#ffffff| bottom-font-background |rgba(120, 120, 120, 1)| bottom-font-familly |Annie+Use+Your+Telescope| bottom-font-weight |400| bottom-hover-color |#6b6b6b| bottom-hover-background |rgba(255, 255, 255, 1)| bottom-padding-top-bottom |10| bottom-padding-left-right |15| bottom-align |margin: 0 auto ;| bottom-margin-left |15| bottom-margin-right |23| iheu-css || iheu-image-style || |';
    }
    global $wpdb;
    $table_name = $wpdb->prefix . 'image_hover_ultimate_style';
    $wpdb->query($wpdb->prepare("INSERT INTO {$table_name} (name, style_name, css) VALUES ( %s, %s, %s )", array($name, $style_name, $css)));
    $redirect_id = $wpdb->insert_id;
    if ($redirect_id == 0) {
        $url = admin_url("admin.php?page=image-hover-ultimate-new");
    }
    if ($redirect_id != 0) {
        $url = admin_url("admin.php?page=image-hover-ultimate-new&styleid=$redirect_id");
    }
    echo '<script type="text/javascript"> document.location.href = "' . $url . '"; </script>';
    exit;
}
?>

<div class="wrap">
    <?php iheu_promote_free();
    ?>
    <div class="iheu-admin-wrapper">
        <h1>Select Style</h1>
        <p>Select Style from our Template list</p>
        <div class="iheu-admin-new-row">
            <div class="iheu-admin-row">
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-41 iheu-editing">
                                    <div class="image-ultimate-map-41">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-41  image-ultimate-hover-circle">
                                                <div class="hover-img">
                                                    <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Title Here">
                                                </div>
                                                <div class="image-ultimate-info">
                                                    <h3>Title Here</h3>
                                                    <p>Enter your Web design encompasses many different skills</p> 
                                                </div> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-41 iheu-editing">
                                    <div class="image-ultimate-map-41">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-41">
                                                <div class="hover-img">
                                                    <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Title Here">
                                                </div>
                                                <div class="image-ultimate-info">
                                                    <h3>Title Here</h3>
                                                    <p>Enter your Web design encompasses many different skills</p>  
                                                </div> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-41 iheu-editing">
                                    <div class="image-ultimate-map-41">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-41  image-ultimate-hover-circle">
                                                <div class="hover-img">
                                                    <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Title Here">
                                                </div>
                                                <div class="image-ultimate-info">
                                                    <h3>Title Here</h3>
                                                    <p>Enter your Web design encompasses many different skills</p>
                                                </div> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 1
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <button type="button" class="btn btn-success" data-toggle="modal" data-target="#iheu-style-1-data">Select</button>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-1-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style1">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-hover-padding-44 iheu-editing image-ultimate-responsive-3">
                                    <div class="image-ultimate-map-44">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-44 image-ultimate-hover-circle">
                                                <div class="hover-img">
                                                    <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="Why do we use it?">
                                                </div>
                                                <div class="image-ultimate-info">
                                                    <h3>Why do we use it?</h3>
                                                    <p>Lorem Ipsum is simply dummy text of the printing</p>
                                                </div> 
                                            </div> 
                                        </div>
                                    </div>  

                                </div>
                                <div class="image-ultimate-hover-padding-44 iheu-editing image-ultimate-responsive-3">
                                    <div class="image-ultimate-map-44">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-44">
                                                <div class="hover-img">
                                                    <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="Why do we use it?">
                                                </div>
                                                <div class="image-ultimate-info">
                                                    <h3>Why do we use it?</h3>
                                                    <p>Lorem Ipsum is simply dummy text of the printing</p>
                                                </div> 
                                            </div> 
                                        </div>
                                    </div>  

                                </div>
                                <div class="image-ultimate-hover-padding-44 iheu-editing image-ultimate-responsive-3">
                                    <div class="image-ultimate-map-44">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-44 image-ultimate-hover-circle">
                                                <div class="hover-img">
                                                    <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="Why do we use it?">
                                                </div>
                                                <div class="image-ultimate-info">
                                                    <h3>Why do we use it?</h3>
                                                    <p>Lorem Ipsum is simply dummy text of the printing</p>
                                                </div> 
                                            </div> 
                                        </div>
                                    </div>  

                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 2
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <button type="button" class="btn btn-success" data-toggle="modal" data-target="#iheu-style-2-data">Select</button>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-2-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style2">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-45 iheu-editing">
                                    <div class="image-ultimate-map-45">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-45 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="Where can I get some?">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Where can I get some?</h3>
                                                        <p>Lorem Ipsum available, but the majority have suffered alteration</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  

                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-45 iheu-editing">
                                    <div class="image-ultimate-map-45">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-45">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="Where can I get some?">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Where can I get some?</h3>
                                                        <p>Lorem Ipsum available, but the majority have suffered alteration</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  

                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-45 iheu-editing">
                                    <div class="image-ultimate-map-45">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-45 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="Where can I get some?">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Where can I get some?</h3>
                                                        <p>Lorem Ipsum available, but the majority have suffered alteration</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 3
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <button type="button" class="btn btn-success" data-toggle="modal" data-target="#iheu-style-3-data">Select</button>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-3-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style3">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-46 iheu-editing">
                                    <div class="image-ultimate-map-46">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-46">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="Where does it come from?">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Where does it come from?</h3>
                                                        <p>Contrary to popular belief, Lorem Ipsum is not simply random text</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-46 iheu-editing">
                                    <div class="image-ultimate-map-46">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-46 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="Where does it come from?">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Where does it come from?</h3>
                                                        <p>Contrary to popular belief, Lorem Ipsum is not simply random text</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-46">
                                    <div class="image-ultimate-map-46">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-46">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="Where does it come from?">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Where does it come from?</h3>
                                                        <p>Contrary to popular belief, Lorem Ipsum is not simply random text</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 4
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <button type="button" class="btn btn-success" data-toggle="modal" data-target="#iheu-style-4-data">Select</button>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-4-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style4">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-row">
                            <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-50 iheu-editing">
                                <div class="image-ultimate-map-50">
                                    <div class="image-ultimate-map-absulate">
                                        <div class="image-ultimate-hover-50">
                                            <div class="hover-img">
                                                <img src="<?php echo plugins_url('/image/iheb-5.jpg', __FILE__); ?>" alt="Where does it come from?">
                                            </div>
                                            <div class="image-ultimate-info">
                                                <h3>Where does it come from?</h3>
                                                <p>or randomised words which don't look even slightly</p>
                                            </div> 
                                        </div> 
                                    </div>
                                </div>  
                            </div>
                            <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-50 iheu-editing">
                                <div class="image-ultimate-map-50">
                                    <div class="image-ultimate-map-absulate">
                                        <div class="image-ultimate-hover-50 image-ultimate-hover-circle">
                                            <div class="hover-img">
                                                <img src="<?php echo plugins_url('/image/iheb-5.jpg', __FILE__); ?>" alt="Where does it come from?">
                                            </div>
                                            <div class="image-ultimate-info">
                                                <h3>Where does it come from?</h3>
                                                <p>or randomised words which don't look even slightly</p>
                                            </div> 
                                        </div> 
                                    </div>
                                </div>  
                            </div>
                            <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-50 iheu-editing">
                                <div class="image-ultimate-map-50">
                                    <div class="image-ultimate-map-absulate">
                                        <div class="image-ultimate-hover-50">
                                            <div class="hover-img">
                                                <img src="<?php echo plugins_url('/image/iheb-5.jpg', __FILE__); ?>" alt="Where does it come from?">
                                            </div>
                                            <div class="image-ultimate-info">
                                                <h3>Where does it come from?</h3>
                                                <p>or randomised words which don't look even slightly</p>
                                            </div> 
                                        </div> 
                                    </div>
                                </div>  
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 5
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <button type="button" class="btn btn-success" data-toggle="modal" data-target="#iheu-style-5-data">Select</button>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-5-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style5">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-row">
                            <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-51 iheu-editing">
                                <div class="image-ultimate-map-51">
                                    <div class="image-ultimate-map-absulate">
                                        <div class="image-ultimate-hover-51">
                                            <a target="_blank" href=""><div class="hover-img">
                                                    <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Where does it come from?">
                                                </div>
                                                <div class="image-ultimate-info">
                                                    <h3>Where does it come from?</h3>
                                                    <p>uncover many web sites still in their infancy</p>
                                                </div></a> 
                                        </div> 
                                    </div>
                                </div>  
                            </div>
                            <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-51 iheu-editing">
                                <div class="image-ultimate-map-51">
                                    <div class="image-ultimate-map-absulate">
                                        <div class="image-ultimate-hover-51 image-ultimate-hover-circle">
                                            <a target="_blank" href=""><div class="hover-img">
                                                    <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Where does it come from?">
                                                </div>
                                                <div class="image-ultimate-info">
                                                    <h3>Where does it come from?</h3>
                                                    <p>uncover many web sites still in their infancy</p>
                                                </div></a> 
                                        </div> 
                                    </div>
                                </div>  
                            </div>
                            <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-51 iheu-editing">
                                <div class="image-ultimate-map-51">
                                    <div class="image-ultimate-map-absulate">
                                        <div class="image-ultimate-hover-51">
                                            <a target="_blank" href=""><div class="hover-img">
                                                    <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Where does it come from?">
                                                </div>
                                                <div class="image-ultimate-info">
                                                    <h3>Where does it come from?</h3>
                                                    <p>uncover many web sites still in their infancy</p>
                                                </div></a> 
                                        </div> 
                                    </div>
                                </div>  
                            </div>
                        </div>

                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 6
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <button type="button" class="btn btn-success" data-toggle="modal" data-target="#iheu-style-6-data">Select</button>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-6-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style6">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-52 iheu-editing">
                                    <div class="image-ultimate-map-52">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-52  image-ultimate-hover-circle">
                                                <div class="hover-img">
                                                    <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="Where does it come from?">
                                                </div>
                                                <div class="image-ultimate-info">
                                                    <h3>Where does it come from?</h3>
                                                    <p>uncover many web sites still in their infancy</p>
                                                </div> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-52 iheu-editing">
                                    <div class="image-ultimate-map-52">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-52">
                                                <div class="hover-img">
                                                    <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="Where does it come from?">
                                                </div>
                                                <div class="image-ultimate-info">
                                                    <h3>Where does it come from?</h3>
                                                    <p>uncover many web sites still in their infancy</p>
                                                </div> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-52 iheu-editing">
                                    <div class="image-ultimate-map-52">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-52  image-ultimate-hover-circle">
                                                <div class="hover-img">
                                                    <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="Where does it come from?">
                                                </div>
                                                <div class="image-ultimate-info">
                                                    <h3>Where does it come from?</h3>
                                                    <p>uncover many web sites still in their infancy</p>
                                                </div> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 7
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <button type="button" class="btn btn-success" data-toggle="modal" data-target="#iheu-style-7-data">Select</button>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-7-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style7">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-53 iheu-editing">
                                    <div class="image-ultimate-map-53">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-53 image-ultimate-hover-circle">
                                                <div class="hover-img">
                                                    <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Where can I get some?">
                                                </div>
                                                <div class="image-ultimate-info">
                                                    <h3>Where can I get some?</h3>
                                                    <p>using Lorem Ipsum is that it has a more-or-less</p>
                                                </div> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-53 iheu-editing">
                                    <div class="image-ultimate-map-53">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-53 ">
                                                <div class="hover-img">
                                                    <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Where can I get some?">
                                                </div>
                                                <div class="image-ultimate-info">
                                                    <h3>Where can I get some?</h3>
                                                    <p>using Lorem Ipsum is that it has a more-or-less</p>
                                                </div> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-53 iheu-editing">
                                    <div class="image-ultimate-map-53">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-53 image-ultimate-hover-circle">
                                                <div class="hover-img">
                                                    <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Where can I get some?">
                                                </div>
                                                <div class="image-ultimate-info">
                                                    <h3>Where can I get some?</h3>
                                                    <p>using Lorem Ipsum is that it has a more-or-less</p>
                                                </div> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 8
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <button type="button" class="btn btn-success" data-toggle="modal" data-target="#iheu-style-8-data">Select</button>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-8-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style8">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-54">
                                    <div class="image-ultimate-map-54">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-54 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="PageMaker including versions">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>PageMaker including versions</h3>
                                                        <p>Various versions have evolved over the years,</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-54">
                                    <div class="image-ultimate-map-54">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-54">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="PageMaker including versions">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>PageMaker including versions</h3>
                                                        <p>Various versions have evolved over the years,</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-54">
                                    <div class="image-ultimate-map-54">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-54 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="PageMaker including versions">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>PageMaker including versions</h3>
                                                        <p>Various versions have evolved over the years,</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 9
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <button type="button" class="btn btn-success" data-toggle="modal" data-target="#iheu-style-9-data">Select</button>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-9-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style9">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-hover-padding-43 image-ultimate-responsive-3">
                                    <div class="image-ultimate-map-43">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-43">
                                                <div class="hover-img">
                                                    <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="What is Lorem Ipsum?">
                                                </div>
                                                <div class="image-ultimate-info">
                                                    <h3>What is Lorem Ipsum?</h3>
                                                    <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                                                </div> 
                                            </div> 
                                        </div>
                                    </div>
                                </div>
                                <div class="image-ultimate-hover-padding-43 iheu-editing image-ultimate-responsive-3">
                                    <div class="image-ultimate-map-43">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-43   image-ultimate-hover-circle">
                                                <div class="hover-img">
                                                    <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="What is Lorem Ipsum?">
                                                </div>
                                                <div class="image-ultimate-info">
                                                    <h3>What is Lorem Ipsum?</h3>
                                                    <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                                                </div> 
                                            </div> 
                                        </div>
                                    </div>
                                </div>
                                <div class="image-ultimate-hover-padding-43 iheu-editing image-ultimate-responsive-3">
                                    <div class="image-ultimate-map-43">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-43">
                                                <div class="hover-img">
                                                    <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="What is Lorem Ipsum?">
                                                </div>
                                                <div class="image-ultimate-info">
                                                    <h3>What is Lorem Ipsum?</h3>
                                                    <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                                                </div> 
                                            </div> 
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 10
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <button type="button" class="btn btn-success" data-toggle="modal" data-target="#iheu-style-10-data">Select</button>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-10-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style10">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-55">
                                    <div class="image-ultimate-map-55">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-55">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="PageMaker including versions">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>PageMaker including versions</h3>
                                                        <p>Contrary to popular belief, Lorem Ipsum is not simply random text.</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-55">
                                    <div class="image-ultimate-map-55">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-55  image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="PageMaker including versions">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>PageMaker including versions</h3>
                                                        <p>Contrary to popular belief, Lorem Ipsum is not simply random text.</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-55">
                                    <div class="image-ultimate-map-55">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-55">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="PageMaker including versions">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>PageMaker including versions</h3>
                                                        <p>Contrary to popular belief, Lorem Ipsum is not simply random text.</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 11
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <button type="button" class="btn btn-success" data-toggle="modal" data-target="#iheu-style-11-data">Select</button>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-11-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style11">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-56">
                                    <div class="image-ultimate-map-56">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-56  image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="Where does it come from?">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Where does it come from?</h3>
                                                        <p>Contrary to popular belief, Lorem Ipsum is not simply random text.</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-56">
                                    <div class="image-ultimate-map-56">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-56">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="Where does it come from?">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Where does it come from?</h3>
                                                        <p>Contrary to popular belief, Lorem Ipsum is not simply random text.</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-56">
                                    <div class="image-ultimate-map-56">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-56  image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="Where does it come from?">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Where does it come from?</h3>
                                                        <p>Contrary to popular belief, Lorem Ipsum is not simply random text.</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 12
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <button type="button" class="btn btn-success" data-toggle="modal" data-target="#iheu-style-12-data">Select</button>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-12-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style12">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-57">
                                    <div class="image-ultimate-map-57">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-57">
                                                <div class="hover-img">
                                                    <img src="<?php echo plugins_url('/image/iheb-5.jpg', __FILE__); ?>" alt="Lorem Ipsum">
                                                </div>
                                                <div class="image-ultimate-info">
                                                    <h3>Lorem Ipsum</h3>
                                                    <p>Lorem Ipsum comes from sections 1.10.32</p>
                                                </div> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-57">
                                    <div class="image-ultimate-map-57">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-57  image-ultimate-hover-circle">
                                                <div class="hover-img">
                                                    <img src="<?php echo plugins_url('/image/iheb-5.jpg', __FILE__); ?>" alt="Lorem Ipsum">
                                                </div>
                                                <div class="image-ultimate-info">
                                                    <h3>Lorem Ipsum</h3>
                                                    <p>Lorem Ipsum comes from sections 1.10.32</p>
                                                </div> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-57">
                                    <div class="image-ultimate-map-57">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-57">
                                                <div class="hover-img">
                                                    <img src="<?php echo plugins_url('/image/iheb-5.jpg', __FILE__); ?>" alt="Lorem Ipsum">
                                                </div>
                                                <div class="image-ultimate-info">
                                                    <h3>Lorem Ipsum</h3>
                                                    <p>Lorem Ipsum comes from sections 1.10.32</p>
                                                </div> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 13
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <button type="button" class="btn btn-success" data-toggle="modal" data-target="#iheu-style-13-data">Select</button>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-13-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style13">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-58">
                                    <div class="image-ultimate-map-58">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-58  image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="It was popularised">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>It was popularised</h3>
                                                        <p>Lorem Ipsum has been the industry\'s standard</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-58">
                                    <div class="image-ultimate-map-58">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-58">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="It was popularised">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>It was popularised</h3>
                                                        <p>Lorem Ipsum has been the industry\'s standard</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-58">
                                    <div class="image-ultimate-map-58">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-58  image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="It was popularised">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>It was popularised</h3>
                                                        <p>Lorem Ipsum has been the industry\'s standard</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 14
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <button type="button" class="btn btn-success" data-toggle="modal" data-target="#iheu-style-14-data">Select</button>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-14-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style14">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-59 iheu-editing">

                                    <div class="image-ultimate-map-59">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-59  image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="Letraset sheets containing">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Letraset sheets containing</h3>
                                                        <p>PageMaker including versions of Lorem Ipsum</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-59 iheu-editing">

                                    <div class="image-ultimate-map-59">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-59  image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="Letraset sheets containing">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Letraset sheets containing</h3>
                                                        <p>PageMaker including versions of Lorem Ipsum</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-59 iheu-editing">

                                    <div class="image-ultimate-map-59">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-59">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="Letraset sheets containing">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Letraset sheets containing</h3>
                                                        <p>PageMaker including versions of Lorem Ipsum</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 15
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <button type="button" class="btn btn-success" data-toggle="modal" data-target="#iheu-style-15-data">Select</button>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-15-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style15">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-60 iheu-editing">
                                    <div class="image-ultimate-map-60">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-60">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="The point of using Lorem">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>The point of using Lorem</h3>
                                                        <p>Lorem Ipsum is that it has a more-or-less normal distribution</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-60 iheu-editing">
                                    <div class="image-ultimate-map-60">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-60  image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="The point of using Lorem">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>The point of using Lorem</h3>
                                                        <p>Lorem Ipsum is that it has a more-or-less normal distribution</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-60 iheu-editing">
                                    <div class="image-ultimate-map-60">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-60">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="The point of using Lorem">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>The point of using Lorem</h3>
                                                        <p>Lorem Ipsum is that it has a more-or-less normal distribution</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 16
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-16-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style16">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-61">
                                    <div class="image-ultimate-map-61">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-61  image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="Various versions have evolved">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Various versions have evolved</h3>
                                                        <p>Lorem Ipsum is that it has a more-or-less normal distribution</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-61">
                                    <div class="image-ultimate-map-61">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-61">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="Various versions have evolved">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Various versions have evolved</h3>
                                                        <p>Lorem Ipsum is that it has a more-or-less normal distribution</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-61">
                                    <div class="image-ultimate-map-61">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-61  image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="Various versions have evolved">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Various versions have evolved</h3>
                                                        <p>Lorem Ipsum is that it has a more-or-less normal distribution</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 17
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-17-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style17">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-62 iheu-editing">
                                    <div class="image-ultimate-map-62">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-62">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-5.jpg', __FILE__); ?>" alt="Various versions have evolved">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Various versions have evolved</h3>
                                                        <p>sometimes by accident, sometimes on purpose</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-62 iheu-editing">
                                    <div class="image-ultimate-map-62">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-62  image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-5.jpg', __FILE__); ?>" alt="Various versions have evolved">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Various versions have evolved</h3>
                                                        <p>sometimes by accident, sometimes on purpose</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-62 iheu-editing">
                                    <div class="image-ultimate-map-62">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-62">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-5.jpg', __FILE__); ?>" alt="Various versions have evolved">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Various versions have evolved</h3>
                                                        <p>sometimes by accident, sometimes on purpose</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>

                            </div>

                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 18
                        </div>
                         <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-18-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style18">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div> <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-63 iheu-editing">
                                    <div class="image-ultimate-map-63">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-63  image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Many desktop publishing packages">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Many desktop publishing packages</h3>
                                                        <p>sometimes by accident, sometimes on purpose</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-63 iheu-editing">
                                    <div class="image-ultimate-map-63">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-63">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Many desktop publishing packages">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Many desktop publishing packages</h3>
                                                        <p>sometimes by accident, sometimes on purpose</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-63 iheu-editing">
                                    <div class="image-ultimate-map-63">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-63  image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Many desktop publishing packages">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Many desktop publishing packages</h3>
                                                        <p>sometimes by accident, sometimes on purpose</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 19
                        </div>
                         <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-19-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style19">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-64 iheu-editing">
                                    <div class="image-ultimate-map-64">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-64">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="Where does it come">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Where does it come</h3>
                                                        <p>Contrary to popular belief, Lorem Ipsum</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-64 iheu-editing">
                                    <div class="image-ultimate-map-64">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-64  image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="Where does it come">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Where does it come</h3>
                                                        <p>Contrary to popular belief, Lorem Ipsum</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-64 iheu-editing">
                                    <div class="image-ultimate-map-64">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-64">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="Where does it come">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Where does it come</h3>
                                                        <p>Contrary to popular belief, Lorem Ipsum</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 20
                        </div>
                         <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-20-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style20">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-65 iheu-editing">
                                    <div class="image-ultimate-map-65">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-65">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="Latin literature from 45 BC">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Latin literature from 45 BC</h3>
                                                        <p>Richard McClintock, a Latin professor at Hampden</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  

                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-65 iheu-editing">
                                    <div class="image-ultimate-map-65">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-65  image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="Latin literature from 45 BC">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Latin literature from 45 BC</h3>
                                                        <p>Richard McClintock, a Latin professor at Hampden</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-65 iheu-editing">
                                    <div class="image-ultimate-map-65">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-65">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="Latin literature from 45 BC">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Latin literature from 45 BC</h3>
                                                        <p>Richard McClintock, a Latin professor at Hampden</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  

                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 21
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>

                </div>
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-66 iheu-editing">

                                    <div class="image-ultimate-map-66">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-66  image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="Lorem Ipsum">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Lorem Ipsum</h3>
                                                        <p>Lorem Ipsum comes from sections</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-66 iheu-editing">

                                    <div class="image-ultimate-map-66">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-66">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="Lorem Ipsum">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Lorem Ipsum</h3>
                                                        <p>Lorem Ipsum comes from sections</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-66 iheu-editing">

                                    <div class="image-ultimate-map-66">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-66  image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="Lorem Ipsum">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Lorem Ipsum</h3>
                                                        <p>Lorem Ipsum comes from sections</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 22
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>

                </div>
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-67 iheu-editing">
                                    <div class="image-ultimate-map-67">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-67">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-5.jpg', __FILE__); ?>" alt="The point of using Lorem">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>The point of using Lorem</h3>
                                                        <p>Many desktop publishing packages and</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-67 iheu-editing">
                                    <div class="image-ultimate-map-67">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-67  image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-5.jpg', __FILE__); ?>" alt="The point of using Lorem">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>The point of using Lorem</h3>
                                                        <p>Many desktop publishing packages and</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-67 iheu-editing">
                                    <div class="image-ultimate-map-67">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-67">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-5.jpg', __FILE__); ?>" alt="The point of using Lorem">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>The point of using Lorem</h3>
                                                        <p>Many desktop publishing packages and</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 23
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>

                </div>
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-75 iheu-editing">

                                    <div class="image-ultimate-map-75">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-75">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Hampden-Sydney College">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Hampden-Sydney College</h3>
                                                        <p>There are many variations of passages of Lorem Ipsum</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-75 iheu-editing">

                                    <div class="image-ultimate-map-75">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-75  image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Hampden-Sydney College">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Hampden-Sydney College</h3>
                                                        <p>There are many variations of passages of Lorem Ipsum</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-75 iheu-editing">

                                    <div class="image-ultimate-map-75">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-75">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Hampden-Sydney College">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Hampden-Sydney College</h3>
                                                        <p>There are many variations of passages of Lorem Ipsum</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 24
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>

                </div>
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-69 iheu-editing">
                                    <div class="image-ultimate-map-69">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-69  ">
                                                <a target="_blank" href="">
                                                    <div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="Hampden-Sydney College">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Hampden-Sydney College</h3>
                                                        <p>Various versions have evolved over the years</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-69 iheu-editing">
                                    <div class="image-ultimate-map-69">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-69  image-ultimate-hover-circle">
                                                <a target="_blank" href="">
                                                    <div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="Hampden-Sydney College">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Hampden-Sydney College</h3>
                                                        <p>Various versions have evolved over the years</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-69 iheu-editing">
                                    <div class="image-ultimate-map-69">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-69">
                                                <a target="_blank" href="">
                                                    <div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="Hampden-Sydney College">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Hampden-Sydney College</h3>
                                                        <p>Various versions have evolved over the years</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 25
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>

                </div>
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-70 iheu-editing">
                                    <div class="image-ultimate-map-70">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-70 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="Where can I get some">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Where can I get some</h3>
                                                        <p>There are many variations of passages of Lorem Ipsum</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-70 iheu-editing">
                                    <div class="image-ultimate-map-70">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-70">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="Where can I get some">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Where can I get some</h3>
                                                        <p>There are many variations of passages of Lorem Ipsum</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-70 iheu-editing">
                                    <div class="image-ultimate-map-70">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-70 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="Where can I get some">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Where can I get some</h3>
                                                        <p>There are many variations of passages of Lorem Ipsum</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 26
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>

                </div>
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-71 iheu-editing">

                                    <div class="image-ultimate-map-71">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-71">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="Lorem ipsum dolor">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Lorem ipsum dolor</h3>
                                                        <p>Cras non velit nec ligula mattis tincidunt</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-71 iheu-editing">

                                    <div class="image-ultimate-map-71">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-71 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="Lorem ipsum dolor">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Lorem ipsum dolor</h3>
                                                        <p>Cras non velit nec ligula mattis tincidunt</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>

                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-71 iheu-editing">

                                    <div class="image-ultimate-map-71">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-71">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="Lorem ipsum dolor">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Lorem ipsum dolor</h3>
                                                        <p>Cras non velit nec ligula mattis tincidunt</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>


                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 27
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>

                </div>
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-row">
                            <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-72 iheu-editing">
                                <div class="image-ultimate-map-72">
                                    <div class="image-ultimate-map-absulate">
                                        <div class="image-ultimate-hover-72">
                                            <div class="hover-img">
                                                <img src="<?php echo plugins_url('/image/iheb-5.jpg', __FILE__); ?>" alt="Mauris tristique odio">
                                            </div>
                                            <div class="image-ultimate-info">
                                                <h3>Mauris tristique odio</h3>
                                                <p>Mauris tristique odio volutpat dui mollis mattis</p>
                                            </div> 
                                        </div> 
                                    </div>
                                </div>  
                            </div>
                            <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-72 iheu-editing">
                                <div class="image-ultimate-map-72">
                                    <div class="image-ultimate-map-absulate">
                                        <div class="image-ultimate-hover-72 image-ultimate-hover-circle">
                                            <div class="hover-img">
                                                <img src="<?php echo plugins_url('/image/iheb-5.jpg', __FILE__); ?>" alt="Mauris tristique odio">
                                            </div>
                                            <div class="image-ultimate-info">
                                                <h3>Mauris tristique odio</h3>
                                                <p>Mauris tristique odio volutpat dui mollis mattis</p>
                                            </div> 
                                        </div> 
                                    </div>
                                </div>  
                            </div>
                            <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-72 iheu-editing">
                                <div class="image-ultimate-map-72">
                                    <div class="image-ultimate-map-absulate">
                                        <div class="image-ultimate-hover-72">
                                            <div class="hover-img">
                                                <img src="<?php echo plugins_url('/image/iheb-5.jpg', __FILE__); ?>" alt="Mauris tristique odio">
                                            </div>
                                            <div class="image-ultimate-info">
                                                <h3>Mauris tristique odio</h3>
                                                <p>Mauris tristique odio volutpat dui mollis mattis</p>
                                            </div> 
                                        </div> 
                                    </div>
                                </div>  
                            </div>

                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 28
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>

                </div>
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-73 iheu-editing">
                                    <div class="image-ultimate-map-73">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-73">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Curabitur vitae lectus">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Curabitur vitae lectus</h3>
                                                        <p>Sed lobortis tincidunt risus</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-73 iheu-editing">
                                    <div class="image-ultimate-map-73">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-73 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Curabitur vitae lectus">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Curabitur vitae lectus</h3>
                                                        <p>Sed lobortis tincidunt risus</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-73 iheu-editing">
                                    <div class="image-ultimate-map-73">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-73">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Curabitur vitae lectus">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Curabitur vitae lectus</h3>
                                                        <p>Sed lobortis tincidunt risus</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 29
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>

                </div> <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-74 iheu-editing">
                                    <div class="image-ultimate-map-74">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-74 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="Curabitur hendrerit luctus">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Curabitur hendrerit luctus</h3>
                                                        <p>Proin enim sem, egestas vel interdum eu</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-74 iheu-editing">
                                    <div class="image-ultimate-map-74">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-74">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="Curabitur hendrerit luctus">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Curabitur hendrerit luctus</h3>
                                                        <p>Proin enim sem, egestas vel interdum eu</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-74 iheu-editing">
                                    <div class="image-ultimate-map-74">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-74 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="Curabitur hendrerit luctus">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Curabitur hendrerit luctus</h3>
                                                        <p>Proin enim sem, egestas vel interdum eu</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 30
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>

                </div> <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-76 iheu-editing">
                                    <div class="image-ultimate-map-76">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-76">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="Lorem Ipsum available">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Lorem Ipsum available</h3>
                                                        <p>Various versions have evolved over the years</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-76 iheu-editing">
                                    <div class="image-ultimate-map-76">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-76 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="Lorem Ipsum available">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Lorem Ipsum available</h3>
                                                        <p>Various versions have evolved over the years</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-76 iheu-editing">
                                    <div class="image-ultimate-map-76">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-76">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="Lorem Ipsum available">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Lorem Ipsum available</h3>
                                                        <p>Various versions have evolved over the years</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 31
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>

                </div> <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-77 iheu-editing">

                                    <div class="image-ultimate-map-77">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-77 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="If you are going">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>If you are going</h3>
                                                        <p>All the Lorem Ipsum generators</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-77 iheu-editing">

                                    <div class="image-ultimate-map-77">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-77">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="If you are going">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>If you are going</h3>
                                                        <p>All the Lorem Ipsum generators</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-77 iheu-editing">

                                    <div class="image-ultimate-map-77">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-77 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="If you are going">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>If you are going</h3>
                                                        <p>All the Lorem Ipsum generators</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 32
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>

                </div> <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-78 iheu-editing">

                                    <div class="image-ultimate-map-78">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-78">
                                                <div class="hover-img">
                                                    <img src="<?php echo plugins_url('/image/iheb-5.jpg', __FILE__); ?>" alt="Contrary to popular">
                                                </div>
                                                <div class="image-ultimate-info">
                                                    <h3>Contrary to popular</h3>
                                                    <p>Lorem Ipsum comes from sections 1.10.32</p>
                                                </div> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-78 iheu-editing">

                                    <div class="image-ultimate-map-78">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-78 image-ultimate-hover-circle">
                                                <div class="hover-img">
                                                    <img src="<?php echo plugins_url('/image/iheb-5.jpg', __FILE__); ?>" alt="Contrary to popular">
                                                </div>
                                                <div class="image-ultimate-info">
                                                    <h3>Contrary to popular</h3>
                                                    <p>Lorem Ipsum comes from sections 1.10.32</p>
                                                </div> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-78 iheu-editing">

                                    <div class="image-ultimate-map-78">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-78">
                                                <div class="hover-img">
                                                    <img src="<?php echo plugins_url('/image/iheb-5.jpg', __FILE__); ?>" alt="Contrary to popular">
                                                </div>
                                                <div class="image-ultimate-info">
                                                    <h3>Contrary to popular</h3>
                                                    <p>Lorem Ipsum comes from sections 1.10.32</p>
                                                </div> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 33
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>

                </div> <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-79 iheu-editing">

                                    <div class="image-ultimate-map-79">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-79">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Sections 1.10.32">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Sections 1.10.32</h3>
                                                        <p>The standard chunk of Lorem Ipsum</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-79 iheu-editing">

                                    <div class="image-ultimate-map-79">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-79 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Sections 1.10.32">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Sections 1.10.32</h3>
                                                        <p>The standard chunk of Lorem Ipsum</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-79 iheu-editing">

                                    <div class="image-ultimate-map-79">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-79">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Sections 1.10.32">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Sections 1.10.32</h3>
                                                        <p>The standard chunk of Lorem Ipsum</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 34
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>

                </div> <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-80 iheu-editing">

                                    <div class="image-ultimate-map-80">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-80 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="Finibus Bonorum">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Finibus Bonorum</h3>
                                                        <p>Cicero are also reproduced in their exact</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-80 iheu-editing">

                                    <div class="image-ultimate-map-80">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-80">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="Finibus Bonorum">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Finibus Bonorum</h3>
                                                        <p>Cicero are also reproduced in their exact</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-80 iheu-editing">

                                    <div class="image-ultimate-map-80">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-80 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="Finibus Bonorum">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Finibus Bonorum</h3>
                                                        <p>Cicero are also reproduced in their exact</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 35
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>

                </div> <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-81 iheu-editing">

                                    <div class="image-ultimate-map-81">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-81 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="The Extremes of Good">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>The Extremes of Good</h3>
                                                        <p>The first line of Lorem Ipsum</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-81 iheu-editing">

                                    <div class="image-ultimate-map-81">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-81">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="The Extremes of Good">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>The Extremes of Good</h3>
                                                        <p>The first line of Lorem Ipsum</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-81 iheu-editing">

                                    <div class="image-ultimate-map-81">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-81 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="The Extremes of Good">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>The Extremes of Good</h3>
                                                        <p>The first line of Lorem Ipsum</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 36
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>

                </div> <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-82 iheu-editing">

                                    <div class="image-ultimate-map-82">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-82">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="It uses a dictionary of">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>It uses a dictionary of</h3>
                                                        <p>Lorem Ipsum is therefore always free from</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-82 iheu-editing">

                                    <div class="image-ultimate-map-82">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-82 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="It uses a dictionary of">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>It uses a dictionary of</h3>
                                                        <p>Lorem Ipsum is therefore always free from</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-82 iheu-editing">

                                    <div class="image-ultimate-map-82">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-82">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="It uses a dictionary of">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>It uses a dictionary of</h3>
                                                        <p>Lorem Ipsum is therefore always free from</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 37
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>

                </div> <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-83 iheu-editing">
                                    <div class="image-ultimate-map-83">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-83">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-5.jpg', __FILE__); ?>" alt="Lorem Ipsum is">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Lorem Ipsum is</h3>
                                                        <p>Lorem Ipsum comes from sections 1.10.32</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-83 iheu-editing">
                                    <div class="image-ultimate-map-83">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-83 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-5.jpg', __FILE__); ?>" alt="Lorem Ipsum is">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Lorem Ipsum is</h3>
                                                        <p>Lorem Ipsum comes from sections 1.10.32</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-83 iheu-editing">
                                    <div class="image-ultimate-map-83">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-83">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-5.jpg', __FILE__); ?>" alt="Lorem Ipsum is">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Lorem Ipsum is</h3>
                                                        <p>Lorem Ipsum comes from sections 1.10.32</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 38
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>

                </div> <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-84 iheu-editing">
                                    <div class="image-ultimate-map-84">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-84 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Lorem Ipsum used">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Lorem Ipsum used</h3>
                                                        <p>Cicero are also reproduced in their exact</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-84 iheu-editing">
                                    <div class="image-ultimate-map-84">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-84">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Lorem Ipsum used">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Lorem Ipsum used</h3>
                                                        <p>Cicero are also reproduced in their exact</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-84 iheu-editing">
                                    <div class="image-ultimate-map-84">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-84 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Lorem Ipsum used">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Lorem Ipsum used</h3>
                                                        <p>Cicero are also reproduced in their exact</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 39
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>

                </div> <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-85 iheu-editing">
                                    <div class="image-ultimate-map-85">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-85">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="Finibus Bonorum">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Finibus Bonorum</h3>
                                                        <p>Cicero are also reproduced in their exact</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-85 iheu-editing">
                                    <div class="image-ultimate-map-85">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-85 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="Finibus Bonorum">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Finibus Bonorum</h3>
                                                        <p>Cicero are also reproduced in their exact</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-85 iheu-editing">
                                    <div class="image-ultimate-map-85">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-85">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="Finibus Bonorum">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Finibus Bonorum</h3>
                                                        <p>Cicero are also reproduced in their exact</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 40
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>

                </div> <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-86 iheu-editing">

                                    <div class="image-ultimate-map-86">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-86 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="More measured">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>More measured</h3>
                                                        <p>Play gave us the time to set up men</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-86 iheu-editing">

                                    <div class="image-ultimate-map-86">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-86">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="More measured">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>More measured</h3>
                                                        <p>Play gave us the time to set up men</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-86 iheu-editing">

                                    <div class="image-ultimate-map-86">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-86 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="More measured">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>More measured</h3>
                                                        <p>Play gave us the time to set up men</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 41
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>

                </div> <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-87 iheu-editing">
                                    <div class="image-ultimate-map-87">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-87">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="Shortcode for template">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Shortcode for template</h3>
                                                        <p>Copy &amp; paste this code into a template</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-87 iheu-editing">
                                    <div class="image-ultimate-map-87">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-87 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="Shortcode for template">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Shortcode for template</h3>
                                                        <p>Copy &amp; paste this code into a template</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-87 iheu-editing">
                                    <div class="image-ultimate-map-87">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-87">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="Shortcode for template">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Shortcode for template</h3>
                                                        <p>Copy &amp; paste this code into a template</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 42
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>

                </div> <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-88 iheu-editing">
                                    <div class="image-ultimate-map-88">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-88 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-5.jpg', __FILE__); ?>" alt="Shortcode for posts">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Shortcode for posts</h3>
                                                        <p>Copy &amp; paste the shortcode directly</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  

                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-88 iheu-editing">
                                    <div class="image-ultimate-map-88">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-88">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-5.jpg', __FILE__); ?>" alt="Shortcode for posts">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Shortcode for posts</h3>
                                                        <p>Copy &amp; paste the shortcode directly</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  

                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-88 iheu-editing">
                                    <div class="image-ultimate-map-88">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-88 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-5.jpg', __FILE__); ?>" alt="Shortcode for posts">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Shortcode for posts</h3>
                                                        <p>Copy &amp; paste the shortcode directly</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 43
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-43-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style43">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div> <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-89 iheu-editing">
                                    <div class="image-ultimate-map-89">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-89 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Image Hover Effects">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Image Hover Effects</h3>
                                                        <p>Include the slideshow within your theme</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-89 iheu-editing">
                                    <div class="image-ultimate-map-89">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-89">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Image Hover Effects">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Image Hover Effects</h3>
                                                        <p>Include the slideshow within your theme</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-89 iheu-editing">
                                    <div class="image-ultimate-map-89">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-89 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Image Hover Effects">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Image Hover Effects</h3>
                                                        <p>Include the slideshow within your theme</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 44
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-44-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style44">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div> <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-90 iheu-editing">
                                    <div class="image-ultimate-map-90">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-90">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="Internet connection">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Internet connection</h3>
                                                        <p>Checking the network cables, modem</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  

                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-90 iheu-editing">
                                    <div class="image-ultimate-map-90">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-90 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="Internet connection">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Internet connection</h3>
                                                        <p>Checking the network cables, modem</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  

                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-90 iheu-editing">
                                    <div class="image-ultimate-map-90">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-90">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="Internet connection">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Internet connection</h3>
                                                        <p>Checking the network cables, modem</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  

                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 45
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-45-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style45">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div> <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-91 iheu-editing">
                                    <div class="image-ultimate-map-91">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-91">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="Reconnecting">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Reconnecting</h3>
                                                        <p>There is no Internet connection</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-91 iheu-editing">
                                    <div class="image-ultimate-map-91">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-91 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="Reconnecting">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Reconnecting</h3>
                                                        <p>There is no Internet connection</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-91 iheu-editing">
                                    <div class="image-ultimate-map-91">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-91">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="Reconnecting">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Reconnecting</h3>
                                                        <p>There is no Internet connection</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 46
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-46-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style46">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div> <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-92 iheu-editing">
                                    <div class="image-ultimate-map-92">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-92 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="You have need">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>You have need</h3>
                                                        <p>You think your job is tough</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-92 iheu-editing">
                                    <div class="image-ultimate-map-92">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-92">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="You have need">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>You have need</h3>
                                                        <p>You think your job is tough</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-92 iheu-editing">
                                    <div class="image-ultimate-map-92">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-92 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="You have need">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>You have need</h3>
                                                        <p>You think your job is tough</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 47
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-47-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style47">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div> <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-93 iheu-editing">
                                    <div class="image-ultimate-map-93">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-93">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-5.jpg', __FILE__); ?>" alt="Open In New Tab">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Open In New Tab</h3>
                                                        <p>Add or Modify Your Image Title</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-93 iheu-editing">
                                    <div class="image-ultimate-map-93">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-93 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-5.jpg', __FILE__); ?>" alt="Open In New Tab">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Open In New Tab</h3>
                                                        <p>Add or Modify Your Image Title</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-93 iheu-editing">
                                    <div class="image-ultimate-map-93">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-93">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-5.jpg', __FILE__); ?>" alt="Open In New Tab">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Open In New Tab</h3>
                                                        <p>Add or Modify Your Image Title</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 48
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-48-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style48">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div> <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-94 iheu-editing">
                                    <div class="image-ultimate-map-94">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-94 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Plugins around">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Plugins around</h3>
                                                        <p>Join 260,000 happy customers</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-94 iheu-editing">
                                    <div class="image-ultimate-map-94">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-94">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Plugins around">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Plugins around</h3>
                                                        <p>Join 260,000 happy customers</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-94 iheu-editing">
                                    <div class="image-ultimate-map-94">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-94 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Plugins around">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Plugins around</h3>
                                                        <p>Join 260,000 happy customers</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 49
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-49-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style49">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div> <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-95 iheu-editing">
                                    <div class="image-ultimate-map-95">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-95">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="Too Perfect">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Too Perfect</h3>
                                                        <p>Match award last night</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-95 iheu-editing">
                                    <div class="image-ultimate-map-95">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-95 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="Too Perfect">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Too Perfect</h3>
                                                        <p>Match award last night</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-95 iheu-editing">
                                    <div class="image-ultimate-map-95">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-95">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="Too Perfect">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Too Perfect</h3>
                                                        <p>Match award last night</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 50
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-50-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style50">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div> <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-96 iheu-editing">
                                    <div class="image-ultimate-map-96">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-96">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="Akismet Settings">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Akismet Settings</h3>
                                                        <p>Protected even while you sleep</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-96 iheu-editing">
                                    <div class="image-ultimate-map-96">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-96 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="Akismet Settings">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Akismet Settings</h3>
                                                        <p>Protected even while you sleep</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-96 iheu-editing">
                                    <div class="image-ultimate-map-96">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-96">
                                                <a target="_blank" href="">
                                                    <div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="Akismet Settings">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Akismet Settings</h3>
                                                        <p>Protected even while you sleep</p>
                                                    </div>
                                                </a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 51
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-51-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style51">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div> 
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-97 iheu-editing">
                                    <div class="image-ultimate-map-97">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-97">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="Proin sit amet">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Proin sit amet</h3>
                                                        <p>Praesent quis placerat ligula</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-97 iheu-editing">
                                    <div class="image-ultimate-map-97">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-97 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="Proin sit amet">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Proin sit amet</h3>
                                                        <p>Praesent quis placerat ligula</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-97 iheu-editing">
                                    <div class="image-ultimate-map-97">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-97">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="Proin sit amet">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Proin sit amet</h3>
                                                        <p>Praesent quis placerat ligula</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 52
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-52-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style52">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div> <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-98 iheu-editing">
                                    <div class="image-ultimate-map-98">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-98 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="Sed nisi est">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Sed nisi est</h3>
                                                        <p>Morbi quis vehicula leo, ac venenatis justo</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-98 iheu-editing">
                                    <div class="image-ultimate-map-98">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-98">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="Sed nisi est">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Sed nisi est</h3>
                                                        <p>Morbi quis vehicula leo, ac venenatis justo</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-98 iheu-editing">
                                    <div class="image-ultimate-map-98">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-98 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="Sed nisi est">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Sed nisi est</h3>
                                                        <p>Morbi quis vehicula leo, ac venenatis justo</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 53
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-53-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style53">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div> 
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-99 iheu-editing">
                                    <div class="image-ultimate-map-99">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-99">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="Nulla nulla ante">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Nulla nulla ante</h3>
                                                        <p>Nullam vitae gravida erat, rhoncus</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-99 iheu-editing">
                                    <div class="image-ultimate-map-99">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-99 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="Nulla nulla ante">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Nulla nulla ante</h3>
                                                        <p>Nullam vitae gravida erat, rhoncus</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-99 iheu-editing">
                                    <div class="image-ultimate-map-99">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-99">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="Nulla nulla ante">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Nulla nulla ante</h3>
                                                        <p>Nullam vitae gravida erat, rhoncus</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 54
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-54-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style54">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div> 
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-100 iheu-editing">
                                    <div class="image-ultimate-map-100">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-100 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-5.jpg', __FILE__); ?>" alt="Faucibus Magna">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Faucibus Magna</h3>
                                                        <p>Ut a risus sed risus condimentum ullamcorper</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-100 iheu-editing">
                                    <div class="image-ultimate-map-100">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-100">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-5.jpg', __FILE__); ?>" alt="Faucibus Magna">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Faucibus Magna</h3>
                                                        <p>Ut a risus sed risus condimentum ullamcorper</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-100 iheu-editing">
                                    <div class="image-ultimate-map-100">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-100 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-5.jpg', __FILE__); ?>" alt="Faucibus Magna">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Faucibus Magna</h3>
                                                        <p>Ut a risus sed risus condimentum ullamcorper</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 55
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-55-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style55">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-101 iheu-editing">

                                    <div class="image-ultimate-map-101">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-101 ">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Vestibulum non">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Vestibulum non</h3>
                                                        <p>Ut a risus sed risus condimentum ullamcorper</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-101 iheu-editing">

                                    <div class="image-ultimate-map-101">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-101 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Vestibulum non">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Vestibulum non</h3>
                                                        <p>Ut a risus sed risus condimentum ullamcorper</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-101 iheu-editing">

                                    <div class="image-ultimate-map-101">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-101">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Vestibulum non">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Vestibulum non</h3>
                                                        <p>Ut a risus sed risus condimentum ullamcorper</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 56
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-56-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style56">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-103 iheu-editing">
                                    <div class="image-ultimate-map-103">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-103 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="Sed ut sapien">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Sed ut sapien</h3>
                                                        <p>Maecenas condimentum convallis fermentum</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-103 iheu-editing">
                                    <div class="image-ultimate-map-103">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-103">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="Sed ut sapien">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Sed ut sapien</h3>
                                                        <p>Maecenas condimentum convallis fermentum</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-103 iheu-editing">
                                    <div class="image-ultimate-map-103">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-103 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-2.jpg', __FILE__); ?>" alt="Sed ut sapien">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Sed ut sapien</h3>
                                                        <p>Maecenas condimentum convallis fermentum</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 57
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-57-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style57">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-104 iheu-editing">
                                    <div class="image-ultimate-map-104">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-104">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="Sed ut sapien eu">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Sed ut sapien eu</h3>
                                                        <p>estibulum non lobortis ligula.</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-104 iheu-editing">
                                    <div class="image-ultimate-map-104">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-104 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="Sed ut sapien eu">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Sed ut sapien eu</h3>
                                                        <p>estibulum non lobortis ligula.</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-104 iheu-editing">
                                    <div class="image-ultimate-map-104">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-104">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-3.jpg', __FILE__); ?>" alt="Sed ut sapien eu">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Sed ut sapien eu</h3>
                                                        <p>estibulum non lobortis ligula.</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div>  
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 58
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-58-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style58">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-105 iheu-editing">

                                    <div class="image-ultimate-map-105">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-105">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="Maecenas condimentum">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Maecenas condimentum</h3>
                                                        <p>Morbi sit amet hendrerit urna, vel</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-105 iheu-editing">

                                    <div class="image-ultimate-map-105">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-105 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="Maecenas condimentum">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Maecenas condimentum</h3>
                                                        <p>Morbi sit amet hendrerit urna, vel</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-105 iheu-editing">
                                    <div class="image-ultimate-map-105">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-105">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-4.jpg', __FILE__); ?>" alt="Maecenas condimentum">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>Maecenas condimentum</h3>
                                                        <p>Morbi sit amet hendrerit urna, vel</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 59
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <em> Pro Only</em>
                        </div>
                    </div>
                    <div class="modal fade" id="iheu-style-59-data" >
                        <form method="post">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Style Settings</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group row form-group-sm">
                                            <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                            <div class="col-sm-6 nopadding">
                                                <input class="form-control" type="text" value=""  name="style-name">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="style" value="style59">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-106 iheu-editing">
                                    <div class="image-ultimate-map-106">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-106">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-5.jpg', __FILE__); ?>" alt="In elementum ligula">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>In elementum ligula</h3>
                                                        <p>Quisque eget sapien ultricies ante sagittis</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-106 iheu-editing">
                                    <div class="image-ultimate-map-106">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-106 image-ultimate-hover-circle">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-5.jpg', __FILE__); ?>" alt="In elementum ligula">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>In elementum ligula</h3>
                                                        <p>Quisque eget sapien ultricies ante sagittis</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                                <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-106 iheu-editing">
                                    <div class="image-ultimate-map-106">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover-106">
                                                <a target="_blank" href=""><div class="hover-img">
                                                        <img src="<?php echo plugins_url('/image/iheb-5.jpg', __FILE__); ?>" alt="In elementum ligula">
                                                    </div>
                                                    <div class="image-ultimate-info">
                                                        <h3>In elementum ligula</h3>
                                                        <p>Quisque eget sapien ultricies ante sagittis</p>
                                                    </div></a> 
                                            </div> 
                                        </div>
                                    </div> 
                                </div>
                            </div>
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom">
                            <div class="iheb-admin-style-select-panel-bottom-left">
                                Style 60
                            </div>
                            <div class="iheb-admin-style-select-panel-bottom-right">
                                <em> Pro Only</em>
                            </div>
                        </div>
                        <div class="modal fade" id="iheu-style-60-data" >
                            <form method="post">
                                <div class="modal-dialog modal-sm">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            <h4 class="modal-title">Style Settings</h4>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-group row form-group-sm">
                                                <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                                <div class="col-sm-6 nopadding">
                                                    <input class="form-control" type="text" value=""  name="style-name">
                                                </div>
                                            </div>

                                        </div>
                                        <div class="modal-footer">
                                            <input type="hidden" name="style" value="style60">
                                            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                            <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel">
                        <div class="iheb-admin-style-select-panel-upper">
                            <div class="image-ultimate-container"> 
                                <div class="image-ultimate-row">
                                    <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-107 iheu-editing">
                                        <div class="image-ultimate-map-107">
                                            <div class="image-ultimate-map-absulate">
                                                <div class="image-ultimate-hover-107 image-ultimate-hover-circle">
                                                    <a target="_blank" href=""><div class="hover-img">
                                                            <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Mauris eget diam">
                                                        </div>
                                                        <div class="image-ultimate-info">
                                                            <h3>Mauris eget diam</h3>
                                                            <p>Nulla pulvinar turpis vel interdum ullamcorper</p>
                                                        </div></a> 
                                                </div> 
                                            </div>
                                        </div> 
                                    </div>
                                    <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-107 iheu-editing">
                                        <div class="image-ultimate-map-107">
                                            <div class="image-ultimate-map-absulate">
                                                <div class="image-ultimate-hover-107">
                                                    <a target="_blank" href=""><div class="hover-img">
                                                            <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Mauris eget diam">
                                                        </div>
                                                        <div class="image-ultimate-info">
                                                            <h3>Mauris eget diam</h3>
                                                            <p>Nulla pulvinar turpis vel interdum ullamcorper</p>
                                                        </div></a> 
                                                </div> 
                                            </div>
                                        </div> 
                                    </div>
                                    <div class="image-ultimate-responsive-3 image-ultimate-hover-padding-107 iheu-editing">
                                        <div class="image-ultimate-map-107">
                                            <div class="image-ultimate-map-absulate">
                                                <div class="image-ultimate-hover-107 image-ultimate-hover-circle">
                                                    <a target="_blank" href=""><div class="hover-img">
                                                            <img src="<?php echo plugins_url('/image/iheb-1.jpg', __FILE__); ?>" alt="Mauris eget diam">
                                                        </div>
                                                        <div class="image-ultimate-info">
                                                            <h3>Mauris eget diam</h3>
                                                            <p>Nulla pulvinar turpis vel interdum ullamcorper</p>
                                                        </div></a> 
                                                </div> 
                                            </div>
                                        </div> 
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom">
                            <div class="iheb-admin-style-select-panel-bottom-left">
                                Style 61
                            </div>
                            <div class="iheb-admin-style-select-panel-bottom-right">
                                <em> Pro Only</em>
                            </div>
                        </div>
                        <div class="modal fade" id="iheu-style-61-data" >
                            <form method="post">
                                <div class="modal-dialog modal-sm">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            <h4 class="modal-title">Style Settings</h4>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-group row form-group-sm">
                                                <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                                <div class="col-sm-6 nopadding">
                                                    <input class="form-control" type="text" value=""  name="style-name">
                                                </div>
                                            </div>

                                        </div>
                                        <div class="modal-footer">
                                            <input type="hidden" name="style" value="style61">
                                            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                            <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel">
                        <div class="iheb-admin-style-select-panel-upper">

                        </div>
                        <div class="iheb-admin-style-select-panel-bottom">
                            <div class="iheb-admin-style-select-panel-bottom-left">
                                Style 62
                            </div>
                            <div class="iheb-admin-style-select-panel-bottom-right">
                                <em> Pro Only</em>
                            </div>
                        </div>
                        <div class="modal fade" id="iheu-style-62-data" >
                            <form method="post">
                                <div class="modal-dialog modal-sm">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            <h4 class="modal-title">Style Settings</h4>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-group row form-group-sm">
                                                <label for="style-name" class="col-sm-6 col-form-label"  data-toggle="tooltip" class="tooltipLink" data-original-title="Give Your Template Name">Name</label>
                                                <div class="col-sm-6 nopadding">
                                                    <input class="form-control" type="text" value=""  name="style-name">
                                                </div>
                                            </div>

                                        </div>
                                        <div class="modal-footer">
                                            <input type="hidden" name="style" value="style62">
                                            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                            <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div> 
    </div>
    <script type="text/javascript">
        jQuery(document).ready(function () {
            jQuery('[data-toggle="tooltip"]').tooltip();
        });
    </script>
</div>
<style>.image-ultimate-hover-padding-41{padding: 15px 20px;}.image-ultimate-map-41{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-41:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-41{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-41 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-41 .hover-img, image-ultimate-hover-41 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-41 .hover-img:before, .image-ultimate-hover-41 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-41 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-41 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-41 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-41 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-41 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-41 a:hover .hover-img, .image-ultimate-hover-41:hover .hover-img{opacity: 0; visibility: hidden;}.image-ultimate-hover-41 a:hover .image-ultimate-info, .image-ultimate-hover-41:hover .image-ultimate-info{visibility: visible; opacity: 1;}.image-ultimate-hover-41 .hover-img{-webkit-transition: all 0.5s ease; -moz-transition: all 0.5s ease; -o-transition: all 0.5s ease; -ms-transition: all 0.5s ease; transition: all 0.5s ease;}.image-ultimate-hover-41 a:hover .hover-img, .image-ultimate-hover-41:hover .hover-img{-webkit-transform: rotate(-20deg); -moz-transform: rotate(-20deg); -o-transform: rotate(-20deg); -ms-transform: rotate(-20deg); transform: rotate(-20deg);}</style><style>.image-ultimate-hover-padding-43{padding: 15px 20px;}.image-ultimate-map-43{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-43:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-43{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-43 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-43 .hover-img, image-ultimate-hover-43 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-43 .hover-img:before, .image-ultimate-hover-43 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-43 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-43 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-43 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-43 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-43 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-43 a:hover .hover-img, .image-ultimate-hover-43:hover .hover-img{opacity: 0; visibility: hidden;}.image-ultimate-hover-43 a:hover .image-ultimate-info, .image-ultimate-hover-43:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s}.image-ultimate-hover-43 .hover-img{-webkit-transition: all 0.5s ease; -moz-transition: all 0.5s ease; -o-transition: all 0.5s ease; -ms-transition: all 0.5s ease; transition: all 0.5s ease; opacity: 1; transform: translateY(0%) translateX(0%) scale(1);}.image-ultimate-hover-43 a:hover .hover-img, .image-ultimate-hover-43:hover .hover-img{top: 50%; left: 50%; background: transparent; opacity: 0; transform: translateY(-50%) translateX(-50%) scale(0.25);}</style><style>.image-ultimate-hover-padding-44{padding: 15px 20px;}.image-ultimate-map-44{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-44:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-44{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-44 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-44 .hover-img, image-ultimate-hover-44 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-44 .hover-img:before, .image-ultimate-hover-44 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-44 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-44 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-44 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-44 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-44 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-44 a:hover .hover-img, .image-ultimate-hover-44:hover .hover-img{opacity: 0; visibility: hidden;}.image-ultimate-hover-44 a:hover .image-ultimate-info, .image-ultimate-hover-44:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s}.image-ultimate-hover-44 .hover-img{-webkit-transition: all 0.5s ease; -moz-transition: all 0.5s ease; -o-transition: all 0.5s ease; -ms-transition: all 0.5s ease; transition: all 0.5s ease;}.image-ultimate-hover-44 a:hover .hover-img, .image-ultimate-hover-44:hover .hover-img{opacity: 0; content:''; position: absolute; top: 0%; left: 0%; width: 0%; height: 10%; background: rgba(255,255,255,0.3); border-radius: 5px; transition: all 2s ease;}</style><style>.image-ultimate-hover-padding-45{padding: 15px 20px;}.image-ultimate-map-45{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-45:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-45{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-45 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-45 .hover-img, image-ultimate-hover-45 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-45 .hover-img:before, .image-ultimate-hover-45 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-45 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-45 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-45 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-45 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-45 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-45 a:hover .hover-img, .image-ultimate-hover-45:hover .hover-img{opacity: 0;
    visibility: hidden;}.image-ultimate-hover-45 a:hover .image-ultimate-info, .image-ultimate-hover-45:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s}.image-ultimate-hover-45 .hover-img{-webkit-transition:all 0.5s ease; -moz-transition:all 0.5s ease; -o-transition:all 0.5s ease; -ms-transition:all 0.5s ease; transition:all 0.5s ease;}.image-ultimate-hover-45 a:hover .hover-img, .image-ultimate-hover-45:hover .hover-img{-webkit-transform:rotate(360deg); -moz-transform:rotate(360deg); -o-transform:rotate(360deg); -ms-transform:rotate(360deg); transform:rotate(360deg);}</style><style>.image-ultimate-hover-padding-46{padding: 15px 20px;}.image-ultimate-map-46{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-46:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-46{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-46 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-46 .hover-img, image-ultimate-hover-46 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-46 .hover-img:before, .image-ultimate-hover-46 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-46 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-46 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-46 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-46 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-46 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-46 a:hover .hover-img, .image-ultimate-hover-46:hover .hover-img{opacity: 1; z-index: 2;}.image-ultimate-hover-46 a:hover .image-ultimate-info, .image-ultimate-hover-46:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s}.image-ultimate-hover-46 .hover-img{-webkit-transition: all 0.5s ease; -moz-transition: all 0.5s ease; -o-transition: all 0.5s ease; -ms-transition: all 0.5s ease; transition: all 0.5s ease; -webkit-transform-origin: 50% 0; -moz-transform-origin: 50% 0; -ms-transform-origin: 50% 0; -o-transform-origin: 50% 0; transform-origin: 50% 0;}.image-ultimate-hover-46 a:hover .hover-img, .image-ultimate-hover-46:hover .hover-img{-webkit-transform: rotate3d(1, 0, 0, 180deg); -moz-transform: rotate3d(1, 0, 0, 180deg); -ms-transform: rotate3d(1, 0, 0, 180deg); -o-transform: rotate3d(1, 0, 0, 180deg); transform: rotate3d(1, 0, 0, 180deg);}</style><style>.image-ultimate-hover-padding-50{padding: 15px 20px;}.image-ultimate-map-50{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-50:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-50{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-50 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-50 .hover-img, image-ultimate-hover-50 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-50 .hover-img:before, .image-ultimate-hover-50 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-50 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-50 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-50 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-50 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-50 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-50 a:hover .hover-img, .image-ultimate-hover-50:hover .hover-img{opacity: 1; z-index: 2;}.image-ultimate-hover-50 a:hover .image-ultimate-info, .image-ultimate-hover-50:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s}.image-ultimate-hover-50 .hover-img{-webkit-transition: all 0.5s ease; -moz-transition: all 0.5s ease; -o-transition: all 0.5s ease; -ms-transition: all 0.5s ease; transition: all 0.5s ease; -webkit-transform-origin: 50% 100%; -moz-transform-origin: 50% 100%; -ms-transform-origin: 50% 100%; -o-transform-origin: 50% 100%; transform-origin: 50% 100%;}.image-ultimate-hover-50 a:hover .hover-img, .image-ultimate-hover-50:hover .hover-img{-webkit-transform: rotate3d(1, 0, 0, -180deg); -moz-transform: rotate3d(1, 0, 0, -180deg); -ms-transform: rotate3d(1, 0, 0, -180deg); -o-transform: rotate3d(1, 0, 0, -180deg); transform: rotate3d(1, 0, 0, -180deg);}</style><style>.image-ultimate-hover-padding-51{padding: 15px 20px;}.image-ultimate-map-51{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-51:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-51{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-51 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-51 .hover-img, image-ultimate-hover-51 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-51 .hover-img:before, .image-ultimate-hover-51 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-51 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-51 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-51 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-51 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-51 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-51 a:hover .hover-img, .image-ultimate-hover-51:hover .hover-img{opacity: 1; z-index: 2;}.image-ultimate-hover-51 a:hover .image-ultimate-info, .image-ultimate-hover-51:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s}.image-ultimate-hover-51 .hover-img{-webkit-transition: all 0.5s ease; -moz-transition: all 0.5s ease; -o-transition: all 0.5s ease; -ms-transition: all 0.5s ease; transition: all 0.5s ease; -webkit-transform-origin: 100% 50%; -moz-transform-origin: 100% 50%; -ms-transform-origin: 100% 50%; -o-transform-origin: 100% 50%; transform-origin: 100% 50%;}.image-ultimate-hover-51 a:hover .hover-img, .image-ultimate-hover-51:hover .hover-img{-webkit-transform: rotate3d(0, 1, 0, 180deg); -moz-transform: rotate3d(0, 1, 0, 180deg); -ms-transform: rotate3d(0, 1, 0, 180deg); -o-transform: rotate3d(0, 1, 0, 180deg); transform: rotate3d(0, 1, 0, 180deg);}</style><style>.image-ultimate-hover-padding-52{padding: 15px 20px;}.image-ultimate-map-52{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-52:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-52{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-52 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-52 .hover-img, image-ultimate-hover-52 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-52 .hover-img:before, .image-ultimate-hover-52 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-52 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-52 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-52 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-52 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-52 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-52 a:hover .hover-img, .image-ultimate-hover-52:hover .hover-img{opacity: 1; z-index: 2;}.image-ultimate-hover-52 a:hover .image-ultimate-info, .image-ultimate-hover-52:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s}.image-ultimate-hover-52 .hover-img{-webkit-transition: all 0.5s ease; -moz-transition: all 0.5s ease; -o-transition: all 0.5s ease; -ms-transition: all 0.5s ease; transition: all 0.5s ease; -webkit-transform-origin: 0% 50%; -moz-transform-origin: 0% 50%; -ms-transform-origin: 0% 50%; -o-transform-origin: 0% 50%; transform-origin: 0% 50%;}.image-ultimate-hover-52 a:hover .hover-img, .image-ultimate-hover-52:hover .hover-img{-webkit-transform: rotate3d(0, 1, 0, -180deg); -moz-transform: rotate3d(0, 1, 0, -180deg); -ms-transform: rotate3d(0, 1, 0, -180deg); -o-transform: rotate3d(0, 1, 0, -180deg); transform: rotate3d(0, 1, 0, -180deg);}</style><style>.image-ultimate-hover-padding-53{padding: 15px 20px;}.image-ultimate-map-53{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-53:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-53{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-53 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-53 .hover-img, image-ultimate-hover-53 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-53 .hover-img:before, .image-ultimate-hover-53 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-53 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-53 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: Artifika; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-53 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: Allerta+Stencil;}.image-ultimate-hover-53 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: Anonymous+Pro; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-53 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-53 a:hover .hover-img, .image-ultimate-hover-53:hover .hover-img{opacity: 0; visibility: hidden;}.image-ultimate-hover-53 a:hover .image-ultimate-info, .image-ultimate-hover-53:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s}.image-ultimate-hover-53 .hover-img{margin-top: 0px; -webkit-transition: margin 1s ease; -moz-transition: margin 1s ease; -o-transition: margin 1s ease; -ms-transition: margin 1s ease; transition: margin 1s ease;}.image-ultimate-hover-53 a:hover .hover-img, .image-ultimate-hover-53:hover .hover-img{margin-top: -25%;}</style><style>.image-ultimate-hover-padding-54{padding: 15px 20px;}.image-ultimate-map-54{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-54:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-54{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-54 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-54 .hover-img, image-ultimate-hover-54 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-54 .hover-img:before, .image-ultimate-hover-54 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-54 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-54 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-54 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-54 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-54 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-54 a:hover .hover-img, .image-ultimate-hover-54:hover .hover-img{opacity: 0; visibility: hidden;}.image-ultimate-hover-54 a:hover .image-ultimate-info, .image-ultimate-hover-54:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s}.image-ultimate-hover-54 .hover-img{-webkit-transition: all 0.5s ease; -moz-transition: all 0.5s ease; -o-transition: all 0.5s ease; -ms-transition: all 0.5s ease; transition: all 0.5s ease;}.image-ultimate-hover-54 a:hover .hover-img, .image-ultimate-hover-54:hover .hover-img{}</style><style>.image-ultimate-hover-padding-55{padding: 15px 20px;}.image-ultimate-map-55{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-55:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-55{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-55 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-55 .hover-img, image-ultimate-hover-55 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-55 .hover-img:before, .image-ultimate-hover-55 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-55 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(8, 135, 19, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-55 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-55 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-55 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-55 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-55 a:hover .hover-img, .image-ultimate-hover-55:hover .hover-img{opacity: 0; visibility: hidden;}.image-ultimate-hover-55 a:hover .image-ultimate-info, .image-ultimate-hover-55:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s}.image-ultimate-hover-55 .hover-img{-webkit-transition: all 0.5s ease; -moz-transition: all 0.5s ease; -o-transition: all 0.5s ease; -ms-transition: all 0.5s ease; transition: all 0.5s ease;}.image-ultimate-hover-55 a:hover .hover-img, .image-ultimate-hover-55:hover .hover-img{position: absolute; top: 50%; left: 50%; margin: -30% 0 0 -30%; animation: rotation ease-in-out 2s infinite;}@keyframes rotation{0%{transform: rotate(0deg);}20%{transform: rotate(360deg);}100%{transform: rotate(360deg);}}</style><style>.image-ultimate-hover-padding-56{padding: 15px 20px;}.image-ultimate-map-56{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-56:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-56{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-56 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-56 .hover-img, image-ultimate-hover-56 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-56 .hover-img:before, .image-ultimate-hover-56 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-56 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-56 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-56 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-56 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-56 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-56 a:hover .hover-img, .image-ultimate-hover-56:hover .hover-img{opacity: 0; visibility: hidden;}.image-ultimate-hover-56 a:hover .image-ultimate-info, .image-ultimate-hover-56:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s}.image-ultimate-hover-56 .hover-img{-webkit-transform: scale(1) translateX(0); -moz-transform: scale(1) translateX(0); -ms-transform: scale(1) translateX(0); -o-transform: scale(1) translateX(0); transform: scale(1) translateX(0);}.image-ultimate-hover-56 a:hover .hover-img, .image-ultimate-hover-56:hover .hover-img{-webkit-transform: scale(0.5) translateX(100%); -moz-transform: scale(0.5) translateX(100%); -ms-transform: scale(0.5) translateX(100%); -o-transform: scale(0.5) translateX(100%); transform: scale(0.5) translateX(100%);}</style><style>.image-ultimate-hover-padding-57{padding: 15px 20px;}.image-ultimate-map-57{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-57:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-57{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-57 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-57 .hover-img, image-ultimate-hover-57 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-57 .hover-img:before, .image-ultimate-hover-57 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-57 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-57 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-57 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-57 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-57 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-57 a:hover .hover-img, .image-ultimate-hover-57:hover .hover-img{opacity: 0; visibility: hidden;}.image-ultimate-hover-57 a:hover .image-ultimate-info, .image-ultimate-hover-57:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s}.image-ultimate-hover-57 .hover-img{-webkit-transition: all 0.5s ease; -moz-transition: all 0.5s ease; -o-transition: all 0.5s ease; -ms-transition: all 0.5s ease; transition: all 0.5s ease; -webkit-transform: scale(1) translateX(0); -moz-transform: scale(1) translateX(0); -ms-transform: scale(1) translateX(0); -o-transform: scale(1) translateX(0); transform: scale(1) translateX(0);}.image-ultimate-hover-57 a:hover .hover-img, .image-ultimate-hover-57:hover .hover-img{-webkit-transform: rotate(-20deg); -moz-transform: rotate(-20deg); -o-transform: rotate(-20deg); -ms-transform: rotate(-20deg); transform: rotate(-20deg); -webkit-transform: scale(0.5) translateX(-100%); -moz-transform: scale(0.5) translateX(-100%); -ms-transform: scale(0.5) translateX(-100%); -o-transform: scale(0.5) translateX(-100%); transform: scale(0.5) translateX(-100%);}</style><style>.image-ultimate-hover-padding-58{padding: 15px 20px;}.image-ultimate-map-58{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-58:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-58{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-58 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-58 .hover-img, image-ultimate-hover-58 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-58 .hover-img:before, .image-ultimate-hover-58 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-58 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-58 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-58 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-58 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-58 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-58 a:hover .hover-img, .image-ultimate-hover-58:hover .hover-img{opacity: 0; visibility: hidden;}.image-ultimate-hover-58 a:hover .image-ultimate-info, .image-ultimate-hover-58:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s}.image-ultimate-hover-58 .hover-img{-webkit-transition: all 0.5s ease; -moz-transition: all 0.5s ease; -o-transition: all 0.5s ease; -ms-transition: all 0.5s ease; transition: all 0.5s ease; -webkit-transform: scale(1) translateY(0); -moz-transform: scale(1) translateY(0); -ms-transform: scale(1) translateY(0); -o-transform: scale(1) translateY(0); transform: scale(1) translateY(0);}.image-ultimate-hover-58 a:hover .hover-img, .image-ultimate-hover-58:hover .hover-img{-webkit-transform: scale(0.5) translateY(100%); -moz-transform: scale(0.5) translateY(100%); -ms-transform: scale(0.5) translateY(100%); -o-transform: scale(0.5) translateY(100%); transform: scale(0.5) translateY(100%);}</style><style>.image-ultimate-hover-padding-59{padding: 15px 20px;}.image-ultimate-map-59{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-59:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-59{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-59 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-59 .hover-img, image-ultimate-hover-59 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-59 .hover-img:before, .image-ultimate-hover-59 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-59 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-59 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-59 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-59 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-59 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-59 a:hover .hover-img, .image-ultimate-hover-59:hover .hover-img{opacity: 0; visibility: hidden;}.image-ultimate-hover-59 a:hover .image-ultimate-info, .image-ultimate-hover-59:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s}.image-ultimate-hover-59 .hover-img{-webkit-transition: all 0.5s ease; -moz-transition: all 0.5s ease; -o-transition: all 0.5s ease; -ms-transition: all 0.5s ease; transition: all 0.5s ease; -webkit-transform: scale(1) translateY(0); -moz-transform: scale(1) translateY(0); -ms-transform: scale(1) translateY(0); -o-transform: scale(1) translateY(0); transform: scale(1) translateY(0);}.image-ultimate-hover-59 a:hover .hover-img, .image-ultimate-hover-59:hover .hover-img{-webkit-transform: scale(0.5) translateY(-100%); -moz-transform: scale(0.5) translateY(-100%); -ms-transform: scale(0.5) translateY(-100%); -o-transform: scale(0.5) translateY(-100%); transform: scale(0.5) translateY(-100%);}</style><style>.image-ultimate-hover-padding-60{padding: 15px 20px;}.image-ultimate-map-60{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-60:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-60{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-60 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-60 .hover-img, image-ultimate-hover-60 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-60 .hover-img:before, .image-ultimate-hover-60 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-60 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-60 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-60 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-60 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-60 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-60 a:hover .hover-img, .image-ultimate-hover-60:hover .hover-img{opacity: 0; visibility: hidden;}.image-ultimate-hover-60 a:hover .image-ultimate-info, .image-ultimate-hover-60:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s}.image-ultimate-hover-60 .hover-img{-webkit-transition: all 0.5s ease; -moz-transition: all 0.5s ease; -o-transition: all 0.5s ease; -ms-transition: all 0.5s ease; transition: all 0.5s ease; overflow: hidden; position: relative; top: 0; left: 0;}.image-ultimate-hover-60 a:hover .hover-img, .image-ultimate-hover-60:hover .hover-img{transform: scale(1.2); opacity: 1;}</style><style>.image-ultimate-hover-padding-61{padding: 15px 20px;}.image-ultimate-map-61{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-61:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-61{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-61 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-61 .hover-img, image-ultimate-hover-61 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-61 .hover-img:before, .image-ultimate-hover-61 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-61 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-61 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-61 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-61 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-61 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-61 a:hover .hover-img, .image-ultimate-hover-61:hover .hover-img{opacity: 0; visibility: hidden;}.image-ultimate-hover-61 a .image-ultimate-info, .image-ultimate-hover-61.image-ultimate-info{-webkit-transform: rotateY(180deg); -moz-transform: rotateY(180deg); -ms-transform: rotateY(180deg); -o-transform: rotateY(180deg); transform: rotateY(180deg); -webkit-transform-origin: 0% 50%; -moz-transform-origin: 0% 50%; -ms-transform-origin: 0% 50%; -o-transform-origin: 0% 50%; transform-origin: 0% 50%;}.image-ultimate-hover-61 a:hover .image-ultimate-info, .image-ultimate-hover-61:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s; -webkit-transform: rotateY(0); -moz-transform: rotateY(0); -ms-transform: rotateY(0); -o-transform: rotateY(0); transform: rotateY(0);}.image-ultimate-hover-61 .hover-img, .image-ultimate-hover-61 a .hover-img{-webkit-transform: rotateY(0); -moz-transform: rotateY(0); -ms-transform: rotateY(0); -o-transform: rotateY(0); transform: rotateY(0); -webkit-transform-origin: 100% 50%; -moz-transform-origin: 100% 50%; -ms-transform-origin: 100% 50%; -o-transform-origin: 100% 50%; transform-origin: 100% 50%;}.image-ultimate-hover-61 a:hover .hover-img, .image-ultimate-hover-61:hover .hover-img{-moz-transform: rotateY(-180deg); -ms-transform: rotateY(-180deg); -o-transform: rotateY(-180deg); transform: rotateY(-180deg); -webkit-transform: rotateY(-180deg); -moz-transform: rotateY(-180deg); -ms-transform: rotateY(-180deg); -o-transform: rotateY(-180deg); transform: rotateY(-180deg);}</style><style>.image-ultimate-hover-padding-62{padding: 15px 20px;}.image-ultimate-map-62{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-62:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-62{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-62 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-62 .hover-img, image-ultimate-hover-62 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-62 .hover-img:before, .image-ultimate-hover-62 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-62 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-62 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-62 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-62 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-62 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-62 a:hover .hover-img, .image-ultimate-hover-62:hover .hover-img{opacity: 0; visibility: hidden;}.image-ultimate-hover-62 a .image-ultimate-info, .image-ultimate-hover-62.image-ultimate-info{-webkit-transform: rotateY(-180deg); -moz-transform: rotateY(-180deg); -ms-transform: rotateY(-180deg); -o-transform: rotateY(-180deg); transform: rotateY(-180deg); -webkit-transform-origin: 100% 50%; -moz-transform-origin: 100% 50%; -ms-transform-origin: 100% 50%; -o-transform-origin: 100% 50%; transform-origin: 100% 50%;}.image-ultimate-hover-62 a:hover .image-ultimate-info, .image-ultimate-hover-62:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s; -webkit-transform: rotateY(0); -moz-transform: rotateY(0); -ms-transform: rotateY(0); -o-transform: rotateY(0); transform: rotateY(0);}.image-ultimate-hover-62 .hover-img, .image-ultimate-hover-62 a .hover-img{-webkit-transform: rotateY(0); -moz-transform: rotateY(0); -ms-transform: rotateY(0); -o-transform: rotateY(0); transform: rotateY(0); -webkit-transform-origin: 0% 50%; -moz-transform-origin: 0% 50%; -ms-transform-origin: 0% 50%; -o-transform-origin: 0% 50%; transform-origin: 0% 50%;}.image-ultimate-hover-62 a:hover .hover-img, .image-ultimate-hover-62:hover .hover-img{-webkit-transform: rotateY(180deg); -moz-transform: rotateY(180deg); -ms-transform: rotateY(180deg); -o-transform: rotateY(180deg); transform: rotateY(180deg);}</style><style>.image-ultimate-hover-padding-63{padding: 15px 20px;}.image-ultimate-map-63{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-63:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-63{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-63 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-63 .hover-img, image-ultimate-hover-63 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-63 .hover-img:before, .image-ultimate-hover-63 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-63 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-63 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-63 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-63 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-63 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-63 a:hover .hover-img, .image-ultimate-hover-63:hover .hover-img{opacity: 0; visibility: hidden;}.image-ultimate-hover-63 a .image-ultimate-info, .image-ultimate-hover-63.image-ultimate-info{-webkit-transform: rotateX(-180deg); -moz-transform: rotateX(-180deg); -ms-transform: rotateX(-180deg); -o-transform: rotateX(-180deg); transform: rotateX(-180deg); -webkit-transform-origin: 50% 0; -moz-transform-origin: 50% 0; -ms-transform-origin: 50% 0; -o-transform-origin: 50% 0; transform-origin: 50% 0;}.image-ultimate-hover-63 a:hover .image-ultimate-info, .image-ultimate-hover-63:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s; -webkit-transform: rotateX(0); -moz-transform: rotateX(0); -ms-transform: rotateX(0); -o-transform: rotateX(0); transform: rotateX(0);}.image-ultimate-hover-63 .hover-img, .image-ultimate-hover-63 a .hover-img{-webkit-transform: rotateX(0); -moz-transform: rotateX(0); -ms-transform: rotateX(0); -o-transform: rotateX(0); transform: rotateX(0); -webkit-transform-origin: 50% 100%; -moz-transform-origin: 50% 100%; -ms-transform-origin: 50% 100%; -o-transform-origin: 50% 100%; transform-origin: 50% 100%;}.image-ultimate-hover-63 a:hover .hover-img, .image-ultimate-hover-63:hover .hover-img{-webkit-transform: rotateX(180deg); -moz-transform: rotateX(180deg); -ms-transform: rotateX(180deg); -o-transform: rotateX(180deg); transform: rotateX(180deg);}</style><style>.image-ultimate-hover-padding-64{padding: 15px 20px;}.image-ultimate-map-64{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-64:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-64{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-64 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-64 .hover-img, image-ultimate-hover-64 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-64 .hover-img:before, .image-ultimate-hover-64 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-64 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-64 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-64 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-64 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-64 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-64 a:hover .hover-img, .image-ultimate-hover-64:hover .hover-img{opacity: 0; visibility: hidden;}.image-ultimate-hover-64 a .image-ultimate-info, .image-ultimate-hover-64.image-ultimate-info{-webkit-transform: rotateX(180deg); -moz-transform: rotateX(180deg); -ms-transform: rotateX(180deg); -o-transform: rotateX(180deg); transform: rotateX(180deg); -webkit-transform-origin: 50% 100%; -moz-transform-origin: 50% 100%; -ms-transform-origin: 50% 100%; -o-transform-origin: 50% 100%; transform-origin: 50% 100%;}.image-ultimate-hover-64 a:hover .image-ultimate-info, .image-ultimate-hover-64:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s; -webkit-transform: rotateX(0); -moz-transform: rotateX(0); -ms-transform: rotateX(0); -o-transform: rotateX(0); transform: rotateX(0);}.image-ultimate-hover-64 .hover-img, .image-ultimate-hover-64 a .hover-img{-webkit-transform: rotateX(0); -moz-transform: rotateX(0); -ms-transform: rotateX(0); -o-transform: rotateX(0); transform: rotateX(0); -webkit-transform-origin: 50% 0; -moz-transform-origin: 50% 0; -ms-transform-origin: 50% 0; -o-transform-origin: 50% 0; transform-origin: 50% 0;}.image-ultimate-hover-64 a:hover .hover-img, .image-ultimate-hover-64:hover .hover-img{-webkit-transform: rotateX(-180deg); -moz-transform: rotateX(-180deg); -ms-transform: rotateX(-180deg); -o-transform: rotateX(-180deg); transform: rotateX(-180deg);}</style><style>.image-ultimate-hover-padding-65{padding: 15px 20px;}.image-ultimate-map-65{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-65:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-65{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-65 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-65 .hover-img, image-ultimate-hover-65 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-65 .hover-img:before, .image-ultimate-hover-65 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-65 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-65 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-65 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-65 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-65 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-65 a:hover .hover-img, .image-ultimate-hover-65:hover .hover-img{opacity: 0; visibility: hidden;}.image-ultimate-hover-65 a:hover .image-ultimate-info, .image-ultimate-hover-65:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s}.image-ultimate-hover-65 .hover-img{-webkit-transition: all 1s ease; -moz-transition: all 1s ease; -o-transition: all 1s ease; -ms-transition: all 1s ease; transition: all 1s ease;}.image-ultimate-hover-65 a:hover .hover-img, .image-ultimate-hover-65:hover .hover-img{transform: scale(0);}</style><style>.image-ultimate-hover-padding-66{padding: 15px 20px;}.image-ultimate-map-66{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-66:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-66{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-66 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-66 .hover-img, image-ultimate-hover-66 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-66 .hover-img:before, .image-ultimate-hover-66 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-66 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-66 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-66 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-66 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-66 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-66 a:hover .hover-img, .image-ultimate-hover-66:hover .hover-img{opacity: 0; visibility: hidden;}.image-ultimate-hover-66 .hover-img, .image-ultimate-hover-66 a .hover-img{-webkit-transform: translateZ(0) rotateY(0); -moz-transform: translateZ(0) rotateY(0); -ms-transform: translateZ(0) rotateY(0); -o-transform: translateZ(0) rotateY(0); transform: translateZ(0) rotateY(0);}.image-ultimate-hover-66 a .image-ultimate-info, .image-ultimate-hover-66.image-ultimate-info{-webkit-transform: translateZ(-1000px) rotateY(-180deg); -moz-transform: translateZ(-1000px) rotateY(-180deg); -ms-transform: translateZ(-1000px) rotateY(-180deg); -o-transform: translateZ(-1000px) rotateY(-180deg); transform: translateZ(-1000px) rotateY(-180deg);}.image-ultimate-hover-66 a:hover .hover-img, .image-ultimate-hover-66:hover .hover-img{-webkit-transform: translateZ(-1000px) rotateY(180deg); -moz-transform: translateZ(-1000px) rotateY(180deg); -ms-transform: translateZ(-1000px) rotateY(180deg); -o-transform: translateZ(-1000px) rotateY(180deg); transform: translateZ(-1000px) rotateY(180deg);}.image-ultimate-hover-66 a:hover .image-ultimate-info, .image-ultimate-hover-66:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s; -webkit-transform: translateZ(0) rotateY(0); -moz-transform: translateZ(0) rotateY(0); -ms-transform: translateZ(0) rotateY(0); -o-transform: translateZ(0) rotateY(0); transform: translateZ(0) rotateY(0);}</style><style>.image-ultimate-hover-padding-67{padding: 15px 20px;}.image-ultimate-map-67{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-67:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-67{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-67 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-67 .hover-img, image-ultimate-hover-67 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-67 .hover-img:before, .image-ultimate-hover-67 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-67 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-67 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-67 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-67 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-67 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-67 a:hover .hover-img, .image-ultimate-hover-67:hover .hover-img{opacity: 0; visibility: hidden; -webkit-transform: scale(0.5) rotate(90deg); -moz-transform: scale(0.5) rotate(90deg); -ms-transform: scale(0.5) rotate(90deg); -o-transform: scale(0.5) rotate(90deg); transform: scale(0.5) rotate(90deg); transition:1s;}.image-ultimate-hover-67 a .image-ultimate-info, .image-ultimate-hover-67.image-ultimate-info{opacity: 0; -webkit-transform: scale(0.5) rotate(-90deg); -moz-transform: scale(0.5) rotate(-90deg); -ms-transform: scale(0.5) rotate(-90deg); -o-transform: scale(0.5) rotate(-90deg); transform: scale(0.5) rotate(-90deg); -webkit-transition: all 0.35s ease-in-out 0.3s; -moz-transition: all 0.35s ease-in-out 0.3s; transition: all 0.35s ease-in-out 0.3s; transition:1s;}.image-ultimate-hover-67 a:hover .image-ultimate-info, .image-ultimate-hover-67:hover .image-ultimate-info{opacity: 1; transition:1s; visibility: visible; -webkit-transform: scale(1) rotate(0); -moz-transform: scale(1) rotate(0); -ms-transform: scale(1) rotate(0); -o-transform: scale(1) rotate(0); transform: scale(1) rotate(0);}</style><style>.image-ultimate-hover-padding-75{padding: 15px 20px;}.image-ultimate-map-75{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-75:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-75{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-75 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-75 .hover-img, image-ultimate-hover-75 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-75 .hover-img:before, .image-ultimate-hover-75 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-75 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-75 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-75 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-75 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-75 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-75 a:hover .hover-img, .image-ultimate-hover-75:hover .hover-img{opacity: 0; visibility: hidden;}.image-ultimate-hover-75 .hover-img, .image-ultimate-hover-75 a .hover-img{-webkit-transform: rotateY(0); -moz-transform: rotateY(0); -ms-transform: rotateY(0); -o-transform: rotateY(0); transform: rotateY(0); -webkit-transform-origin: 100% 50%; -moz-transform-origin: 100% 50%; -ms-transform-origin: 100% 50%; -o-transform-origin: 100% 50%; transform-origin: 100% 50%;}.image-ultimate-hover-75 a .image-ultimate-info, .image-ultimate-hover-75.image-ultimate-info{-webkit-transition: all 0.35s ease-in-out 0.3s; -moz-transition: all 0.35s ease-in-out 0.3s; -o-transition: all 0.35s ease-in-out 0.3s; -ms-transition: all 0.35s ease-in-out 0.3s; transition: all 0.35s ease-in-out 0.3s; -webkit-transform: rotateY(360deg); -moz-transform: rotateY(360deg); -ms-transform: rotateY(360deg); -o-transform: rotateY(360deg); transform: rotateY(360deg); -webkit-transform-origin: 0% 50%; -moz-transform-origin: 0% 50%; -ms-transform-origin: 0% 50%; -o-transform-origin: 0% 50%; transform-origin: 0% 50%;}.image-ultimate-hover-75 a:hover .hover-img, .image-ultimate-hover-75:hover .hover-img{-webkit-transform: rotateY(-360deg); -moz-transform: rotateY(-360deg); -ms-transform: rotateY(-360deg); -o-transform: rotateY(-360deg); transform: rotateY(-360deg);}.image-ultimate-hover-75 a:hover .image-ultimate-info, .image-ultimate-hover-75:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:1s; -webkit-transform: rotateY(0); -moz-transform: rotateY(0); -ms-transform: rotateY(0); -o-transform: rotateY(0); transform: rotateY(0);}</style><style>.image-ultimate-hover-padding-69{padding: 15px 20px;}.image-ultimate-map-69{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-69:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-69{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-69 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-69 .hover-img, image-ultimate-hover-69 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-69 .hover-img:before, .image-ultimate-hover-69 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-69 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-69 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-69 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-69 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-69 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-69 a:hover .hover-img, .image-ultimate-hover-69:hover .hover-img{opacity: 0; visibility: hidden;}.image-ultimate-hover-69 .hover-img, .image-ultimate-hover-69 a .hover-img{-webkit-transform: rotateY(0); -moz-transform: rotateY(0); -ms-transform: rotateY(0); -o-transform: rotateY(0); transform: rotateY(0); -webkit-transform-origin: 0% 50%; -moz-transform-origin: 0% 50%; -ms-transform-origin: 0% 50%; -o-transform-origin: 0% 50%; transform-origin: 0% 50%;}.image-ultimate-hover-69 a .image-ultimate-info, .image-ultimate-hover-69.image-ultimate-info{-webkit-transition: all 0.35s ease-in-out 0.3s; -moz-transition: all 0.35s ease-in-out 0.3s; -o-transition: all 0.35s ease-in-out 0.3s; -ms-transition: all 0.35s ease-in-out 0.3s; transition: all 0.35s ease-in-out 0.3s; -webkit-transform: rotateY(-360deg); -moz-transform: rotateY(-360deg); -ms-transform: rotateY(-360deg); -o-transform: rotateY(-360deg); transform: rotateY(-360deg); -webkit-transform-origin: 100% 50%; -moz-transform-origin: 100% 50%; -ms-transform-origin: 100% 50%; -o-transform-origin: 100% 50%; transform-origin: 100% 50%;}.image-ultimate-hover-69 a:hover .hover-img, .image-ultimate-hover-69:hover .hover-img{-webkit-transform: rotateY(360deg); -moz-transform: rotateY(360deg); -ms-transform: rotateY(360deg); -o-transform: rotateY(360deg); transform: rotateY(360deg);}.image-ultimate-hover-69 a:hover .image-ultimate-info, .image-ultimate-hover-69:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s; -webkit-transform: rotateY(0); -moz-transform: rotateY(0); -ms-transform: rotateY(0); -o-transform: rotateY(0); transform: rotateY(0);}</style><style>.image-ultimate-hover-padding-70{padding: 15px 20px;}.image-ultimate-map-70{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-70:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-70{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-70 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-70 .hover-img, image-ultimate-hover-70 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-70 .hover-img:before, .image-ultimate-hover-70 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-70 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-70 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-70 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-70 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-70 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-70 a:hover .hover-img, .image-ultimate-hover-70:hover .hover-img{opacity: 0; visibility: hidden;}.image-ultimate-hover-70 .hover-img, .image-ultimate-hover-70 a .hover-img{-webkit-transform: rotateX(0); -moz-transform: rotateX(0); -ms-transform: rotateX(0); -o-transform: rotateX(0); transform: rotateX(0); -webkit-transform-origin: 50% 100%; -moz-transform-origin: 50% 100%; -ms-transform-origin: 50% 100%; -o-transform-origin: 50% 100%; transform-origin: 50% 100%;}.image-ultimate-hover-70 a .image-ultimate-info, .image-ultimate-hover-70.image-ultimate-info{-webkit-transition: all 0.35s ease-in-out 0.3s; -moz-transition: all 0.35s ease-in-out 0.3s; -o-transition: all 0.35s ease-in-out 0.3s; -ms-transition: all 0.35s ease-in-out 0.3s; transition: all 0.35s ease-in-out 0.3s; -webkit-transform: rotateX(-360deg); -moz-transform: rotateX(-360deg); -ms-transform: rotateX(-360deg); -o-transform: rotateX(-360deg); transform: rotateX(-360deg); -webkit-transform-origin: 50% 0; -moz-transform-origin: 50% 0; -ms-transform-origin: 50% 0; -o-transform-origin: 50% 0; transform-origin: 50% 0;}.image-ultimate-hover-70 a:hover .hover-img, .image-ultimate-hover-70:hover .hover-img{-webkit-transform: rotateX(360deg); -moz-transform: rotateX(360deg); -ms-transform: rotateX(360deg); -o-transform: rotateX(360deg); transform: rotateX(360deg);}.image-ultimate-hover-70 a:hover .image-ultimate-info, .image-ultimate-hover-70:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:1s; -webkit-transform: rotateX(0); -moz-transform: rotateX(0); -ms-transform: rotateX(0); -o-transform: rotateX(0); transform: rotateX(0);}</style><style>.image-ultimate-hover-padding-71{padding: 15px 20px;}.image-ultimate-map-71{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-71:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-71{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-71 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-71 .hover-img, image-ultimate-hover-71 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-71 .hover-img:before, .image-ultimate-hover-71 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-71 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-71 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-71 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-71 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-71 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-71 a:hover .hover-img, .image-ultimate-hover-71:hover .hover-img{opacity: 0; visibility: hidden;}.image-ultimate-hover-71 .hover-img, .image-ultimate-hover-71 a .hover-img{-webkit-transform: rotateX(0); -moz-transform: rotateX(0); -ms-transform: rotateX(0); -o-transform: rotateX(0); transform: rotateX(0); -webkit-transform-origin: 50% 0; -moz-transform-origin: 50% 0; -ms-transform-origin: 50% 0; -o-transform-origin: 50% 0; transform-origin: 50% 0;}.image-ultimate-hover-71 a .image-ultimate-info, .image-ultimate-hover-71.image-ultimate-info{-webkit-transition: all 0.35s ease-in-out 0.3s; -moz-transition: all 0.35s ease-in-out 0.3s; -o-transition: all 0.35s ease-in-out 0.3s; -ms-transition: all 0.35s ease-in-out 0.3s; transition: all 0.35s ease-in-out 0.3s; -webkit-transform: rotateX(180deg); -moz-transform: rotateX(180deg); -ms-transform: rotateX(180deg); -o-transform: rotateX(180deg); transform: rotateX(180deg); -webkit-transform-origin: 50% 100%; -moz-transform-origin: 50% 100%; -ms-transform-origin: 50% 100%; -o-transform-origin: 50% 100%; transform-origin: 50% 100%;}.image-ultimate-hover-71 a:hover .hover-img, .image-ultimate-hover-71:hover .hover-img{-webkit-transform: rotateX(-180deg); -moz-transform: rotateX(-180deg); -ms-transform: rotateX(-180deg); -o-transform: rotateX(-180deg); transform: rotateX(-180deg);}.image-ultimate-hover-71 a:hover .image-ultimate-info, .image-ultimate-hover-71:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s; -webkit-transform: rotateX(0); -moz-transform: rotateX(0); -ms-transform: rotateX(0); -o-transform: rotateX(0); transform: rotateX(0);}</style><style>.image-ultimate-hover-padding-72{padding: 15px 20px;}.image-ultimate-map-72{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-72:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-72{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-72 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-72 .hover-img, image-ultimate-hover-72 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-72 .hover-img:before, .image-ultimate-hover-72 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-72 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-72 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-72 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-72 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-72 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-72 a:hover .hover-img, .image-ultimate-hover-72:hover .hover-img{opacity: 0; visibility: hidden;}.image-ultimate-hover-72 a:hover .image-ultimate-info, .image-ultimate-hover-72:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s}.image-ultimate-hover-72 .hover-img{-webkit-transition: all 1s ease; -moz-transition: all 1s ease; -o-transition: all 1s ease; -ms-transition: all 1s ease; transition: all 1s ease;}.image-ultimate-hover-72 a:hover .hover-img, .image-ultimate-hover-72:hover .hover-img{-webkit-transform: rotateX(-100deg); -moz-transform: rotateX(-100deg); -o-transform: rotateX(-100deg); -ms-transform: rotateX(-100deg); transform: rotateX(-100deg);}</style><style>.image-ultimate-hover-padding-73{padding: 15px 20px;}.image-ultimate-map-73{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-73:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-73{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-73 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-73 .hover-img, image-ultimate-hover-73 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-73 .hover-img:before, .image-ultimate-hover-73 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-73 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-73 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-73 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-73 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-73 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-73 a:hover .hover-img, .image-ultimate-hover-73:hover .hover-img{opacity:0.7; transform:translateY(-125px); transition: transform 0.3s ease-in, opacity 0.1s ease-in-out; overflow:visible; border-color:rgba(0,0,0,0.7) transparent transparent transparent; border-style:solid; border-width:150px;}.image-ultimate-hover-73 a:hover .image-ultimate-info, .image-ultimate-hover-73:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s}</style><style>.image-ultimate-hover-padding-74{padding: 15px 20px;}.image-ultimate-map-74{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-74:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-74{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-74 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-74 .hover-img, image-ultimate-hover-74 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-74 .hover-img:before, .image-ultimate-hover-74 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-74 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-74 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-74 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-74 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-74 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-74 a:hover .hover-img, .image-ultimate-hover-74:hover .hover-img{opacity: 1; visibility: visible;}.image-ultimate-hover-74 .hover-img, .image-ultimate-hover-74 a .hover-img{-webkit-transform-origin: 95% 40%; -moz-transform-origin: 95% 40%; -ms-transform-origin: 95% 40%; -o-transform-origin: 95% 40%; transform-origin: 95% 40%;}.image-ultimate-hover-74 a .image-ultimate-info, .image-ultimate-hover-74.image-ultimate-info{-webkit-transition: all 0.35s ease-in-out 0.3s; -moz-transition: all 0.35s ease-in-out 0.3s; -o-transition: all 0.35s ease-in-out 0.3s; -ms-transition: all 0.35s ease-in-out 0.3s; transition: all 0.35s ease-in-out 0.3s;}.image-ultimate-hover-74 a:hover .hover-img, .image-ultimate-hover-74:hover .hover-img{-webkit-transform: rotate(-220deg); -moz-transform: rotate(-220deg); -ms-transform: rotate(-220deg); -o-transform: rotate(-220deg); transform: rotate(-220deg);}.image-ultimate-hover-74 a:hover .image-ultimate-info, .image-ultimate-hover-74:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s;}</style><style>.image-ultimate-hover-padding-76{padding: 15px 20px;}.image-ultimate-map-76{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-76:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-76{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-76 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-76 .hover-img, image-ultimate-hover-76 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-76 .hover-img:before, .image-ultimate-hover-76 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-76 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-76 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-76 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-76 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-76 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-76 a:hover .hover-img, .image-ultimate-hover-76:hover .hover-img{opacity: 1; visibility: visible;}.image-ultimate-hover-76 .hover-img, .image-ultimate-hover-76 a .hover-img{-webkit-transform-origin: 5% 40%; -moz-transform-origin: 5% 40%; -ms-transform-origin: 5% 40%; -o-transform-origin: 5% 40%; transform-origin: 5% 40%;}.image-ultimate-hover-76 a .image-ultimate-info, .image-ultimate-hover-76.image-ultimate-info{-webkit-transition: all 0.35s ease-in-out 0.3s; -moz-transition: all 0.35s ease-in-out 0.3s; -o-transition: all 0.35s ease-in-out 0.3s; -ms-transition: all 0.35s ease-in-out 0.3s; transition: all 0.35s ease-in-out 0.3s;}.image-ultimate-hover-76 a:hover .hover-img, .image-ultimate-hover-76:hover .hover-img{-webkit-transform: rotate(220deg); -moz-transform: rotate(220deg); -ms-transform: rotate(220deg); -o-transform: rotate(220deg); transform: rotate(220deg);}.image-ultimate-hover-76 a:hover .image-ultimate-info, .image-ultimate-hover-76:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s;}</style><style>.image-ultimate-hover-padding-77{padding: 15px 20px;}.image-ultimate-map-77{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-77:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-77{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-77 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-77 .hover-img, image-ultimate-hover-77 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-77 .hover-img:before, .image-ultimate-hover-77 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-77 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-77 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-77 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-77 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-77 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-77 a:hover .hover-img, .image-ultimate-hover-77:hover .hover-img{opacity: 0; visibility: hidden; pointer-events: none;}.image-ultimate-hover-77 a:hover .image-ultimate-info, .image-ultimate-hover-77:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s}</style><style>.image-ultimate-hover-padding-78{padding: 15px 20px;}.image-ultimate-map-78{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-78:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-78{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-78 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-78 .hover-img, image-ultimate-hover-78 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-78 .hover-img:before, .image-ultimate-hover-78 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-78 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-78 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-78 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-78 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-78 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-78 a:hover .hover-img, .image-ultimate-hover-78:hover .hover-img{opacity: 0; visibility: hidden;}.image-ultimate-hover-78 .hover-img, .image-ultimate-hover-78 a .hover-img{-webkit-transform: scale(1) rotate(0); -moz-transform: scale(1) rotate(0); -ms-transform: scale(1) rotate(0); -o-transform: scale(1) rotate(0); transform: scale(1) rotate(0); -webkit-transition: all 0.35s ease-in-out; -moz-transition: all 0.35s ease-in-out; transition: all 2s ease-in-out;}.image-ultimate-hover-78 a:hover .hover-img, .image-ultimate-hover-78:hover .hover-img{-webkit-transform: scale(1) rotate(1440deg); -moz-transform: scale(1) rotate(1440deg); -ms-transform: scale(1) rotate(1440deg); -o-transform: scale(1) rotate(1440deg); transform: scale(1) rotate(1440deg);}.image-ultimate-hover-78 a:hover .image-ultimate-info, .image-ultimate-hover-78:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s; -webkit-transform: scale(1) rotate(0); -moz-transform: scale(1) rotate(0); -ms-transform: scale(1) rotate(0); -o-transform: scale(1) rotate(0); transform: scale(1) rotate(0);}</style><style>.image-ultimate-hover-padding-79{padding: 15px 20px;}.image-ultimate-map-79{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-79:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-79{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-79 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-79 .hover-img, image-ultimate-hover-79 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-79 .hover-img:before, .image-ultimate-hover-79 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-79 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-79 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-79 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-79 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-79 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-79 a:hover .hover-img, .image-ultimate-hover-79:hover .hover-img{opacity: 0; visibility: hidden;}.image-ultimate-hover-79 a:hover .image-ultimate-info, .image-ultimate-hover-79:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s; -webkit-transition: width 2s, height 2s, background-color 2s, -webkit-transform 2s; transition: width 2s, height 2s, background-color 2s, transform 2s;}.image-ultimate-hover-79 a:hover .hover-img, .image-ultimate-hover-79:hover .hover-img{opacity:0; transform:scale(1,1);}.image-ultimate-hover-79 a:hover .image-ultimate-info, .image-ultimate-hover-79:hover .image-ultimate-info{-o-transform: rotate(360deg); -moz-transform: rotate(360deg); -ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg); overflow: hidden;}</style><style>.image-ultimate-hover-padding-80{padding: 15px 20px;}.image-ultimate-map-80{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-80:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-80{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-80 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-80 .hover-img, image-ultimate-hover-80 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-80 .hover-img:before, .image-ultimate-hover-80 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-80 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-80 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-80 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-80 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-80 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-80 a:hover .hover-img, .image-ultimate-hover-80:hover .hover-img{opacity: 0; visibility: hidden;}.image-ultimate-hover-80 a:hover .image-ultimate-info, .image-ultimate-hover-80:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s}.image-ultimate-hover-80 .hover-img{-webkit-transition: all 0.5s ease; -moz-transition: all 0.5s ease; -o-transition: all 0.5s ease; -ms-transition: all 0.5s ease; transition: all 0.5s ease;}.image-ultimate-hover-80 a:hover .image-ultimate-info, .image-ultimate-hover-80:hover .image-ultimate-info{transform: translate(20px, 20px); -webkit-transform: translate(20px, 20px); -o-transform: translate(20px, 20px); -moz-transform: translate(20px, 20px); -ms-transform: translate(20px, 20px);}</style><style>.image-ultimate-hover-padding-81{padding: 15px 20px;}.image-ultimate-map-81{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-81:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-81{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-81 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-81 .hover-img, image-ultimate-hover-81 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-81 .hover-img:before, .image-ultimate-hover-81 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-81 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-81 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-81 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-81 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-81 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-81 a:hover .hover-img, .image-ultimate-hover-81:hover .hover-img{opacity: 0; visibility: hidden; pointer-events: none;}.image-ultimate-hover-81 .hover-img, .image-ultimate-hover-81 a .hover-img{-webkit-transform: translateX(0) rotate(0); -moz-transform: translateX(0) rotate(0); -ms-transform: translateX(0) rotate(0); -o-transform: translateX(0) rotate(0); transform: translateX(0) rotate(0)}.image-ultimate-hover-81 a .image-ultimate-info, .image-ultimate-hover-81.image-ultimate-info{-webkit-transform: translateX(100%) rotate(0deg); -moz-transform: translateX(100%) rotate(0deg); -ms-transform: translateX(100%) rotate(0deg); -o-transform: translateX(100%) rotate(0deg); transform: translateX(100%) rotate(0deg);}.image-ultimate-hover-81 a:hover .hover-img, .image-ultimate-hover-81:hover .hover-img{-webkit-transform: translateX(100%) rotate(0deg); -moz-transform: translateX(100%) rotate(0deg); -ms-transform: translateX(100%) rotate(0deg); -o-transform: translateX(100%) rotate(0deg); transform: translateX(100%) rotate(0deg);}.image-ultimate-hover-81 a:hover .image-ultimate-info, .image-ultimate-hover-81:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s; -webkit-transform: translateX(0) rotate(0); -moz-transform: translateX(0) rotate(0); -ms-transform: translateX(0) rotate(0); -o-transform: translateX(0) rotate(0); transform: translateX(0) rotate(0); -webkit-transition-delay: 0.4s; -moz-transition-delay: 0.4s; transition-delay: 0.4s;}</style><style>.image-ultimate-hover-padding-82{padding: 15px 20px;}.image-ultimate-map-82{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-82:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-82{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-82 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-82 .hover-img, image-ultimate-hover-82 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-82 .hover-img:before, .image-ultimate-hover-82 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-82 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-82 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-82 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-82 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-82 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-82 a:hover .hover-img, .image-ultimate-hover-82:hover .hover-img{opacity: 0; visibility: hidden; pointer-events: none;}.image-ultimate-hover-82 .hover-img, .image-ultimate-hover-82 a .hover-img{-webkit-transform: translateX(0) rotate(0); -moz-transform: translateX(0) rotate(0); -ms-transform: translateX(0) rotate(0); -o-transform: translateX(0) rotate(0); transform: translateX(0) rotate(0);}.image-ultimate-hover-82 a .image-ultimate-info, .image-ultimate-hover-82.image-ultimate-info{-webkit-transform: translateX(-100%) rotate(0deg); -moz-transform: translateX(-100%) rotate(0deg); -ms-transform: translateX(-100%) rotate(0deg); -o-transform: translateX(-100%) rotate(0deg); transform: translateX(-100%) rotate(0deg);}.image-ultimate-hover-82 a:hover .hover-img, .image-ultimate-hover-82:hover .hover-img{-webkit-transform: translateX(-100%) rotate(0deg); -moz-transform: translateX(-100%) rotate(0deg); -ms-transform: translateX(-100%) rotate(0deg); -o-transform: translateX(-100%) rotate(0deg); transform: translateX(-100%) rotate(0deg);}.image-ultimate-hover-82 a:hover .image-ultimate-info, .image-ultimate-hover-82:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s; -webkit-transform: translateX(0) rotate(0); -moz-transform: translateX(0) rotate(0); -ms-transform: translateX(0) rotate(0); -o-transform: translateX(0) rotate(0); transform: translateX(0) rotate(0); -webkit-transition-delay: 0.4s; -moz-transition-delay: 0.4s; transition-delay: 0.4s;}</style><style>.image-ultimate-hover-padding-83{padding: 15px 20px;}.image-ultimate-map-83{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-83:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-83{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-83 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-83 .hover-img, image-ultimate-hover-83 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-83 .hover-img:before, .image-ultimate-hover-83 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-83 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-83 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-83 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-83 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-83 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-83 a:hover .hover-img, .image-ultimate-hover-83:hover .hover-img{opacity: 0; visibility: hidden; pointer-events: none;}.image-ultimate-hover-83 .hover-img, .image-ultimate-hover-83 a .hover-img{-webkit-transform: translateY(0) rotate(0); -moz-transform: translateY(0) rotate(0); -ms-transform: translateY(0) rotate(0); -o-transform: translateY(0) rotate(0); transform: translateY(0) rotate(0);}.image-ultimate-hover-83 a .image-ultimate-info, .image-ultimate-hover-83.image-ultimate-info{-webkit-transform: translateY(-100%) rotate(0deg); -moz-transform: translateY(-100%) rotate(0deg); -ms-transform: translateY(-100%) rotate(0deg); -o-transform: translateY(-100%) rotate(0deg); transform: translateY(-100%) rotate(0deg);}.image-ultimate-hover-83 a:hover .hover-img, .image-ultimate-hover-83:hover .hover-img{-webkit-transform: translateY(-100%) rotate(0deg); -moz-transform: translateY(-100%) rotate(0deg); -ms-transform: translateY(-100%) rotate(0deg); -o-transform: translateY(-100%) rotate(0deg); transform: translateY(-100%) rotate(0deg);}.image-ultimate-hover-83 a:hover .image-ultimate-info, .image-ultimate-hover-83:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s; -webkit-transform: translateY(0) rotate(0); -moz-transform: translateY(0) rotate(0); -ms-transform: translateY(0) rotate(0); -o-transform: translateY(0) rotate(0); transform: translateY(0) rotate(0); -webkit-transition-delay: 0.4s; -moz-transition-delay: 0.4s; transition-delay: 0.4s;}</style><style>.image-ultimate-hover-padding-84{padding: 15px 20px;}.image-ultimate-map-84{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-84:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-84{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-84 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-84 .hover-img, image-ultimate-hover-84 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-84 .hover-img:before, .image-ultimate-hover-84 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-84 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-84 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-84 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-84 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-84 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-84 a:hover .hover-img, .image-ultimate-hover-84:hover .hover-img{opacity: 0; visibility: hidden; pointer-events: none;}.image-ultimate-hover-84 .hover-img, .image-ultimate-hover-84 a .hover-img{-webkit-transform: translateY(0) rotate(0); -moz-transform: translateY(0) rotate(0); -ms-transform: translateY(0) rotate(0); -o-transform: translateY(0) rotate(0); transform: translateY(0) rotate(0);}.image-ultimate-hover-84 a .image-ultimate-info, .image-ultimate-hover-84.image-ultimate-info{-webkit-transform: translateY(100%) rotate(0deg); -moz-transform: translateY(100%) rotate(0deg); -ms-transform: translateY(100%) rotate(0deg); -o-transform: translateY(100%) rotate(0deg); transform: translateY(100%) rotate(0deg);}.image-ultimate-hover-84 a:hover .hover-img, .image-ultimate-hover-84:hover .hover-img{-webkit-transform: translateY(100%) rotate(0deg); -moz-transform: translateY(100%) rotate(0deg); -ms-transform: translateY(100%) rotate(0deg); -o-transform: translateY(100%) rotate(0deg); transform: translateY(100%) rotate(0deg);}.image-ultimate-hover-84 a:hover .image-ultimate-info, .image-ultimate-hover-84:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s; -webkit-transform: translateY(0) rotate(0); -moz-transform: translateY(0) rotate(0); -ms-transform: translateY(0) rotate(0); -o-transform: translateY(0) rotate(0); transform: translateY(0) rotate(0); -webkit-transition-delay: 0.4s; -moz-transition-delay: 0.4s; transition-delay: 0.4s;}</style><style>.image-ultimate-hover-padding-85{padding: 15px 20px;}.image-ultimate-map-85{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-85:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-85{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-85 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-85 .hover-img, image-ultimate-hover-85 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-85 .hover-img:before, .image-ultimate-hover-85 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-85 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-85 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-85 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-85 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-85 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-85 a:hover .hover-img, .image-ultimate-hover-85:hover .hover-img{opacity: 0; visibility: hidden;}.image-ultimate-hover-85 a:hover .image-ultimate-info, .image-ultimate-hover-85:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:1s}.image-ultimate-hover-85 .hover-img{-webkit-transform: scale(1) rotate(0deg); -moz-transform: scale(1) rotate(0deg); -ms-transform: scale(1) rotate(0deg); -o-transform: scale(1) rotate(0deg); transform: scale(1) rotate(0deg); -webkit-transition-delay: 0.3s; -moz-transition-delay: 0.3s; -o-transition-delay: 0.3s; -ms-transition-delay: 0.3s; transition-delay: 0.3s;}.image-ultimate-hover-85 a:hover .hover-img, .image-ultimate-hover-85:hover .hover-img{visibility: hidden; opacity: 0; -webkit-transform: scale(0) rotate(360deg); -moz-transform: scale(0) rotate(360deg); -ms-transform: scale(0) rotate(360deg); -o-transform: scale(0) rotate(360deg); transform: scale(0) rotate(360deg);}</style><style>.image-ultimate-hover-padding-86{padding: 15px 20px;}.image-ultimate-map-86{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-86:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-86{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-86 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-86 .hover-img, image-ultimate-hover-86 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-86 .hover-img:before, .image-ultimate-hover-86 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-86 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-86 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-86 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-86 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-86 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-86 a:hover .hover-img, .image-ultimate-hover-86:hover .hover-img{opacity: 1; visibility: visible;}.image-ultimate-hover-86 a:hover .image-ultimate-info, .image-ultimate-hover-86:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s; z-index: 5; -webkit-transition: all 0.35s ease-in-out; -moz-transition: all 0.35s ease-in-out; transition: all 0.35s ease-in-out;}.image-ultimate-hover-86 .image-ultimate-info h3, .image-ultimate-hover-86 .image-ultimate-info p, .image-ultimate-hover-86 a.image-ultimate-button{visibility: hidden; position: relative; text-shadow: 0 0 1px white, 0 1px 2px rgba(0, 0, 0, 0.3); -webkit-transition: all 0.35s ease-in-out; -moz-transition: all 0.35s ease-in-out; transition: all 0.35s ease-in-out; -webkit-transform: translateX(-100%); -moz-transform: translateX(-100%); -ms-transform: translateX(-100%); -o-transform: translateX(-100%); transform: translateX(-100%);}.image-ultimate-hover-86:hover .image-ultimate-info h3, .image-ultimate-hover-86:hover .image-ultimate-info p, .image-ultimate-hover-86:hover a.image-ultimate-button{visibility: visible; -webkit-transform: translateX(0); -moz-transform: translateX(0); -ms-transform: translateX(0); -o-transform: translateX(0); transform: translateX(0);}</style><style>.image-ultimate-hover-padding-87{padding: 15px 20px;}.image-ultimate-map-87{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-87:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-87{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-87 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-87 .hover-img, image-ultimate-hover-87 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-87 .hover-img:before, .image-ultimate-hover-87 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-87 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-87 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-87 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-87 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-87 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-87 a:hover .hover-img, .image-ultimate-hover-87:hover .hover-img{opacity: 1; visibility: visible;}.image-ultimate-hover-87 a:hover .image-ultimate-info, .image-ultimate-hover-87:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s; z-index: 5; -webkit-transition: all 0.35s ease-in-out; -moz-transition: all 0.35s ease-in-out; transition: all 0.35s ease-in-out;}.image-ultimate-hover-87 .image-ultimate-info h3, .image-ultimate-hover-87 .image-ultimate-info p, .image-ultimate-hover-87 a.image-ultimate-button{visibility: hidden; position: relative; text-shadow: 0 0 1px white, 0 1px 2px rgba(0, 0, 0, 0.3); -webkit-transition: all 0.35s ease-in-out; -moz-transition: all 0.35s ease-in-out; transition: all 0.35s ease-in-out; -webkit-transform: translateY(-100%); -moz-transform: translateY(-100%); -ms-transform: translateY(-100%); -o-transform: translateY(-100%); transform: translateY(-100%);}.image-ultimate-hover-87:hover .image-ultimate-info h3, .image-ultimate-hover-87:hover .image-ultimate-info p, .image-ultimate-hover-87:hover a.image-ultimate-button{visibility: visible; -webkit-transform: translateY(0); -moz-transform: translateY(0); -ms-transform: translateY(0); -o-transform: translateY(0); transform: translateY(0);}</style><style>.image-ultimate-hover-padding-88{padding: 15px 20px;}.image-ultimate-map-88{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-88:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-88{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-88 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-88 .hover-img, image-ultimate-hover-88 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-88 .hover-img:before, .image-ultimate-hover-88 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-88 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-88 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-88 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-88 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-88 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-88 a:hover .hover-img, .image-ultimate-hover-88:hover .hover-img{opacity: 1; visibility: visible;}.image-ultimate-hover-88 a:hover .image-ultimate-info, .image-ultimate-hover-88:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s; z-index: 5; -webkit-transition: all 0.35s ease-in-out; -moz-transition: all 0.35s ease-in-out; transition: all 0.35s ease-in-out;}.image-ultimate-hover-88 .image-ultimate-info h3, .image-ultimate-hover-88 .image-ultimate-info p, .image-ultimate-hover-88 a.image-ultimate-button{visibility: hidden; position: relative; text-shadow: 0 0 1px white, 0 1px 2px rgba(0, 0, 0, 0.3); -webkit-transition: all 0.35s ease-in-out; -moz-transition: all 0.35s ease-in-out; transition: all 0.35s ease-in-out; -webkit-transform: translateY(100%); -moz-transform: translateY(100%); -ms-transform: translateY(100%); -o-transform: translateY(100%); transform: translateY(100%);}.image-ultimate-hover-88:hover .image-ultimate-info h3, .image-ultimate-hover-88:hover .image-ultimate-info p, .image-ultimate-hover-88:hover a.image-ultimate-button{visibility: visible; -webkit-transform: translateY(0); -moz-transform: translateY(0); -ms-transform: translateY(0); -o-transform: translateY(0); transform: translateY(0);}</style><style>.image-ultimate-hover-padding-89{padding: 15px 20px;}.image-ultimate-map-89{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-89:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-89{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-89 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-89 .hover-img, image-ultimate-hover-89 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-89 .hover-img:before, .image-ultimate-hover-89 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-89 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-89 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-89 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-89 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-89 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-89 a:hover .hover-img, .image-ultimate-hover-89:hover .hover-img{opacity: 0; visibility: hidden;}.image-ultimate-hover-89 a .image-ultimate-info, .image-ultimate-hover-89 .image-ultimate-info{opacity: 0; visibility: hidden; -webkit-transform: scale(0.5) rotate(-720deg); -moz-transform: scale(0.5) rotate(-720deg); -ms-transform: scale(0.5) rotate(-720deg); -o-transform: scale(0.5) rotate(-720deg); transform: scale(0.5) rotate(-720deg); -webkit-transition: all 0.35s ease-in-out 0.3s; -moz-transition: all 0.35s ease-in-out 0.3s; transition: all 0.35s ease-in-out 0.3s;}.image-ultimate-hover-89 a:hover .image-ultimate-info, .image-ultimate-hover-89:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s; -webkit-transform: scale(1) rotate(0); -moz-transform: scale(1) rotate(0); -ms-transform: scale(1) rotate(0); -o-transform: scale(1) rotate(0); transform: scale(1) rotate(0);}.image-ultimate-hover-89 .hover-img{-webkit-transition: all 0.5s ease; -moz-transition: all 0.5s ease; -o-transition: all 0.5s ease; -ms-transition: all 0.5s ease; transition: all 0.5s ease;}.image-ultimate-hover-89 a:hover .hover-img, .image-ultimate-hover-89:hover .hover-img{-webkit-transform: scale(0.5) rotate(720deg); -moz-transform: scale(0.5) rotate(720deg); -ms-transform: scale(0.5) rotate(720deg); -o-transform: scale(0.5) rotate(720deg); transform: scale(0.5) rotate(720deg);}</style><style>.image-ultimate-hover-padding-90{padding: 15px 20px;}.image-ultimate-map-90{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-90:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-90{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-90 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-90 .hover-img, image-ultimate-hover-90 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-90 .hover-img:before, .image-ultimate-hover-90 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-90 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-90 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-90 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-90 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-90 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-90 a:hover .hover-img, .image-ultimate-hover-90:hover .hover-img{opacity: 0; visibility: hidden;}.image-ultimate-hover-90 a .hover-img, .image-ultimate-hover-90 .hover-img{opacity: 1; visibility: visible; -webkit-transition: all 0.35s ease-in-out; -moz-transition: all 0.35s ease-in-out; transition: all 0.35s ease-in-out; -webkit-transform-style: preserve-3d; -moz-transform-style: preserve-3d; -ms-transform-style: preserve-3d; -o-transform-style: preserve-3d; transform-style: preserve-3d;}.image-ultimate-hover-90 a:hover .hover-img .image-ultimate-info, .image-ultimate-hover-90:hover .hover-img{visibility: hidden; opacity: 0; -webkit-transform: rotate3d(0, 1, 0, -90deg); -moz-transform: rotate3d(0, 1, 0, -90deg); -ms-transform: rotate3d(0, 1, 0, -90deg); -o-transform: rotate3d(0, 1, 0, -90deg); transform: rotate3d(1, 1, 0, -90deg);}.image-ultimate-hover-90 a:hover .image-ultimate-info, .image-ultimate-hover-90:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s;}</style><style>.image-ultimate-hover-padding-91{padding: 15px 20px;}.image-ultimate-map-91{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-91:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-91{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-91 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-91 .hover-img, image-ultimate-hover-91 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-91 .hover-img:before, .image-ultimate-hover-91 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-91 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-91 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-91 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-91 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-91 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-91 a:hover .hover-img, .image-ultimate-hover-91:hover .hover-img{opacity: 0; visibility: hidden;}.image-ultimate-hover-91 a:hover .image-ultimate-info, .image-ultimate-hover-91:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:2s; -webkit-transform: rotateZ(0); -moz-transform: rotateZ(0); -ms-transform: rotateZ(0); -o-transform: rotateZ(0); transform: rotateZ(0);}.image-ultimate-hover-91 a .image-ultimate-info, .image-ultimate-hover-91 .image-ultimate-info{opacity: 0; visibility: hidden; -webkit-transition: all 400ms linear; -moz-transition: all 400ms linear; -o-transition: all 400ms linear; -ms-transition: all 400ms linear; transition: all 400ms linear;}.image-ultimate-hover-91 a:hover .hover-img, .image-ultimate-hover-91:hover .hover-img{opacity: 0; border:100px solid rgba(0,0,0,0.7); -webkit-transform:scale(2.0); -moz-transform:scale(2.0); -ms-transform:scale(2.0); -o-transform:scale(2.0); transform:scale(2.0); pointer-events: none;}</style><style>.image-ultimate-hover-padding-92{padding: 15px 20px;}.image-ultimate-map-92{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-92:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-92{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-92 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-92 .hover-img, image-ultimate-hover-92 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-92 .hover-img:before, .image-ultimate-hover-92 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-92 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-92 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-92 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-92 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-92 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-92 a:hover .hover-img, .image-ultimate-hover-92:hover .hover-img{opacity: 0; visibility: hidden;}.image-ultimate-hover-92 a:hover .image-ultimate-info, .image-ultimate-hover-92:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:1s}.image-ultimate-hover-92 a .image-ultimate-info, .image-ultimate-hover-92 .image-ultimate-info{-webkit-transition: all 400ms linear; -moz-transition: all 400ms linear; -o-transition: all 400ms linear; -ms-transition: all 400ms linear; transition: all 400ms linear;}.image-ultimate-hover-92 a:hover .image-ultimate-info, .image-ultimate-hover-92:hover .image-ultimate-info{-webkit-transform: rotate(360deg); -moz-transform: rotate(360deg); -o-transform: rotate(360deg); -ms-transform: rotate(360deg); transform: rotate(360deg); box-shadow: 0 45px 60px -50px #000000;}</style><style>.image-ultimate-hover-padding-93{padding: 15px 20px;}.image-ultimate-map-93{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-93:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-93{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-93 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-93 .hover-img, image-ultimate-hover-93 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-93 .hover-img:before, .image-ultimate-hover-93 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-93 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-93 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-93 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-93 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-93 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-93 a:hover .hover-img, .image-ultimate-hover-93:hover .hover-img{opacity: 0; visibility: hidden; pointer-events: none;}.image-ultimate-hover-93 a .image-ultimate-info, .image-ultimate-hover-93.image-ultimate-info{-webkit-transform: translateX(-100%); -moz-transform: translateX(-100%); -ms-transform: translateX(-100%); -o-transform: translateX(-100%); transform: translateX(-100%);}.image-ultimate-hover-93 a:hover .image-ultimate-info, .image-ultimate-hover-93:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:1s; -webkit-transform: translateX(0); -moz-transform: translateX(0); -ms-transform: translateX(0); -o-transform: translateX(0); transform: translateX(0);}.image-ultimate-hover-93 .hover-img, .image-ultimate-hover-93 a .hover-img{-webkit-transform: translateX(0); -moz-transform: translateX(0); -ms-transform: translateX(0); -o-transform: translateX(0); transform: translateX(0);}.image-ultimate-hover-93 a:hover .hover-img, .image-ultimate-hover-93:hover .hover-img{-webkit-transform: translateX(100%); -moz-transform: translateX(100%); -ms-transform: translateX(100%); -o-transform: translateX(100%); transform: translateX(100%);}</style><style>.image-ultimate-hover-padding-94{padding: 15px 20px;}.image-ultimate-map-94{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-94:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-94{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-94 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-94 .hover-img, image-ultimate-hover-94 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-94 .hover-img:before, .image-ultimate-hover-94 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-94 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-94 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-94 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-94 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-94 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-94 a:hover .hover-img, .image-ultimate-hover-94:hover .hover-img{opacity: 0; visibility: hidden; pointer-events: none;}.image-ultimate-hover-94 a .image-ultimate-info, .image-ultimate-hover-94.image-ultimate-info{-webkit-transform: translateX(-100%); -moz-transform: translateX(-100%); -ms-transform: translateX(-100%); -o-transform: translateX(-100%); transform: translateX(-100%);}.image-ultimate-hover-94 a:hover .image-ultimate-info, .image-ultimate-hover-94:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:1s; -webkit-transform: translateX(0); -moz-transform: translateX(0); -ms-transform: translateX(0); -o-transform: translateX(0); transform: translateX(0);}.image-ultimate-hover-94 .hover-img, .image-ultimate-hover-94 a .hover-img{-webkit-transform: translateX(0); -moz-transform: translateX(0); -ms-transform: translateX(0); -o-transform: translateX(0); transform: translateX(0);}.image-ultimate-hover-94 a:hover .hover-img, .image-ultimate-hover-94:hover .hover-img{-webkit-transform: translateX(100%); -moz-transform: translateX(100%); -ms-transform: translateX(100%); -o-transform: translateX(100%); transform: translateX(100%);}</style><style>.image-ultimate-hover-padding-95{padding: 15px 20px;}.image-ultimate-map-95{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-95:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-95{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-95 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-95 .hover-img, image-ultimate-hover-95 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-95 .hover-img:before, .image-ultimate-hover-95 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-95 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-95 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-95 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-95 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-95 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-95 a:hover .hover-img, .image-ultimate-hover-95:hover .hover-img{opacity: 0; visibility: hidden; pointer-events: none;}.image-ultimate-hover-95 a .image-ultimate-info, .image-ultimate-hover-95.image-ultimate-info{-webkit-transform: translateX(100%); -moz-transform: translateX(100%); -ms-transform: translateX(100%); -o-transform: translateX(100%); transform: translateX(100%);}.image-ultimate-hover-95 a:hover .image-ultimate-info, .image-ultimate-hover-95:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:1s; -webkit-transform: translateX(0); -moz-transform: translateX(0); -ms-transform: translateX(0); -o-transform: translateX(0); transform: translateX(0);}.image-ultimate-hover-95 .hover-img, .image-ultimate-hover-95 a .hover-img{-webkit-transform: translateX(0); -moz-transform: translateX(0); -ms-transform: translateX(0); -o-transform: translateX(0); transform: translateX(0);}.image-ultimate-hover-95 a:hover .hover-img, .image-ultimate-hover-95:hover .hover-img{-webkit-transform: translateX(-100%); -moz-transform: translateX(-100%); -ms-transform: translateX(-100%); -o-transform: translateX(-100%); transform: translateX(-100%);}</style><style>.image-ultimate-hover-padding-96{padding: 15px 20px;}.image-ultimate-map-96{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-96:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-96{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-96 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-96 .hover-img, image-ultimate-hover-96 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-96 .hover-img:before, .image-ultimate-hover-96 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-96 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-96 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-weight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-96 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-96 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; float: left ;}.image-ultimate-hover-96 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-96 a:hover .hover-img, .image-ultimate-hover-96:hover .hover-img{opacity: 0; visibility: hidden; pointer-events: none;}.image-ultimate-hover-96 a .image-ultimate-info, .image-ultimate-hover-96.image-ultimate-info{-webkit-transform: translateY(100%); -moz-transform: translateY(100%); -ms-transform: translateY(100%); -o-transform: translateY(100%); transform: translateY(100%);}.image-ultimate-hover-96 a:hover .image-ultimate-info, .image-ultimate-hover-96:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:1s; -webkit-transform: translateY(0); -moz-transform: translateY(0); -ms-transform: translateY(0); -o-transform: translateY(0); transform: translateY(0);}.image-ultimate-hover-96 .hover-img, .image-ultimate-hover-96 a .hover-img{-webkit-transform: translateY(0); -moz-transform: translateY(0); -ms-transform: translateY(0); -o-transform: translateY(0); transform: translateY(0);}.image-ultimate-hover-96 a:hover .hover-img, .image-ultimate-hover-96:hover .hover-img{-webkit-transform: translateY(-100%); -moz-transform: translateY(-100%); -ms-transform: translateY(-100%); -o-transform: translateY(-100%); transform: translateY(-100%);}</style><style>.image-ultimate-hover-padding-97{padding: 15px 20px;}.image-ultimate-map-97{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-97:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-97{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-97 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-97 .hover-img, image-ultimate-hover-97 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-97 .hover-img:before, .image-ultimate-hover-97 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-97 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-97 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-97 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-97 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-97 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-97 a:hover .hover-img, .image-ultimate-hover-97:hover .hover-img{opacity: 0; visibility: hidden; pointer-events: none;}.image-ultimate-hover-97 a .image-ultimate-info, .image-ultimate-hover-97.image-ultimate-info{-webkit-transform: translateY(-100%); -moz-transform: translateY(-100%); -ms-transform: translateY(-100%); -o-transform: translateY(-100%); transform: translateY(-100%);}.image-ultimate-hover-97 a:hover .image-ultimate-info, .image-ultimate-hover-97:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:1s; -webkit-transform: translateY(0); -moz-transform: translateY(0); -ms-transform: translateY(0); -o-transform: translateY(0); transform: translateY(0);}.image-ultimate-hover-97 .hover-img, .image-ultimate-hover-97 a .hover-img{-webkit-transform: translateY(0); -moz-transform: translateY(0); -ms-transform: translateY(0); -o-transform: translateY(0); transform: translateY(0);}.image-ultimate-hover-97 a:hover .hover-img, .image-ultimate-hover-97:hover .hover-img{-webkit-transform: translateY(100%); -moz-transform: translateY(100%); -ms-transform: translateY(100%); -o-transform: translateY(100%); transform: translateY(100%);}</style><style>.image-ultimate-hover-padding-98{padding: 15px 20px;}.image-ultimate-map-98{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-98:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-98{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-98 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-98 .hover-img, image-ultimate-hover-98 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-98 .hover-img:before, .image-ultimate-hover-98 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-98 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-98 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-98 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-98 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-98 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-98 a:hover .hover-img, .image-ultimate-hover-98:hover .hover-img{opacity: 0; visibility: hidden;}.image-ultimate-hover-98 a:hover .image-ultimate-info, .image-ultimate-hover-98:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:1s}.image-ultimate-hover-98 a .image-ultimate-info, .image-ultimate-hover-98 .image-ultimate-info{-webkit-transition: all 400ms linear; -moz-transition: all 400ms linear; -o-transition: all 400ms linear; -ms-transition: all 400ms linear; transition: all 400ms linear;}.image-ultimate-hover-98 a:hover .image-ultimate-info, .image-ultimate-hover-98:hover .image-ultimate-info{-webkit-transform: rotate(1440deg); -moz-transform: rotate(1440deg); -o-transform: rotate(1440deg); -ms-transform: rotate(1440deg); transform: rotate(1440deg); box-shadow: 0 45px 60px -50px #000000;}</style><style>.image-ultimate-hover-padding-99{padding: 15px 20px;}.image-ultimate-map-99{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-99:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-99{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-99 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-99 .hover-img, image-ultimate-hover-99 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-99 .hover-img:before, .image-ultimate-hover-99 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-99 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-99 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-99 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-99 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-99 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-99 a:hover .hover-img, .image-ultimate-hover-99:hover .hover-img{opacity: 0; visibility: hidden;}.image-ultimate-hover-99 a:hover .image-ultimate-info, .image-ultimate-hover-99:hover .image-ultimate-info{visibility: visible; opacity: 1;}.image-ultimate-hover-99 a .image-ultimate-info, .image-ultimate-hover-99 .image-ultimate-info{-webkit-transition: all 400ms linear; -moz-transition: all 400ms linear; -o-transition: all 400ms linear; -ms-transition: all 400ms linear; transition: all 400ms linear;}.image-ultimate-hover-99 a:hover .image-ultimate-info, .image-ultimate-hover-99:hover .image-ultimate-info{-webkit-transform: rotateY(-1440deg); -moz-transform: rotateY(-1440deg); -o-transform: rotateY(-1440deg); -ms-transform: rotateY(-1440deg); transform: rotateY(-1440deg); -webkit-transition: all .5s ease-in-out 1s; -moz-transition: all .5s ease-in-out 1s; transition: all .5s ease-in-out 1s; box-shadow: 0 45px 60px -50px #000000;}</style><style>.image-ultimate-hover-padding-100{padding: 15px 20px;}.image-ultimate-map-100{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-100:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-100{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-100 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-100 .hover-img, image-ultimate-hover-100 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-100 .hover-img:before, .image-ultimate-hover-100 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-100 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-100 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-100 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-100 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-100 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-100 a:hover .hover-img, .image-ultimate-hover-100:hover .hover-img{opacity: 0; visibility: hidden; pointer-events: none;}.image-ultimate-hover-100 a .image-ultimate-info, .image-ultimate-hover-100.image-ultimate-info{-webkit-transform: translateX(100%) rotate(180deg); -moz-transform: translateX(100%) rotate(180deg); -ms-transform: translateX(100%) rotate(180deg); -o-transform: translateX(100%) rotate(180deg); transform: translateX(100%) rotate(180deg)}.image-ultimate-hover-100 a:hover .image-ultimate-info, .image-ultimate-hover-100:hover .image-ultimate-info{visibility: visible; opacity: 1; -webkit-transform: translateX(0) rotate(0); -moz-transform: translateX(0) rotate(0); -ms-transform: translateX(0) rotate(0); -o-transform: translateX(0) rotate(0); transform: translateX(0) rotate(0); -webkit-transition-delay: .4s; -moz-transition-delay: .4s; -ms-transition-delay: .4s; -o-transition-delay: .4s; transition-delay: .4s;}.image-ultimate-hover-100 .hover-img, .image-ultimate-hover-100 a .hover-img{-webkit-transform: translateX(0) rotate(0); -moz-transform: translateX(0) rotate(0); -ms-transform: translateX(0) rotate(0); -o-transform: translateX(0) rotate(0); transform: translateX(0) rotate(0)}.image-ultimate-hover-100 a:hover .hover-img, .image-ultimate-hover-100:hover .hover-img{-webkit-transform: translateX(100%) rotate(180deg); -moz-transform: translateX(100%) rotate(180deg); -ms-transform: translateX(100%) rotate(180deg); -o-transform: translateX(100%) rotate(180deg); transform: translateX(100%) rotate(180deg)}</style><style>.image-ultimate-hover-padding-101{padding: 15px 20px;}.image-ultimate-map-101{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-101:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-101{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-101 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-101 .hover-img, image-ultimate-hover-101 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-101 .hover-img:before, .image-ultimate-hover-101 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-101 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-101 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-101 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-101 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-101 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-101 a:hover .hover-img, .image-ultimate-hover-101:hover .hover-img{opacity: 0; visibility: hidden; pointer-events: none;}.image-ultimate-hover-101 a .image-ultimate-info, .image-ultimate-hover-101.image-ultimate-info{-webkit-transform: translateX(-100%) rotate(-180deg); -moz-transform: translateX(-100%) rotate(-180deg); -ms-transform: translateX(-100%) rotate(-180deg); -o-transform: translateX(-100%) rotate(-180deg); transform: translateX(-100%) rotate(-180deg)}.image-ultimate-hover-101 a:hover .image-ultimate-info, .image-ultimate-hover-101:hover .image-ultimate-info{visibility: visible; opacity: 1; -webkit-transform: translateX(0) rotate(0); -moz-transform: translateX(0) rotate(0); -ms-transform: translateX(0) rotate(0); -o-transform: translateX(0) rotate(0); transform: translateX(0) rotate(0); -webkit-transition-delay: .4s; -moz-transition-delay: .4s; transition-delay: .4s}.image-ultimate-hover-101 .hover-img, .image-ultimate-hover-101 a .hover-img{-webkit-transform: translateX(0) rotate(0); -moz-transform: translateX(0) rotate(0); -ms-transform: translateX(0) rotate(0); -o-transform: translateX(0) rotate(0); transform: translateX(0) rotate(0)}.image-ultimate-hover-101 a:hover .hover-img, .image-ultimate-hover-101:hover .hover-img{-webkit-transform: translateX(-100%) rotate(-180deg); -moz-transform: translateX(-100%) rotate(-180deg); -ms-transform: translateX(-100%) rotate(-180deg); -o-transform: translateX(-100%) rotate(-180deg); transform: translateX(-100%) rotate(-180deg)}</style><style>.image-ultimate-hover-padding-103{padding: 15px 20px;}.image-ultimate-map-103{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-103:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-103{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-103 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-103 .hover-img, image-ultimate-hover-103 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-103 .hover-img:before, .image-ultimate-hover-103 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-103 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-103 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-103 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-103 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-103 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-103 a:hover .hover-img, .image-ultimate-hover-103:hover .hover-img{opacity: 0; visibility: hidden; pointer-events: none;}.image-ultimate-hover-103 a .image-ultimate-info, .image-ultimate-hover-103.image-ultimate-info{-webkit-transform: translateY(-100%) rotate(-180deg); -moz-transform: translateY(-100%) rotate(-180deg); -ms-transform: translateY(-100%) rotate(-180deg); -o-transform: translateY(-100%) rotate(-180deg); transform: translateY(-100%) rotate(-180deg)}.image-ultimate-hover-103 a:hover .image-ultimate-info, .image-ultimate-hover-103:hover .image-ultimate-info{visibility: visible; opacity: 1; -webkit-transform: translateY(0) rotate(0); -moz-transform: translateY(0) rotate(0); -ms-transform: translateY(0) rotate(0); -o-transform: translateY(0) rotate(0); transform: translateY(0) rotate(0); -webkit-transition-delay: .4s; -moz-transition-delay: .4s; transition-delay: .4s}.image-ultimate-hover-103 .hover-img, .image-ultimate-hover-103 a .hover-img{-webkit-transform: translateY(0) rotate(0); -moz-transform: translateY(0) rotate(0); -ms-transform: translateY(0) rotate(0); -o-transform: translateY(0) rotate(0); transform: translateY(0) rotate(0)}.image-ultimate-hover-103 a:hover .hover-img, .image-ultimate-hover-103:hover .hover-img{-webkit-transform: translateY(-100%) rotate(-180deg); -moz-transform: translateY(-100%) rotate(-180deg); -ms-transform: translateY(-100%) rotate(-180deg); -o-transform: translateY(-100%) rotate(-180deg); transform: translateY(-100%) rotate(-180deg)}</style><style>.image-ultimate-hover-padding-104{padding: 15px 20px;}.image-ultimate-map-104{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-104:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-104{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-104 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-104 .hover-img, image-ultimate-hover-104 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-104 .hover-img:before, .image-ultimate-hover-104 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-104 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-104 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-104 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-104 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-104 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-104 a:hover .hover-img, .image-ultimate-hover-104:hover .hover-img{opacity: 0; visibility: hidden; pointer-events: none;}.image-ultimate-hover-104 a .image-ultimate-info, .image-ultimate-hover-104.image-ultimate-info{-webkit-transform: translateY(100%) rotate(180deg); -moz-transform: translateY(100%) rotate(180deg); -ms-transform: translateY(100%) rotate(180deg); -o-transform: translateY(100%) rotate(180deg); transform: translateY(100%) rotate(180deg)}.image-ultimate-hover-104 a:hover .image-ultimate-info, .image-ultimate-hover-104:hover .image-ultimate-info{visibility: visible; opacity: 1; -webkit-transform: translateY(0) rotate(0); -moz-transform: translateY(0) rotate(0); -ms-transform: translateY(0) rotate(0); -o-transform: translateY(0) rotate(0); transform: translateY(0) rotate(0); -webkit-transition-delay: .4s; -moz-transition-delay: .4s; transition-delay: .4s}.image-ultimate-hover-104 .hover-img, .image-ultimate-hover-104 a .hover-img{-webkit-transform: translateY(0) rotate(0); -moz-transform: translateY(0) rotate(0); -ms-transform: translateY(0) rotate(0); -o-transform: translateY(0) rotate(0); transform: translateY(0) rotate(0)}.image-ultimate-hover-104 a:hover .hover-img, .image-ultimate-hover-104:hover .hover-img{-webkit-transform: translateY(100%) rotate(180deg); -moz-transform: translateY(100%) rotate(180deg); -ms-transform: translateY(100%) rotate(180deg); -o-transform: translateY(100%) rotate(180deg); transform: translateY(100%) rotate(180deg)}</style><style>.image-ultimate-hover-padding-105{padding: 15px 20px;}.image-ultimate-map-105{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-105:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-105{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-105 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-105 .hover-img, image-ultimate-hover-105 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-105 .hover-img:before, .image-ultimate-hover-105 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-105 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-105 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-105 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-105 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-105 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-105 a:hover .hover-img, .image-ultimate-hover-105:hover .hover-img{opacity: 0; visibility: hidden; pointer-events: none;}.image-ultimate-hover-105 a .image-ultimate-info, .image-ultimate-hover-105.image-ultimate-info{-webkit-transform: translateY(-100%); -moz-transform: translateY(-100%); -ms-transform: translateY(-100%); -o-transform: translateY(-100%); transform: translateY(-100%);}.image-ultimate-hover-105 a:hover .image-ultimate-info, .image-ultimate-hover-105:hover .image-ultimate-info{visibility: visible; opacity: 1; transition:1s; -webkit-transform: translateY(0); -moz-transform: translateY(0); -ms-transform: translateY(0); -o-transform: translateY(0); transform: translateY(0);}.image-ultimate-hover-105 .hover-img, .image-ultimate-hover-105 a .hover-img{-webkit-transform: translateY(0); -moz-transform: translateY(0); -ms-transform: translateY(0); -o-transform: translateY(0); transform: translateY(0);}.image-ultimate-hover-105 a:hover .hover-img, .image-ultimate-hover-105:hover .hover-img{-webkit-transform: translateY(100%); -moz-transform: translateY(100%); -ms-transform: translateY(100%); -o-transform: translateY(100%); transform: translateY(100%);}</style><style>.image-ultimate-hover-padding-106{padding: 15px 20px;}.image-ultimate-map-106{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-106:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-106{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-106 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-106 .hover-img, image-ultimate-hover-106 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-106 .hover-img:before, .image-ultimate-hover-106 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-106 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-106 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-106 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-106 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-106 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-106 a:hover .hover-img, .image-ultimate-hover-106:hover .hover-img{opacity: 0; visibility: hidden;}.image-ultimate-hover-106 a:hover .image-ultimate-info, .image-ultimate-hover-106:hover .image-ultimate-info{visibility: visible; opacity: 1;}.image-ultimate-hover-106 a .image-ultimate-info, .image-ultimate-hover-106 .image-ultimate-info{-webkit-transition: all 400ms linear; -moz-transition: all 400ms linear; -o-transition: all 400ms linear; -ms-transition: all 400ms linear; transition: all 400ms linear;}.image-ultimate-hover-106 a:hover .image-ultimate-info, .image-ultimate-hover-106:hover .image-ultimate-info{-webkit-transform: rotateZ(-1440deg); -moz-transform: rotateZ(-1440deg); -o-transform: rotateZ(-1440deg); -ms-transform: rotateZ(-1440deg); transform: rotateZ(-1440deg); -webkit-transition: all .5s ease-in-out .5s; -moz-transition: all .5s ease-in-out .5s; transition: all .5s ease-in-out .5s; box-shadow: 0 45px 60px -50px #000000;}</style><style>.image-ultimate-hover-padding-107{padding: 15px 20px;}.image-ultimate-map-107{max-width: 280px; width: 100%; margin: 0 auto; position: relative;}.image-ultimate-map-107:after{padding-bottom: 100%; content: ""; display: block;}.image-ultimate-hover-107{position: relative; width: 100%; text-align: center; height: 100%; height: 100%; text-align: center; margin: 0 auto; box-shadow: 0 0 0px rgba(122, 122, 122, 1);}.image-ultimate-hover-107 .hover-img img{position: absolute; top: 0; bottom: 0; left: 0; right: 0; width: 100% !important; height: 100% !important; -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box;}.image-ultimate-hover-107 .hover-img, image-ultimate-hover-107 a .hover-img{opacity: 1; -webkit-transition: all 0.4s ease-in-out; -moz-transition: all 0.4s ease-in-out; transition: all 0.4s ease-in-out; z-index:1; position: relative; width: 100%; height: 100%;}.image-ultimate-hover-107 .hover-img:before, .image-ultimate-hover-107 a .hover-img:before{position: absolute; display: block; content: ''; width: 100%; height: 100%; -webkit-transition: all .35s ease-in-out; -moz-transition: all .35s ease-in-out; transition: all .35s ease-in-out; box-shadow: inset 0 0 0 0px rgba(240, 240, 240, 0.29), 0 1px 2px rgba(0,0,0,0.3); z-index: 1;}.image-ultimate-hover-107 .image-ultimate-info{position: absolute; opacity: 0; -webkit-backface-visibility: hidden; backface-visibility: hidden; background: rgba(0, 130, 163, 1); top: 0; bottom: 0; left: 0; right: 0}.image-ultimate-hover-107 .image-ultimate-info h3{color: #ffffff; font-size: 24px; position: relative; padding: 23% 10% 4%; text-shadow: 0 0 1px rgba(250, 250, 250, 1), 0 1px 2px rgba(0, 0, 0, 0.3); font-family: "Artifika"; font-wight: 500; margin: 0 10%; border-bottom: 1px solid #ffffff;}.image-ultimate-hover-107 .image-ultimate-info p{color: #ffffff; padding: 4% 0 10%; margin: 0 10%; line-height: 140%; overflow:hidden; font-size: 16px; font-weight: 400; font-family: "Allerta Stencil";}.image-ultimate-hover-107 a.image-ultimate-button{padding: 15px 20px; border-radius: 5px; text-align: center; font-size: 14px; font-family: "Anonymous Pro"; color: #ffffff !important; border: 1px solid #ffffff; font-weight: 300; background-color:rgba(8, 141, 194, 1); text-decoration: none; transition: all 0.3s ease; margin: 0 auto ;;}.image-ultimate-hover-107 a:hover.image-ultimate-button{color: #ffffff !important; background-color:rgba(20, 168, 158, 1);}.image-ultimate-hover-107 a:hover .hover-img, .image-ultimate-hover-107:hover .hover-img{opacity: 0; visibility: hidden;}.image-ultimate-hover-107 a:hover .image-ultimate-info, .image-ultimate-hover-107:hover .image-ultimate-info{visibility: visible; opacity: 1;}.image-ultimate-hover-107 a .image-ultimate-info, .image-ultimate-hover-107 .image-ultimate-info{-webkit-transition: all 400ms linear; -moz-transition: all 400ms linear; -o-transition: all 400ms linear; -ms-transition: all 400ms linear; transition: all 400ms linear;}.image-ultimate-hover-107 a:hover .image-ultimate-info, .image-ultimate-hover-107:hover .image-ultimate-info{-webkit-transform: rotateX(-1440deg); -moz-transform: rotateX(-1440deg); -o-transform: rotateX(-1440deg); -ms-transform: rotateX(-1440deg); transform: rotateX(-1440deg); -webkit-transition: all .5s ease-in-out .5s; -moz-transition: all .5s ease-in-out .5s; transition: all .5s ease-in-out .5s; box-shadow: 0 45px 60px -50px #000000;}</style>