<h1>
    <?php
        if($add) echo 'Add';
        if($edit) echo 'Edit';
        if($delete) echo 'Delete';
    ?>
    Agent Gallery Image
</h1>
<p>&nbsp;</p>

<?php if($add || $edit){ ?>
    <a href="agent-gallery" class="button">&larr; &nbsp;BACK</a>
    <p>&nbsp;</p>
    <form method="post" action="" enctype="multipart/form-data">
        <?php if(isset($_GET['edit']) || isset($_POST['form']['id'])) { ?>
            <input type="hidden" name="form[id]" value="<?php if(isset($_GET['edit'])) echo $_GET['edit']; else echo $_POST['form']['id']; ?>" />
        <?php }?>
        <?php if(isset($_POST['form'])) { $dataValues	=	$_POST['form']; } ?>
        <div class="dataEntry">
            <!-- Message -->
            <?php if(isset($_GET['successfullyUpdated'])) {?>
                <div class="error txtRed">
                    Success Saving Video Url
                </div>
            <?php } ?>
            <?php if(isset($valid) && !$valid) { $errorArray	=	array(); ?>
            <div class="error txtRed backgroundLightRed"> 
                <?php
                    if(isset($FileUploadError)) 	{ $errorArray[]	=	"File should be uploaded & file restrict to at most 2MB"; }
                    echo implode('<br />',$errorArray);
                ?>
            </div>
            <?php } ?>
            <!-- Eof Message -->

            <!-- Form -->
            <?php if(!isset($_GET['edit'])) { ?>
            <div>
                <label for="files">Select Image(.jpg, .jpeg) restrict to at most 2MB: <span class="txtRed">*</span></label>
                <input id="gallery-photo-add" type="file" name="form[image][]" accept=".jpg, .jpeg"  />
                <output id="result">
            </div>
            <?php } else { 
                if(isset($dataValues['PlaceID']) && !empty($dataValues['PlaceID'])) {
                    $original_dir	=	'https://www.andersonvacations.ca/images/gallery/places/'. $dataValues['PlaceID'].'/';
                }
                if(isset($dataValues['TourID']) && !empty($dataValues['TourID'])) {
                    $original_dir	=	'https://www.andersonvacations.ca/images/gallery/tours/'. $dataValues['TourID'].'/';
                }
                if(isset($dataValues['FaID']) && !empty($dataValues['FaID'])) {
                    $original_dir	=	'https://www.andersonvacations.ca/images/gallery/featured-activities/'. $dataValues['FaID'].'/';
                }
                if(isset($dataValues['RegionID']) && !empty($dataValues['RegionID'])){
                    $original_dir   =   'https://www.andersonvacations.ca/images/gallery/region/'. $dataValues['RegionID'].'/';
                }
                if(isset($dataValues['DestinationID']) && !empty($dataValues['DestinationID'])){
                    $original_dir   =   'https://www.andersonvacations.ca/images/gallery/destination/'. $dataValues['DestinationID'].'/';
                }
            ?>	
                <div>
                    <label>Image</label>
                    <img src="<?php echo $original_dir."large/".$dataValues['Link']; ?>" width="450" />
                    <input type="hidden" name="form[Link]" value="<?php if(isset($dataValues['Link'])) echo $dataValues['Link']; ?>" />
                </div>
            <?php } ?>
            <!-- <div>
                <label for="form[ImageOrder]" <?php if(isset($ImageOrderError)) echo 'class="txtRed osbold"'; ?>>Order</label>
                <input id="form[ImageOrder]" name="form[ImageOrder]" type="text" placeholder="Image Order" <?php if(isset($dataValues['ImageOrder'])) echo 'value="'.$dataValues['ImageOrder'].'"';?> />
            </div> -->
            <div>
                <label for="form[Caption]" <?php if(isset($CaptionError)) echo 'class="txtRed osbold"'; ?>>Caption</label>
                <input id="form[Caption]" name="form[Caption]" type="text" placeholder="Caption" <?php if(isset($dataValues['Caption'])) echo 'value="'.$dataValues['Caption'].'"';?> />
            </div>
            <div>
                <label for="form[ImageCredit]" <?php if(isset($ImageCreditError)) echo 'class="txtRed osbold"'; ?>>Image Credit</label>
                <input id="form[ImageCredit]" name="form[ImageCredit]" type="text" placeholder="Image Credit" <?php if(isset($dataValues['ImageCredit'])) echo 'value="'.$dataValues['ImageCredit'].'"';?> />
            </div>
            <br />
            <hr />
            <br />
            <div>
                <p>Connect current image with region, destination, place, or tour. Select only one.</p>
            </div>
            <!-- If region, destination or tour -->
            <div>
                <label for="form[RegionID]" <?php if(isset($RegionIDError)) echo 'class="txtRed osbold"'; ?>>Region</label>
                <select id="regionSelect" name="form[RegionID]">
                    <option value="-">SELECT A REGION</option>
                    <?php foreach($regions as $rkey=>$rvalue){ ?>
                    <option value="<?=$rkey?>" <?php if($rkey==$dataValues['RegionID']) echo "selected"; ?>><?=$rvalue['RegionName']?></option>
                    <?php } ?>
                </select>
            </div>
            <div>
                <label for="form[DestinationID]" <?php if(isset($DestinationIDError)) echo 'class="txtRed osbold"'; ?>>Destination</label>
                <select id="destinationSelect" name="form[DestinationID]"> 
                    <option value="-">OR SELECT A DESTINATION</option>
                    <?php foreach($destinations as $dkey=>$dvalue){ ?>
                    <option value="<?=$dkey?>" <?php if($dkey==$dataValues['DestinationID']) echo "selected"; ?>><?=$dvalue['DestinationName']?></option>
                    <?php } ?>
                </select>
            </div>
            <div>
                <label for="form[PlaceID]" <?php if(isset($PlaceIDError)) echo 'class="txtRed osbold"'; ?>>Place</label>
                <select id="placeSelect" name="form[PlaceID]">
                    <option value="-">OR SELECT A PLACE</option>
                    <?php foreach($places as $pkey=>$pvalue){ ?>
                    <option value="<?=$pkey?>" <?=($pkey==$dataValues['PlaceID'])? 'selected' : ''?>><?=$pvalue['PlaceName']?></option>
                    <?php } ?>
                </select>
            </div>
            <div>
                <label for="form[DestinationID]" <?php if(isset($TourIDError)) echo 'class="txtRed osbold"'; ?>>Tour</label>
                <input type="text" id="tourInput" name="form[TourID]" placeholder="OR ENTER TOURCODE" />
            </div>
            <br />
            <hr />
            <br />
            <!-- Eof if region, destination or tour -->
            <div>
                <label for="form[Archive]">Active on Website?</label>
                <select id="form[Archive]" name="form[Archive]">
                    <option value="N" <?php if(isset($dataValues['Archive']) && $dataValues['Archive']=="N") echo 'selected';?>>Yes</option>
                    <option value="Y" <?php if(isset($dataValues['Archive']) && $dataValues['Archive']=="Y") echo 'selected';?>>No</option>
                </select>
            </div>
            <br /><br />
            <!-- Submit -->
            <div>
                <input type="submit" value="<?=($add)? 'ADD' : 'EDIT'?> GALLERY IMAGE" />
            </div>
        </div>
    </form>
    <script>
        //IMAGE PREVIEW
        var imagePreview = function(input, placeToInsertImagePreview){
            if(input.files){
                var filesAmount = input.files.length;
                for(i=0; i<filesAmount; i++){
                    var reader = new FileReader();
                    reader.onload = function(event) {
                        $($.parseHTML('<img>')).attr('src', event.target.result).appendTo(placeToInsertImagePreview);
                    }
                    reader.readAsDataURL(input.files[i]);
                }
            }
        }

        $('#gallery-photo-add').on('change', function() {
            $('div.galleryPreview').html("");
            imagesPreview(this, 'div.galleryPreview');
        });

        //when selected, other reset
        $('select').on('change', function(e){
            let currentSelect = $(this).attr('id');
            if(currentSelect == 'regionSelect'){
                //reset dest & place
                $('#destinationSelect').val('-');
                $('#placeSelect').val('-');
            }else if(currentSelect == 'destinationSelect'){
                $('#regionSelect').val('-');
                $('#placeSelect').val('-');
            }else if(currentSelect == 'placeSelect'){
                $('#destinationSelect').val('-');
                $('#regionSelect').val('-');
            }
        })
    </script>
<?php }else if($delete){ ?>
<!-- Delete -->
    <a href="agent-gallery" class="button">&larr; &nbsp;BACK</a>
    <p>&nbsp;</p>
    <p>&nbsp;</p>
    <form method="post" action="agent-gallery">
    	<input type="hidden" name="delete" value="<?=$_GET['delete']?>">
        Are you sure you want to delete current image?
        <p>&nbsp;</p>
        <input type="submit" value="DELETE AGENT GALLERY IMAGE" />
    </form>
<!-- Eof Delete -->
<?php }else{ ?>
    <?php if(is_allowed('AddAgent')) {?>
        <a href="agent-gallery&add" class="button">Add Gallery Image</a>
        <p>&nbsp;</p>
    <?php } ?>

    <!-- Option content -->
    <div class="floatleft">
        <form method="get" action="agent-gallery">
            <select name="searchType">
                <option value="Caption">Image Caption</option>
                <option value="ImageCredit">Image Credit</option>
                <option value="TourName">Tour Name</option>
                <option value="DestinationName">Destination Name</option>
                <option value="RegionName">Region name</option>
            </select>
            <input type="text" placeholder="Search Term" name="searchTerm">
            <input type="submit" value="Search">
        </form>
    </div>
    <div class="floatright">
        <form method="get" action="agent-gallery">
            Image Per Page:
            <select name="perPage" onchange="this.form.submit()">
                <option value="15" <?php if((isset($_GET['perPage']) && $_GET['perPage']=="15")) echo 'selected'; ?>>15</option>
                <option value="30" <?php if((isset($_GET['perPage']) && $_GET['perPage']=="30") || !isset($_GET['perPage'])) echo 'selected'; ?>>30</option>
                <option value="50" <?php if((isset($_GET['perPage']) && $_GET['perPage']=="50")) echo 'selected'; ?>>50</option>
            </select>
        </form>
    </div>
    <div class="clearfloat"></div>
    <?php if(isset($_GET['searchTerm']) && !empty($_GET['searchTerm'])) { ?>
        <br />
        <div class="txtNavyBlue">Showing Search Results for ' <span class="ossbold"><?=$_GET['searchTerm']?></span> '</div>
    <?php }?>
    <!-- Eof Option -->

    <br />

    <!-- Table -->
    <div class="table tableDetails">
        <div class="row">
            <?php if(is_allowed('UpdateAgent')) {?><div class="cell small"></div><?php } ?>
            <div class="cell">Image Url</div>
            <div class="cell">Image Caption</div>
            <div class="cell">Image Credit</div>
            <div class="cell">Region Name</div>
            <div class="cell">Destination Name</div>
            <div class="cell">Place Name</div>
            <div class="cell">Tour Name</div>
            <div class="cell">Download Count</div>
            <div class="cell">Active?</div>
            <?php if(is_allowed('DeleteAgent')) {?><div class="cell small"></div><?php } ?>
            <div class="cell small"></div>
        </div>
        <?php foreach($galleryList as $gkey => $gvalue) { ?>
            <?php
            if(isset($gvalue['RegionID']) && !empty($gvalue['RegionID'])){
                $original_dir   =   'https://www.andersonvacations.ca/images/gallery/region/'. $gvalue['RegionID'].'/';
                $imageType      =   'region';
                $id             =   $gvalue['RegionID'];
            }
            if(isset($gvalue['DestinationID']) && !empty($gvalue['DestinationID'])){
                $original_dir   =   'https://www.andersonvacations.ca/images/gallery/destination/'. $gvalue['DestinationID'].'/';
                $imageType      =   'destination';
                $id             =   $gvalue['DestinationID'];
            }
            if(isset($gvalue['PlaceID']) && !empty($gvalue['PlaceID'])){
                $original_dir   =   'https://www.andersonvacations.ca/images/gallery/places/'. $gvalue['PlaceID'].'/';
                $imageType      =   'places';
                $id             =   $gvalue['PlaceID'];
            }
            if(isset($gvalue['TourID']) && !empty($gvalue['TourID'])){
                $original_dir   =   'https://www.andersonvacations.ca/images/gallery/tours/'. $gvalue['TourID'].'/';
                $imageType      =   'tours';
                $id             =   $gvalue['TourID'];
            }
            if(isset($gvalue['FaID']) && !empty($gvalue['FaID'])){
                $original_dir   =   'https://www.andersonvacations.ca/images/gallery/featured-activities/'. $gvalue['FaID'].'/';
                $imageType      =   'featured-activities';
                $id             =   $gvalue['FaID'];
            }
            ?>
            <div class="row">
                <?php if(is_allowed('UpdateAgent')) {?><div class="cell small"><a href="agent-gallery&edit=<?=$gkey?>" title="Edit Image">EDIT</a></div><?php } ?>
                <div class="cell"><a href="<?php echo $original_dir."large/".$gvalue['Link']; ?>" target="_blank"><img src="<?php echo $original_dir."thumbnail/".$gvalue['Link']; ?>" width="120" /></a></div>
                <div class="cell"><?php echo $gvalue['Caption']; ?></div>
                <div class="cell"><?php echo $gvalue['ImageCredit']; ?></div>
                <div class="cell"><?php echo $gvalue['RegionName']; ?></div> 
                <div class="cell"><?php echo $gvalue['DestinationName']; ?></div>
                <div class="cell"><?php echo $gvalue['PlaceName']; ?></div>
                <div class="cell"><?php echo $gvalue['TourName']; ?></div>
                <div class="cell small"><?=$gvalue['DownloadCount']?></div>
                <div class="<?php if($gvalue['Archive']=='Y') echo 'backgroundLightRed'; else echo 'backgroundLightGreen'; ?> cell small"></div>
                <?php if(is_allowed('DeleteAgent')) {?><div class="cell small"><a href="agent-gallery&delete=<?=$gkey?>" title="Delete Image">DELETE</a></div><?php } ?>
                <div class="cell small"><a href="<?=GALLERY_DOWNLOAD_URL . '?imageType=' . $imageType . '&id=' . $id . '&imageName=' . $gvalue['Link']?>" target="_blank" title="Download Image">DOWNLOAD</a></div>
            </div>
        <?php } ?>
    </div>

    <!-- Eof Table -->

    <!-- Pagination -->
    <div class="pagination">
        <?php for($x=1; $x<=$numofPages; $x++) {?>
        <a href="agent-gallery<?php echo '?'.implode('&',$queriesP) ?>&p=<?=$x?>" class="pagination<?php echo $x; ?> <?php if((isset($_GET['p']) && $_GET['p']==$x) || ($x=='1' && !isset($_GET['p']))) echo 'active'; ?>" onclick="showhideTestimonial('<?php echo $x; ?>', '<?php echo $totalPageCount; ?>')"><?php echo $x; ?></a>
        <?php }  ?>
    </div>
    <!-- Eof Pagination -->
<?php } ?>