<?php
if (!defined('ABSPATH'))
    exit;
if (!current_user_can('manage_options')) {
    wp_die(__('You do not have sufficient permissions to access this page.'));
}
$styleid = (int) $_GET['styleid'];
global $wpdb;
$table_list = $wpdb->prefix . 'image_hover_ultimate_list';
$table_name = $wpdb->prefix . 'image_hover_ultimate_style';
$title = '';
$files = '';
$link = '';
$bottom = '';
$image = '';
$itemid = '';

if (!empty($_POST['submit']) && $_POST['submit'] == 'submit') {
     $ihtitle = $_POST['iheu-title'];
    $ihfiles = $_POST['iheu-desc'];
    $ihbotton = $_POST['iheu-bottom'];
    $ihlink = sanitize_text_field($_POST['iheu-link']);
    $ihimage = sanitize_text_field($_POST['iheu-image-upload-url']);
    if ($_POST['item-id'] == '') {

        $wpdb->query($wpdb->prepare("INSERT INTO {$table_list} (title, files, buttom_text, link, image, styleid) VALUES ( %s, %s, %s, %s, %s, %d)", array($ihtitle, $ihfiles, $ihbotton, $ihlink, $ihimage, $styleid)));
    }
    if ($_POST['item-id'] != '' && is_numeric($_POST['item-id'])) {
        $item_id = (int) $_POST['item-id'];
        $wpdb->update("$table_list", array("title" => $ihtitle, "files" => $ihfiles, "buttom_text" => $ihbotton, "link" => $ihlink, "image" => $ihimage), array('id' => $item_id), array('%s', '%s'), array('%d'));
    }
}
if (!empty($_POST['edit']) && is_numeric($_POST['item-id'])) {
    $item_id = (int) $_POST['item-id'];
    $data = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_list WHERE id = %d ", $item_id), ARRAY_A);
    $title = $data['title'];
    $files = $data['files'];
    $link = $data['link'];
    $bottom = $data['buttom_text'];
    $image = $data['image'];
    $itemid = $data['id'];
    echo '<script type="text/javascript"> jQuery(document).ready(function () {setTimeout(function() { jQuery("#iheb-add-new-item-data").modal("show")  }, 500); });</script>';
}
if (!empty($_POST['delete']) && is_numeric($_POST['item-id'])) {
    $item_id = (int) $_POST['item-id'];
    $wpdb->query($wpdb->prepare("DELETE FROM {$table_list} WHERE id = %d ", $item_id));
}
if (!empty($_POST['data-submit']) && $_POST['data-submit'] == 'Save') {
    $data = 'iheu-item |' . sanitize_text_field($_POST['iheu-item']) . '| image-width |' . sanitize_text_field($_POST['image-width']) . '| image-height |' . sanitize_text_field($_POST['image-height']) . '|'
            . ' image-padding-top-bottom |' . sanitize_text_field($_POST['image-padding-top-bottom']) . '|image-padding-left-right |' . sanitize_text_field($_POST['image-padding-left-right']) . '|'
            . ' open-in-new-tab | | background-color |rgba(125, 125, 125, 1)| inner-shadow |0|'
            . ' inner-shadow-color |rgba(209, 209, 209, 0.24)| box-shadow |0| box-shadow-color |0|'
            . 'heading-font-size |24| heading-font-color |#ffffff| heading-font-familly | |'
            . ' heading-font-weight |' . sanitize_text_field($_POST['heading-font-weight']) . '| heading-underline |' . sanitize_text_field($_POST['heading-underline']) . '| underline-color |#ffffff| '
            . 'heading-padding-top |' . sanitize_text_field($_POST['heading-padding-top']) . '| heading-padding-bottom |' . sanitize_text_field($_POST['heading-padding-bottom']) . '| text-shadow-color |#ffffff|'
            . ' desc-font-size |16| desc-font-color |#ffffff| desc-font-familly | |'
            . ' desc-font-weight |' . sanitize_text_field($_POST['desc-font-weight']) . '| desc-padding-top |' . sanitize_text_field($_POST['desc-padding-top']) . '| desc-padding-bottom |' . sanitize_text_field($_POST['desc-padding-bottom']) . '|'
            . ' bottom-font-size |14| bottom-font-color |#ffffff|'
            . ' bottom-font-background |rgba(120, 120, 120, 1)| bottom-font-familly | |'
            . ' bottom-font-weight |' . sanitize_text_field($_POST['bottom-font-weight']) . '| bottom-hover-color |#6b6b6b|'
            . ' bottom-hover-background |rgba(255, 255, 255, 1)| bottom-padding-top-bottom |' . sanitize_text_field($_POST['bottom-padding-top-bottom']) . '|'
            . ' bottom-padding-left-right |' . sanitize_text_field($_POST['bottom-padding-left-right']) . '| bottom-align |' . sanitize_text_field($_POST['bottom-align']) . '|'
            . ' bottom-margin-left |' . sanitize_text_field($_POST['bottom-margin-left']) . '| bottom-margin-right |' . sanitize_text_field($_POST['bottom-margin-right']) . '|'
            . ' iheu-css | | iheu-image-style |' . sanitize_text_field($_POST['iheu-image-style']) . '| |';

    $data = sanitize_text_field($data);
    $wpdb->query($wpdb->prepare("UPDATE $table_name SET css = %s WHERE id = %d", $data, $styleid));
}
$listdata = $wpdb->get_results($wpdb->prepare("SELECT * FROM $table_list WHERE styleid = %d ORDER by id ASC ", $styleid), ARRAY_A);
$styledata = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d ", $styleid), ARRAY_A);
$styledata = $styledata['css'];

$styledata = explode('|', $styledata);
?>

<div class="wrap">
    <?php iheu_promote_free();
    ?>
    <div class="iheu-admin-wrapper">
        <div class="iheu-admin-row">
            <div class="iheu-style-panel-left">
                <?php iheu_admin_style_panel($styledata); ?>
                <div class="iheb-style-settings-preview">
                    <?php iheu_admin_style_panel_tab1(); ?>
                    <div class="iheb-preview-data" id="iheb-preview-data">
                        <style>
                            .image-ultimate-hover-padding-<?php echo $styleid; ?>{
                                padding: <?php echo $styledata[7]; ?>px <?php echo $styledata[9]; ?>px;
                            }
                            .image-ultimate-map-<?php echo $styleid; ?>{
                                max-width: <?php echo $styledata[3]; ?>px;
                                width: 100%;
                                margin: 0 auto;
                                position: relative;
                            }
                            .image-ultimate-map-<?php echo $styleid; ?>:after{
                                padding-bottom: <?php echo $styledata[3] / $styledata[5] * 100; ?>%;
                                content: "";
                                display: block;
                            }
                            .image-ultimate-hover-<?php echo $styleid; ?> {
                                position: relative;
                                width: 100%;
                                text-align: center;
                                height: 100%;
                                height: 100%;
                                text-align: center;
                                margin: 0 auto;
                            }
                            .image-ultimate-hover-<?php echo $styleid; ?> .hover-img img{
                                position: absolute;
                                top: 0;
                                bottom: 0;
                                left: 0;
                                right: 0;
                                width: 100% !important; 
                                height: 100% !important;
                                -webkit-box-sizing: border-box;
                                -moz-box-sizing: border-box;
                                box-sizing: border-box;
                            }
                            .image-ultimate-hover-<?php echo $styleid; ?> .hover-img, image-ultimate-hover-<?php echo $styleid; ?> a .hover-img {
                                opacity: 1;
                                -webkit-transition: all 0.4s ease-in-out;
                                -moz-transition: all 0.4s ease-in-out;
                                transition: all 0.4s ease-in-out;
                                z-index:1;
                                position: relative;
                                box-shadow: 0 0 <?php echo $styledata[19]; ?>px <?php echo $styledata[21]; ?>;
                                width: 100%;
                                height: 100%;
                            }
                            .image-ultimate-hover-<?php echo $styleid; ?> .hover-img:before, .image-ultimate-hover-<?php echo $styleid; ?> a .hover-img:before{
                                position: absolute;
                                display: block;
                                content: '';
                                width: 100%;
                                height: 100%;
                                -webkit-transition: all .35s ease-in-out;
                                -moz-transition: all .35s ease-in-out;
                                transition: all .35s ease-in-out;
                                box-shadow: inset 0 0 0 <?php echo $styledata[15]; ?>px <?php echo $styledata[17]; ?>;
                                z-index: 1; 
                            }
                            .image-ultimate-hover-<?php echo $styleid; ?> .image-ultimate-info{
                                position: absolute;
                                opacity: 0;
                                -webkit-backface-visibility: hidden;
                                backface-visibility: hidden;
                                background: <?php echo $styledata[13]; ?>;
                                top: 0;
                                box-shadow: 0 0 <?php echo $styledata[19]; ?>px <?php echo $styledata[21]; ?>;
                                bottom: 0;
                                left: 0;
                                right: 0
                            }
                            .image-ultimate-hover-<?php echo $styleid; ?> .image-ultimate-info h3{
                                color: <?php echo $styledata[25]; ?>;
                                font-size: <?php echo $styledata[23]; ?>px;
                                position: relative;
                                padding: <?php echo $styledata[35]; ?>% 10% <?php echo $styledata[37]; ?>%;
                                text-shadow: 0 0 1px <?php echo $styledata[39]; ?>, 0 1px 2px rgba(0, 0, 0, 0.3);
                                font-family: <?php echo iheu_font_familly_special_charecter($styledata[27]); ?>;
                                font-wight: <?php echo $styledata[29]; ?>;
                                margin: 0 10%;

                                <?php
                                if ($styledata[31] == 'yes') {
                                    echo 'border-bottom: 1px solid ' . $styledata[33] . ';';
                                }
                                ?>
                            }
                            .image-ultimate-hover-<?php echo $styleid; ?>  .image-ultimate-info p{
                                color: <?php echo $styledata[43]; ?>;
                                padding: <?php echo $styledata[49]; ?>% 0 <?php echo $styledata[51]; ?>%;
                                margin: 0 10%;
                                line-height: 140%;
                                overflow:hidden;
                                font-size: <?php echo $styledata[41]; ?>px;
                                font-weight: <?php echo $styledata[47]; ?>;
                                font-family: <?php echo iheu_font_familly_special_charecter($styledata[45]); ?>;
                            }
                            .image-ultimate-hover-<?php echo $styleid; ?> a.image-ultimate-button{
                                padding: <?php echo $styledata[67]; ?>px <?php echo $styledata[69]; ?>px;
                                border-radius: 5px;
                                text-align: center;
                                font-size: <?php echo $styledata[53]; ?>px;
                                font-family: <?php echo iheu_font_familly_special_charecter($styledata[59]); ?>;
                                color: <?php echo $styledata[55]; ?> !important;
                                border: 1px solid <?php echo $styledata[55]; ?>;
                                font-weight: <?php echo $styledata[61]; ?>;
                                background-color:<?php echo $styledata[57]; ?>;
                                text-decoration: none;
                                transition: all 0.3s ease;
                                <?php
                                echo $styledata[71];
                                if ($styledata[71] == 'float: left ;') {
                                    echo 'margin-left: ' . $styledata[73] . '%';
                                }
                                if ($styledata[71] == 'float: right;') {
                                    echo 'margin-right: ' . $styledata[75] . '%';
                                }
                                ?>;
                            }
                            .image-ultimate-hover-<?php echo $styleid; ?>  a:hover.image-ultimate-button{
                                color: <?php echo $styledata[63]; ?> !important;
                                background-color:<?php echo $styledata[65]; ?>;
                            }
                            .image-ultimate-hover-<?php echo $styleid; ?> a:hover .hover-img, .image-ultimate-hover-<?php echo $styleid; ?>:hover .hover-img {
                                opacity: 0;
                                visibility: hidden;

                            }
                            .image-ultimate-hover-<?php echo $styleid; ?> a:hover .image-ultimate-info, .image-ultimate-hover-<?php echo $styleid; ?>:hover .image-ultimate-info {
                                visibility: visible;
                                opacity: 1;
                                transition:2s
                            }

                            .image-ultimate-hover-<?php echo $styleid; ?> .hover-img {
                                -webkit-transition: all 0.5s ease;
                                -moz-transition: all 0.5s ease;
                                -o-transition: all 0.5s ease;
                                -ms-transition: all 0.5s ease;
                                transition: all 0.5s ease;
                                -webkit-transform: scale(1) translateX(0);
                                -moz-transform: scale(1) translateX(0);
                                -ms-transform: scale(1) translateX(0);
                                -o-transform: scale(1) translateX(0);
                                transform: scale(1) translateX(0);
                            }
                            .image-ultimate-hover-<?php echo $styleid; ?> a:hover .hover-img, .image-ultimate-hover-<?php echo $styleid; ?>:hover .hover-img {
                                -webkit-transform: rotate(-20deg);
                                -moz-transform: rotate(-20deg);
                                -o-transform: rotate(-20deg);
                                -ms-transform: rotate(-20deg);
                                transform: rotate(-20deg);
                                -webkit-transform: scale(0.5) translateX(-100%);
                                -moz-transform: scale(0.5) translateX(-100%);
                                -ms-transform: scale(0.5) translateX(-100%);
                                -o-transform: scale(0.5) translateX(-100%);
                                transform: scale(0.5) translateX(-100%);
                            }
                            <?php echo $styledata[77]; ?>
                        </style>

                        <div class="image-ultimate-container"> 
                            <div class="image-ultimate-row">
                                <?php
                                  foreach ($listdata as $value) {

                                    if ($value['title'] != '') {
                                        $valuetitle = '<h3>' . iheu_html_special_charecter($value['title']) . '</h3>';
                                    }
                                    if ($value['files']) {
                                        $valuedesc = '<p>' . iheu_html_special_charecter($value['files']) . '</p>';
                                    }
                                    $valueurl = $value['link'];

                                    if ($valueurl == '') {
                                        $valuedata = '<div class="hover-img">
                                                            <img src="' . $value['image'] . '" alt="' . iheu_html_special_charecter($value['title']) . '">
                                                        </div>
                                                        <div class="image-ultimate-info">
                                                        ' . $valuetitle . '
                                                        ' . $valuedesc . '
                                                        </div>';
                                    }
                                    if ($value['link'] != '' && $value['buttom_text'] == '') {
                                        $valuedata = '<a target="' . $styledata[11] . '" href="' . $value['link'] . '"><div class="hover-img">
                                                            <img src="' . $value['image'] . '" alt="' . iheu_html_special_charecter($value['title']) . '">
                                                        </div>
                                                        <div class="image-ultimate-info">
                                                        ' . $valuetitle . '
                                                        ' . $valuedesc . '
                                                        </div></a>';
                                    }
                                    if ($value['link'] != '' && $value['buttom_text'] != '') {
                                        $valuedata = '<div class="hover-img">
                                                            <img src="' . $value['image'] . '" alt="' . iheu_html_special_charecter($value['title']) . '">
                                                        </div>
                                                        <div class="image-ultimate-info">
                                                        ' . $valuetitle . '
                                                        ' . $valuedesc . '
                                                        <a target="' . $styledata[11] . '" href="" class="image-ultimate-button">' . iheu_html_special_charecter($value['buttom_text']) . '</a>    
                                                        </div>';
                                    }

                                    echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . ' iheu-editing">
                                               
                                                <div class="image-ultimate-map-' . $styleid . '">
                                                    <div class="image-ultimate-map-absulate">
                                                        <div class="image-ultimate-hover-' . $styleid . '  ' . $styledata[79] . '">
                                                          ' . $valuedata . ' 
                                                        </div> 
                                                    </div>
                                                </div>  
                                                 <div class="iheu-admin-absulote"> 
                                                    <div class="iheu-style-absulate-edit">
                                                        <form method="post">
                                                            <input type="hidden" name="item-id" value="' . $value['id'] . '">
                                                            <button class="btn btn-primary btn-xs" type="submit" value="edit" name="edit"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></button>
                                                        </form>
                                                    </div> 
                                                    <div class="iheu-style-absulate-delete">
                                                        <form method="post">
                                                            <input type="hidden" name="item-id" value="' . $value['id'] . '">
                                                            <button class="btn btn-danger btn-xs" type="submit" value="delete" name="delete"><i class="fa fa-trash-o" aria-hidden="true"></i></button>  
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>';
                                }
                                ?>


                            </div>
                            <div class="live-data-preview">

                            </div>
                        </div>
                    </div>
                </div>
                <?php iheu_jquery_file_pass($styleid); ?>
            </div>

            <?php iheu_admin_style_panel_tab2($styleid); ?>


        </div>
    </div>
    <?php iheu_admin_style_item_data($title, $files, $link, $bottom, $image, $itemid); ?>

</div>

