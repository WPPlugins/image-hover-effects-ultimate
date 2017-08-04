<?php

function iheu_ultimate_oxi_shortcode_function($data) {
    $id = (int) $data;
    global $wpdb;
    $table_name = $wpdb->prefix . 'image_hover_ultimate_style';
    $table_list = $wpdb->prefix . 'image_hover_ultimate_list';
    $styledata = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d ", $id), ARRAY_A);
    $listdata = $wpdb->get_results($wpdb->prepare("SELECT * FROM $table_list WHERE styleid = %d ORDER by id ASC ", $id), ARRAY_A);
    $stylecss = explode('|', $styledata['css']);
    if ($styledata['style_name'] == 'button-1') {
        iheu_ultimate_oxi_shortcode_button1($id, $stylecss, $listdata);
    }
    if ($styledata['style_name'] == 'button-2') {
        iheu_ultimate_oxi_shortcode_button2($id, $stylecss, $listdata);
    }if ($styledata['style_name'] == 'button-3') {
        iheu_ultimate_oxi_shortcode_button3($id, $stylecss, $listdata);
    }
    if ($styledata['style_name'] == 'button-4') {
        iheu_ultimate_oxi_shortcode_button4($id, $stylecss, $listdata);
    }if ($styledata['style_name'] == 'button-5') {
        iheu_ultimate_oxi_shortcode_button5($id, $stylecss, $listdata);
    }
    if ($styledata['style_name'] == 'square-1') {
        iheu_ultimate_oxi_shortcode_square1($id, $stylecss, $listdata);
    }
    if ($styledata['style_name'] == 'square-2') {
        iheu_ultimate_oxi_shortcode_square2($id, $stylecss, $listdata);
    }
    if ($styledata['style_name'] == 'square-3') {
        iheu_ultimate_oxi_shortcode_square3($id, $stylecss, $listdata);
    }
    if ($styledata['style_name'] == 'square-4') {
        iheu_ultimate_oxi_shortcode_square4($id, $stylecss, $listdata);
    }
    if ($styledata['style_name'] == 'square-5') {
        iheu_ultimate_oxi_shortcode_square5($id, $stylecss, $listdata);
    }
    if ($styledata['style_name'] == 'square-6') {
        iheu_ultimate_oxi_shortcode_square6($id, $stylecss, $listdata);
    }
    if ($styledata['style_name'] == 'square-7') {
        iheu_ultimate_oxi_shortcode_square7($id, $stylecss, $listdata);
    }
    if ($styledata['style_name'] == 'square-8') {
        iheu_ultimate_oxi_shortcode_square8($id, $stylecss, $listdata);
    }
    if ($styledata['style_name'] == 'square-9') {
        iheu_ultimate_oxi_shortcode_square9($id, $stylecss, $listdata);
    }
    if ($styledata['style_name'] == 'square-10') {
        iheu_ultimate_oxi_shortcode_square10($id, $stylecss, $listdata);
    }
    if ($styledata['style_name'] == 'square-11') {
        iheu_ultimate_oxi_shortcode_square11($id, $stylecss, $listdata);
    }
    if ($styledata['style_name'] == 'square-12') {
        iheu_ultimate_oxi_shortcode_square12($id, $stylecss, $listdata);
    }
    if ($styledata['style_name'] == 'square-13') {
        iheu_ultimate_oxi_shortcode_square13($id, $stylecss, $listdata);
    }
    if ($styledata['style_name'] == 'square-14') {
        iheu_ultimate_oxi_shortcode_square14($id, $stylecss, $listdata);
    }
    if ($styledata['style_name'] == 'square-15') {
        iheu_ultimate_oxi_shortcode_square15($id, $stylecss, $listdata);
    }
    if ($styledata['style_name'] == 'general-1') {
        iheu_ultimate_oxi_shortcode_general1($id, $stylecss, $listdata);
    }
    if ($styledata['style_name'] == 'general-2') {
        iheu_ultimate_oxi_shortcode_general2($id, $stylecss, $listdata);
    }
    if ($styledata['style_name'] == 'general-3') {
        iheu_ultimate_oxi_shortcode_general3($id, $stylecss, $listdata);
    }
    if ($styledata['style_name'] == 'general-4') {
        iheu_ultimate_oxi_shortcode_general4($id, $stylecss, $listdata);
    }
    if ($styledata['style_name'] == 'general-5') {
        iheu_ultimate_oxi_shortcode_general5($id, $stylecss, $listdata);
    }
    if ($styledata['style_name'] == 'general-6') {
        iheu_ultimate_oxi_shortcode_general6($id, $stylecss, $listdata);
    }
    if ($styledata['style_name'] == 'general-7') {
        iheu_ultimate_oxi_shortcode_general7($id, $stylecss, $listdata);
    }
    if ($styledata['style_name'] == 'general-8') {
        iheu_ultimate_oxi_shortcode_general8($id, $stylecss, $listdata);
    }
    if ($styledata['style_name'] == 'general-9') {
        iheu_ultimate_oxi_shortcode_general9($id, $stylecss, $listdata);
    }
    if ($styledata['style_name'] == 'general-10') {
        iheu_ultimate_oxi_shortcode_general10($id, $stylecss, $listdata);
    }
    if ($styledata['style_name'] == 'general-11') {
        iheu_ultimate_oxi_shortcode_general11($id, $stylecss, $listdata);
    }
    if ($styledata['style_name'] == 'general-12') {
        iheu_ultimate_oxi_shortcode_general12($id, $stylecss, $listdata);
    }
    if ($styledata['style_name'] == 'general-13') {
        iheu_ultimate_oxi_shortcode_general13($id, $stylecss, $listdata);
    }
    if ($styledata['style_name'] == 'general-14') {
        iheu_ultimate_oxi_shortcode_general14($id, $stylecss, $listdata);
    }
    if ($styledata['style_name'] == 'general-15') {
        iheu_ultimate_oxi_shortcode_general15($id, $stylecss, $listdata);
    }
    if ($styledata['style_name'] == 'style1') {
        iheu_ultimate_oxi_shortcode_style1($id, $stylecss, $listdata);
    }if ($styledata['style_name'] == 'style2') {
        iheu_ultimate_oxi_shortcode_style2($id, $stylecss, $listdata);
    }if ($styledata['style_name'] == 'style3') {
        iheu_ultimate_oxi_shortcode_style3($id, $stylecss, $listdata);
    }if ($styledata['style_name'] == 'style4') {
        iheu_ultimate_oxi_shortcode_style4($id, $stylecss, $listdata);
    }if ($styledata['style_name'] == 'style5') {
        iheu_ultimate_oxi_shortcode_style5($id, $stylecss, $listdata);
    }if ($styledata['style_name'] == 'style6') {
        iheu_ultimate_oxi_shortcode_style6($id, $stylecss, $listdata);
    }if ($styledata['style_name'] == 'style7') {
        iheu_ultimate_oxi_shortcode_style7($id, $stylecss, $listdata);
    }if ($styledata['style_name'] == 'style8') {
        iheu_ultimate_oxi_shortcode_style8($id, $stylecss, $listdata);
    }if ($styledata['style_name'] == 'style9') {
        iheu_ultimate_oxi_shortcode_style9($id, $stylecss, $listdata);
    }if ($styledata['style_name'] == 'style10') {
        iheu_ultimate_oxi_shortcode_style10($id, $stylecss, $listdata);
    }if ($styledata['style_name'] == 'style11') {
        iheu_ultimate_oxi_shortcode_style11($id, $stylecss, $listdata);
    }if ($styledata['style_name'] == 'style12') {
        iheu_ultimate_oxi_shortcode_style12($id, $stylecss, $listdata);
    }if ($styledata['style_name'] == 'style13') {
        iheu_ultimate_oxi_shortcode_style13($id, $stylecss, $listdata);
    }if ($styledata['style_name'] == 'style14') {
        iheu_ultimate_oxi_shortcode_style14($id, $stylecss, $listdata);
    }if ($styledata['style_name'] == 'style15') {
        iheu_ultimate_oxi_shortcode_style15($id, $stylecss, $listdata);
    }
}

function iheu_ultimate_oxi_shortcode_button1($styleid, $styledata, $listdata) {
    wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_style('font-awesome', plugins_url('css-js/font-awesome.min.css', __FILE__));
    ?>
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
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data a:first-child{
                    margin-right: <?php echo $styledata[99]; ?>px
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
                    z-index:1;
                }
            </style>

            <?php
            foreach ($listdata as $value) {
                $backgoundimage = '';
                $opennewtab = '';
                $valuedata1 = '';
                $valuedata2 = '';
                 if($value['hoverimage'] != ''){
                        $backgoundimage = 'style="background: linear-gradient( '.$styledata[13].', '.$styledata[13].'), url('.$value['hoverimage'].');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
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

                echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . '">
                                            <div class="image-ultimate-map-' . $styleid . '">
                                                <div class="image-ultimate-map-absulate">
                                                    <div class="image-ultimate-hover image-ultimate-hover-' . $styleid . '">
                                                        <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                        </div>
                                                           
                                                         <div class="iheu-info"  '.$backgoundimage.'>
                                                            <div class="iheu-data">
                                                             ' . $valuedata1 . '
                                                             ' . $valuedata2 . '
                                                            </div>
                                                        </div>
                                                    </div>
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

    <?php
}

function iheu_ultimate_oxi_shortcode_button2($styleid, $styledata, $listdata) {
    wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_style('font-awesome', plugins_url('css-js/font-awesome.min.css', __FILE__));
    ?>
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
                .image-ultimate-hover-<?php echo $styleid; ?>{
                    overflow: hidden;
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
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data a:first-child{
                    margin-right: <?php echo $styledata[99]; ?>px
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
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-info {
                    left: -100%;
                    top: 0;
                    height: 100%;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-info {
                    left: 0;
                    top: 0;
                    height: 100%;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-info {
                    left: 100%;
                    top: 0;
                    height: 100%;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-info {
                    left: 0;
                    top: 0;
                    height: 100%;
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-info {
                    left: 0;
                    top: -100%;
                    width: 100%;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-info {
                    left: 0;
                    top: 0%;
                    width: 100%;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-info {
                    left: 0;
                    top: 100%;
                    width: 100%;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top:hover .iheu-info {
                    left: 0;
                    top: 0%;
                    width: 100%;
                }
            </style>
            <?php
            foreach ($listdata as $value) {
                $backgoundimage = '';
                $opennewtab = '';
                $valuedata1 = '';
                $valuedata2 = '';
                 if($value['hoverimage'] != ''){
                        $backgoundimage = 'style="background: linear-gradient( '.$styledata[13].', '.$styledata[13].'), url('.$value['hoverimage'].');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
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
                echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . '">
                                            <div class="image-ultimate-map-' . $styleid . '">
                                                <div class="image-ultimate-map-absulate">
                                                    <div class="image-ultimate-hover image-ultimate-hover-' . $styleid . ' ' . $styledata[101] . '">
                                                        <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                        </div>
                                                         <div class="iheu-info"  '.$backgoundimage.'>
                                                            <div class="iheu-data">
                                                             ' . $valuedata1 . '
                                                             ' . $valuedata2 . '
                                                            </div>
                                                        </div>
                                                    </div>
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
    <?php
}

function iheu_ultimate_oxi_shortcode_button3($styleid, $styledata, $listdata) {
    wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_style('font-awesome', plugins_url('css-js/font-awesome.min.css', __FILE__));
    ?>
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
                    transform: translateX(-100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-info .iheu-data a:first-child{
                    transform: translateX(0%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-info .iheu-data a:last-child{
                    transform: translateX(100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-info .iheu-data a:last-child{
                    transform: translateX(0%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-info .iheu-data a:first-child{
                    transform: translateX(100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-info .iheu-data a:first-child{
                    transform: translateX(0%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-info .iheu-data a:last-child{
                    transform: translateX(-100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-info .iheu-data a:last-child{
                    transform: translateX(0%);
                }
            </style>
            <?php
            foreach ($listdata as $value) {
                $backgoundimage = '';
                $opennewtab = '';
                $valuedata1 = '';
                $valuedata2 = '';
                 if($value['hoverimage'] != ''){
                        $backgoundimage = 'style="background: linear-gradient( '.$styledata[13].', '.$styledata[13].'), url('.$value['hoverimage'].');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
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
                                                         <div class="iheu-info"  '.$backgoundimage.'>
                                                            <div class="iheu-data">
                                                             ' . $valuedata1 . '
                                                             ' . $valuedata2 . '
                                                            </div>
                                                        </div>
                                                    </div>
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
    <?php
}

function iheu_ultimate_oxi_shortcode_button4($styleid, $styledata, $listdata) {
    wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_style('font-awesome', plugins_url('css-js/font-awesome.min.css', __FILE__));
    ?>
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
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-info .iheu-data a{
                    -webkit-transform: scale(1.5);
                    -moz-transform: scale(1.5);
                    -ms-transform: scale(1.5);
                    -o-transform: scale(1.5);
                    transform: scale(1.5);
                    opacity: 0;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-info .iheu-data a{
                    -webkit-transform: scale(1);
                    -moz-transform: scale(1);
                    -ms-transform: scale(1);
                    -o-transform: scale(1);
                    transform: scale(1);
                    opacity: 1;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-info .iheu-data a{
                    -webkit-transform: scale(0.5);
                    -moz-transform: scale(0.5);
                    -ms-transform: scale(0.5);
                    -o-transform: scale(0.5);
                    transform: scale(0.5);
                    opacity: 0;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-info .iheu-data a{
                    -webkit-transform: scale(1);
                    -moz-transform: scale(1);
                    -ms-transform: scale(1);
                    -o-transform: scale(1);
                    transform: scale(1);
                    opacity: 1;
                }
            </style>
            <?php
            foreach ($listdata as $value) {
                $backgoundimage = '';
                $opennewtab = '';
                $valuedata1 = '';
                $valuedata2 = '';
                 if($value['hoverimage'] != ''){
                        $backgoundimage = 'style="background: linear-gradient( '.$styledata[13].', '.$styledata[13].'), url('.$value['hoverimage'].');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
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
                echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . '">
                                            <div class="image-ultimate-map-' . $styleid . '">
                                                <div class="image-ultimate-map-absulate">
                                                    <div class="image-ultimate-hover image-ultimate-hover-' . $styleid . ' ' . $styledata[101] . '">
                                                        <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                        </div>
                                                         <div class="iheu-info"  '.$backgoundimage.'>
                                                            <div class="iheu-data">
                                                             ' . $valuedata1 . '
                                                             ' . $valuedata2 . '
                                                            </div>
                                                        </div>
                                                    </div>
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
    <?php
}

function iheu_ultimate_oxi_shortcode_button5($styleid, $styledata, $listdata) {
    wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_style('font-awesome', plugins_url('css-js/font-awesome.min.css', __FILE__));
    ?>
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
                $backgoundimage = '';
                $opennewtab = '';
                $valuedata1 = '';
                $valuedata2 = '';
                 if($value['hoverimage'] != ''){
                        $backgoundimage = 'style="background: linear-gradient( '.$styledata[13].', '.$styledata[13].'), url('.$value['hoverimage'].');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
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



                echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . '">
                                            <div class="image-ultimate-map-' . $styleid . '">
                                                <div class="image-ultimate-map-absulate">
                                                    <div class="image-ultimate-hover image-ultimate-hover-' . $styleid . ' ' . $styledata[101] . '">
                                                        <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                        </div>
                                                           
                                                         <div class="iheu-info"  '.$backgoundimage.'>
                                                            <div class="iheu-data">
                                                             ' . $valuedata1 . '
                                                             ' . $valuedata2 . '
                                                            </div>
                                                        </div>
                                                    </div>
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
    <?php
}

function iheu_ultimate_oxi_shortcode_square1($styleid, $styledata, $listdata) {

    wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[37] . '|' . $styledata[51] . '|' . $styledata[63] . '');
    ?>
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
                }
                .image-ultimate-hover-animation-<?php echo $styleid; ?> {
                    animation-duration: <?php echo $styledata[21]; ?>s;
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
                    opacity: 1;
                    -webkit-transition: all 0.5s ease-in-out;
                    -moz-transition: all 0.5s ease-in-out;
                    transition: all 0.5s ease-in-out;
                    -webkit-transform: rotate(0deg) scale(1);
                    -moz-transform: rotate(0deg) scale(1);
                    -ms-transform: rotate(0deg) scale(1);
                    -o-transform: rotate(0deg) scale(1);
                    transform: rotate(0deg) scale(1);
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info {
                    background: <?php echo $styledata[13]; ?>;
                    visibility: hidden;
                    -webkit-transition: all 0.5s 0.3s ease-in-out;
                    -moz-transition: all 0.5s 0.3s ease-in-out;
                    transition: all 0.35s 0.5s ease-in-out;
                    -webkit-transform: rotate(720deg) scale(0);
                    -moz-transform: rotate(720deg) scale(0);
                    -ms-transform: rotate(720deg) scale(0);
                    -o-transform: rotate(720deg) scale(0);
                    transform: rotate(720deg) scale(0);
                    opacity: 0;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data{
                    display: table-cell;
                    <?php echo $styledata[15]; ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info h3 {
                    font-size: <?php echo $styledata[33]; ?>px;
                    font-weight: <?php echo $styledata[39]; ?>;
                    padding: <?php echo $styledata[87]; ?>px <?php echo $styledata[11]; ?>px; 
                    margin-bottom: <?php echo $styledata[45]; ?>px;
                    margin-top: <?php echo $styledata[89]; ?>px;
                    line-height: 120%;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[37]); ?>;
                    width:100%;
                    float: left;
                    color: <?php echo $styledata[35]; ?>;
                    background-color: <?php echo $styledata[85]; ?>;
                    <?php
                    if ($styledata[41] == 'yes') {
                        echo ' border-bottom: 1px solid currentColor;';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info p {
                    font-size: <?php echo $styledata[47]; ?>px;
                    font-weight: <?php echo $styledata[53]; ?>;
                    margin-bottom: <?php echo $styledata[55]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    width:100%;
                    float: left;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[51]); ?>;
                    color: <?php echo $styledata[49]; ?>;
                    padding:0 <?php echo $styledata[11]; ?>px; 
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button{
                    padding: <?php echo $styledata[73]; ?>px <?php echo $styledata[75]; ?>px;
                    -webkit-border-radius: <?php echo $styledata[71]; ?>px;
                    -moz-border-radius: <?php echo $styledata[71]; ?>px;
                    border-radius: <?php echo $styledata[71]; ?>px;
                    font-weight: <?php echo $styledata[65]; ?>;
                    font-size: <?php echo $styledata[57]; ?>px;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[63]); ?>;
                    background: <?php echo $styledata[61]; ?>;
                    color: <?php echo $styledata[59]; ?>;
                    text-decoration: none;
                    display:-webkit-inline-box;
                    <?php echo $styledata[77]; ?>
                    <?php
                    if ($styledata[77] == 'float: left ;') {
                        echo 'margin-left : ' . $styledata[79] . 'px';
                    }
                    if ($styledata[77] == 'float: right;') {
                        echo 'margin-right : ' . $styledata[81] . 'px';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button:hover{
                    background: <?php echo $styledata[69]; ?>;
                    color: <?php echo $styledata[67]; ?>;
                }
                <?php echo $styledata[83]; ?>

                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-img{
                    -webkit-transform: rotate(720deg) scale(0);
                    -moz-transform: rotate(720deg) scale(0);
                    -ms-transform: rotate(720deg) scale(0);
                    -o-transform: rotate(720deg) scale(0);
                    transform: rotate(720deg) scale(0);
                    opacity: 0;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-info{
                    visibility: visible;
                    opacity: 1;
                    -webkit-transform: rotate(0deg) scale(1);
                    -moz-transform: rotate(0deg) scale(1);
                    -ms-transform: rotate(0deg) scale(1);
                    -o-transform: rotate(0deg) scale(1);
                    transform: rotate(0deg) scale(1);
                }
            </style>
            <?php
            foreach ($listdata as $value) {
                $backgoundimage = '';
                $opennewtab = '';
                $iheuh3 = '';
                $iheup = '';
                $iheubuttontext = '';
                if (!empty($value['hoverimage'])) {
                    $backgoundimage = 'style="background: linear-gradient( ' . $styledata[13] . ', ' . $styledata[13] . '), url(' . $value['hoverimage'] . ');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
                }
                if ($styledata[17] == '_blank') {
                    $opennewtab = 'target="_blank"';
                }
                if ($value['title'] != '') {
                    $iheuh3 = '<h3 class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['title']) . ' </h3>';
                }
                if ($value['files'] != '') {
                    $iheup = '<p class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['files']) . ' </p>';
                }
                if ($value['buttom_text'] != '') {
                    $iheubuttontext = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="' . $styledata[23] . ' iheu-button"> ' . iheu_html_special_charecter($value['buttom_text']) . ' </a>';
                }
                if ($value['link'] == '') {
                    $valuedata = '<div class="iheu-img">
                                                          <img src="' . $value['image'] . '">
                                                    </div>
                                                    <div class="iheu-info" ' . $backgoundimage . '>
                                                        <div class="iheu-data">
                                                            ' . $iheuh3 . '
                                                            ' . $iheup . '
                                                        </div>
                                                    </div>';
                }
                if ($value['link'] != '' && $value['buttom_text'] == '') {
                    $valuedata = '<a ' . $opennewtab . ' href="' . $value['link'] . '"  class="iheutabhover"> 
                                                        <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                        </div>
                                                        <div class="iheu-info" ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                            </div>
                                                        </div>
                                                     </a>';
                }
                if ($value['link'] != '' && $value['buttom_text'] != '') {
                    $valuedata = '<div class="iheu-img">
                                                         <img src="' . $value['image'] . '">
                                                     </div>
                                                     <div class="iheu-info" ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                                ' . $iheubuttontext . '
                                                            </div>
                                                     </div>';
                }
                echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . '">
                                            <div class="image-ultimate-map-' . $styleid . '">
                                                <div class="image-ultimate-map-absulate">
                                                    <div class="image-ultimate-hover image-ultimate-hover-' . $styleid . '">
                                                            ' . $valuedata . '
                                                    </div>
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
    <?php
}

function iheu_ultimate_oxi_shortcode_square2($styleid, $styledata, $listdata) {

    wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[37] . '|' . $styledata[51] . '|' . $styledata[63] . '');
    ?>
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
                    bottom: 0;
                    left: 0;
                    right: 0;
                    width: 100%;
                    text-align: center;
                    -webkit-backface-visibility: hidden;
                    backface-visibility: hidden;
                    display: table;
                }

                .image-ultimate-hover-animation-<?php echo $styleid; ?> {
                    animation-duration: <?php echo $styledata[21]; ?>s;
                }

                .image-ultimate-hover-padding-<?php echo $styleid; ?>{
                    padding: <?php echo $styledata[9]; ?>px;
                }
                .image-ultimate-map-<?php echo $styleid; ?> {
                    max-width: <?php echo $styledata[5]; ?>px;
                    width: 100%;
                    margin: 0 auto;
                    position: relative;
                    overflow: hidden;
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
                    -webkit-transform: translateY(0);
                    -moz-transform: translateY(0);
                    -ms-transform: translateY(0);
                    -o-transform: translateY(0);
                    transform: translateY(0);
                    -webkit-transition: all 0.35s ease-in-out;
                    -moz-transition: all 0.35s ease-in-out;
                    transition: all 0.35s ease-in-out;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info {
                    background: <?php echo $styledata[13]; ?>;
                    opacity: 0;
                    -webkit-transition: all 0.35s ease-in-out;
                    -moz-transition: all 0.35s ease-in-out;
                    transition: all 0.35s ease-in-out;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data{
                    display: table-cell;
                    <?php echo $styledata[15]; ?>
                    padding-bottom:  <?php echo $styledata[11]; ?>px;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info h3 {
                    font-size: <?php echo $styledata[33]; ?>px;
                    font-weight: <?php echo $styledata[39]; ?>;
                    padding: <?php echo $styledata[87]; ?>px <?php echo $styledata[11]; ?>px; 
                    margin-bottom: <?php echo $styledata[45]; ?>px;
                    margin-top: 0px;
                    line-height: 120%;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[37]); ?>;
                    width:100%;
                    float: left;
                    color: <?php echo $styledata[35]; ?>;
                    <?php
                    if ($styledata[41] == 'yes') {
                        echo ' border-bottom: 1px solid currentColor;';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info p {
                    font-size: <?php echo $styledata[47]; ?>px;
                    font-weight: <?php echo $styledata[53]; ?>;
                    margin-bottom: <?php echo $styledata[55]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    width:100%;
                    float: left;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[51]); ?>;
                    color: <?php echo $styledata[49]; ?>;
                    padding:0 <?php echo $styledata[11]; ?>px; 
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button{
                    padding: <?php echo $styledata[73]; ?>px <?php echo $styledata[75]; ?>px;
                    -webkit-border-radius: <?php echo $styledata[71]; ?>px;
                    -moz-border-radius: <?php echo $styledata[71]; ?>px;
                    border-radius: <?php echo $styledata[71]; ?>px;
                    font-weight: <?php echo $styledata[65]; ?>;
                    font-size: <?php echo $styledata[57]; ?>px;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[63]); ?>;
                    background: <?php echo $styledata[61]; ?>;
                    color: <?php echo $styledata[59]; ?>;
                    text-decoration: none;
                    display:-webkit-inline-box;
                    <?php echo $styledata[77]; ?>
                    <?php
                    if ($styledata[77] == 'float: left ;') {
                        echo 'margin-left : ' . $styledata[79] . 'px';
                    }
                    if ($styledata[77] == 'float: right;') {
                        echo 'margin-right : ' . $styledata[81] . 'px';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button:hover{
                    background: <?php echo $styledata[69]; ?>;
                    color: <?php echo $styledata[67]; ?>;
                }
                <?php echo $styledata[83]; ?>
                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-info{
                    visibility: visible;
                    opacity: 1;
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-info {
                    bottom:0;
                    min-height: 50px;
                    -webkit-transform: translateY(100%);
                    -moz-transform: translateY(100%);
                    -ms-transform: translateY(100%);
                    -o-transform: translateY(100%);
                    transform: translateY(100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-touch .iheu-img{
                    -webkit-transform: translateY(-50px);
                    -moz-transform: translateY(-50px);
                    -ms-transform: translateY(-50px);
                    -o-transform: translateY(-50px);
                    transform: translateY(-50px);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-touch .iheu-info{
                    -webkit-transform: translateY(0);
                    -moz-transform: translateY(0);
                    -ms-transform: translateY(0);
                    -o-transform: translateY(0);
                    transform: translateY(0);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-info {

                    -webkit-transform: translateY(-100%);
                    -moz-transform: translateY(-100%);
                    -ms-transform: translateY(-100%);
                    -o-transform: translateY(-100%);
                    transform: translateY(-100%);
                    top:0;
                    min-height: 50px;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-touch .iheu-img{
                    -webkit-transform: translateY(50px);
                    -moz-transform: translateY(50px);
                    -ms-transform: translateY(50px);
                    -o-transform: translateY(50px);
                    transform: translateY(50px);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-touch .iheu-info{
                    -webkit-transform: translateY(0);
                    -moz-transform: translateY(0);
                    -ms-transform: translateY(0);
                    -o-transform: translateY(0);
                    transform: translateY(0);
                }
            </style>

            <?php
            foreach ($listdata as $value) {
                $backgoundimage = '';
                $opennewtab = '';
                $iheuh3 = '';
                $iheup = '';
                $iheubuttontext = '';
                if (!empty($value['hoverimage'])) {
                    $backgoundimage = 'style="background: linear-gradient( ' . $styledata[13] . ', ' . $styledata[13] . '), url(' . $value['hoverimage'] . ');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
                }
                if ($styledata[17] == '_blank') {
                    $opennewtab = 'target="_blank"';
                }
                if ($value['title'] != '') {
                    $iheuh3 = '<h3 class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['title']) . ' </h3>';
                }
                if ($value['files'] != '') {
                    $iheup = '<p class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['files']) . ' </p>';
                }
                if ($value['buttom_text'] != '') {
                    $iheubuttontext = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="' . $styledata[23] . ' iheu-button"> ' . iheu_html_special_charecter($value['buttom_text']) . ' </a>';
                }

                if ($value['link'] == '') {
                    $valuedata = '<div class="iheu-img">
                                                          <img src="' . $value['image'] . '">
                                                    </div>
                                                    <div class="iheu-info" ' . $backgoundimage . '>
                                                        <div class="iheu-data">
                                                            ' . $iheuh3 . '
                                                            ' . $iheup . '
                                                        </div>
                                                    </div>';
                }
                if ($value['link'] != '' && $value['buttom_text'] == '') {
                    $valuedata = '<a ' . $opennewtab . ' href="' . $value['link'] . '"  class="iheutabhover"> 
                                                        <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                        </div>
                                                        <div class="iheu-info" ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                            </div>
                                                        </div>
                                                     </a>';
                }
                if ($value['link'] != '' && $value['buttom_text'] != '') {
                    $valuedata = '<div class="iheu-img">
                                                         <img src="' . $value['image'] . '">
                                                     </div>
                                                     <div class="iheu-info" ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                                ' . $iheubuttontext . '
                                                            </div>
                                                     </div>';
                }

                echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . '">
                                            <div class="image-ultimate-map-' . $styleid . '">
                                                <div class="image-ultimate-map-absulate">
                                                    <div class="image-ultimate-hover image-ultimate-hover-' . $styleid . ' ' . $styledata[91] . '">
                                                            ' . $valuedata . '
                                                    </div>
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
    <?php
}

function iheu_ultimate_oxi_shortcode_square3($styleid, $styledata, $listdata) {

    wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[37] . '|' . $styledata[51] . '|' . $styledata[63] . '');
    ?>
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
                        opacity: 1;
                        -webkit-transition: all 0.35s ease-in-out;
                        -moz-transition: all 0.35s ease-in-out;
                        transition: all 0.35s ease-in-out;
                    }
                    .image-ultimate-hover-<?php echo $styleid; ?> .mask1,
                    .image-ultimate-hover-<?php echo $styleid; ?> .mask2 {
                        background: <?php echo $styledata[13]; ?>;
                        opacity:0.4;
                        position: absolute;
                        width: 200%;
                        height: 200%;
                        -webkit-transition: all 0.35s ease-in-out;
                        -moz-transition: all 0.35s ease-in-out;
                        transition: all 0.35s ease-in-out;
                    }
                    .image-ultimate-hover-<?php echo $styleid; ?> .mask1 {
                        left: auto;
                        right: 0;
                        top: 0;
                        -webkit-transform: rotate(45deg) translateX(-50%);
                        -moz-transform: rotate(45deg) translateX(-50%);
                        -ms-transform: rotate(45deg) translateX(-50%);
                        -o-transform: rotate(45deg) translateX(-50%);
                        transform: rotate(45deg) translateX(-50%);
                        -webkit-transform-origin: 100% 0%;
                        -moz-transform-origin: 100% 0%;
                        -ms-transform-origin: 100% 0%;
                        -o-transform-origin: 100% 0%;
                        transform-origin: 100% 0%;
                    }
                    .image-ultimate-hover-<?php echo $styleid; ?> .mask2 {
                        top: auto;
                        bottom: 0;
                        left: 0;
                        -webkit-transform: rotate(45deg) translateX(50%);
                        -moz-transform: rotate(45deg) translateX(50%);
                        -ms-transform: rotate(45deg) translateX(50%);
                        -o-transform: rotate(45deg) translateX(50%);
                        transform: rotate(45deg) translateX(50%);
                        -webkit-transform-origin: 0% 100%;
                        -moz-transform-origin: 0% 100%;
                        -ms-transform-origin: 0% 100%;
                        -o-transform-origin: 0% 100%;
                        transform-origin: 0% 100%;
                    }
                    .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info {
                        visibility: hidden;
                        -webkit-transition: all 0.35s ease-in-out 0.35s;
                        -moz-transition: all 0.35s ease-in-out 0.35s;
                        transition: all 0.35s ease-in-out 0.35s;
                    }
                    .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data{
                        display: table-cell;
                        <?php echo $styledata[15]; ?>
                    }

                    .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .data-2{
                        background: <?php echo $styledata[13]; ?>;
                        width:100%;
                        float: left;
                        padding-bottom: <?php echo $styledata[11]; ?>px; 
                    }
                    .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info h3 {
                        font-size: <?php echo $styledata[33]; ?>px;
                        font-weight: <?php echo $styledata[39]; ?>;
                        padding: <?php echo $styledata[87]; ?>px <?php echo $styledata[11]; ?>px; 
                        margin-bottom: <?php echo $styledata[45]; ?>px;
                        margin-top: <?php echo $styledata[89]; ?>px;
                        line-height: 120%;
                        font-family: <?php echo iheu_font_familly_special_charecter($styledata[37]); ?>;
                        width:100%;
                        float: left;
                        color: <?php echo $styledata[35]; ?>;

                        <?php
                        if ($styledata[41] == 'yes') {
                            echo ' border-bottom: 1px solid currentColor;';
                        }
                        ?>
                    }
                    .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info p {
                        font-size: <?php echo $styledata[47]; ?>px;
                        font-weight: <?php echo $styledata[53]; ?>;
                        margin-bottom: <?php echo $styledata[55]; ?>px;
                        margin-top: 0;
                        width: 100%;
                        float:left;
                        line-height: 120%;
                        font-family: <?php echo iheu_font_familly_special_charecter($styledata[51]); ?>;
                        color: <?php echo $styledata[49]; ?>;
                        padding:0 <?php echo $styledata[11]; ?>px; 
                    }
                    .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button{
                        padding: <?php echo $styledata[73]; ?>px <?php echo $styledata[75]; ?>px;
                        -webkit-border-radius: <?php echo $styledata[71]; ?>px;
                        -moz-border-radius: <?php echo $styledata[71]; ?>px;
                        border-radius: <?php echo $styledata[71]; ?>px;
                        font-weight: <?php echo $styledata[65]; ?>;
                        font-size: <?php echo $styledata[57]; ?>px;
                        font-family: <?php echo iheu_font_familly_special_charecter($styledata[63]); ?>;
                        background: <?php echo $styledata[61]; ?>;
                        color: <?php echo $styledata[59]; ?>;
                        text-decoration: none;
                        display:-webkit-inline-box;
                        <?php echo $styledata[77]; ?>
                        <?php
                        if ($styledata[77] == 'float: left ;') {
                            echo 'margin-left : ' . $styledata[79] . 'px';
                        }
                        if ($styledata[77] == 'float: right;') {
                            echo 'margin-right : ' . $styledata[81] . 'px';
                        }
                        ?>
                    }
                    .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button:hover{
                        background: <?php echo $styledata[69]; ?>;
                        color: <?php echo $styledata[67]; ?>;
                    }
                    <?php echo $styledata[83]; ?>

                    .image-ultimate-hover-<?php echo $styleid; ?>:hover .mask1,
                    .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .mask1{
                        -webkit-transform: rotate(45deg) translateX(0);
                        -moz-transform: rotate(45deg) translateX(0);
                        -ms-transform: rotate(45deg) translateX(0);
                        -o-transform: rotate(45deg) translateX(0);
                        transform: rotate(45deg) translateX(0);
                    }
                    .image-ultimate-hover-<?php echo $styleid; ?>:hover .mask2,
                    .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .mask2{
                        -webkit-transform: rotate(45deg) translateX(-0);
                        -moz-transform: rotate(45deg) translateX(-0);
                        -ms-transform: rotate(45deg) translateX(-0);
                        -o-transform: rotate(45deg) translateX(-0);
                        transform: rotate(45deg) translateX(-0);
                    }
                    .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-info {
                        visibility: visible;
                        -webkit-transform: translateX(-100%);
                        -moz-transform:translateX(-100%);
                        -ms-transform:translateX(-100%);
                        -o-transform: translateX(-100%);
                        transform:translateX(-100%);
                    }
                    .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-info,
                    .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-touch .iheu-info{
                        width: 100%;
                        height: 100%;
                        visibility: visible;
                        -webkit-transform: translateX(0);
                        -moz-transform:translateX(0);
                        -ms-transform:translateX(0);
                        -o-transform: translateX(0);
                        transform:translateX(0);
                    }
                    .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-info {
                        visibility: visible;
                        -webkit-transform: translateX(100%);
                        -moz-transform:translateX(100%);
                        -ms-transform:translateX(100%);
                        -o-transform: translateX(100%);
                        transform:translateX(100%);
                    }
                    .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-info,
                    .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-touch .iheu-info{
                        width: 100%;
                        height: 100%;
                        visibility: visible;
                        -webkit-transform: translateX(0);
                        -moz-transform:translateX(0);
                        -ms-transform:translateX(0);
                        -o-transform: translateX(0);
                        transform:translateX(0);
                    }
                    .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-info {
                        visibility: visible;
                        -webkit-transform: translateY(-100%);
                        -moz-transform:translateY(-100%);
                        -ms-transform:translateY(-100%);
                        -o-transform: translateY(-100%);
                        transform:translateY(-100%);
                    }
                    .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-info,
                    .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-touch .iheu-info{
                        width: 100%;
                        height: 100%;
                        visibility: visible;
                        -webkit-transform: translateX(0);
                        -moz-transform:translateX(0);
                        -ms-transform:translateX(0);
                        -o-transform: translateX(0);
                        transform:translateX(0);
                    }
                    .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-info {
                        visibility: visible;
                        -webkit-transform: translateY(100%);
                        -moz-transform:translateY(100%);
                        -ms-transform:translateY(100%);
                        -o-transform: translateY(100%);
                        transform:translateY(100%);
                    }
                    .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top:hover .iheu-info,
                    .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-touch .iheu-info{
                        width: 100%;
                        height: 100%;
                        visibility: visible;
                        -webkit-transform: translateX(0);
                        -moz-transform:translateX(0);
                        -ms-transform:translateX(0);
                        -o-transform: translateX(0);
                        transform:translateX(0);
                    }
                </style>
                <?php
                foreach ($listdata as $value) {
                    $backgoundimage = '';
                    $opennewtab = '';
                    $iheuh3 = '';
                    $iheup = '';
                    $iheubuttontext = '';
                    if (!empty($value['hoverimage'])) {
                        $backgoundimage = 'style="background: linear-gradient( ' . $styledata[13] . ', ' . $styledata[13] . '), url(' . $value['hoverimage'] . ');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
                    }
                    if ($styledata[17] == '_blank') {
                        $opennewtab = 'target="_blank"';
                    }
                    if ($value['title'] != '') {
                        $iheuh3 = '<h3 class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['title']) . ' </h3>';
                    }
                    if ($value['files'] != '') {
                        $iheup = '<p class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['files']) . ' </p>';
                    }
                    if ($value['buttom_text'] != '') {
                        $iheubuttontext = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="' . $styledata[23] . ' iheu-button"> ' . iheu_html_special_charecter($value['buttom_text']) . ' </a>';
                    }

                    if ($value['link'] == '') {
                        $valuedata = '<div class="iheu-img">
                                                          <img src="' . $value['image'] . '">
                                                    </div>
                                                    <div class="mask1"></div>
                                                    <div class="mask2"></div>
                                                    <div class="iheu-info" ' . $backgoundimage . '>
                                                        <div class="iheu-data">
                                                           <div class="data-2">
                                                            ' . $iheuh3 . '
                                                            ' . $iheup . '
                                                                </div>
                                                        </div>
                                                    </div>';
                    }
                    if ($value['link'] != '' && $value['buttom_text'] == '') {
                        $valuedata = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="iheutabhover"> 
                                                        <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                        </div>
                                                        <div class="mask1"></div>
                                                        <div class="mask2"></div>
                                                        <div class="iheu-info" ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                             <div class="data-2">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                            </div> </div>
                                                        </div>
                                                     </a>';
                    }
                    if ($value['link'] != '' && $value['buttom_text'] != '') {
                        $valuedata = '<div class="iheu-img">
                                                         <img src="' . $value['image'] . '">
                                                     </div>
                                                     <div class="mask1"></div>
                                                     <div class="mask2"></div>
                                                     <div class="iheu-info" ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                             <div class="data-2">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                                ' . $iheubuttontext . '
                                                            </div>
                                                             </div>
                                                     </div>';
                    }

                    echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . '">
                                            <div class="image-ultimate-map-' . $styleid . '">
                                                <div class="image-ultimate-map-absulate">
                                                    <div class="image-ultimate-hover image-ultimate-hover-' . $styleid . ' ' . $styledata[91] . '">
                                                            ' . $valuedata . '
                                                    </div>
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
    <?php
}

function iheu_ultimate_oxi_shortcode_square4($styleid, $styledata, $listdata) {

    wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[37] . '|' . $styledata[51] . '|' . $styledata[63] . '');
    ?>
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
                }
                .image-ultimate-hover-animation-<?php echo $styleid; ?> {
                    animation-duration: <?php echo $styledata[21]; ?>s;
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
                    opacity: 1;
                    -webkit-transition: all 0.35s ease-in-out;
                    -moz-transition: all 0.35s ease-in-out;
                    transition: all 0.35s ease-in-out;
                    -webkit-transform: scale(1);
                    -moz-transform: scale(1);
                    -ms-transform: scale(1);
                    -o-transform: scale(1);
                    transform: scale(1);
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info {
                    background: <?php echo $styledata[13]; ?>;
                    opacity: 0;
                    -webkit-transition: all 0.35s ease-in-out;
                    -moz-transition: all 0.35s ease-in-out;
                    transition: all 0.35s ease-in-out;
                    padding-bottom: <?php echo $styledata[11]; ?>px;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data{
                    display: table-cell;
                    <?php echo $styledata[15]; ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info h3 {
                    font-size: <?php echo $styledata[33]; ?>px;
                    font-weight: <?php echo $styledata[39]; ?>;
                    padding: <?php echo $styledata[87]; ?>px <?php echo $styledata[11]; ?>px; 
                    margin-bottom: <?php echo $styledata[45]; ?>px;
                    margin-top: <?php echo $styledata[89]; ?>px;
                    line-height: 120%;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[37]); ?>;
                    width:100%;
                    float: left;
                    color: <?php echo $styledata[35]; ?>;
                    background-color: <?php echo $styledata[85]; ?>;

                    <?php
                    if ($styledata[41] == 'yes') {
                        echo ' border-bottom: 1px solid currentColor;';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info p {
                    font-size: <?php echo $styledata[47]; ?>px;
                    font-weight: <?php echo $styledata[53]; ?>;
                    margin-bottom: <?php echo $styledata[55]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[51]); ?>;
                    color: <?php echo $styledata[49]; ?>;
                    padding:0 <?php echo $styledata[11]; ?>px; 
                    width: 100%;
                    float: left;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button{
                    padding: <?php echo $styledata[73]; ?>px <?php echo $styledata[75]; ?>px;
                    -webkit-border-radius: <?php echo $styledata[71]; ?>px;
                    -moz-border-radius: <?php echo $styledata[71]; ?>px;
                    border-radius: <?php echo $styledata[71]; ?>px;
                    font-weight: <?php echo $styledata[65]; ?>;
                    font-size: <?php echo $styledata[57]; ?>px;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[63]); ?>;
                    background: <?php echo $styledata[61]; ?>;
                    color: <?php echo $styledata[59]; ?>;
                    text-decoration: none;
                    display:-webkit-inline-box;
                    <?php echo $styledata[77]; ?>
                    <?php
                    if ($styledata[77] == 'float: left ;') {
                        echo 'margin-left : ' . $styledata[79] . 'px';
                    }
                    if ($styledata[77] == 'float: right;') {
                        echo 'margin-right : ' . $styledata[81] . 'px';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button:hover{
                    background: <?php echo $styledata[69]; ?>;
                    color: <?php echo $styledata[67]; ?>;
                }
                <?php echo $styledata[83]; ?>
                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-img{
                    -webkit-transform: scale(0);
                    -moz-transform: scale(0);
                    -ms-transform: scale(0);
                    -o-transform: scale(0);
                    transform: scale(0);
                    -webkit-transition-delay: 0;
                    -moz-transition-delay: 0;
                    transition-delay: 0;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-touch .iheu-info{
                    visibility: visible;
                    opacity: 1;
                    -webkit-transform: scale(1) rotate(0deg);
                    -moz-transform: scale(1) rotate(0deg);
                    -ms-transform: scale(1) rotate(0deg);
                    -o-transform: scale(1) rotate(0deg);
                    transform: scale(1) rotate(0deg);
                    -webkit-transition-delay: 0.3s;
                    -moz-transition-delay: 0.3s;
                    transition-delay: 0.3s;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-info {
                    -webkit-transform: scale(0) rotate(-180deg);
                    -moz-transform: scale(0) rotate(-180deg);
                    -ms-transform: scale(0) rotate(-180deg);
                    -o-transform: scale(0) rotate(-180deg);
                    transform: scale(0) rotate(-180deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-info {
                    -webkit-transform: scale(0) rotate(180deg);
                    -moz-transform: scale(0) rotate(180deg);
                    -ms-transform: scale(0) rotate(180deg);
                    -o-transform: scale(0) rotate(180deg);
                    transform: scale(0) rotate(180deg);
                }
            </style>
            <?php
            foreach ($listdata as $value) {
                $backgoundimage = '';
                $opennewtab = '';
                $iheuh3 = '';
                $iheup = '';
                $iheubuttontext = '';
                if (!empty($value['hoverimage'])) {
                    $backgoundimage = 'style="background: linear-gradient( ' . $styledata[13] . ', ' . $styledata[13] . '), url(' . $value['hoverimage'] . ');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
                }
                if ($styledata[17] == '_blank') {
                    $opennewtab = 'target="_blank"';
                }
                if ($value['title'] != '') {
                    $iheuh3 = '<h3 class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['title']) . ' </h3>';
                }
                if ($value['files'] != '') {
                    $iheup = '<p class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['files']) . ' </p>';
                }
                if ($value['buttom_text'] != '') {
                    $iheubuttontext = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="' . $styledata[23] . ' iheu-button"> ' . iheu_html_special_charecter($value['buttom_text']) . ' </a>';
                }
                if ($value['link'] == '') {
                    $valuedata = '<div class="iheu-img">
                                                          <img src="' . $value['image'] . '">
                                                    </div>
                                                    <div class="iheu-info" ' . $backgoundimage . '>
                                                        <div class="iheu-data">
                                                            ' . $iheuh3 . '
                                                            ' . $iheup . '
                                                        </div>
                                                    </div>';
                }
                if ($value['link'] != '' && $value['buttom_text'] == '') {
                    $valuedata = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="iheutabhover"> 
                                                        <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                        </div>
                                                        <div class="iheu-info" ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                            </div>
                                                        </div>
                                                     </a>';
                }
                if ($value['link'] != '' && $value['buttom_text'] != '') {
                    $valuedata = '<div class="iheu-img">
                                                         <img src="' . $value['image'] . '">
                                                     </div>
                                                     <div class="iheu-info" ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                                ' . $iheubuttontext . '
                                                            </div>
                                                     </div>';
                }

                echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . '">
                                            <div class="image-ultimate-map-' . $styleid . '">
                                                <div class="image-ultimate-map-absulate">
                                                    <div class="image-ultimate-hover image-ultimate-hover-' . $styleid . ' ' . $styledata[91] . '">
                                                            ' . $valuedata . '
                                                    </div>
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
    <?php
}

function iheu_ultimate_oxi_shortcode_square5($styleid, $styledata, $listdata) {

    wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[37] . '|' . $styledata[51] . '|' . $styledata[63] . '');
    ?>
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
                }

                .image-ultimate-hover-animation-<?php echo $styleid; ?> {
                    animation-duration: <?php echo $styledata[21]; ?>s;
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
                .image-ultimate-hover-<?php echo $styleid; ?>{
                    overflow: hidden;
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
                    opacity: 1;
                    -webkit-transition: all 0.35s ease-in-out;
                    -moz-transition: all 0.35s ease-in-out;
                    transition: all 0.35s ease-in-out;
                    -webkit-transform: scale(1);
                    -moz-transform: scale(1);
                    -ms-transform: scale(1);
                    -o-transform: scale(1);
                    transform: scale(1);
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info {
                    background: <?php echo $styledata[13]; ?>;
                    opacity: 0;
                    -webkit-transition: all 0.35s ease-in-out;
                    -moz-transition: all 0.35s ease-in-out;
                    transition: all 0.35s ease-in-out;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data{
                    display: table-cell;
                    <?php echo $styledata[15]; ?>
                    padding-bottom:<?php echo $styledata[11]; ?>px;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info h3 {
                    font-size: <?php echo $styledata[33]; ?>px;
                    font-weight: <?php echo $styledata[39]; ?>;
                    padding: <?php echo $styledata[87]; ?>px <?php echo $styledata[11]; ?>px; 
                    margin-bottom: <?php echo $styledata[45]; ?>px;
                    margin-top: <?php echo $styledata[89]; ?>px;
                    line-height: 120%;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[37]); ?>;
                    width:100%;
                    float: left;
                    color: <?php echo $styledata[35]; ?>;
                    background-color: <?php echo $styledata[85]; ?>;

                    <?php
                    if ($styledata[41] == 'yes') {
                        echo ' border-bottom: 1px solid currentColor;';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info p {
                    font-size: <?php echo $styledata[47]; ?>px;
                    font-weight: <?php echo $styledata[53]; ?>;
                    margin-bottom: <?php echo $styledata[55]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[51]); ?>;
                    color: <?php echo $styledata[49]; ?>;
                    padding:0 <?php echo $styledata[11]; ?>px; 
                    width: 100%;
                    float: left;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button{
                    padding: <?php echo $styledata[73]; ?>px <?php echo $styledata[75]; ?>px;
                    -webkit-border-radius: <?php echo $styledata[71]; ?>px;
                    -moz-border-radius: <?php echo $styledata[71]; ?>px;
                    border-radius: <?php echo $styledata[71]; ?>px;
                    font-weight: <?php echo $styledata[65]; ?>;
                    font-size: <?php echo $styledata[57]; ?>px;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[63]); ?>;
                    background: <?php echo $styledata[61]; ?>;
                    color: <?php echo $styledata[59]; ?>;
                    text-decoration: none;
                    display:-webkit-inline-box;
                    <?php echo $styledata[77]; ?>
                    <?php
                    if ($styledata[77] == 'float: left ;') {
                        echo 'margin-left : ' . $styledata[79] . 'px';
                    }
                    if ($styledata[77] == 'float: right;') {
                        echo 'margin-right : ' . $styledata[81] . 'px';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button:hover{
                    background: <?php echo $styledata[69]; ?>;
                    color: <?php echo $styledata[67]; ?>;
                }
                <?php echo $styledata[83]; ?>
                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-img{
                    -webkit-transform: scale(1.3);
                    -moz-transform: scale(1.3);
                    -ms-transform: scale(1.3);
                    -o-transform: scale(1.3);
                    transform: scale(1.3);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-info{
                    opacity: 1;
                }
            </style>

            <?php
            foreach ($listdata as $value) {
                $backgoundimage = '';
                $opennewtab = '';
                $iheuh3 = '';
                $iheup = '';
                $iheubuttontext = '';
                if (!empty($value['hoverimage'])) {
                    $backgoundimage = 'style="background: linear-gradient( ' . $styledata[13] . ', ' . $styledata[13] . '), url(' . $value['hoverimage'] . ');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
                }
                if ($styledata[17] == '_blank') {
                    $opennewtab = 'target="_blank"';
                }
                if ($value['title'] != '') {
                    $iheuh3 = '<h3 class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['title']) . ' </h3>';
                }
                if ($value['files'] != '') {
                    $iheup = '<p class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['files']) . ' </p>';
                }
                if ($value['buttom_text'] != '') {
                    $iheubuttontext = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="' . $styledata[23] . ' iheu-button"> ' . iheu_html_special_charecter($value['buttom_text']) . ' </a>';
                }

                if ($value['link'] == '') {
                    $valuedata = '<div class="iheu-img">
                                                          <img src="' . $value['image'] . '">
                                                    </div>
                                                    <div class="iheu-info" ' . $backgoundimage . '>
                                                        <div class="iheu-data">
                                                            ' . $iheuh3 . '
                                                            ' . $iheup . '
                                                        </div>
                                                    </div>';
                }
                if ($value['link'] != '' && $value['buttom_text'] == '') {
                    $valuedata = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="iheutabhover"> 
                                                        <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                        </div>
                                                        <div class="iheu-info" ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                            </div>
                                                        </div>
                                                     </a>';
                }
                if ($value['link'] != '' && $value['buttom_text'] != '') {
                    $valuedata = '<div class="iheu-img">
                                                         <img src="' . $value['image'] . '">
                                                     </div>
                                                     <div class="iheu-info" ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                                ' . $iheubuttontext . '
                                                            </div>
                                                     </div>';
                }

                echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . '">
                                            <div class="image-ultimate-map-' . $styleid . '">
                                                <div class="image-ultimate-map-absulate">
                                                    <div class="image-ultimate-hover image-ultimate-hover-' . $styleid . ' ' . $styledata[91] . '">
                                                            ' . $valuedata . '
                                                    </div>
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
    <?php
}

function iheu_ultimate_oxi_shortcode_square6($styleid, $styledata, $listdata) {

    wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[37] . '|' . $styledata[51] . '|' . $styledata[63] . '');
    ?>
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
                }

                .image-ultimate-hover-animation-<?php echo $styleid; ?> {
                    animation-duration: <?php echo $styledata[21]; ?>s;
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
                    opacity: 1;
                    -webkit-transition: all 0.35s ease-in-out;
                    -moz-transition: all 0.35s ease-in-out;
                    transition: all 0.35s ease-in-out;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-img{
                    z-index: 20;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info {
                    background: <?php echo $styledata[13]; ?>;
                    visibility: hidden;
                    opacity: 0;
                    -webkit-transition: all 0.35s ease-in-out;
                    -moz-transition: all 0.35s ease-in-out;
                    transition: all 0.35s ease-in-out;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data{
                    display: table-cell;
                    <?php echo $styledata[15]; ?>
                    padding-bottom:<?php echo $styledata[11]; ?>px;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info h3 {
                    font-size: <?php echo $styledata[33]; ?>px;
                    background: <?php echo $styledata[85]; ?>;
                    font-weight: <?php echo $styledata[39]; ?>;
                    padding: <?php echo $styledata[87]; ?>px <?php echo $styledata[11]; ?>px; 
                    margin-bottom: <?php echo $styledata[45]; ?>px;
                    margin-top: <?php echo $styledata[89]; ?>px;
                    line-height: 120%;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[37]); ?>;
                    width:100%;
                    float: left;
                    color: <?php echo $styledata[35]; ?>;

                    <?php
                    if ($styledata[41] == 'yes') {
                        echo ' border-bottom: 1px solid currentColor;';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info p {
                    font-size: <?php echo $styledata[47]; ?>px;
                    font-weight: <?php echo $styledata[53]; ?>;
                    margin-bottom: <?php echo $styledata[55]; ?>px;
                    margin-top: 0;
                    width: 100%;
                    line-height: 120%;
                    width: 100%;
                    float: left;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[51]); ?>;
                    color: <?php echo $styledata[49]; ?>;
                    padding:0 <?php echo $styledata[11]; ?>px; 
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button{
                    padding: <?php echo $styledata[73]; ?>px <?php echo $styledata[75]; ?>px;
                    -webkit-border-radius: <?php echo $styledata[71]; ?>px;
                    -moz-border-radius: <?php echo $styledata[71]; ?>px;
                    border-radius: <?php echo $styledata[71]; ?>px;
                    font-weight: <?php echo $styledata[65]; ?>;
                    font-size: <?php echo $styledata[57]; ?>px;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[63]); ?>;
                    background: <?php echo $styledata[61]; ?>;
                    color: <?php echo $styledata[59]; ?>;
                    text-decoration: none;
                    display:-webkit-inline-box;
                    <?php echo $styledata[77]; ?>
                    <?php
                    if ($styledata[77] == 'float: left ;') {
                        echo 'margin-left : ' . $styledata[79] . 'px';
                    }
                    if ($styledata[77] == 'float: right;') {
                        echo 'margin-right : ' . $styledata[81] . 'px';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button:hover{
                    background: <?php echo $styledata[69]; ?>;
                    color: <?php echo $styledata[67]; ?>;
                }
                <?php echo $styledata[83]; ?>

                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-img{
                    opacity: 0;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-info{
                    visibility: visible;
                    opacity: 1;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.scale_up .iheu-img {
                    -webkit-transform: scale(1);
                    -moz-transform: scale(1);
                    -ms-transform: scale(1);
                    -o-transform: scale(1);
                    transform: scale(1);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.scale_up .iheu-info {
                    -webkit-transform: scale(0);
                    -moz-transform: scale(0);
                    -ms-transform: scale(0);
                    -o-transform: scale(0);
                    transform: scale(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.scale_up:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.scale_up .iheu-touch .iheu-img{
                    -webkit-transform: scale(5);
                    -moz-transform: scale(5);
                    -ms-transform: scale(5);
                    -o-transform: scale(5);
                    transform: scale(5);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.scale_up:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.scale_up .iheu-touch .iheu-info{
                    -webkit-transform: scale(1);
                    -moz-transform: scale(1);
                    -ms-transform: scale(1);
                    -o-transform: scale(1);
                    transform: scale(1);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.scale_down .iheu-img {
                    -webkit-transform: scale(1);
                    -moz-transform: scale(1);
                    -ms-transform: scale(1);
                    -o-transform: scale(1);
                    transform: scale(1);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.scale_down .iheu-info {
                    -webkit-transform: scale(5);
                    -moz-transform: scale(5);
                    -ms-transform: scale(5);
                    -o-transform: scale(5);
                    transform: scale(5);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.scale_down:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.scale_down .iheu-touch .iheu-img{
                    -webkit-transform: scale(0.5);
                    -moz-transform: scale(0.5);
                    -ms-transform: scale(0.5);
                    -o-transform: scale(0.5);
                    transform: scale(0.5);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.scale_down:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.scale_down .iheu-touch .iheu-info{
                    -webkit-transform: scale(1);
                    -moz-transform: scale(1);
                    -ms-transform: scale(1);
                    -o-transform: scale(1);
                    transform: scale(1);
                }
            </style>

            <?php
            foreach ($listdata as $value) {
                $backgoundimage = '';
                $opennewtab = '';
                $iheuh3 = '';
                $iheup = '';
                $iheubuttontext = '';
                if (!empty($value['hoverimage'])) {
                    $backgoundimage = 'style="background: linear-gradient( ' . $styledata[13] . ', ' . $styledata[13] . '), url(' . $value['hoverimage'] . ');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
                }
                if ($styledata[17] == '_blank') {
                    $opennewtab = 'target="_blank"';
                }
                if ($value['title'] != '') {
                    $iheuh3 = '<h3 class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['title']) . ' </h3>';
                }
                if ($value['files'] != '') {
                    $iheup = '<p class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['files']) . ' </p>';
                }
                if ($value['buttom_text'] != '') {
                    $iheubuttontext = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="' . $styledata[23] . ' iheu-button"> ' . iheu_html_special_charecter($value['buttom_text']) . ' </a>';
                }

                if ($value['link'] == '') {
                    $valuedata = '<div class="iheu-img">
                                                          <img src="' . $value['image'] . '">
                                                    </div>
                                                    <div class="iheu-info" ' . $backgoundimage . '>
                                                        <div class="iheu-data">
                                                        
                                                            ' . $iheuh3 . '
                                                            ' . $iheup . '
                                                               
                                                        </div>
                                                    </div>';
                }
                if ($value['link'] != '' && $value['buttom_text'] == '') {
                    $valuedata = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="iheutabhover"> 
                                                        <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                        </div>
                                                        <div class="iheu-info" ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                            </div>
                                                        </div>
                                                     </a>';
                }
                if ($value['link'] != '' && $value['buttom_text'] != '') {
                    $valuedata = '<div class="iheu-img">
                                                         <img src="' . $value['image'] . '">
                                                     </div>
                                                     <div class="iheu-info" ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                                ' . $iheubuttontext . '
                                                            </div>
                                                     </div>';
                }

                echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . '">
                                            <div class="image-ultimate-map-' . $styleid . '">
                                                <div class="image-ultimate-map-absulate">
                                                    <div class="image-ultimate-hover image-ultimate-hover-' . $styleid . ' ' . $styledata[91] . '">
                                                            ' . $valuedata . '
                                                    </div>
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
    <?php
}

function iheu_ultimate_oxi_shortcode_square7($styleid, $styledata, $listdata) {

    wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[37] . '|' . $styledata[51] . '|' . $styledata[63] . '');
    ?>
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
                }

                .image-ultimate-hover-animation-<?php echo $styleid; ?> {
                    animation-duration: <?php echo $styledata[21]; ?>s;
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
                .image-ultimate-hover-<?php echo $styleid; ?>{
                    -webkit-perspective: 900px;
                    -moz-perspective: 900px;
                    perspective: 900px;
                }

                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-img {
                    width: 100%;
                    float: left;
                    z-index: 11;
                    -webkit-transition: all 0.5s ease-in-out;
                    -moz-transition: all 0.5s ease-in-out;
                    transition: all 0.5s ease-in-out;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info-2{
                    z-index: 0;
                    width: 100%;
                    top:0;
                    left:0;
                    height: 100%;
                    position:absolute;
                    -webkit-transform-style: preserve-3d;
                    -moz-transform-style: preserve-3d;
                    -ms-transform-style: preserve-3d;
                    -o-transform-style: preserve-3d;
                    transform-style: preserve-3d;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info {
                    background: <?php echo $styledata[13]; ?>;
                    opacity: 1;
                    width: 100%;
                    height: 100%;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data{
                    display: table-cell;
                    <?php echo $styledata[15]; ?>
                    padding-bottom: <?php echo $styledata[11]; ?>px;
                }

                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info h3 {
                    font-size: <?php echo $styledata[33]; ?>px;
                    background: <?php echo $styledata[85]; ?>;
                    font-weight: <?php echo $styledata[39]; ?>;
                    padding: <?php echo $styledata[87]; ?>px <?php echo $styledata[11]; ?>px; 
                    margin-bottom: <?php echo $styledata[45]; ?>px;
                    margin-top: <?php echo $styledata[89]; ?>px;
                    line-height: 120%;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[37]); ?>;
                    width:100%;
                    float: left;
                    color: <?php echo $styledata[35]; ?>;

                    <?php
                    if ($styledata[41] == 'yes') {
                        echo ' border-bottom: 1px solid currentColor;';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info p {
                    font-size: <?php echo $styledata[47]; ?>px;
                    font-weight: <?php echo $styledata[53]; ?>;
                    margin-bottom: <?php echo $styledata[55]; ?>px;
                    margin-top: 0;
                    width: 100%;
                    line-height: 120%;
                    width: 100%;
                    float: left;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[51]); ?>;
                    color: <?php echo $styledata[49]; ?>;
                    padding:0 <?php echo $styledata[11]; ?>px; 
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button{
                    padding: <?php echo $styledata[73]; ?>px <?php echo $styledata[75]; ?>px;
                    -webkit-border-radius: <?php echo $styledata[71]; ?>px;
                    -moz-border-radius: <?php echo $styledata[71]; ?>px;
                    border-radius: <?php echo $styledata[71]; ?>px;
                    font-weight: <?php echo $styledata[65]; ?>;
                    font-size: <?php echo $styledata[57]; ?>px;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[63]); ?>;
                    background: <?php echo $styledata[61]; ?>;
                    color: <?php echo $styledata[59]; ?>;
                    text-decoration: none;
                    display:-webkit-inline-box;
                    <?php echo $styledata[77]; ?>
                    <?php
                    if ($styledata[77] == 'float: left ;') {
                        echo 'margin-left : ' . $styledata[79] . 'px';
                    }
                    if ($styledata[77] == 'float: right;') {
                        echo 'margin-right : ' . $styledata[81] . 'px';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button:hover{
                    background: <?php echo $styledata[69]; ?>;
                    color: <?php echo $styledata[67]; ?>;
                }
                <?php echo $styledata[83]; ?>
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-img {
                    -webkit-transform-origin: 100% 50%;
                    -moz-transform-origin: 100% 50%;
                    -ms-transform-origin: 100% 50%;
                    -o-transform-origin: 100% 50%;
                    transform-origin: 100% 50%;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-touch .iheu-img{
                    -webkit-transform: rotate3d(0, 1, 0, 180deg);
                    -moz-transform: rotate3d(0, 1, 0, 180deg);
                    -ms-transform: rotate3d(0, 1, 0, 180deg);
                    -o-transform: rotate3d(0, 1, 0, 180deg);
                    transform: rotate3d(0, 1, 0, 180deg);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-img {
                    -webkit-transform-origin: 0% 50%;
                    -moz-transform-origin: 0% 50%;
                    -ms-transform-origin: 0% 50%;
                    -o-transform-origin: 0% 50%;
                    transform-origin: 0% 50%;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-touch .iheu-img{
                    -webkit-transform: rotate3d(0, 1, 0, -180deg);
                    -moz-transform: rotate3d(0, 1, 0, -180deg);
                    -ms-transform: rotate3d(0, 1, 0, -180deg);
                    -o-transform: rotate3d(0, 1, 0, -180deg);
                    transform: rotate3d(0, 1, 0, -180deg);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-img {
                    -webkit-transform-origin: 50% 100%;
                    -moz-transform-origin: 50% 100%;
                    -ms-transform-origin: 50% 100%;
                    -o-transform-origin: 50% 100%;
                    transform-origin: 50% 100%;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-touch .iheu-img{
                    -webkit-transform: rotate3d(1, 0, 0, -180deg);
                    -moz-transform: rotate3d(1, 0, 0, -180deg);
                    -ms-transform: rotate3d(1, 0, 0, -180deg);
                    -o-transform: rotate3d(1, 0, 0, -180deg);
                    transform: rotate3d(1, 0, 0, -180deg);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-img {
                    -webkit-transform-origin: 50% 0;
                    -moz-transform-origin: 50% 0;
                    -ms-transform-origin: 50% 0;
                    -o-transform-origin: 50% 0;
                    transform-origin: 50% 0;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top  .iheu-touch .iheu-img{
                    -webkit-transform: rotate3d(1, 0, 0, 180deg);
                    -moz-transform: rotate3d(1, 0, 0, 180deg);
                    -ms-transform: rotate3d(1, 0, 0, 180deg);
                    -o-transform: rotate3d(1, 0, 0, 180deg);
                    transform: rotate3d(1, 0, 0, 180deg);
                }
            </style>

            <?php
            foreach ($listdata as $value) {
                $backgoundimage = '';
                $opennewtab = '';
                $iheuh3 = '';
                $iheup = '';
                $iheubuttontext = '';
                if (!empty($value['hoverimage'])) {
                    $backgoundimage = 'style="background: linear-gradient( ' . $styledata[13] . ', ' . $styledata[13] . '), url(' . $value['hoverimage'] . ');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
                }
                if ($styledata[17] == '_blank') {
                    $opennewtab = 'target="_blank"';
                }
                if ($value['title'] != '') {
                    $iheuh3 = '<h3 class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['title']) . ' </h3>';
                }
                if ($value['files'] != '') {
                    $iheup = '<p class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['files']) . ' </p>';
                }
                if ($value['buttom_text'] != '') {
                    $iheubuttontext = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="' . $styledata[23] . ' iheu-button"> ' . iheu_html_special_charecter($value['buttom_text']) . ' </a>';
                }

                if ($value['link'] == '') {
                    $valuedata = '<div class="iheu-img">
                                                          <img src="' . $value['image'] . '">
                                                    </div>
                                                   <div class="iheu-info-2">  <div class="iheu-info" ' . $backgoundimage . '>
                                                        <div class="iheu-data">
                                                        
                                                            ' . $iheuh3 . '
                                                            ' . $iheup . '
                                                               
                                                        </div></div>
                                                    </div>';
                }
                if ($value['link'] != '' && $value['buttom_text'] == '') {
                    $valuedata = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="iheutabhover"> 
                                                        <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                        </div>
                                                         <div class="iheu-info-2"><div class="iheu-info" ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                            </div>
                                                        </div></div>
                                                     </a>';
                }
                if ($value['link'] != '' && $value['buttom_text'] != '') {
                    $valuedata = '<div class="iheu-img">
                                                         <img src="' . $value['image'] . '">
                                                     </div>
                                                      <div class="iheu-info-2"><div class="iheu-info" ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                                ' . $iheubuttontext . '
                                                            </div></div>
                                                     </div>';
                }

                echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . '">
                                            <div class="image-ultimate-map-' . $styleid . '">
                                                <div class="image-ultimate-map-absulate">
                                                    <div class="image-ultimate-hover image-ultimate-hover-' . $styleid . ' ' . $styledata[91] . '">
                                                            ' . $valuedata . '
                                                    </div>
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
    <?php
}

function iheu_ultimate_oxi_shortcode_square8($styleid, $styledata, $listdata) {

    wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[37] . '|' . $styledata[51] . '|' . $styledata[63] . '');
    ?>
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
                }

                .image-ultimate-hover-animation-<?php echo $styleid; ?> {
                    animation-duration: <?php echo $styledata[21]; ?>s;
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
                .image-ultimate-hover-<?php echo $styleid; ?>{
                    overflow: hidden;
                }

                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-img {
                    width: 100%;
                    float: left;
                    -webkit-transition: all 0.35s ease-in-out;
                    -moz-transition: all 0.35s ease-in-out;
                    transition: all 0.35s ease-in-out;
                }

                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info {
                    background: <?php echo $styledata[13]; ?>;
                    visibility: hidden;
                    opacity: 0;
                    -webkit-transition: all 0.35s ease-in-out;
                    -moz-transition: all 0.35s ease-in-out;
                    transition: all 0.35s ease-in-out;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data{
                    display: table-cell;
                    <?php echo $styledata[15]; ?>
                }

                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info h3 {
                    font-size: <?php echo $styledata[33]; ?>px;
                    background: <?php echo $styledata[85]; ?>;
                    font-weight: <?php echo $styledata[39]; ?>;
                    padding: <?php echo $styledata[87]; ?>px <?php echo $styledata[11]; ?>px; 
                    margin-bottom: <?php echo $styledata[45]; ?>px;
                    margin-top: <?php echo $styledata[89]; ?>px;
                    line-height: 120%;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[37]); ?>;
                    width:100%;
                    float: left;
                    color: <?php echo $styledata[35]; ?>;

                    <?php
                    if ($styledata[41] == 'yes') {
                        echo ' border-bottom: 1px solid currentColor;';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info p {
                    font-size: <?php echo $styledata[47]; ?>px;
                    font-weight: <?php echo $styledata[53]; ?>;
                    margin-bottom: <?php echo $styledata[55]; ?>px;
                    margin-top: 0;
                    width: 100%;
                    line-height: 120%;
                    width: 100%;
                    float: left;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[51]); ?>;
                    color: <?php echo $styledata[49]; ?>;
                    padding:0 <?php echo $styledata[11]; ?>px; 
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button{
                    padding: <?php echo $styledata[73]; ?>px <?php echo $styledata[75]; ?>px;
                    -webkit-border-radius: <?php echo $styledata[71]; ?>px;
                    -moz-border-radius: <?php echo $styledata[71]; ?>px;
                    border-radius: <?php echo $styledata[71]; ?>px;
                    font-weight: <?php echo $styledata[65]; ?>;
                    font-size: <?php echo $styledata[57]; ?>px;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[63]); ?>;
                    background: <?php echo $styledata[61]; ?>;
                    color: <?php echo $styledata[59]; ?>;
                    text-decoration: none;
                    display:-webkit-inline-box;
                    <?php echo $styledata[77]; ?>
                    <?php
                    if ($styledata[77] == 'float: left ;') {
                        echo 'margin-left : ' . $styledata[79] . 'px';
                    }
                    if ($styledata[77] == 'float: right;') {
                        echo 'margin-right : ' . $styledata[81] . 'px';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button:hover{
                    background: <?php echo $styledata[69]; ?>;
                    color: <?php echo $styledata[67]; ?>;
                }
                <?php echo $styledata[83]; ?>

                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-info{
                    visibility: visible;
                    opacity: 1;
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-img {
                    -webkit-transform: translateX(0);
                    -moz-transform: translateX(0);
                    -ms-transform: translateX(0);
                    -o-transform: translateX(0);
                    transform: translateX(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-info {
                    -webkit-transform: translateX(-100%);
                    -moz-transform: translateX(-100%);
                    -ms-transform: translateX(-100%);
                    -o-transform: translateX(-100%);
                    transform: translateX(-100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-touch .iheu-img{
                    -webkit-transform: translateX(100%);
                    -moz-transform: translateX(100%);
                    -ms-transform: translateX(100%);
                    -o-transform: translateX(100%);
                    transform: translateX(100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-touch .iheu-info{
                    -webkit-transform: translateX(0);
                    -moz-transform: translateX(0);
                    -ms-transform: translateX(0);
                    -o-transform: translateX(0);
                    transform: translateX(0);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-img {
                    -webkit-transform: translateX(0);
                    -moz-transform: translateX(0);
                    -ms-transform: translateX(0);
                    -o-transform: translateX(0);
                    transform: translateX(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-info {
                    -webkit-transform: translateX(100%);
                    -moz-transform: translateX(100%);
                    -ms-transform: translateX(100%);
                    -o-transform: translateX(100%);
                    transform: translateX(100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-touch .iheu-img{
                    -webkit-transform: translateX(-100%);
                    -moz-transform: translateX(-100%);
                    -ms-transform: translateX(-100%);
                    -o-transform: translateX(-100%);
                    transform: translateX(-100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-touch .iheu-info{
                    -webkit-transform: translateX(0);
                    -moz-transform: translateX(0);
                    -ms-transform: translateX(0);
                    -o-transform: translateX(0);
                    transform: translateX(0);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-img {
                    -webkit-transform: translateY(0);
                    -moz-transform: translateY(0);
                    -ms-transform: translateY(0);
                    -o-transform: translateY(0);
                    transform: translateY(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-info {
                    -webkit-transform: translateY(-100%);
                    -moz-transform: translateY(-100%);
                    -ms-transform: translateY(-100%);
                    -o-transform: translateY(-100%);
                    transform: translateY(-100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-touch .iheu-img{
                    -webkit-transform: translateY(100%);
                    -moz-transform: translateY(100%);
                    -ms-transform: translateY(100%);
                    -o-transform: translateY(100%);
                    transform: translateY(100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-touch .iheu-info{
                    -webkit-transform: translateY(0);
                    -moz-transform: translateY(0);
                    -ms-transform: translateY(0);
                    -o-transform: translateY(0);
                    transform: translateY(0);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-img {
                    -webkit-transform: translateY(0);
                    -moz-transform: translateY(0);
                    -ms-transform: translateY(0);
                    -o-transform: translateY(0);
                    transform: translateY(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-info {
                    -webkit-transform: translateY(100%);
                    -moz-transform: translateY(100%);
                    -ms-transform: translateY(100%);
                    -o-transform: translateY(100%);
                    transform: translateY(100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-touch .iheu-img{
                    -webkit-transform: translateY(-100%);
                    -moz-transform: translateY(-100%);
                    -ms-transform: translateY(-100%);
                    -o-transform: translateY(-100%);
                    transform: translateY(-100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-touch .iheu-info{
                    -webkit-transform: translateY(0);
                    -moz-transform: translateY(0);
                    -ms-transform: translateY(0);
                    -o-transform: translateY(0);
                    transform: translateY(0);
                }
            </style>

            <?php
            foreach ($listdata as $value) {
                $backgoundimage = '';
                $opennewtab = '';
                $iheuh3 = '';
                $iheup = '';
                $iheubuttontext = '';
                if (!empty($value['hoverimage'])) {
                    $backgoundimage = 'style="background: linear-gradient( ' . $styledata[13] . ', ' . $styledata[13] . '), url(' . $value['hoverimage'] . ');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
                }
                if ($styledata[17] == '_blank') {
                    $opennewtab = 'target="_blank"';
                }
                if ($value['title'] != '') {
                    $iheuh3 = '<h3 class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['title']) . ' </h3>';
                }
                if ($value['files'] != '') {
                    $iheup = '<p class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['files']) . ' </p>';
                }
                if ($value['buttom_text'] != '') {
                    $iheubuttontext = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="' . $styledata[23] . ' iheu-button"> ' . iheu_html_special_charecter($value['buttom_text']) . ' </a>';
                }

                if ($value['link'] == '') {
                    $valuedata = '<div class="iheu-img">
                                                          <img src="' . $value['image'] . '">
                                                    </div>
                                                  <div class="iheu-info" ' . $backgoundimage . '>
                                                        <div class="iheu-data">
                                                        
                                                            ' . $iheuh3 . '
                                                            ' . $iheup . '
                                                               
                                                        </div>
                                                    </div>';
                }
                if ($value['link'] != '' && $value['buttom_text'] == '') {
                    $valuedata = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="iheutabhover"> 
                                                        <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                        </div>
                                                        <div class="iheu-info" ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                            </div>
                                                        </div>
                                                     </a>';
                }
                if ($value['link'] != '' && $value['buttom_text'] != '') {
                    $valuedata = '<div class="iheu-img">
                                                         <img src="' . $value['image'] . '">
                                                     </div>
                                                     <div class="iheu-info" ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                                ' . $iheubuttontext . '
                                                            </div>
                                                     </div>';
                }

                echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . '">
                                            <div class="image-ultimate-map-' . $styleid . '">
                                                <div class="image-ultimate-map-absulate">
                                                    <div class="image-ultimate-hover image-ultimate-hover-' . $styleid . ' ' . $styledata[91] . '">
                                                            ' . $valuedata . '
                                                    </div>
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
    <?php
}

function iheu_ultimate_oxi_shortcode_square9($styleid, $styledata, $listdata) {

    wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[37] . '|' . $styledata[51] . '|' . $styledata[63] . '');
    ?>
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
                }

                .image-ultimate-hover-animation-<?php echo $styleid; ?> {
                    animation-duration: <?php echo $styledata[21]; ?>s;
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
                .image-ultimate-hover-<?php echo $styleid; ?>{
                    overflow: hidden;
                }

                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-img {
                    width: 100%;
                    float: left;
                    opacity: 1;
                    -webkit-transform: scale(1);
                    -moz-transform: scale(1);
                    -ms-transform: scale(1);
                    -o-transform: scale(1);
                    transform: scale(1);
                    -webkit-transition: all 0.35s ease-in-out;
                    -moz-transition: all 0.35s ease-in-out;
                    transition: all 0.35s ease-in-out;
                }

                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info {
                    background: <?php echo $styledata[13]; ?>;
                    opacity: 0;
                    -webkit-transition: all 0.35s ease 0.2s;
                    -moz-transition: all 0.35s ease 0.2s;
                    transition: all 0.35s ease 0.2s;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data{
                    display: table-cell;
                    <?php echo $styledata[15]; ?>
                }

                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info h3 {
                    font-size: <?php echo $styledata[33]; ?>px;
                    background: <?php echo $styledata[85]; ?>;
                    font-weight: <?php echo $styledata[39]; ?>;
                    padding: <?php echo $styledata[87]; ?>px <?php echo $styledata[11]; ?>px; 
                    margin-bottom: <?php echo $styledata[45]; ?>px;
                    margin-top: <?php echo $styledata[89]; ?>px;
                    line-height: 120%;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[37]); ?>;
                    width:100%;
                    float: left;
                    color: <?php echo $styledata[35]; ?>;

                    <?php
                    if ($styledata[41] == 'yes') {
                        echo ' border-bottom: 1px solid currentColor;';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info p {
                    font-size: <?php echo $styledata[47]; ?>px;
                    font-weight: <?php echo $styledata[53]; ?>;
                    margin-bottom: <?php echo $styledata[55]; ?>px;
                    margin-top: 0;
                    width: 100%;
                    line-height: 120%;
                    width: 100%;
                    float: left;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[51]); ?>;
                    color: <?php echo $styledata[49]; ?>;
                    padding:0 <?php echo $styledata[11]; ?>px; 
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button{
                    padding: <?php echo $styledata[73]; ?>px <?php echo $styledata[75]; ?>px;
                    -webkit-border-radius: <?php echo $styledata[71]; ?>px;
                    -moz-border-radius: <?php echo $styledata[71]; ?>px;
                    border-radius: <?php echo $styledata[71]; ?>px;
                    font-weight: <?php echo $styledata[65]; ?>;
                    font-size: <?php echo $styledata[57]; ?>px;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[63]); ?>;
                    background: <?php echo $styledata[61]; ?>;
                    color: <?php echo $styledata[59]; ?>;
                    text-decoration: none;
                    display:-webkit-inline-box;
                    <?php echo $styledata[77]; ?>
                    <?php
                    if ($styledata[77] == 'float: left ;') {
                        echo 'margin-left : ' . $styledata[79] . 'px';
                    }
                    if ($styledata[77] == 'float: right;') {
                        echo 'margin-right : ' . $styledata[81] . 'px';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button:hover{
                    background: <?php echo $styledata[69]; ?>;
                    color: <?php echo $styledata[67]; ?>;
                }
                <?php echo $styledata[83]; ?>

                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-img{
                    opacity: 0;
                    -webkit-transform: scale(0.5);
                    -moz-transform: scale(0.5);
                    -ms-transform: scale(0.5);
                    -o-transform: scale(0.5);
                    transform: scale(0.5);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-info{
                    visibility: visible;
                    opacity: 1;
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-info {
                    -webkit-transform: translateX(-100%);
                    -moz-transform: translateX(-100%);
                    -ms-transform: translateX(-100%);
                    -o-transform: translateX(-100%);
                    transform: translateX(-100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-touch .iheu-info{
                    -webkit-transform: translateX(0);
                    -moz-transform: translateX(0);
                    -ms-transform: translateX(0);
                    -o-transform: translateX(0);
                    transform: translateX(0);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-info {
                    -webkit-transform: translateX(100%);
                    -moz-transform: translateX(100%);
                    -ms-transform: translateX(100%);
                    -o-transform: translateX(100%);
                    transform: translateX(100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-touch .iheu-info{
                    -webkit-transform: translateX(0);
                    -moz-transform: translateX(0);
                    -ms-transform: translateX(0);
                    -o-transform: translateX(0);
                    transform: translateX(0);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-info {
                    -webkit-transform: translateY(-100%);
                    -moz-transform: translateY(-100%);
                    -ms-transform: translateY(-100%);
                    -o-transform: translateY(-100%);
                    transform: translateY(-100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-touch .iheu-info{
                    -webkit-transform: translateY(0);
                    -moz-transform: translateY(0);
                    -ms-transform: translateY(0);
                    -o-transform: translateY(0);
                    transform: translateY(0);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-info {
                    -webkit-transform: translateY(100%);
                    -moz-transform: translateY(100%);
                    -ms-transform: translateY(100%);
                    -o-transform: translateY(100%);
                    transform: translateY(100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-touch .iheu-info{
                    -webkit-transform: translateY(0);
                    -moz-transform: translateY(0);
                    -ms-transform: translateY(0);
                    -o-transform: translateY(0);
                    transform: translateY(0);
                }
            </style>

            <?php
            foreach ($listdata as $value) {
                $backgoundimage = '';
                $opennewtab = '';
                $iheuh3 = '';
                $iheup = '';
                $iheubuttontext = '';
                if (!empty($value['hoverimage'])) {
                    $backgoundimage = 'style="background: linear-gradient( ' . $styledata[13] . ', ' . $styledata[13] . '), url(' . $value['hoverimage'] . ');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
                }
                if ($styledata[17] == '_blank') {
                    $opennewtab = 'target="_blank"';
                }
                if ($value['title'] != '') {
                    $iheuh3 = '<h3 class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['title']) . ' </h3>';
                }
                if ($value['files'] != '') {
                    $iheup = '<p class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['files']) . ' </p>';
                }
                if ($value['buttom_text'] != '') {
                    $iheubuttontext = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="' . $styledata[23] . ' iheu-button"> ' . iheu_html_special_charecter($value['buttom_text']) . ' </a>';
                }

                if ($value['link'] == '') {
                    $valuedata = '<div class="iheu-img">
                                                          <img src="' . $value['image'] . '">
                                                    </div>
                                                  <div class="iheu-info" ' . $backgoundimage . '>
                                                        <div class="iheu-data">
                                                        
                                                            ' . $iheuh3 . '
                                                            ' . $iheup . '
                                                               
                                                        </div>
                                                    </div>';
                }
                if ($value['link'] != '' && $value['buttom_text'] == '') {
                    $valuedata = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="iheutabhover"> 
                                                        <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                        </div>
                                                         <div class="iheu-info" ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                            </div>
                                                        </div>
                                                     </a>';
                }
                if ($value['link'] != '' && $value['buttom_text'] != '') {
                    $valuedata = '<div class="iheu-img">
                                                         <img src="' . $value['image'] . '">
                                                     </div>
                                                    <div class="iheu-info" ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                                ' . $iheubuttontext . '
                                                            </div>
                                                     </div>';
                }

                echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . '">
                                            <div class="image-ultimate-map-' . $styleid . '">
                                                <div class="image-ultimate-map-absulate">
                                                    <div class="image-ultimate-hover image-ultimate-hover-' . $styleid . ' ' . $styledata[91] . '">
                                                            ' . $valuedata . '
                                                    </div>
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
    <?php
}

function iheu_ultimate_oxi_shortcode_square10($styleid, $styledata, $listdata) {

    wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[37] . '|' . $styledata[51] . '|' . $styledata[63] . '');
    ?>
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
                    z-index: 1;
                }

                .image-ultimate-hover-animation-<?php echo $styleid; ?> {
                    animation-duration: <?php echo $styledata[21]; ?>s;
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
                .image-ultimate-hover-<?php echo $styleid; ?>{
                    overflow: hidden;
                }

                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-img {
                    width: 100%;
                    float: left;
                    -webkit-transition: all 0.35s ease-in;
                    -moz-transition: all 0.35s ease-in;
                    transition: all 0.35s ease-in;
                }

                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info {
                    background: <?php echo $styledata[13]; ?>;
                    visibility: hidden;
                    opacity: 0;
                    -webkit-transition: all 0.35s ease-in;
                    -moz-transition: all 0.35s ease-in;
                    transition: all 0.35s ease-in;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data{
                    display: table-cell;
                    <?php echo $styledata[15]; ?>
                    padding-bottom: <?php echo $styledata[11]; ?>px;
                }

                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info h3 {
                    font-size: <?php echo $styledata[33]; ?>px;
                    background: <?php echo $styledata[85]; ?>;
                    font-weight: <?php echo $styledata[39]; ?>;
                    padding: <?php echo $styledata[87]; ?>px <?php echo $styledata[11]; ?>px; 
                    margin-bottom: <?php echo $styledata[45]; ?>px;
                    margin-top: <?php echo $styledata[89]; ?>px;
                    line-height: 120%;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[37]); ?>;
                    width:100%;
                    float: left;
                    color: <?php echo $styledata[35]; ?>;

                    <?php
                    if ($styledata[41] == 'yes') {
                        echo ' border-bottom: 1px solid currentColor;';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info p {
                    font-size: <?php echo $styledata[47]; ?>px;
                    font-weight: <?php echo $styledata[53]; ?>;
                    margin-bottom: <?php echo $styledata[55]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    width: 100%;
                    float: left;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[51]); ?>;
                    color: <?php echo $styledata[49]; ?>;
                    padding:0 <?php echo $styledata[11]; ?>px; 
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button{
                    padding: <?php echo $styledata[73]; ?>px <?php echo $styledata[75]; ?>px;
                    -webkit-border-radius: <?php echo $styledata[71]; ?>px;
                    -moz-border-radius: <?php echo $styledata[71]; ?>px;
                    border-radius: <?php echo $styledata[71]; ?>px;
                    font-weight: <?php echo $styledata[65]; ?>;
                    font-size: <?php echo $styledata[57]; ?>px;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[63]); ?>;
                    background: <?php echo $styledata[61]; ?>;
                    color: <?php echo $styledata[59]; ?>;
                    text-decoration: none;
                    display:-webkit-inline-box;
                    <?php echo $styledata[77]; ?>
                    <?php
                    if ($styledata[77] == 'float: left ;') {
                        echo 'margin-left : ' . $styledata[79] . 'px';
                    }
                    if ($styledata[77] == 'float: right;') {
                        echo 'margin-right : ' . $styledata[81] . 'px';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button:hover{
                    background: <?php echo $styledata[69]; ?>;
                    color: <?php echo $styledata[67]; ?>;
                }
                <?php echo $styledata[83]; ?>

                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>  .iheu-touch .iheu-info{
                    visibility: visible;
                    opacity: 1;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-info {
                    -webkit-transform: translate(-460px, -100px) rotate(-180deg);
                    -moz-transform: translate(-460px, -100px) rotate(-180deg);
                    -ms-transform: translate(-460px, -100px) rotate(-180deg);
                    -o-transform: translate(-460px, -100px) rotate(-180deg);
                    transform: translate(-460px, -100px) rotate(-180deg);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-touch .iheu-info{
                    -webkit-transform: translate(0px, 0px);
                    -moz-transform: translate(0px, 0px);
                    -ms-transform: translate(0px, 0px);
                    -o-transform: translate(0px, 0px);
                    transform: translate(0px, 0px);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-info {
                    -webkit-transform: translate(460px, -100px) rotate(180deg);
                    -moz-transform: translate(460px, -100px) rotate(180deg);
                    -ms-transform: translate(460px, -100px) rotate(180deg);
                    -o-transform: translate(460px, -100px) rotate(180deg);
                    transform: translate(460px, -100px) rotate(180deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-touch .iheu-info{
                    -webkit-transform: translate(0px, 0px);
                    -moz-transform: translate(0px, 0px);
                    -ms-transform: translate(0px, 0px);
                    -o-transform: translate(0px, 0px);
                    transform: translate(0px, 0px);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-info {
                    -webkit-transform: translate(-265px, -145px) rotate(-45deg);
                    -moz-transform: translate(-265px, -145px) rotate(-45deg);
                    -ms-transform: translate(-265px, -145px) rotate(-45deg);
                    -o-transform: translate(-265px, -145px) rotate(-45deg);
                    transform: translate(-265px, -145px) rotate(-45deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-touch .iheu-info{
                    -webkit-transform: translate(0px, 0px);
                    -moz-transform: translate(0px, 0px);
                    -ms-transform: translate(0px, 0px);
                    -o-transform: translate(0px, 0px);
                    transform: translate(0px, 0px);
                    -webkit-transition-delay: 0.2s;
                    -moz-transition-delay: 0.2s;
                    transition-delay: 0.2s;
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-info {
                    -webkit-transform: translate(265px, 145px) rotate(45deg);
                    -moz-transform: translate(265px, 145px) rotate(45deg);
                    -ms-transform: translate(265px, 145px) rotate(45deg);
                    -o-transform: translate(265px, 145px) rotate(45deg);
                    transform: translate(265px, 145px) rotate(45deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-touch .iheu-info{
                    -webkit-transform: translate(0px, 0px);
                    -moz-transform: translate(0px, 0px);
                    -ms-transform: translate(0px, 0px);
                    -o-transform: translate(0px, 0px);
                    transform: translate(0px, 0px);
                    -webkit-transition-delay: 0.2s;
                    -moz-transition-delay: 0.2s;
                    transition-delay: 0.2s;
                }
            </style>
            <?php
            foreach ($listdata as $value) {
                $backgoundimage = '';
                $opennewtab = '';
                $iheuh3 = '';
                $iheup = '';
                $iheubuttontext = '';
                if (!empty($value['hoverimage'])) {
                    $backgoundimage = 'style="background: linear-gradient( ' . $styledata[13] . ', ' . $styledata[13] . '), url(' . $value['hoverimage'] . ');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
                }
                if ($styledata[17] == '_blank') {
                    $opennewtab = 'target="_blank"';
                }
                if ($value['title'] != '') {
                    $iheuh3 = '<h3 class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['title']) . ' </h3>';
                }
                if ($value['files'] != '') {
                    $iheup = '<p class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['files']) . ' </p>';
                }
                if ($value['buttom_text'] != '') {
                    $iheubuttontext = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="' . $styledata[23] . ' iheu-button"> ' . iheu_html_special_charecter($value['buttom_text']) . ' </a>';
                }
                if ($value['link'] == '') {
                    $valuedata = '<div class="iheu-img">
                                                          <img src="' . $value['image'] . '">
                                                    </div>
                                                 <div class="iheu-info" ' . $backgoundimage . '>
                                                        <div class="iheu-data">
                                                            ' . $iheuh3 . '
                                                            ' . $iheup . '
                                                        </div>
                                                    </div>';
                }
                if ($value['link'] != '' && $value['buttom_text'] == '') {
                    $valuedata = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="iheutabhover"> 
                                                        <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                        </div>
                                                        <div class="iheu-info" ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                            </div>
                                                        </div>
                                                     </a>';
                }
                if ($value['link'] != '' && $value['buttom_text'] != '') {
                    $valuedata = '<div class="iheu-img">
                                                         <img src="' . $value['image'] . '">
                                                     </div>
                                                    <div class="iheu-info" ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                                ' . $iheubuttontext . '
                                                            </div>
                                                     </div>';
                }
                echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . '">
                                            <div class="image-ultimate-map-' . $styleid . '">
                                                <div class="image-ultimate-map-absulate">
                                                    <div class="image-ultimate-hover image-ultimate-hover-' . $styleid . ' ' . $styledata[91] . '">
                                                            ' . $valuedata . '
                                                    </div>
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
    <?php
}

function iheu_ultimate_oxi_shortcode_square11($styleid, $styledata, $listdata) {

    wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[37] . '|' . $styledata[51] . '|' . $styledata[63] . '');
    ?>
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
                }

                .image-ultimate-hover-animation-<?php echo $styleid; ?> {
                    animation-duration: <?php echo $styledata[21]; ?>s;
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
                .image-ultimate-hover-<?php echo $styleid; ?>{
                    overflow: hidden;
                }

                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-img {
                    width: 100%;
                    float: left;
                    -webkit-transition: all 0.35s ease-in-out;
                    -moz-transition: all 0.35s ease-in-out;
                    transition: all 0.35s ease-in-out;
                    -webkit-transform: scale(1);
                    -moz-transform: scale(1);
                    -ms-transform: scale(1);
                    -o-transform: scale(1);
                    transform: scale(1);
                }

                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info {
                    background: <?php echo $styledata[13]; ?>;
                    visibility: hidden;
                    visibility: hidden;
                    opacity: 0;
                    pointer-events: none;
                    -webkit-transition: all 0.35s ease-in-out;
                    -moz-transition: all 0.35s ease-in-out;
                    transition: all 0.35s ease-in-out;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data{
                    display: table-cell;
                    <?php echo $styledata[15]; ?>
                }

                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info h3 {
                    font-size: <?php echo $styledata[33]; ?>px;
                    background: <?php echo $styledata[85]; ?>;
                    font-weight: <?php echo $styledata[39]; ?>;
                    padding: <?php echo $styledata[87]; ?>px <?php echo $styledata[11]; ?>px; 
                    margin-bottom: <?php echo $styledata[45]; ?>px;
                    margin-top: <?php echo $styledata[89]; ?>px;
                    line-height: 120%;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[37]); ?>;
                    width:100%;
                    float: left;
                    color: <?php echo $styledata[35]; ?>;

                    <?php
                    if ($styledata[41] == 'yes') {
                        echo ' border-bottom: 1px solid currentColor;';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info p {
                    font-size: <?php echo $styledata[47]; ?>px;
                    font-weight: <?php echo $styledata[53]; ?>;
                    margin-bottom: <?php echo $styledata[55]; ?>px;
                    margin-top: 0;
                    width: 100%;
                    line-height: 120%;
                    width: 100%;
                    float: left;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[51]); ?>;
                    color: <?php echo $styledata[49]; ?>;
                    padding:0 <?php echo $styledata[11]; ?>px; 
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button{
                    padding: <?php echo $styledata[73]; ?>px <?php echo $styledata[75]; ?>px;
                    -webkit-border-radius: <?php echo $styledata[71]; ?>px;
                    -moz-border-radius: <?php echo $styledata[71]; ?>px;
                    border-radius: <?php echo $styledata[71]; ?>px;
                    font-weight: <?php echo $styledata[65]; ?>;
                    font-size: <?php echo $styledata[57]; ?>px;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[63]); ?>;
                    background: <?php echo $styledata[61]; ?>;
                    color: <?php echo $styledata[59]; ?>;
                    text-decoration: none;
                    display:-webkit-inline-box;
                    <?php echo $styledata[77]; ?>
                    <?php
                    if ($styledata[77] == 'float: left ;') {
                        echo 'margin-left : ' . $styledata[79] . 'px';
                    }
                    if ($styledata[77] == 'float: right;') {
                        echo 'margin-right : ' . $styledata[81] . 'px';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button:hover{
                    background: <?php echo $styledata[69]; ?>;
                    color: <?php echo $styledata[67]; ?>;
                }
                <?php echo $styledata[83]; ?>

                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-img{
                    -webkit-transform: scale(1.2);
                    -moz-transform: scale(1.2);
                    -ms-transform: scale(1.2);
                    -o-transform: scale(1.2);
                    transform: scale(1.2);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-info{
                    visibility: visible;
                    opacity: 1;
                    pointer-events: auto;
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-info {
                    -webkit-transform: translateX(-100%);
                    -moz-transform: translateX(-100%);
                    -ms-transform: translateX(-100%);
                    -o-transform: translateX(-100%);
                    transform: translateX(-100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-touch .iheu-info{
                    -webkit-transform: translateX(0);
                    -moz-transform: translateX(0);
                    -ms-transform: translateX(0);
                    -o-transform: translateX(0);
                    transform: translateX(0);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-info {
                    -webkit-transform: translateX(100%);
                    -moz-transform: translateX(100%);
                    -ms-transform: translateX(100%);
                    -o-transform: translateX(100%);
                    transform: translateX(100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-touch .iheu-info{
                    -webkit-transform: translateX(0);
                    -moz-transform: translateX(0);
                    -ms-transform: translateX(0);
                    -o-transform: translateX(0);
                    transform: translateX(0);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-info {
                    -webkit-transform: translateY(-100%);
                    -moz-transform: translateY(-100%);
                    -ms-transform: translateY(-100%);
                    -o-transform: translateY(-100%);
                    transform: translateY(-100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-touch .iheu-info{
                    -webkit-transform: translateY(0);
                    -moz-transform: translateY(0);
                    -ms-transform: translateY(0);
                    -o-transform: translateY(0);
                    transform: translateY(0);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-info {
                    -webkit-transform: translateY(100%);
                    -moz-transform: translateY(100%);
                    -ms-transform: translateY(100%);
                    -o-transform: translateY(100%);
                    transform: translateY(100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-touch .iheu-info{
                    -webkit-transform: translateY(0);
                    -moz-transform: translateY(0);
                    -ms-transform: translateY(0);
                    -o-transform: translateY(0);
                    transform: translateY(0);
                }
            </style>

            <?php
            foreach ($listdata as $value) {
                $backgoundimage = '';
                $opennewtab = '';
                $iheuh3 = '';
                $iheup = '';
                $iheubuttontext = '';
                if (!empty($value['hoverimage'])) {
                    $backgoundimage = 'style="background: linear-gradient( ' . $styledata[13] . ', ' . $styledata[13] . '), url(' . $value['hoverimage'] . ');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
                }
                if ($styledata[17] == '_blank') {
                    $opennewtab = 'target="_blank"';
                }
                if ($value['title'] != '') {
                    $iheuh3 = '<h3 class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['title']) . ' </h3>';
                }
                if ($value['files'] != '') {
                    $iheup = '<p class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['files']) . ' </p>';
                }
                if ($value['buttom_text'] != '') {
                    $iheubuttontext = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="' . $styledata[23] . ' iheu-button"> ' . iheu_html_special_charecter($value['buttom_text']) . ' </a>';
                }

                if ($value['link'] == '') {
                    $valuedata = '<div class="iheu-img">
                                                          <img src="' . $value['image'] . '">
                                                    </div>
                                                 <div class="iheu-info" ' . $backgoundimage . '>
                                                        <div class="iheu-data">
                                                        
                                                            ' . $iheuh3 . '
                                                            ' . $iheup . '
                                                               
                                                        </div>
                                                    </div>';
                }
                if ($value['link'] != '' && $value['buttom_text'] == '') {
                    $valuedata = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="iheutabhover"> 
                                                        <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                        </div>
                                                        <div class="iheu-info" ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                            </div>
                                                        </div>
                                                     </a>';
                }
                if ($value['link'] != '' && $value['buttom_text'] != '') {
                    $valuedata = '<div class="iheu-img">
                                                         <img src="' . $value['image'] . '">
                                                     </div>
                                                    <div class="iheu-info" ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                                ' . $iheubuttontext . '
                                                            </div>
                                                     </div>';
                }

                echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . '">
                                            <div class="image-ultimate-map-' . $styleid . '">
                                                <div class="image-ultimate-map-absulate">
                                                    <div class="image-ultimate-hover image-ultimate-hover-' . $styleid . ' ' . $styledata[91] . '">
                                                            ' . $valuedata . '
                                                    </div>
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
    <?php
}

function iheu_ultimate_oxi_shortcode_square12($styleid, $styledata, $listdata) {

    wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[37] . '|' . $styledata[51] . '|' . $styledata[63] . '');
    ?>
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
                .image-ultimate-hover{
                    position: relative;
                    width: 100%;
                    height: 100%;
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
                }
                .image-ultimate-hover-animation-<?php echo $styleid; ?> {
                    animation-duration: <?php echo $styledata[21]; ?>s;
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
                    opacity: 1;
                    -webkit-transition: all 0.35s ease-in-out;
                    -moz-transition: all 0.35s ease-in-out;
                    transition: all 0.35s ease-in-out;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info {
                    background: <?php echo $styledata[13]; ?>;
                    visibility: hidden;
                    opacity: 0;
                    pointer-events: none;
                    -webkit-transform: scale(0.5);
                    -moz-transform: scale(0.5);
                    -ms-transform: scale(0.5);
                    -o-transform: scale(0.5);
                    transform: scale(0.5);
                    -webkit-transition: all 0.35s ease 0.2s;
                    -moz-transition: all 0.35s ease 0.2s;
                    transition: all 0.35s ease 0.2s;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data{
                    display: table-cell;
                    <?php echo $styledata[15]; ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info h3 {
                    font-size: <?php echo $styledata[33]; ?>px;
                    background: <?php echo $styledata[85]; ?>;
                    font-weight: <?php echo $styledata[39]; ?>;
                    padding: <?php echo $styledata[87]; ?>px <?php echo $styledata[11]; ?>px; 
                    margin-bottom: <?php echo $styledata[45]; ?>px;
                    margin-top: <?php echo $styledata[89]; ?>px;
                    line-height: 120%;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[37]); ?>;
                    width:100%;
                    float: left;
                    color: <?php echo $styledata[35]; ?>;
                    <?php
                    if ($styledata[41] == 'yes') {
                        echo ' border-bottom: 1px solid currentColor;';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info p {
                    font-size: <?php echo $styledata[47]; ?>px;
                    font-weight: <?php echo $styledata[53]; ?>;
                    margin-bottom: <?php echo $styledata[55]; ?>px;
                    margin-top: 0;
                    width: 100%;
                    line-height: 120%;
                    width: 100%;
                    float: left;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[51]); ?>;
                    color: <?php echo $styledata[49]; ?>;
                    padding:0 <?php echo $styledata[11]; ?>px; 
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button{
                    padding: <?php echo $styledata[73]; ?>px <?php echo $styledata[75]; ?>px;
                    -webkit-border-radius: <?php echo $styledata[71]; ?>px;
                    -moz-border-radius: <?php echo $styledata[71]; ?>px;
                    border-radius: <?php echo $styledata[71]; ?>px;
                    font-weight: <?php echo $styledata[65]; ?>;
                    font-size: <?php echo $styledata[57]; ?>px;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[63]); ?>;
                    background: <?php echo $styledata[61]; ?>;
                    color: <?php echo $styledata[59]; ?>;
                    text-decoration: none;
                    display:-webkit-inline-box;
                    <?php echo $styledata[77]; ?>
                    <?php
                    if ($styledata[77] == 'float: left ;') {
                        echo 'margin-left : ' . $styledata[79] . 'px';
                    }
                    if ($styledata[77] == 'float: right;') {
                        echo 'margin-right : ' . $styledata[81] . 'px';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button:hover{
                    background: <?php echo $styledata[69]; ?>;
                    color: <?php echo $styledata[67]; ?>;
                }
                <?php echo $styledata[83]; ?>
                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>  .iheu-touch .iheu-img{
                    opacity: 0;
                    pointer-events: none;
                    -webkit-transform: scale(0.5);
                    -moz-transform: scale(0.5);
                    -ms-transform: scale(0.5);
                    -o-transform: scale(0.5);
                    transform: scale(0.5);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>  .iheu-touch .iheu-info{
                    visibility: visible;
                    opacity: 1;
                    pointer-events: auto;
                    -webkit-transform: scale(1);
                    -moz-transform: scale(1);
                    -ms-transform: scale(1);
                    -o-transform: scale(1);
                    transform: scale(1);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-img {
                    -webkit-transform: translateX(0) rotate(0);
                    -moz-transform: translateX(0) rotate(0);
                    -ms-transform: translateX(0) rotate(0);
                    -o-transform: translateX(0) rotate(0);
                    transform: translateX(0) rotate(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-touch .iheu-img{
                    -webkit-transform: translateX(100%) rotate(180deg);
                    -moz-transform: translateX(100%) rotate(180deg);
                    -ms-transform: translateX(100%) rotate(180deg);
                    -o-transform: translateX(100%) rotate(180deg);
                    transform: translateX(100%) rotate(180deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-img {
                    -webkit-transform: translateX(0) rotate(0);
                    -moz-transform: translateX(0) rotate(0);
                    -ms-transform: translateX(0) rotate(0);
                    -o-transform: translateX(0) rotate(0);
                    transform: translateX(0) rotate(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-touch .iheu-img{
                    -webkit-transform: translateX(-100%) rotate(-180deg);
                    -moz-transform: translateX(-100%) rotate(-180deg);
                    -ms-transform: translateX(-100%) rotate(-180deg);
                    -o-transform: translateX(-100%) rotate(-180deg);
                    transform: translateX(-100%) rotate(-180deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-img {
                    -webkit-transform: translateY(0);
                    -moz-transform: translateY(0);
                    -ms-transform: translateY(0);
                    -o-transform: translateY(0);
                    transform: translateY(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-touch .iheu-img{
                    -webkit-transform: translateY(-100%);
                    -moz-transform: translateY(-100%);
                    -ms-transform: translateY(-100%);
                    -o-transform: translateY(-100%);
                    transform: translateY(-100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-img {
                    -webkit-transform: translateY(0);
                    -moz-transform: translateY(0);
                    -ms-transform: translateY(0);
                    -o-transform: translateY(0);
                    transform: translateY(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-touch .iheu-img{
                    -webkit-transform: translateY(100%);
                    -moz-transform: translateY(100%);
                    -ms-transform: translateY(100%);
                    -o-transform: translateY(100%);
                    transform: translateY(100%);
                }
            </style>
            <?php
            foreach ($listdata as $value) {
                $backgoundimage = '';
                $opennewtab = '';
                $iheuh3 = '';
                $iheup = '';
                $iheubuttontext = '';
                if (!empty($value['hoverimage'])) {
                    $backgoundimage = 'style="background: linear-gradient( ' . $styledata[13] . ', ' . $styledata[13] . '), url(' . $value['hoverimage'] . ');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
                }
                if ($styledata[17] == '_blank') {
                    $opennewtab = 'target="_blank"';
                }
                if ($value['title'] != '') {
                    $iheuh3 = '<h3 class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['title']) . ' </h3>';
                }
                if ($value['files'] != '') {
                    $iheup = '<p class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['files']) . ' </p>';
                }
                if ($value['buttom_text'] != '') {
                    $iheubuttontext = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="' . $styledata[23] . ' iheu-button"> ' . iheu_html_special_charecter($value['buttom_text']) . ' </a>';
                }
                if ($value['link'] == '') {
                    $valuedata = '<div class="iheu-img">
                                                          <img src="' . $value['image'] . '">
                                                    </div>
                                                 <div class="iheu-info" ' . $backgoundimage . '>
                                                        <div class="iheu-data">
                                                        
                                                            ' . $iheuh3 . '
                                                            ' . $iheup . '
                                                        </div>
                                                    </div>';
                }
                if ($value['link'] != '' && $value['buttom_text'] == '') {
                    $valuedata = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="iheutabhover"> 
                                                        <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                        </div>
                                                        <div class="iheu-info" ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                            </div>
                                                        </div>
                                                     </a>';
                }
                if ($value['link'] != '' && $value['buttom_text'] != '') {
                    $valuedata = '<div class="iheu-img">
                                                         <img src="' . $value['image'] . '">
                                                     </div>
                                                    <div class="iheu-info" ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                                ' . $iheubuttontext . '
                                                            </div>
                                                     </div>';
                }
                echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . '">
                                            <div class="image-ultimate-map-' . $styleid . '">
                                                <div class="image-ultimate-map-absulate">
                                                    <div class="image-ultimate-hover image-ultimate-hover-' . $styleid . ' ' . $styledata[91] . '">
                                                            ' . $valuedata . '
                                                    </div>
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
    <?php
}

function iheu_ultimate_oxi_shortcode_square13($styleid, $styledata, $listdata) {

    wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[37] . '|' . $styledata[51] . '|' . $styledata[63] . '');
    ?>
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
                }
                .image-ultimate-hover-animation-<?php echo $styleid; ?> {
                    animation-duration: <?php echo $styledata[21]; ?>s;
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
                .image-ultimate-hover-<?php echo $styleid; ?> {
                    overflow: hidden;
                    -webkit-perspective: 900px;
                    -moz-perspective: 900px;
                    perspective: 900px;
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
                    opacity: 1;
                    -webkit-transition: all 0.4s ease-in-out;
                    -moz-transition: all 0.4s ease-in-out;
                    transition: all 0.4s ease-in-out;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info {
                    background: <?php echo $styledata[13]; ?>;
                    opacity: 0;
                    -webkit-transition: all 0.35s ease-in-out 0.3s;
                    -moz-transition: all 0.35s ease-in-out 0.3s;
                    transition: all 0.35s ease-in-out 0.3s;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-info{
                    visibility: visible;
                    opacity: 1;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data{
                    display: table-cell;
                    <?php echo $styledata[15]; ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info h3 {
                    font-size: <?php echo $styledata[33]; ?>px;
                    background: <?php echo $styledata[85]; ?>;
                    font-weight: <?php echo $styledata[39]; ?>;
                    padding: <?php echo $styledata[87]; ?>px <?php echo $styledata[11]; ?>px; 
                    margin-bottom: <?php echo $styledata[45]; ?>px;
                    margin-top: <?php echo $styledata[89]; ?>px;
                    line-height: 120%;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[37]); ?>;
                    width:100%;
                    float: left;
                    color: <?php echo $styledata[35]; ?>;

                    <?php
                    if ($styledata[41] == 'yes') {
                        echo ' border-bottom: 1px solid currentColor;';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info p {
                    font-size: <?php echo $styledata[47]; ?>px;
                    font-weight: <?php echo $styledata[53]; ?>;
                    margin-bottom: <?php echo $styledata[55]; ?>px;
                    margin-top: 0;
                    width: 100%;
                    line-height: 120%;
                    width: 100%;
                    float: left;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[51]); ?>;
                    color: <?php echo $styledata[49]; ?>;
                    padding:0 <?php echo $styledata[11]; ?>px; 
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button{
                    padding: <?php echo $styledata[73]; ?>px <?php echo $styledata[75]; ?>px;
                    -webkit-border-radius: <?php echo $styledata[71]; ?>px;
                    -moz-border-radius: <?php echo $styledata[71]; ?>px;
                    border-radius: <?php echo $styledata[71]; ?>px;
                    font-weight: <?php echo $styledata[65]; ?>;
                    font-size: <?php echo $styledata[57]; ?>px;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[63]); ?>;
                    background: <?php echo $styledata[61]; ?>;
                    color: <?php echo $styledata[59]; ?>;
                    text-decoration: none;
                    display:-webkit-inline-box;
                    <?php echo $styledata[77]; ?>
                    <?php
                    if ($styledata[77] == 'float: left ;') {
                        echo 'margin-left : ' . $styledata[79] . 'px';
                    }
                    if ($styledata[77] == 'float: right;') {
                        echo 'margin-right : ' . $styledata[81] . 'px';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button:hover{
                    background: <?php echo $styledata[69]; ?>;
                    color: <?php echo $styledata[67]; ?>;
                }
                <?php echo $styledata[83]; ?>
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-img {
                    -webkit-transform: rotateY(0);
                    -moz-transform: rotateY(0);
                    -ms-transform: rotateY(0);
                    -o-transform: rotateY(0);
                    transform: rotateY(0);
                    -webkit-transform-origin: 100% 50%;
                    -moz-transform-origin: 100% 50%;
                    -ms-transform-origin: 100% 50%;
                    -o-transform-origin: 100% 50%;
                    transform-origin: 100% 50%;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-info {
                    -webkit-transform: rotateY(90deg);
                    -moz-transform: rotateY(90deg);
                    -ms-transform: rotateY(90deg);
                    -o-transform: rotateY(90deg);
                    transform: rotateY(90deg);
                    -webkit-transform-origin: 0% 50%;
                    -moz-transform-origin: 0% 50%;
                    -ms-transform-origin: 0% 50%;
                    -o-transform-origin: 0% 50%;
                    transform-origin: 0% 50%;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-touch .iheu-img{
                    -webkit-transform: rotateY(-90deg);
                    -moz-transform: rotateY(-90deg);
                    -ms-transform: rotateY(-90deg);
                    -o-transform: rotateY(-90deg);
                    transform: rotateY(-90deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-touch .iheu-info{
                    -webkit-transform: rotateY(0);
                    -moz-transform: rotateY(0);
                    -ms-transform: rotateY(0);
                    -o-transform: rotateY(0);
                    transform: rotateY(0);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-img {
                    -webkit-transform: rotateY(0);
                    -moz-transform: rotateY(0);
                    -ms-transform: rotateY(0);
                    -o-transform: rotateY(0);
                    transform: rotateY(0);
                    -webkit-transform-origin: 0% 50%;
                    -moz-transform-origin: 0% 50%;
                    -ms-transform-origin: 0% 50%;
                    -o-transform-origin: 0% 50%;
                    transform-origin: 0% 50%;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-info {
                    -webkit-transform: rotateY(-90deg);
                    -moz-transform: rotateY(-90deg);
                    -ms-transform: rotateY(-90deg);
                    -o-transform: rotateY(-90deg);
                    transform: rotateY(-90deg);
                    -webkit-transform-origin: 100% 50%;
                    -moz-transform-origin: 100% 50%;
                    -ms-transform-origin: 100% 50%;
                    -o-transform-origin: 100% 50%;
                    transform-origin: 100% 50%;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-touch .iheu-img{
                    -webkit-transform: rotateY(90deg);
                    -moz-transform: rotateY(90deg);
                    -ms-transform: rotateY(90deg);
                    -o-transform: rotateY(90deg);
                    transform: rotateY(90deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-touch .iheu-info{
                    -webkit-transform: rotateY(0);
                    -moz-transform: rotateY(0);
                    -ms-transform: rotateY(0);
                    -o-transform: rotateY(0);
                    transform: rotateY(0);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-img {
                    -webkit-transform: rotateX(0);
                    -moz-transform: rotateX(0);
                    -ms-transform: rotateX(0);
                    -o-transform: rotateX(0);
                    transform: rotateX(0);
                    -webkit-transform-origin: 50% 100%;
                    -moz-transform-origin: 50% 100%;
                    -ms-transform-origin: 50% 100%;
                    -o-transform-origin: 50% 100%;
                    transform-origin: 50% 100%;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-info {
                    -webkit-transform: rotateX(-90deg);
                    -moz-transform: rotateX(-90deg);
                    -ms-transform: rotateX(-90deg);
                    -o-transform: rotateX(-90deg);
                    transform: rotateX(-90deg);
                    -webkit-transform-origin: 50% 0;
                    -moz-transform-origin: 50% 0;
                    -ms-transform-origin: 50% 0;
                    -o-transform-origin: 50% 0;
                    transform-origin: 50% 0;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-touch .iheu-img{
                    -webkit-transform: rotateX(90deg);
                    -moz-transform: rotateX(90deg);
                    -ms-transform: rotateX(90deg);
                    -o-transform: rotateX(90deg);
                    transform: rotateX(90deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-touch .iheu-info{
                    -webkit-transform: rotateX(0);
                    -moz-transform: rotateX(0);
                    -ms-transform: rotateX(0);
                    -o-transform: rotateX(0);
                    transform: rotateX(0);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-img {
                    -webkit-transform: rotateX(0);
                    -moz-transform: rotateX(0);
                    -ms-transform: rotateX(0);
                    -o-transform: rotateX(0);
                    transform: rotateX(0);
                    -webkit-transform-origin: 50% 0;
                    -moz-transform-origin: 50% 0;
                    -ms-transform-origin: 50% 0;
                    -o-transform-origin: 50% 0;
                    transform-origin: 50% 0;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-info {
                    -webkit-transform: rotateX(90deg);
                    -moz-transform: rotateX(90deg);
                    -ms-transform: rotateX(90deg);
                    -o-transform: rotateX(90deg);
                    transform: rotateX(90deg);
                    -webkit-transform-origin: 50% 100%;
                    -moz-transform-origin: 50% 100%;
                    -ms-transform-origin: 50% 100%;
                    -o-transform-origin: 50% 100%;
                    transform-origin: 50% 100%;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-touch .iheu-img{
                    -webkit-transform: rotateX(-90deg);
                    -moz-transform: rotateX(-90deg);
                    -ms-transform: rotateX(-90deg);
                    -o-transform: rotateX(-90deg);
                    transform: rotateX(-90deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-touch .iheu-info{
                    -webkit-transform: rotateX(0);
                    -moz-transform: rotateX(0);
                    -ms-transform: rotateX(0);
                    -o-transform: rotateX(0);
                    transform: rotateX(0);
                }
            </style>
            <?php
            foreach ($listdata as $value) {
                $backgoundimage = '';
                $opennewtab = '';
                $iheuh3 = '';
                $iheup = '';
                $iheubuttontext = '';
                if (!empty($value['hoverimage'])) {
                    $backgoundimage = 'style="background: linear-gradient( ' . $styledata[13] . ', ' . $styledata[13] . '), url(' . $value['hoverimage'] . ');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
                }
                if ($styledata[17] == '_blank') {
                    $opennewtab = 'target="_blank"';
                }
                if ($value['title'] != '') {
                    $iheuh3 = '<h3 class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['title']) . ' </h3>';
                }
                if ($value['files'] != '') {
                    $iheup = '<p class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['files']) . ' </p>';
                }
                if ($value['buttom_text'] != '') {
                    $iheubuttontext = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="' . $styledata[23] . ' iheu-button"> ' . iheu_html_special_charecter($value['buttom_text']) . ' </a>';
                }
                if ($value['link'] == '') {
                    $valuedata = '<div class="iheu-img">
                                                          <img src="' . $value['image'] . '">
                                                    </div>
                                                 <div class="iheu-info" ' . $backgoundimage . '>
                                                        <div class="iheu-data">
                                                        
                                                            ' . $iheuh3 . '
                                                            ' . $iheup . '
                                                        </div>
                                                    </div>';
                }
                if ($value['link'] != '' && $value['buttom_text'] == '') {
                    $valuedata = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="iheutabhover"> 
                                                        <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                        </div>
                                                        <div class="iheu-info" ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                            </div>
                                                        </div>
                                                     </a>';
                }
                if ($value['link'] != '' && $value['buttom_text'] != '') {
                    $valuedata = '<div class="iheu-img">
                                                         <img src="' . $value['image'] . '">
                                                     </div>
                                                    <div class="iheu-info" ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                                ' . $iheubuttontext . '
                                                            </div>
                                                     </div>';
                }
                echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . '">
                                            <div class="image-ultimate-map-' . $styleid . '">
                                                <div class="image-ultimate-map-absulate">
                                                    <div class="image-ultimate-hover image-ultimate-hover-' . $styleid . ' ' . $styledata[91] . '">
                                                            ' . $valuedata . '
                                                    </div>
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
    <?php
}

function iheu_ultimate_oxi_shortcode_square14($styleid, $styledata, $listdata) {
    wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[37] . '|' . $styledata[51] . '|' . $styledata[63] . '');
    ?>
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
                    overflow:hidden;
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
                    text-align: center;
                    -webkit-backface-visibility: hidden;
                    backface-visibility: hidden;
                }
                .image-ultimate-hover-animation-<?php echo $styleid; ?> {
                    animation-duration: <?php echo $styledata[21]; ?>s;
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
                    -webkit-transform: translateY(0);
                    -moz-transform: translateY(0);
                    -ms-transform: translateY(0);
                    -o-transform: translateY(0);
                    transform: translateY(0);
                    -webkit-transition: all 0.35s ease-in-out;
                    -moz-transition: all 0.35s ease-in-out;
                    transition: all 0.35s ease-in-out;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info {
                    background: <?php echo $styledata[13]; ?>;
                    opacity: 1;
                    -webkit-transition: all 0.35s ease-in-out;
                    -moz-transition: all 0.35s ease-in-out;
                    transition: all 0.35s ease-in-out;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-info .iheu-data,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-info .iheu-data{
                    display: block;
                    width:100%;
                    float:left;
                    padding: <?php echo $styledata[11]; ?>px;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-info .iheu-data,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-info .iheu-data{
                    padding: <?php echo $styledata[11]; ?>px;
                    display: table-cell;
                    <?php echo $styledata[15]; ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info h3 {
                    font-size: <?php echo $styledata[33]; ?>px;
                    font-weight: <?php echo $styledata[39]; ?>;
                    padding: <?php echo $styledata[87]; ?>px 0; 
                    margin-bottom: <?php echo $styledata[45]; ?>px;
                    margin-top: 0px;
                    line-height: 120%;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[37]); ?>;
                    width:100%;
                    float: left;
                    color: <?php echo $styledata[35]; ?>;
                    <?php
                    if ($styledata[41] == 'yes') {
                        echo ' border-bottom: 1px solid currentColor;';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info p {
                    font-size: <?php echo $styledata[47]; ?>px;
                    font-weight: <?php echo $styledata[53]; ?>;
                    margin-bottom: <?php echo $styledata[55]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    width:100%;
                    float: left;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[51]); ?>;
                    color: <?php echo $styledata[49]; ?>;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button{
                    padding: <?php echo $styledata[73]; ?>px <?php echo $styledata[75]; ?>px;
                    -webkit-border-radius: <?php echo $styledata[71]; ?>px;
                    -moz-border-radius: <?php echo $styledata[71]; ?>px;
                    border-radius: <?php echo $styledata[71]; ?>px;
                    font-weight: <?php echo $styledata[65]; ?>;
                    font-size: <?php echo $styledata[57]; ?>px;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[63]); ?>;
                    background: <?php echo $styledata[61]; ?>;
                    color: <?php echo $styledata[59]; ?>;
                    text-decoration: none;
                    display:-webkit-inline-box;
                    <?php echo $styledata[77]; ?>
                    <?php
                    if ($styledata[77] == 'float: left ;') {
                        echo 'margin-left : ' . $styledata[79] . 'px';
                    }
                    if ($styledata[77] == 'float: right;') {
                        echo 'margin-right : ' . $styledata[81] . 'px';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button:hover{
                    background: <?php echo $styledata[69]; ?>;
                    color: <?php echo $styledata[67]; ?>;
                }
                <?php echo $styledata[83]; ?>
                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-info{
                    visibility: visible;
                    opacity: 1;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-info {
                    left:0;
                    display: table;
                    width: 50%;
                    height:100%;
                    -webkit-transform: translateX(-100%);
                    -moz-transform: translateX(-100%);
                    -ms-transform: translateX(-100%);
                    -o-transform: translateX(-100%);
                    transform: translateX(-100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-touch .iheu-img{
                    -webkit-transform: translateX(50px);
                    -moz-transform: translateX(50px);
                    -ms-transform: translateX(50px);
                    -o-transform: translateX(50px);
                    transform: translateX(50px);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-touch .iheu-info{
                    -webkit-transform: translateX(0);
                    -moz-transform: translateX(0);
                    -ms-transform: translateX(0);
                    -o-transform: translateX(0);
                    transform: translateX(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-info {
                    right:0;
                    display: table;
                    width: 50%;
                    height:100%;
                    -webkit-transform: translateX(100%);
                    -moz-transform: translateX(100%);
                    -ms-transform: translateX(100%);
                    -o-transform: translateX(100%);
                    transform: translateX(100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-touch .iheu-img{
                    -webkit-transform: translateX(-50px);
                    -moz-transform: translateX(-50px);
                    -ms-transform: translateX(-50px);
                    -o-transform: translateX(-50px);
                    transform: translateX(-50px);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-touch .iheu-info{
                    -webkit-transform: translateX(0);
                    -moz-transform: translateX(0);
                    -ms-transform: translateX(0);
                    -o-transform: translateX(0);
                    transform: translateX(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-info {
                    bottom:0;
                    height: auto;
                    width: 100%;
                    min-height: 60px;
                    -webkit-transform: translateY(100%);
                    -moz-transform: translateY(100%);
                    -ms-transform: translateY(100%);
                    -o-transform: translateY(100%);
                    transform: translateY(100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-touch .iheu-img{
                    -webkit-transform: translateY(-50px);
                    -moz-transform: translateY(-50px);
                    -ms-transform: translateY(-50px);
                    -o-transform: translateY(-50px);
                    transform: translateY(-50px);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-touch .iheu-info{
                    -webkit-transform: translateY(0);
                    -moz-transform: translateY(0);
                    -ms-transform: translateY(0);
                    -o-transform: translateY(0);
                    transform: translateY(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-info {
                    -webkit-transform: translateY(-100%);
                    -moz-transform: translateY(-100%);
                    -ms-transform: translateY(-100%);
                    -o-transform: translateY(-100%);
                    transform: translateY(-100%);
                    width: 100%;
                    top: 0;
                    height: auto;
                    min-height: 60px;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-touch .iheu-img{
                    -webkit-transform: translateY(50px);
                    -moz-transform: translateY(50px);
                    -ms-transform: translateY(50px);
                    -o-transform: translateY(50px);
                    transform: translateY(50px);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-touch .iheu-info{
                    -webkit-transform: translateY(0);
                    -moz-transform: translateY(0);
                    -ms-transform: translateY(0);
                    -o-transform: translateY(0);
                    transform: translateY(0);
                }
            </style>
            <?php
            foreach ($listdata as $value) {
                $backgoundimage = '';
                $opennewtab = '';
                $iheuh3 = '';
                $iheup = '';
                $iheubuttontext = '';
                if (!empty($value['hoverimage'])) {
                    $backgoundimage = 'style="background: linear-gradient( ' . $styledata[13] . ', ' . $styledata[13] . '), url(' . $value['hoverimage'] . ');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
                }
                if ($styledata[17] == '_blank') {
                    $opennewtab = 'target="_blank"';
                }
                if ($value['title'] != '') {
                    $iheuh3 = '<h3 class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['title']) . ' </h3>';
                }
                if ($value['files'] != '') {
                    $iheup = '<p class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['files']) . ' </p>';
                }
                if ($value['buttom_text'] != '') {
                    $iheubuttontext = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="' . $styledata[23] . ' iheu-button"> ' . iheu_html_special_charecter($value['buttom_text']) . ' </a>';
                }
                if ($value['link'] == '') {
                    $valuedata = '<div class="iheu-img">
                                                          <img src="' . $value['image'] . '">
                                                    </div>
                                                    <div class="iheu-info" ' . $backgoundimage . '>
                                                        <div class="iheu-data">
                                                            ' . $iheuh3 . '
                                                            ' . $iheup . '
                                                        </div>
                                                    </div>';
                }
                if ($value['link'] != '' && $value['buttom_text'] == '') {
                    $valuedata = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="iheutabhover"> 
                                                        <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                        </div>
                                                        <div class="iheu-info" ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                            </div>
                                                        </div>
                                                     </a>';
                }
                if ($value['link'] != '' && $value['buttom_text'] != '') {
                    $valuedata = '<div class="iheu-img">
                                                         <img src="' . $value['image'] . '">
                                                     </div>
                                                     <div class="iheu-info" ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                                ' . $iheubuttontext . '
                                                            </div>
                                                     </div>';
                }
                echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . '">
                                            <div class="image-ultimate-map-' . $styleid . '">
                                                <div class="image-ultimate-map-absulate">
                                                    <div class="image-ultimate-hover image-ultimate-hover-' . $styleid . ' ' . $styledata[91] . '">
                                                            ' . $valuedata . '
                                                    </div>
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
    <?php
}

function iheu_ultimate_oxi_shortcode_square15($styleid, $styledata, $listdata) {

    wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[37] . '|' . $styledata[51] . '|' . $styledata[63] . '');
    ?>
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
                    -webkit-transform-style: preserve-3d;
                    -moz-transform-style: preserve-3d;
                    transform-style: preserve-3d;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-img {
                    position: absolute;
                    top: 0;
                    bottom: 0;
                    left: 0;
                    right: 0;
                    width: 100%;
                    height: 100%;
                    overflow: hidden;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info {
                    position: absolute;
                    top: 0;
                    bottom: 0;
                    left: 0;
                    right: 0;
                    text-align: center;
                    -webkit-backface-visibility: hidden;
                    backface-visibility: hidden;
                    display: table;
                    overflow: hidden;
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
                    -webkit-perspective: 1700px;
                    -moz-perspective: 1700px;
                    perspective: 1700px;
                    -webkit-perspective-origin: 0 50%;
                    -moz-perspective-origin: 0 50%;
                    perspective-origin: 0 50%;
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
                    -webkit-transition: -webkit-transform 0.4s;
                    -moz-transition: -moz-transform 0.4s;
                    transition: transform 0.4s;
                    overflow:hidden;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>{
                    background: <?php echo $styledata[13]; ?>;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-info {
                    background: <?php echo $styledata[13]; ?>;
                    height: 100%;
                    width: 50%;
                    opacity: 0;
                    -webkit-backface-visibility: hidden;
                    -moz-backface-visibility: hidden;
                    backface-visibility: hidden;
                    -webkit-transform-origin: 0 0;
                    -moz-transform-origin: 0 0;
                    transform-origin: 0 0;
                    -webkit-transform: rotateY(-90deg);
                    -moz-transform: rotateY(-90deg);
                    transform: rotateY(-90deg);
                    -webkit-transition: -webkit-transform 0.4s, opacity 0.1s 0.3s;
                    -moz-transition: -moz-transform 0.4s, opacity 0.1s 0.3s;
                    transition: transform 0.4s, opacity 0.1s 0.3s;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-info {
                    background: <?php echo $styledata[13]; ?>;
                    height: 100%;
                    width: 50%;
                    opacity: 0;
                    left:auto;
                    -webkit-backface-visibility: hidden;
                    -moz-backface-visibility: hidden;
                    backface-visibility: hidden;
                    -webkit-transform-origin: 100% 0;
                    -moz-transform-origin: 100% 0;
                    transform-origin: 100% 0;
                    -webkit-transform: rotateY(90deg);
                    -moz-transform: rotateY(90deg);
                    transform: rotateY(90deg);
                    -webkit-transition: -webkit-transform 0.4s, opacity 0.1s 0.3s;
                    -moz-transition: -moz-transform 0.4s, opacity 0.1s 0.3s;
                    transition: transform 0.4s, opacity 0.1s 0.3s;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-info {
                    background: <?php echo $styledata[13]; ?>;
                    min-height: 50%;
                    width: 100%;
                    opacity: 0;
                    bottom: auto;
                    -webkit-backface-visibility: hidden;
                    -moz-backface-visibility: hidden;
                    backface-visibility: hidden;
                    -webkit-transform-origin: 0 0;
                    -moz-transform-origin: 0 0;
                    transform-origin: 0 0;
                    -webkit-transform: rotateX(90deg);
                    -moz-transform: rotateX(90deg);
                    transform: rotateX(90deg);
                    -webkit-transition: -webkit-transform 0.4s, opacity 0.1s 0.3s;
                    -moz-transition: -moz-transform 0.4s, opacity 0.1s 0.3s;
                    transition: transform 0.4s, opacity 0.1s 0.3s;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-info {
                    background: <?php echo $styledata[13]; ?>;
                    min-height: 50%;
                    width: 100%;
                    opacity: 0;
                    top:auto;
                    bottom: 0;
                    -webkit-backface-visibility: hidden;
                    -moz-backface-visibility: hidden;
                    backface-visibility: hidden;
                    -webkit-transform-origin: 100% 100%;
                    -moz-transform-origin: 100% 100%;
                    transform-origin: 100% 100%;
                    -webkit-transform: rotateX(-90deg);
                    -moz-transform: rotateX(-90deg);
                    transform: rotateX(-90deg);
                    -webkit-transition: -webkit-transform 0.4s, opacity 0.1s 0.3s;
                    -moz-transition: -moz-transform 0.4s, opacity 0.1s 0.3s;
                    transition: transform 0.4s, opacity 0.1s 0.3s;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data{
                    display: table-cell;
                    <?php echo $styledata[15]; ?>
                    padding: <?php echo $styledata[11]; ?>px; 
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info h3 {
                    font-size: <?php echo $styledata[33]; ?>px;
                    font-weight: <?php echo $styledata[39]; ?>;
                    padding-bottom: <?php echo $styledata[43]; ?>px;
                    margin-bottom: <?php echo $styledata[45]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    width: 100%;
                    float: left;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[37]); ?>;
                    display: inline-block;
                    color: <?php echo $styledata[35]; ?>;
                    <?php
                    if ($styledata[41] == 'yes') {
                        echo ' border-bottom: 1px solid currentColor;';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info p {
                    font-size: <?php echo $styledata[47]; ?>px;
                    font-weight: <?php echo $styledata[53]; ?>;
                    margin-bottom: <?php echo $styledata[55]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    width: 100%;
                    float: left;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[51]); ?>;
                    color: <?php echo $styledata[49]; ?>;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button{
                    padding: <?php echo $styledata[73]; ?>px <?php echo $styledata[75]; ?>px;
                    -webkit-border-radius: <?php echo $styledata[71]; ?>px;
                    -moz-border-radius: <?php echo $styledata[71]; ?>px;
                    border-radius: <?php echo $styledata[71]; ?>px;
                    font-weight: <?php echo $styledata[65]; ?>;
                    font-size: <?php echo $styledata[57]; ?>px;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[63]); ?>;
                    background: <?php echo $styledata[61]; ?>;
                    color: <?php echo $styledata[59]; ?>;
                    text-decoration: none;
                    display:-webkit-inline-box;
                    <?php echo $styledata[77]; ?>
                    <?php
                    if ($styledata[77] == 'float: left ;') {
                        echo 'margin-left : ' . $styledata[79] . 'px';
                    }
                    if ($styledata[77] == 'float: right;') {
                        echo 'margin-right : ' . $styledata[81] . 'px';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button:hover{
                    background: <?php echo $styledata[69]; ?>;
                    color: <?php echo $styledata[67]; ?>;
                }
                <?php echo $styledata[83]; ?>

                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-img img,
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-touch .iheu-img img{
                    -webkit-transform: translateX(25%);
                    -moz-transform: translateX(25%);
                    -ms-transform: translateX(25%);
                    transform: translateX(25%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-img img,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-touch .iheu-img img{
                    -webkit-transform: translateX(-25%);
                    -moz-transform: translateX(-25%);
                    -ms-transform: translateX(-25%);
                    transform: translateX(-25%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-img img,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-touch .iheu-img img{
                    -webkit-transform: translateY(25%);
                    -moz-transform: translateY(25%);
                    -ms-transform: translateY(25%);
                    transform: translateY(25%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top:hover .iheu-img img,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-touch .iheu-img img{
                    -webkit-transform: translateY(-25%);
                    -moz-transform: translateY(-25%);
                    -ms-transform: translateY(-25%);
                    transform: translateY(-25%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-touch .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-touch .iheu-info{
                    opacity: 1;
                    -webkit-transform: rotateY(0deg);
                    -moz-transform: rotateY(0deg);
                    transform: rotateY(0deg);
                    -webkit-transition: -webkit-transform 0.4s, opacity ;
                    -moz-transition: -moz-transform 0.4s, opacity;
                    transition: transform 0.4s, opacity;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-touch .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-touch .iheu-info{
                    opacity: 1;
                    -webkit-transform: rotateY(0deg);
                    -moz-transform: rotateY(0deg);
                    transform: rotateY(0deg);
                    -webkit-transition: -webkit-transform 0.4s, opacity ;
                    -moz-transition: -moz-transform 0.4s, opacity;
                    transition: transform 0.4s, opacity;
                }
            </style>
            <?php
            foreach ($listdata as $value) {
                $backgoundimage = '';
                $opennewtab = '';
                $iheuh3 = '';
                $iheup = '';
                $iheubuttontext = '';
                if (!empty($value['hoverimage'])) {
                    $backgoundimage = 'style="background: linear-gradient( ' . $styledata[13] . ', ' . $styledata[13] . '), url(' . $value['hoverimage'] . ');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
                }
                if ($styledata[17] == '_blank') {
                    $opennewtab = 'target="_blank"';
                }
                if ($value['title'] != '') {
                    $iheuh3 = '<h3 class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['title']) . ' </h3>';
                }
                if ($value['files'] != '') {
                    $iheup = '<p class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['files']) . ' </p>';
                }
                if ($value['buttom_text'] != '') {
                    $iheubuttontext = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="' . $styledata[23] . ' iheu-button"> ' . iheu_html_special_charecter($value['buttom_text']) . ' </a>';
                }
                if ($value['link'] == '') {
                    $valuedata = '<div class="iheu-img">
                                                          <img src="' . $value['image'] . '">
                                                    </div>
                                                    <div class="iheu-info" ' . $backgoundimage . '>
                                                        <div class="iheu-data">
                                                            ' . $iheuh3 . '
                                                            ' . $iheup . '
                                                        </div>
                                                    </div>';
                }
                if ($value['link'] != '' && $value['buttom_text'] == '') {
                    $valuedata = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="iheutabhover"> 
                                                        <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                        </div>
                                                        <div class="iheu-info" ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                            </div>
                                                        </div>
                                                     </a>';
                }
                if ($value['link'] != '' && $value['buttom_text'] != '') {
                    $valuedata = '<div class="iheu-img">
                                                         <img src="' . $value['image'] . '">
                                                     </div>
                                                     <div class="iheu-info" ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                                ' . $iheubuttontext . '
                                                            </div>
                                                     </div>';
                }
                echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . '">
                                            <div class="image-ultimate-map-' . $styleid . '">
                                                <div class="image-ultimate-map-absulate">
                                                    <div class="image-ultimate-hover image-ultimate-hover-' . $styleid . ' ' . $styledata[85] . '">
                                                            ' . $valuedata . '
                                                    </div>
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
    <?php
}

function iheu_ultimate_oxi_shortcode_general1($styleid, $styledata, $listdata) {

    wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[37] . '|' . $styledata[51] . '|' . $styledata[63] . '');
    ?>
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
                    <?php echo $styledata[15]; ?>
                    padding: <?php echo $styledata[11]; ?>px; 
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info h3 {
                    font-size: <?php echo $styledata[33]; ?>px;
                    font-weight: <?php echo $styledata[39]; ?>;
                    padding-bottom: <?php echo $styledata[43]; ?>px;
                    margin-bottom: <?php echo $styledata[45]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[37]); ?>;
                    display: inline-block;
                    color: <?php echo $styledata[35]; ?>;
                    <?php
                    if ($styledata[41] == 'yes') {
                        echo ' border-bottom: 1px solid currentColor;';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info p {
                    font-size: <?php echo $styledata[47]; ?>px;
                    font-weight: <?php echo $styledata[53]; ?>;
                    margin-bottom: <?php echo $styledata[55]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    width: 100%;
                    float: left;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[51]); ?>;
                    color: <?php echo $styledata[49]; ?>;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button{
                    padding: <?php echo $styledata[73]; ?>px <?php echo $styledata[75]; ?>px;
                    -webkit-border-radius: <?php echo $styledata[71]; ?>px;
                    -moz-border-radius: <?php echo $styledata[71]; ?>px;
                    border-radius: <?php echo $styledata[71]; ?>px;
                    font-weight: <?php echo $styledata[65]; ?>;
                    font-size: <?php echo $styledata[57]; ?>px;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[63]); ?>;
                    background: <?php echo $styledata[61]; ?>;
                    color: <?php echo $styledata[59]; ?>;
                    text-decoration: none;
                    display:table;
                    <?php echo $styledata[77]; ?>
                    <?php
                    if ($styledata[77] == 'float: left ;') {
                        echo 'margin-left : ' . $styledata[79] . 'px';
                    }
                    if ($styledata[77] == 'float: right;') {
                        echo 'margin-right : ' . $styledata[81] . 'px';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button:hover{
                    background: <?php echo $styledata[69]; ?>;
                    color: <?php echo $styledata[67]; ?>;
                }
                <?php echo $styledata[83]; ?>
                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-info{
                    opacity: 1;
                    -webkit-backface-visibility: visible;
                    backface-visibility: visible;
                }
            </style>
            <?php
            foreach ($listdata as $value) {
                $backgoundimage = '';
                $opennewtab = '';
                $iheuh3 = '';
                $iheup = '';
                $iheubuttontext = '';
                if (!empty($value['hoverimage'])) {
                    $backgoundimage = 'style="background: linear-gradient( ' . $styledata[13] . ', ' . $styledata[13] . '), url(' . $value['hoverimage'] . ');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
                }
                if ($styledata[17] == '_blank') {
                    $opennewtab = 'target="_blank"';
                }
                if (!empty($value['title'])) {
                    $iheuh3 = '<h3 class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['title']) . ' </h3>';
                }
                if (!empty($value['files'])) {
                    $iheup = '<p class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['files']) . ' </p>';
                }
                if (!empty($value['buttom_text'])) {
                    $iheubuttontext = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="' . $styledata[23] . ' iheu-button"> ' . iheu_html_special_charecter($value['buttom_text']) . ' </a>';
                }

                if (empty($value['link'])) {
                    $valuedata = '<div class="iheu-img">
                                                          <img src="' . $value['image'] . '">
                                                    </div>
                                                    <div class="iheu-info" ' . $backgoundimage . '>
                                                        <div class="iheu-data">
                                                            ' . $iheuh3 . '
                                                            ' . $iheup . '
                                                        </div>
                                                    </div>';
                }
                if (!empty($value['link']) && empty($value['buttom_text'])) {
                    $valuedata = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="iheutabhover"> 
                                                        <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                        </div>
                                                        <div class="iheu-info" ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                            </div>
                                                        </div>
                                                     </a>';
                }
                if (!empty($value['link']) && !empty($value['buttom_text'])) {
                    $valuedata = '<div class="iheu-img">
                                                         <img src="' . $value['image'] . '">
                                                     </div>
                                                     <div class="iheu-info" ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                                ' . $iheubuttontext . '
                                                            </div>
                                                     </div>';
                }

                echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . '">
                                            <div class="image-ultimate-map-' . $styleid . '">
                                                <div class="image-ultimate-map-absulate">
                                                    <div class="image-ultimate-hover image-ultimate-hover-' . $styleid . '">
                                                            ' . $valuedata . '
                                                    </div>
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
    <?php
}

function iheu_ultimate_oxi_shortcode_general2($styleid, $styledata, $listdata) {

    wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[37] . '|' . $styledata[51] . '|' . $styledata[63] . '');
    ?>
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
                    opacity: 1;
                    -webkit-transform: scale(1);
                    -moz-transform: scale(1);
                    -ms-transform: scale(1);
                    -o-transform: scale(1);
                    transform: scale(1);
                    -webkit-transition: all 0.35s ease-in-out;
                    -moz-transition: all 0.35s ease-in-out;
                    transition: all 0.35s ease-in-out;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info {
                    background: <?php echo $styledata[13]; ?>;
                    opacity: 0;
                    -webkit-transition: all 0.8s ease-in-out;
                    -moz-transition: all 0.8s ease-in-out;
                    transition: all 0.8s ease-in-out;
                    pointer-events: none;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data{
                    display: table-cell;
                    <?php echo $styledata[15]; ?>
                    padding: <?php echo $styledata[11]; ?>px; 
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info h3 {
                    font-size: <?php echo $styledata[33]; ?>px;
                    font-weight: <?php echo $styledata[39]; ?>;
                    padding-bottom: <?php echo $styledata[43]; ?>px;
                    margin-bottom: <?php echo $styledata[45]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[37]); ?>;
                    display: inline-block;
                    color: <?php echo $styledata[35]; ?>;
                    <?php
                    if ($styledata[41] == 'yes') {
                        echo ' border-bottom: 1px solid currentColor;';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info p {
                    font-size: <?php echo $styledata[47]; ?>px;
                    font-weight: <?php echo $styledata[53]; ?>;
                    margin-bottom: <?php echo $styledata[55]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    width: 100%;
                    float: left;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[51]); ?>;
                    color: <?php echo $styledata[49]; ?>;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button{
                    padding: <?php echo $styledata[73]; ?>px <?php echo $styledata[75]; ?>px;
                    -webkit-border-radius: <?php echo $styledata[71]; ?>px;
                    -moz-border-radius: <?php echo $styledata[71]; ?>px;
                    border-radius: <?php echo $styledata[71]; ?>px;
                    font-weight: <?php echo $styledata[65]; ?>;
                    font-size: <?php echo $styledata[57]; ?>px;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[63]); ?>;
                    background: <?php echo $styledata[61]; ?>;
                    color: <?php echo $styledata[59]; ?>;
                    text-decoration: none;
                    display:table;
                    <?php echo $styledata[77]; ?>
                    <?php
                    if ($styledata[77] == 'float: left ;') {
                        echo 'margin-left : ' . $styledata[79] . 'px';
                    }
                    if ($styledata[77] == 'float: right;') {
                        echo 'margin-right : ' . $styledata[81] . 'px';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button:hover{
                    background: <?php echo $styledata[69]; ?>;
                    color: <?php echo $styledata[67]; ?>;
                }
                <?php echo $styledata[83]; ?>
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-info {
                    -webkit-transform: translateX(-100%);
                    -moz-transform: translateX(-100%);
                    -ms-transform: translateX(-100%);
                    -o-transform: translateX(-100%);
                    transform: translateX(-100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right a:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-img,                
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-touch .iheu-img{
                    -webkit-transform: rotate(-90deg);
                    -moz-transform: rotate(-90deg);
                    -ms-transform: rotate(-90deg);
                    -o-transform: rotate(-90deg);
                    transform: rotate(-90deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right a:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-touch .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-info{
                    opacity: 1;
                    -webkit-transform: translateX(0);
                    -moz-transform: translateX(0);
                    -ms-transform: translateX(0);
                    -o-transform: translateX(0);
                    transform: translateX(0);
                    pointer-events: auto;
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-info {
                    -webkit-transform: translateX(100%);
                    -moz-transform: translateX(100%);
                    -ms-transform: translateX(100%);
                    -o-transform: translateX(100%);
                    transform: translateX(100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left a:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-touch .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-img{
                    -webkit-transform: rotate(90deg);
                    -moz-transform: rotate(90deg);
                    -ms-transform: rotate(90deg);
                    -o-transform: rotate(90deg);
                    transform: rotate(90deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left a:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-touch .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-info{
                    opacity: 1;
                    -webkit-transform: translateX(0);
                    -moz-transform: translateX(0);
                    -ms-transform: translateX(0);
                    -o-transform: translateX(0);
                    transform: translateX(0);
                    pointer-events: auto;
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-info {
                    -webkit-transform: translateY(-100%);
                    -moz-transform: translateY(-100%);
                    -ms-transform: translateY(-100%);
                    -o-transform: translateY(-100%);
                    transform: translateY(-100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom a:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-touch .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-img{
                    -webkit-transform: rotate(-90deg);
                    -moz-transform: rotate(-90deg);
                    -ms-transform: rotate(-90deg);
                    -o-transform: rotate(-90deg);
                    transform: rotate(-90deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom a:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-touch .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-info{
                    opacity: 1;
                    -webkit-transform: translateY(0);
                    -moz-transform: translateY(0);
                    -ms-transform: translateY(0);
                    -o-transform: translateY(0);
                    transform: translateY(0);
                    pointer-events: auto;
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-info {
                    -webkit-transform: translateY(100%);
                    -moz-transform: translateY(100%);
                    -ms-transform: translateY(100%);
                    -o-transform: translateY(100%);
                    transform: translateY(100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top a:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-touch .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top:hover .iheu-img{
                    -webkit-transform: rotate(90deg);
                    -moz-transform: rotate(90deg);
                    -ms-transform: rotate(90deg);
                    -o-transform: rotate(90deg);
                    transform: rotate(90deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top a:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-touch .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top:hover .iheu-info{
                    opacity: 1;
                    -webkit-transform: translateY(0);
                    -moz-transform: translateY(0);
                    -ms-transform: translateY(0);
                    -o-transform: translateY(0);
                    transform: translateY(0);
                    pointer-events: auto;
                }

            </style>

            <?php
            foreach ($listdata as $value) {
                $backgoundimage = '';
                $opennewtab = '';
                $iheuh3 = '';
                $iheup = '';
                $iheubuttontext = '';
                if (!empty($value['hoverimage'])) {
                    $backgoundimage = 'style="background: linear-gradient( ' . $styledata[13] . ', ' . $styledata[13] . '), url(' . $value['hoverimage'] . ');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
                }
                if ($styledata[17] == '_blank') {
                    $opennewtab = 'target="_blank"';
                }
                if (!empty($value['title'])) {
                    $iheuh3 = '<h3 class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['title']) . ' </h3>';
                }
                if (!empty($value['files'])) {
                    $iheup = '<p class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['files']) . ' </p>';
                }
                if (!empty($value['buttom_text'])) {
                    $iheubuttontext = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="' . $styledata[23] . ' iheu-button"> ' . iheu_html_special_charecter($value['buttom_text']) . ' </a>';
                }

                if (empty($value['link'])) {
                    $valuedata = '<div class="iheu-img">
                                                          <img src="' . $value['image'] . '">
                                                    </div>
                                                    <div class="iheu-info" ' . $backgoundimage . '>
                                                        <div class="iheu-data">
                                                            ' . $iheuh3 . '
                                                            ' . $iheup . '
                                                        </div>
                                                    </div>';
                }
                if (!empty($value['link']) && empty($value['buttom_text'])) {
                    $valuedata = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="iheutabhover"> 
                                                        <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                        </div>
                                                        <div class="iheu-info" ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                            </div>
                                                        </div>
                                                     </a>';
                }
                if (!empty($value['link']) && !empty($value['buttom_text'])) {
                    $valuedata = '<div class="iheu-img">
                                                         <img src="' . $value['image'] . '">
                                                     </div>
                                                     <div class="iheu-info" ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                                ' . $iheubuttontext . '
                                                            </div>
                                                     </div>';
                }

                echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . '">
                                            <div class="image-ultimate-map-' . $styleid . '">
                                                <div class="image-ultimate-map-absulate">
                                                    <div class="image-ultimate-hover image-ultimate-hover-' . $styleid . ' ' . $styledata[85] . '">
                                                            ' . $valuedata . '
                                                    </div>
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
    <?php
}

function iheu_ultimate_oxi_shortcode_general3($styleid, $styledata, $listdata) {

    wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[37] . '|' . $styledata[51] . '|' . $styledata[63] . '');
    ?>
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
                    z-index: 11;
                    -webkit-transition: all 0.35s ease-in-out;
                    -moz-transition: all 0.35s ease-in-out;
                    transition: all 0.35s ease-in-out;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info {
                    background: <?php echo $styledata[13]; ?>;
                    opacity: 0;
                    pointer-events: none;
                    -webkit-transition: all 0.35s ease-in-out;
                    -moz-transition: all 0.35s ease-in-out;
                    transition: all 0.35s ease-in-out;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data{
                    display: table-cell;
                    <?php echo $styledata[15]; ?>
                    padding: <?php echo $styledata[11]; ?>px; 
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info h3 {
                    font-size: <?php echo $styledata[33]; ?>px;
                    font-weight: <?php echo $styledata[39]; ?>;
                    padding-bottom: <?php echo $styledata[43]; ?>px;
                    margin-bottom: <?php echo $styledata[45]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[37]); ?>;
                    display: inline-block;
                    color: <?php echo $styledata[35]; ?>;
                    <?php
                    if ($styledata[41] == 'yes') {
                        echo ' border-bottom: 1px solid currentColor;';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info p {
                    font-size: <?php echo $styledata[47]; ?>px;
                    font-weight: <?php echo $styledata[53]; ?>;
                    margin-bottom: <?php echo $styledata[55]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    width: 100%;
                    float: left;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[51]); ?>;
                    color: <?php echo $styledata[49]; ?>;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button{
                    padding: <?php echo $styledata[73]; ?>px <?php echo $styledata[75]; ?>px;
                    -webkit-border-radius: <?php echo $styledata[71]; ?>px;
                    -moz-border-radius: <?php echo $styledata[71]; ?>px;
                    border-radius: <?php echo $styledata[71]; ?>px;
                    font-weight: <?php echo $styledata[65]; ?>;
                    font-size: <?php echo $styledata[57]; ?>px;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[63]); ?>;
                    background: <?php echo $styledata[61]; ?>;
                    color: <?php echo $styledata[59]; ?>;
                    text-decoration: none;
                    display:table;
                    <?php echo $styledata[77]; ?>
                    <?php
                    if ($styledata[77] == 'float: left ;') {
                        echo 'margin-left : ' . $styledata[79] . 'px';
                    }
                    if ($styledata[77] == 'float: right;') {
                        echo 'margin-right : ' . $styledata[81] . 'px';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button:hover{
                    background: <?php echo $styledata[69]; ?>;
                    color: <?php echo $styledata[67]; ?>;
                }
                <?php echo $styledata[83]; ?>


                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-img {
                    -webkit-transform: scale(1) translateX(0);
                    -moz-transform: scale(1) translateX(0);
                    -ms-transform: scale(1) translateX(0);
                    -o-transform: scale(1) translateX(0);
                    transform: scale(1) translateX(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-info {
                    -webkit-transform: translateX(-100%);
                    -moz-transform: translateX(-100%);
                    -ms-transform: translateX(-100%);
                    -o-transform: translateX(-100%);
                    transform: translateX(-100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right a:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-touch .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-img{
                    -webkit-transform: scale(0.5) translateX(100%);
                    -moz-transform: scale(0.5) translateX(100%);
                    -ms-transform: scale(0.5) translateX(100%);
                    -o-transform: scale(0.5) translateX(100%);
                    transform: scale(0.5) translateX(100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right a:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-touch .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-info{
                    opacity: 1;
                    -webkit-transform: translateX(0);
                    -moz-transform: translateX(0);
                    -ms-transform: translateX(0);
                    -o-transform: translateX(0);
                    transform: translateX(0);
                    pointer-events: auto;
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-img {
                    -webkit-transform: scale(1) translateX(0);
                    -moz-transform: scale(1) translateX(0);
                    -ms-transform: scale(1) translateX(0);
                    -o-transform: scale(1) translateX(0);
                    transform: scale(1) translateX(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-info {
                    -webkit-transform: translateX(100%);
                    -moz-transform: translateX(100%);
                    -ms-transform: translateX(100%);
                    -o-transform: translateX(100%);
                    transform: translateX(100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left a:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-touch .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-img{
                    -webkit-transform: scale(0.5) translateX(-100%);
                    -moz-transform: scale(0.5) translateX(-100%);
                    -ms-transform: scale(0.5) translateX(-100%);
                    -o-transform: scale(0.5) translateX(-100%);
                    transform: scale(0.5) translateX(-100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left a:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-touch .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-info{
                    opacity: 1;
                    -webkit-transform: translateX(0);
                    -moz-transform: translateX(0);
                    -ms-transform: translateX(0);
                    -o-transform: translateX(0);
                    transform: translateX(0);
                    pointer-events: auto;
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-img {
                    -webkit-transform: scale(1) translateY(0);
                    -moz-transform: scale(1) translateY(0);
                    -ms-transform: scale(1) translateY(0);
                    -o-transform: scale(1) translateY(0);
                    transform: scale(1) translateY(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-info {
                    -webkit-transform: translateY(-100%);
                    -moz-transform: translateY(-100%);
                    -ms-transform: translateY(-100%);
                    -o-transform: translateY(-100%);
                    transform: translateY(-100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom a:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-touch .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-img{
                    -webkit-transform: scale(0.5) translateY(100%);
                    -moz-transform: scale(0.5) translateY(100%);
                    -ms-transform: scale(0.5) translateY(100%);
                    -o-transform: scale(0.5) translateY(100%);
                    transform: scale(0.5) translateY(100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom a:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-touch .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-info{
                    opacity: 1;
                    -webkit-transform: translateY(0);
                    -moz-transform: translateY(0);
                    -ms-transform: translateY(0);
                    -o-transform: translateY(0);
                    transform: translateY(0);
                    pointer-events: auto;
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-img {
                    -webkit-transform: scale(1) translateY(0);
                    -moz-transform: scale(1) translateY(0);
                    -ms-transform: scale(1) translateY(0);
                    -o-transform: scale(1) translateY(0);
                    transform: scale(1) translateY(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-info {
                    -webkit-transform: translateY(100%);
                    -moz-transform: translateY(100%);
                    -ms-transform: translateY(100%);
                    -o-transform: translateY(100%);
                    transform: translateY(100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top a:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-touch .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top:hover .iheu-img{
                    -webkit-transform: scale(0.5) translateY(-100%);
                    -moz-transform: scale(0.5) translateY(-100%);
                    -ms-transform: scale(0.5) translateY(-100%);
                    -o-transform: scale(0.5) translateY(-100%);
                    transform: scale(0.5) translateY(-100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top a:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top  .iheu-touch .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top:hover .iheu-info{
                    opacity: 1;
                    -webkit-transform: translateY(0);
                    -moz-transform: translateY(0);
                    -ms-transform: translateY(0);
                    -o-transform: translateY(0);
                    transform: translateY(0);
                    pointer-events: auto;
                }
            </style>

            <?php
            foreach ($listdata as $value) {
                $backgoundimage = '';
                $opennewtab = '';
                $iheuh3 = '';
                $iheup = '';
                $iheubuttontext = '';
                if (!empty($value['hoverimage'])) {
                    $backgoundimage = 'style="background: linear-gradient( ' . $styledata[13] . ', ' . $styledata[13] . '), url(' . $value['hoverimage'] . ');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
                }
                if ($styledata[17] == '_blank') {
                    $opennewtab = 'target="_blank"';
                }
                if (!empty($value['title'])) {
                    $iheuh3 = '<h3 class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['title']) . ' </h3>';
                }
                if (!empty($value['files'])) {
                    $iheup = '<p class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['files']) . ' </p>';
                }
                if (!empty($value['buttom_text'])) {
                    $iheubuttontext = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="' . $styledata[23] . ' iheu-button"> ' . iheu_html_special_charecter($value['buttom_text']) . ' </a>';
                }

                if (empty($value['link'])) {
                    $valuedata = '<div class="iheu-img">
                                                          <img src="' . $value['image'] . '">
                                                    </div>
                                                    <div class="iheu-info"  ' . $backgoundimage . '>
                                                        <div class="iheu-data">
                                                            ' . $iheuh3 . '
                                                            ' . $iheup . '
                                                        </div>
                                                    </div>';
                }
                if (!empty($value['link']) && empty($value['buttom_text'])) {
                    $valuedata = '<a ' . $opennewtab . '  href="' . $value['link'] . '" class="iheutabhover"> 
                                                        <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                        </div>
                                                         <div class="iheu-info"  ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                            </div>
                                                        </div>
                                                     </a>';
                }
                if (!empty($value['link']) && !empty($value['buttom_text'])) {
                    $valuedata = '<div class="iheu-img">
                                                         <img src="' . $value['image'] . '">
                                                     </div>
                                                      <div class="iheu-info"  ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                                ' . $iheubuttontext . '
                                                            </div>
                                                     </div>';
                }

                echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . '">
                                            <div class="image-ultimate-map-' . $styleid . '">
                                                <div class="image-ultimate-map-absulate">
                                                    <div class="image-ultimate-hover image-ultimate-hover-' . $styleid . ' ' . $styledata[85] . '">
                                                            ' . $valuedata . '
                                                    </div>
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
    <?php
}

function iheu_ultimate_oxi_shortcode_general4($styleid, $styledata, $listdata) {

    wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[37] . '|' . $styledata[51] . '|' . $styledata[63] . '');
    ?>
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
                    opacity: 1;
                    -webkit-transition: all 0.4s ease-in-out;
                    -moz-transition: all 0.4s ease-in-out;
                    transition: all 0.4s ease-in-out;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info {
                    background: <?php echo $styledata[13]; ?>;
                    opacity: 0;
                    visibility: hidden;
                    pointer-events: none;
                    -webkit-transition: all 0.35s ease;
                    -moz-transition: all 0.35s ease;
                    transition: all 0.35s ease;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data{
                    display: table-cell;
                    <?php echo $styledata[15]; ?>
                    padding: <?php echo $styledata[11]; ?>px; 
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info h3 {
                    font-size: <?php echo $styledata[33]; ?>px;
                    font-weight: <?php echo $styledata[39]; ?>;
                    padding-bottom: <?php echo $styledata[43]; ?>px;
                    margin-bottom: <?php echo $styledata[45]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[37]); ?>;
                    display: inline-block;
                    color: <?php echo $styledata[35]; ?>;
                    <?php
                    if ($styledata[41] == 'yes') {
                        echo ' border-bottom: 1px solid currentColor;';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info p {
                    font-size: <?php echo $styledata[47]; ?>px;
                    font-weight: <?php echo $styledata[53]; ?>;
                    margin-bottom: <?php echo $styledata[55]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    width: 100%;
                    float: left;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[51]); ?>;
                    color: <?php echo $styledata[49]; ?>;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button{
                    padding: <?php echo $styledata[73]; ?>px <?php echo $styledata[75]; ?>px;
                    -webkit-border-radius: <?php echo $styledata[71]; ?>px;
                    -moz-border-radius: <?php echo $styledata[71]; ?>px;
                    border-radius: <?php echo $styledata[71]; ?>px;
                    font-weight: <?php echo $styledata[65]; ?>;
                    font-size: <?php echo $styledata[57]; ?>px;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[63]); ?>;
                    background: <?php echo $styledata[61]; ?>;
                    color: <?php echo $styledata[59]; ?>;
                    text-decoration: none;
                    display:table;
                    <?php echo $styledata[77]; ?>
                    <?php
                    if ($styledata[77] == 'float: left ;') {
                        echo 'margin-left : ' . $styledata[79] . 'px';
                    }
                    if ($styledata[77] == 'float: right;') {
                        echo 'margin-right : ' . $styledata[81] . 'px';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button:hover{
                    background: <?php echo $styledata[69]; ?>;
                    color: <?php echo $styledata[67]; ?>;
                }
                <?php echo $styledata[83]; ?>


                .image-ultimate-hover-<?php echo $styleid; ?> a:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-img{
                    opacity: 0;
                    pointer-events: none;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-info{
                    visibility: visible;
                    opacity: 1;
                    pointer-events: auto;
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-img {
                    -webkit-transform: translateX(0);
                    -moz-transform: translateX(0);
                    -ms-transform: translateX(0);
                    -o-transform: translateX(0);
                    transform: translateX(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-info {
                    -webkit-transform: translateX(-100%);
                    -moz-transform: translateX(-100%);
                    -ms-transform: translateX(-100%);
                    -o-transform: translateX(-100%);
                    transform: translateX(-100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right a:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-touch .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-img{
                    -webkit-transform: translateX(100%);
                    -moz-transform: translateX(100%);
                    -ms-transform: translateX(100%);
                    -o-transform: translateX(100%);
                    transform: translateX(100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right a:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-touch .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-info{
                    -webkit-transform: translateX(0);
                    -moz-transform: translateX(0);
                    -ms-transform: translateX(0);
                    -o-transform: translateX(0);
                    transform: translateX(0);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-img {
                    -webkit-transform: translateX(0);
                    -moz-transform: translateX(0);
                    -ms-transform: translateX(0);
                    -o-transform: translateX(0);
                    transform: translateX(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-info {
                    -webkit-transform: translateX(100%);
                    -moz-transform: translateX(100%);
                    -ms-transform: translateX(100%);
                    -o-transform: translateX(100%);
                    transform: translateX(100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left a:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-touch .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-img{
                    -webkit-transform: translateX(-100%);
                    -moz-transform: translateX(-100%);
                    -ms-transform: translateX(-100%);
                    -o-transform: translateX(-100%);
                    transform: translateX(-100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left a:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-touch .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-info{
                    -webkit-transform: translateX(0);
                    -moz-transform: translateX(0);
                    -ms-transform: translateX(0);
                    -o-transform: translateX(0);
                    transform: translateX(0);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-img {
                    -webkit-transform: translateY(0);
                    -moz-transform: translateY(0);
                    -ms-transform: translateY(0);
                    -o-transform: translateY(0);
                    transform: translateY(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-info {
                    -webkit-transform: translateY(100%);
                    -moz-transform: translateY(100%);
                    -ms-transform: translateY(100%);
                    -o-transform: translateY(100%);
                    transform: translateY(100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom a:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-touch .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-img{
                    -webkit-transform: translateY(-100%);
                    -moz-transform: translateY(-100%);
                    -ms-transform: translateY(-100%);
                    -o-transform: translateY(-100%);
                    transform: translateY(-100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom a:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-touch .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-info{
                    -webkit-transform: translateY(0);
                    -moz-transform: translateY(0);
                    -ms-transform: translateY(0);
                    -o-transform: translateY(0);
                    transform: translateY(0);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-img {
                    -webkit-transform: translateY(0);
                    -moz-transform: translateY(0);
                    -ms-transform: translateY(0);
                    -o-transform: translateY(0);
                    transform: translateY(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-info {
                    -webkit-transform: translateY(-100%);
                    -moz-transform: translateY(-100%);
                    -ms-transform: translateY(-100%);
                    -o-transform: translateY(-100%);
                    transform: translateY(-100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top a:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-touch .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top:hover .iheu-img{
                    -webkit-transform: translateY(100%);
                    -moz-transform: translateY(100%);
                    -ms-transform: translateY(100%);
                    -o-transform: translateY(100%);
                    transform: translateY(100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top a:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-touch .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top:hover .iheu-info{
                    -webkit-transform: translateY(0);
                    -moz-transform: translateY(0);
                    -ms-transform: translateY(0);
                    -o-transform: translateY(0);
                    transform: translateY(0);
                }
            </style>

            <?php
            foreach ($listdata as $value) {
                $backgoundimage = '';
                $opennewtab = '';
                $iheuh3 = '';
                $iheup = '';
                $iheubuttontext = '';
                if (!empty($value['hoverimage'])) {
                    $backgoundimage = 'style="background: linear-gradient( ' . $styledata[13] . ', ' . $styledata[13] . '), url(' . $value['hoverimage'] . ');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
                }
                if ($styledata[17] == '_blank') {
                    $opennewtab = 'target="_blank"';
                }
                if (!empty($value['title'])) {
                    $iheuh3 = '<h3 class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['title']) . ' </h3>';
                }
                if (!empty($value['files'])) {
                    $iheup = '<p class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['files']) . ' </p>';
                }
                if (!empty($value['buttom_text'])) {
                    $iheubuttontext = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="' . $styledata[23] . ' iheu-button"> ' . iheu_html_special_charecter($value['buttom_text']) . ' </a>';
                }

                if (empty($value['link'])) {
                    $valuedata = '<div class="iheu-img">
                                                          <img src="' . $value['image'] . '">
                                                    </div>
                                                     <div class="iheu-info"  ' . $backgoundimage . '>
                                                        <div class="iheu-data">
                                                            ' . $iheuh3 . '
                                                            ' . $iheup . '
                                                        </div>
                                                    </div>';
                }
                if (!empty($value['link']) && empty($value['buttom_text'])) {
                    $valuedata = '<a ' . $opennewtab . '  href="' . $value['link'] . '" class="iheutabhover"> 
                                                        <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                        </div>
                                                         <div class="iheu-info"  ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                            </div>
                                                        </div>
                                                     </a>';
                }
                if (!empty($value['link']) && !empty($value['buttom_text'])) {
                    $valuedata = '<div class="iheu-img">
                                                         <img src="' . $value['image'] . '">
                                                     </div>
                                                      <div class="iheu-info"  ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                                ' . $iheubuttontext . '
                                                            </div>
                                                     </div>';
                }

                echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . '">
                                            <div class="image-ultimate-map-' . $styleid . '">
                                                <div class="image-ultimate-map-absulate">
                                                    <div class="image-ultimate-hover image-ultimate-hover-' . $styleid . ' ' . $styledata[85] . '">
                                                            ' . $valuedata . '
                                                    </div>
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
    <?php
}

function iheu_ultimate_oxi_shortcode_general5($styleid, $styledata, $listdata) {

    wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[37] . '|' . $styledata[51] . '|' . $styledata[63] . '');
    ?>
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
                    -webkit-perspective: 900px;
                    -moz-perspective: 900px;
                    perspective: 900px;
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
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info-2{
                    -webkit-transition: all 0.35s ease-in-out;
                    -moz-transition: all 0.35s ease-in-out;
                    transition: all 0.35s ease-in-out;
                    -webkit-transform-style: preserve-3d;
                    -moz-transform-style: preserve-3d;
                    -ms-transform-style: preserve-3d;
                    -o-transform-style: preserve-3d;
                    transform-style: preserve-3d;
                    position: absolute;
                    width:100%;
                    height:100%;
                    top: 0;
                    left: 0;                    
                    z-index:1;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-info {
                    background: <?php echo $styledata[13]; ?>;
                    visibility: hidden;
                    -webkit-transform: rotate3d(0, 1, 0, 180deg);
                    -moz-transform: rotate3d(0, 1, 0, 180deg);
                    -ms-transform: rotate3d(0, 1, 0, 180deg);
                    -o-transform: rotate3d(0, 1, 0, 180deg);
                    transform: rotate3d(0, 1, 0, 180deg);
                    -webkit-backface-visibility: hidden;
                    backface-visibility: hidden;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-info {
                    background: <?php echo $styledata[13]; ?>;
                    visibility: hidden;
                    -webkit-transform: rotate3d(0, 1, 0, -180deg);
                    -moz-transform: rotate3d(0, 1, 0, -180deg);
                    -ms-transform: rotate3d(0, 1, 0, -180deg);
                    -o-transform: rotate3d(0, 1, 0, -180deg);
                    transform: rotate3d(0, 1, 0, -180deg);
                    -webkit-backface-visibility: hidden;
                    backface-visibility: hidden;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-info {
                    background: <?php echo $styledata[13]; ?>;
                    visibility: hidden;
                    -webkit-transform: rotateX(-180deg);
                    -moz-transform: rotateX(-180deg);
                    -ms-transform:  rotateX(-180deg);
                    -o-transform:  rotateX(-180deg);
                    transform:  rotateX(-180deg);
                    -webkit-backface-visibility: hidden;
                    backface-visibility: hidden;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-info {
                    background: <?php echo $styledata[13]; ?>;
                    visibility: hidden;
                    -webkit-transform: rotateX(180deg);
                    -moz-transform: rotateX(180deg);
                    -ms-transform:  rotateX(180deg);
                    -o-transform:  rotateX(180deg);
                    transform:  rotateX(180deg);
                    -webkit-backface-visibility: hidden;
                    backface-visibility: hidden;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data{
                    display: table-cell;
                    <?php echo $styledata[15]; ?>
                    padding: <?php echo $styledata[11]; ?>px; 
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info h3 {
                    font-size: <?php echo $styledata[33]; ?>px;
                    font-weight: <?php echo $styledata[39]; ?>;
                    padding-bottom: <?php echo $styledata[43]; ?>px;
                    margin-bottom: <?php echo $styledata[45]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[37]); ?>;
                    display: inline-block;
                    color: <?php echo $styledata[35]; ?>;
                    <?php
                    if ($styledata[41] == 'yes') {
                        echo ' border-bottom: 1px solid currentColor;';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info p {
                    font-size: <?php echo $styledata[47]; ?>px;
                    font-weight: <?php echo $styledata[53]; ?>;
                    margin-bottom: <?php echo $styledata[55]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    float:left;
                    width:100%;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[51]); ?>;
                    color: <?php echo $styledata[49]; ?>;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button{
                    padding: <?php echo $styledata[73]; ?>px <?php echo $styledata[75]; ?>px;
                    -webkit-border-radius: <?php echo $styledata[71]; ?>px;
                    -moz-border-radius: <?php echo $styledata[71]; ?>px;
                    border-radius: <?php echo $styledata[71]; ?>px;
                    font-weight: <?php echo $styledata[65]; ?>;
                    font-size: <?php echo $styledata[57]; ?>px;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[63]); ?>;
                    background: <?php echo $styledata[61]; ?>;
                    color: <?php echo $styledata[59]; ?>;
                    text-decoration: none;
                    display:table;
                    <?php echo $styledata[77]; ?>
                    <?php
                    if ($styledata[77] == 'float: left ;') {
                        echo 'margin-left : ' . $styledata[79] . 'px';
                    }
                    if ($styledata[77] == 'float: right;') {
                        echo 'margin-right : ' . $styledata[81] . 'px';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button:hover{
                    background: <?php echo $styledata[69]; ?>;
                    color: <?php echo $styledata[67]; ?>;
                }
                <?php echo $styledata[83]; ?>

                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-info-2,
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-touch .iheu-info-2{
                    -webkit-transform: rotate3d(0, 1, 0, 180deg);
                    -moz-transform: rotate3d(0, 1, 0, 180deg);
                    -ms-transform: rotate3d(0, 1, 0, 180deg);
                    -o-transform: rotate3d(0, 1, 0, 180deg);
                    transform: rotate3d(0, 1, 0, 180deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-info-2,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-touch .iheu-info-2{
                    -webkit-transform: rotate3d(0, 1, 0, -180deg);
                    -moz-transform: rotate3d(0, 1, 0, -180deg);
                    -ms-transform: rotate3d(0, 1, 0, -180deg);
                    -o-transform: rotate3d(0, 1, 0, -180deg);
                    transform: rotate3d(0, 1, 0, -180deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-touch .iheu-info{
                    -webkit-transform: rotateX(0deg);
                    -moz-transform: rotateX(0deg);
                    -ms-transform: rotateX(0deg);
                    -o-transform: rotateX(0deg);
                    transform: rotateX(0deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-touch .iheu-info{
                    -webkit-transform: rotateX(0deg);
                    -moz-transform: rotateX(0deg);
                    -ms-transform: rotateX(0deg);
                    -o-transform: rotateX(0deg);
                    transform: rotateX(0deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-info {
                    visibility: visible;
                }
            </style>

            <?php
            foreach ($listdata as $value) {
                $backgoundimage = '';
                $opennewtab = '';
                $iheuh3 = '';
                $iheup = '';
                $iheubuttontext = '';
                if (!empty($value['hoverimage'])) {
                    $backgoundimage = 'style="background: linear-gradient( ' . $styledata[13] . ', ' . $styledata[13] . '), url(' . $value['hoverimage'] . ');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
                }
                if ($styledata[17] == '_blank') {
                    $opennewtab = 'target="_blank"';
                }
                if (!empty($value['title'])) {
                    $iheuh3 = '<h3 class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['title']) . ' </h3>';
                }
                if (!empty($value['files'])) {
                    $iheup = '<p class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['files']) . ' </p>';
                }
                if (!empty($value['buttom_text'])) {
                    $iheubuttontext = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="' . $styledata[23] . ' iheu-button"> ' . iheu_html_special_charecter($value['buttom_text']) . ' </a>';
                }

                if (empty($value['link'])) {
                    $valuedata = '<div class="iheu-img">
                                                          <img src="' . $value['image'] . '">
                                                    </div>
                                                    <div class="iheu-info-2">
                                                         <div class="iheu-info"  ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                            </div>
                                                        </div>
                                                    </div>';
                }
                if (!empty($value['link']) && empty($value['buttom_text'])) {
                    $valuedata = '<a ' . $opennewtab . '  href="' . $value['link'] . '" class="iheutabhover"> 
                                                        <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                        </div>
                                                        <div class="iheu-info-2">
                                                                 <div class="iheu-info"  ' . $backgoundimage . '>
                                                                    <div class="iheu-data">
                                                                        ' . $iheuh3 . '
                                                                        ' . $iheup . '
                                                                    </div>
                                                                </div>
                                                        </div>     
                                                     </a>';
                }
                if (!empty($value['link']) && !empty($value['buttom_text'])) {
                    $valuedata = '<div class="iheu-img">
                                                         <img src="' . $value['image'] . '">
                                                     </div>
                                                     <div class="iheu-info-2">
                                                             <div class="iheu-info"  ' . $backgoundimage . '>
                                                                   <div class="iheu-data">
                                                                       ' . $iheuh3 . '
                                                                       ' . $iheup . '
                                                                       ' . $iheubuttontext . '
                                                                   </div>
                                                            </div>
                                                      </div>';
                }

                echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . '">
                                            <div class="image-ultimate-map-' . $styleid . '">
                                                <div class="image-ultimate-map-absulate">
                                                    <div class="image-ultimate-hover image-ultimate-hover-' . $styleid . ' ' . $styledata[85] . '">
                                                            ' . $valuedata . '
                                                    </div>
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
    <?php
}

function iheu_ultimate_oxi_shortcode_general6($styleid, $styledata, $listdata) {

    wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[37] . '|' . $styledata[51] . '|' . $styledata[63] . '');
    ?>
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
                .image-ultimate-hover{
                    position: relative;
                    width: 100%;
                    height: 100%;
                    -webkit-transition: all 0.35s ease-in-out;
                    -moz-transition: all 0.35s ease-in-out;
                    transition: all 0.35s ease-in-out;
                }
                .image-ultimate-hover .iheu-img {
                    position: absolute;
                    top: 0;
                    bottom: 0;
                    left: 0;
                    right: 0;
                    width: 100%;
                    height: 100%;
                }
                .image-ultimate-hover .iheu-info {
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
                    opacity: 1;
                    -webkit-transform: scale(1);
                    -moz-transform: scale(1);
                    -ms-transform: scale(1);
                    -o-transform: scale(1);
                    transform: scale(1);
                    -webkit-transition: all 0.35s ease-in-out;
                    -moz-transition: all 0.35s ease-in-out;
                    transition: all 0.35s ease-in-out;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info {
                    background: <?php echo $styledata[13]; ?>;
                    opacity: 0;
                    pointer-events: none;
                    -webkit-transition: all 0.35s ease-in-out;
                    -moz-transition: all 0.35s ease-in-out;
                    transition: all 0.35s ease-in-out;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data{
                    display: table-cell;
                    <?php echo $styledata[15]; ?>
                    padding: <?php echo $styledata[11]; ?>px; 
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info h3 {
                    font-size: <?php echo $styledata[33]; ?>px;
                    font-weight: <?php echo $styledata[39]; ?>;
                    padding-bottom: <?php echo $styledata[43]; ?>px;
                    margin-bottom: <?php echo $styledata[45]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[37]); ?>;
                    display: inline-block;
                    color: <?php echo $styledata[35]; ?>;
                    <?php
                    if ($styledata[41] == 'yes') {
                        echo ' border-bottom: 1px solid currentColor;';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info p {
                    font-size: <?php echo $styledata[47]; ?>px;
                    font-weight: <?php echo $styledata[53]; ?>;
                    margin-bottom: <?php echo $styledata[55]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    width: 100%;
                    float: left;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[51]); ?>;
                    color: <?php echo $styledata[49]; ?>;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button{
                    padding: <?php echo $styledata[73]; ?>px <?php echo $styledata[75]; ?>px;
                    -webkit-border-radius: <?php echo $styledata[71]; ?>px;
                    -moz-border-radius: <?php echo $styledata[71]; ?>px;
                    border-radius: <?php echo $styledata[71]; ?>px;
                    font-weight: <?php echo $styledata[65]; ?>;
                    font-size: <?php echo $styledata[57]; ?>px;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[63]); ?>;
                    background: <?php echo $styledata[61]; ?>;
                    color: <?php echo $styledata[59]; ?>;
                    text-decoration: none;
                    display:table;
                    <?php echo $styledata[77]; ?>
                    <?php
                    if ($styledata[77] == 'float: left ;') {
                        echo 'margin-left : ' . $styledata[79] . 'px';
                    }
                    if ($styledata[77] == 'float: right;') {
                        echo 'margin-right : ' . $styledata[81] . 'px';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button:hover{
                    background: <?php echo $styledata[69]; ?>;
                    color: <?php echo $styledata[67]; ?>;
                }
                <?php echo $styledata[83]; ?>
                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-info{
                    pointer-events: auto;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.scale_up .iheu-info {
                    -webkit-transform: scale(0.5);
                    -moz-transform: scale(0.5);
                    -ms-transform: scale(0.5);
                    -o-transform: scale(0.5);
                    transform: scale(0.5);

                }
                .image-ultimate-hover-<?php echo $styleid; ?>.scale_up:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.scale_up .iheu-touch .iheu-img{
                    opacity: 0;
                    -webkit-transform: scale(1.5);
                    -moz-transform: scale(1.5);
                    -ms-transform: scale(1.5);
                    -o-transform: scale(1.5);
                    transform: scale(1.5);
                    ponter-events:none;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.scale_up:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.scale_up .iheu-touch .iheu-info{
                    opacity: 1;
                    -webkit-transform: scale(1);
                    -moz-transform: scale(1);
                    -ms-transform: scale(1);
                    -o-transform: scale(1);
                    transform: scale(1);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.scale_down .iheu-info {
                    -webkit-transform: scale(1.5);
                    -moz-transform: scale(1.5);
                    -ms-transform: scale(1.5);
                    -o-transform: scale(1.5);
                    transform: scale(1.5);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.scale_down:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.scale_down .iheu-touch .iheu-img{
                    opacity: 0;
                    -webkit-transform: scale(0.5);
                    -moz-transform: scale(0.5);
                    -ms-transform: scale(0.5);
                    -o-transform: scale(0.5);
                    transform: scale(0.5);                                        
                    ponter-events:none;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.scale_down:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.scale_down .iheu-touch .iheu-info{
                    opacity: 1;
                    -webkit-transform: scale(1);
                    -moz-transform: scale(1);
                    -ms-transform: scale(1);
                    -o-transform: scale(1);
                    transform: scale(1);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.scale_down_up .iheu-info {
                    -webkit-transform: scale(0.5);
                    -moz-transform: scale(0.5);
                    -ms-transform: scale(0.5);
                    -o-transform: scale(0.5);
                    transform: scale(0.5);
                    -webkit-transition: all 0.35s ease-in-out 0.2s;
                    -moz-transition: all 0.35s ease-in-out 0.2s;
                    transition: all 0.35s ease-in-out 0.2s;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.scale_down_up:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.scale_down_up .iheu-touch .iheu-img{
                    opacity: 0;
                    -webkit-transform: scale(0.5);
                    -moz-transform: scale(0.5);
                    -ms-transform: scale(0.5);
                    -o-transform: scale(0.5);
                    transform: scale(0.5);                                        
                    ponter-events:none;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.scale_down_up:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.scale_down_up .iheu-touch .iheu-info{
                    opacity: 1;
                    -webkit-transform: scale(1);
                    -moz-transform: scale(1);
                    -ms-transform: scale(1);
                    -o-transform: scale(1);
                    transform: scale(1);
                }

            </style>

            <?php
            foreach ($listdata as $value) {
                $backgoundimage = '';
                $opennewtab = '';
                $iheuh3 = '';
                $iheup = '';
                $iheubuttontext = '';
                if (!empty($value['hoverimage'])) {
                    $backgoundimage = 'style="background: linear-gradient( ' . $styledata[13] . ', ' . $styledata[13] . '), url(' . $value['hoverimage'] . ');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
                }
                if ($styledata[17] == '_blank') {
                    $opennewtab = 'target="_blank"';
                }
                if (!empty($value['title'])) {
                    $iheuh3 = '<h3 class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['title']) . ' </h3>';
                }
                if (!empty($value['files'])) {
                    $iheup = '<p class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['files']) . ' </p>';
                }
                if (!empty($value['buttom_text'])) {
                    $iheubuttontext = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="' . $styledata[23] . ' iheu-button"> ' . iheu_html_special_charecter($value['buttom_text']) . ' </a>';
                }

                if (empty($value['link'])) {
                    $valuedata = '<div class="iheu-img">
                                                          <img src="' . $value['image'] . '">
                                                    </div>
                                                     <div class="iheu-info"  ' . $backgoundimage . '>
                                                        <div class="iheu-data">
                                                            ' . $iheuh3 . '
                                                            ' . $iheup . '
                                                        </div>
                                                    </div>';
                }
                if (!empty($value['link']) && empty($value['buttom_text'])) {
                    $valuedata = '<a ' . $opennewtab . '  href="' . $value['link'] . '" class="iheutabhover"> 
                                                        <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                        </div>
                                                         <div class="iheu-info"  ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                            </div>
                                                        </div>
                                                     </a>';
                }
                if (!empty($value['link']) && !empty($value['buttom_text'])) {
                    $valuedata = '<div class="iheu-img">
                                                         <img src="' . $value['image'] . '">
                                                     </div>
                                                      <div class="iheu-info"  ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                                ' . $iheubuttontext . '
                                                            </div>
                                                     </div>';
                }

                echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . '">
                                            <div class="image-ultimate-map-' . $styleid . '">
                                                <div class="image-ultimate-map-absulate">
                                                    <div class="image-ultimate-hover image-ultimate-hover-' . $styleid . ' ' . $styledata[85] . '">
                                                            ' . $valuedata . '
                                                    </div>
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
    <?php
}

function iheu_ultimate_oxi_shortcode_general7($styleid, $styledata, $listdata) {

    wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[37] . '|' . $styledata[51] . '|' . $styledata[63] . '');
    ?>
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
                    opacity: 1;
                    -webkit-transform: scale(1);
                    -moz-transform: scale(1);
                    -ms-transform: scale(1);
                    -o-transform: scale(1);
                    transform: scale(1);
                    -webkit-transition: all 0.35s ease-out;
                    -moz-transition: all 0.35s ease-out;
                    transition: all 0.35s ease-out;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info {
                    background: <?php echo $styledata[13]; ?>;
                    opacity: 0;
                    visibility: hidden;
                    pointer-events: none;
                    -webkit-transition: all 0.35s ease 0.2s;
                    -moz-transition: all 0.35s ease 0.2s;
                    transition: all 0.35s ease 0.2s;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data{
                    display: table-cell;
                    <?php echo $styledata[15]; ?>
                    padding: <?php echo $styledata[11]; ?>px; 
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info h3 {
                    font-size: <?php echo $styledata[33]; ?>px;
                    font-weight: <?php echo $styledata[39]; ?>;
                    padding-bottom: <?php echo $styledata[43]; ?>px;
                    margin-bottom: <?php echo $styledata[45]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[37]); ?>;
                    display: inline-block;
                    color: <?php echo $styledata[35]; ?>;
                    <?php
                    if ($styledata[41] == 'yes') {
                        echo ' border-bottom: 1px solid currentColor;';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info p {
                    font-size: <?php echo $styledata[47]; ?>px;
                    font-weight: <?php echo $styledata[53]; ?>;
                    margin-bottom: <?php echo $styledata[55]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    width: 100%;
                    float: left;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[51]); ?>;
                    color: <?php echo $styledata[49]; ?>;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button{
                    padding: <?php echo $styledata[73]; ?>px <?php echo $styledata[75]; ?>px;
                    -webkit-border-radius: <?php echo $styledata[71]; ?>px;
                    -moz-border-radius: <?php echo $styledata[71]; ?>px;
                    border-radius: <?php echo $styledata[71]; ?>px;
                    font-weight: <?php echo $styledata[65]; ?>;
                    font-size: <?php echo $styledata[57]; ?>px;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[63]); ?>;
                    background: <?php echo $styledata[61]; ?>;
                    color: <?php echo $styledata[59]; ?>;
                    text-decoration: none;
                    display:table;
                    <?php echo $styledata[77]; ?>
                    <?php
                    if ($styledata[77] == 'float: left ;') {
                        echo 'margin-left : ' . $styledata[79] . 'px';
                    }
                    if ($styledata[77] == 'float: right;') {
                        echo 'margin-right : ' . $styledata[81] . 'px';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button:hover{
                    background: <?php echo $styledata[69]; ?>;
                    color: <?php echo $styledata[67]; ?>;
                }
                <?php echo $styledata[83]; ?>
                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-info{
                    visibility: visible;
                    opacity: 1;
                    pointer-events: auto;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-img{
                    opacity: 0;
                    -webkit-transform: scale(0.5);
                    -moz-transform: scale(0.5);
                    -ms-transform: scale(0.5);
                    -o-transform: scale(0.5);
                    transform: scale(0.5);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-info {
                    -webkit-transform: translateX(-100%);
                    -moz-transform: translateX(-100%);
                    -ms-transform: translateX(-100%);
                    -o-transform: translateX(-100%);
                    transform: translateX(-100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-touch .iheu-info{
                    -webkit-transform: translateX(0);
                    -moz-transform: translateX(0);
                    -ms-transform: translateX(0);
                    -o-transform: translateX(0);
                    transform: translateX(0);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-info {
                    -webkit-transform: translateX(100%);
                    -moz-transform: translateX(100%);
                    -ms-transform: translateX(100%);
                    -o-transform: translateX(100%);
                    transform: translateX(100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-touch .iheu-info{
                    -webkit-transform: translateX(0);
                    -moz-transform: translateX(0);
                    -ms-transform: translateX(0);
                    -o-transform: translateX(0);
                    transform: translateX(0);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-info {
                    -webkit-transform: translateY(100%);
                    -moz-transform: translateY(100%);
                    -ms-transform: translateY(100%);
                    -o-transform: translateY(100%);
                    transform: translateY(100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-touch .iheu-info{
                    -webkit-transform: translateY(0);
                    -moz-transform: translateY(0);
                    -ms-transform: translateY(0);
                    -o-transform: translateY(0);
                    transform: translateY(0);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-info {
                    -webkit-transform: translateY(-100%);
                    -moz-transform: translateY(-100%);
                    -ms-transform: translateY(-100%);
                    -o-transform: translateY(-100%);
                    transform: translateY(-100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-touch .iheu-info{
                    -webkit-transform: translateY(0);
                    -moz-transform: translateY(0);
                    -ms-transform: translateY(0);
                    -o-transform: translateY(0);
                    transform: translateY(0);
                }

            </style>

            <?php
            foreach ($listdata as $value) {
                $backgoundimage = '';
                $opennewtab = '';
                $iheuh3 = '';
                $iheup = '';
                $iheubuttontext = '';
                if (!empty($value['hoverimage'])) {
                    $backgoundimage = 'style="background: linear-gradient( ' . $styledata[13] . ', ' . $styledata[13] . '), url(' . $value['hoverimage'] . ');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
                }
                if ($styledata[17] == '_blank') {
                    $opennewtab = 'target="_blank"';
                }
                if (!empty($value['title'])) {
                    $iheuh3 = '<h3 class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['title']) . ' </h3>';
                }
                if (!empty($value['files'])) {
                    $iheup = '<p class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['files']) . ' </p>';
                }
                if (!empty($value['buttom_text'])) {
                    $iheubuttontext = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="' . $styledata[23] . ' iheu-button"> ' . iheu_html_special_charecter($value['buttom_text']) . ' </a>';
                }

                if (empty($value['link'])) {
                    $valuedata = '<div class="iheu-img">
                                                          <img src="' . $value['image'] . '">
                                                    </div>
                                                     <div class="iheu-info"  ' . $backgoundimage . '>
                                                        <div class="iheu-data">
                                                            ' . $iheuh3 . '
                                                            ' . $iheup . '
                                                        </div>
                                                    </div>';
                }
                if (!empty($value['link']) && empty($value['buttom_text'])) {
                    $valuedata = '<a ' . $opennewtab . '  href="' . $value['link'] . '" class="iheutabhover"> 
                                                        <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                        </div>
                                                         <div class="iheu-info"  ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                            </div>
                                                        </div>
                                                     </a>';
                }
                if (!empty($value['link']) && !empty($value['buttom_text'])) {
                    $valuedata = '<div class="iheu-img">
                                                         <img src="' . $value['image'] . '">
                                                     </div>
                                                      <div class="iheu-info"  ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                                ' . $iheubuttontext . '
                                                            </div>
                                                     </div>';
                }

                echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . '">
                                            <div class="image-ultimate-map-' . $styleid . '">
                                                <div class="image-ultimate-map-absulate">
                                                    <div class="image-ultimate-hover image-ultimate-hover-' . $styleid . ' ' . $styledata[85] . '">
                                                            ' . $valuedata . '
                                                    </div>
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
    <?php
}

function iheu_ultimate_oxi_shortcode_general8($styleid, $styledata, $listdata) {

    wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[37] . '|' . $styledata[51] . '|' . $styledata[63] . '');
    ?>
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
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-img-2 {
                    width: 100%;
                    float: left;
                    height: 100%;
                    -webkit-transform: scale(1);
                    -moz-transform: scale(1);
                    -ms-transform: scale(1);
                    -o-transform: scale(1);
                    transform: scale(1);
                    -webkit-transition: all 0.3s ease-in-out;
                    -moz-transition: all 0.3s ease-in-out;
                    transition: all 0.3s ease-in-out;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-img-2 .iheu-img {
                    width: 100%;
                    float: left;
                    opacity: 1;
                    -webkit-transition: all 0.3s ease-in-out 0.3s;
                    -moz-transition: all 0.3s ease-in-out 0.3s;
                    transition: all 0.3s ease-in-out 0.3s;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info-2 {
                    position: absolute;
                    top: 0;
                    bottom: 0;
                    left: 0;
                    right: 0;
                    opacity: 0;
                    pointer-events: none;
                    -webkit-transition: all 0.3s ease-in-out 0.3s;
                    -moz-transition: all 0.3s ease-in-out 0.3s;
                    transition: all 0.3s ease-in-out 0.3s;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info-2 .iheu-info {
                    background: <?php echo $styledata[13]; ?>;
                    pointer-events: none;
                    -webkit-transform: scale(0.5);
                    -moz-transform: scale(0.5);
                    -ms-transform: scale(0.5);
                    -o-transform: scale(0.5);
                    transform: scale(0.5);
                    -webkit-transition: all 0.35s ease-in-out 0.6s;
                    -moz-transition: all 0.35s ease-in-out 0.6s;
                    transition: all 0.35s ease-in-out 0.6s;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data{
                    display: table-cell;
                    <?php echo $styledata[15]; ?>
                    padding: <?php echo $styledata[11]; ?>px; 
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info h3 {
                    font-size: <?php echo $styledata[33]; ?>px;
                    font-weight: <?php echo $styledata[39]; ?>;
                    padding-bottom: <?php echo $styledata[43]; ?>px;
                    margin-bottom: <?php echo $styledata[45]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[37]); ?>;
                    display: inline-block;
                    color: <?php echo $styledata[35]; ?>;
                    <?php
                    if ($styledata[41] == 'yes') {
                        echo ' border-bottom: 1px solid currentColor;';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info p {
                    font-size: <?php echo $styledata[47]; ?>px;
                    font-weight: <?php echo $styledata[53]; ?>;
                    margin-bottom: <?php echo $styledata[55]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    width: 100%;
                    float: left;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[51]); ?>;
                    color: <?php echo $styledata[49]; ?>;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button{
                    padding: <?php echo $styledata[73]; ?>px <?php echo $styledata[75]; ?>px;
                    -webkit-border-radius: <?php echo $styledata[71]; ?>px;
                    -moz-border-radius: <?php echo $styledata[71]; ?>px;
                    border-radius: <?php echo $styledata[71]; ?>px;
                    font-weight: <?php echo $styledata[65]; ?>;
                    font-size: <?php echo $styledata[57]; ?>px;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[63]); ?>;
                    background: <?php echo $styledata[61]; ?>;
                    color: <?php echo $styledata[59]; ?>;
                    text-decoration: none;
                    display:table;
                    <?php echo $styledata[77]; ?>
                    <?php
                    if ($styledata[77] == 'float: left ;') {
                        echo 'margin-left : ' . $styledata[79] . 'px';
                    }
                    if ($styledata[77] == 'float: right;') {
                        echo 'margin-right : ' . $styledata[81] . 'px';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button:hover{
                    background: <?php echo $styledata[69]; ?>;
                    color: <?php echo $styledata[67]; ?>;
                }
                <?php echo $styledata[83]; ?>

                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-img-2,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-img-2{
                    pointer-events: none;
                    -webkit-transform: scale(0.5);
                    -moz-transform: scale(0.5);
                    -ms-transform: scale(0.5);
                    -o-transform: scale(0.5);
                    transform: scale(0.5);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-img-2 .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-img-2 .iheu-img{
                    opacity: 0;
                    pointer-events: none;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-info-2,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-info-2{
                    opacity: 1;
                    pointer-events: auto;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-info-2 .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-info-2 .iheu-info{
                    -webkit-transform: scale(1);
                    -moz-transform: scale(1);
                    -ms-transform: scale(1);
                    -o-transform: scale(1);
                    transform: scale(1);
                    pointer-events: auto;
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-img-2 .iheu-img {
                    -webkit-transform: translateX(0);
                    -moz-transform: translateX(0);
                    -ms-transform: translateX(0);
                    -o-transform: translateX(0);
                    transform: translateX(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-info-2 {
                    -webkit-transform: translateX(100%);
                    -moz-transform: translateX(100%);
                    -ms-transform: translateX(100%);
                    -o-transform: translateX(100%);
                    transform: translateX(100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-img-2 .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-touch .iheu-img-2 .iheu-img{
                    -webkit-transform: translateX(-100%);
                    -moz-transform: translateX(-100%);
                    -ms-transform: translateX(-100%);
                    -o-transform: translateX(-100%);
                    transform: translateX(-100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-info-2,
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-touch .iheu-info-2{
                    -webkit-transform: translateX(0);
                    -moz-transform: translateX(0);
                    -ms-transform: translateX(0);
                    -o-transform: translateX(0);
                    transform: translateX(0);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-img-2 .iheu-img {
                    -webkit-transform: translateX(0);
                    -moz-transform: translateX(0);
                    -ms-transform: translateX(0);
                    -o-transform: translateX(0);
                    transform: translateX(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-info-2 {
                    -webkit-transform: translateX(-100%);
                    -moz-transform: translateX(-100%);
                    -ms-transform: translateX(-100%);
                    -o-transform: translateX(-100%);
                    transform: translateX(-100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-img-2 .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-touch .iheu-img-2 .iheu-img{
                    -webkit-transform: translateX(100%);
                    -moz-transform: translateX(100%);
                    -ms-transform: translateX(100%);
                    -o-transform: translateX(100%);
                    transform: translateX(100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-info-2,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-touch .iheu-info-2{
                    -webkit-transform: translateX(0);
                    -moz-transform: translateX(0);
                    -ms-transform: translateX(0);
                    -o-transform: translateX(0);
                    transform: translateX(0);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-img-2 .iheu-img {
                    -webkit-transform: translateY(0);
                    -moz-transform: translateY(0);
                    -ms-transform: translateY(0);
                    -o-transform: translateY(0);
                    transform: translateY(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-info-2 {
                    -webkit-transform: translateY(-100%);
                    -moz-transform: translateY(-100%);
                    -ms-transform: translateY(-100%);
                    -o-transform: translateY(-100%);
                    transform: translateY(-100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-img-2 .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-touch .iheu-img-2 .iheu-img{
                    -webkit-transform: translateY(100%);
                    -moz-transform: translateY(100%);
                    -ms-transform: translateY(100%);
                    -o-transform: translateY(100%);
                    transform: translateY(100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-info-2,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-touch .iheu-info-2{
                    -webkit-transform: translateY(0);
                    -moz-transform: translateY(0);
                    -ms-transform: translateY(0);
                    -o-transform: translateY(0);
                    transform: translateY(0);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-img-2 .iheu-img {
                    -webkit-transform: translateY(0);
                    -moz-transform: translateY(0);
                    -ms-transform: translateY(0);
                    -o-transform: translateY(0);
                    transform: translateY(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-info-2 {
                    -webkit-transform: translateY(100%);
                    -moz-transform: translateY(100%);
                    -ms-transform: translateY(100%);
                    -o-transform: translateY(100%);
                    transform: translateY(100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top:hover .iheu-img-2 .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-touch .iheu-img-2 .iheu-img {
                    -webkit-transform: translateY(-100%);
                    -moz-transform: translateY(-100%);
                    -ms-transform: translateY(-100%);
                    -o-transform: translateY(-100%);
                    transform: translateY(-100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top:hover .iheu-info-2,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-touch .iheu-info-2{
                    -webkit-transform: translateY(0);
                    -moz-transform: translateY(0);
                    -ms-transform: translateY(0);
                    -o-transform: translateY(0);
                    transform: translateY(0);
                }
            </style>

            <?php
            foreach ($listdata as $value) {
                $backgoundimage = '';
                $opennewtab = '';
                $iheuh3 = '';
                $iheup = '';
                $iheubuttontext = '';
                if (!empty($value['hoverimage'])) {
                    $backgoundimage = 'style="background: linear-gradient( ' . $styledata[13] . ', ' . $styledata[13] . '), url(' . $value['hoverimage'] . ');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
                }
                if ($styledata[17] == '_blank') {
                    $opennewtab = 'target="_blank"';
                }
                if (!empty($value['title'])) {
                    $iheuh3 = '<h3 class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['title']) . ' </h3>';
                }
                if (!empty($value['files'])) {
                    $iheup = '<p class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['files']) . ' </p>';
                }
                if (!empty($value['buttom_text'])) {
                    $iheubuttontext = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="' . $styledata[23] . ' iheu-button"> ' . iheu_html_special_charecter($value['buttom_text']) . ' </a>';
                }

                if (empty($value['link'])) {
                    $valuedata = '<div class="iheu-img-2">
                                                         <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                         </div>
                                                     </div>
                                                     <div class="iheu-info-2">
                                                         <div class="iheu-info"  ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                            </div>
                                                        </div>
                                                    </div>';
                }
                if (!empty($value['link']) && empty($value['buttom_text'])) {
                    $valuedata = '<a ' . $opennewtab . '  href="' . $value['link'] . '" class="iheutabhover"> 
                                                        <div class="iheu-img-2">
                                                            <div class="iheu-img">
                                                                <img src="' . $value['image'] . '">
                                                            </div>
                                                        </div>
                                                        <div class="iheu-info-2">
                                                             <div class="iheu-info"  ' . $backgoundimage . '>
                                                                <div class="iheu-data">
                                                                    ' . $iheuh3 . '
                                                                    ' . $iheup . '
                                                                </div>
                                                            </div>
                                                        </div>
                                                     </a>';
                }
                if (!empty($value['link']) && !empty($value['buttom_text'])) {
                    $valuedata = '<div class="iheu-img-2">
                                                         <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                         </div>
                                                     </div>
                                                     <div class="iheu-info-2">
                                                         <div class="iheu-info"  ' . $backgoundimage . '>
                                                               <div class="iheu-data">
                                                                   ' . $iheuh3 . '
                                                                   ' . $iheup . '
                                                                   ' . $iheubuttontext . '
                                                               </div>
                                                        </div>
                                                     </div>';
                }

                echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . '">
                                            <div class="image-ultimate-map-' . $styleid . '">
                                                <div class="image-ultimate-map-absulate">
                                                    <div class="image-ultimate-hover image-ultimate-hover-' . $styleid . ' ' . $styledata[85] . '">
                                                            ' . $valuedata . '
                                                    </div>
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
    <?php
}

function iheu_ultimate_oxi_shortcode_general9($styleid, $styledata, $listdata) {

    wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[37] . '|' . $styledata[51] . '|' . $styledata[63] . '');
    ?>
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
                    opacity: 1;
                    -webkit-transition: all 0.35s ease-out;
                    -moz-transition: all 0.35s ease-out;
                    transition: all 0.35s ease-out;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info {
                    background: <?php echo $styledata[13]; ?>;
                    opacity: 0;
                    visibility: hidden;
                    pointer-events: none;
                    -webkit-transform: scale(0.5);
                    -moz-transform: scale(0.5);
                    -ms-transform: scale(0.5);
                    -o-transform: scale(0.5);
                    transform: scale(0.5);
                    -webkit-transition: all 0.35s ease 0.2s;
                    -moz-transition: all 0.35s ease 0.2s;
                    transition: all 0.35s ease 0.2s;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data{
                    display: table-cell;
                    <?php echo $styledata[15]; ?>
                    padding: <?php echo $styledata[11]; ?>px; 
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info h3 {
                    font-size: <?php echo $styledata[33]; ?>px;
                    font-weight: <?php echo $styledata[39]; ?>;
                    padding-bottom: <?php echo $styledata[43]; ?>px;
                    margin-bottom: <?php echo $styledata[45]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[37]); ?>;
                    display: inline-block;
                    color: <?php echo $styledata[35]; ?>;
                    <?php
                    if ($styledata[41] == 'yes') {
                        echo ' border-bottom: 1px solid currentColor;';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info p {
                    font-size: <?php echo $styledata[47]; ?>px;
                    font-weight: <?php echo $styledata[53]; ?>;
                    margin-bottom: <?php echo $styledata[55]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    width: 100%;
                    float:left;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[51]); ?>;
                    color: <?php echo $styledata[49]; ?>;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button{
                    padding: <?php echo $styledata[73]; ?>px <?php echo $styledata[75]; ?>px;
                    -webkit-border-radius: <?php echo $styledata[71]; ?>px;
                    -moz-border-radius: <?php echo $styledata[71]; ?>px;
                    border-radius: <?php echo $styledata[71]; ?>px;
                    font-weight: <?php echo $styledata[65]; ?>;
                    font-size: <?php echo $styledata[57]; ?>px;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[63]); ?>;
                    background: <?php echo $styledata[61]; ?>;
                    color: <?php echo $styledata[59]; ?>;
                    text-decoration: none;
                    display:table;
                    <?php echo $styledata[77]; ?>
                    <?php
                    if ($styledata[77] == 'float: left ;') {
                        echo 'margin-left : ' . $styledata[79] . 'px';
                    }
                    if ($styledata[77] == 'float: right;') {
                        echo 'margin-right : ' . $styledata[81] . 'px';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button:hover{
                    background: <?php echo $styledata[69]; ?>;
                    color: <?php echo $styledata[67]; ?>;
                }
                <?php echo $styledata[83]; ?>
                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-img{
                    opacity: 0;
                    pointer-events: none;
                    -webkit-transform: scale(0.5);
                    -moz-transform: scale(0.5);
                    -ms-transform: scale(0.5);
                    -o-transform: scale(0.5);
                    transform: scale(0.5);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-info{
                    visibility: visible;
                    opacity: 1;
                    -webkit-transform: scale(1);
                    -moz-transform: scale(1);
                    -ms-transform: scale(1);
                    -o-transform: scale(1);
                    transform: scale(1);
                    pointer-events: auto;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-img {
                    -webkit-transform: translateX(0) rotate(0);
                    -moz-transform: translateX(0) rotate(0);
                    -ms-transform: translateX(0) rotate(0);
                    -o-transform: translateX(0) rotate(0);
                    transform: translateX(0) rotate(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-touch .iheu-img{
                    -webkit-transform: translateX(100%) rotate(180deg);
                    -moz-transform: translateX(100%) rotate(180deg);
                    -ms-transform: translateX(100%) rotate(180deg);
                    -o-transform: translateX(100%) rotate(180deg);
                    transform: translateX(100%) rotate(180deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-img {
                    -webkit-transform: translateX(0) rotate(0);
                    -moz-transform: translateX(0) rotate(0);
                    -ms-transform: translateX(0) rotate(0);
                    -o-transform: translateX(0) rotate(0);
                    transform: translateX(0) rotate(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-touch .iheu-img{
                    -webkit-transform: translateX(-100%) rotate(-180deg);
                    -moz-transform: translateX(-100%) rotate(-180deg);
                    -ms-transform: translateX(-100%) rotate(-180deg);
                    -o-transform: translateX(-100%) rotate(-180deg);
                    transform: translateX(-100%) rotate(-180deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-img {
                    -webkit-transform: translateY(0);
                    -moz-transform: translateY(0);
                    -ms-transform: translateY(0);
                    -o-transform: translateY(0);
                    transform: translateY(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-touch .iheu-img{
                    -webkit-transform: translateY(-100%);
                    -moz-transform: translateY(-100%);
                    -ms-transform: translateY(-100%);
                    -o-transform: translateY(-100%);
                    transform: translateY(-100%);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-img {
                    -webkit-transform: translateY(0);
                    -moz-transform: translateY(0);
                    -ms-transform: translateY(0);
                    -o-transform: translateY(0);
                    transform: translateY(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-touch .iheu-img{
                    -webkit-transform: translateY(100%);
                    -moz-transform: translateY(100%);
                    -ms-transform: translateY(100%);
                    -o-transform: translateY(100%);
                    transform: translateY(100%);
                }
            </style>

            <?php
            foreach ($listdata as $value) {
                $backgoundimage = '';
                $opennewtab = '';
                $iheuh3 = '';
                $iheup = '';
                $iheubuttontext = '';
                if (!empty($value['hoverimage'])) {
                    $backgoundimage = 'style="background: linear-gradient( ' . $styledata[13] . ', ' . $styledata[13] . '), url(' . $value['hoverimage'] . ');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
                }
                if ($styledata[17] == '_blank') {
                    $opennewtab = 'target="_blank"';
                }
                if (!empty($value['title'])) {
                    $iheuh3 = '<h3 class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['title']) . ' </h3>';
                }
                if (!empty($value['files'])) {
                    $iheup = '<p class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['files']) . ' </p>';
                }
                if (!empty($value['buttom_text'])) {
                    $iheubuttontext = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="' . $styledata[23] . ' iheu-button"> ' . iheu_html_special_charecter($value['buttom_text']) . ' </a>';
                }
                if (empty($value['link'])) {
                    $valuedata = '<div class="iheu-img">
                                                          <img src="' . $value['image'] . '">
                                                    </div>
                                                     <div class="iheu-info"  ' . $backgoundimage . '>
                                                        <div class="iheu-data">
                                                            ' . $iheuh3 . '
                                                            ' . $iheup . '
                                                        </div>
                                                    </div>';
                }
                if (!empty($value['link']) && empty($value['buttom_text'])) {
                    $valuedata = '<a ' . $opennewtab . '  href="' . $value['link'] . '" class="iheutabhover"> 
                                                        <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                        </div>
                                                         <div class="iheu-info"  ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                            </div>
                                                        </div>
                                                     </a>';
                }
                if (!empty($value['link']) && !empty($value['buttom_text'])) {
                    $valuedata = '<div class="iheu-img">
                                                         <img src="' . $value['image'] . '">
                                                     </div>
                                                      <div class="iheu-info"  ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                                ' . $iheubuttontext . '
                                                            </div>
                                                     </div>';
                }

                echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . '">
                                            <div class="image-ultimate-map-' . $styleid . '">
                                                <div class="image-ultimate-map-absulate">
                                                    <div class="image-ultimate-hover image-ultimate-hover-' . $styleid . ' ' . $styledata[85] . '">
                                                            ' . $valuedata . '
                                                    </div>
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
    <?php
}

function iheu_ultimate_oxi_shortcode_general10($styleid, $styledata, $listdata) {

    wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[37] . '|' . $styledata[51] . '|' . $styledata[63] . '');
    ?>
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
                    z-index: 11;
                    -webkit-transform: scale(1);
                    -moz-transform: scale(1);
                    -ms-transform: scale(1);
                    -o-transform: scale(1);
                    transform: scale(1);
                    -webkit-transition: all 0.35s ease-in-out;
                    -moz-transition: all 0.35s ease-in-out;
                    transition: all 0.35s ease-in-out;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info {
                    background: <?php echo $styledata[13]; ?>;
                    opacity: 0;
                    -webkit-transform: scale(0);
                    -moz-transform: scale(0);
                    -ms-transform: scale(0);
                    -o-transform: scale(0);
                    transform: scale(0);
                    -webkit-transition: all 0.35s ease-in-out;
                    -moz-transition: all 0.35s ease-in-out;
                    transition: all 0.35s ease-in-out;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data{
                    display: table-cell;
                    <?php echo $styledata[15]; ?>
                    padding: <?php echo $styledata[11]; ?>px; 
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info h3 {
                    font-size: <?php echo $styledata[33]; ?>px;
                    font-weight: <?php echo $styledata[39]; ?>;
                    padding-bottom: <?php echo $styledata[43]; ?>px;
                    margin-bottom: <?php echo $styledata[45]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[37]); ?>;
                    display: inline-block;
                    color: <?php echo $styledata[35]; ?>;
                    <?php
                    if ($styledata[41] == 'yes') {
                        echo ' border-bottom: 1px solid currentColor;';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info p {
                    font-size: <?php echo $styledata[47]; ?>px;
                    font-weight: <?php echo $styledata[53]; ?>;
                    margin-bottom: <?php echo $styledata[55]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    width: 100%;
                    float: left;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[51]); ?>;
                    color: <?php echo $styledata[49]; ?>;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button{
                    padding: <?php echo $styledata[73]; ?>px <?php echo $styledata[75]; ?>px;
                    -webkit-border-radius: <?php echo $styledata[71]; ?>px;
                    -moz-border-radius: <?php echo $styledata[71]; ?>px;
                    border-radius: <?php echo $styledata[71]; ?>px;
                    font-weight: <?php echo $styledata[65]; ?>;
                    font-size: <?php echo $styledata[57]; ?>px;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[63]); ?>;
                    background: <?php echo $styledata[61]; ?>;
                    color: <?php echo $styledata[59]; ?>;
                    text-decoration: none;
                    display:table;
                    <?php echo $styledata[77]; ?>
                    <?php
                    if ($styledata[77] == 'float: left ;') {
                        echo 'margin-left : ' . $styledata[79] . 'px';
                    }
                    if ($styledata[77] == 'float: right;') {
                        echo 'margin-right : ' . $styledata[81] . 'px';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button:hover{
                    background: <?php echo $styledata[69]; ?>;
                    color: <?php echo $styledata[67]; ?>;
                }
                <?php echo $styledata[83]; ?>

                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-info{
                    visibility: visible;
                    opacity: 1;
                    -webkit-transform: scale(1);
                    -moz-transform: scale(1);
                    -ms-transform: scale(1);
                    -o-transform: scale(1);
                    transform: scale(1);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-touch .iheu-img{
                    -webkit-transform: translateY(50px) scale(0.5);
                    -moz-transform: translateY(50px) scale(0.5);
                    -ms-transform: translateY(50px) scale(0.5);
                    -o-transform: translateY(50px) scale(0.5);
                    transform: translateY(50px) scale(0.5);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-touch .iheu-img{
                    -webkit-transform: translateY(-50px) scale(0.5);
                    -moz-transform: translateY(-50px) scale(0.5);
                    -ms-transform: translateY(-50px) scale(0.5);
                    -o-transform: translateY(-50px) scale(0.5);
                    transform: translateY(-50px) scale(0.5);
                }
            </style>

            <?php
            foreach ($listdata as $value) {
                $backgoundimage = '';
                $opennewtab = '';
                $iheuh3 = '';
                $iheup = '';
                $iheubuttontext = '';
                if (!empty($value['hoverimage'])) {
                    $backgoundimage = 'style="background: linear-gradient( ' . $styledata[13] . ', ' . $styledata[13] . '), url(' . $value['hoverimage'] . ');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
                }
                if ($styledata[17] == '_blank') {
                    $opennewtab = 'target="_blank"';
                }
                if (!empty($value['title'])) {
                    $iheuh3 = '<h3 class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['title']) . ' </h3>';
                }
                if (!empty($value['files'])) {
                    $iheup = '<p class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['files']) . ' </p>';
                }
                if (!empty($value['buttom_text'])) {
                    $iheubuttontext = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="' . $styledata[23] . ' iheu-button"> ' . iheu_html_special_charecter($value['buttom_text']) . ' </a>';
                }

                if (empty($value['link'])) {
                    $valuedata = '<div class="iheu-img">
                                                          <img src="' . $value['image'] . '">
                                                    </div>
                                                     <div class="iheu-info"  ' . $backgoundimage . '>
                                                        <div class="iheu-data">
                                                            ' . $iheuh3 . '
                                                            ' . $iheup . '
                                                        </div>
                                                    </div>';
                }
                if (!empty($value['link']) && empty($value['buttom_text'])) {
                    $valuedata = '<a ' . $opennewtab . '  href="' . $value['link'] . '" class="iheutabhover"> 
                                                        <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                        </div>
                                                         <div class="iheu-info"  ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                            </div>
                                                        </div>
                                                     </a>';
                }
                if (!empty($value['link']) && !empty($value['buttom_text'])) {
                    $valuedata = '<div class="iheu-img">
                                                         <img src="' . $value['image'] . '">
                                                     </div>
                                                      <div class="iheu-info"  ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                                ' . $iheubuttontext . '
                                                            </div>
                                                     </div>';
                }
                echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . '">
                                            <div class="image-ultimate-map-' . $styleid . '">
                                                <div class="image-ultimate-map-absulate">
                                                    <div class="image-ultimate-hover image-ultimate-hover-' . $styleid . ' ' . $styledata[85] . '">
                                                            ' . $valuedata . '
                                                    </div>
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
    <?php
}

function iheu_ultimate_oxi_shortcode_general11($styleid, $styledata, $listdata) {

    wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[37] . '|' . $styledata[51] . '|' . $styledata[63] . '');
    ?>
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
                    -webkit-perspective: 900px;
                    -moz-perspective: 900px;
                    perspective: 900px;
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
                    opacity: 1;
                    -webkit-transform-origin: 50% 50%;
                    -moz-transform-origin: 50% 50%;
                    -ms-transform-origin: 50% 50%;
                    -o-transform-origin: 50% 50%;
                    transform-origin: 50% 50%;
                    -webkit-transition: all 0.35s ease-in-out;
                    -moz-transition: all 0.35s ease-in-out;
                    transition: all 0.35s ease-in-out;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info {
                    background: <?php echo $styledata[13]; ?>;
                    opacity: 0;
                    visibility: hidden;
                    -webkit-transition: all 0.35s ease 0.35s;
                    -moz-transition: all 0.35s ease 0.35s;
                    transition: all 0.35s ease 0.35s;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data{
                    display: table-cell;
                    <?php echo $styledata[15]; ?>
                    padding: <?php echo $styledata[11]; ?>px; 
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info h3 {
                    font-size: <?php echo $styledata[33]; ?>px;
                    font-weight: <?php echo $styledata[39]; ?>;
                    padding-bottom: <?php echo $styledata[43]; ?>px;
                    margin-bottom: <?php echo $styledata[45]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[37]); ?>;
                    display: inline-block;
                    color: <?php echo $styledata[35]; ?>;
                    <?php
                    if ($styledata[41] == 'yes') {
                        echo ' border-bottom: 1px solid currentColor;';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info p {
                    font-size: <?php echo $styledata[47]; ?>px;
                    font-weight: <?php echo $styledata[53]; ?>;
                    margin-bottom: <?php echo $styledata[55]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    width: 100%;
                    float:left;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[51]); ?>;
                    color: <?php echo $styledata[49]; ?>;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button{
                    padding: <?php echo $styledata[73]; ?>px <?php echo $styledata[75]; ?>px;
                    -webkit-border-radius: <?php echo $styledata[71]; ?>px;
                    -moz-border-radius: <?php echo $styledata[71]; ?>px;
                    border-radius: <?php echo $styledata[71]; ?>px;
                    font-weight: <?php echo $styledata[65]; ?>;
                    font-size: <?php echo $styledata[57]; ?>px;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[63]); ?>;
                    background: <?php echo $styledata[61]; ?>;
                    color: <?php echo $styledata[59]; ?>;
                    text-decoration: none;
                    display:table;
                    <?php echo $styledata[77]; ?>
                    <?php
                    if ($styledata[77] == 'float: left ;') {
                        echo 'margin-left : ' . $styledata[79] . 'px';
                    }
                    if ($styledata[77] == 'float: right;') {
                        echo 'margin-right : ' . $styledata[81] . 'px';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button:hover{
                    background: <?php echo $styledata[69]; ?>;
                    color: <?php echo $styledata[67]; ?>;
                }
                <?php echo $styledata[83]; ?>
                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-img{
                    opacity: 0;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-info{
                    visibility: visible;
                    opacity: 1;
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-img {
                    -webkit-transform: translateZ(0) rotateY(0);
                    -moz-transform: translateZ(0) rotateY(0);
                    -ms-transform: translateZ(0) rotateY(0);
                    -o-transform: translateZ(0) rotateY(0);
                    transform: translateZ(0) rotateY(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-info {
                    -webkit-transform: translateZ(-1000px) rotateY(-90deg);
                    -moz-transform: translateZ(-1000px) rotateY(-90deg);
                    -ms-transform: translateZ(-1000px) rotateY(-90deg);
                    -o-transform: translateZ(-1000px) rotateY(-90deg);
                    transform: translateZ(-1000px) rotateY(-90deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-touch .iheu-img{
                    -webkit-transform: translateZ(-1000px) rotateY(90deg);
                    -moz-transform: translateZ(-1000px) rotateY(90deg);
                    -ms-transform: translateZ(-1000px) rotateY(90deg);
                    -o-transform: translateZ(-1000px) rotateY(90deg);
                    transform: translateZ(-1000px) rotateY(90deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-touch .iheu-info{
                    -webkit-transform: translateZ(0) rotateY(0);
                    -moz-transform: translateZ(0) rotateY(0);
                    -ms-transform: translateZ(0) rotateY(0);
                    -o-transform: translateZ(0) rotateY(0);
                    transform: translateZ(0) rotateY(0);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-img {
                    -webkit-transform: translateZ(0) rotateY(0);
                    -moz-transform: translateZ(0) rotateY(0);
                    -ms-transform: translateZ(0) rotateY(0);
                    -o-transform: translateZ(0) rotateY(0);
                    transform: translateZ(0) rotateY(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-info {
                    -webkit-transform: translateZ(-1000px) rotateY(90deg);
                    -moz-transform: translateZ(-1000px) rotateY(90deg);
                    -ms-transform: translateZ(-1000px) rotateY(90deg);
                    -o-transform: translateZ(-1000px) rotateY(90deg);
                    transform: translateZ(-1000px) rotateY(90deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-touch .iheu-img{
                    -webkit-transform: translateZ(-1000px) rotateY(-90deg);
                    -moz-transform: translateZ(-1000px) rotateY(-90deg);
                    -ms-transform: translateZ(-1000px) rotateY(-90deg);
                    -o-transform: translateZ(-1000px) rotateY(-90deg);
                    transform: translateZ(-1000px) rotateY(-90deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-touch .iheu-info{
                    -webkit-transform: translateZ(0) rotateY(0);
                    -moz-transform: translateZ(0) rotateY(0);
                    -ms-transform: translateZ(0) rotateY(0);
                    -o-transform: translateZ(0) rotateY(0);
                    transform: translateZ(0) rotateY(0);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-img {
                    -webkit-transform: translateZ(0) rotateX(0);
                    -moz-transform: translateZ(0) rotateX(0);
                    -ms-transform: translateZ(0) rotateX(0);
                    -o-transform: translateZ(0) rotateX(0);
                    transform: translateZ(0) rotateX(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-info {
                    -webkit-transform: translateZ(-1000px) rotateX(90deg);
                    -moz-transform: translateZ(-1000px) rotateX(90deg);
                    -ms-transform: translateZ(-1000px) rotateX(90deg);
                    -o-transform: translateZ(-1000px) rotateX(90deg);
                    transform: translateZ(-1000px) rotateX(90deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-touch .iheu-img{
                    -webkit-transform: translateZ(-1000px) rotateX(-90deg);
                    -moz-transform: translateZ(-1000px) rotateX(-90deg);
                    -ms-transform: translateZ(-1000px) rotateX(-90deg);
                    -o-transform: translateZ(-1000px) rotateX(-90deg);
                    transform: translateZ(-1000px) rotateX(-90deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-touch .iheu-info{
                    -webkit-transform: translateZ(0) rotateX(0);
                    -moz-transform: translateZ(0) rotateX(0);
                    -ms-transform: translateZ(0) rotateX(0);
                    -o-transform: translateZ(0) rotateX(0);
                    transform: translateZ(0) rotateX(0);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-img {
                    -webkit-transform: translateZ(0) rotateX(0);
                    -moz-transform: translateZ(0) rotateX(0);
                    -ms-transform: translateZ(0) rotateX(0);
                    -o-transform: translateZ(0) rotateX(0);
                    transform: translateZ(0) rotateX(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-info {
                    -webkit-transform: translateZ(-1000px) rotateX(-90deg);
                    -moz-transform: translateZ(-1000px) rotateX(-90deg);
                    -ms-transform: translateZ(-1000px) rotateX(-90deg);
                    -o-transform: translateZ(-1000px) rotateX(-90deg);
                    transform: translateZ(-1000px) rotateX(-90deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-touch .iheu-img{
                    -webkit-transform: translateZ(-1000px) rotateX(90deg);
                    -moz-transform: translateZ(-1000px) rotateX(90deg);
                    -ms-transform: translateZ(-1000px) rotateX(90deg);
                    -o-transform: translateZ(-1000px) rotateX(90deg);
                    transform: translateZ(-1000px) rotateX(90deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-touch .iheu-info{
                    -webkit-transform: translateZ(0) rotateX(0);
                    -moz-transform: translateZ(0) rotateX(0);
                    -ms-transform: translateZ(0) rotateX(0);
                    -o-transform: translateZ(0) rotateX(0);
                    transform: translateZ(0) rotateX(0);
                }
            </style>
            <?php
            foreach ($listdata as $value) {
                $backgoundimage = '';
                $opennewtab = '';
                $iheuh3 = '';
                $iheup = '';
                $iheubuttontext = '';
                if (!empty($value['hoverimage'])) {
                    $backgoundimage = 'style="background: linear-gradient( ' . $styledata[13] . ', ' . $styledata[13] . '), url(' . $value['hoverimage'] . ');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
                }
                if ($styledata[17] == '_blank') {
                    $opennewtab = 'target="_blank"';
                }
                if (!empty($value['title'])) {
                    $iheuh3 = '<h3 class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['title']) . ' </h3>';
                }
                if (!empty($value['files'])) {
                    $iheup = '<p class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['files']) . ' </p>';
                }
                if (!empty($value['buttom_text'])) {
                    $iheubuttontext = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="' . $styledata[23] . ' iheu-button"> ' . iheu_html_special_charecter($value['buttom_text']) . ' </a>';
                }
                if (empty($value['link'])) {
                    $valuedata = '<div class="iheu-img">
                                                          <img src="' . $value['image'] . '">
                                                    </div>
                                                     <div class="iheu-info"  ' . $backgoundimage . '>
                                                        <div class="iheu-data">
                                                            ' . $iheuh3 . '
                                                            ' . $iheup . '
                                                        </div>
                                                    </div>';
                }
                if (!empty($value['link']) && empty($value['buttom_text'])) {
                    $valuedata = '<a ' . $opennewtab . '  href="' . $value['link'] . '" class="iheutabhover"> 
                                                        <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                        </div>
                                                         <div class="iheu-info"  ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                            </div>
                                                        </div>
                                                     </a>';
                }
                if (!empty($value['link']) && !empty($value['buttom_text'])) {
                    $valuedata = '<div class="iheu-img">
                                                         <img src="' . $value['image'] . '">
                                                     </div>
                                                      <div class="iheu-info"  ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                                ' . $iheubuttontext . '
                                                            </div>
                                                     </div>';
                }
                echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . '">
                                            <div class="image-ultimate-map-' . $styleid . '">
                                                <div class="image-ultimate-map-absulate">
                                                    <div class="image-ultimate-hover image-ultimate-hover-' . $styleid . ' ' . $styledata[85] . '">
                                                            ' . $valuedata . '
                                                    </div>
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
    <?php
}

function iheu_ultimate_oxi_shortcode_general12($styleid, $styledata, $listdata) {

    wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[37] . '|' . $styledata[51] . '|' . $styledata[63] . '');
    ?>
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
                    opacity: 1;
                    -webkit-transition: all 0.35s ease-in-out;
                    -moz-transition: all 0.35s ease-in-out;
                    transition: all 0.35s ease-in-out;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info {
                    background: <?php echo $styledata[13]; ?>;
                    opacity: 0;
                    visibility: hidden;
                    pointer-events: none;
                    -webkit-transform: scale(0.5);
                    -moz-transform: scale(0.5);
                    -ms-transform: scale(0.5);
                    -o-transform: scale(0.5);
                    transform: scale(0.5);
                    -webkit-transition: all 0.35s ease-in-out;
                    -moz-transition: all 0.35s ease-in-out;
                    transition: all 0.35s ease-in-out;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data{
                    display: table-cell;
                    <?php echo $styledata[15]; ?>
                    padding: <?php echo $styledata[11]; ?>px; 
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info h3 {
                    font-size: <?php echo $styledata[33]; ?>px;
                    font-weight: <?php echo $styledata[39]; ?>;
                    padding-bottom: <?php echo $styledata[43]; ?>px;
                    margin-bottom: <?php echo $styledata[45]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[37]); ?>;
                    display: inline-block;
                    color: <?php echo $styledata[35]; ?>;
                    <?php
                    if ($styledata[41] == 'yes') {
                        echo ' border-bottom: 1px solid currentColor;';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info p {
                    font-size: <?php echo $styledata[47]; ?>px;
                    font-weight: <?php echo $styledata[53]; ?>;
                    margin-bottom: <?php echo $styledata[55]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    width: 100%;
                    float:left;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[51]); ?>;
                    color: <?php echo $styledata[49]; ?>;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button{
                    padding: <?php echo $styledata[73]; ?>px <?php echo $styledata[75]; ?>px;
                    -webkit-border-radius: <?php echo $styledata[71]; ?>px;
                    -moz-border-radius: <?php echo $styledata[71]; ?>px;
                    border-radius: <?php echo $styledata[71]; ?>px;
                    font-weight: <?php echo $styledata[65]; ?>;
                    font-size: <?php echo $styledata[57]; ?>px;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[63]); ?>;
                    background: <?php echo $styledata[61]; ?>;
                    color: <?php echo $styledata[59]; ?>;
                    text-decoration: none;
                    display:table;
                    <?php echo $styledata[77]; ?>
                    <?php
                    if ($styledata[77] == 'float: left ;') {
                        echo 'margin-left : ' . $styledata[79] . 'px';
                    }
                    if ($styledata[77] == 'float: right;') {
                        echo 'margin-right : ' . $styledata[81] . 'px';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button:hover{
                    background: <?php echo $styledata[69]; ?>;
                    color: <?php echo $styledata[67]; ?>;
                }
                <?php echo $styledata[83]; ?>
                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-img{
                    opacity: 0;
                    pointer-events: none;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-info{
                    opacity: 1;
                    visibility: visible;
                    pointer-events: auto;
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-img {
                    -webkit-transform: translateX(0) rotate(0);
                    -moz-transform: translateX(0) rotate(0);
                    -ms-transform: translateX(0) rotate(0);
                    -o-transform: translateX(0) rotate(0);
                    transform: translateX(0) rotate(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-info {
                    -webkit-transform: translateX(100%) rotate(180deg);
                    -moz-transform: translateX(100%) rotate(180deg);
                    -ms-transform: translateX(100%) rotate(180deg);
                    -o-transform: translateX(100%) rotate(180deg);
                    transform: translateX(100%) rotate(180deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-touch .iheu-img{
                    -webkit-transform: translateX(100%) rotate(180deg);
                    -moz-transform: translateX(100%) rotate(180deg);
                    -ms-transform: translateX(100%) rotate(180deg);
                    -o-transform: translateX(100%) rotate(180deg);
                    transform: translateX(100%) rotate(180deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-touch .iheu-info{
                    -webkit-transform: translateX(0) rotate(0);
                    -moz-transform: translateX(0) rotate(0);
                    -ms-transform: translateX(0) rotate(0);
                    -o-transform: translateX(0) rotate(0);
                    transform: translateX(0) rotate(0);
                    -webkit-transition-delay: 0.4s;
                    -moz-transition-delay: 0.4s;
                    transition-delay: 0.4s;
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-img {
                    -webkit-transform: translateX(0) rotate(0);
                    -moz-transform: translateX(0) rotate(0);
                    -ms-transform: translateX(0) rotate(0);
                    -o-transform: translateX(0) rotate(0);
                    transform: translateX(0) rotate(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-info {
                    -webkit-transform: translateX(-100%) rotate(-180deg);
                    -moz-transform: translateX(-100%) rotate(-180deg);
                    -ms-transform: translateX(-100%) rotate(-180deg);
                    -o-transform: translateX(-100%) rotate(-180deg);
                    transform: translateX(-100%) rotate(-180deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-touch .iheu-img{
                    -webkit-transform: translateX(-100%) rotate(-180deg);
                    -moz-transform: translateX(-100%) rotate(-180deg);
                    -ms-transform: translateX(-100%) rotate(-180deg);
                    -o-transform: translateX(-100%) rotate(-180deg);
                    transform: translateX(-100%) rotate(-180deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-touch .iheu-info{
                    -webkit-transform: translateX(0) rotate(0);
                    -moz-transform: translateX(0) rotate(0);
                    -ms-transform: translateX(0) rotate(0);
                    -o-transform: translateX(0) rotate(0);
                    transform: translateX(0) rotate(0);
                    -webkit-transition-delay: 0.4s;
                    -moz-transition-delay: 0.4s;
                    transition-delay: 0.4s;
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-img {
                    -webkit-transform: translateY(0) rotate(0);
                    -moz-transform: translateY(0) rotate(0);
                    -ms-transform: translateY(0) rotate(0);
                    -o-transform: translateY(0) rotate(0);
                    transform: translateY(0) rotate(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-info {
                    -webkit-transform: translateY(-100%) rotate(-180deg);
                    -moz-transform: translateY(-100%) rotate(-180deg);
                    -ms-transform: translateY(-100%) rotate(-180deg);
                    -o-transform: translateY(-100%) rotate(-180deg);
                    transform: translateY(-100%) rotate(-180deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-touch .iheu-img{
                    -webkit-transform: translateY(-100%) rotate(-180deg);
                    -moz-transform: translateY(-100%) rotate(-180deg);
                    -ms-transform: translateY(-100%) rotate(-180deg);
                    -o-transform: translateY(-100%) rotate(-180deg);
                    transform: translateY(-100%) rotate(-180deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-touch .iheu-info{
                    -webkit-transform: translateY(0) rotate(0);
                    -moz-transform: translateY(0) rotate(0);
                    -ms-transform: translateY(0) rotate(0);
                    -o-transform: translateY(0) rotate(0);
                    transform: translateY(0) rotate(0);
                    -webkit-transition-delay: 0.4s;
                    -moz-transition-delay: 0.4s;
                    transition-delay: 0.4s;
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-img {
                    -webkit-transform: translateY(0) rotate(0);
                    -moz-transform: translateY(0) rotate(0);
                    -ms-transform: translateY(0) rotate(0);
                    -o-transform: translateY(0) rotate(0);
                    transform: translateY(0) rotate(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-info {
                    -webkit-transform: translateY(100%) rotate(180deg);
                    -moz-transform: translateY(100%) rotate(180deg);
                    -ms-transform: translateY(100%) rotate(180deg);
                    -o-transform: translateY(100%) rotate(180deg);
                    transform: translateY(100%) rotate(180deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top:hover .iheu-img
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-touch .iheu-img{
                    -webkit-transform: translateY(100%) rotate(180deg);
                    -moz-transform: translateY(100%) rotate(180deg);
                    -ms-transform: translateY(100%) rotate(180deg);
                    -o-transform: translateY(100%) rotate(180deg);
                    transform: translateY(100%) rotate(180deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-touch .iheu-info{
                    -webkit-transform: translateY(0) rotate(0);
                    -moz-transform: translateY(0) rotate(0);
                    -ms-transform: translateY(0) rotate(0);
                    -o-transform: translateY(0) rotate(0);
                    transform: translateY(0) rotate(0);
                    -webkit-transition-delay: 0.4s;
                    -moz-transition-delay: 0.4s;
                    transition-delay: 0.4s;
                }


            </style>

            <?php
            foreach ($listdata as $value) {
                $backgoundimage = '';
                $opennewtab = '';
                $iheuh3 = '';
                $iheup = '';
                $iheubuttontext = '';
                if (!empty($value['hoverimage'])) {
                    $backgoundimage = 'style="background: linear-gradient( ' . $styledata[13] . ', ' . $styledata[13] . '), url(' . $value['hoverimage'] . ');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
                }
                if ($styledata[17] == '_blank') {
                    $opennewtab = 'target="_blank"';
                }
                if (!empty($value['title'])) {
                    $iheuh3 = '<h3 class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['title']) . ' </h3>';
                }
                if (!empty($value['files'])) {
                    $iheup = '<p class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['files']) . ' </p>';
                }
                if (!empty($value['buttom_text'])) {
                    $iheubuttontext = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="' . $styledata[23] . ' iheu-button"> ' . iheu_html_special_charecter($value['buttom_text']) . ' </a>';
                }

                if (empty($value['link'])) {
                    $valuedata = '<div class="iheu-img">
                                                          <img src="' . $value['image'] . '">
                                                    </div>
                                                     <div class="iheu-info"  ' . $backgoundimage . '>
                                                        <div class="iheu-data">
                                                            ' . $iheuh3 . '
                                                            ' . $iheup . '
                                                        </div>
                                                    </div>';
                }
                if (!empty($value['link']) && empty($value['buttom_text'])) {
                    $valuedata = '<a ' . $opennewtab . '  href="' . $value['link'] . '" class="iheutabhover"> 
                                                        <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                        </div>
                                                         <div class="iheu-info"  ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                            </div>
                                                        </div>
                                                     </a>';
                }
                if (!empty($value['link']) && !empty($value['buttom_text'])) {
                    $valuedata = '<div class="iheu-img">
                                                         <img src="' . $value['image'] . '">
                                                     </div>
                                                      <div class="iheu-info"  ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                                ' . $iheubuttontext . '
                                                            </div>
                                                     </div>';
                }

                echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . '">
                                            <div class="image-ultimate-map-' . $styleid . '">
                                                <div class="image-ultimate-map-absulate">
                                                    <div class="image-ultimate-hover image-ultimate-hover-' . $styleid . ' ' . $styledata[85] . '">
                                                            ' . $valuedata . '
                                                    </div>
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
    <?php
}

function iheu_ultimate_oxi_shortcode_general13($styleid, $styledata, $listdata) {

    wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[37] . '|' . $styledata[51] . '|' . $styledata[63] . '');
    ?>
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
                    z-index:1;
                    -webkit-transition: all 0.35s ease-in-out;
                    -moz-transition: all 0.35s ease-in-out;
                    transition: all 0.35s ease-in-out;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data{
                    display: table-cell;
                    <?php echo $styledata[15]; ?>
                    padding: <?php echo $styledata[11]; ?>px; 
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info h3 {
                    font-size: <?php echo $styledata[33]; ?>px;
                    font-weight: <?php echo $styledata[39]; ?>;
                    padding-bottom: <?php echo $styledata[43]; ?>px;
                    margin-bottom: <?php echo $styledata[45]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[37]); ?>;
                    display: inline-block;
                    color: <?php echo $styledata[35]; ?>;
                    <?php
                    if ($styledata[41] == 'yes') {
                        echo ' border-bottom: 1px solid currentColor;';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info p {
                    font-size: <?php echo $styledata[47]; ?>px;
                    font-weight: <?php echo $styledata[53]; ?>;
                    margin-bottom: <?php echo $styledata[55]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    width:100%;
                    float: left;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[51]); ?>;
                    color: <?php echo $styledata[49]; ?>;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button{
                    padding: <?php echo $styledata[73]; ?>px <?php echo $styledata[75]; ?>px;
                    -webkit-border-radius: <?php echo $styledata[71]; ?>px;
                    -moz-border-radius: <?php echo $styledata[71]; ?>px;
                    border-radius: <?php echo $styledata[71]; ?>px;
                    font-weight: <?php echo $styledata[65]; ?>;
                    font-size: <?php echo $styledata[57]; ?>px;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[63]); ?>;
                    background: <?php echo $styledata[61]; ?>;
                    color: <?php echo $styledata[59]; ?>;
                    text-decoration: none;
                    display:table;
                    <?php echo $styledata[77]; ?>
                    <?php
                    if ($styledata[77] == 'float: left ;') {
                        echo 'margin-left : ' . $styledata[79] . 'px';
                    }
                    if ($styledata[77] == 'float: right;') {
                        echo 'margin-right : ' . $styledata[81] . 'px';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button:hover{
                    background: <?php echo $styledata[69]; ?>;
                    color: <?php echo $styledata[67]; ?>;
                }
                <?php echo $styledata[83]; ?>
                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-info{
                    opacity: 1;
                }

            </style>

            <?php
            foreach ($listdata as $value) {
                $backgoundimage = '';
                $opennewtab = '';
                $iheuh3 = '';
                $iheup = '';
                $iheubuttontext = '';
                if (!empty($value['hoverimage'])) {
                    $backgoundimage = 'style="background: linear-gradient( ' . $styledata[13] . ', ' . $styledata[13] . '), url(' . $value['hoverimage'] . ');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
                }
                if ($styledata[17] == '_blank') {
                    $opennewtab = 'target="_blank"';
                }
                if (!empty($value['title'])) {
                    $iheuh3 = '<h3 class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['title']) . ' </h3>';
                }
                if (!empty($value['files'])) {
                    $iheup = '<p class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['files']) . ' </p>';
                }
                if (!empty($value['buttom_text'])) {
                    $iheubuttontext = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="' . $styledata[23] . ' iheu-button"> ' . iheu_html_special_charecter($value['buttom_text']) . ' </a>';
                }

                if (empty($value['link'])) {
                    $valuedata = '<div class="iheu-img">
                                                          <img src="' . $value['image'] . '">
                                                    </div>
                                                     <div class="iheu-info"  ' . $backgoundimage . '>
                                                        <div class="iheu-data">
                                                            ' . $iheuh3 . '
                                                            ' . $iheup . '
                                                        </div>
                                                    </div>';
                }
                if (!empty($value['link']) && empty($value['buttom_text'])) {
                    $valuedata = '<a ' . $opennewtab . '  href="' . $value['link'] . '" class="iheutabhover"> 
                                                        <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                        </div>
                                                         <div class="iheu-info"  ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                            </div>
                                                        </div>
                                                     </a>';
                }
                if (!empty($value['link']) && !empty($value['buttom_text'])) {
                    $valuedata = '<div class="iheu-img">
                                                         <img src="' . $value['image'] . '">
                                                     </div>
                                                      <div class="iheu-info"  ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                                ' . $iheubuttontext . '
                                                            </div>
                                                     </div>';
                }

                echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . '">
                                            <div class="image-ultimate-map-' . $styleid . '">
                                                <div class="image-ultimate-map-absulate">
                                                    <div class="image-ultimate-hover image-ultimate-hover-' . $styleid . '">
                                                            ' . $valuedata . '
                                                    </div>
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
    <?php
}

function iheu_ultimate_oxi_shortcode_general14($styleid, $styledata, $listdata) {

    wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[37] . '|' . $styledata[51] . '|' . $styledata[63] . '');
    ?>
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
                    -webkit-perspective: 900px;
                    -moz-perspective: 900px;
                    perspective: 900px;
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
                    visibility: visible;
                    opacity: 1;
                    -webkit-transition: all 0.4s ease-out;
                    -moz-transition: all 0.4s ease-out;
                    transition: all 0.4s ease-out;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info {
                    background: <?php echo $styledata[13]; ?>;
                    opacity: 0;
                    visibility: hidden;
                    -webkit-transition: all 0.35s ease-in-out 0.3s;
                    -moz-transition: all 0.35s ease-in-out 0.3s;
                    transition: all 0.35s ease-in-out 0.3s;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data{
                    display: table-cell;
                    <?php echo $styledata[15]; ?>
                    padding: <?php echo $styledata[11]; ?>px; 
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info h3 {
                    font-size: <?php echo $styledata[33]; ?>px;
                    font-weight: <?php echo $styledata[39]; ?>;
                    padding-bottom: <?php echo $styledata[43]; ?>px;
                    margin-bottom: <?php echo $styledata[45]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[37]); ?>;
                    display: inline-block;
                    color: <?php echo $styledata[35]; ?>;
                    <?php
                    if ($styledata[41] == 'yes') {
                        echo ' border-bottom: 1px solid currentColor;';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info p {
                    font-size: <?php echo $styledata[47]; ?>px;
                    font-weight: <?php echo $styledata[53]; ?>;
                    margin-bottom: <?php echo $styledata[55]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    width: 100%;
                    float: left;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[51]); ?>;
                    color: <?php echo $styledata[49]; ?>;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button{
                    padding: <?php echo $styledata[73]; ?>px <?php echo $styledata[75]; ?>px;
                    -webkit-border-radius: <?php echo $styledata[71]; ?>px;
                    -moz-border-radius: <?php echo $styledata[71]; ?>px;
                    border-radius: <?php echo $styledata[71]; ?>px;
                    font-weight: <?php echo $styledata[65]; ?>;
                    font-size: <?php echo $styledata[57]; ?>px;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[63]); ?>;
                    background: <?php echo $styledata[61]; ?>;
                    color: <?php echo $styledata[59]; ?>;
                    text-decoration: none;
                    display:table;
                    <?php echo $styledata[77]; ?>
                    <?php
                    if ($styledata[77] == 'float: left ;') {
                        echo 'margin-left : ' . $styledata[79] . 'px';
                    }
                    if ($styledata[77] == 'float: right;') {
                        echo 'margin-right : ' . $styledata[81] . 'px';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button:hover{
                    background: <?php echo $styledata[69]; ?>;
                    color: <?php echo $styledata[67]; ?>;
                }
                <?php echo $styledata[83]; ?>

                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-img{
                    opacity: 0;
                    visibility: hidden;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-info{
                    visibility: visible;
                    opacity: 1;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-img {
                    -webkit-transform: rotateY(0);
                    -moz-transform: rotateY(0);
                    -ms-transform: rotateY(0);
                    -o-transform: rotateY(0);
                    transform: rotateY(0);
                    -webkit-transform-origin: 100% 50%;
                    -moz-transform-origin: 100% 50%;
                    -ms-transform-origin: 100% 50%;
                    -o-transform-origin: 100% 50%;
                    transform-origin: 100% 50%;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-info {
                    -webkit-transform: rotateY(90deg);
                    -moz-transform: rotateY(90deg);
                    -ms-transform: rotateY(90deg);
                    -o-transform: rotateY(90deg);
                    transform: rotateY(90deg);
                    -webkit-transform-origin: 0% 50%;
                    -moz-transform-origin: 0% 50%;
                    -ms-transform-origin: 0% 50%;
                    -o-transform-origin: 0% 50%;
                    transform-origin: 0% 50%;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-touch .iheu-img{
                    -webkit-transform: rotateY(-90deg);
                    -moz-transform: rotateY(-90deg);
                    -ms-transform: rotateY(-90deg);
                    -o-transform: rotateY(-90deg);
                    transform: rotateY(-90deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.left_to_right .iheu-touch .iheu-info{
                    -webkit-transform: rotateY(0);
                    -moz-transform: rotateY(0);
                    -ms-transform: rotateY(0);
                    -o-transform: rotateY(0);
                    transform: rotateY(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-img {
                    -webkit-transform: rotateY(0);
                    -moz-transform: rotateY(0);
                    -ms-transform: rotateY(0);
                    -o-transform: rotateY(0);
                    transform: rotateY(0);
                    -webkit-transform-origin: 0% 50%;
                    -moz-transform-origin: 0% 50%;
                    -ms-transform-origin: 0% 50%;
                    -o-transform-origin: 0% 50%;
                    transform-origin: 0% 50%;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-info {
                    -webkit-transform: rotateY(-90deg);
                    -moz-transform: rotateY(-90deg);
                    -ms-transform: rotateY(-90deg);
                    -o-transform: rotateY(-90deg);
                    transform: rotateY(-90deg);
                    -webkit-transform-origin: 100% 50%;
                    -moz-transform-origin: 100% 50%;
                    -ms-transform-origin: 100% 50%;
                    -o-transform-origin: 100% 50%;
                    transform-origin: 100% 50%;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-touch .iheu-img{
                    -webkit-transform: rotateY(90deg);
                    -moz-transform: rotateY(90deg);
                    -ms-transform: rotateY(90deg);
                    -o-transform: rotateY(90deg);
                    transform: rotateY(90deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.right_to_left .iheu-touch .iheu-info{
                    -webkit-transform: rotateY(0);
                    -moz-transform: rotateY(0);
                    -ms-transform: rotateY(0);
                    -o-transform: rotateY(0);
                    transform: rotateY(0);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-img {
                    -webkit-transform: rotateX(0);
                    -moz-transform: rotateX(0);
                    -ms-transform: rotateX(0);
                    -o-transform: rotateX(0);
                    transform: rotateX(0);
                    -webkit-transform-origin: 50% 100%;
                    -moz-transform-origin: 50% 100%;
                    -ms-transform-origin: 50% 100%;
                    -o-transform-origin: 50% 100%;
                    transform-origin: 50% 100%;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-info {
                    -webkit-transform: rotateX(-90deg);
                    -moz-transform: rotateX(-90deg);
                    -ms-transform: rotateX(-90deg);
                    -o-transform: rotateX(-90deg);
                    transform: rotateX(-90deg);
                    -webkit-transform-origin: 50% 0;
                    -moz-transform-origin: 50% 0;
                    -ms-transform-origin: 50% 0;
                    -o-transform-origin: 50% 0;
                    transform-origin: 50% 0;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-touch .iheu-img{
                    -webkit-transform: rotateX(90deg);
                    -moz-transform: rotateX(90deg);
                    -ms-transform: rotateX(90deg);
                    -o-transform: rotateX(90deg);
                    transform: rotateX(90deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.top_to_bottom .iheu-touch .iheu-info{
                    -webkit-transform: rotateX(0);
                    -moz-transform: rotateX(0);
                    -ms-transform: rotateX(0);
                    -o-transform: rotateX(0);
                    transform: rotateX(0);
                }

                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-img {
                    -webkit-transform: rotateX(0);
                    -moz-transform: rotateX(0);
                    -ms-transform: rotateX(0);
                    -o-transform: rotateX(0);
                    transform: rotateX(0);
                    -webkit-transform-origin: 50% 0;
                    -moz-transform-origin: 50% 0;
                    -ms-transform-origin: 50% 0;
                    -o-transform-origin: 50% 0;
                    transform-origin: 50% 0;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-info {
                    -webkit-transform: rotateX(90deg);
                    -moz-transform: rotateX(90deg);
                    -ms-transform: rotateX(90deg);
                    -o-transform: rotateX(90deg);
                    transform: rotateX(90deg);
                    -webkit-transform-origin: 50% 100%;
                    -moz-transform-origin: 50% 100%;
                    -ms-transform-origin: 50% 100%;
                    -o-transform-origin: 50% 100%;
                    transform-origin: 50% 100%;
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-touch .iheu-img{
                    -webkit-transform: rotateX(-90deg);
                    -moz-transform: rotateX(-90deg);
                    -ms-transform: rotateX(-90deg);
                    -o-transform: rotateX(-90deg);
                    transform: rotateX(-90deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?>.bottom_to_top .iheu-touch .iheu-info{
                    -webkit-transform: rotateX(0);
                    -moz-transform: rotateX(0);
                    -ms-transform: rotateX(0);
                    -o-transform: rotateX(0);
                    transform: rotateX(0);
                }
            </style>

            <?php
            foreach ($listdata as $value) {
                $backgoundimage = '';
                $opennewtab = '';
                $iheuh3 = '';
                $iheup = '';
                $iheubuttontext = '';
                if (!empty($value['hoverimage'])) {
                    $backgoundimage = 'style="background: linear-gradient( ' . $styledata[13] . ', ' . $styledata[13] . '), url(' . $value['hoverimage'] . ');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
                }
                if ($styledata[17] == '_blank') {
                    $opennewtab = 'target="_blank"';
                }
                if (!empty($value['title'])) {
                    $iheuh3 = '<h3 class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['title']) . ' </h3>';
                }
                if (!empty($value['files'])) {
                    $iheup = '<p class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['files']) . ' </p>';
                }
                if (!empty($value['buttom_text'])) {
                    $iheubuttontext = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="' . $styledata[23] . ' iheu-button"> ' . iheu_html_special_charecter($value['buttom_text']) . ' </a>';
                }

                if (empty($value['link'])) {
                    $valuedata = '<div class="iheu-img">
                                                          <img src="' . $value['image'] . '">
                                                    </div>
                                                     <div class="iheu-info"  ' . $backgoundimage . '>
                                                        <div class="iheu-data">
                                                            ' . $iheuh3 . '
                                                            ' . $iheup . '
                                                        </div>
                                                    </div>';
                }
                if (!empty($value['link']) && empty($value['buttom_text'])) {
                    $valuedata = '<a ' . $opennewtab . '  href="' . $value['link'] . '" class="iheutabhover"> 
                                                        <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                        </div>
                                                         <div class="iheu-info"  ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                            </div>
                                                        </div>
                                                     </a>';
                }
                if (!empty($value['link']) && !empty($value['buttom_text'])) {
                    $valuedata = '<div class="iheu-img">
                                                         <img src="' . $value['image'] . '">
                                                     </div>
                                                      <div class="iheu-info"  ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                                ' . $iheubuttontext . '
                                                            </div>
                                                     </div>';
                }

                echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . '">
                                            <div class="image-ultimate-map-' . $styleid . '">
                                                <div class="image-ultimate-map-absulate">
                                                    <div class="image-ultimate-hover image-ultimate-hover-' . $styleid . ' ' . $styledata[85] . '">
                                                            ' . $valuedata . '
                                                    </div>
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
    <?php
}

function iheu_ultimate_oxi_shortcode_general15($styleid, $styledata, $listdata) {

    wp_enqueue_script('iheu-viewportchecker', plugins_url('public/viewportchecker.js', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[37] . '|' . $styledata[51] . '|' . $styledata[63] . '');
    ?>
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
                    opacity: 1;
                    visibility: visible;
                    -webkit-transform: scale(1) rotate(0);
                    -moz-transform: scale(1) rotate(0);
                    -ms-transform: scale(1) rotate(0);
                    -o-transform: scale(1) rotate(0);
                    transform: scale(1) rotate(0);
                    -webkit-transition: all 0.35s ease-in-out;
                    -moz-transition: all 0.35s ease-in-out;
                    transition: all 0.35s ease-in-out;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info {
                    background: <?php echo $styledata[13]; ?>;
                    opacity: 0;
                    visibility: hidden;
                    -webkit-transform: scale(0.5) rotate(-720deg);
                    -moz-transform: scale(0.5) rotate(-720deg);
                    -ms-transform: scale(0.5) rotate(-720deg);
                    -o-transform: scale(0.5) rotate(-720deg);
                    transform: scale(0.5) rotate(-720deg);
                    -webkit-transition: all 0.35s ease-in-out 0.3s;
                    -moz-transition: all 0.35s ease-in-out 0.3s;
                    transition: all 0.35s ease-in-out 0.3s;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info .iheu-data{
                    display: table-cell;
                    <?php echo $styledata[15]; ?>
                    padding: <?php echo $styledata[11]; ?>px; 
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info h3 {
                    font-size: <?php echo $styledata[33]; ?>px;
                    font-weight: <?php echo $styledata[39]; ?>;
                    padding-bottom: <?php echo $styledata[43]; ?>px;
                    margin-bottom: <?php echo $styledata[45]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[37]); ?>;
                    display: inline-block;
                    color: <?php echo $styledata[35]; ?>;
                    <?php
                    if ($styledata[41] == 'yes') {
                        echo ' border-bottom: 1px solid currentColor;';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-info p {
                    font-size: <?php echo $styledata[47]; ?>px;
                    font-weight: <?php echo $styledata[53]; ?>;
                    margin-bottom: <?php echo $styledata[55]; ?>px;
                    margin-top: 0;
                    line-height: 120%;
                    width: 100%;
                    float: left;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[51]); ?>;
                    color: <?php echo $styledata[49]; ?>;
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button{
                    padding: <?php echo $styledata[73]; ?>px <?php echo $styledata[75]; ?>px;
                    -webkit-border-radius: <?php echo $styledata[71]; ?>px;
                    -moz-border-radius: <?php echo $styledata[71]; ?>px;
                    border-radius: <?php echo $styledata[71]; ?>px;
                    font-weight: <?php echo $styledata[65]; ?>;
                    font-size: <?php echo $styledata[57]; ?>px;
                    font-family: <?php echo iheu_font_familly_special_charecter($styledata[63]); ?>;
                    background: <?php echo $styledata[61]; ?>;
                    color: <?php echo $styledata[59]; ?>;
                    text-decoration: none;
                    display:table;
                    <?php echo $styledata[77]; ?>
                    <?php
                    if ($styledata[77] == 'float: left ;') {
                        echo 'margin-left : ' . $styledata[79] . 'px';
                    }
                    if ($styledata[77] == 'float: right;') {
                        echo 'margin-right : ' . $styledata[81] . 'px';
                    }
                    ?>
                }
                .image-ultimate-hover-<?php echo $styleid; ?> a.iheu-button:hover{
                    background: <?php echo $styledata[69]; ?>;
                    color: <?php echo $styledata[67]; ?>;
                }
                <?php echo $styledata[83]; ?>
                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-img,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-img{
                    opacity: 0;
                    visibility: hidden;
                    -webkit-transform: scale(0.5) rotate(720deg);
                    -moz-transform: scale(0.5) rotate(720deg);
                    -ms-transform: scale(0.5) rotate(720deg);
                    -o-transform: scale(0.5) rotate(720deg);
                    transform: scale(0.5) rotate(720deg);
                }
                .image-ultimate-hover-<?php echo $styleid; ?>:hover .iheu-info,
                .image-ultimate-hover-<?php echo $styleid; ?> .iheu-touch .iheu-info{
                    opacity: 1;
                    visibility: visible;
                    -webkit-transform: scale(1) rotate(0);
                    -moz-transform: scale(1) rotate(0);
                    -ms-transform: scale(1) rotate(0);
                    -o-transform: scale(1) rotate(0);
                    transform: scale(1) rotate(0);
                }
            </style>
            <?php
            foreach ($listdata as $value) {
                $backgoundimage = '';
                $opennewtab = '';
                $iheuh3 = '';
                $iheup = '';
                $iheubuttontext = '';
                if (!empty($value['hoverimage'])) {
                    $backgoundimage = 'style="background: linear-gradient( ' . $styledata[13] . ', ' . $styledata[13] . '), url(' . $value['hoverimage'] . ');-moz-background-size: 100% 100%;-o-background-size: 100% 100%; background-size: 100% 100%;"';
                }
                if ($styledata[17] == '_blank') {
                    $opennewtab = 'target="_blank"';
                }
                if (!empty($value['title'])) {
                    $iheuh3 = '<h3 class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['title']) . ' </h3>';
                }
                if (!empty($value['files'])) {
                    $iheup = '<p class="' . $styledata[23] . '"> ' . iheu_html_special_charecter($value['files']) . ' </p>';
                }
                if (!empty($value['buttom_text'])) {
                    $iheubuttontext = '<a ' . $opennewtab . ' href="' . $value['link'] . '" class="' . $styledata[23] . ' iheu-button"> ' . iheu_html_special_charecter($value['buttom_text']) . ' </a>';
                }

                if (empty($value['link'])) {
                    $valuedata = '<div class="iheu-img">
                                                          <img src="' . $value['image'] . '">
                                                    </div>
                                                     <div class="iheu-info"  ' . $backgoundimage . '>
                                                        <div class="iheu-data">
                                                            ' . $iheuh3 . '
                                                            ' . $iheup . '
                                                        </div>
                                                    </div>';
                }
                if (!empty($value['link']) && empty($value['buttom_text'])) {
                    $valuedata = '<a ' . $opennewtab . '  href="' . $value['link'] . '" class="iheutabhover"> 
                                                        <div class="iheu-img">
                                                             <img src="' . $value['image'] . '">
                                                        </div>
                                                         <div class="iheu-info"  ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                            </div>
                                                        </div>
                                                     </a>';
                }
                if (!empty($value['link']) && !empty($value['buttom_text'])) {
                    $valuedata = '<div class="iheu-img">
                                                         <img src="' . $value['image'] . '">
                                                     </div>
                                                      <div class="iheu-info"  ' . $backgoundimage . '>
                                                            <div class="iheu-data">
                                                                ' . $iheuh3 . '
                                                                ' . $iheup . '
                                                                ' . $iheubuttontext . '
                                                            </div>
                                                     </div>';
                }
                echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . '">
                                            <div class="image-ultimate-map-' . $styleid . '">
                                                <div class="image-ultimate-map-absulate">
                                                    <div class="image-ultimate-hover image-ultimate-hover-' . $styleid . '">
                                                            ' . $valuedata . '
                                                    </div>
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
    <?php
}

function iheu_ultimate_oxi_shortcode_styleall($styledata, $listdata, $styleid) {

    echo '<div class="image-ultimate-container"> 
        <div class="image-ultimate-row">';
    foreach ($listdata as $value) {

        if ($value['title'] != '') {
            $valuetitle = '<h3>' . iheu_html_special_charecter($value['title']) . '</h3>';
        }
        if ($value['files']) {
            $valuedesc = '<p>' . iheu_html_special_charecter($value['files']) . '</p>';
        }
        $valueurl = $value['link'];

        if ($value['link'] == '') {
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

        echo '<div class="' . $styledata[1] . ' image-ultimate-hover-padding-' . $styleid . '">
                                               
                                                <div class="image-ultimate-map-' . $styleid . '">
                                                    <div class="image-ultimate-map-absulate">
                                                        <div class="image-ultimate-hover-' . $styleid . '  ' . $styledata[79] . '">
                                                          ' . $valuedata . ' 
                                                        </div> 
                                                    </div>
                                                </div>  
                                            </div>';
    }
    echo '</div>
    </div>';
}

function iheu_ultimate_oxi_shortcode_style1($data) {
    $styleid = (int) $data;
    global $wpdb;
    $table_name = $wpdb->prefix . 'image_hover_ultimate_style';
    $table_list = $wpdb->prefix . 'image_hover_ultimate_list';
    $style = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d ", $styleid), ARRAY_A);
    $styledata = explode("|", $style['css']);
    $listdata = $wpdb->get_results($wpdb->prepare("SELECT * FROM $table_list WHERE styleid = %d ORDER by id ASC ", $styleid), ARRAY_A);
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[27] . '|' . $styledata[45] . '|' . $styledata[49] . '');
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    ?>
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
            width: 100%;
            box-shadow: 0 0 <?php echo $styledata[19]; ?>px <?php echo $styledata[21]; ?>;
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
            bottom: 0;
            left: 0;
            box-shadow: 0 0 <?php echo $styledata[19]; ?>px <?php echo $styledata[21]; ?>;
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
            transition:0.5s
        }

        .image-ultimate-hover-<?php echo $styleid; ?> .hover-img {
            -webkit-transition: all 0.5s ease;
            -moz-transition: all 0.5s ease;
            -o-transition: all 0.5s ease;
            -ms-transition: all 0.5s ease;
            transition: all 0.5s ease;
        }
        .image-ultimate-hover-<?php echo $styleid; ?> a:hover .hover-img, .image-ultimate-hover-<?php echo $styleid; ?>:hover .hover-img {
            -webkit-transform: rotate(-20deg);
            -moz-transform: rotate(-20deg);
            -o-transform: rotate(-20deg);
            -ms-transform: rotate(-20deg);
            transform: rotate(-20deg);
        }
    <?php echo $styledata[77]; ?>
    </style>

    <?php
    iheu_ultimate_oxi_shortcode_styleall($styledata, $listdata, $styleid);
}

function iheu_ultimate_oxi_shortcode_style2($data) {
    $styleid = (int) $data;
    global $wpdb;
    $table_name = $wpdb->prefix . 'image_hover_ultimate_style';
    $table_list = $wpdb->prefix . 'image_hover_ultimate_list';
    $style = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d ", $styleid), ARRAY_A);
    $styledata = explode("|", $style['css']);
    $listdata = $wpdb->get_results($wpdb->prepare("SELECT * FROM $table_list WHERE styleid = %d ORDER by id ASC ", $styleid), ARRAY_A);
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[27] . '|' . $styledata[45] . '|' . $styledata[49] . '');
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    ?>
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
            width: 100%;
            box-shadow: 0 0 <?php echo $styledata[19]; ?>px <?php echo $styledata[21]; ?>;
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
            box-shadow: inset 0 0 0 <?php echo $styledata[15]; ?>px <?php echo $styledata[17]; ?> ;
            z-index: 1; 
        }
        .image-ultimate-hover-<?php echo $styleid; ?> .image-ultimate-info{
            position: absolute;
            opacity: 0;
            -webkit-backface-visibility: hidden;
            backface-visibility: hidden;
            background: <?php echo $styledata[13]; ?>;
            top: 0;
            bottom: 0;
            box-shadow: 0 0 <?php echo $styledata[19]; ?>px <?php echo $styledata[21]; ?>;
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
            transition:0.5s
        }

        .image-ultimate-hover-<?php echo $styleid; ?> .hover-img {
            -webkit-transition: all 0.5s ease;
            -moz-transition: all 0.5s ease;
            -o-transition: all 0.5s ease;
            -ms-transition: all 0.5s ease;
            transition: all 0.5s ease;
        }
        .image-ultimate-hover-<?php echo $styleid; ?> a:hover .hover-img, .image-ultimate-hover-<?php echo $styleid; ?>:hover .hover-img {
            opacity: 0;
            content:'';
            position: absolute;
            top: 0%;
            left: 0%;
            width: 0%;
            height: 10%;
            background: rgba(255,255,255,0.3);
            border-radius: 5px;
            transition: all 2s ease;
        }
    <?php echo $styledata[77]; ?>
    </style>

    <?php
    iheu_ultimate_oxi_shortcode_styleall($styledata, $listdata, $styleid);
}

function iheu_ultimate_oxi_shortcode_style3($data) {
    $styleid = (int) $data;
    global $wpdb;
    $table_name = $wpdb->prefix . 'image_hover_ultimate_style';
    $table_list = $wpdb->prefix . 'image_hover_ultimate_list';
    $style = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d ", $styleid), ARRAY_A);
    $styledata = explode("|", $style['css']);
    $listdata = $wpdb->get_results($wpdb->prepare("SELECT * FROM $table_list WHERE styleid = %d ORDER by id ASC ", $styleid), ARRAY_A);
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[27] . '|' . $styledata[45] . '|' . $styledata[49] . '');
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    ?>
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
            width: 100%;
            height: 100%;
            box-shadow: 0 0 <?php echo $styledata[19]; ?>px <?php echo $styledata[21]; ?>;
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
            bottom: 0;
            left: 0;
            box-shadow: 0 0 <?php echo $styledata[19]; ?>px <?php echo $styledata[21]; ?>;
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
            transition:0.5s
        }

        .image-ultimate-hover-<?php echo $styleid; ?> .hover-img {
            -webkit-transition: all 0.5s ease;
            -moz-transition: all 0.5s ease;
            -o-transition: all 0.5s ease;
            -ms-transition: all 0.5s ease;
            transition: all 0.5s ease;
        }
        .image-ultimate-hover-<?php echo $styleid; ?> a:hover .hover-img, .image-ultimate-hover-<?php echo $styleid; ?>:hover .hover-img {
            -webkit-transform: rotate(360deg);
            -moz-transform: rotate(360deg);
            -o-transform: rotate(360deg);
            -ms-transform: rotate(360deg);
            transform: rotate(360deg);
        }
    <?php echo $styledata[77]; ?>
    </style>

    <?php
    iheu_ultimate_oxi_shortcode_styleall($styledata, $listdata, $styleid);
}

function iheu_ultimate_oxi_shortcode_style4($data) {
    $styleid = (int) $data;
    global $wpdb;
    $table_name = $wpdb->prefix . 'image_hover_ultimate_style';
    $table_list = $wpdb->prefix . 'image_hover_ultimate_list';
    $style = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d ", $styleid), ARRAY_A);
    $styledata = explode("|", $style['css']);
    $listdata = $wpdb->get_results($wpdb->prepare("SELECT * FROM $table_list WHERE styleid = %d ORDER by id ASC ", $styleid), ARRAY_A);
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[27] . '|' . $styledata[45] . '|' . $styledata[49] . '');
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    ?>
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
            width: 100%;
            height: 100%;
            box-shadow: 0 0 <?php echo $styledata[19]; ?>px <?php echo $styledata[21]; ?>;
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
            bottom: 0;
            left: 0;
            box-shadow: 0 0 <?php echo $styledata[19]; ?>px <?php echo $styledata[21]; ?>;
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
            opacity: 1;
            z-index: 2;
        }
        .image-ultimate-hover-<?php echo $styleid; ?> a:hover .image-ultimate-info, .image-ultimate-hover-<?php echo $styleid; ?>:hover .image-ultimate-info {
            visibility: visible;
            opacity: 1;
            transition:0.5s
        }

        .image-ultimate-hover-<?php echo $styleid; ?> .hover-img {
            -webkit-transition: all 0.5s ease;
            -moz-transition: all 0.5s ease;
            -o-transition: all 0.5s ease;
            -ms-transition: all 0.5s ease;
            transition: all 0.5s ease;
            -webkit-transform-origin: 50% 0;
            -moz-transform-origin: 50% 0;
            -ms-transform-origin: 50% 0;
            -o-transform-origin: 50% 0;
            transform-origin: 50% 0;
        }
        .image-ultimate-hover-<?php echo $styleid; ?> a:hover .hover-img, .image-ultimate-hover-<?php echo $styleid; ?>:hover .hover-img {
            -webkit-transform: rotate3d(1, 0, 0, 180deg);
            -moz-transform: rotate3d(1, 0, 0, 180deg);
            -ms-transform: rotate3d(1, 0, 0, 180deg);
            -o-transform: rotate3d(1, 0, 0, 180deg);
            transform: rotate3d(1, 0, 0, 180deg);
        }
    <?php echo $styledata[77]; ?>
    </style>

    <?php
    iheu_ultimate_oxi_shortcode_styleall($styledata, $listdata, $styleid);
}

function iheu_ultimate_oxi_shortcode_style5($data) {
    $styleid = (int) $data;
    global $wpdb;
    $table_name = $wpdb->prefix . 'image_hover_ultimate_style';
    $table_list = $wpdb->prefix . 'image_hover_ultimate_list';
    $style = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d ", $styleid), ARRAY_A);
    $styledata = explode("|", $style['css']);
    $listdata = $wpdb->get_results($wpdb->prepare("SELECT * FROM $table_list WHERE styleid = %d ORDER by id ASC ", $styleid), ARRAY_A);
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[27] . '|' . $styledata[45] . '|' . $styledata[49] . '');
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    ?>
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
            width: 100%;
            box-shadow: 0 0 <?php echo $styledata[19]; ?>px <?php echo $styledata[21]; ?>;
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
            bottom: 0;
            left: 0;
            box-shadow: 0 0 <?php echo $styledata[19]; ?>px <?php echo $styledata[21]; ?>;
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
            opacity: 1;
            z-index: 2;
        }
        .image-ultimate-hover-<?php echo $styleid; ?> a:hover .image-ultimate-info, .image-ultimate-hover-<?php echo $styleid; ?>:hover .image-ultimate-info {
            visibility: visible;
            opacity: 1;
            transition:0.5s
        }

        .image-ultimate-hover-<?php echo $styleid; ?> .hover-img {
            -webkit-transition: all 0.5s ease;
            -moz-transition: all 0.5s ease;
            -o-transition: all 0.5s ease;
            -ms-transition: all 0.5s ease;
            transition: all 0.5s ease;
            -webkit-transform-origin: 50% 100%;
            -moz-transform-origin: 50% 100%;
            -ms-transform-origin: 50% 100%;
            -o-transform-origin: 50% 100%;
            transform-origin: 50% 100%;
        }
        .image-ultimate-hover-<?php echo $styleid; ?> a:hover .hover-img, .image-ultimate-hover-<?php echo $styleid; ?>:hover .hover-img {
            -webkit-transform: rotate3d(1, 0, 0, -180deg);
            -moz-transform: rotate3d(1, 0, 0, -180deg);
            -ms-transform: rotate3d(1, 0, 0, -180deg);
            -o-transform: rotate3d(1, 0, 0, -180deg);
            transform: rotate3d(1, 0, 0, -180deg);
        }
    <?php echo $styledata[77]; ?>
    </style>
    <?php
    iheu_ultimate_oxi_shortcode_styleall($styledata, $listdata, $styleid);
}

function iheu_ultimate_oxi_shortcode_style6($data) {
    $styleid = (int) $data;
    global $wpdb;
    $table_name = $wpdb->prefix . 'image_hover_ultimate_style';
    $table_list = $wpdb->prefix . 'image_hover_ultimate_list';
    $style = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d ", $styleid), ARRAY_A);
    $styledata = explode("|", $style['css']);
    $listdata = $wpdb->get_results($wpdb->prepare("SELECT * FROM $table_list WHERE styleid = %d ORDER by id ASC ", $styleid), ARRAY_A);
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[27] . '|' . $styledata[45] . '|' . $styledata[49] . '');
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    ?>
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
            width: 100%;
            box-shadow: 0 0 <?php echo $styledata[19]; ?>px <?php echo $styledata[21]; ?>;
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
            bottom: 0;
            box-shadow: 0 0 <?php echo $styledata[19]; ?>px <?php echo $styledata[21]; ?>;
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
            opacity: 1;
            z-index: 2;
        }
        .image-ultimate-hover-<?php echo $styleid; ?> a:hover .image-ultimate-info, .image-ultimate-hover-<?php echo $styleid; ?>:hover .image-ultimate-info {
            visibility: visible;
            opacity: 1;
            transition:0.5s
        }

        .image-ultimate-hover-<?php echo $styleid; ?> .hover-img {
            -webkit-transition: all 0.5s ease;
            -moz-transition: all 0.5s ease;
            -o-transition: all 0.5s ease;
            -ms-transition: all 0.5s ease;
            transition: all 0.5s ease;
            -webkit-transform-origin: 100% 50%;
            -moz-transform-origin: 100% 50%;
            -ms-transform-origin: 100% 50%;
            -o-transform-origin: 100% 50%;
            transform-origin: 100% 50%;
        }
        .image-ultimate-hover-<?php echo $styleid; ?> a:hover .hover-img, .image-ultimate-hover-<?php echo $styleid; ?>:hover .hover-img {
            -webkit-transform: rotate3d(0, 1, 0, 180deg);
            -moz-transform: rotate3d(0, 1, 0, 180deg);
            -ms-transform: rotate3d(0, 1, 0, 180deg);
            -o-transform: rotate3d(0, 1, 0, 180deg);
            transform: rotate3d(0, 1, 0, 180deg);
        }
    <?php echo $styledata[77]; ?>
    </style>
    <?php
    iheu_ultimate_oxi_shortcode_styleall($styledata, $listdata, $styleid);
}

function iheu_ultimate_oxi_shortcode_style7($data) {
    $styleid = (int) $data;
    global $wpdb;
    $table_name = $wpdb->prefix . 'image_hover_ultimate_style';
    $table_list = $wpdb->prefix . 'image_hover_ultimate_list';
    $style = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d ", $styleid), ARRAY_A);
    $styledata = explode("|", $style['css']);
    $listdata = $wpdb->get_results($wpdb->prepare("SELECT * FROM $table_list WHERE styleid = %d ORDER by id ASC ", $styleid), ARRAY_A);
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[27] . '|' . $styledata[45] . '|' . $styledata[49] . '');
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    ?>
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
            bottom: 0;
            left: 0;
            box-shadow: 0 0 <?php echo $styledata[19]; ?>px <?php echo $styledata[21]; ?>;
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
            opacity: 1;
            z-index: 2;
        }
        .image-ultimate-hover-<?php echo $styleid; ?> a:hover .image-ultimate-info, .image-ultimate-hover-<?php echo $styleid; ?>:hover .image-ultimate-info {
            visibility: visible;
            opacity: 1;
            transition:0.5s
        }

        .image-ultimate-hover-<?php echo $styleid; ?> .hover-img {
            -webkit-transition: all 0.5s ease;
            -moz-transition: all 0.5s ease;
            -o-transition: all 0.5s ease;
            -ms-transition: all 0.5s ease;
            transition: all 0.5s ease;
            -webkit-transform-origin: 0% 50%;
            -moz-transform-origin: 0% 50%;
            -ms-transform-origin: 0% 50%;
            -o-transform-origin: 0% 50%;
            transform-origin: 0% 50%;
        }
        .image-ultimate-hover-<?php echo $styleid; ?> a:hover .hover-img, .image-ultimate-hover-<?php echo $styleid; ?>:hover .hover-img {
            -webkit-transform: rotate3d(0, 1, 0, -180deg);
            -moz-transform: rotate3d(0, 1, 0, -180deg);
            -ms-transform: rotate3d(0, 1, 0, -180deg);
            -o-transform: rotate3d(0, 1, 0, -180deg);
            transform: rotate3d(0, 1, 0, -180deg);
        }
    <?php echo $styledata[77]; ?>
    </style>
    <?php
    iheu_ultimate_oxi_shortcode_styleall($styledata, $listdata, $styleid);
}

function iheu_ultimate_oxi_shortcode_style8($data) {
    $styleid = (int) $data;
    global $wpdb;
    $table_name = $wpdb->prefix . 'image_hover_ultimate_style';
    $table_list = $wpdb->prefix . 'image_hover_ultimate_list';
    $style = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d ", $styleid), ARRAY_A);
    $styledata = explode("|", $style['css']);
    $listdata = $wpdb->get_results($wpdb->prepare("SELECT * FROM $table_list WHERE styleid = %d ORDER by id ASC ", $styleid), ARRAY_A);
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[27] . '|' . $styledata[45] . '|' . $styledata[49] . '');
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    ?>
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
            box-shadow: 0 0 <?php echo $styledata[19]; ?>px <?php echo $styledata[21]; ?>;
            position: relative;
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
            bottom: 0;
            box-shadow: 0 0 <?php echo $styledata[19]; ?>px <?php echo $styledata[21]; ?>;
            left: 0;
            right: 0
        }
        .image-ultimate-hover-<?php echo $styleid; ?> .image-ultimate-info h3{
            color: <?php echo $styledata[25]; ?>;
            font-size: <?php echo $styledata[23]; ?>px;
            position: relative;
            padding: <?php echo $styledata[35]; ?>% 10% <?php echo $styledata[37]; ?>%;
            text-shadow: 0 0 1px <?php echo $styledata[39]; ?>, 0 1px 2px rgba(0, 0, 0, 0.3);
            font-family: <?php echo $styledata[27]; ?>;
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
            font-family: <?php echo $styledata[45]; ?>;
        }
        .image-ultimate-hover-<?php echo $styleid; ?> a.image-ultimate-button{
            padding: <?php echo $styledata[67]; ?>px <?php echo $styledata[69]; ?>px;
            border-radius: 5px;
            text-align: center;
            font-size: <?php echo $styledata[53]; ?>px;
            font-family: <?php echo $styledata[59]; ?>;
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
            transition:0.5s
        }

        .image-ultimate-hover-<?php echo $styleid; ?> .hover-img {
            margin-top: 0px;
            -webkit-transition: margin 1s ease;
            -moz-transition: margin 1s ease;
            -o-transition: margin 1s ease;
            -ms-transition: margin 1s ease;
            transition: margin 1s ease;
        }
        .image-ultimate-hover-<?php echo $styleid; ?> a:hover .hover-img, .image-ultimate-hover-<?php echo $styleid; ?>:hover .hover-img {
            margin-top: -25%;
        }
    <?php echo $styledata[77]; ?>
    </style>
    <?php
    iheu_ultimate_oxi_shortcode_styleall($styledata, $listdata, $styleid);
}

function iheu_ultimate_oxi_shortcode_style9($data) {
    $styleid = (int) $data;
    global $wpdb;
    $table_name = $wpdb->prefix . 'image_hover_ultimate_style';
    $table_list = $wpdb->prefix . 'image_hover_ultimate_list';
    $style = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d ", $styleid), ARRAY_A);
    $styledata = explode("|", $style['css']);
    $listdata = $wpdb->get_results($wpdb->prepare("SELECT * FROM $table_list WHERE styleid = %d ORDER by id ASC ", $styleid), ARRAY_A);
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[27] . '|' . $styledata[45] . '|' . $styledata[49] . '');
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    ?>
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
            box-shadow: 0 0 <?php echo $styledata[19]; ?>px <?php echo $styledata[21]; ?>;
            position: relative;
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
            bottom: 0;
            box-shadow: 0 0 <?php echo $styledata[19]; ?>px <?php echo $styledata[21]; ?>;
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
            transition:0.5s
        }

        .image-ultimate-hover-<?php echo $styleid; ?> .hover-img {
            -webkit-transition: all 0.5s ease;
            -moz-transition: all 0.5s ease;
            -o-transition: all 0.5s ease;
            -ms-transition: all 0.5s ease;
            transition: all 0.5s ease;
        }
        .image-ultimate-hover-<?php echo $styleid; ?> a:hover .hover-img, .image-ultimate-hover-<?php echo $styleid; ?>:hover .hover-img {

        }
    <?php echo $styledata[77]; ?>
    </style>
    <?php
    iheu_ultimate_oxi_shortcode_styleall($styledata, $listdata, $styleid);
}

function iheu_ultimate_oxi_shortcode_style10($data) {
    $styleid = (int) $data;
    global $wpdb;
    $table_name = $wpdb->prefix . 'image_hover_ultimate_style';
    $table_list = $wpdb->prefix . 'image_hover_ultimate_list';
    $style = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d ", $styleid), ARRAY_A);
    $styledata = explode("|", $style['css']);
    $listdata = $wpdb->get_results($wpdb->prepare("SELECT * FROM $table_list WHERE styleid = %d ORDER by id ASC ", $styleid), ARRAY_A);
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[27] . '|' . $styledata[45] . '|' . $styledata[49] . '');
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    ?>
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
            bottom: 0;
            box-shadow: 0 0 <?php echo $styledata[19]; ?>px <?php echo $styledata[21]; ?>;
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
            transition:0.5s
        }

        .image-ultimate-hover-<?php echo $styleid; ?> .hover-img {
            -webkit-transition: all 0.5s ease;
            -moz-transition: all 0.5s ease;
            -o-transition: all 0.5s ease;
            -ms-transition: all 0.5s ease;
            transition: all 0.5s ease;
            opacity: 1;
            transform: translateY(0%) translateX(0%) scale(1);
        }
        .image-ultimate-hover-<?php echo $styleid; ?> a:hover .hover-img, .image-ultimate-hover-<?php echo $styleid; ?>:hover .hover-img {
            top: 50%;
            left: 50%;
            background: transparent;
            opacity: 0;
            transform: translateY(-50%) translateX(-50%) scale(0.25);
        }
    <?php echo $styledata[77]; ?>
    </style>
    <?php
    iheu_ultimate_oxi_shortcode_styleall($styledata, $listdata, $styleid);
}

function iheu_ultimate_oxi_shortcode_style11($data) {
    $styleid = (int) $data;
    global $wpdb;
    $table_name = $wpdb->prefix . 'image_hover_ultimate_style';
    $table_list = $wpdb->prefix . 'image_hover_ultimate_list';
    $style = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d ", $styleid), ARRAY_A);
    $styledata = explode("|", $style['css']);
    $listdata = $wpdb->get_results($wpdb->prepare("SELECT * FROM $table_list WHERE styleid = %d ORDER by id ASC ", $styleid), ARRAY_A);
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[27] . '|' . $styledata[45] . '|' . $styledata[49] . '');
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    ?>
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
            width: 100%;
            height: 100%;
            box-shadow: 0 0 <?php echo $styledata[19]; ?>px <?php echo $styledata[21]; ?>;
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
            transition:0.5s
        }

        .image-ultimate-hover-<?php echo $styleid; ?> .hover-img {
            -webkit-transition: all 0.5s ease;
            -moz-transition: all 0.5s ease;
            -o-transition: all 0.5s ease;
            -ms-transition: all 0.5s ease;
            transition: all 0.5s ease;
        }
        .image-ultimate-hover-<?php echo $styleid; ?> a:hover .hover-img, .image-ultimate-hover-<?php echo $styleid; ?>:hover .hover-img {
            position: absolute;
            top: 50%; left: 50%;
            margin: -30% 0 0 -30%;
            animation: rotation ease-in-out 2s infinite;
        }
        @keyframes rotation {
            0% {transform: rotate(0deg);}
            20% {transform: rotate(360deg);}
            100% {transform: rotate(360deg);}
        }
    <?php echo $styledata[77]; ?>
    </style>
    <?php
    iheu_ultimate_oxi_shortcode_styleall($styledata, $listdata, $styleid);
}

function iheu_ultimate_oxi_shortcode_style12($data) {
    $styleid = (int) $data;
    global $wpdb;
    $table_name = $wpdb->prefix . 'image_hover_ultimate_style';
    $table_list = $wpdb->prefix . 'image_hover_ultimate_list';
    $style = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d ", $styleid), ARRAY_A);
    $styledata = explode("|", $style['css']);
    $listdata = $wpdb->get_results($wpdb->prepare("SELECT * FROM $table_list WHERE styleid = %d ORDER by id ASC ", $styleid), ARRAY_A);
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[27] . '|' . $styledata[45] . '|' . $styledata[49] . '');
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    ?>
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
            width: 100%;
            box-shadow: 0 0 <?php echo $styledata[19]; ?>px <?php echo $styledata[21]; ?>;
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
            bottom: 0;
            box-shadow: 0 0 <?php echo $styledata[19]; ?>px <?php echo $styledata[21]; ?>;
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
            transition:0.5s
        }

        .image-ultimate-hover-<?php echo $styleid; ?> .hover-img {
            -webkit-transform: scale(1) translateX(0);
            -moz-transform: scale(1) translateX(0);
            -ms-transform: scale(1) translateX(0);
            -o-transform: scale(1) translateX(0);
            transform: scale(1) translateX(0);
        }
        .image-ultimate-hover-<?php echo $styleid; ?> a:hover .hover-img, .image-ultimate-hover-<?php echo $styleid; ?>:hover .hover-img {
            -webkit-transform: scale(0.5) translateX(100%);
            -moz-transform: scale(0.5) translateX(100%);
            -ms-transform: scale(0.5) translateX(100%);
            -o-transform: scale(0.5) translateX(100%);
            transform: scale(0.5) translateX(100%);
        }
    <?php echo $styledata[77]; ?>
    </style>
    <?php
    iheu_ultimate_oxi_shortcode_styleall($styledata, $listdata, $styleid);
}

function iheu_ultimate_oxi_shortcode_style13($data) {
    $styleid = (int) $data;
    global $wpdb;
    $table_name = $wpdb->prefix . 'image_hover_ultimate_style';
    $table_list = $wpdb->prefix . 'image_hover_ultimate_list';
    $style = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d ", $styleid), ARRAY_A);
    $styledata = explode("|", $style['css']);
    $listdata = $wpdb->get_results($wpdb->prepare("SELECT * FROM $table_list WHERE styleid = %d ORDER by id ASC ", $styleid), ARRAY_A);
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[27] . '|' . $styledata[45] . '|' . $styledata[49] . '');
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    ?>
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
            width: 100%;
            height: 100%;
            box-shadow: 0 0 <?php echo $styledata[19]; ?>px <?php echo $styledata[21]; ?>;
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
            transition:0.5s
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
    <?php
    iheu_ultimate_oxi_shortcode_styleall($styledata, $listdata, $styleid);
}

function iheu_ultimate_oxi_shortcode_style14($data) {
    $styleid = (int) $data;
    global $wpdb;
    $table_name = $wpdb->prefix . 'image_hover_ultimate_style';
    $table_list = $wpdb->prefix . 'image_hover_ultimate_list';
    $style = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d ", $styleid), ARRAY_A);
    $styledata = explode("|", $style['css']);
    $listdata = $wpdb->get_results($wpdb->prepare("SELECT * FROM $table_list WHERE styleid = %d ORDER by id ASC ", $styleid), ARRAY_A);
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[27] . '|' . $styledata[45] . '|' . $styledata[49] . '');
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    ?>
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
            width: 100%;
            box-shadow: 0 0 <?php echo $styledata[19]; ?>px <?php echo $styledata[21]; ?>;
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
            bottom: 0;
            box-shadow: 0 0 <?php echo $styledata[19]; ?>px <?php echo $styledata[21]; ?>;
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
            transition:0.5s
        }

        .image-ultimate-hover-<?php echo $styleid; ?> .hover-img {
            -webkit-transition: all 0.5s ease;
            -moz-transition: all 0.5s ease;
            -o-transition: all 0.5s ease;
            -ms-transition: all 0.5s ease;
            transition: all 0.5s ease;
            -webkit-transform: scale(1) translateY(0);
            -moz-transform: scale(1) translateY(0);
            -ms-transform: scale(1) translateY(0);
            -o-transform: scale(1) translateY(0);
            transform: scale(1) translateY(0);
        }
        .image-ultimate-hover-<?php echo $styleid; ?> a:hover .hover-img, .image-ultimate-hover-<?php echo $styleid; ?>:hover .hover-img {
            -webkit-transform: scale(0.5) translateY(100%);
            -moz-transform: scale(0.5) translateY(100%);
            -ms-transform: scale(0.5) translateY(100%);
            -o-transform: scale(0.5) translateY(100%);
            transform: scale(0.5) translateY(100%);
        }
    <?php echo $styledata[77]; ?>
    </style>
    <?php
    iheu_ultimate_oxi_shortcode_styleall($styledata, $listdata, $styleid);
}

function iheu_ultimate_oxi_shortcode_style15($data) {
    $styleid = (int) $data;
    global $wpdb;
    $table_name = $wpdb->prefix . 'image_hover_ultimate_style';
    $table_list = $wpdb->prefix . 'image_hover_ultimate_list';
    $style = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d ", $styleid), ARRAY_A);
    $styledata = explode("|", $style['css']);
    $listdata = $wpdb->get_results($wpdb->prepare("SELECT * FROM $table_list WHERE styleid = %d ORDER by id ASC ", $styleid), ARRAY_A);
    wp_enqueue_style('iheu-google-font', 'https://fonts.googleapis.com/css?family=' . $styledata[27] . '|' . $styledata[45] . '|' . $styledata[49] . '');
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    ?>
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
            width: 100%;
            box-shadow: 0 0 <?php echo $styledata[19]; ?>px <?php echo $styledata[21]; ?>;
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
            transition:0.5s
        }

        .image-ultimate-hover-<?php echo $styleid; ?> .hover-img {
            -webkit-transition: all 0.5s ease;
            -moz-transition: all 0.5s ease;
            -o-transition: all 0.5s ease;
            -ms-transition: all 0.5s ease;
            transition: all 0.5s ease;
            -webkit-transform: scale(1) translateY(0);
            -moz-transform: scale(1) translateY(0);
            -ms-transform: scale(1) translateY(0);
            -o-transform: scale(1) translateY(0);
            transform: scale(1) translateY(0);
        }
        .image-ultimate-hover-<?php echo $styleid; ?> a:hover .hover-img, .image-ultimate-hover-<?php echo $styleid; ?>:hover .hover-img {
            -webkit-transform: scale(0.5) translateY(-100%);
            -moz-transform: scale(0.5) translateY(-100%);
            -ms-transform: scale(0.5) translateY(-100%);
            -o-transform: scale(0.5) translateY(-100%);
            transform: scale(0.5) translateY(-100%);
        }
    <?php echo $styledata[77]; ?>
    </style>
    <?php
    iheu_ultimate_oxi_shortcode_styleall($styledata, $listdata, $styleid);
}
