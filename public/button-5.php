<?php
if (!defined('ABSPATH'))
    exit;
if (!current_user_can('edit_others_pages')) {
    wp_die(__('You do not have sufficient permissions to access this page.'));
}
$styleid = (int) $_GET['styleid'];
global $wpdb;
$table_list = $wpdb->prefix . 'image_hover_ultimate_list';
$table_name = $wpdb->prefix . 'image_hover_ultimate_style';
$icon1 = '';
$link1 = '';
$icon2 = '';
$link2 = '';
$image = '';
$itemid = '';
$opennewtab = '';
$backgoundimage = '';
$valuedata1 = '';
$valuedata2 = '';

if (!empty($_POST['submit']) && $_POST['submit'] == 'submit') {
    $nonce = $_REQUEST['_wpnonce'];
    if (!wp_verify_nonce($nonce, 'iheuitemdata')) {
        die('You do not have sufficient permissions to access this page.');
    } else {
        $ihicon1 = $_POST['iheu-icon-1'];
        $ihicon1link = $_POST['iheu-icon-1-link'];
        $ihicon2 = $_POST['iheu-icon-2'];
        $ihicon2link = $_POST['iheu-icon-2-link'];
        $ihimage = sanitize_text_field($_POST['iheu-image-upload-url']);
        $ihhoverimage = '';
        if ($_POST['item-id'] == '') {
            $wpdb->query($wpdb->prepare("INSERT INTO {$table_list} (data1, data1link, data2, data2link, image, hoverimage, styleid) VALUES ( %s, %s, %s, %s, %s, %s, %d)", array($ihicon1, $ihicon1link, $ihicon2, $ihicon2link, $ihimage, $ihhoverimage, $styleid)));
        }
        if ($_POST['item-id'] != '' && is_numeric($_POST['item-id'])) {
            $item_id = (int) $_POST['item-id'];
            $wpdb->update("$table_list", array("data1" => $ihicon1, "data1link" => $ihicon1link, "data2" => $ihicon2, "data2link" => $ihicon2link, "image" => $ihimage, "hoverimage" => $ihhoverimage), array('id' => $item_id), array('%s', '%s', '%s', '%s', '%s', '%s'), array('%d'));
        }
    }
}
if (!empty($_POST['edit']) && is_numeric($_POST['item-id'])) {
    $nonce = $_REQUEST['_wpnonce'];
    if (!wp_verify_nonce($nonce, 'iheueditdata')) {
        die('You do not have sufficient permissions to access this page.');
    } else {
        $item_id = (int) $_POST['item-id'];
        $data = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_list WHERE id = %d ", $item_id), ARRAY_A);
        $icon1 = $data['data1'];
        $link1 = $data['data1link'];
        $icon2 = $data['data2'];
        $link2 = $data['data2link'];
        $image = $data['image'];
        $hoverimage = $data['hoverimage'];
        $itemid = $data['id'];
        echo '<script type="text/javascript"> jQuery(document).ready(function () {setTimeout(function() { jQuery("#iheb-add-new-item-data").modal("show")  }, 500); });</script>';
    }
}
if (!empty($_POST['delete']) && is_numeric($_POST['item-id'])) {
    $nonce = $_REQUEST['_wpnonce'];
    if (!wp_verify_nonce($nonce, 'iheudeletedata')) {
        die('You do not have sufficient permissions to access this page.');
    } else {
        $item_id = (int) $_POST['item-id'];
        $wpdb->query($wpdb->prepare("DELETE FROM {$table_list} WHERE id = %d ", $item_id));
    }
}
if (!empty($_POST['data-submit']) && $_POST['data-submit'] == 'Save') {
    $nonce = $_REQUEST['_wpnonce'];
    if (!wp_verify_nonce($nonce, 'iheueffectsstyle')) {
        die('You do not have sufficient permissions to access this page.');
    } else {
        $data = 'iheu-item |' . sanitize_text_field($_POST['iheu-item']) . '|'
                . 'image-radius |' . sanitize_text_field($_POST['image-radius']) . '|'
                . 'image-width |' . sanitize_text_field($_POST['image-width']) . '|'
                . 'image-height |' . sanitize_text_field($_POST['image-height']) . '|'
                . 'image-margin |' . sanitize_text_field($_POST['image-margin']) . '|'
                . 'image-padding |' . sanitize_text_field($_POST['image-padding']) . '|'
                . 'background-color |rgba(0, 146, 194, 0.5)|'
                . 'content-alignment ||'
                . 'open-in-new-tab ||'
                . 'image-animation ||'
                . 'animation-durations |' . sanitize_text_field($_POST['animation-durations']) . '|'
                . 'content-animation ||'
                . 'inner-shadow |0|'
                . 'inner-shadow-color |' . sanitize_text_field($_POST['inner-shadow-color']) . '|'
                . 'box-shadow ||'
                . 'box-shadow-color ||'
                . 'heading-font-size ||'
                . 'heading-font-color ||'
                . 'heading-font-familly ||'
                . 'heading-font-weight ||'
                . 'heading-underline ||'
                . 'heading-padding-bottom ||'
                . 'heading-margin-bottom ||'
                . 'desc-font-size ||'
                . 'desc-font-color ||'
                . 'desc-font-familly ||'
                . 'desc-font-weight ||'
                . 'desc-padding-bottom ||'
                . 'bottom-font-size ||'
                . 'bottom-font-color ||'
                . 'bottom-font-background ||'
                . 'bottom-font-familly ||'
                . 'bottom-font-weight ||'
                . 'bottom-hover-color ||'
                . 'bottom-hover-background ||'
                . 'bottom-border-radius ||'
                . 'bottom-padding-top-bottom ||'
                . 'bottom-padding-left-right ||'
                . 'bottom-align ||'
                . 'bottom-margin-left ||'
                . 'bottom-margin-right | |'
                . 'iheu-css ||'
                . 'button-font-size |18|'
                . 'button-font-color |#7e009e|'
                . 'button-font-background |#FFF|'
                . 'button-hover-color |#FFF|'
                . 'button-hover-background |#7e009e|'
                . 'button-border-radius |' . sanitize_text_field($_POST['button-border-radius']) . '|'
                . 'button-height-width |' . sanitize_text_field($_POST['button-height-width']) . '|'
                . 'button-margin-right |' . sanitize_text_field($_POST['button-margin-right']) . '|'
                . 'iheu-directions |' . sanitize_text_field($_POST['iheu-directions']) . '|';

        $data = sanitize_text_field($data);
        $wpdb->query($wpdb->prepare("UPDATE $table_name SET css = %s WHERE id = %d", $data, $styleid));
    }
}
$listdata = $wpdb->get_results($wpdb->prepare("SELECT * FROM $table_list WHERE styleid = %d ORDER by id ASC ", $styleid), ARRAY_A);
$styledata = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d ", $styleid), ARRAY_A);
$styledata = $styledata['css'];
$styledata = explode('|', $styledata);
?>
<div class="wrap"> <?php iheu_promote_free(); ?>
    <div class="iheu-admin-wrapper">
        <div class="iheu-admin-row">
            <div class="iheu-style-panel-left">
                <div class="iheu-style-setting-panel">
                    <form method="post">

                        <div class="ctu-ultimate-wrapper-3"> 
                            <ul class="ctu-ulimate-style-3">  
                                <li ref="#ctu-ulitate-style-3-id-6">
                                    General
                                </li>  
                                <li ref="#ctu-ulitate-style-3-id-5">
                                    Icon Settings
                                </li> 
                                <li ref="#ctu-ulitate-style-3-id-2">
                                    Custom CSS
                                </li>
                                <li ref="#ctu-ulitate-style-3-id-1">
                                    Video Tutorial
                                </li>
                            </ul>

                            <div class="ctu-ultimate-style-3-content">
                                <div class="ctu-ulitate-style-3-tabs" id="ctu-ulitate-style-3-id-6">
                                    <div class="iheu-admin-style-settings-div-left">
                                        <div class="form-group row form-group-sm">
                                            <label for="iheu-item" class="col-sm-6 col-form-label" data-toggle="tooltip" data-placement="top" title="Customize How mane Item You want to Show in a single Row ">Item Per Row </label>
                                            <div class="col-sm-6 nopadding">
                                                <select class="form-control" id="iheu-item" name="iheu-item">
                                                    <?php iheu_item_admin_data($styledata[1]); ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row form-group-sm">
                                            <label for="iheu-directions" class="col-sm-6 col-form-label" data-toggle="tooltip" data-placement="top" title="Customize How Which type of Effects You Want to Use ">Effects Directions </label>
                                            <div class="col-sm-6 nopadding">
                                                <select class="form-control" id="iheu-directions" name="iheu-directions">
                                                    <option <?php
                                                    if ($styledata[101] == 'left_to_right') {
                                                        echo 'selected';
                                                    }
                                                    ?> value="left_to_right">Left to Right</option>
                                                    <option <?php
                                                    if ($styledata[101] == 'right_to_left') {
                                                        echo 'selected';
                                                    }
                                                    ?> value="right_to_left">Right to Left</option>
                                                    <option <?php
                                                    if ($styledata[101] == 'top_to_bottom') {
                                                        echo 'selected';
                                                    }
                                                    ?> value="top_to_bottom">Both</option>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="image-radius"  class="col-sm-6 control-label"  data-toggle="tooltip" data-placement="top" title="Radius Your Image, for example to make Circle make 50">Image Radius</label>
                                            <div class="col-sm-6 nopadding">
                                                <input type="number" class="form-control" min="0"  max="50" step="1" id="image-radius" name="image-radius" value="<?php echo $styledata[3]; ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row form-group-sm">
                                            <label for="image-width" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Set Image Max width, It will work if max Width is available in div" >Image Width</label>
                                            <div class="col-sm-6 nopadding">
                                                <input type="number" class="form-control" min="50" max="1200" step="1" id="image-width" name="image-width" value="<?php echo $styledata[5]; ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row form-group-sm">
                                            <label for="image-height" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Set Height, Our Auto Set make it on percentize with width for responsive" >Image Height</label>
                                            <div class="col-sm-6 nopadding">
                                                <input type="number" class="form-control" min="50" max="1200" step="1" id="image-height" name="image-height" value="<?php echo $styledata[7]; ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row form-group-sm">
                                            <label for="image-margin" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Set Image Margin make Distange from Image to Image" >Image Margin</label>
                                            <div class="col-sm-6 nopadding">
                                                <input type="number" class="form-control" min="0" max="100" step="1" id="image-margin" name="image-margin" value="<?php echo $styledata[9]; ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row form-group-sm">
                                            <label for="image-padding" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Set Content Padding to make distance of Image Content" >Content Padding</label>
                                            <div class="col-sm-6 nopadding">
                                                <input type="number" class="form-control" min="0" max="100" step="1" id="image-padding" name="image-padding" value="<?php echo $styledata[11]; ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row form-group-sm">
                                            <label for="background-color" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Set Your image hover background Color, Based on Color">Background <span>Pro Only</span> </label>
                                            <div class="col-sm-6 nopadding">
                                                <input type="text" class="form-control iheu-vendor-color" data-format="rgb" data-opacity="true" id="background-color" name="background-color" value="<?php echo $styledata[13]; ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="iheu-admin-style-settings-div-right">
                                        <div class="form-group row row form-group-sm">
                                            <label class="col-sm-6 control-label"  data-toggle="tooltip" data-placement="top" title="Make sure that You want to Open your link in same Tab or new Tab">Open In New Tab? <span>Pro Only</span></label>
                                            <div class="col-sm-6">
                                                <div class="btn-group" data-toggle="buttons">
                                                    <label class="btn btn-info <?php
                                                    if ($styledata[17] == '_blank') {
                                                        echo 'active';
                                                    }
                                                    ?>">
                                                        <input type="radio" name="open-in-new-tab" id="open-in-new-tab-yes" autocomplete="off"  value="_blank" <?php
                                                        if ($styledata[17] == '_blank') {
                                                            echo 'checked';
                                                        }
                                                        ?>> Yes
                                                    </label>
                                                    <label class="btn btn-info <?php
                                                    if ($styledata[17] == '') {
                                                        echo 'active';
                                                    }
                                                    ?>">
                                                        <input type="radio" name="open-in-new-tab" id="open-in-new-tab-no" autocomplete="off" value="" <?php
                                                        if ($styledata[17] == '') {
                                                            echo 'checked';
                                                        }
                                                        ?>> No
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row form-group-sm">
                                            <label for="image-animation" class="col-sm-6 col-form-label" data-toggle="tooltip" data-placement="top" title="Image Vewing Animaion">Image Animation <span>Pro Only</span></label>
                                            <div class="col-sm-6 nopadding">
                                                <select class="form-control" id="image-animation" name="image-animation">                                           
                                                    <?php iheu_image_animation_admin_data($styledata[19]) ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row form-group-sm">
                                            <label for="animation-durations" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Image Viewing Animation Duration" >Animation Duration</label>
                                            <div class="col-sm-6 nopadding">
                                                <input type="number" class="form-control" min="0" max="10" step=0.1 id="animation-durations" name="animation-durations" value="<?php echo $styledata[21]; ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row form-group-sm">
                                            <label for="inner-shadow" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Inner Shadow is showing on Image inner, Doesn't want make it 0" >Inner Shadow <span>Pro Only</span></label>
                                            <div class="col-sm-6 nopadding">
                                                <input type="number" class="form-control"  min="0" max="100" step="1" id="inner-shadow" name="inner-shadow" value="<?php echo $styledata[25]; ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row form-group-sm">
                                            <label for="inner-shadow-color" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Customize Your Inner Shadow Color">Inner Shadow Color </label>
                                            <div class="col-sm-6 nopadding">
                                                <input type="text" class="form-control iheu-vendor-color" data-format="rgb" data-opacity="true"  id="inner-shadow-color" name="inner-shadow-color" value="<?php echo $styledata[27]; ?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="ctu-ulitate-style-3-tabs" id="ctu-ulitate-style-3-id-5">
                                    <div class="iheu-admin-style-settings-div-left">
                                        <div class="form-group row form-group-sm">
                                            <label for="button-font-size" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Set Icon Font Size as you want" >Font Size <span>Pro Only</span></label>
                                            <div class="col-sm-6 nopadding">
                                                <input type="number" class="form-control" min="0" max="100" step="1" id="button-font-size" name="button-font-size" value="<?php echo$styledata[85]; ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row form-group-sm">
                                            <label for="button-font-color" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Set Your Icon Color, Based on Color">Font Color <span>Pro Only</span> </label>
                                            <div class="col-sm-6 nopadding">
                                                <input type="text" class="form-control iheu-vendor-color" id="button-font-color" name="button-font-color" value="<?php echo $styledata[87]; ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row form-group-sm">
                                            <label for="button-font-background" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Set Your Icon Background Color, Based on Color">Background Color <span>Pro Only</span> </label>
                                            <div class="col-sm-6 nopadding">
                                                <input type="text" class="form-control iheu-vendor-color" data-format="rgb" data-opacity="true"  id="button-font-background" name="button-font-background" value="<?php echo $styledata[89]; ?>">
                                            </div>
                                        </div>          
                                        <div class="form-group row form-group-sm">
                                            <label for="button-hover-color" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Set Your Icon Hover Color, Based on Color">Hover Color <span>Pro Only</span> </label>
                                            <div class="col-sm-6 nopadding">
                                                <input type="text" class="form-control iheu-vendor-color" id="button-hover-color" name="button-hover-color" value="<?php echo $styledata[91]; ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row form-group-sm">
                                            <label for="button-hover-background" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Set Your Icon Hover background Color, Based on Color">Hover Background <span>Pro Only</span> </label>
                                            <div class="col-sm-6 nopadding">
                                                <input type="text" class="form-control iheu-vendor-color" data-format="rgb" data-opacity="true"  id="button-hover-background" name="button-hover-background" value="<?php echo $styledata[93]; ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="iheu-admin-style-settings-div-right">
                                        <div class="form-group row form-group-sm">
                                            <label for="button-border-radius" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Make Radius on Your Icon" >Icon Radius</label>
                                            <div class="col-sm-6 nopadding">
                                                <input type="number" class="form-control" min="0" max="100" step="1" id="button-border-radius" name="button-border-radius" value="<?php echo$styledata[95]; ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row form-group-sm">
                                            <label for="button-height-widht" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Change height Width to make bigger or smaller Icon" >Height width</label>
                                            <div class="col-sm-6 nopadding">
                                                <input type="number" class="form-control" min="0" max="100" step="1" id="button-height-width" name="button-height-width" value="<?php echo$styledata[97]; ?>">
                                            </div>
                                        </div> 
                                        <div class="form-group row form-group-sm bottom-margin-right-js">
                                            <label for="button-margin-right" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Make Distance from Right Icon" >Margin Right</label>
                                            <div class="col-sm-6 nopadding">
                                                <input type="number" class="form-control" min="-20" max="100" step="1" id="button-margin-right" name="button-margin-right" value="<?php echo$styledata[99]; ?>">
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="ctu-ulitate-style-3-tabs" id="ctu-ulitate-style-3-id-2">
                                    <div class="iheu-admin-style-settings-div-css">
                                        <div class="form-group">
                                            <label for="iheu-css">Add Your Custom CSS Code Here <span>Pro Only</span></label>
                                            <textarea class="form-control" rows="4" id="iheu-css" name="iheu-css"><?php echo$styledata[83]; ?></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="ctu-ulitate-style-3-tabs" id="ctu-ulitate-style-3-id-1">
                                    <?php echo iheu_video_toturial(); ?>
                                </div>
                            </div> 

                        </div>    

                        <div class="iheu-style-setting-save">
                            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                            <?php wp_nonce_field("iheueffectsstyle") ?>
                            <input type="submit" class="btn btn-primary" name="data-submit" value="Save">
                        </div>
                    </form>
                    <script type="text/javascript">
                        jQuery(document).ready(function () {
                            jQuery(".ctu-ulimate-style-3 li:first").addClass("active");
                            jQuery(".ctu-ulitate-style-3-tabs:first").addClass("active");
                            jQuery(".ctu-ulimate-style-3 li").click(function () {
                                jQuery(".ctu-ulimate-style-3 li").removeClass("active");
                                jQuery(this).toggleClass("active");
                                jQuery(".ctu-ulitate-style-3-tabs").removeClass("active");
                                var activeTab = jQuery(this).attr("ref");
                                jQuery(activeTab).addClass("active");
                            });
                        });
                    </script>   
                </div>
                <div class="iheb-style-settings-preview">
                    <div class="iheb-style-settings-preview-heading">
                        <div class="iheb-style-settings-preview-heading-left">
                            Preview
                        </div>
                        <div class="iheb-style-settings-preview-heading-right">
                            <input type="text" class="form-control iheu-vendor-color"  data-format="rgb" data-opacity="true"  id="iheb-preview-data-background" name="iheb-preview-data-background" value="rgba(255, 255, 255, 1)">
                        </div>
                    </div>
                    <div class="iheb-preview-data" id="iheb-preview-data">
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
                                    .image-ultimate-hover-<?php echo $styleid; ?>{
                                        position: relative;
                                        width: 100%;
                                        height: 100%;
                                        -webkit-transition: all 0.35s ease-in-out;
                                        -moz-transition: all 0.35s ease-in-out;
                                        transition: all 0.35s ease-in-out;
                                        overflow: hidden;
                                    }
                                    .image-ultimate-hover-<?php echo $styleid; ?> .iheu-img {
                                        position: absolute;
                                        top: 0;
                                        bottom: 0;
                                        left: 0;
                                        right: 0;
                                        width: 100%;
                                        height: 100%;
                                    }
                                    .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info {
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
                                        z-index:1;
                                    }
                                    .image-ultimate-hover-animation-<?php echo $styleid; ?> {
                                        animation-duration: <?php echo $styledata[21]; ?>s;
                                    }
                                    .image-ultimate-hover-<?php echo $styleid; ?>, 
                                    .image-ultimate-hover-<?php echo $styleid; ?> .iheu-img, .image-ultimate-hover-<?php echo $styleid; ?> a .iheu-img,
                                    .image-ultimate-hover-<?php echo $styleid; ?> .iheu-img:before, .image-ultimate-hover-<?php echo $styleid; ?> a .iheu-img:before,
                                    .image-ultimate-hover-<?php echo $styleid; ?> .iheu-img img, .image-ultimate-hover-<?php echo $styleid; ?> a .iheu-img img,
                                    .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info, .image-ultimate-hover-<?php echo $styleid; ?> a .iheu-info{
                                        border-radius: <?php echo $styledata[3]; ?>%;
                                        -moz-border-radius:  <?php echo $styledata[3]; ?>%;
                                        -webkit-border-radius:  <?php echo $styledata[3]; ?>%;
                                        transition: 0.5s;
                                    }
                                    .image-ultimate-hover-padding-<?php echo $styleid; ?>{
                                        padding: <?php echo $styledata[9]; ?>px;
                                    }
                                    .image-ultimate-map-<?php echo $styleid; ?> {
                                        max-width: <?php echo $styledata[5]; ?>px;
                                        width: 100%;
                                        margin: 0 auto;
                                        position: relative;
                                    }
                                    .image-ultimate-map-<?php echo $styleid; ?>:after {
                                        padding-bottom: <?php echo $styledata[7] / $styledata[5] * 100; ?>%;
                                        content: "";
                                        display: block;
                                    }
                                    .image-ultimate-hover-<?php echo $styleid; ?> .iheu-img:before {
                                        position: absolute;
                                        display: block;
                                        content: '';
                                        width: 100%;
                                        height: 100%;
                                        box-shadow: inset 0 0 0 <?php echo $styledata[25]; ?>px <?php echo $styledata[27]; ?>;
                                    }
                                    .image-ultimate-hover-<?php echo $styleid; ?> .iheu-img {
                                        width: 100%;
                                        float: left;
                                    }
                                    .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info {
                                        background: <?php echo $styledata[13]; ?>;
                                        opacity: 0;
                                        -webkit-transition: all 0.8s ease-in-out;
                                        -moz-transition: all 0.8s ease-in-out;
                                        transition: all 0.8s ease-in-out;
                                    }
                                    .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data{
                                        display: table-cell;
                                        vertical-align: middle;
                                        text-align: center;
                                        padding: <?php echo $styledata[11]; ?>px; 
                                    }
                                    .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data a{
                                        display: inline-block;
                                        -webkit-transition: all 0.3s ease-in-out;
                                        -moz-transition: all 0.3s ease-in-out;
                                        transition: all 0.3s ease-in-out;
                                    }
                                    .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data a:first-child{
                                        margin-right: <?php echo $styledata[99]; ?>px;
                                    }
                                    .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data a:hover,
                                    .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data a:active,
                                    .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data a:focus{
                                        border:none;
                                        box-shadow: none;
                                    }
                                    .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data .fa{
                                        background: <?php echo $styledata[89]; ?>;
                                        -webkit-box-shadow: 0 0 1px rgba(0, 0, 0, 0.3);
                                        -moz-box-shadow: 0 0 1px rgba(0, 0, 0, 0.3);
                                        box-shadow: 0 0 1px rgba(0, 0, 0, 0.3);
                                        -webkit-border-radius: <?php echo $styledata[95]; ?>px;
                                        -moz-border-radius:<?php echo $styledata[95]; ?>px;
                                        border-radius: <?php echo $styledata[95]; ?>px;
                                        color: <?php echo $styledata[87]; ?>;
                                        display: inline-block;
                                        line-height: <?php echo $styledata[97]; ?>px;
                                        font-size: <?php echo $styledata[85]; ?>px;
                                        text-align: center;
                                        text-decoration: none;
                                        width: <?php echo $styledata[97]; ?>px;
                                        height: <?php echo $styledata[97]; ?>px;
                                        -webkit-transition: all 0.3s ease-in-out;
                                        -moz-transition: all 0.3s ease-in-out;
                                        transition: all 0.3s ease-in-out;
                                    }
                                    .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data .fa:hover{
                                        color: <?php echo $styledata[91]; ?>;
                                        background-color: <?php echo $styledata[93]; ?>;
                                    }
                                    <?php echo $styledata[83]; ?>
                                    .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-info {
                                        opacity: 1;
                                    }
                                    .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-info .iheu-data a:first-child{
                                        -webkit-transform-origin: 165% 50%;
                                        -moz-transform-origin: 165% 50%;
                                        -ms-transform-origin: 165% 50%;
                                        -o-transform-origin: 165% 50%;
                                        transform-origin: 165% 50%;
                                        -webkit-transform: rotateZ(0deg) scale(0);
                                        -moz-transform: rotateZ(0deg) scale(0);
                                        -ms-transform: rotateZ(0deg) scale(0);
                                        -o-transform: rotateZ(0deg) scale(0);
                                        transform: rotateZ(0deg) scale(0);
                                    }
                                    .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-info .iheu-data a:first-child{
                                        webkit-transform: rotateZ(360deg) scale(1);
                                        -moz-transform: rotateZ(360deg) scale(1);
                                        -ms-transform: rotateZ(360deg) scale(1);
                                        -o-transform: rotateZ(360deg) scale(1);
                                        transform: rotateZ(360deg) scale(1);
                                    }
                                    .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-info .iheu-data a:last-child{
                                        -webkit-transform: scale(0);
                                        -moz-transform: scale(0);
                                        -ms-transform: scale(0);
                                        -o-transform: scale(0);
                                        transform: scale(0);
                                    }
                                    .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-info .iheu-data a:last-child{
                                        -webkit-transform: scale(1);
                                        -moz-transform: scale(1);
                                        -ms-transform: scale(1);
                                        -o-transform: scale(1);
                                        transform: scale(1);
                                    }
                                    .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-info .iheu-data a:first-child{
                                        -webkit-transform: scale(0);
                                        -moz-transform: scale(0);
                                        -ms-transform: scale(0);
                                        -o-transform: scale(0);
                                        transform: scale(0);
                                    }
                                    .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-info .iheu-data a:first-child{
                                        -webkit-transform: scale(1);
                                        -moz-transform: scale(1);
                                        -ms-transform: scale(1);
                                        -o-transform: scale(1);
                                        transform: scale(1);
                                    }
                                    .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-info .iheu-data a:last-child{
                                        -webkit-transform-origin: -65% 50%;
                                        -moz-transform-origin: -65% 50%;
                                        -ms-transform-origin: -65% 50%;
                                        -o-transform-origin: -65% 50%;
                                        transform-origin: -65% 50%;
                                        -webkit-transform: rotateZ(0deg) scale(0);
                                        -moz-transform: rotateZ(0deg) scale(0);
                                        -ms-transform: rotateZ(0deg) scale(0);
                                        -o-transform: rotateZ(0deg) scale(0);
                                        transform: rotateZ(0deg) scale(0);
                                    }
                                    .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-info .iheu-data a:last-child{
                                        -webkit-transform: rotateZ(360deg) scale(1);
                                        -moz-transform: rotateZ(360deg) scale(1);
                                        -ms-transform: rotateZ(360deg) scale(1);
                                        -o-transform: rotateZ(360deg) scale(1);
                                        transform: rotateZ(360deg) scale(1);
                                    }
                                    .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-info .iheu-data a:first-child{
                                        -webkit-transform-origin: 105% 50%;
                                        -moz-transform-origin: 105% 50%;
                                        -ms-transform-origin: 105% 50%;
                                        -o-transform-origin: 105% 50%;
                                        transform-origin: 105% 50%;
                                        -webkit-transform: rotateZ(360deg) scale(0);
                                        -moz-transform: rotateZ(360deg) scale(0);
                                        -ms-transform: rotateZ(360deg) scale(0);
                                        -o-transform: rotateZ(360deg) scale(0);
                                        transform: rotateZ(360deg) scale(0);
                                    }
                                    .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-info .iheu-data a:first-child{
                                        -webkit-transform: rotateZ(0deg) scale(1);
                                        -moz-transform: rotateZ(0deg) scale(1);
                                        -ms-transform: rotateZ(0deg) scale(1);
                                        -o-transform: rotateZ(0deg) scale(1);
                                        transform: rotateZ(0deg) scale(1);
                                    }
                                    .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-info .iheu-data a:last-child{
                                        -webkit-transform-origin: -5% 50%;
                                        -moz-transform-origin: -5% 50%;
                                        -ms-transform-origin: -5% 50%;
                                        -o-transform-origin: -5% 50%;
                                        transform-origin: -5% 50%;
                                        -webkit-transform: rotateZ(360deg) scale(0);
                                        -moz-transform: rotateZ(360deg) scale(0);
                                        -ms-transform: rotateZ(360deg) scale(0);
                                        -o-transform: rotateZ(360deg) scale(0);
                                        transform: rotateZ(360deg) scale(0);
                                    }
                                    .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-info .iheu-data a:last-child{
                                        -webkit-transform: rotateZ(0deg) scale(1);
                                        -moz-transform: rotateZ(0deg) scale(1);
                                        -ms-transform: rotateZ(0deg) scale(1);
                                        -o-transform: rotateZ(0deg) scale(1);
                                        transform: rotateZ(0deg) scale(1);
                                    }
                                </style>
                                <?php
                                foreach ($listdata as $value) {
                                    if ($value['hoverimage'] != '') {
                                        $backgoundimage = 'style="background: linear-gradient( ' . $styledata[13] . ', ' . $styledata[13] . '), url(' . $value['hoverimage'] . ');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
                                    }
                                    if ($styledata[17] == '_blank') {
                                        $opennewtab = 'target="_blank"';
                                    }
                                    if ($value['data1'] != '') {
                                        $valuedata1 = ' <a ' . $opennewtab . ' href="' . $value['data1link'] . '"><i class="fa ' . $value['data1'] . '"></i></a>';
                                    }
                                    if ($value['data2'] != '') {
                                        $valuedata2 = ' <a ' . $opennewtab . ' href="' . $value['data2link'] . '"><i class="fa ' . $value['data2'] . '"></i></a>';
                                    }



                                    echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . ' iheu-editing">
                                            <div class="image-ultimate-map-' . $styleid . '">
                                                <div class="image-ultimate-map-absulate">
                                                    <div class="image-ultimate-hover image-ultimate-hover-' . $styleid . ' ' . $styledata[101] . '">
                                                        <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                        </div>
                                                           
                                                        <div class="iheu-info" ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                             ' . $valuedata1 . '
                                                             ' . $valuedata2 . '
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="iheu-admin-absulote">
                                                <div class="iheu-style-absulate-edit">
                                                    <form method="post"> ' . wp_nonce_field("iheueditdata") . '
                                                        <input type="hidden" name="item-id" value="' . $value['id'] . '">
                                                        <button class="btn btn-primary btn-xs" type="submit" value="edit" name="edit"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></button>
                                                    </form>
                                                </div>
                                                <div class="iheu-style-absulate-delete">
                                                    <form method="post">  ' . wp_nonce_field("iheudeletedata") . '
                                                        <input type="hidden" name="item-id" value="' . $value['id'] . '">
                                                        <button class="btn btn-danger btn-xs" type="submit" value="delete" name="delete"><i class="fa fa-trash-o" aria-hidden="true"></i></button>
                                                    </form>
                                                </div>
                                            </div>
                                         </div>';
                                }


                                echo ' <script type="text/javascript">
                                            jQuery(document).ready(function () {
                                                jQuery(".image-ultimate-hover-padding-' . $styleid . '").addClass("iheu-hidden").viewportChecker({
                                                     classToAdd: "iheu-visible image-ultimate-hover-animation-' . $styleid . ' ' . $styledata[19] . '",
                                                     offset: 100
                                                });
                                            });
                                       </script>';
                                ?>
                            </div>
                        </div>
                    </div>

                </div>
                <?php iheu_jquery_file_pass($styleid); ?>
            </div>

            <?php iheu_admin_style_panel_tab2($styleid); ?>


        </div>
    </div>
    <div id="iheb-add-new-item-data" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <form method="POST">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title">Add or Modify Form of Image Hover</h4>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="ctu-title">Font-awesome Icon 1</label>
                            <input type="text "class="form-control" id="iheu-icon-1" name="iheu-icon-1" value="<?php echo iheu_html_special_charecter($icon1); ?>">
                            <small class="form-text text-muted">Add Your Font Awesome icon ex. fa-facebook</small>
                        </div>

                        <div class="form-group">
                            <label for="iheu-link">Icon 1 Link</label>
                            <input type="text "class="form-control" id="iheu-icon-1-link" name="iheu-icon-1-link" value="<?php echo $link1; ?>">
                            <small class="form-text text-muted">Add Your Desire Link or Url Unless make it blank for Icon 1</small>
                        </div>
                        <div class="form-group">
                            <label for="iheu-icon-2">Font-awesome Icon 2</label>
                            <input type="text "class="form-control" id="iheu-icon-2" name="iheu-icon-2" value="<?php echo iheu_html_special_charecter($icon2); ?>">
                            <small class="form-text text-muted">Add Your Font Awesome icon ex. fa-facebook</small>
                        </div>

                        <div class="form-group">
                            <label for="iheu-icon-2-link">Icon 2 Link</label>
                            <input type="text "class="form-control" id="iheu-icon-2-link" name="iheu-icon-2-link" value="<?php echo $link2; ?>">
                            <small class="form-text text-muted">Add Your Desire Link or Url Unless make it blank for Icon 2</small>
                        </div>
                        <div class="form-group">
                            <label for="ctu-title">Image Url</label>
                            <div class="col-xs-12-div">
                                <div class="col-xs-8-div">
                                    <input type="text "class="form-control" id="iheu-image-upload-url" name="iheu-image-upload-url" value="<?php echo $image; ?>">
                                </div>
                                <div class="col-xs-4-div">
                                    <button type="button" id="iheu-image-upload-button" name="iheu-image-upload-button" class="btn btn-default">Upload Image</button>
                                </div>
                            </div>
                            <small class="form-text text-muted">Add or Modify Your Image link.</small>
                        </div>
                        <div class="form-group">
                            <label for="ctu-title">Hover Background Image <span>Pro Only</span></label>
                            <div class="col-xs-12-div">
                                <div class="col-xs-8-div">
                                    <input type="text "class="form-control" id="iheu-hover-image-upload-url" name="iheu-hover-image-upload-url" value="<?php echo $hoverimage; ?>">
                                </div>
                                <div class="col-xs-4-div">
                                    <button type="button" id="iheu-hover-image-upload-button" name="iheu-hover-image-upload-button" class="btn btn-default">Upload Image</button>
                                </div>
                            </div>
                            <small class="form-text text-muted">This Image will shown as Background image on Hover Image.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" id="item-id" name="item-id" value="<?php echo $itemid ?>">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                        <?php wp_nonce_field("iheuitemdata") ?>
                        <input type="submit" class="btn btn-primary" id="item-submit" name="submit" value="submit">
                    </div>
                </div>
            </form>

        </div>
    </div>

</div>

