<h1><?php
    if($add) echo 'ADD ';
    if($edit) echo 'EDIT ';
    if($delete) echo 'DELETE ';
    ?> PROVINCE</h1>
<p>&nbsp;</p>

<?php
    if($add || $edit){
        ?>
        <a href="province" class="button">&larr; &nbsp;BACK</a>
        <?php
        if ($edit) {
        ?>
        <div class="floatright">
            <label>Language:</label>
            <select id="language">
                <option value="EN" selected>English</option>
                <option value="FR" <?php if (!empty($_GET['language']) && $_GET['language'] == 'FR') echo "selected"; ?>>French</option>
            </select>
        </div>
        <?php
        }
        ?>
        <p>&nbsp;</p>
        <!-- Form Content -->
        <form method="post" action="province" enctype="multipart/form-data">
            <?php 
            if((isset($_GET['edit']) || isset($_POST['form']['id'])) && $dataValues !== false) { 
            ?>
            <input type="hidden" name="form[id]" value="<?php if(isset($_GET['edit'])) echo $_GET['edit']; else echo $_POST['form']['id']; ?>" />
            <?php 
            }
            if (!empty($_GET['language']) || !empty($_POST['language'])) {
                ?>
                <input type="hidden" name="language" value="<?=!empty($_GET['language']) ? $_GET['language'] : $_POST['language']?>">
                <input type="hidden" name="originalID" value="<?=!empty($_GET['edit']) ? $_GET['edit'] : $_POST['originalID']?>">
            <?php
            }
            ?>
            <div class="dataEntry">
                <!-- Success -->
                <?php if(isset($_GET['success'])) {?>
                    <div class="error txtRed">
                        Success Saving Province
                    </div>
                <?php } ?>
                <!-- Validation - Error -->
                <?php
                if(isset($valid) && !$valid){
                    $errorArray =  array();
                    ?>
                    <div class="error txtRed backgroundLightRed">
                    <?php
                        if(isset($ProvinceNameError))               {$errorArray[]	=	"Province Name cannot be left blank";}
                        if(isset($ProvinceDescriptionError))        {$errorArray[] =   "Province Description cannot be left blank";}
                        if(isset($ProvinceMetaDescriptionError))    {$errorArray[] =   "Province Meta Description cannot be left blank";}
                        if(isset($ProvinceMetaTitleError))          {$errorArray[] =   "Province Meta Title cannot be left blank";}
                        echo implode('<br />',$errorArray);
                    ?>
                    </div>
                    <?php
                }
                ?>
                <span class="txtRed">* Required</span>
                <?php if (!$editable) echo '<br><span class="txtNavyBlue">** Language Independent (not editable)</span><br>'; ?>
                <!-- Select region -->
                <div class="ossbold center mediumlargetext">Select which Region the Province belongs to <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?><br /><span class="smalltext">* To Add more Regions: on the Top Menu, under Tour Details, click 'View Regions'</span></div>
                <div class="regionsShowcase">
                    <?php foreach($regions as $kkey=>$kvalue) { ?>
                    <div class="block">
                        <input type="radio" name="form[regions][]" value="<?=$kkey?>" id="<?=$kkey?>Region" <?php if(($kkey == $dataValues['RegionID'] || $kkey ==  $dataValues['regions'][0]) || ($kkey == $originalData['RegionID']) || ($kkey == $originalData['regions']['0'])) echo "checked"; ?> <?php if (!$editable) echo "disabled"; ?>>
                        <label for="<?=$kkey?>Region"><?=$kvalue['RegionName']?></label>
                        <?php
                        if (!$editable) {
                            if (($kkey == $dataValues['RegionID'] || $kkey ==  $dataValues['regions'][0]) || ($kkey == $originalData['RegionID'] || $kkey == $originalData['regions']['0'])) {
                        ?>
                        <input type="hidden" name="form[regions][]" value="<?=$kkey?>">
                        <?php
                            }
                        }
                        ?>
                    </div>
                    <?php } ?>
                </div>
                <p>&nbsp;</p>
                <!-- Province name -->
                <div>
                    <label for="form[ProvinceName]" <?php if(isset($ProvinceNameError)) echo "class='txtRed osbold'"; ?>>Province Name <span class="txtRed">*</span></label>
                    <input id="form[ProvinceName]" name="form[ProvinceName]" type="text" placeholder="Province Name" <?php if(isset($dataValues['ProvinceName'])) echo "value='".$dataValues['ProvinceName']."'"; ?>/>
                </div>
                <!-- Secondary Province name -->
                <div>
                    <label for="form[ProvinceSecondaryName]">Secondary Province Name</label>
                    <input id="form[ProvinceSecondaryName]" name="form[ProvinceSecondaryName]" type="text" placeholder="Secondary Province Name" <?php if(isset($dataValues['ProvinceSecondaryName'])) echo "value='".$dataValues['ProvinceSecondaryName']."'"; ?>/>
                </div>
                <!-- URL -->
                <div>
                    <label for="form[ProvinceFriendlyUrl]" <?php if(isset($ProvinceFriendlyUrlError))echo 'class="txtRed osbold"'; ?>>Province URL <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?><br /><span class="smalltext">If not set, URL is created based on the province name</span></label>
                    <input id="form[ProvinceFriendlyUrl]" name="form[ProvinceFriendlyUrl]" type="text" placeholder="Province URL" <?php if(isset($dataValues['ProvinceFriendlyUrl'])) echo 'value="'.$dataValues['ProvinceFriendlyUrl'].'"'; if(isset($originalData['ProvinceFriendlyUrl'])) echo 'value="'.$originalData['ProvinceFriendlyUrl'].'"';?> <?php if (!$editable) echo "disabled"; ?>>
                    <?php
                    if (!$editable) {
                    ?>
                    <input type="hidden" name="form[ProvinceFriendlyUrl]" value="<?=!empty($dataValues['ProvinceFriendlyUrl']) ? $dataValues['ProvinceFriendlyUrl'] : $originalData['ProvinceFriendlyUrl']; ?>">
                    <?php
                    }
                    ?>
                </div>
                <!-- Province Short content -->
                <div>
                    <label for="form[ProvinceShortDescription]">Province Short Content</label>
                    <textarea id="form[ProvinceShortDescription]" class="descriptionMCE" name="form[ProvinceShortDescription]"><?php if(isset($dataValues['ProvinceShortDescription'])) echo $dataValues['ProvinceShortDescription']; ?></textarea>
                </div>
                <!-- Province content -->
                <div>
                    <label for="form[ProvinceDescription]"  <?php if(isset($ProvinceDescriptionError)) echo "class='txtRed osbold'"; ?>>Province Content (Popup Content - Only shows if additional info section is empty on the page) </label>
                    <textarea id="form[ProvinceDescription]" class="descriptionMCE" name="form[ProvinceDescription]" ><?php if(isset($dataValues['ProvinceDescription'])) echo $dataValues['ProvinceDescription']; ?></textarea>
                </div>
                <!-- Province meta title -->
                <div>
                    <label for="form[ProvinceMetaTitle]" <?php if(isset($ProvinceMetaTitleError)) echo 'class="txtRed osbold"' ; ?>>Province Meta Title<span class="txtRed">*</span></label>
                    <input id="form[ProvinceMetaTitle]" name="form[ProvinceMetaTitle]" type="text" placeholder="Province Meta Title" maxlength="250" value="<?php echo (isset($dataValues['ProvinceMetaTitle']))? $dataValues['ProvinceMetaTitle'] : '' ?>" />
                </div>
                <!-- Province meta description -->
                <div>
                    <label for="form[ProvinceMetaDescription]"  <?php if(isset($ProvinceMetaDescriptionError)) echo "class='txtRed osbold'"; ?>>Province Meta Content<br /><span class="smalltext">(SEO - 150 Max Char)</span></label>
                    <textarea id="form[ProvinceMetaDescription]" name="form[ProvinceMetaDescription]" ><?php if(isset($dataValues['ProvinceMetaDescription'])) echo $dataValues['ProvinceMetaDescription']; ?></textarea>
                </div>
                <!-- Active? -->
                <div>
                    <label for="form[Archive]">Active on Website? <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?></label>
                    <select id="form[Archive]" name="form[Archive]" <?php if (!$editable) echo "disabled"; ?>>
                        <option value="N" <?php if((isset($dataValues['Archive']) && $dataValues['Archive']=="N") || (isset($originalData['Archive']) && $originalData['Archive'] == 'N')) echo 'selected';?>>Yes</option>
                        <option value="Y" <?php if((isset($dataValues['Archive']) && $dataValues['Archive']=="Y") || (isset($originalData['Archive']) && $originalData['Archive'] == 'Y')) echo 'selected';?>>No</option>
                    </select>
                    <?php
                    if (!$editable) {
                    ?>
                    <input type="hidden" name="form[Archive]" value="<?=!empty($dataValues['Archive']) ? $dataValues['Archive'] : $originalData['Archive']; ?>">
                    <?php
                    }
                    ?>
                </div>
                <!-- Hidden -->
                <div>
                    <label for="form[Hidden]">Landing Page Hidden? <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?></label>
                    <select id="form[Hidden]" name="form[Hidden]" <?php if (!$editable) echo "disabled"; ?>>
                        <option value="N" <?php if((isset($dataValues['Hidden']) && $dataValues['Hidden']=="N") || (isset($originalData['Hidden']) && $originalData['Hidden'] == 'N')) echo 'selected';?>>No</option>
                        <option value="Y" <?php if((isset($dataValues['Hidden']) && $dataValues['Hidden']=="Y") || (isset($originalData['Hidden']) && $originalData['Hidden'] == 'Y')) echo 'selected';?>>Yes</option>
                    </select>
                    <?php 
                    if (!$editable) {
                    ?>
                    <input type="hidden" name="form[Hidden]" value="<?=!empty($dataValues['Hidden']) ? $dataValues['Hidden'] : $originalData['Hidden']; ?>">
                    <?php
                    }
                    ?>
                </div>
                <br /><br />
                <!-- Image -->
                <div class="ossbold mediumlargetext">Province Image <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?></div>
                <span class="smalltext">(please upload an image at least 1920px width (ex 1920x600) with a ratio of 16:5).</span><br /><br />
                <input type="file" name="mainImage" accept=".png, .jpg, .jpeg" id="imgInpmain" <?php if (!$editable) echo "disabled"; ?>>
                <?php if(file_exists($scan_dir.$_POST['originalID'].".jpg")) {?><br /><br />
                    <img src="<?=$target_dir.$_POST['originalID'].".jpg?v=".rand(0,1000).""?>" width="250" id="mainImage"  />
                <?php } 
                else if(file_exists($scan_dir.$_GET['edit'].".jpg")) {?><br /><br />
                    <img src="<?=$target_dir.$_GET['edit'].".jpg?v=".rand(0,1000).""?>" width="250" id="mainImage"  />
                <?php } ?>
                <div>
                    <span class="smalltext">You must re-upload picture for new Image Credit to activate</span>
                    <br />
                    <input type="text" name="form[ImageCredit]" maxlength="35" placeholder="Image Credit" <?php if(isset($dataValues['ImageCredit'])) echo "value='".$dataValues['ImageCredit']."'"; if (isset($originalData['ImageCredit'])) echo "value='" . $originalData['ImageCredit'] . "'";?> <?php if (!$editable) echo "disabled"; ?>>
                    <?php
                    if (!$editable) {
                    ?>
                    <input type="hidden" name="form[ImageCredit]" value="<?=!empty($dataValues['ImageCredit']) ? $dataValues['ImageCredit'] : $originalData['ImageCredit']; ?>">
                    <?php
                    }
                    ?>
                </div>
                <div>
                    <label for="form[ProvinceBannerImgAlt]">Banner Image Alt <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?></label>
                    <input type="text" id="form[ProvinceBannerImgAlt]" name="form[ProvinceBannerImgAlt]" placeholder="Banner Image Alt" <?php if(isset($dataValues['ProvinceBannerImgAlt'])) echo 'value="'.$dataValues['ProvinceBannerImgAlt'].'"'; if (isset($originalData['ProvinceBannerImgAlt'])) echo 'value="' . $originalData['ProvinceBannerImgAlt'] . '"'; ?> <?php if (!$editable) echo "disabled"; ?>>
                    <?php
                    if (!$editable) {
                    ?>
                    <input type="hidden" name="form[ProvinceBannerImgAlt]" value="<?=!empty($dataValues['ProvinceBannerImgAlt']) ? $dataValues['ProvinceBannerImgAlt'] : $originalData['ProvinceBannerImgAlt']; ?>">
                    <?php
                    }
                    ?>
                </div>
                <br /><br />
                <!-- Thumbnail image -->
                <div class="tourImageUpload">
                    <div class="ossbold mediumlargetext">Place Thumbnail <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?></div>
                    <span class="smalltext">(please upload an image at least 300px (270x300) height)</span><br /><br />
                    <input type="file" name="Thumbnail" accept=".png, .jpg, .jpeg" id="imgInpThumbnail" <?php if (!$editable) echo "disabled"; ?>>
                    <?php if(file_exists($scan_dir_thumb.$_POST['originalID'].".jpg")) {?><br /><br />
                        <img src="<?=$target_dir_thumb.$_POST['originalID'].".jpg?v=".rand(0,1000).""?>" width="200" id="thumbnail"  />
                    <?php }
                    else if(file_exists($scan_dir_thumb.$_GET['edit'].".jpg")) {?><br /><br />
                        <img src="<?=$target_dir_thumb.$_GET['edit'].".jpg?v=".rand(0,1000).""?>" width="200" id="thumbnail"  />
                    <?php } ?>
                    <div>
                        <span class="smalltext">You must re-upload picture for new Image Credit to activate</span>
                        <br />
                        <input type="text" name="form[ImageCredit2]" maxlength="35" placeholder="Image Credit" <?php if(isset($dataValues['ImageCredit2'])) echo "value='".$dataValues['ImageCredit2']."'"; if (isset($originalData['ImageCredit2'])) echo "value='" . $originalData['ImageCredit2'] . "'"; ?> <?php if (!$editable) echo "disabled"; ?>>
                        <?php
                        if (!$editable) {
                        ?>
                        <input type="hidden" name="form[ImageCredit2]" value="<?=!empty($dataValues['ImageCredit2']) ? $dataValues['ImageCredit2'] : $originalData['ImageCredit2']; ?>">
                        <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
            <p>&nbsp;</p><br />
            <ul id="tabs-titles">
                <li class="current additional-info">Additional <br />Info</li>
                <li class="video">Video <?php if (!$editable) echo '<span class="txtNavyBlue">**</span>'; ?></li>
            </ul>
            <ul id="tabs-contents" class="tourDets">
                 <!-- Additional Info -->
                <li>
                    <div class="content">
                        <div class="table">
                            <div class="row">
                                <div class="cell">
                                    <div class="appendAdditionalInfobutton inline">
                                        <input type="button" value="&#43; Add Additional Info" class="increment appendingAdditionalInfo">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
                <!-- Video -->
                <li>
                    <div class="content">
                        <div class="table">
                            <div class="row">
                                <div class="cell">
                                    <div class="appendvideobutton inline" <?php if (!$editable) echo 'style="display: none;"'; ?>><input type="button" value="&#43; Add More Videos" class="increment appendingvideo"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
            </ul>
            <div class="clearfloat"></div><p>&nbsp;</p><br />
            <input type="submit" value="<?php if($add) echo "ADD"; else echo "EDIT";?> PROVINCE" />
        </form>

        <script>
            var i = 1;
            var x = 1;
            
            $(".appendingvideo").click(function(){
                createVideos("");    
            });   
            $('.appendingAdditionalInfo').click(function(){
                createAdditionalInfo("", "");
            });

            function createVideos(text){
                $('.appendvideobutton').before('<div class="video block" id="videoappend'+i+'"><label></label><input type="text" name="form[Videos][]" placeholder="Video Link" value="'+text+'" <?php if (!$editable) echo "disabled"; ?> /><?php if ($editable) { ?><a class="removebutton" onclick="removeline(\'videoappend\','+i+')" style="font-size:12px;margin-left:5px;cursor:pointer">remove</a><?php } ?><?php if (!$editable) { ?><input type="hidden" name="form[Videos][]" value="' + text + '"><?php } ?></div>')
                i++;
            }
            function createAdditionalInfo(sub, text = ""){
                let subject = '<label>Subject: </label><br /><input type="text" name="form[additionalInfo][subject][]" placeholder="Subject" value="' + sub + '" />';
                let content = '<br /><label>Description: </label><textarea class="descriptionMCE" name="form[additionalInfo][description][]">' + text + '</textarea>';
                $('.appendAdditionalInfobutton').before('<div class="additionalInfo block" id="additionalInfo'+x+'">'+subject+content+'<a class="removebutton" onclick="removeline(\'additionalInfo\','+x+')" style="font-size:12px;margin-left:5px;cursor:pointer">remove</a></div>');
                x++;

                //Change the textarea form - tinymce
                tinymce.remove('textarea');
                tinymce.init({
                        selector:'.descriptionMCE',
                        height: 250,
                        width: '60%',
                        menubar: false,
                        plugins: [
                            'advlist autolink lists link image charmap print preview anchor textcolor',
                            'searchreplace visualblocks code fullscreen',
                            'insertdatetime media table paste code help wordcount'
                        ],
                        toolbar: 'formatselect | bold italic underline strikethrough | bullist numlist | link',
                });
            }

            <?php foreach($videos as $video){?>
                createVideos('<?php echo addslashes($video); ?>');
            <?php }?>

            <?php foreach($additionalInfos as $avalue){
                $contentText = html_entity_decode($avalue['AdditionalInfoContent']);
                ?>
                createAdditionalInfo('<?=$avalue['AdditionInfoTitle']?>','<?=preg_replace("/[\r\n]*/","",addslashes($contentText))?>');
            <?php }?>

        </script>

        <?php
   
    }else if($delete){
    // Delete

        ?>
        <a href="province" class="button">&larr; &nbsp;BACK</a>
        <p>&nbsp;</p>
        <p>&nbsp;</p>
            <form method="post" action="province">
                <input type="hidden" name="delete" value="<?=$_GET['delete']?>">
                Are you sure you want to delete Province ' <span class="txtRed"><?=$dataValues['ProvinceName'];?></span> ' ?
                <p>&nbsp;</p>
            <input type="submit" value="DELETE PROVINCE" />
        </form>
        <?php
    
    }else{
    // Table
    
        ?>
        <?php
        if(is_allowed('AddProvince')){ ?>
        <a href="province?add" class="button">Add Province</a>
        <p>&nbsp;</p>
        <?php } ?>


        <?php if(isset($_GET['dconfirm'])) {?>
            <div class="error txtRed">
                Successfully deleted Province: ' <?=$_GET['dconfirm']?> '
            </div>
            <p>&nbsp;</p>
        <?php } ?>
        <p>&nbsp;</p>


        <div class="floatleft">
            <form method="get" action="province">
                <select name="searchType">
                    <option value="provinceName">Province Name</option>
                    <option value="provinceDescription">Province Description</option>
                </select>
                <input type="text" placeholder="Search Term" name="searchTerm">
                <input type="submit" value="Search">
            </form>
        </div>
        <div class="floatright">
            <form method="get" action="province">
                Province Per Page:
                <select name="perPage" onchange="this.form.submit()">
                    <option value="15" <?php if(isset($_GET['perPage']) && $_GET['perPage']=="15") echo 'selected'; ?>>15</option>
                    <option value="30" <?php if(isset($_GET['perPage']) && $_GET['perPage']=="30") echo 'selected'; ?>>30</option>
                    <option value="50" <?php if(isset($_GET['perPage']) && $_GET['perPage']=="50") echo 'selected'; ?>>50</option>
                </select>
            </form>
        </div>
        <div class="clearfloat"></div>
            <?php if(isset($_GET['searchTerm']) && !empty($_GET['searchTerm'])) { ?>
                <br />
                <div class="txtNavyBlue">Showing Search Results for ' <span class="ossbold"><?=$_GET['searchTerm']?></span> '</div>
            <?php }?>
        <br />
        <!-- Table -->
        <div class="table tableDetails">
            <div class="row">
                <?php if(is_allowed('UpdateProvince')) {?><div class="cell small"></div><?php } ?>
                <div class="cell">Province Friendly Url</div>
                <div class="cell">Province Name</div>
                <div class="cell">Province Description</div>
                <?php if(is_allowed('UpdateProvince')) { ?><div class="cell"></div><?php } ?>
                <div class="cell small">Active?</div>
                <?php if(is_allowed('DeleteProvince')) { ?><div class="cell small"></div><?php } ?>
            </div>
            <?php foreach($data as $ukey=>$uvalue){
                ?>
                <div class="row">
            <?php if(is_allowed('UpdateProvince')) {?><div class="cell small"><a href="province?edit=<?=$ukey?>" title="Edit <?php echo $uvalue['ProvinceName']; ?>">EDIT</a></div><?php } ?>
                    <div class="cell">
                        <?php if($uvalue['Archive'] =='N') { ?>
                            <a href="/province/<?=$uvalue['ProvinceFriendlyUrl']?>" title="<?=$uvalue['ProvinceName']?>" target="_blank">
                        <?php } ?>
                        <?php echo $uvalue['ProvinceFriendlyUrl']; ?>
                        <?php if($uvalue['Archive'] =='N') { ?>
                            </a>
                        <?php } ?>
                    </div>
                    <div class="cell"><?php echo $uvalue['ProvinceName']; ?></div>
                    <div class="cell"><?php echo strip_tags(limit_words($uvalue['ProvinceDescription'], 30)); ?></div>
                    <?php if(is_allowed('UpdateProvince')) { ?><div class="cell small"><a href="popular-trip&province=<?=$uvalue['ProvinceFriendlyUrl']?>">Edit Popular trip</a></div><?php } ?>
                    <div class="<?php if($uvalue['Archive']=='Y') echo 'backgroundLightRed'; else echo 'backgroundLightGreen'; ?> cell small"></div>
                    <?php if(is_allowed('DeleteProvince')) { ?><div class="cell small"><a href="province?delete=<?=$ukey?>" title="Delete <?php echo $uvalue['ProvinceName']; ?>">DELETE</a></div><?php } ?>
                </div>
                <?php
            }?>
        </div>
        <div class="pagination">
            <?php for($x=1; $x<=$numofPages; $x++) {?>
            <a href="province<?php echo '?'.implode('&',$queriesP) ?>&p=<?=$x?>" class="pagination<?php echo $x; ?> <?php if((isset($_GET['p']) && $_GET['p']==$x) || ($x=='1' && !isset($_GET['p']))) echo 'active'; ?>" onclick="showhideTestimonial('<?php echo $x; ?>', '<?php echo $totalPageCount; ?>')"><?php echo $x; ?></a>
            <?php }  ?>
        </div>
        <?php
    }
?>

<script>
    function readThumbnail(input){
        if(input.files && input.files[0]){
            var reader  =   new FileReader();

            reader.onload = function (e){
                $('#thumbnail').attr('src', e.target.result);
            }

            reader.readAsDataURL(input.files[0]);
        }
    }
    $('input[name="Thumbnail"]').change(function(){
        readThumbnail(this);
    });

    $('input[name="mainImage"]').change(function(){
        readMainImage(this);
    });

    function readMainImage(input){
        if(input.files && input.files[0]){
            var reader  =   new FileReader();

            reader.onload = function (e){
                $('#mainImage').attr('src', e.target.result);
            }

            reader.readAsDataURL(input.files[0]);
        }
    }


</script>