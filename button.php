<?php
if (!defined('ABSPATH'))
    exit;
wp_enqueue_script('jQuery');
wp_enqueue_script('iheu-vendor-bootstrap-jss', plugins_url('css-js/bootstrap.min.js', __FILE__));
wp_enqueue_style('iheu-vendor-bootstrap', plugins_url('css-js/bootstrap.min.css', __FILE__));
wp_enqueue_style('iheu-vendor-style', plugins_url('css-js/style.css', __FILE__));
wp_enqueue_style('font-awesome', plugins_url('css-js/font-awesome.min.css', __FILE__));
wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
$iheuimage1 = 'https://www.oxilab.org/wp-content/uploads/2017/07/1.jpg';
$iheuimage2 = 'https://www.oxilab.org/wp-content/uploads/2017/07/2.jpg';
$iheuimage3 = 'https://www.oxilab.org/wp-content/uploads/2017/07/3.jpg';
$iheuimage4 = 'https://www.oxilab.org/wp-content/uploads/2017/07/4.jpg';
$iheuimage5 = 'https://www.oxilab.org/wp-content/uploads/2017/07/5.jpg';
$iheuimage6 = 'https://www.oxilab.org/wp-content/uploads/2017/07/6.jpg';


if (!current_user_can('edit_others_pages')) {
    wp_die(__('You do not have sufficient permissions to access this page.'));
}
if ($_POST['submit'] != '' && $_POST['submit'] == 'Save') {
    if ($_POST['style'] == 'button-1') {
        $name = sanitize_text_field($_POST['style-name']);
        $style_name = sanitize_text_field($_POST['style']);
        $css = 'iheu-item |image-ultimate-responsive-1|image-radius |50|image-width |250|image-height |250|image-margin |20|image-padding |30|background-color |rgba(0, 146, 194, 0.5)|content-alignment ||open-in-new-tab ||image-animation |pulse|animation-durations |1|content-animation ||inner-shadow |0|inner-shadow-color |rgba(0, 146, 194, 0.3)|box-shadow ||box-shadow-color ||heading-font-size ||heading-font-color ||heading-font-familly ||heading-font-weight ||heading-underline ||heading-padding-bottom ||heading-margin-bottom ||desc-font-size ||desc-font-color ||desc-font-familly ||desc-font-weight ||desc-padding-bottom ||bottom-font-size ||bottom-font-color ||bottom-font-background ||bottom-font-familly ||bottom-font-weight ||bottom-hover-color ||bottom-hover-background ||bottom-border-radius ||bottom-padding-top-bottom ||bottom-padding-left-right ||bottom-align ||bottom-margin-left ||bottom-margin-right ||iheu-css ||button-font-size |18|button-font-color |#7e009e|button-font-background |rgba(255, 255, 255, 1)|button-hover-color |#ffffff|button-hover-background |rgba(126, 0, 158, 1)|button-border-radius |44|button-height-width |40|button-margin-right |7|';
    }
    if ($_POST['style'] == 'button-2') {
        $name = sanitize_text_field($_POST['style-name']);
        $style_name = sanitize_text_field($_POST['style']);
        $css = 'iheu-item |image-ultimate-responsive-1|image-radius |50|image-width |250|image-height |250|image-margin |20|image-padding |30|background-color |rgba(0, 146, 194, 0.5)|content-alignment ||open-in-new-tab ||image-animation |pulse|animation-durations |1|content-animation ||inner-shadow |0|inner-shadow-color |rgba(0, 146, 194, 0.3)|box-shadow ||box-shadow-color ||heading-font-size ||heading-font-color ||heading-font-familly ||heading-font-weight ||heading-underline ||heading-padding-bottom ||heading-margin-bottom ||desc-font-size ||desc-font-color ||desc-font-familly ||desc-font-weight ||desc-padding-bottom ||bottom-font-size ||bottom-font-color ||bottom-font-background ||bottom-font-familly ||bottom-font-weight ||bottom-hover-color ||bottom-hover-background ||bottom-border-radius ||bottom-padding-top-bottom ||bottom-padding-left-right ||bottom-align ||bottom-margin-left ||bottom-margin-right ||iheu-css ||button-font-size |18|button-font-color |#7e009e|button-font-background |rgba(255, 255, 255, 1)|button-hover-color |#ffffff|button-hover-background |rgba(126, 0, 158, 1)|button-border-radius |40|button-height-width |40|button-margin-right |7|iheu-directions |left_to_right|';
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

<style>
    .image-ultimate-map-absulate .squar, 
    .image-ultimate-map-absulate .squar .iheu-img, .image-ultimate-map-absulate .squar a .iheu-img,
    .image-ultimate-map-absulate .squar .iheu-img:before, .image-ultimate-map-absulate .squar a .iheu-img:before,
    .image-ultimate-map-absulate .squar .iheu-img img, .image-ultimate-map-absulate .squar a .iheu-img img,
    .image-ultimate-map-absulate .squar .iheu-info, .image-ultimate-map-absulate .squar a .iheu-info{
        border-radius: 0% !important;
        -moz-border-radius:  0% !important;
        -webkit-border-radius:  0% !important;
        transition: 0.5s;
    }
</style>

<div class="wrap">
    <?php iheu_promote_free();?>
    <div class="iheu-admin-wrapper">
        <h1>Select Style</h1>
        <p>Select Style from our Template list</p>
        <div class="iheu-admin-new-row">
            <div class="iheu-admin-row">
                <div class="iheb-admin-style-select-panel margin">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-row">
                                    <style>.image-ultimate-map-absulate{position:absolute;width:100%;height:100%;top:0;}
                                        .image-ultimate-map-absulate img{width:100%;height:100%;}
                                        .image-ultimate-map-absulate a{text-decoration:none!important;}
                                        .image-ultimate-hover-274{position:relative;width:100%;height:100%;-webkit-transition:all 0.35s ease-in-out;
                                                                  -moz-transition:all 0.35s ease-in-out;transition:all 0.35s ease-in-out;overflow:hidden;}
                                        .image-ultimate-hover-274 .iheu-img{position:absolute;top:0;bottom:0;left:0;right:0;width:100%;height:100%;}
                                        .image-ultimate-hover-274 .iheu-info{position:absolute;top:0;bottom:0;left:0;right:0;width:100%;height:100%;
                                                                             text-align:center;-webkit-backface-visibility:hidden;backface-visibility:hidden;display:table;}
                                        .image-ultimate-hover-animation-274{animation-duration:1s;}
                                        .image-ultimate-hover-274,.image-ultimate-hover-274 .iheu-img,.image-ultimate-hover-274 a .iheu-img,
                                        .image-ultimate-hover-274 .iheu-img:before,.image-ultimate-hover-274 a .iheu-img:before,
                                        .image-ultimate-hover-274 .iheu-img img,.image-ultimate-hover-274 a .iheu-img img,
                                        .image-ultimate-hover-274 .iheu-info,.image-ultimate-hover-274 a .iheu-info{
                                            border-radius:50%;
                                            -moz-border-radius:50%;
                                            -webkit-border-radius:50%;
                                            transition:0.5s;}.image-ultimate-hover-padding-274{padding:20px;}.image-ultimate-map-274{max-width:250px;width:100%;margin:0 auto;position:relative;}.image-ultimate-map-274:after{padding-bottom:100%;content:"";display:block;}.image-ultimate-hover-274 .iheu-img:before{position:absolute;display:block;content:'';width:100%;height:100%;box-shadow:inset 0 0 0 15px rgba(0,146,194,0.3);}.image-ultimate-hover-274 .iheu-img{width:100%;float:left;}.image-ultimate-hover-274 .iheu-info{background:rgba(100,194,0,0.5);opacity:0;-webkit-transition:all 0.8s ease-in-out;-moz-transition:all 0.8s ease-in-out;transition:all 0.8s ease-in-out;}.image-ultimate-hover-274 .iheu-info .iheu-data{display:table-cell;vertical-align:middle;text-align:center;padding:30px;}.image-ultimate-hover-274 .iheu-info .iheu-data a{display:inline-block;}.image-ultimate-hover-274 .iheu-info .iheu-data a:first-child{margin-right:7px}.image-ultimate-hover-274 .iheu-info .iheu-data a:hover,.image-ultimate-hover-274 .iheu-info .iheu-data a:active,.image-ultimate-hover-274 .iheu-info .iheu-data a:focus{border:none;box-shadow:none;}.image-ultimate-hover-274 .iheu-info .iheu-data .fa{background:rgba(255,255,255,1);-webkit-box-shadow:0 0 1px rgba(0,0,0,0.3);-moz-box-shadow:0 0 1px rgba(0,0,0,0.3);box-shadow:0 0 1px rgba(0,0,0,0.3);-webkit-border-radius:50%;-moz-border-radius:50%;border-radius:50%;color:#7e009e;display:inline-block;line-height:40px;font-size:18px;text-align:center;text-decoration:none;width:40px;height:40px;-webkit-transition:all 0.3s ease-in-out;-moz-transition:all 0.3s ease-in-out;transition:all 0.3s ease-in-out;}.image-ultimate-hover-274 .iheu-info .iheu-data .fa:hover{color:#ffffff;background-color:rgba(126,0,158,1);}.image-ultimate-hover-274:hover .iheu-info{opacity:1;}</style>
                                    <div class="image-ultimate-responsive-2 image-ultimate-hover-padding-274 iheu-hidden iheu-visible image-ultimate-hover-animation-274 pulse">
                                        <div class="image-ultimate-map-274">
                                            <div class="image-ultimate-map-absulate">
                                                <div class="image-ultimate-hover image-ultimate-hover-274">
                                                    <div class="iheu-img">
                                                        <img src="<?php echo $iheuimage1; ?>">
                                                    </div>
                                                    <div class="iheu-info">
                                                        <div class="iheu-data">
                                                            <a href="https://www.oxilab.org/downloads/image-hover-ultimate-pro/"><i class="fa  fa-facebook"></i></a>
                                                            <a href="https://www.oxilab.org/downloads/image-hover-ultimate-pro/"><i class="fa fa-address-book"></i></a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="image-ultimate-responsive-2 image-ultimate-hover-padding-274 iheu-hidden iheu-visible image-ultimate-hover-animation-274 pulse">
                                        <div class="image-ultimate-map-274">
                                            <div class="image-ultimate-map-absulate">
                                                <div class="image-ultimate-hover image-ultimate-hover-274 squar">
                                                    <div class="iheu-img">
                                                        <img src="<?php echo $iheuimage2; ?>">
                                                    </div>
                                                    <div class="iheu-info">
                                                        <div class="iheu-data">
                                                            <a href="https://www.oxilab.org/downloads/image-hover-ultimate-pro/"><i class="fa  fa-facebook"></i></a>
                                                            <a href="https://www.oxilab.org/downloads/image-hover-ultimate-pro/"><i class="fa fa-address-book"></i></a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div><script type="text/javascript">
                                        jQuery(document).ready(function () {
                                            jQuery(".image-ultimate-hover-padding-274").addClass("iheu-hidden").viewportChecker({
                                                classToAdd: "iheu-visible image-ultimate-hover-animation-274 pulse",
                                                offset: 100
                                            });
                                        });
                                    </script> </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 1 <span>Single Effects</span>
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <button type="button" class="btn btn-success" data-toggle="modal" data-target="#iheu-button-1-data">Select</button>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="iheu-button-1-data" >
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
                                    <input type="hidden" name="style" value="button-1">
                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                    <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-row">
                                    <style>.image-ultimate-map-absulate{position:absolute;width:100%;height:100%;top:0;}.image-ultimate-map-absulate img{width:100%;height:100%;}.image-ultimate-map-absulate a{text-decoration:none!important;}.image-ultimate-hover-281{position:relative;width:100%;height:100%;-webkit-transition:all 0.35s ease-in-out;-moz-transition:all 0.35s ease-in-out;transition:all 0.35s ease-in-out;overflow:hidden;}.image-ultimate-hover-281 .iheu-img{position:absolute;top:0;bottom:0;left:0;right:0;width:100%;height:100%;}.image-ultimate-hover-281 .iheu-info{position:absolute;top:0;bottom:0;left:0;right:0;width:100%;height:100%;text-align:center;-webkit-backface-visibility:hidden;backface-visibility:hidden;display:table;}.image-ultimate-hover-animation-281{animation-duration:1s;}.image-ultimate-hover-281,.image-ultimate-hover-281 .iheu-img,.image-ultimate-hover-281 a .iheu-img,.image-ultimate-hover-281 .iheu-img:before,.image-ultimate-hover-281 a .iheu-img:before,.image-ultimate-hover-281 .iheu-img img,.image-ultimate-hover-281 a .iheu-img img,.image-ultimate-hover-281 .iheu-info,.image-ultimate-hover-281 a .iheu-info{border-radius:50%;-moz-border-radius:50%;-webkit-border-radius:50%;transition:0.5s;}.image-ultimate-hover-padding-281{padding:20px;}.image-ultimate-map-281{max-width:250px;width:100%;margin:0 auto;position:relative;}.image-ultimate-map-281:after{padding-bottom:100%;content:"";display:block;}.image-ultimate-hover-281{overflow:hidden;}.image-ultimate-hover-281 .iheu-img:before{position:absolute;display:block;content:'';width:100%;height:100%;box-shadow:inset 0 0 0 0px rgba(0,146,194,0.3);}.image-ultimate-hover-281 .iheu-img{width:100%;float:left;}.image-ultimate-hover-281 .iheu-info{background:rgba(87,0,194,0.5);-webkit-transition:all 0.8s ease-in-out;-moz-transition:all 0.8s ease-in-out;transition:all 0.8s ease-in-out;}.image-ultimate-hover-281 .iheu-info .iheu-data{display:table-cell;vertical-align:middle;text-align:center;padding:30px;}.image-ultimate-hover-281 .iheu-info .iheu-data a{display:inline-block;}.image-ultimate-hover-281 .iheu-info .iheu-data a:first-child{margin-right:7px}.image-ultimate-hover-281 .iheu-info .iheu-data a:hover,.image-ultimate-hover-281 .iheu-info .iheu-data a:active,.image-ultimate-hover-281 .iheu-info .iheu-data a:focus{border:none;box-shadow:none;}.image-ultimate-hover-281 .iheu-info .iheu-data .fa{background:rgba(255,255,255,1);-webkit-box-shadow:0 0 1px rgba(0,0,0,0.3);-moz-box-shadow:0 0 1px rgba(0,0,0,0.3);box-shadow:0 0 1px rgba(0,0,0,0.3);-webkit-border-radius:40px;-moz-border-radius:40px;border-radius:40px;color:#7e009e;display:inline-block;line-height:40px;font-size:18px;text-align:center;text-decoration:none;width:40px;height:40px;-webkit-transition:all 0.3s ease-in-out;-moz-transition:all 0.3s ease-in-out;transition:all 0.3s ease-in-out;}.image-ultimate-hover-281 .iheu-info .iheu-data .fa:hover{color:#ffffff;background-color:rgba(126,0,158,1);}.image-ultimate-hover-281.left_to_right .iheu-info{left:-100%;top:0;height:100%;}.image-ultimate-hover-281.left_to_right:hover .iheu-info{left:0;top:0;height:100%;}.image-ultimate-hover-281.right_to_left .iheu-info{left:100%;top:0;height:100%;}.image-ultimate-hover-281.right_to_left:hover .iheu-info{left:0;top:0;height:100%;}.image-ultimate-hover-281.top_to_bottom .iheu-info{left:0;top:-100%;width:100%;}.image-ultimate-hover-281.top_to_bottom:hover .iheu-info{left:0;top:0%;width:100%;}.image-ultimate-hover-281.bottom_to_top .iheu-info{left:0;top:100%;width:100%;}.image-ultimate-hover-281.bottom_to_top:hover .iheu-info{left:0;top:0%;width:100%;}</style>
                                    <div class="image-ultimate-responsive-2 image-ultimate-hover-padding-281 iheu-hidden iheu-visible image-ultimate-hover-animation-281 pulse">
                                        <div class="image-ultimate-map-281">
                                            <div class="image-ultimate-map-absulate">
                                                <div class="image-ultimate-hover image-ultimate-hover-281 right_to_left">
                                                    <div class="iheu-img">
                                                        <img src="<?php echo $iheuimage3; ?>">
                                                    </div>
                                                    <div class="iheu-info">
                                                        <div class="iheu-data">
                                                            <a href="https://www.oxilab.org/downloads/image-hover-ultimate-pro/"><i class="fa  fa-facebook"></i></a>
                                                            <a href="https://www.oxilab.org/downloads/image-hover-ultimate-pro/"><i class="fa fa-address-book"></i></a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="image-ultimate-responsive-2 image-ultimate-hover-padding-281 iheu-hidden iheu-visible image-ultimate-hover-animation-281 pulse">
                                        <div class="image-ultimate-map-281">
                                            <div class="image-ultimate-map-absulate">
                                                <div class="image-ultimate-hover image-ultimate-hover-281 left_to_right squar">
                                                    <div class="iheu-img">
                                                        <img src="<?php echo $iheuimage4; ?>">
                                                    </div>
                                                    <div class="iheu-info">
                                                        <div class="iheu-data">
                                                            <a href="https://www.oxilab.org/downloads/image-hover-ultimate-pro/"><i class="fa  fa-facebook"></i></a>
                                                            <a href="https://www.oxilab.org/downloads/image-hover-ultimate-pro/"><i class="fa fa-address-book"></i></a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <script type="text/javascript">
                                        jQuery(document).ready(function () {
                                            jQuery(".image-ultimate-hover-padding-281").addClass("iheu-hidden").viewportChecker({
                                                classToAdd: "iheu-visible image-ultimate-hover-animation-281 pulse",
                                                offset: 100
                                            });
                                        });
                                    </script> </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 2 <span>4 Effects</span>
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                            <button type="button" class="btn btn-success" data-toggle="modal" data-target="#iheu-button-2-data">Select</button>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="iheu-button-2-data" >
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
                                    <input type="hidden" name="style" value="button-2">
                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                    <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="iheb-admin-style-select-panel margin">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-row">
                                    <style>.image-ultimate-map-absulate{position:absolute;width:100%;height:100%;top:0;}.image-ultimate-map-absulate img{width:100%;height:100%;}.image-ultimate-map-absulate a{text-decoration:none!important;}.image-ultimate-hover-284{position:relative;width:100%;height:100%;-webkit-transition:all 0.35s ease-in-out;-moz-transition:all 0.35s ease-in-out;transition:all 0.35s ease-in-out;overflow:hidden;}.image-ultimate-hover-284 .iheu-img{position:absolute;top:0;bottom:0;left:0;right:0;width:100%;height:100%;}.image-ultimate-hover-284 .iheu-info{position:absolute;top:0;bottom:0;left:0;right:0;width:100%;height:100%;text-align:center;-webkit-backface-visibility:hidden;backface-visibility:hidden;display:table;}.image-ultimate-hover-animation-284{animation-duration:1s;}.image-ultimate-hover-284,.image-ultimate-hover-284 .iheu-img,.image-ultimate-hover-284 a .iheu-img,.image-ultimate-hover-284 .iheu-img:before,.image-ultimate-hover-284 a .iheu-img:before,.image-ultimate-hover-284 .iheu-img img,.image-ultimate-hover-284 a .iheu-img img,.image-ultimate-hover-284 .iheu-info,.image-ultimate-hover-284 a .iheu-info{border-radius:50%;-moz-border-radius:50%;-webkit-border-radius:50%;transition:0.5s;}.image-ultimate-hover-padding-284{padding:20px;}.image-ultimate-map-284{max-width:250px;width:100%;margin:0 auto;position:relative;}.image-ultimate-map-284:after{padding-bottom:100%;content:"";display:block;}.image-ultimate-hover-284 .iheu-img:before{position:absolute;display:block;content:'';width:100%;height:100%;box-shadow:inset 0 0 0 0px rgba(0,146,194,0.3);}.image-ultimate-hover-284 .iheu-img{width:100%;float:left;}.image-ultimate-hover-284 .iheu-info{background:rgba(0,146,194,0.5);opacity:0;-webkit-transition:all 0.8s ease-in-out;-moz-transition:all 0.8s ease-in-out;transition:all 0.8s ease-in-out;}.image-ultimate-hover-284 .iheu-info .iheu-data{display:table-cell;vertical-align:middle;text-align:center;padding:30px;}.image-ultimate-hover-284 .iheu-info .iheu-data a{display:inline-block;-webkit-transition:all 0.3s ease-in-out;-moz-transition:all 0.3s ease-in-out;transition:all 0.3s ease-in-out;}.image-ultimate-hover-284 .iheu-info .iheu-data a:first-child{margin-right:7px;}.image-ultimate-hover-284 .iheu-info .iheu-data a:hover,.image-ultimate-hover-284 .iheu-info .iheu-data a:active,.image-ultimate-hover-284 .iheu-info .iheu-data a:focus{border:none;box-shadow:none;}.image-ultimate-hover-284 .iheu-info .iheu-data .fa{background:rgba(255,255,255,1);-webkit-box-shadow:0 0 1px rgba(0,0,0,0.3);-moz-box-shadow:0 0 1px rgba(0,0,0,0.3);box-shadow:0 0 1px rgba(0,0,0,0.3);-webkit-border-radius:50%;-moz-border-radius:50%;border-radius:50%;color:#7e009e;display:inline-block;line-height:40px;font-size:18px;text-align:center;text-decoration:none;width:40px;height:40px;-webkit-transition:all 0.3s ease-in-out;-moz-transition:all 0.3s ease-in-out;transition:all 0.3s ease-in-out;}.image-ultimate-hover-284 .iheu-info .iheu-data .fa:hover{color:#ffffff;background-color:rgba(126,0,158,1);}.image-ultimate-hover-284:hover .iheu-info{opacity:1;}.image-ultimate-hover-284.left_to_right .iheu-info .iheu-data a:first-child{transform:translateX(-100%);}.image-ultimate-hover-284.left_to_right .iheu-info .iheu-data:hover a:first-child{transform:translateX(0%);}.image-ultimate-hover-284.left_to_right .iheu-info .iheu-data a:last-child{transform:translateX(100%);}.image-ultimate-hover-284.left_to_right .iheu-info .iheu-data:hover a:last-child{transform:translateX(0%);}.image-ultimate-hover-284.right_to_left .iheu-info .iheu-data a:first-child{transform:translateX(100%);}.image-ultimate-hover-284.right_to_left .iheu-info .iheu-data:hover a:first-child{transform:translateX(0%);}.image-ultimate-hover-284.right_to_left .iheu-info .iheu-data a:last-child{transform:translateX(-100%);}.image-ultimate-hover-284.right_to_left .iheu-info .iheu-data:hover a:last-child{transform:translateX(0%);}</style>
                                    <div class="image-ultimate-responsive-2 image-ultimate-hover-padding-284 iheu-editing iheu-hidden iheu-visible image-ultimate-hover-animation-284 pulse">
                                        <div class="image-ultimate-map-284">
                                            <div class="image-ultimate-map-absulate">
                                                <div class="image-ultimate-hover image-ultimate-hover-284 left_to_right">
                                                    <div class="iheu-img">
                                                        <img src="<?php echo $iheuimage5; ?>">
                                                    </div>
                                                    <div class="iheu-info">
                                                        <div class="iheu-data">
                                                            <a href="https://www.oxilab.org/downloads/image-hover-ultimate-pro/"><i class="fa  fa-facebook"></i></a>
                                                            <a href="https://www.oxilab.org/downloads/image-hover-ultimate-pro/"><i class="fa fa-address-book"></i></a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div> 
                                    <div class="image-ultimate-responsive-2 image-ultimate-hover-padding-284 iheu-editing iheu-hidden iheu-visible image-ultimate-hover-animation-284 pulse">
                                        <div class="image-ultimate-map-284">
                                            <div class="image-ultimate-map-absulate">
                                                <div class="image-ultimate-hover image-ultimate-hover-284 right_to_left squar">
                                                    <div class="iheu-img">
                                                        <img src="<?php echo $iheuimage6; ?>">
                                                    </div>
                                                    <div class="iheu-info">
                                                        <div class="iheu-data">
                                                            <a href="https://www.oxilab.org/downloads/image-hover-ultimate-pro/"><i class="fa  fa-facebook"></i></a>
                                                            <a href="https://www.oxilab.org/downloads/image-hover-ultimate-pro/"><i class="fa fa-address-book"></i></a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div><script type="text/javascript">
                                        jQuery(document).ready(function () {
                                            jQuery(".image-ultimate-hover-padding-284").addClass("iheu-hidden").viewportChecker({
                                                classToAdd: "iheu-visible image-ultimate-hover-animation-284 pulse",
                                                offset: 100
                                            });
                                        });
                                    </script> </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 3 <span>2 Effects</span>
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                          <em>Pro only</em>
                        </div>
                    </div>
                </div>
        
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">

                                <div class="image-ultimate-row">
                                    <style>.image-ultimate-map-absulate{position:absolute;width:100%;height:100%;top:0;}.image-ultimate-map-absulate img{width:100%;height:100%;}.image-ultimate-map-absulate a{text-decoration:none!important;}.image-ultimate-hover-287{position:relative;width:100%;height:100%;-webkit-transition:all 0.35s ease-in-out;-moz-transition:all 0.35s ease-in-out;transition:all 0.35s ease-in-out;overflow:hidden;}.image-ultimate-hover-287 .iheu-img{position:absolute;top:0;bottom:0;left:0;right:0;width:100%;height:100%;}.image-ultimate-hover-287 .iheu-info{position:absolute;top:0;bottom:0;left:0;right:0;width:100%;height:100%;text-align:center;-webkit-backface-visibility:hidden;backface-visibility:hidden;display:table;}.image-ultimate-hover-animation-287{animation-duration:1s;}.image-ultimate-hover-287,.image-ultimate-hover-287 .iheu-img,.image-ultimate-hover-287 a .iheu-img,.image-ultimate-hover-287 .iheu-img:before,.image-ultimate-hover-287 a .iheu-img:before,.image-ultimate-hover-287 .iheu-img img,.image-ultimate-hover-287 a .iheu-img img,.image-ultimate-hover-287 .iheu-info,.image-ultimate-hover-287 a .iheu-info{border-radius:50%;-moz-border-radius:50%;-webkit-border-radius:50%;transition:0.5s;}.image-ultimate-hover-padding-287{padding:20px;}.image-ultimate-map-287{max-width:250px;width:100%;margin:0 auto;position:relative;}.image-ultimate-map-287:after{padding-bottom:100%;content:"";display:block;}.image-ultimate-hover-287 .iheu-img:before{position:absolute;display:block;content:'';width:100%;height:100%;box-shadow:inset 0 0 0 0px rgba(0,146,194,0.3);}.image-ultimate-hover-287 .iheu-img{width:100%;float:left;}.image-ultimate-hover-287 .iheu-info{background:rgba(0,146,194,0.5);opacity:0;-webkit-transition:all 0.8s ease-in-out;-moz-transition:all 0.8s ease-in-out;transition:all 0.8s ease-in-out;}.image-ultimate-hover-287 .iheu-info .iheu-data{display:table-cell;vertical-align:middle;text-align:center;padding:30px;}.image-ultimate-hover-287 .iheu-info .iheu-data a{display:inline-block;-webkit-transition:all 0.3s ease-in-out;-moz-transition:all 0.3s ease-in-out;transition:all 0.3s ease-in-out;}.image-ultimate-hover-287 .iheu-info .iheu-data a:first-child{margin-right:7px;}.image-ultimate-hover-287 .iheu-info .iheu-data a:hover,.image-ultimate-hover-287 .iheu-info .iheu-data a:active,.image-ultimate-hover-287 .iheu-info .iheu-data a:focus{border:none;box-shadow:none;}.image-ultimate-hover-287 .iheu-info .iheu-data .fa{background:rgba(255,255,255,1);-webkit-box-shadow:0 0 1px rgba(0,0,0,0.3);-moz-box-shadow:0 0 1px rgba(0,0,0,0.3);box-shadow:0 0 1px rgba(0,0,0,0.3);-webkit-border-radius:50%;-moz-border-radius:50%;border-radius:50%;color:#7e009e;display:inline-block;line-height:40px;font-size:18px;text-align:center;text-decoration:none;width:40px;height:40px;-webkit-transition:all 0.3s ease-in-out;-moz-transition:all 0.3s ease-in-out;transition:all 0.3s ease-in-out;}.image-ultimate-hover-287 .iheu-info .iheu-data .fa:hover{color:#ffffff;background-color:rgba(126,0,158,1);}.image-ultimate-hover-287:hover .iheu-info{opacity:1;}.image-ultimate-hover-287.left_to_right .iheu-info .iheu-data a{-webkit-transform:scale(1.5);-moz-transform:scale(1.5);-ms-transform:scale(1.5);-o-transform:scale(1.5);transform:scale(1.5);opacity:0;}.image-ultimate-hover-287.left_to_right .iheu-info .iheu-data:hover a{-webkit-transform:scale(1);-moz-transform:scale(1);-ms-transform:scale(1);-o-transform:scale(1);transform:scale(1);opacity:1;}.image-ultimate-hover-287.right_to_left .iheu-info .iheu-data a{-webkit-transform:scale(0.5);-moz-transform:scale(0.5);-ms-transform:scale(0.5);-o-transform:scale(0.5);transform:scale(0.5);opacity:0;}.image-ultimate-hover-287.right_to_left .iheu-info .iheu-data:hover a{-webkit-transform:scale(1);-moz-transform:scale(1);-ms-transform:scale(1);-o-transform:scale(1);transform:scale(1);opacity:1;}</style>
                                    <div class="image-ultimate-responsive-2 image-ultimate-hover-padding-287 iheu-hidden iheu-visible image-ultimate-hover-animation-287 pulse">
                                        <div class="image-ultimate-map-287">
                                            <div class="image-ultimate-map-absulate">
                                                <div class="image-ultimate-hover image-ultimate-hover-287 left_to_right">
                                                    <div class="iheu-img">
                                                        <img src="<?php echo $iheuimage1; ?>">
                                                    </div>
                                                    <div class="iheu-info">
                                                        <div class="iheu-data">
                                                            <a href="https://www.oxilab.org/downloads/image-hover-ultimate-pro/"><i class="fa  fa-facebook"></i></a>
                                                            <a href="https://www.oxilab.org/downloads/image-hover-ultimate-pro/"><i class="fa fa-address-book"></i></a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="image-ultimate-responsive-2 image-ultimate-hover-padding-287 iheu-hidden iheu-visible image-ultimate-hover-animation-287 pulse">
                                        <div class="image-ultimate-map-287">
                                            <div class="image-ultimate-map-absulate">
                                                <div class="image-ultimate-hover image-ultimate-hover-287 right_to_left squar">
                                                    <div class="iheu-img">
                                                        <img src="<?php echo $iheuimage2; ?>">
                                                    </div>
                                                    <div class="iheu-info">
                                                        <div class="iheu-data">
                                                            <a href="https://www.oxilab.org/downloads/image-hover-ultimate-pro/"><i class="fa  fa-facebook"></i></a>
                                                            <a href="https://www.oxilab.org/downloads/image-hover-ultimate-pro/"><i class="fa fa-address-book"></i></a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div><script type="text/javascript">
                                        jQuery(document).ready(function () {
                                            jQuery(".image-ultimate-hover-padding-287").addClass("iheu-hidden").viewportChecker({
                                                classToAdd: "iheu-visible image-ultimate-hover-animation-287 pulse",
                                                offset: 100
                                            });
                                        });
                                    </script> </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 4 <span>2 Effects</span>
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                        <em>Pro only</em>
                        </div>
                    </div>
                </div>
           
                <div class="iheb-admin-style-select-panel margin">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-row">
                                    <style>.image-ultimate-map-absulate{position:absolute;width:100%;height:100%;top:0;}.image-ultimate-map-absulate img{width:100%;height:100%;}.image-ultimate-map-absulate a{text-decoration:none!important;}.image-ultimate-hover-290{position:relative;width:100%;height:100%;-webkit-transition:all 0.35s ease-in-out;-moz-transition:all 0.35s ease-in-out;transition:all 0.35s ease-in-out;overflow:hidden;}.image-ultimate-hover-290 .iheu-img{position:absolute;top:0;bottom:0;left:0;right:0;width:100%;height:100%;}.image-ultimate-hover-290 .iheu-info{position:absolute;top:0;bottom:0;left:0;right:0;width:100%;height:100%;text-align:center;-webkit-backface-visibility:hidden;backface-visibility:hidden;display:table;}.image-ultimate-hover-animation-290{animation-duration:1s;}.image-ultimate-hover-290,.image-ultimate-hover-290 .iheu-img,.image-ultimate-hover-290 a .iheu-img,.image-ultimate-hover-290 .iheu-img:before,.image-ultimate-hover-290 a .iheu-img:before,.image-ultimate-hover-290 .iheu-img img,.image-ultimate-hover-290 a .iheu-img img,.image-ultimate-hover-290 .iheu-info,.image-ultimate-hover-290 a .iheu-info{border-radius:50%;-moz-border-radius:50%;-webkit-border-radius:50%;transition:0.5s;}.image-ultimate-hover-padding-290{padding:20px;}.image-ultimate-map-290{max-width:250px;width:100%;margin:0 auto;position:relative;}.image-ultimate-map-290:after{padding-bottom:100%;content:"";display:block;}.image-ultimate-hover-290 .iheu-img:before{position:absolute;display:block;content:'';width:100%;height:100%;box-shadow:inset 0 0 0 0px rgba(0,146,194,0.3);}.image-ultimate-hover-290 .iheu-img{width:100%;float:left;}.image-ultimate-hover-290 .iheu-info{background:rgba(0,146,194,0.5);opacity:0;-webkit-transition:all 0.8s ease-in-out;-moz-transition:all 0.8s ease-in-out;transition:all 0.8s ease-in-out;}.image-ultimate-hover-290 .iheu-info .iheu-data{display:table-cell;vertical-align:middle;text-align:center;padding:30px;}.image-ultimate-hover-290 .iheu-info .iheu-data a{display:inline-block;-webkit-transition:all 0.3s ease-in-out;-moz-transition:all 0.3s ease-in-out;transition:all 0.3s ease-in-out;}.image-ultimate-hover-290 .iheu-info .iheu-data a:first-child{margin-right:7px;}.image-ultimate-hover-290 .iheu-info .iheu-data a:hover,.image-ultimate-hover-290 .iheu-info .iheu-data a:active,.image-ultimate-hover-290 .iheu-info .iheu-data a:focus{border:none;box-shadow:none;}.image-ultimate-hover-290 .iheu-info .iheu-data .fa{background:rgba(255,255,255,1);-webkit-box-shadow:0 0 1px rgba(0,0,0,0.3);-moz-box-shadow:0 0 1px rgba(0,0,0,0.3);box-shadow:0 0 1px rgba(0,0,0,0.3);-webkit-border-radius:50%;-moz-border-radius:50%;border-radius:50%;color:#7e009e;display:inline-block;line-height:40px;font-size:18px;text-align:center;text-decoration:none;width:40px;height:40px;-webkit-transition:all 0.3s ease-in-out;-moz-transition:all 0.3s ease-in-out;transition:all 0.3s ease-in-out;}.image-ultimate-hover-290 .iheu-info .iheu-data .fa:hover{color:#ffffff;background-color:rgba(126,0,158,1);}.image-ultimate-hover-290:hover .iheu-info{opacity:1;}.image-ultimate-hover-290.left_to_right .iheu-info .iheu-data a:first-child{-webkit-transform-origin:165% 50%;-moz-transform-origin:165% 50%;-ms-transform-origin:165% 50%;-o-transform-origin:165% 50%;transform-origin:165% 50%;-webkit-transform:rotateZ(0deg) scale(0);-moz-transform:rotateZ(0deg) scale(0);-ms-transform:rotateZ(0deg) scale(0);-o-transform:rotateZ(0deg) scale(0);transform:rotateZ(0deg) scale(0);}.image-ultimate-hover-290.left_to_right .iheu-info .iheu-data:hover a:first-child{webkit-transform:rotateZ(360deg) scale(1);-moz-transform:rotateZ(360deg) scale(1);-ms-transform:rotateZ(360deg) scale(1);-o-transform:rotateZ(360deg) scale(1);transform:rotateZ(360deg) scale(1);}.image-ultimate-hover-290.left_to_right .iheu-info .iheu-data a:last-child{-webkit-transform:scale(0);-moz-transform:scale(0);-ms-transform:scale(0);-o-transform:scale(0);transform:scale(0);}.image-ultimate-hover-290.left_to_right .iheu-info .iheu-data:hover a:last-child{-webkit-transform:scale(1);-moz-transform:scale(1);-ms-transform:scale(1);-o-transform:scale(1);transform:scale(1);}.image-ultimate-hover-290.right_to_left .iheu-info .iheu-data a:first-child{-webkit-transform:scale(0);-moz-transform:scale(0);-ms-transform:scale(0);-o-transform:scale(0);transform:scale(0);}.image-ultimate-hover-290.right_to_left .iheu-info .iheu-data:hover a:first-child{-webkit-transform:scale(1);-moz-transform:scale(1);-ms-transform:scale(1);-o-transform:scale(1);transform:scale(1);}.image-ultimate-hover-290.right_to_left .iheu-info .iheu-data a:last-child{-webkit-transform-origin:-65% 50%;-moz-transform-origin:-65% 50%;-ms-transform-origin:-65% 50%;-o-transform-origin:-65% 50%;transform-origin:-65% 50%;-webkit-transform:rotateZ(0deg) scale(0);-moz-transform:rotateZ(0deg) scale(0);-ms-transform:rotateZ(0deg) scale(0);-o-transform:rotateZ(0deg) scale(0);transform:rotateZ(0deg) scale(0);}.image-ultimate-hover-290.right_to_left .iheu-info .iheu-data:hover a:last-child{-webkit-transform:rotateZ(360deg) scale(1);-moz-transform:rotateZ(360deg) scale(1);-ms-transform:rotateZ(360deg) scale(1);-o-transform:rotateZ(360deg) scale(1);transform:rotateZ(360deg) scale(1);}.image-ultimate-hover-290.top_to_bottom .iheu-info .iheu-data a:first-child{-webkit-transform-origin:105% 50%;-moz-transform-origin:105% 50%;-ms-transform-origin:105% 50%;-o-transform-origin:105% 50%;transform-origin:105% 50%;-webkit-transform:rotateZ(360deg) scale(0);-moz-transform:rotateZ(360deg) scale(0);-ms-transform:rotateZ(360deg) scale(0);-o-transform:rotateZ(360deg) scale(0);transform:rotateZ(360deg) scale(0);}.image-ultimate-hover-290.top_to_bottom .iheu-info .iheu-data:hover a:first-child{-webkit-transform:rotateZ(0deg) scale(1);-moz-transform:rotateZ(0deg) scale(1);-ms-transform:rotateZ(0deg) scale(1);-o-transform:rotateZ(0deg) scale(1);transform:rotateZ(0deg) scale(1);}.image-ultimate-hover-290.top_to_bottom .iheu-info .iheu-data a:last-child{-webkit-transform-origin:-5% 50%;-moz-transform-origin:-5% 50%;-ms-transform-origin:-5% 50%;-o-transform-origin:-5% 50%;transform-origin:-5% 50%;-webkit-transform:rotateZ(360deg) scale(0);-moz-transform:rotateZ(360deg) scale(0);-ms-transform:rotateZ(360deg) scale(0);-o-transform:rotateZ(360deg) scale(0);transform:rotateZ(360deg) scale(0);}.image-ultimate-hover-290.top_to_bottom .iheu-info .iheu-data:hover a:last-child{-webkit-transform:rotateZ(0deg) scale(1);-moz-transform:rotateZ(0deg) scale(1);-ms-transform:rotateZ(0deg) scale(1);-o-transform:rotateZ(0deg) scale(1);transform:rotateZ(0deg) scale(1);}</style>
                                    <div class="image-ultimate-responsive-2 image-ultimate-hover-padding-290 iheu-hidden iheu-visible image-ultimate-hover-animation-290 pulse">
                                        <div class="image-ultimate-map-290">
                                            <div class="image-ultimate-map-absulate">
                                                <div class="image-ultimate-hover image-ultimate-hover-290 right_to_left">
                                                    <div class="iheu-img">
                                                        <img src="<?php echo $iheuimage3; ?>">
                                                    </div>
                                                    <div class="iheu-info">
                                                        <div class="iheu-data">
                                                            <a href="https://www.oxilab.org/downloads/image-hover-ultimate-pro/"><i class="fa  fa-facebook"></i></a>
                                                            <a href="https://www.oxilab.org/downloads/image-hover-ultimate-pro/"><i class="fa fa-address-book"></i></a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div> 
                                    <div class="image-ultimate-responsive-2 image-ultimate-hover-padding-290 iheu-hidden iheu-visible image-ultimate-hover-animation-290 pulse">
                                        <div class="image-ultimate-map-290">
                                            <div class="image-ultimate-map-absulate">
                                                <div class="image-ultimate-hover image-ultimate-hover-290 left_to_right squar">
                                                    <div class="iheu-img">
                                                        <img src="<?php echo $iheuimage4; ?>">
                                                    </div>
                                                    <div class="iheu-info">
                                                        <div class="iheu-data">
                                                            <a href="https://www.oxilab.org/downloads/image-hover-ultimate-pro/"><i class="fa  fa-facebook"></i></a>
                                                            <a href="https://www.oxilab.org/downloads/image-hover-ultimate-pro/"><i class="fa fa-address-book"></i></a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div> <script type="text/javascript">
                                        jQuery(document).ready(function () {
                                            jQuery(".image-ultimate-hover-padding-290").addClass("iheu-hidden").viewportChecker({
                                                classToAdd: "iheu-visible image-ultimate-hover-animation-290 pulse",
                                                offset: 100
                                            });
                                        });
                                    </script> </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 5 <span>3 Effects</span>
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                        <em>Pro only</em> 
                        </div>
                    </div>
                </div>
          
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">

                                <div class="image-ultimate-row">
                                    <style>.image-ultimate-map-absulate{position:absolute;width:100%;height:100%;top:0;}.image-ultimate-map-absulate img{width:100%;height:100%;}.image-ultimate-map-absulate a{text-decoration:none!important;}.image-ultimate-hover-293{position:relative;width:100%;height:100%;-webkit-transition:all 0.35s ease-in-out;-moz-transition:all 0.35s ease-in-out;transition:all 0.35s ease-in-out;overflow:hidden;}.image-ultimate-hover-293 .iheu-img{position:absolute;top:0;bottom:0;left:0;right:0;width:100%;height:100%;}.image-ultimate-hover-293 .iheu-info{position:absolute;top:0;bottom:0;left:0;right:0;width:100%;height:100%;text-align:center;-webkit-backface-visibility:hidden;backface-visibility:hidden;display:table;}.image-ultimate-hover-animation-293{animation-duration:1s;}.image-ultimate-hover-293,.image-ultimate-hover-293 .iheu-img,.image-ultimate-hover-293 a .iheu-img,.image-ultimate-hover-293 .iheu-img:before,.image-ultimate-hover-293 a .iheu-img:before,.image-ultimate-hover-293 .iheu-img img,.image-ultimate-hover-293 a .iheu-img img,.image-ultimate-hover-293 .iheu-info,.image-ultimate-hover-293 a .iheu-info{border-radius:50%;-moz-border-radius:50%;-webkit-border-radius:50%;transition:0.5s;}.image-ultimate-hover-padding-293{padding:20px;}.image-ultimate-map-293{max-width:250px;width:100%;margin:0 auto;position:relative;}.image-ultimate-map-293:after{padding-bottom:100%;content:"";display:block;}.image-ultimate-hover-293 .iheu-img:before{position:absolute;display:block;content:'';width:100%;height:100%;box-shadow:inset 0 0 0 0px rgba(0,146,194,0.3);}.image-ultimate-hover-293 .iheu-img{width:100%;float:left;}.image-ultimate-hover-293 .iheu-info{background:rgba(0,146,194,0.5);opacity:0;-webkit-transition:all 0.8s ease-in-out;-moz-transition:all 0.8s ease-in-out;transition:all 0.8s ease-in-out;}.image-ultimate-hover-293 .iheu-info .iheu-data{display:table-cell;vertical-align:middle;text-align:center;padding:30px;}.image-ultimate-hover-293 .iheu-info .iheu-data a{display:inline-block;-webkit-transition:all 0.3s ease-in-out;-moz-transition:all 0.3s ease-in-out;transition:all 0.3s ease-in-out;}.image-ultimate-hover-293 .iheu-info .iheu-data a:first-child{margin-right:7px;}.image-ultimate-hover-293 .iheu-info .iheu-data a:hover,.image-ultimate-hover-293 .iheu-info .iheu-data a:active,.image-ultimate-hover-293 .iheu-info .iheu-data a:focus{border:none;box-shadow:none;}.image-ultimate-hover-293 .iheu-info .iheu-data .fa{background:rgba(255,255,255,1);-webkit-box-shadow:0 0 1px rgba(0,0,0,0.3);-moz-box-shadow:0 0 1px rgba(0,0,0,0.3);box-shadow:0 0 1px rgba(0,0,0,0.3);-webkit-border-radius:50%;-moz-border-radius:50%;border-radius:50%;color:#7e009e;display:inline-block;line-height:40px;font-size:18px;text-align:center;text-decoration:none;width:40px;height:40px;-webkit-transition:all 0.3s ease-in-out;-moz-transition:all 0.3s ease-in-out;transition:all 0.3s ease-in-out;}.image-ultimate-hover-293 .iheu-info .iheu-data .fa:hover{color:#ffffff;background-color:rgba(126,0,158,1);}.image-ultimate-hover-293:hover .iheu-info{opacity:1;}.image-ultimate-hover-293.left_to_right .iheu-info .iheu-data a:first-child{-webkit-transform:translateX(-900%);-moz-transform:translateX(-900%);-ms-transform:translateX(-900%);-o-transform:translateX(-900%);transform:translateX(-900%);}.image-ultimate-hover-293.left_to_right .iheu-info .iheu-data:hover a:first-child{-webkit-transform:translateX(0%);-moz-transform:translateX(0%);-ms-transform:translateX(0%);-o-transform:translateX(0%);transform:translateX(0%);}.image-ultimate-hover-293.left_to_right .iheu-info .iheu-data a:last-child{-webkit-transform:translateX(900%);-moz-transform:translateX(900%);-ms-transform:translateX(900%);-o-transform:translateX(900%);transform:translateX(900%);}.image-ultimate-hover-293.left_to_right .iheu-info .iheu-data:hover a:last-child{-webkit-transform:translateX(0%);-moz-transform:translateX(0%);-ms-transform:translateX(0%);-o-transform:translateX(0%);transform:translateX(0%);}.image-ultimate-hover-293.right_to_left .iheu-info .iheu-data a:first-child{-webkit-transform-origin:-190% 50%;-moz-transform-origin:-190% 50%;-ms-transform-origin:-190% 50%;-o-transform-origin:-190% 50%;transform-origin:-190% 50%;webkit-transform:rotateZ(180deg);-moz-transform:rotateZ(180deg);-ms-transform:rotateZ(180deg);-o-transform:rotateZ(180deg);transform:rotateZ(180deg);}.image-ultimate-hover-293.right_to_left .iheu-info .iheu-data:hover a:first-child{-webkit-transform:rotateZ(0deg);-moz-transform:rotateZ(0deg);-ms-transform:rotateZ(0deg);-o-transform:rotateZ(0deg);transform:rotateZ(0deg);}.image-ultimate-hover-293.right_to_left .iheu-info .iheu-data a:last-child{-webkit-transform-origin:300% 50%;-moz-transform-origin:300% 50%;-ms-transform-origin:300% 50%;-o-transform-origin:300% 50%;transform-origin:300% 50%;-webkit-transform:rotateZ(180deg);-moz-transform:rotateZ(180deg);-ms-transform:rotateZ(180deg);-o-transform:rotateZ(180deg);transform:rotateZ(180deg);}.image-ultimate-hover-293.right_to_left .iheu-info .iheu-data:hover a:last-child{-webkit-transform:rotateZ(0deg);-moz-transform:rotateZ(0deg);-ms-transform:rotateZ(0deg);-o-transform:rotateZ(0deg);transform:rotateZ(0deg);}.image-ultimate-hover-293.top_to_bottom .iheu-info .iheu-data a:first-child{-webkit-transform:translateY(-900%);-moz-transform:translateY(-900%);-ms-transform:translateY(-900%);-o-transform:translateY(-900%);transform:translateY(-900%);}.image-ultimate-hover-293.top_to_bottom .iheu-info .iheu-data:hover a:first-child{-webkit-transform:translateY(0%);-moz-transform:translateY(0%);-ms-transform:translateY(0%);-o-transform:translateY(0%);transform:translateY(0%);}.image-ultimate-hover-293.top_to_bottom .iheu-info .iheu-data a:last-child{-webkit-transform:translateY(900%);-moz-transform:translateY(900%);-ms-transform:translateY(900%);-o-transform:translateY(900%);transform:translateY(900%);}.image-ultimate-hover-293.top_to_bottom .iheu-info .iheu-data:hover a:last-child{-webkit-transform:translateY(0%);-moz-transform:translateY(0%);-ms-transform:translateY(0%);-o-transform:translateY(0%);transform:translateY(0%);}.image-ultimate-hover-293.bottom_to_top .iheu-info .iheu-data a:first-child{-webkit-transform-origin:50% -110%;-moz-transform-origin:50% -110%;-ms-transform-origin:50% -110%;-o-transform-origin:50% -110%;transform-origin:50% -110%;-webkit-transform:rotateZ(180deg);-moz-transform:rotateZ(180deg);-ms-transform:rotateZ(180deg);-o-transform:rotateZ(180deg);transform:rotateZ(180deg);}.image-ultimate-hover-293.bottom_to_top .iheu-info .iheu-data:hover a:first-child{-webkit-transform:rotateZ(0deg);-moz-transform:rotateZ(0deg);-ms-transform:rotateZ(0deg);-o-transform:rotateZ(0deg);transform:rotateZ(0deg);}.image-ultimate-hover-293.bottom_to_top .iheu-info .iheu-data a:last-child{-webkit-transform-origin:50% 210%;-moz-transform-origin:50% 210%;-ms-transform-origin:50% 210%;-o-transform-origin:50% 210%;transform-origin:50% 210%;-webkit-transform:rotateZ(180deg);-moz-transform:rotateZ(180deg);-ms-transform:rotateZ(180deg);-o-transform:rotateZ(180deg);transform:rotateZ(180deg);}.image-ultimate-hover-293.bottom_to_top .iheu-info .iheu-data:hover a:last-child{-webkit-transform:rotateZ(0deg);-moz-transform:rotateZ(0deg);-ms-transform:rotateZ(0deg);-o-transform:rotateZ(0deg);transform:rotateZ(0deg);}</style>
                                    <div class="image-ultimate-responsive-2 image-ultimate-hover-padding-293 iheu-hidden iheu-visible image-ultimate-hover-animation-293 pulse">
                                        <div class="image-ultimate-map-293">
                                            <div class="image-ultimate-map-absulate">
                                                <div class="image-ultimate-hover image-ultimate-hover-293 top_to_bottom">
                                                    <div class="iheu-img">
                                                        <img src="<?php echo $iheuimage5; ?>">
                                                    </div>
                                                    <div class="iheu-info">
                                                        <div class="iheu-data">
                                                            <a href="#"><i class="fa  fa-facebook"></i></a>
                                                            <a href="#"><i class="fa fa-address-book"></i></a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="image-ultimate-responsive-2 image-ultimate-hover-padding-293 iheu-hidden iheu-visible image-ultimate-hover-animation-293 pulse">
                                        <div class="image-ultimate-map-293">
                                            <div class="image-ultimate-map-absulate">
                                                <div class="image-ultimate-hover image-ultimate-hover-293 bottom_to_top squar">
                                                    <div class="iheu-img">
                                                        <img src="<?php echo $iheuimage6; ?>">
                                                    </div>
                                                    <div class="iheu-info">
                                                        <div class="iheu-data">
                                                            <a href="#"><i class="fa  fa-facebook"></i></a>
                                                            <a href="#"><i class="fa fa-address-book"></i></a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div><script type="text/javascript">
                                        jQuery(document).ready(function () {
                                            jQuery(".image-ultimate-hover-padding-293").addClass("iheu-hidden").viewportChecker({
                                                classToAdd: "iheu-visible image-ultimate-hover-animation-293 pulse",
                                                offset: 100
                                            });
                                        });
                                    </script> </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Button Effects 6 <span>4 Layout</span>
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                        <em>Pro only</em>
                        </div>
                    </div>
                </div>
             
                <div class="iheb-admin-style-select-panel margin">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-row">
                                    <style>.image-ultimate-map-absulate{position:absolute;width:100%;height:100%;top:0;}.image-ultimate-map-absulate img{width:100%;height:100%;}.image-ultimate-map-absulate a{text-decoration:none!important;}.image-ultimate-hover-298{position:relative;width:100%;height:100%;-webkit-transition:all 0.35s ease-in-out;-moz-transition:all 0.35s ease-in-out;transition:all 0.35s ease-in-out;overflow:hidden;}.image-ultimate-hover-298 .iheu-img{position:absolute;top:0;bottom:0;left:0;right:0;width:100%;height:100%;}.image-ultimate-hover-298 .iheu-info{position:absolute;top:0;bottom:0;left:0;right:0;width:100%;height:100%;text-align:center;-webkit-backface-visibility:hidden;backface-visibility:hidden;display:table;}.image-ultimate-hover-animation-298{animation-duration:1s;}
                                        .image-ultimate-hover-298,.image-ultimate-hover-298 .iheu-img,.image-ultimate-hover-298 a .iheu-img,
                                        .image-ultimate-hover-298 .iheu-img:before,.image-ultimate-hover-298 a .iheu-img:before,
                                        .image-ultimate-hover-298 .iheu-img img,.image-ultimate-hover-298 a .iheu-img img,.image-ultimate-hover-298 .iheu-info,
                                        .image-ultimate-hover-298 a .iheu-info{border-radius:50%;-moz-border-radius:50%;-webkit-border-radius:50%;transition:0.5s;}.image-ultimate-hover-padding-298{padding:20px;}.image-ultimate-map-298{max-width:250px;width:100%;margin:0 auto;position:relative;}.image-ultimate-map-298:after{padding-bottom:100%;content:"";display:block;}.image-ultimate-hover-298 .iheu-img:before{position:absolute;display:block;content:'';width:100%;height:100%;box-shadow:inset 0 0 0 0px rgba(0,146,194,0.3);}.image-ultimate-hover-298 .iheu-img{width:100%;float:left;}.image-ultimate-hover-298 .iheu-info{background:rgba(0,146,194,0.5);opacity:0;-webkit-transition:all 0.8s ease-in-out;-moz-transition:all 0.8s ease-in-out;transition:all 0.8s ease-in-out;}.image-ultimate-hover-298 .iheu-info .iheu-data{display:table-cell;vertical-align:middle;text-align:center;padding:30px;}.image-ultimate-hover-298 .iheu-info .iheu-data a{display:inline-block;-webkit-transition:all 0.3s ease-in-out;-moz-transition:all 0.3s ease-in-out;transition:all 0.3s ease-in-out;}.image-ultimate-hover-298 .iheu-info .iheu-data a:first-child{margin-right:7px;}.image-ultimate-hover-298 .iheu-info .iheu-data a:hover,.image-ultimate-hover-298 .iheu-info .iheu-data a:active,.image-ultimate-hover-298 .iheu-info .iheu-data a:focus{border:none;box-shadow:none;}.image-ultimate-hover-298 .iheu-info .iheu-data .fa{background:rgba(255,255,255,1);-webkit-box-shadow:0 0 1px rgba(0,0,0,0.3);-moz-box-shadow:0 0 1px rgba(0,0,0,0.3);box-shadow:0 0 1px rgba(0,0,0,0.3);-webkit-border-radius:50%;-moz-border-radius:50%;border-radius:50%;color:#7e009e;display:inline-block;line-height:40px;font-size:18px;text-align:center;text-decoration:none;width:40px;height:40px;-webkit-transition:all 0.3s ease-in-out;-moz-transition:all 0.3s ease-in-out;transition:all 0.3s ease-in-out;}.image-ultimate-hover-298 .iheu-info .iheu-data .fa:hover{color:#ffffff;background-color:rgba(126,0,158,1);}.image-ultimate-hover-298:hover .iheu-info{opacity:1;}.image-ultimate-hover-298.left_to_right .iheu-info .iheu-data a{-webkit-transform:rotateZ(360deg);-moz-transform:rotateZ(360deg);-ms-transform:rotateZ(360deg);-o-transform:rotateZ(360deg);transform:rotateZ(360deg);}.image-ultimate-hover-298.left_to_right .iheu-info .iheu-data:hover a{-webkit-transform:rotateZ(0deg);-moz-transform:rotateZ(0deg);-ms-transform:rotateZ(0deg);-o-transform:rotateZ(0deg);transform:rotateZ(0deg);}.image-ultimate-hover-298.right_to_left .iheu-info .iheu-data a{-webkit-transform:rotateZ(-360deg);-moz-transform:rotateZ(-360deg);-ms-transform:rotateZ(-360deg);-o-transform:rotateZ(-360deg);transform:rotateZ(-360deg);}.image-ultimate-hover-298.right_to_left .iheu-info .iheu-data:hover a{-webkit-transform:rotateZ(0deg);-moz-transform:rotateZ(0deg);-ms-transform:rotateZ(0deg);-o-transform:rotateZ(0deg);transform:rotateZ(0deg);}</style>
                                    <div class="image-ultimate-responsive-2 image-ultimate-hover-padding-298 iheu-hidden iheu-visible image-ultimate-hover-animation-298 pulse">
                                        <div class="image-ultimate-map-298">
                                            <div class="image-ultimate-map-absulate">
                                                <div class="image-ultimate-hover image-ultimate-hover-298 left_to_right">
                                                    <div class="iheu-img">
                                                        <img src="<?php echo $iheuimage1; ?>">
                                                    </div>
                                                    <div class="iheu-info">
                                                        <div class="iheu-data">
                                                            <a href="#"><i class="fa  fa-facebook"></i></a>
                                                            <a href="#"><i class="fa fa-address-book"></i></a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="image-ultimate-responsive-2 image-ultimate-hover-padding-298 iheu-hidden iheu-visible image-ultimate-hover-animation-298 pulse">
                                        <div class="image-ultimate-map-298">
                                            <div class="image-ultimate-map-absulate">
                                                <div class="image-ultimate-hover image-ultimate-hover-298 right_to_left squar">
                                                    <div class="iheu-img">
                                                        <img src="<?php echo $iheuimage2; ?>">
                                                    </div>
                                                    <div class="iheu-info">
                                                        <div class="iheu-data">
                                                            <a href="#"><i class="fa  fa-facebook"></i></a>
                                                            <a href="#"><i class="fa fa-address-book"></i></a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div><script type="text/javascript">
                                        jQuery(document).ready(function () {
                                            jQuery(".image-ultimate-hover-padding-298").addClass("iheu-hidden").viewportChecker({
                                                classToAdd: "iheu-visible image-ultimate-hover-animation-298 pulse",
                                                offset: 100
                                            });
                                        });
                                    </script> </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Button Effects 7 <span>2 Layout</span>
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                        <em>Pro only</em>
                        </div>
                    </div>
                </div>
             
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <div class="image-ultimate-row">
                                    <style>.image-ultimate-map-absulate{position:absolute;width:100%;height:100%;top:0;}.image-ultimate-map-absulate img{width:100%;height:100%;}.image-ultimate-map-absulate a{text-decoration:none!important;}.image-ultimate-hover-301{position:relative;width:100%;height:100%;-webkit-transition:all 0.35s ease-in-out;-moz-transition:all 0.35s ease-in-out;transition:all 0.35s ease-in-out;overflow:hidden;}.image-ultimate-hover-301 .iheu-img{position:absolute;top:0;bottom:0;left:0;right:0;width:100%;height:100%;}.image-ultimate-hover-301 .iheu-info{position:absolute;top:0;bottom:0;left:0;right:0;width:100%;height:100%;text-align:center;-webkit-backface-visibility:hidden;backface-visibility:hidden;display:table;}.image-ultimate-hover-animation-301{animation-duration:1s;}.image-ultimate-hover-301,.image-ultimate-hover-301 .iheu-img,.image-ultimate-hover-301 a .iheu-img,.image-ultimate-hover-301 .iheu-img:before,.image-ultimate-hover-301 a .iheu-img:before,.image-ultimate-hover-301 .iheu-img img,.image-ultimate-hover-301 a .iheu-img img,.image-ultimate-hover-301 .iheu-info,.image-ultimate-hover-301 a .iheu-info{border-radius:50%;-moz-border-radius:50%;-webkit-border-radius:50%;transition:0.5s;}.image-ultimate-hover-padding-301{padding:20px;}.image-ultimate-map-301{max-width:250px;width:100%;margin:0 auto;position:relative;}.image-ultimate-map-301:after{padding-bottom:100%;content:"";display:block;}.image-ultimate-hover-301 .iheu-img:before{position:absolute;display:block;content:'';width:100%;height:100%;box-shadow:inset 0 0 0 0px rgba(0,146,194,0.3);}.image-ultimate-hover-301 .iheu-img{width:100%;float:left;}.image-ultimate-hover-301 .iheu-info{background:rgba(0,146,194,0.5);opacity:0;-webkit-transition:all 0.8s ease-in-out;-moz-transition:all 0.8s ease-in-out;transition:all 0.8s ease-in-out;}.image-ultimate-hover-301 .iheu-info .iheu-data{display:table-cell;vertical-align:middle;text-align:center;padding:30px;}.image-ultimate-hover-301 .iheu-info .iheu-data a{display:inline-block;-webkit-transition:all 0.3s ease-in-out;-moz-transition:all 0.3s ease-in-out;transition:all 0.3s ease-in-out;}.image-ultimate-hover-301 .iheu-info .iheu-data a:first-child{margin-right:7px;}.image-ultimate-hover-301 .iheu-info .iheu-data a:hover,.image-ultimate-hover-301 .iheu-info .iheu-data a:active,.image-ultimate-hover-301 .iheu-info .iheu-data a:focus{border:none;box-shadow:none;}.image-ultimate-hover-301 .iheu-info .iheu-data .fa{background:rgba(255,255,255,1);-webkit-box-shadow:0 0 1px rgba(0,0,0,0.3);-moz-box-shadow:0 0 1px rgba(0,0,0,0.3);box-shadow:0 0 1px rgba(0,0,0,0.3);-webkit-border-radius:50%;-moz-border-radius:50%;border-radius:50%;color:#7e009e;display:inline-block;line-height:40px;font-size:18px;text-align:center;text-decoration:none;width:40px;height:40px;-webkit-transition:all 0.3s ease-in-out;-moz-transition:all 0.3s ease-in-out;transition:all 0.3s ease-in-out;}.image-ultimate-hover-301 .iheu-info .iheu-data .fa:hover{color:#ffffff;background-color:rgba(126,0,158,1);}.image-ultimate-hover-301:hover .iheu-info{opacity:1;}.image-ultimate-hover-301.left_to_right .iheu-info .iheu-data a{webkit-transform:scaleX(0);-moz-transform:scaleX(0);-ms-transform:scaleX(0);-o-transform:scaleX(0);transform:scaleX(0);}.image-ultimate-hover-301.left_to_right .iheu-info .iheu-data:hover a{-webkit-transform:scaleX(1);-moz-transform:scaleX(1);-ms-transform:scaleX(1);-o-transform:scaleX(1);transform:scaleX(1);}.image-ultimate-hover-301.top_to_bottom .iheu-info .iheu-data a{-webkit-transform:scaleY(0);-moz-transform:scaleY(0);-ms-transform:scaleY(0);-o-transform:scaleY(0);transform:scaleY(0);}.image-ultimate-hover-301.top_to_bottom .iheu-info .iheu-data:hover a{-webkit-transform:scaleY(1);-moz-transform:scaleY(1);-ms-transform:scaleY(1);-o-transform:scaleY(1);transform:scaleY(1);}</style>
                                    <div class="image-ultimate-responsive-2 image-ultimate-hover-padding-301 iheu-hidden iheu-visible image-ultimate-hover-animation-301 pulse">
                                        <div class="image-ultimate-map-301">
                                            <div class="image-ultimate-map-absulate">
                                                <div class="image-ultimate-hover image-ultimate-hover-301 left_to_right">
                                                    <div class="iheu-img">
                                                        <img src="<?php echo $iheuimage5; ?>">
                                                    </div>
                                                    <div class="iheu-info">
                                                        <div class="iheu-data">
                                                            <a href="#"><i class="fa  fa-facebook"></i></a>
                                                            <a href="#"><i class="fa fa-address-book"></i></a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="image-ultimate-responsive-2 image-ultimate-hover-padding-301 iheu-hidden iheu-visible image-ultimate-hover-animation-301 pulse">
                                        <div class="image-ultimate-map-301">
                                            <div class="image-ultimate-map-absulate">
                                                <div class="image-ultimate-hover image-ultimate-hover-301 top_to_bottom squar">
                                                    <div class="iheu-img">
                                                        <img src="<?php echo $iheuimage6; ?>">
                                                    </div>
                                                    <div class="iheu-info">
                                                        <div class="iheu-data">
                                                            <a href="#"><i class="fa  fa-facebook"></i></a>
                                                            <a href="#"><i class="fa fa-address-book"></i></a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div><script type="text/javascript">
                                        jQuery(document).ready(function () {
                                            jQuery(".image-ultimate-hover-padding-301").addClass("iheu-hidden").viewportChecker({
                                                classToAdd: "iheu-visible image-ultimate-hover-animation-301 pulse",
                                                offset: 100
                                            });
                                        });
                                    </script> </div>
                            </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 8 <span>2 Effects</span>
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                      <em>Pro only</em>
                        </div>
                    </div>
                </div>
           
                <div class="iheb-admin-style-select-panel margin">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <style>
                                    .image-ultimate-map-absulate{
                                        position: absolute;
                                        width: 100%;
                                        height: 100%;
                                        top: 0;
                                    }
                                    .image-ultimate-map-absulate img{
                                        width: 100%;
                                        height: 100%;
                                    }
                                    .image-ultimate-map-absulate a{
                                        text-decoration: none !important;
                                    }
                                    .image-ultimate-hover-305{
                                        position: relative;
                                        width: 100%;
                                        height: 100%;
                                        -webkit-transition: all 0.35s ease-in-out;
                                        -moz-transition: all 0.35s ease-in-out;
                                        transition: all 0.35s ease-in-out;
                                        overflow: hidden;
                                    }
                                    .image-ultimate-hover-305 .iheu-img {
                                        position: absolute;
                                        top: 0;
                                        bottom: 0;
                                        left: 0;
                                        right: 0;
                                        width: 100%;
                                        height: 100%;
                                    }
                                    .image-ultimate-hover-305 .iheu-info {
                                        position: absolute;
                                        top: 0;
                                        bottom: 0;
                                        left: 0;
                                        right: 0;
                                        width: 100%;
                                        height: 100%;
                                        text-align: center;
                                        -webkit-backface-visibility: hidden;
                                        backface-visibility: hidden;
                                        display: table;
                                    }

                                    .image-ultimate-hover-animation-305 {
                                        animation-duration: 1s;
                                    }
                                    .image-ultimate-hover-305, 
                                    .image-ultimate-hover-305 .iheu-img, .image-ultimate-hover-305 a .iheu-img,
                                    .image-ultimate-hover-305 .iheu-img:before, .image-ultimate-hover-305 a .iheu-img:before,
                                    .image-ultimate-hover-305 .iheu-img img, .image-ultimate-hover-305 a .iheu-img img,
                                    .image-ultimate-hover-305 .iheu-info, .image-ultimate-hover-305 a .iheu-info{
                                        border-radius: 50%;
                                        -moz-border-radius:  50%;
                                        -webkit-border-radius:  50%;
                                        transition: 0.5s;
                                    }
                                    .image-ultimate-hover-padding-305{
                                        padding: 20px;
                                    }
                                    .image-ultimate-map-305 {
                                        max-width: 250px;
                                        width: 100%;
                                        margin: 0 auto;
                                        position: relative;
                                    }
                                    .image-ultimate-map-305:after {
                                        padding-bottom: 100%;
                                        content: "";
                                        display: block;
                                    }
                                    .image-ultimate-hover-305 .iheu-img:before {
                                        position: absolute;
                                        display: block;
                                        content: '';
                                        width: 100%;
                                        height: 100%;
                                        box-shadow: inset 0 0 0 0px rgba(0, 146, 194, 0.3);
                                    }
                                    .image-ultimate-hover-305 .iheu-img {
                                        width: 100%;
                                        float: left;
                                    }
                                    .image-ultimate-hover-305 .iheu-info {
                                        background: rgba(116, 0, 194, 0.5);
                                        opacity: 0;
                                        -webkit-transition: all 0.8s ease-in-out;
                                        -moz-transition: all 0.8s ease-in-out;
                                        transition: all 0.8s ease-in-out;
                                    }
                                    .image-ultimate-hover-305 .iheu-info .iheu-data{
                                        display: table-cell;
                                        vertical-align: middle;
                                        text-align: center;
                                        padding: 30px; 
                                    }
                                    .image-ultimate-hover-305 .iheu-info .iheu-data a{
                                        display: inline-block;
                                        -webkit-transition: all 0.3s ease-in-out;
                                        -moz-transition: all 0.3s ease-in-out;
                                        transition: all 0.3s ease-in-out;
                                    }
                                    .image-ultimate-hover-305 .iheu-info .iheu-data a:first-child{
                                        margin-right: 7px;
                                    }
                                    .image-ultimate-hover-305 .iheu-info .iheu-data a:hover,
                                    .image-ultimate-hover-305 .iheu-info .iheu-data a:active,
                                    .image-ultimate-hover-305 .iheu-info .iheu-data a:focus{
                                        border:none;
                                        box-shadow: none;
                                    }
                                    .image-ultimate-hover-305 .iheu-info .iheu-data .fa{
                                        background: rgba(255, 255, 255, 1);
                                        -webkit-box-shadow: 0 0 1px rgba(0, 0, 0, 0.3);
                                        -moz-box-shadow: 0 0 1px rgba(0, 0, 0, 0.3);
                                        box-shadow: 0 0 1px rgba(0, 0, 0, 0.3);
                                        -webkit-border-radius: 50%;
                                        -moz-border-radius:50%;
                                        border-radius: 50%;
                                        color: #7e009e;
                                        display: inline-block;
                                        line-height: 40px;
                                        font-size: 18px;
                                        text-align: center;
                                        text-decoration: none;
                                        width: 40px;
                                        height: 40px;
                                        -webkit-transition: all 0.3s ease-in-out;
                                        -moz-transition: all 0.3s ease-in-out;
                                        transition: all 0.3s ease-in-out;
                                    }
                                    .image-ultimate-hover-305 .iheu-info .iheu-data .fa:hover{
                                        color: #ffffff;
                                        background-color: rgba(126, 0, 158, 1);
                                    }
                                    .image-ultimate-hover-305:hover .iheu-info {
                                        opacity: 1;
                                    }
                                    .image-ultimate-hover-305.left_to_right .iheu-info .iheu-data a{
                                        -webkit-transform: scale(5);
                                        -moz-transform: scale(5);
                                        -ms-transform: scale(5);
                                        -o-transform: scale(5);
                                        transform: scale(5);
                                        opacity: 0;
                                    }
                                    .image-ultimate-hover-305.left_to_right .iheu-info .iheu-data:hover a{
                                        -webkit-transform: scale(1);
                                        -moz-transform: scale(1);
                                        -ms-transform: scale(1);
                                        -o-transform: scale(1);
                                        transform: scale(1);
                                        opacity: 1;
                                    }
                                    .image-ultimate-hover-305.top_to_bottom .iheu-info .iheu-data a{
                                        -webkit-transform: scale(0);
                                        -moz-transform: scale(0);
                                        -ms-transform: scale(0);
                                        -o-transform: scale(0);
                                        transform: scale(0);
                                        opacity: 0;
                                    }
                                    .image-ultimate-hover-305.top_to_bottom .iheu-info .iheu-data:hover a{
                                        -webkit-transform: scale(1);
                                        -moz-transform: scale(1);
                                        -ms-transform: scale(1);
                                        -o-transform: scale(1);
                                        transform: scale(1);
                                        opacity: 1;
                                    }
                                </style>
                                <div class="image-ultimate-responsive-2 image-ultimate-hover-padding-305 iheu-hidden iheu-visible image-ultimate-hover-animation-305 pulse">
                                    <div class="image-ultimate-map-305">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover image-ultimate-hover-305 left_to_right">
                                                <div class="iheu-img">
                                                    <img src="<?php echo $iheuimage5; ?>">
                                                </div>
                                                <div class="iheu-info">
                                                    <div class="iheu-data">
                                                        <a href="#"><i class="fa  fa-facebook"></i></a>
                                                        <a href="#"><i class="fa fa-address-book"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="image-ultimate-responsive-2 image-ultimate-hover-padding-305 iheu-hidden iheu-visible image-ultimate-hover-animation-305 pulse">
                                    <div class="image-ultimate-map-305">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover image-ultimate-hover-305 top_to_bottom squar">
                                                <div class="iheu-img">
                                                    <img src="<?php echo $iheuimage6; ?>">
                                                </div>
                                                <div class="iheu-info">
                                                    <div class="iheu-data">
                                                        <a href="#"><i class="fa  fa-facebook"></i></a>
                                                        <a href="#"><i class="fa fa-address-book"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div><script type="text/javascript">
                                    jQuery(document).ready(function () {
                                        jQuery(".image-ultimate-hover-padding-305").addClass("iheu-hidden").viewportChecker({
                                            classToAdd: "iheu-visible image-ultimate-hover-animation-305 pulse",
                                            offset: 100
                                        });
                                    });
                                </script>        </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Style 9 <span>2 Effects</span>
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                        <em>Pro only</em>
                        </div>
                    </div>
                </div>
          
                <div class="iheb-admin-style-select-panel">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <style>
                                    .image-ultimate-map-absulate{
                                        position: absolute;
                                        width: 100%;
                                        height: 100%;
                                        top: 0;
                                    }
                                    .image-ultimate-map-absulate img{
                                        width: 100%;
                                        height: 100%;
                                    }
                                    .image-ultimate-map-absulate a{
                                        text-decoration: none !important;
                                    }
                                    .image-ultimate-hover-306{
                                        position: relative;
                                        width: 100%;
                                        height: 100%;
                                        -webkit-transition: all 0.35s ease-in-out;
                                        -moz-transition: all 0.35s ease-in-out;
                                        transition: all 0.35s ease-in-out;
                                        overflow: hidden;
                                    }
                                    .image-ultimate-hover-306 .iheu-img {
                                        position: absolute;
                                        top: 0;
                                        bottom: 0;
                                        left: 0;
                                        right: 0;
                                        width: 100%;
                                        height: 100%;
                                    }
                                    .image-ultimate-hover-306 .iheu-info {
                                        position: absolute;
                                        top: 0;
                                        bottom: 0;
                                        left: 0;
                                        right: 0;
                                        width: 100%;
                                        height: 100%;
                                        text-align: center;
                                        -webkit-backface-visibility: hidden;
                                        backface-visibility: hidden;
                                        display: table;
                                        
                                    }

                                    .image-ultimate-hover-animation-306 {
                                        animation-duration: 1s;
                                    }
                                    .image-ultimate-hover-306, 
                                    .image-ultimate-hover-306 .iheu-img, .image-ultimate-hover-306 a .iheu-img,
                                    .image-ultimate-hover-306 .iheu-img:before, .image-ultimate-hover-306 a .iheu-img:before,
                                    .image-ultimate-hover-306 .iheu-img img, .image-ultimate-hover-306 a .iheu-img img,
                                    .image-ultimate-hover-306 .iheu-info, .image-ultimate-hover-306 a .iheu-info{
                                        border-radius: 50%;
                                        -moz-border-radius:  50%;
                                        -webkit-border-radius:  50%;
                                        transition: 0.5s;
                                    }
                                    .image-ultimate-hover-padding-306{
                                        padding: 20px;
                                    }
                                    .image-ultimate-map-306 {
                                        max-width: 250px;
                                        width: 100%;
                                        margin: 0 auto;
                                        position: relative;
                                    }
                                    .image-ultimate-map-306:after {
                                        padding-bottom: 100%;
                                        content: "";
                                        display: block;
                                    }
                                    .image-ultimate-hover-306 .iheu-img:before {
                                        position: absolute;
                                        display: block;
                                        content: '';
                                        width: 100%;
                                        height: 100%;
                                        box-shadow: inset 0 0 0 0px rgba(0, 146, 194, 0.3);
                                    }
                                    .image-ultimate-hover-306 .iheu-img {
                                        width: 100%;
                                        float: left;
                                    }
                                    .image-ultimate-hover-306 .iheu-info { 
                                        opacity: 0;
                                        -webkit-transition: all 0.8s ease-in-out;
                                        -moz-transition: all 0.8s ease-in-out;
                                        transition: all 0.8s ease-in-out;
                                    }
                                    .image-ultimate-hover-306 .overlayT{
                                        background: rgba(0, 146, 194, 0.5);
                                        position: absolute;
                                        -webkit-transition: all 0.3s;
                                        -moz-transition: all 0.3s;
                                        -o-transition: all 0.3s;
                                        transition: all 0.3s;
                                    }
                                    .image-ultimate-hover-306 .overlayB{
                                        background: rgba(0, 146, 194, 0.5);
                                        position: absolute;
                                        -webkit-transition: all 0.3s;
                                        -moz-transition: all 0.3s;
                                        -o-transition: all 0.3s;
                                        transition: all 0.3s;
                                    }
                                    .image-ultimate-hover-306 .iheu-info .iheu-data{
                                        display: table-cell;
                                        vertical-align: middle;
                                        text-align: center;
                                        padding: 30px; 
                                    }
                                    .image-ultimate-hover-306 .iheu-info .iheu-data a{
                                        display: inline-block;
                                        -webkit-transition: all 0.3s ease-in-out;
                                        -moz-transition: all 0.3s ease-in-out;
                                        transition: all 0.3s ease-in-out;
                                    }
                                    .image-ultimate-hover-306 .iheu-info .iheu-data a:first-child{
                                        margin-right: 7px;
                                    }
                                    .image-ultimate-hover-306 .iheu-info .iheu-data a:hover,
                                    .image-ultimate-hover-306 .iheu-info .iheu-data a:active,
                                    .image-ultimate-hover-306 .iheu-info .iheu-data a:focus{
                                        border:none;
                                        box-shadow: none;
                                    }
                                    .image-ultimate-hover-306 .iheu-info .iheu-data .fa{
                                        background: rgba(255, 255, 255, 1);
                                        -webkit-box-shadow: 0 0 1px rgba(0, 0, 0, 0.3);
                                        -moz-box-shadow: 0 0 1px rgba(0, 0, 0, 0.3);
                                        box-shadow: 0 0 1px rgba(0, 0, 0, 0.3);
                                        -webkit-border-radius: 50%;
                                        -moz-border-radius:50%;
                                        border-radius: 50%;
                                        color: #7e009e;
                                        display: inline-block;
                                        line-height: 40px;
                                        font-size: 18px;
                                        text-align: center;
                                        text-decoration: none;
                                        width: 40px;
                                        height: 40px;
                                        -webkit-transition: all 0.3s ease-in-out;
                                        -moz-transition: all 0.3s ease-in-out;
                                        transition: all 0.3s ease-in-out;
                                    }
                                    .image-ultimate-hover-306 .iheu-info .iheu-data .fa:hover{
                                        color: #ffffff;
                                        background-color: rgba(126, 0, 158, 1);
                                    }
                                    .image-ultimate-hover-306:hover .iheu-info {
                                        opacity: 1;
                                    }
                                    .image-ultimate-hover-306.left_to_right .overlayT{
                                        left: 0;
                                        top: -100%;
                                        height: 100%;
                                        width: 100%;
                                    }
                                    .image-ultimate-hover-306.left_to_right .overlayB{
                                        left: 0;
                                        top: 100%;
                                        height: 100%;
                                        width: 100%;
                                    }
                                    .image-ultimate-hover-306.left_to_right:hover .overlayT{
                                        top: 0;
                                    }
                                    .image-ultimate-hover-306.left_to_right:hover .overlayB{
                                        top: 0;
                                    }
                                    .image-ultimate-hover-306.right_to_left .overlayT{
                                        left: -100%;
                                        top: 0;
                                        height: 100%;
                                        width: 100%;
                                    }
                                    .image-ultimate-hover-306.right_to_left .overlayB{
                                        left: 100%;
                                        top: 0;
                                        height: 100%;
                                        width: 100%;
                                    }
                                    .image-ultimate-hover-306.right_to_left:hover .overlayT{
                                        left: 0;
                                    }
                                    .image-ultimate-hover-306.right_to_left:hover .overlayB{
                                        left: 0;
                                    }
                                    .image-ultimate-hover-306.top_to_bottom .overlayT{
                                        width: 100%;
                                        height: 50%;
                                        left: 0;
                                        top: -50%;
                                    }
                                    .image-ultimate-hover-306.top_to_bottom .overlayB{
                                        height: 50%;
                                        left: 0;
                                        width: 100%;
                                        top: 100%;
                                    }
                                    .image-ultimate-hover-306.top_to_bottom:hover .overlayT{
                                        left: 0;
                                        top: 0;
                                    }
                                    .image-ultimate-hover-306.top_to_bottom:hover .overlayB{
                                        left: 0;
                                        top: 50%;
                                    }
                                    .image-ultimate-hover-306.bottom_to_top .overlayT{
                                        width: 50%;
                                        height: 100%;
                                        left: -50%;
                                        top: 0;
                                    }
                                    .image-ultimate-hover-306.bottom_to_top .overlayB{
                                        width: 50%;
                                        height: 100%;
                                        left: 100%;
                                        top: 0;
                                    }
                                    .image-ultimate-hover-306.bottom_to_top:hover .overlayT{
                                        left: 0;
                                        top: 0;
                                    }
                                    .image-ultimate-hover-306.bottom_to_top:hover .overlayB{
                                        left: 50%;
                                        top: 0;
                                    }
                                </style>
                                <div class="image-ultimate-responsive-2 image-ultimate-hover-padding-306 iheu-hidden iheu-visible image-ultimate-hover-animation-306 pulse">
                                    <div class="image-ultimate-map-306">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover image-ultimate-hover-306 left_to_right">
                                                <div class="iheu-img">
                                                    <img src="<?php echo $iheuimage1; ?>">
                                                </div>
                                                <div class="overlayT"></div>
                                                <div class="overlayB"></div>
                                                <div class="iheu-info">
                                                    <div class="iheu-data">
                                                        <a href="#"><i class="fa  fa-facebook"></i></a>
                                                        <a href="#"><i class="fa fa-address-book"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="image-ultimate-responsive-2 image-ultimate-hover-padding-306 iheu-hidden iheu-visible image-ultimate-hover-animation-306 pulse">
                                    <div class="image-ultimate-map-306">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover image-ultimate-hover-306 right_to_left squar">
                                                <div class="iheu-img">
                                                    <img src="<?php echo $iheuimage2; ?>">
                                                </div>
                                                <div class="overlayT"></div>
                                                <div class="overlayB"></div>
                                                <div class="iheu-info">
                                                    <div class="iheu-data">
                                                        <a href="#"><i class="fa  fa-facebook"></i></a>
                                                        <a href="#"><i class="fa fa-address-book"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div> 
                                <script type="text/javascript">
                                    jQuery(document).ready(function () {
                                        jQuery(".image-ultimate-hover-padding-306").addClass("iheu-hidden").viewportChecker({
                                            classToAdd: "iheu-visible image-ultimate-hover-animation-306 pulse",
                                            offset: 100
                                        });
                                    });
                                </script>        </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Button Effects 10 <span>4 Layout</span>
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                        <em>Pro only</em> 
                        </div>
                    </div>
                </div>
              
                <div class="iheb-admin-style-select-panel margin">
                    <div class="iheb-admin-style-select-panel-upper">
                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <style>
                                    .image-ultimate-map-absulate{
                                        position: absolute;
                                        width: 100%;
                                        height: 100%;
                                        top: 0;
                                    }
                                    .image-ultimate-map-absulate img{
                                        width: 100%;
                                        height: 100%;
                                    }
                                    .image-ultimate-map-absulate a{
                                        text-decoration: none !important;
                                    }
                                    .image-ultimate-hover-314{
                                        position: relative;
                                        width: 100%;
                                        height: 100%;
                                        -webkit-transition: all 0.35s ease-in-out;
                                        -moz-transition: all 0.35s ease-in-out;
                                        transition: all 0.35s ease-in-out;
                                        overflow: hidden;
                                    }
                                    .image-ultimate-hover-314 .iheu-img {
                                        position: absolute;
                                        top: 0;
                                        bottom: 0;
                                        left: 0;
                                        right: 0;
                                        width: 100%;
                                        height: 100%;
                                    }
                                    .image-ultimate-hover-314 .iheu-info {
                                        position: absolute;
                                        top: 0;
                                        bottom: 0;
                                        left: 0;
                                        right: 0;
                                        width: 100%;
                                        height: 100%;
                                        text-align: center;
                                        -webkit-backface-visibility: hidden;
                                        backface-visibility: hidden;
                                        display: table;
                                    }
                                    .image-ultimate-hover-animation-314 {
                                        animation-duration: 1s;
                                    }
                                    .image-ultimate-hover-314, 
                                    .image-ultimate-hover-314 .iheu-img, .image-ultimate-hover-314 a .iheu-img,
                                    .image-ultimate-hover-314 .iheu-img:before, .image-ultimate-hover-314 a .iheu-img:before,
                                    .image-ultimate-hover-314 .iheu-img img, .image-ultimate-hover-314 a .iheu-img img,
                                    .image-ultimate-hover-314 .iheu-info, .image-ultimate-hover-314 a .iheu-info{
                                        border-radius: 50%;
                                        -moz-border-radius:  50%;
                                        -webkit-border-radius:  50%;
                                        transition: 0.5s;
                                    }
                                    .image-ultimate-hover-padding-314{
                                        padding: 20px;
                                    }
                                    .image-ultimate-map-314 {
                                        max-width: 250px;
                                        width: 100%;
                                        margin: 0 auto;
                                        position: relative;
                                    }
                                    .image-ultimate-map-314:after {
                                        padding-bottom: 100%;
                                        content: "";
                                        display: block;
                                    }
                                    .image-ultimate-hover-314 .iheu-img:before {
                                        position: absolute;
                                        display: block;
                                        content: '';
                                        width: 100%;
                                        height: 100%;
                                        box-shadow: inset 0 0 0 0px rgba(0, 146, 194, 0.3);
                                    }
                                    .image-ultimate-hover-314 .iheu-img {
                                        width: 100%;
                                        float: left;
                                    }
                                    .image-ultimate-hover-314 .iheu-info { 
                                        opacity: 0;
                                        -webkit-transition: all 0.8s ease-in-out;
                                        -moz-transition: all 0.8s ease-in-out;
                                        transition: all 0.8s ease-in-out;
                                    }
                                    .image-ultimate-hover-314 .overlayT{
                                        background: rgba(0, 146, 194, 0.5);
                                        position: absolute;
                                        -webkit-transition: all 0.3s;
                                        -moz-transition: all 0.3s;
                                        -o-transition: all 0.3s;
                                        transition: all 0.3s;
                                    }
                                    .image-ultimate-hover-314 .iheu-info .iheu-data{
                                        display: table-cell;
                                        vertical-align: middle;
                                        text-align: center;
                                        padding: 30px; 
                                    }
                                    .image-ultimate-hover-314 .iheu-info .iheu-data a{
                                        display: inline-block;
                                        -webkit-transition: all 0.3s ease-in-out;
                                        -moz-transition: all 0.3s ease-in-out;
                                        transition: all 0.3s ease-in-out;
                                    }
                                    .image-ultimate-hover-314 .iheu-info .iheu-data a:first-child{
                                        margin-right: 7px;
                                    }
                                    .image-ultimate-hover-314 .iheu-info .iheu-data a:hover,
                                    .image-ultimate-hover-314 .iheu-info .iheu-data a:active,
                                    .image-ultimate-hover-314 .iheu-info .iheu-data a:focus{
                                        border:none;
                                        box-shadow: none;
                                    }
                                    .image-ultimate-hover-314 .iheu-info .iheu-data .fa{
                                        background: rgba(255, 255, 255, 1);
                                        -webkit-box-shadow: 0 0 1px rgba(0, 0, 0, 0.3);
                                        -moz-box-shadow: 0 0 1px rgba(0, 0, 0, 0.3);
                                        box-shadow: 0 0 1px rgba(0, 0, 0, 0.3);
                                        -webkit-border-radius: 50%;
                                        -moz-border-radius:50%;
                                        border-radius: 50%;
                                        color: #7e009e;
                                        display: inline-block;
                                        line-height: 40px;
                                        font-size: 18px;
                                        text-align: center;
                                        text-decoration: none;
                                        width: 40px;
                                        height: 40px;
                                        -webkit-transition: all 0.3s ease-in-out;
                                        -moz-transition: all 0.3s ease-in-out;
                                        transition: all 0.3s ease-in-out;
                                    }
                                    .image-ultimate-hover-314 .iheu-info .iheu-data .fa:hover{
                                        color: #ffffff;
                                        background-color: rgba(126, 0, 158, 1);
                                    }
                                    .image-ultimate-hover-314:hover .iheu-info {
                                        opacity: 1;
                                    }
                                    .image-ultimate-hover-314.left_to_right .overlayT{
                                        height: 300%;
                                        left: -300%;
                                        width: 300%;
                                        top: -150%;
                                        -webkit-transform: skewX(-45deg);
                                        -moz-transform: skewX(-45deg);
                                        -ms-transform: skewX(-45deg);
                                        -o-transform: skewX(-45deg);
                                        transform: skewX(-45deg);
                                    }
                                    .image-ultimate-hover-314.left_to_right:hover .overlayT{
                                        left: 0;
                                    }
                                    .image-ultimate-hover-314.right_to_left .overlayT{
                                        height: 300%;
                                        left: 300%;
                                        width: 300%;
                                        top: 0;
                                        -webkit-transform: skewX(45deg);
                                        -moz-transform: skewX(45deg);
                                        -ms-transform: skewX(45deg);
                                        -o-transform: skewX(45deg);
                                        transform: skewX(45deg);
                                    }               
                                    .image-ultimate-hover-314.right_to_left:hover .overlayT{
                                        left: 0%;
                                    }
                                    .image-ultimate-hover-314.top_to_bottom .overlayT{
                                        height: 300%;
                                        left: 300%;
                                        width: 300%;
                                        top: 0;
                                        -webkit-transform: skewX(-45deg);
                                        -moz-transform: skewX(-45deg);
                                        -ms-transform: skewX(-45deg);
                                        -o-transform: skewX(-45deg);
                                        transform: skewX(-45deg);
                                    }
                                    .image-ultimate-hover-314.top_to_bottom:hover .overlayT{
                                        left: -150%;
                                    }
                                    .image-ultimate-hover-314.bottom_to_top .overlayT{
                                        height: 300%;
                                        left: -300%;
                                        width: 300%;
                                        top: 0;
                                        -webkit-transform: skewX(45deg);
                                        -moz-transform: skewX(45deg);
                                        -ms-transform: skewX(45deg);
                                        -o-transform: skewX(45deg);
                                        transform: skewX(45deg);
                                    }
                                    .image-ultimate-hover-314.bottom_to_top:hover .overlayT{
                                        left: 0%;
                                    }
                                </style>
                                <div class="image-ultimate-responsive-2 image-ultimate-hover-padding-314 iheu-hidden iheu-visible image-ultimate-hover-animation-314 pulse">
                                    <div class="image-ultimate-map-314">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover image-ultimate-hover-314 top_to_bottom">
                                                <div class="iheu-img">
                                                    <img src="<?php echo $iheuimage3; ?>">
                                                </div>
                                                <div class="overlayT"></div>
                                                <div class="iheu-info">
                                                    <div class="iheu-data">
                                                        <a href="#"><i class="fa  fa-facebook"></i></a>
                                                        <a href="#"><i class="fa fa-address-book"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="image-ultimate-responsive-2 image-ultimate-hover-padding-314 iheu-hidden iheu-visible image-ultimate-hover-animation-314 pulse">
                                    <div class="image-ultimate-map-314">
                                        <div class="image-ultimate-map-absulate">
                                            <div class="image-ultimate-hover image-ultimate-hover-314 left_to_right squar">
                                                <div class="iheu-img">
                                                    <img src="<?php echo $iheuimage4; ?>">
                                                </div>
                                                <div class="overlayT"></div>
                                                <div class="iheu-info">
                                                    <div class="iheu-data">
                                                        <a href="#"><i class="fa  fa-facebook"></i></a>
                                                        <a href="#"><i class="fa fa-address-book"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <script type="text/javascript">
                                    jQuery(document).ready(function () {
                                        jQuery(".image-ultimate-hover-padding-314").addClass("iheu-hidden").viewportChecker({
                                            classToAdd: "iheu-visible image-ultimate-hover-animation-314 pulse",
                                            offset: 100
                                        });
                                    });
                                </script>        </div>
                        </div>
                    </div>
                    <div class="iheb-admin-style-select-panel-bottom">
                        <div class="iheb-admin-style-select-panel-bottom-left">
                            Button Effects 11 <span>4 Layout</span>
                        </div>
                        <div class="iheb-admin-style-select-panel-bottom-right">
                        <em>Pro only</em> 
                        </div>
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