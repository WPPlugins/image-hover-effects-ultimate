<?php
if (!defined('ABSPATH'))
    exit;

if ($_GET['styleid'] == '') {
    iheu_vendor_js_css('new');
    include image_hover_ultimate_plugin_url . 'public/style-new.php';
}
if ($_GET['styleid'] != '' && is_numeric($_GET['styleid'])) {
    $id = $_GET['styleid'];
    global $wpdb;
    $table_name = $wpdb->prefix . 'image_hover_ultimate_style';
    $styledata = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d ", $id), ARRAY_A);
    include image_hover_ultimate_plugin_url . 'public/' . $styledata['style_name'] . '.php';
    iheu_vendor_js_css('style');
    iheu_media_scripts();
}

function iheu_vendor_js_css($data) {
    wp_enqueue_style('iheu-vendor-style', plugins_url('css-js/style.css', __FILE__));
    wp_enqueue_script('iheu-vendor-bootstrap-jss', plugins_url('css-js/bootstrap.min.js', __FILE__));
    wp_enqueue_style('iheu-vendor-bootstrap', plugins_url('css-js/bootstrap.min.css', __FILE__));
    wp_enqueue_style('font-awesome', plugins_url('css-js/font-awesome.min.css', __FILE__));
    wp_enqueue_style('iheu-style', plugins_url('public/style.css', __FILE__));
    wp_enqueue_script('jQuery');
    if ($data == 'style') {
        wp_enqueue_script('ctu-vendor-minicolors-js', plugins_url('css-js/jquery.minicolors.min.js', __FILE__));
        wp_enqueue_style('ctu-vendor-minicolors', plugins_url('css-js/jquery.minicolors.css', __FILE__));
        wp_enqueue_script('ctu-vendor-jss', plugins_url('css-js/vendor.js', __FILE__));
        wp_enqueue_script('ctu-vendor-font-select', plugins_url('css-js/font-select.js', __FILE__));
    }
}

function iheu_media_scripts() {
    wp_enqueue_media();
    wp_register_script('iheu_media_scripts', plugins_url('css-js/media-lib-uploader-js.js', __FILE__));
    wp_enqueue_script('iheu_media_scripts');
}



function iheu_admin_style_panel($styledata) {
    ?>
    <div class="iheu-style-setting-panel">
        <form method="post">
            <div class="ctu-ultimate-wrapper-3"> 
                <ul class="ctu-ulimate-style-3">  
                    <li ref="#ctu-ulitate-style-3-id-6" class="">
                        General
                    </li>  
                    <li ref="#ctu-ulitate-style-3-id-5" class="">
                        Heading
                    </li>   
                    <li ref="#ctu-ulitate-style-3-id-4" class="">
                        Description
                    </li>  
                    <li ref="#ctu-ulitate-style-3-id-3" class="">
                        Bottom text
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
                                        <option value="image-ultimate-responsive-1"     <?php
                                        if ($styledata[1] == 'image-ultimate-responsive-1') {
                                            echo 'selected';
                                        };
                                        ?>>Single Item per Row</option>
                                        <option value="image-ultimate-responsive-2"     <?php
                                        if ($styledata[1] == 'image-ultimate-responsive-2') {
                                            echo 'selected';
                                        };
                                        ?>>2 Items per Row</option>
                                        <option value="image-ultimate-responsive-3"     <?php
                                        if ($styledata[1] == 'image-ultimate-responsive-3') {
                                            echo 'selected';
                                        };
                                        ?>>3 Items per Row</option>
                                        <option value="image-ultimate-responsive-4"     <?php
                                        if ($styledata[1] == 'image-ultimate-responsive-4') {
                                            echo 'selected';
                                        };
                                        ?>>4 Items per Row</option>
                                        <option value="image-ultimate-responsive-5"     <?php
                                        if ($styledata[1] == 'image-ultimate-responsive-5') {
                                            echo 'selected';
                                        };
                                        ?>>5 Items per Row</option>
                                        <option value="image-ultimate-responsive-6"     <?php
                                        if ($styledata[1] == 'image-ultimate-responsive-6') {
                                            echo 'selected';
                                        };
                                        ?>>6 Items per Row</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-6 control-label"  data-toggle="tooltip" data-placement="top" title="Which Type Hover you Want? Circle or Square">Image Style</label>
                                <div class="col-sm-6 nopadding">
                                    <div class="btn-group" data-toggle="buttons">
                                        <label class="btn btn-info <?php
                                        if ($styledata[79] == 'image-ultimate-hover-circle') {
                                            echo 'active';
                                        }
                                        ?>">
                                            <input type="radio" name="iheu-image-style" id="iheu-image-style-circle" autocomplete="off"  value="image-ultimate-hover-circle" <?php
                                            if ($styledata[79] == 'image-ultimate-hover-circle') {
                                                echo 'checked';
                                            }
                                            ?>> Circle
                                        </label>
                                        <label class="btn btn-info <?php
                                        if ($styledata[79] == '') {
                                            echo 'active';
                                        }
                                        ?>">
                                            <input type="radio" name="iheu-image-style" id="iheu-image-style-square" autocomplete="off" value="" <?php
                                            if ($styledata[79] == '') {
                                                echo 'checked';
                                            }
                                            ?>> Square
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row form-group-sm">
                                <label for="image-width" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Set Image Max width, It will work if max Width is available in div" >Image Width</label>
                                <div class="col-sm-6 nopadding">
                                    <input type="number" class="form-control" id="image-width" name="image-width" value="<?php echo $styledata[3]; ?>">
                                </div>
                            </div>
                            <div class="form-group row form-group-sm">
                                <label for="image-height" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Set Height, Our Auto Set make it on percentize with width for responsive" >Image Height</label>
                                <div class="col-sm-6 nopadding">
                                    <input type="number" class="form-control" id="image-height" name="image-height" value="<?php echo $styledata[5]; ?>">
                                </div>
                            </div>
                            <div class="form-group row form-group-sm">
                                <label for="image-padding-top-bottom" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Set Image Padding its work on Top and Bottom, Based on Div Percentage " >Image Padding Top Bottom</label>
                                <div class="col-sm-6 nopadding">
                                    <input type="number" class="form-control" id="image-padding-top-bottom" name="image-padding-top-bottom" value="<?php echo $styledata[7]; ?>">
                                </div>
                            </div>
                            <div class="form-group row form-group-sm">
                                <label for="image-padding-left-right" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Set Image Padding  its work on Top and Bottom, Based on Div Percentage" >Image Padding Left Right</label>
                                <div class="col-sm-6 nopadding">
                                    <input type="number" class="form-control" id="image-padding-left-right" name="image-padding-left-right" value="<?php echo $styledata[9]; ?>">
                                </div>
                            </div>
                            <div class="form-group row form-group-sm">
                                <label for="background-color" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Set Your image hover background Color, Based on Color">Background <span>Pro Only</span></label>
                                <div class="col-sm-6 nopadding">
                                    <input type="text" class="form-control iheu-vendor-color" data-format="rgb" data-opacity="true" id="background-color" name="background-color" value="<?php echo $styledata[13]; ?>">
                                </div>
                            </div>
                        </div>
                        <div class="iheu-admin-style-settings-div-right">
                            <div class="form-group row">
                                <label class="col-sm-6 control-label"  data-toggle="tooltip" data-placement="top" title="Make sure that You want to Open your link in same Tab or new Tab">Open In New Tab? <span>Pro Only</span></label>
                                <div class="col-sm-6 nopadding">
                                    <div class="form-check">
                                        <label class="form-check-label">
                                            <input class="form-check-input" type="checkbox" name="open-in-new-tab" id="open-in-new-tab" value="_blank" <?php
                                            if ($styledata[11] == '_blank') {
                                                echo 'checked';
                                            }
                                            ?>>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row form-group-sm">
                                <label for="inner-shadow" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Inner Shadow is showing on Image inner, Doesn't want make it 0" >Inner Shadow <span>Pro Only</span></label>
                                <div class="col-sm-6 nopadding">
                                    <input type="number" class="form-control" id="inner-shadow" name="inner-shadow" value="<?php echo $styledata[15]; ?>">
                                </div>
                            </div>
                            <div class="form-group row form-group-sm">
                                <label for="inner-shadow-color" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Customize Your Inner Shadow Color">Inner Shadow Color <span>Pro Only</span></label>
                                <div class="col-sm-6 nopadding">
                                    <input type="text" class="form-control iheu-vendor-color" data-format="rgb" data-opacity="true"  id="inner-shadow-color" name="inner-shadow-color" value="<?php echo $styledata[17]; ?>">
                                </div>
                            </div>
                            <div class="form-group row form-group-sm">
                                <label for="box-shadow" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Add box Shadow on Your Image or Hover Items, No need means make 0" >Box Shadow <span>Pro Only</span></label>
                                <div class="col-sm-6 nopadding">
                                    <input type="number" class="form-control" id="box-shadow" name="box-shadow" value="<?php echo $styledata[19]; ?>">
                                </div>
                            </div>
                            <div class="form-group row form-group-sm">
                                <label for="box-shadow-color" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Customize Your Box Shadow Color">Box Shadow Color <span>Pro Only</span></label>
                                <div class="col-sm-6 nopadding">
                                    <input type="numer" class="form-control iheu-vendor-color" data-format="rgb" data-opacity="true"  id="box-shadow-color" name="box-shadow-color" value="<?php echo $styledata[21]; ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="ctu-ulitate-style-3-tabs" id="ctu-ulitate-style-3-id-5">
                        <div class="iheu-admin-style-settings-div-left">
                            <div class="form-group row form-group-sm">
                                <label for="heading-font-size" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Set Your Heanding or Title font size" >Heading font Size <span>Pro Only</span></label>
                                <div class="col-sm-6 nopadding">
                                    <input type="number" class="form-control" id="heading-font-size" name="heading-font-size" value="<?php echo $styledata[23]; ?>">
                                </div>
                            </div>
                            <div class="form-group row form-group-sm">
                                <label for="heading-font-color" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Change The Title font Color">Font Color <span>Pro Only</span></label>
                                <div class="col-sm-6 nopadding">
                                    <input type="text" class="form-control iheu-vendor-color" id="heading-font-color" name="heading-font-color" value="<?php echo $styledata[25]; ?>">
                                </div>
                            </div>
                            <div class="form-group row form-group-sm">
                                <label for="heading-font-familly" class="col-sm-6 col-form-label"  data-toggle="tooltip" data-placement="top" title="Choose Your Title Preferred font, Based on Google Font"> Font Family <span>Pro Only</span></label>
                                <div class="col-sm-6 nopadding">
                                    <input class="cau-admin-font" type="text" name="heading-font-familly" id="heading-font-familly" value="<?php echo $styledata[27]; ?>">
                                </div>
                            </div>

                            <div class="form-group row form-group-sm">
                                <label for="heading-font-weight" class="col-sm-6 col-form-label" data-toggle="tooltip" data-placement="top" title="Customize Title Font Style">Font Weight</label>
                                <div class="col-sm-6 nopadding">
                                    <select class="form-control" id="heading-font-weight" name="heading-font-weight">
                                        <option value="100"     <?php
                                        if ($styledata[29] == '100') {
                                            echo 'selected';
                                        };
                                        ?>>100</option>
                                        <option value="200"     <?php
                                        if ($styledata[29] == '200') {
                                            echo 'selected';
                                        };
                                        ?>>200</option>
                                        <option value="300"     <?php
                                        if ($styledata[29] == '300') {
                                            echo 'selected';
                                        };
                                        ?>>300</option>
                                        <option value="400"     <?php
                                        if ($styledata[29] == '400') {
                                            echo 'selected';
                                        };
                                        ?>>400</option>
                                        <option value="500"     <?php
                                        if ($styledata[29] == '500') {
                                            echo 'selected';
                                        };
                                        ?>>500</option>
                                        <option value="600"     <?php
                                        if ($styledata[29] == '600') {
                                            echo 'selected';
                                        };
                                        ?>>600</option>
                                        <option value="700"     <?php
                                        if ($styledata[29] == '700') {
                                            echo 'selected';
                                        };
                                        ?>>700</option>
                                        <option value="800"     <?php
                                        if ($styledata[29] == '800') {
                                            echo 'selected';
                                        };
                                        ?>>800</option>
                                        <option value="900"     <?php
                                        if ($styledata[29] == '900') {
                                            echo 'selected';
                                        };
                                        ?>>900</option>
                                        <option value="normal" <?php
                                        if ($styledata[29] == 'normal') {
                                            echo 'selected';
                                        };
                                        ?>>Normal</option>
                                        <option value="bold"    <?php
                                        if ($styledata[29] == 'bold') {
                                            echo 'selected';
                                        };
                                        ?>>Bold</option>
                                        <option value="lighter" <?php
                                        if ($styledata[29] == 'lighter') {
                                            echo 'selected';
                                        };
                                        ?>>Lighter</option>
                                        <option value="initial"   <?php
                                        if ($styledata[29] == 'initial') {
                                            echo 'selected';
                                        };
                                        ?>>Initial</option>
                                    </select>
                                </div>
                            </div>

                        </div>
                        <div class="iheu-admin-style-settings-div-right">
                            <div class="form-group row">
                                <label class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Dow You Want Heading Underline?">Heading  Underline</label>
                                <div class="col-sm-6 nopadding">
                                    <div class="form-check">
                                        <label class="form-check-label">
                                            <input class="form-check-input" type="checkbox" name="heading-underline" id="heading-underline" value="yes" <?php
                                            if ($styledata[31] == 'yes') {
                                                echo checked;
                                            }
                                            ?>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row form-group-sm">
                                <label for="underline-color" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Customize Your Underline Color">Underline Color <span>Pro Only</span></label>
                                <div class="col-sm-6 nopadding">
                                    <input type="numer" class="form-control iheu-vendor-color" id="underline-color" name="underline-color" value="<?php echo $styledata[33]; ?>">
                                </div>
                            </div>
                            <div class="form-group row form-group-sm">
                                <label for="heading-padding-top" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Make Distance From top" >Padding Top</label>
                                <div class="col-sm-6 nopadding">
                                    <input type="number" class="form-control" id="heading-padding-top" name="heading-padding-top" value="<?php echo$styledata[35]; ?>">
                                </div>
                            </div>
                            <div class="form-group row form-group-sm">
                                <label for="heading-padding-bottom" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Make Distance From Underline" >Padding Bottom</label>
                                <div class="col-sm-6 nopadding">
                                    <input type="number" class="form-control" id="heading-padding-bottom" name="heading-padding-bottom" value="<?php echo$styledata[37]; ?>">
                                </div>
                            </div>

                            <div class="form-group row form-group-sm">
                                <label for="text-shadow-color" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Set Your Title Text Box Shadow Color, Based on Color"> Text Box Shadow Color <span>Pro Only</span></label>
                                <div class="col-sm-6 nopadding">
                                    <input type="numer" class="form-control iheu-vendor-color" data-format="rgb" data-opacity="true"  id="text-shadow-color" name="text-shadow-color" value="<?php echo $styledata[39]; ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="ctu-ulitate-style-3-tabs " id="ctu-ulitate-style-3-id-4">
                        <div class="iheu-admin-style-settings-div-left">
                            <div class="form-group row form-group-sm">
                                <label for="desc-font-size" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Set Your Description Font Size" >font Size <span>Pro Only</span></label>
                                <div class="col-sm-6 nopadding">
                                    <input type="number" class="form-control" id="desc-font-size" name="desc-font-size" value="<?php echo$styledata[41]; ?>">
                                </div>
                            </div>
                            <div class="form-group row form-group-sm">
                                <label for="desc-font-color" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Set Your Description Color, Based on Color">Font Color <span>Pro Only</span></label>
                                <div class="col-sm-6 nopadding">
                                    <input type="text" class="form-control iheu-vendor-color" id="desc-font-color" name="desc-font-color" value="<?php echo $styledata[43]; ?>">
                                </div>
                            </div>
                            <div class="form-group row form-group-sm">
                                <label for="desc-font-familly" class="col-sm-6 col-form-label"  data-toggle="tooltip" data-placement="top" title="Choose Your Description Preferred font, Based on Google Font"> Font Family <span>Pro Only</span></label>
                                <div class="col-sm-6 nopadding">
                                    <input class="cau-admin-font" type="text" name="desc-font-familly" id="desc-font-familly" value="<?php echo $styledata[45]; ?>">
                                </div>
                            </div>

                            <div class="form-group row form-group-sm">
                                <label for="desc-font-weight" class="col-sm-6 col-form-label" data-toggle="tooltip" data-placement="top" title="Customize Description Font Style ">Font Weight </label>
                                <div class="col-sm-6 nopadding">
                                    <select class="form-control" id="desc-font-weight" name="desc-font-weight">
                                        <option value="100"     <?php
                                        if ($styledata[47] == '100') {
                                            echo 'selected';
                                        };
                                        ?>>100</option>
                                        <option value="200"     <?php
                                        if ($styledata[47] == '200') {
                                            echo 'selected';
                                        };
                                        ?>>200</option>
                                        <option value="300"     <?php
                                        if ($styledata[47] == '300') {
                                            echo 'selected';
                                        };
                                        ?>>300</option>
                                        <option value="400"     <?php
                                        if ($styledata[47] == '400') {
                                            echo 'selected';
                                        };
                                        ?>>400</option>
                                        <option value="500"     <?php
                                        if ($styledata[47] == '500') {
                                            echo 'selected';
                                        };
                                        ?>>500</option>
                                        <option value="600"     <?php
                                        if ($styledata[47] == '600') {
                                            echo 'selected';
                                        };
                                        ?>>600</option>
                                        <option value="700"     <?php
                                        if ($styledata[47] == '700') {
                                            echo 'selected';
                                        };
                                        ?>>700</option>
                                        <option value="800"     <?php
                                        if ($styledata[47] == '800') {
                                            echo 'selected';
                                        };
                                        ?>>800</option>
                                        <option value="900"     <?php
                                        if ($styledata[47] == '900') {
                                            echo 'selected';
                                        };
                                        ?>>900</option>
                                        <option value="normal" <?php
                                        if ($styledata[47] == 'normal') {
                                            echo 'selected';
                                        };
                                        ?>>Normal</option>
                                        <option value="bold"    <?php
                                        if ($styledata[47] == 'bold') {
                                            echo 'selected';
                                        };
                                        ?>>Bold</option>
                                        <option value="lighter" <?php
                                        if ($styledata[47] == 'lighter') {
                                            echo 'selected';
                                        };
                                        ?>>Lighter</option>
                                        <option value="initial"   <?php
                                        if ($styledata[47] == 'initial') {
                                            echo 'selected';
                                        };
                                        ?>>Initial</option>
                                    </select>
                                </div>
                            </div>

                        </div>
                        <div class="iheu-admin-style-settings-div-right">
                            <div class="form-group row form-group-sm">
                                <label for="desc-padding-top" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Make distance from Title, word as percentage of Div" >Padding Top</label>
                                <div class="col-sm-6 nopadding">
                                    <input type="number" class="form-control" id="desc-padding-top" name="desc-padding-top" value="<?php echo$styledata[49]; ?>">
                                </div>
                            </div>
                            <div class="form-group row form-group-sm">
                                <label for="desc-padding-bottom" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Make distance from Bottom text, word as percentage of Div" >Padding Bottom</label>
                                <div class="col-sm-6 nopadding">
                                    <input type="number" class="form-control" id="desc-padding-bottom" name="desc-padding-bottom" value="<?php echo$styledata[51]; ?>">
                                </div>
                            </div>  
                        </div>
                    </div>
                    <div class="ctu-ulitate-style-3-tabs" id="ctu-ulitate-style-3-id-3">
                        <div class="iheu-admin-style-settings-div-left">
                            <div class="form-group row form-group-sm">
                                <label for="bottom-font-size" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Set Buttom Font Size as you want" >Buttom font Size <span>Pro Only</span></label>
                                <div class="col-sm-6 nopadding">
                                    <input type="number" class="form-control" id="bottom-font-size" name="bottom-font-size" value="<?php echo$styledata[53]; ?>">
                                </div>
                            </div>
                            <div class="form-group row form-group-sm">
                                <label for="bottom-font-color" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Set Your Buttom Color, Based on Color">Font Color <span>Pro Only</span></label>
                                <div class="col-sm-6 nopadding">
                                    <input type="text" class="form-control iheu-vendor-color" id="bottom-font-color" name="bottom-font-color" value="<?php echo $styledata[55]; ?>">
                                </div>
                            </div>
                            <div class="form-group row form-group-sm">
                                <label for="bottom-font-background" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Set Your Buttom background Color, Based on Color">Background Color <span>Pro Only</span></label>
                                <div class="col-sm-6 nopadding">
                                    <input type="text" class="form-control iheu-vendor-color" data-format="rgb" data-opacity="true"  id="bottom-font-background" name="bottom-font-background" value="<?php echo $styledata[57]; ?>">
                                </div>
                            </div>
                            <div class="form-group row form-group-sm">
                                <label for="bottom-font-familly" class="col-sm-6 col-form-label"  data-toggle="tooltip" data-placement="top" title="Choose Your Buttom Preferred font, Based on Google Font"> Font Family <span>Pro Only</span></label>
                                <div class="col-sm-6 nopadding">
                                    <input class="cau-admin-font" type="text" name="bottom-font-familly" id="bottom-font-familly" value="<?php echo $styledata[59]; ?>">
                                </div>
                            </div>

                            <div class="form-group row form-group-sm">
                                <label for="bottom-font-weight" class="col-sm-6 col-form-label" data-toggle="tooltip" data-placement="top" title="Customize Buttom Font Style ">Font Weight</label>
                                <div class="col-sm-6 nopadding">
                                    <select class="form-control" id="bottom-font-weight" name="bottom-font-weight">
                                        <option value="100"     <?php
                                        if ($styledata[61] == '100') {
                                            echo 'selected';
                                        };
                                        ?>>100</option>
                                        <option value="200"     <?php
                                        if ($styledata[61] == '200') {
                                            echo 'selected';
                                        };
                                        ?>>200</option>
                                        <option value="300"     <?php
                                        if ($styledata[61] == '300') {
                                            echo 'selected';
                                        };
                                        ?>>300</option>
                                        <option value="400"     <?php
                                        if ($styledata[61] == '400') {
                                            echo 'selected';
                                        };
                                        ?>>400</option>
                                        <option value="500"     <?php
                                        if ($styledata[61] == '500') {
                                            echo 'selected';
                                        };
                                        ?>>500</option>
                                        <option value="600"     <?php
                                        if ($styledata[61] == '600') {
                                            echo 'selected';
                                        };
                                        ?>>600</option>
                                        <option value="700"     <?php
                                        if ($styledata[61] == '700') {
                                            echo 'selected';
                                        };
                                        ?>>700</option>
                                        <option value="800"     <?php
                                        if ($styledata[61] == '800') {
                                            echo 'selected';
                                        };
                                        ?>>800</option>
                                        <option value="900"     <?php
                                        if ($styledata[61] == '900') {
                                            echo 'selected';
                                        };
                                        ?>>900</option>
                                        <option value="normal" <?php
                                        if ($styledata[61] == 'normal') {
                                            echo 'selected';
                                        };
                                        ?>>Normal</option>
                                        <option value="bold"    <?php
                                        if ($styledata[61] == 'bold') {
                                            echo 'selected';
                                        };
                                        ?>>Bold</option>
                                        <option value="lighter" <?php
                                        if ($styledata[61] == 'lighter') {
                                            echo 'selected';
                                        };
                                        ?>>Lighter</option>
                                        <option value="initial"   <?php
                                        if ($styledata[61] == 'initial') {
                                            echo 'selected';
                                        };
                                        ?>>Initial</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row form-group-sm">
                                <label for="bottom-hover-color" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Set Your Buttom Hover Color, Based on Color">Hover Color <span>Pro Only</span></label>
                                <div class="col-sm-6 nopadding">
                                    <input type="text" class="form-control iheu-vendor-color" id="bottom-hover-color" name="bottom-hover-color" value="<?php echo $styledata[63]; ?>">
                                </div>
                            </div>
                            <div class="form-group row form-group-sm">
                                <label for="bottom-hover-background" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Set Your Buttom Hover background Color, Based on Color">Hover Background <span>Pro Only</span></label>
                                <div class="col-sm-6 nopadding">
                                    <input type="text" class="form-control iheu-vendor-color" data-format="rgb" data-opacity="true"  id="bottom-hover-background" name="bottom-hover-background" value="<?php echo $styledata[65]; ?>">
                                </div>
                            </div>
                        </div>
                        <div class="iheu-admin-style-settings-div-right">

                            <div class="form-group row form-group-sm">
                                <label for="bottom-padding-top-bottom" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Change Padding top Bottom to make bigger or smaller Button" >Padding Top Bottom</label>
                                <div class="col-sm-6 nopadding">
                                    <input type="number" class="form-control" id="bottom-padding-top-bottom" name="bottom-padding-top-bottom" value="<?php echo$styledata[67]; ?>">
                                </div>
                            </div>
                            <div class="form-group row form-group-sm">
                                <label for="bottom-padding-left-right" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Change Padding left right to make bigger or smaller Button" >Padding Left Right</label>
                                <div class="col-sm-6 nopadding">
                                    <input type="number" class="form-control" id="bottom-padding-left-right" name="bottom-padding-left-right" value="<?php echo$styledata[69]; ?>">
                                </div>
                            </div> 
                            <div class="form-group row form-group-sm">
                                <label for="bottom-align" class="col-sm-6 col-form-label" data-toggle="tooltip" data-placement="top" title="Change BUttom Align to make Accurate Position">Button Align</label>
                                <div class="col-sm-6 nopadding">
                                    <select class="form-control" id="bottom-align" name="bottom-align">
                                        <option value="float: left ;"     <?php
                                        if ($styledata[71] == 'float: left ;') {
                                            echo 'selected';
                                        };
                                        ?>>Left</option>
                                        <option value="margin: 0 auto ;"     <?php
                                        if ($styledata[71] == 'margin: 0 auto ;') {
                                            echo 'selected';
                                        };
                                        ?>>Center</option>
                                        <option value="float: right;"     <?php
                                        if ($styledata[71] == 'float: right;') {
                                            echo 'selected';
                                        };
                                        ?>>Right</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row form-group-sm bottom-margin-left-js">
                                <label for="bottom-margin-left" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Make Distance from left" >Margin Left</label>
                                <div class="col-sm-6 nopadding">
                                    <input type="number" class="form-control" id="bottom-margin-left" name="bottom-margin-left" value="<?php echo$styledata[73]; ?>">
                                </div>
                            </div>
                            <div class="form-group row form-group-sm bottom-margin-right-js">
                                <label for="bottom-margin-right" class="col-sm-6 control-label" data-toggle="tooltip" data-placement="top" title="Make Distance from Right" >Margin Right</label>
                                <div class="col-sm-6 nopadding">
                                    <input type="number" class="form-control" id="bottom-margin-right" name="bottom-margin-right" value="<?php echo$styledata[75]; ?>">
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="ctu-ulitate-style-3-tabs" id="ctu-ulitate-style-3-id-2">
                        <div class="iheu-admin-style-settings-div-css">
                            <div class="form-group">
                                <label for="iheu-css">Add Your Custom CSS Code Here <span>(Pro Only)</span></label>
                                <textarea class="form-control" rows="4" id="iheu-css" name="iheu-css"><?php echo$styledata[77]; ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="ctu-ulitate-style-3-tabs" id="ctu-ulitate-style-3-id-1">
                        <div class="iheu-admin-style-settings-div-css">
                           <iframe width="100%" height="500" src="https://www.youtube.com/embed/DIJDRzjLU2A" frameborder="0" allowfullscreen></iframe>
                        </div>
                    </div>
                </div> 

            </div>    

            <div class="iheu-style-setting-save">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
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
    <?php
}

function iheu_admin_style_panel_tab1() {
    ?>
    <div class="iheb-style-settings-preview-heading">
        <div class="iheb-style-settings-preview-heading-left">
            Preview
        </div>
        <div class="iheb-style-settings-preview-heading-right">
            <input type="text" class="form-control iheu-vendor-color"  data-format="rgb" data-opacity="true"  id="iheb-preview-data-background" name="iheb-preview-data-background" value="rgba(255, 255, 255, 1)">
        </div>
    </div>
    <?php
}

function iheu_admin_style_panel_tab2($styleid) {
    ?>
    <div class="iheu-style-panel-right">
        <div class="iheb-add-new-item-panel">
            <div class="iheb-add-new-item-heading">
                Add New
            </div>
            <div class="iheb-add-new-item"  id="iheb-add-new-item">
                <span>
                    <i class="fa fa-plus-circle"></i>
                    Add new Items
                </span>

            </div>
        </div>
        <div class="iheu-shortcode">
            <div class="iheu-shortcode-heading">
                Shortcodes
            </div>
            <div class="iheu-shortcode-body">
                <em>Shortcode for posts/pages/plugins</em>
                <p>Copy & paste the shortcode directly into any WordPress post or page.</p>
                <input type="text" class="form-control" onclick="this.setSelectionRange(0, this.value.length)" value="[iheu_ultimate_oxi id=&quot;<?php echo $styleid; ?>&quot;]">
                <span></span>
                <em>Shortcode for templates/themes</em>
                <p>Copy & paste this code into a template file to include the slideshow within your theme.</p>
                <input type="text" class="form-control" onclick="this.setSelectionRange(0, this.value.length)" value="&lt;?php echo do_shortcode(&#039;[iheu_ultimate_oxi  id=&quot;<?php echo $styleid; ?>&quot;]&#039;); ?&gt;">
                 <span></span>
                 <em>Apply on Visual Composer</em>
                <p>Go on Visual Composer and get Our element on Content bar as Image Hover Ultimate</p>
            </div>
        </div>
    </div>
    <?php
}

function iheu_admin_style_item_data($title, $files, $link, $bottom, $image, $itemid) {
    ?>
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
                            <label for="ctu-title">Title</label>
                            <input type="text "class="form-control" id="iheu-title" name="iheu-title" value="<?php echo iheu_html_special_charecter($title); ?>">
                            <small class="form-text text-muted">Add Your Image Hover Title.</small>
                        </div>
                        <div class="form-group">
                            <label for="ctu-details">Description:</label>
                            <textarea class="form-control" rows="4" id="iheu-desc" name="iheu-desc"><?php echo iheu_html_special_charecter($files); ?></textarea>
                            <small class="form-text text-muted">Add Your Description Unless make it blank.</small>
                        </div>
                        <div class="form-group">
                            <label for="iheu-link">Link</label>
                            <input type="text "class="form-control" id="iheu-link" name="iheu-link" value="<?php echo $link; ?>">
                            <small class="form-text text-muted">Add Your Desire Link or Url Unless make it blank</small>
                        </div>
                        <div class="form-group">
                            <label for="iheu-bottom">Bottom Text</label>
                            <input type="text "class="form-control" id="iheu-bottom" name="iheu-bottom" value="<?php echo iheu_html_special_charecter($bottom); ?>">
                            <small class="form-text text-muted">Add Bottom text If you Need Unless make it blank</small>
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
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" id="item-id" name="item-id" value="<?php echo $itemid ?>">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                        <input type="submit" class="btn btn-primary" id="item-submit" name="submit" value="submit">
                    </div>
                </div>
            </form>

        </div>
    </div>
    <?php
}

function iheu_jquery_file_pass($styleid) {
    ?>
    <script type="text/javascript">
        jQuery(document).ready(function () {
            jQuery("#iheb-preview-data-background").on("change", function () {
                var idvalue = jQuery('#iheb-preview-data-background').val();
                jQuery("<style type='text/css'> #iheb-preview-data{background-color:" + idvalue + ";} </style>").appendTo(".live-data-preview");
            });
            jQuery("#iheu-item").on("change", function () {
                var idvalue = jQuery('#iheu-item').val();
                jQuery(".image-ultimate-hover-padding-<?php echo $styleid; ?>").removeClass("image-ultimate-responsive-1");
                jQuery(".image-ultimate-hover-padding-<?php echo $styleid; ?>").removeClass("image-ultimate-responsive-2");
                jQuery(".image-ultimate-hover-padding-<?php echo $styleid; ?>").removeClass("image-ultimate-responsive-3");
                jQuery(".image-ultimate-hover-padding-<?php echo $styleid; ?>").removeClass("image-ultimate-responsive-4");
                jQuery(".image-ultimate-hover-padding-<?php echo $styleid; ?>").removeClass("image-ultimate-responsive-5");
                jQuery(".image-ultimate-hover-padding-<?php echo $styleid; ?>").removeClass("image-ultimate-responsive-6");
                jQuery(".image-ultimate-hover-padding-<?php echo $styleid; ?>").addClass(idvalue);
            });
            jQuery("#image-width").on("change", function () {
                var idvalue = jQuery('#image-width').val() + 'px';
                jQuery("<style type='text/css'> .image-ultimate-map-<?php echo $styleid; ?>{ max-width:" + idvalue + ";} </style>").appendTo(".live-data-preview");
            });
            jQuery("#image-height").on("change", function () {
                var idvalue = parseInt(jQuery('#image-height').val(), 10);
                var idvalue2 = parseInt(jQuery('#image-width').val(), 10);
                var datawidth = idvalue / idvalue2 * 100;
                jQuery("<style type='text/css'> .image-ultimate-map-<?php echo $styleid; ?>:after{ padding-bottom:" + datawidth + "%;} </style>").appendTo(".live-data-preview");
            });
            jQuery("#image-padding-top-bottom").on("change", function () {
                var idvalue = jQuery('#image-padding-top-bottom').val() + 'px';
                jQuery("<style type='text/css'> .image-ultimate-hover-padding-<?php echo $styleid; ?>{ padding-top:" + idvalue + ";} </style>").appendTo(".live-data-preview");
                jQuery("<style type='text/css'> .image-ultimate-hover-padding-<?php echo $styleid; ?>{ padding-bottom:" + idvalue + ";} </style>").appendTo(".live-data-preview");
            });
            jQuery("#image-padding-left-right").on("change", function () {
                var idvalue = jQuery('#image-padding-left-right').val() + 'px';
                jQuery("<style type='text/css'> .image-ultimate-hover-padding-<?php echo $styleid; ?>{ padding-left:" + idvalue + ";} </style>").appendTo(".live-data-preview");
                jQuery("<style type='text/css'> .image-ultimate-hover-padding-<?php echo $styleid; ?>{ padding-right:" + idvalue + ";} </style>").appendTo(".live-data-preview");
            });
            jQuery("#background-color").on("change", function () {
                var idvalue = jQuery('#background-color').val();
                jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?> .image-ultimate-info{ background-color:" + idvalue + ";} </style>").appendTo(".live-data-preview");
            });
            jQuery("#inner-shadow").on("change", function () {
                var idvalue = 'inset 0 0 0 ' + jQuery('#inner-shadow').val() + 'px ' + jQuery('#inner-shadow-color').val() + ', 0 1px 2px rgba(0,0,0,0.3)';
                jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?> .hover-img:before, .image-ultimate-hover-<?php echo $styleid; ?> a .hover-img:before{ box-shadow:" + idvalue + ";} </style>").appendTo(".live-data-preview");
            });
            jQuery("#inner-shadow-color").on("change", function () {
                var idvalue = 'inset 0 0 0 ' + jQuery('#inner-shadow').val() + 'px ' + jQuery('#inner-shadow-color').val() + ', 0 1px 2px rgba(0,0,0,0.3)';
                jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?> .hover-img:before, .image-ultimate-hover-<?php echo $styleid; ?> a .hover-img:before{ box-shadow:" + idvalue + ";} </style>").appendTo(".live-data-preview");
            });
            jQuery("#box-shadow").on("change", function () {
                var idvalue = '0 0 ' + jQuery('#box-shadow').val() + 'px ' + jQuery('#box-shadow-color').val();
                jQuery("<style type='text/css'>.image-ultimate-hover-<?php echo $styleid; ?> .hover-img{ box-shadow:" + idvalue + ";} </style>").appendTo(".live-data-preview");
                jQuery("<style type='text/css'>.image-ultimate-hover-<?php echo $styleid; ?> .image-ultimate-info{ box-shadow:" + idvalue + ";} </style>").appendTo(".live-data-preview");
            });
            jQuery("#box-shadow-color").on("change", function () {
                var idvalue = '0 0 ' + jQuery('#box-shadow').val() + 'px ' + jQuery('#box-shadow-color').val();
                jQuery("<style type='text/css'>.image-ultimate-hover-<?php echo $styleid; ?>{ box-shadow:" + idvalue + ";} </style>").appendTo(".live-data-preview");
            });
            jQuery("#heading-font-size").on("change", function () {
                var idvalue = jQuery('#heading-font-size').val() + 'px';
                jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?> .image-ultimate-info h3{ font-size:" + idvalue + ";} </style>").appendTo(".live-data-preview");
            });
            jQuery("#heading-font-color").on("change", function () {
                var idvalue = jQuery('#heading-font-color').val();
                jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?> .image-ultimate-info h3{ color:" + idvalue + ";} </style>").appendTo(".live-data-preview");
            });
            jQuery('#heading-font-familly').fontselect().change(function () {
                var font = jQuery(this).val().replace(/\+/g, ' ');
                font = font.split(':');
                jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?> .image-ultimate-info h3{ font-family:" + font[0] + ";} </style>").appendTo(".live-data-preview");
            });
            jQuery("#heading-font-weight").on("change", function () {
                var idvalue = jQuery('#heading-font-weight').val();
                jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?> .image-ultimate-info h3{ font-weight:" + idvalue + ";} </style>").appendTo(".live-data-preview");
            });
            jQuery("#heading-underline").on("change", function () {
                if (jQuery('#heading-underline').attr('checked')) {
                    var idvalue = jQuery('#underline-color').val();
                    jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?> .image-ultimate-info h3{  border-bottom: 1px solid " + idvalue + ";} </style>").appendTo(".live-data-preview");
                } else {
                    jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?> .image-ultimate-info h3{ border-bottom: none;} </style>").appendTo(".live-data-preview");
                }
            });
            jQuery("#underline-color").on("change", function () {
                if (jQuery('#heading-underline').attr('checked')) {
                    var idvalue = jQuery('#underline-color').val();
                    jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?> .image-ultimate-info h3{  border-bottom: 1px solid " + idvalue + ";} </style>").appendTo(".live-data-preview");
                } else {
                    jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?> .image-ultimate-info h3{ border-bottom: none;} </style>").appendTo(".live-data-preview");
                }
            });
            jQuery("#heading-padding-top").on("change", function () {
                var idvalue = jQuery('#heading-padding-top').val() + '%';
                jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?> .image-ultimate-info h3{ padding-top: " + idvalue + " ;} </style>").appendTo(".live-data-preview");
            });
            jQuery("#heading-padding-bottom").on("change", function () {
                var idvalue = jQuery('#heading-padding-bottom').val() + '%';
                jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?> .image-ultimate-info h3{ padding-bottom: " + idvalue + " ;} </style>").appendTo(".live-data-preview");
            });
            jQuery("#text-shadow-color").on("change", function () {
                var idvalue = jQuery('#heading-padding-bottom').val() + '%';
                jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?> .image-ultimate-info h3{     text-shadow: 0 0 1px " + idvalue + ", 0 1px 2px rgba(0, 0, 0, 0.3); ;} </style>").appendTo(".live-data-preview");
            });
            jQuery("#desc-font-size").on("change", function () {
                var idvalue = jQuery('#desc-font-size').val() + 'px';
                jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?>  .image-ultimate-info p{ font-size: " + idvalue + " ;} </style>").appendTo(".live-data-preview");
            });
            jQuery("#desc-font-color").on("change", function () {
                var idvalue = jQuery('#desc-font-color').val();
                jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?>  .image-ultimate-info p{ color: " + idvalue + " ;} </style>").appendTo(".live-data-preview");
            });
            jQuery('#desc-font-familly').fontselect().change(function () {
                var font = jQuery(this).val().replace(/\+/g, ' ');
                font = font.split(':');
                jQuery("<style type='text/css'>  .image-ultimate-hover-<?php echo $styleid; ?>  .image-ultimate-info p{ font-family:" + font[0] + ";} </style>").appendTo(".live-data-preview");
            });
            jQuery("#desc-font-weight").on("change", function () {
                var idvalue = jQuery('#desc-font-weight').val();
                jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?>  .image-ultimate-info p{ font-weight: " + idvalue + " ;} </style>").appendTo(".live-data-preview");
            });
            jQuery("#desc-padding-top").on("change", function () {
                var idvalue = jQuery('#desc-padding-top').val() + '%';
                jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?>  .image-ultimate-info p{ padding-top: " + idvalue + " ;} </style>").appendTo(".live-data-preview");
            });
            jQuery("#desc-padding-bottom").on("change", function () {
                var idvalue = jQuery('#desc-padding-bottom').val() + '%';
                jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?>  .image-ultimate-info p{ padding-bottom: " + idvalue + " ;} </style>").appendTo(".live-data-preview");
            });
            jQuery("#bottom-font-size").on("change", function () {
                var idvalue = jQuery('#bottom-font-size').val() + 'px';
                jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?> a.image-ultimate-button{ font-size: " + idvalue + " ;} </style>").appendTo(".live-data-preview");
            });
            jQuery("#bottom-font-color").on("change", function () {
                var idvalue = jQuery('#bottom-font-color').val();
                jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?> a.image-ultimate-button{ color: " + idvalue + " ;} </style>").appendTo(".live-data-preview");
                jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?> a.image-ultimate-button{ border-color: " + idvalue + " ;} </style>").appendTo(".live-data-preview");
            });
            jQuery("#bottom-font-background").on("change", function () {
                var idvalue = jQuery('#bottom-font-background').val();
                jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?> a.image-ultimate-button{ background-color: " + idvalue + " ;} </style>").appendTo(".live-data-preview");
            });
            jQuery('#bottom-font-familly').fontselect().change(function () {
                var font = jQuery(this).val().replace(/\+/g, ' ');
                font = font.split(':');
                jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?> a.image-ultimate-button{ font-family:" + font[0] + ";} </style>").appendTo(".live-data-preview");
            });
            jQuery("#bottom-font-weight").on("change", function () {
                var idvalue = jQuery('#bottom-font-weight').val();
                jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?> a.image-ultimate-button{ font-weight: " + idvalue + " ;} </style>").appendTo(".live-data-preview");
            });
            jQuery("#bottom-hover-color").on("change", function () {
                var idvalue = jQuery('#bottom-hover-color').val();
                jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?> a.image-ultimate-button:hover{ color: " + idvalue + " ;} </style>").appendTo(".live-data-preview");
            });
            jQuery("#bottom-hover-background").on("change", function () {
                var idvalue = jQuery('#bottom-hover-background').val();
                jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?> a.image-ultimate-button:hover{ background-color: " + idvalue + " ;} </style>").appendTo(".live-data-preview");
                jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?> a.image-ultimate-button:hover{ background-color: " + idvalue + " ;} </style>").appendTo(".live-data-preview");
            });
            jQuery("#bottom-padding-top-bottom").on("change", function () {
                var idvalue = jQuery('#bottom-padding-top-bottom').val() + 'px';
                jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?> a.image-ultimate-button{ padding-top: " + idvalue + " ;} </style>").appendTo(".live-data-preview");
                jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?> a.image-ultimate-button{ padding-bottom: " + idvalue + " ;} </style>").appendTo(".live-data-preview");
            });
            jQuery("#bottom-padding-left-right").on("change", function () {
                var idvalue = jQuery('#bottom-padding-left-right').val() + 'px';
                jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?> a.image-ultimate-button{ padding-left: " + idvalue + " ;} </style>").appendTo(".live-data-preview");
                jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?> a.image-ultimate-button{ padding-right: " + idvalue + " ;} </style>").appendTo(".live-data-preview");
            });
            var idvalues = jQuery('#bottom-align').val();
            if (idvalues === "float: left ;") {
                jQuery(".bottom-margin-right-js").slideUp();
                jQuery(".bottom-margin-left-js").slideDown();
            }
            if (idvalues === 'margin: 0 auto ;') {
                jQuery(".bottom-margin-right-js").slideUp();
                jQuery(".bottom-margin-left-js").slideUp();
            }
            if (idvalues === 'float: right;') {
                jQuery(".bottom-margin-right-js").slideDown();
                jQuery(".bottom-margin-left-js").slideUp();
            }
            jQuery("#bottom-margin-left").on("change", function () {
                var idvalue = jQuery('#bottom-margin-left').val() + '%';
                jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?> a.image-ultimate-button{ margin-left: " + idvalue + " ;} </style>").appendTo(".live-data-preview");
            });
            jQuery("#bottom-margin-right").on("change", function () {
                var idvalue = jQuery('#bottom-margin-right').val() + '%';
                jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?> a.image-ultimate-button{ margin-right: " + idvalue + " ;} </style>").appendTo(".live-data-preview");
            });
            jQuery("#bottom-align").on("change", function () {
                var idvalue = jQuery('#bottom-align').val();
                if (idvalue === "float: left ;") {
                    jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?> a.image-ultimate-button{ float: left ;} </style>").appendTo(".live-data-preview");
                    jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?> a.image-ultimate-button{ margin-left:" + jQuery('#bottom-margin-left').val() + "% ;} </style>").appendTo(".live-data-preview");
                    jQuery(".bottom-margin-right-js").slideUp();
                    jQuery(".bottom-margin-left-js").slideDown();
                }
                if (idvalue === 'margin: 0 auto ;') {
                    jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?> a.image-ultimate-button{ margin: 0 auto ;} </style>").appendTo(".live-data-preview");
                    jQuery(".bottom-margin-right-js").slideUp();
                    jQuery(".bottom-margin-left-js").slideUp();
                }
                if (idvalue === 'float: right;') {
                    jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?> a.image-ultimate-button{ float: right;} </style>").appendTo(".live-data-preview");
                    jQuery("<style type='text/css'> .image-ultimate-hover-<?php echo $styleid; ?> a.image-ultimate-button{ margin-right:" + jQuery('#bottom-margin-right').val() + "% ;} </style>").appendTo(".live-data-preview");
                    jQuery(".bottom-margin-right-js").slideDown();
                    jQuery(".bottom-margin-left-js").slideUp();
                }
            });
            jQuery("#iheu-image-style-square").on("change", function () {
                if (jQuery('#iheu-image-style-square').attr('checked')) {
                    jQuery(".image-ultimate-hover-<?php echo $styleid; ?>").removeClass("image-ultimate-hover-circle");
                }
            });
            jQuery("#iheu-image-style-circle").on("change", function () {
                if (jQuery('#iheu-image-style-circle').attr('checked')) {
                    jQuery(".image-ultimate-hover-<?php echo $styleid; ?>").addClass("image-ultimate-hover-circle");
                }
            });
        });
    </script>
    <?php
}
