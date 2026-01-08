<h1><?php
if($add) echo 'ADD ';
else if($edit) echo 'EDIT ';
else if($delete) echo 'DELETE ';
?> DEALS</h1>
<p>&nbsp;</p>

<?php if($add || $edit){ ?>
    <a href="deals" class="button">&larr; &nbsp;BACK</a>
    <p>&nbsp;</p>
    <!-- Form -->
    <form method="post" action="" enctype="multipart/form-data">
        <?php if(isset($_GET['edit']) || isset($_POST['form']['id'])){ ?>
            <input type="hidden" name="form[id]" value="<?=(isset($_GET['edit']))? $_GET['edit'] : $_POST['form']['id']?>" />
        <?php } ?>
        <div class="dataEntry">
            <!-- Message -->
            <?php if(isset($_GET['success'])){ ?>
                <div class="error txtRed">
                    Success Saving Deals
                </div>
            <?php } ?>
            <?php if(isset($valid) && !$valid){ ?>
                <div class="error txtRed backgroundLightRed"> 
                    <?php
                    $errorArray =   array();
                    if(isset($DealsNameError)) { $errorArray[]   =   "Deals Name cannot be left blank"; }
                    if(isset($ExpiryDateError)) { $errorArray[]  =   "Deals Expiry Date cannot be left blank"; }
                    echo implode('<br />',$errorArray);
                    ?>
                </div>
            <?php } ?>
            <!-- Name -->
            <div>
                <label for="form[DealsName]" <?php if(isset($DealsNameError)) echo 'class="txtRed osbold"'; ?>>Deals Name <span class="txtRed">*</span></label>
                <input id="form[DealsName]" name="form[DealsName]" type="text" placeholder="Deals Name" <?php if(isset($dataValues['DealsName'])) echo 'value="'.$dataValues['DealsName'].'"';?> />
            </div>
            <!-- Expire date -->
            <div>
                <?php
                $expiryDate = (isset($dataValues['ExpiryDate']))? explode(' ', $dataValues['ExpiryDate']) : ''; //get expiry date in the date input acceptable format
                if(is_array($expiryDate))  $expiryDate = $expiryDate[0];
                ?>
                <label for="form[ExpiryDate]" <?php if(isset($ExpiryDateError)) echo 'class="txtRed osbold"'; ?>>Deals Expiry Date (MM/DD/YYYY) <span class="txtRed">*</span></label>
                <input id="form[ExpiryDate]" class="deals__input-expiry" name="form[ExpiryDate]" type="date" placeholder="Deals Expiry Date" value="<?=$expiryDate?>"/>
            </div>
            <!-- Archive -->
            <div>
                <label for="form[Archive]">Active on Website? <span class="txtRed">*</span></label>
                <select id="form[Archive]" name="form[Archive]">
                    <option value="Y" <?php if(isset($dataValues['Archive']) && $dataValues['Archive']=="Y") echo 'selected';?>>No</option>
                    <option value="N" <?php if(isset($dataValues['Archive']) && $dataValues['Archive']=="N") echo 'selected';?>>Yes</option>
                </select>
            </div>
            <div class="deals__category-wrapper">
                <h3 class="deals__category-title">Select the range where the deals will be valid</h3>
                <span class="deals__category-desc">
                    If you select region, all tours belong to the region will be affected <br />
                    If you enter tourcode, a tour which has a same tourcode will be affected <br />
                    If you select region and enter tourcode, all tours belongs to the region plus a tour with the same tourcode will be affected
                </span>
                <br /><br />
                <!-- Select Regions -->
                <div>
                    <label>Select Region :</label>
                    <span class="deals__region-wrapper">
                        <select name="form[RegionID]" class="deals__region">
                            <option value="-">Select Region</option>
                            <?php foreach($regions as $rkey => $rvalue){?>
                                <option value="<?=$rkey?>" <?php if($rkey == $dataValues['RegionID']) echo 'selected'; ?>><?=$rvalue['RegionName']?></option>
                            <?php }?>
                        </select>
                    </span>
                </div>
                <!-- Select Destination -->
                <div>
                    <label>Select Destination: </label>
                    <span class="deals__region-wrapper">
                        <select class="deals__dest-region">
                            <option value="-">Select Region First</option>
                            <?php foreach($regions as $rkey => $rvalue){?>
                                <option value="<?=$rkey?>"><?=$rvalue['RegionName']?></option>
                            <?php }?>
                        </select>
                    </span>
                    <span class="deals__dest-wrapper">
                        <select name="form[DestinationID]" class="deals__dest">
                        	<?php if(isset($dataValues['DestinationID']) && !empty($dataValues['DestinationID'])) { ?>
								<?php foreach($destinations as $dekey=>$devalue) {?>
                                	<option value="<?=$dekey?>" <?php if($dekey == $dataValues['DestinationID']) echo 'selected'; ?>><?=$devalue['DestinationName']?></option>
                                <?php } ?>
							<?php } else { ?>
                            <option value="-">-</option>
                            <?php } ?>
                        </select>
                    </span>
                </div>
                <!-- Select province -->
                <div>
                    <label>Select Province: </label>
                    <span class="deals__region-wrapper">
                        <select class="deals__prov-region">
                            <option value="-">Select Region First</option>
                            <?php foreach($regions as $rkey => $rvalue){?>
                                <option value="<?=$rkey?>"><?=$rvalue['RegionName']?></option>
                            <?php }?>
                        </select>
                    </span>
                    <span class="deals__prov-wrapper">
                        <select name="form[ProvinceID]" class="deals__prov">
                            <?php if(isset($dataValues['ProvinceID']) && !empty($dataValues['ProvinceID'])) { ?>
								<?php foreach($provinces as $dekey=>$devalue) {?>
                                	<option value="<?=$dekey?>" <?php if($dekey == $dataValues['ProvinceID']) echo 'selected'; ?>><?=$devalue['ProvinceName']?></option>
                                <?php } ?>
							<?php } else { ?>
                            <option value="-">-</option>
                            <?php } ?>
                        </select>
                    </span>
                </div>
                <!-- Select place -->
                <div>
                    <label>Select Place: </label>
                    <span class="deals__region-wrapper">
                        <select class="deals__place-region">
                            <option value="-">Select Region First</option>
                            <?php foreach($regions as $rkey => $rvalue){?>
                                <option value="<?=$rkey?>"><?=$rvalue['RegionName']?></option>
                            <?php }?>
                        </select>
                    </span>
                    <span class="deals__dest-wrapper">
                        <select class="deals__place-dest">
                            <option value="-">-</option>
                        </select>
                    </span>
                    <span class="deals__place-wrapper">
                        <select name="form[PlaceID]" class="deals__place">
                            <?php if(isset($dataValues['PlaceID']) && !empty($dataValues['PlaceID'])) { ?>
								<?php foreach($places as $dekey=>$devalue) {?>
                                	<option value="<?=$dekey?>" <?php if($dekey == $dataValues['PlaceID']) echo 'selected'; ?>><?=$devalue['PlaceName']?></option>
                                <?php } ?>
							<?php } else { ?>
                            <option value="-">-</option>
                            <?php } ?>
                        </select>
                    </span>
                </div>
                <!-- Select country -->
                <div>
                    <label>Select Country: </label>
                    <span class="deals__country-wrapper">
                        <select name="form[CountryID]" class="deals__country">
                            <option value="-">Select Country</option>
                            <?php foreach($countries as $cvalue){?>
                                <option value="<?=$cvalue['CountryID']?>" <?php if($cvalue['CountryID'] == $dataValues['CountryID']) echo 'selected'; ?>><?=(isset($cvalue['CountryName2']) && !empty($cvalue['CountryName2']))? $cvalue['CountryName2'] : $cvalue['CountryName1']?></option>
                            <?php } ?>
                        </select>
                    </span>
                </div>
                <!-- Select keyword -->
                <div>
                    <label>Select Keyword: </label>
                    <span class="deals__keyword-wrapper">
                        <select name="form[KeywordID]" class="deals__keyword">
                            <option value="-">Select Keyword</option>
                            <?php foreach($keywords as $kkey => $kvalue){?>
                                <option value="<?=$kkey?>" <?php if($kkey == $dataValues['KeywordID']) echo 'selected' ?>><?=$kvalue['KeywordName']?></option>
                            <?php } ?>
                        </select>
                    </span>
                </div>
                <!-- Select tour -->
                <div>
                    <label>Select TourCode: </label>
                    <input name="form[TourID]" type="text" placeholder="Tourcode" value="<?=($dataValues['TourID'])? $dataValues['TourID'] : ''?>" />
                </div>
            </div>
            
            <!-- Image -->
            <?php if(is_allowed('UpdateGallery')){ ?>
                <div class="tourImageUpload">
                    <div class="ossbold mediumlargetext">Deals Image</div>
                    <span class="smalltext">(please upload an image at least 300px (270x300) height)</span><br /><br />
                    <input type="file" name="Thumbnail" accept=".png, .jpg, .jpeg" id="imgInpThumbnail" />
                    <?php if(file_exists($scan_dir_thumb.$_GET['edit'].".jpg")) {?><br /><br />
                        <img src="<?=$target_dir_thumb.$_GET['edit'].".jpg?v=".rand(0,1000).""?>" width="200" id="thumbnail" class="deals__thumbnail"/>
                    <?php }else{ ?>
                        <img src="<?=$target_dir_thumb.$_GET['edit'].".jpg?v=".rand(0,1000).""?>" width="200" id="thumbnail" class="hidden deals__thumbnail"/>
                    <?php } ?>
                    <div><span class="smalltext">You must re-upload picture for new Image Credit to activate</span><br /><input type="text" name="form[ImageCredit2]" maxlength="35" placeholder="Image Credit" <?php if(isset($dataValues['ImageCredit2'])) echo 'value="'.$dataValues['ImageCredit2'].'"';?>></div>
                </div>
            <?php } ?>
        </div>
        
        <p>&nbsp;</p><br />
        <input type="submit" value="<?php if($add) echo "ADD"; else echo "EDIT";?> DEALS" />
    </form>
<?php }else if($delete) { ?>
    <a href="deals" class="button">&larr; &nbsp;BACK</a>
    <p>&nbsp;</p>
    <p>&nbsp;</p>
    <form method="post" action="deals">
    	<input type="hidden" name="delete" value="<?=$_GET['delete']?>">
        Are you sure you want to delete Deal ' <span class="txtRed"><?=$dataValues['DealsName'];?></span> ' ?
        <p>&nbsp;</p>
        <input type="submit" value="DELETE DEAL" />
    </form>
<?php

}else{ //main page ?>
<a href="deals&add" class="button">Add Deals</a>
<p>&nbsp;</p>
<?php if(isset($_GET['dconfirm'])) {?>
    <div class="error txtRed">
        Successfully deleted Deal: ' <?=$_GET['dconfirm']?> '
    </div>
    <p>&nbsp;</p>
<?php } ?>
<!-- Search deals -->
<div class="floatleft">
    <form method="get" action="deals">
        <select name="searchType">
            <option value="DealsName">Deal Name</option>
        </select>
        <input type="text" placeholder="Search Term" name="searchTerm" />
        <input type="submit" value="Search" />
    </form>
</div>
<div class="floatright">
    <form method="get" action="deals">
    	Deals Per Page:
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
<!-- End of search deals -->
<br />
<div class="table tableDetails">
    <div class="row">
        <div class="cell small"></div>
        <div class="cell">Deals Name</div>
        <div class="cell small"></div>
        <div class="cell small">Active?</div>
        <div class="cell small"></div>
    </div>
    <?php foreach($dealData as $dkey=>$dvalue){ ?>
        <div class="row">
            <div class="cell small"><a href="deals&edit=<?=$dkey?>" title="Edit <?=$dvalue['DealsName']?>">EDIT</a></div>
            <div class="cell"><?=$dvalue['DealsName']?></div>
            <div class="cell small"><a href="dealsprices&edit=<?=$dkey?>">Edit Prices</a></div>
            <div class="<?php if($dvalue['Archive']=='Y') echo 'backgroundLightRed'; else echo 'backgroundLightGreen'; ?> cell small"></div>
            <div class="cell small"><a href="deals&delete=<?=$dkey?>" title="Delete <?=$dvalue['DealsName']?>">DELETE</a></div>
        </div>
    <?php } ?>
</div>
<div class="pagination">
	<?php for($x=1; $x<=$numofPages; $x++) {?>
    <a href="keywordslocations<?php echo '?'.implode('&',$queriesP) ?>&p=<?=$x?>" class="pagination<?php echo $x; ?> <?php if((isset($_GET['p']) && $_GET['p']==$x) || ($x=='1' && !isset($_GET['p']))) echo 'active'; ?>" onclick="showhideTestimonial('<?php echo $x; ?>', '<?php echo $totalPageCount; ?>')"><?php echo $x; ?></a>
    <?php }  ?>
</div>
<?php } ?>

<script>
    //ADD OR EDIT
    $('.deals__dest-region').on('change', function(){ //retrieve destination list by region
       updateDestination($(this), $('.deals__dest'));
    });
    $('.deals__place-region').on('change', function(){ //retrieve destination list by region for place
        updateDestination($(this), $('.deals__place-dest'));
    });

    $('.deals__prov-region').on('change', function(){ //retrieve province list by region
        var province        =   '<?php echo addslashes(json_encode($provinces))?>'; //get province list
        province            =   JSON.parse(province);

        var selectedRegionID  =   $(this).children(':selected').val(); //get selected region

        var provOptionList  =   "<option value='-'>Select Province</option>";
        Object.keys(province).forEach(function(item){ //get provinces which has selected region id
            if(province[item].RegionID == selectedRegionID){
                provOptionList  +=  '<option value="'+item+'">' + province[item].ProvinceName + '</option>';
            }
        });
        //append option in select
        $('.deals__prov').empty();
        $('.deals__prov').append(provOptionList);
    });

    $('.deals__place-dest').on('change', function(){ //retrieve place list by destination
        var place           =   '<?php echo addslashes(json_encode($places))?>';
        place               =   JSON.parse(place);
        var selectedDestination =   $(this).children(':selected').val();
        var placeOptionList =   "<option value='-'>Select Place</option>";
        Object.keys(place).forEach(function(item){ //get places which have selected destination id
            let destinationIDs  =   (place[item].DestinationIDs)? place[item].DestinationIDs.split(',') : [];
            if(destinationIDs.includes(selectedDestination)){
                placeOptionList +=  '<option value="'+item+'">' + place[item].PlaceName + '</option>';
            }
        })
        //append option in select
        $('.deals__place').empty();
        $('.deals__place').append(placeOptionList);
    });

    function updateDestination(currentRegionObj, destObj){
        var destination     =   '<?php echo addslashes(json_encode($destinations))?>'; //get destination list
        destination         =   JSON.parse(destination);

        var selectedRegion  =   currentRegionObj.children(':selected').val(); //get selected region

        var destOptionList  =   "<option value='-'>Select Destination</option>";
        Object.keys(destination).forEach(function(item){ //get destinations which has selected region id
            let regionIDs = (destination[item].RegionIDs)? destination[item].RegionIDs.split(',') : [];
            if(regionIDs.includes(selectedRegion)){
                destOptionList  +=  '<option value="'+item+'">' + destination[item].DestinationName + '</option>';
            }
        });
        //append option in select
        destObj.empty();
        destObj.append(destOptionList);
    }
</script>