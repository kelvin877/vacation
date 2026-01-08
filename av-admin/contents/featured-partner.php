
<h1><?php if($add) echo "ADD "; else if($edit) echo "EDIT "; ?>FEATURED PARTNER</h1>
<p>&nbsp;</p>
<?php
    // Add or edit
    if($add || $edit){
    ?>
    <a href="featured-partner" class="button">&larr; &nbsp;BACK</a>
    <p>&nbsp;</p>
    <form method="post" action="featured-partner" enctype="multipart/form-data">
        <div class="dataEntry">
            <?php
                // message
                if(isset($_GET['success'])){
                    ?>
                    <div class="error txtRed">
                        Success Saving Featured Partner
                    </div>
                    <?php
                }
                // id of existing partner
                if(isset($_GET['edit']) || isset($_POST['form']['id'])){
                    ?>
                    <input type="hidden" name="form[id]" value="<?php if(isset($_GET['edit'])) echo $_GET['edit']; else echo $_POST['form']['id']; ?>" />
                    <?php
                }
            ?>
            <div>
                <label for="form[FeaturedPartnerTitle]">Title</label>
                <input id="form[FeaturedPartnerTitle]" name="form[FeaturedPartnerTitle]" type="text" placeholder="Title" <?php if(isset($dataValues['FeaturedPartnerTitle'])) echo "value='".$dataValues['FeaturedPartnerTitle']."'"; ?>/>
            </div>
            <div>
                <label for="form[FeaturedPartnerLink]">Link</label>
                <input id="form[FeaturedPartnerLink]" name="form[FeaturedPartnerLink]" type="text" placeholder="Link" <?php if(isset($dataValues['FeaturedPartnerLink'])) echo "value='".$dataValues['FeaturedPartnerLink']."'"; ?>/>
            </div>
            <div>
                <label for="form[Archive]">Active on Website? <span class="txtRed">*</span></label>
                <select id="form[Archive]" name="form[Archive]">
                    <option value="N" <?php if(isset($dataValues['Archive']) && $dataValues['Archive']=="n") echo 'selected';?>>Yes</option>
                    <option value="Y" <?php if(isset($dataValues['Archive']) && $dataValues['Archive']=="y") echo 'selected';?>>No</option>
                </select>
            </div>
            <br /><br />
            <div class="tourImageUpload">
                <div class="ossbold mediumlargetext">Featured Partner Thumbnail</div>
                <!-- <span class="smalltext">(please upload an image at least 232x300)</span><br /><br /> -->
                <input type="file" name="Thumbnail" accept=".png, .jpg, .jpeg" id="imgInpThumbnail" />
                <?php
                    // Preview Image
                    if(isset($dataValues['ThumbnailUrl']) && file_exists($scan_dir.$dataValues['ThumbnailUrl']) && !empty($dataValues['ThumbnailUrl'])){
                        ?>
                        <br /><br />
                        <img src="<?=$target_dir.$dataValues['ThumbnailUrl']."?v=".rand(0, 1000).""?>" width="110" id="thunbmail" />
                        <br /><br />
                        <?php
                    }
                ?>
            </div>
            <div>
                <input type="submit" value="<?php if($add) echo 'ADD'; else echo 'EDIT';?> FEATURED PARTNER" />
            </div>
        </div>
    </form>
    <?php
    // Delete
    }else if($delete){
    ?>
    <a href="featured-partner" class="button">&larr; &nbsp;BACK</a>
    <p>&nbsp;</p>
    <p>&nbsp;</p>
    <form method="post" action="featured-partner">
        <input type="hidden" name="delete" value="<?=$_GET['delete']?>" />
        Are you sure you want to delete Featured Partner '<span class="txtRed"><?=$dataValues['FeaturedPartnerTitle']?></span>'?
        <p>&nbsp;</p>
        <input type="submit" value="DELETE FEATURED PARTNER" />
    </form>
    <?php
    // Display All Featured Partner
    }else{
    if(is_allowed('AddFeaturedPartner')){ ?>
        <a href="featured-partner&add" class="button">Add Featured Partner</a>
    <?php  }  ?>
    <p>&nbsp;</p>
    <div class="table tableDetails" id="sortable-fp">
        <div class="row">
            <?php if(is_allowed('UpdateFeaturedPartner')){ 
                ?><div class="cell"></div>
            <?php } ?>
            <div class="cell">Featured Partner Title</div>
            <div class="cell">Active?</div>
            <?php if(is_allowed('DeleteFeaturedPartner')){
                ?><div class="cell"></div> <?php
            }
            ?>
        </div>
        <?php foreach($data as $dkey => $dvalue){
            ?>
            <div class="row">
                <?php if(is_allowed('UpdateFeaturedPartner')){
                    ?>
                    <div class="cell small"><a href="<?php echo 'featured-partner&edit='.$dkey; ?>" title="Edit <?php echo $dvalue['FeaturedPartnerTitle']; ?>">EDIT</a></div>
                    <?php
                }
                ?>
                <div class="cell" id="<?php echo $dkey; ?>"><?php echo $dvalue['FeaturedPartnerTitle']; ?></div>
                <div class="<?php if($dvalue['Archive'] == 'y') echo 'backgroundLightRed'; else echo 'backgroundLightGreen'; ?> cell small"></div>
                <?php if(is_allowed('DeleteFeaturedPartner')){
                ?>
                <div class="cell small"><a href="<?php echo 'featured-partner&delete='.$dkey;?>" title="Delete <?php echo $dvalue['FeaturedPartnerTitle']; ?>">DELETE</a></div> 
                <?php } ?>
            </div>
            <?php
        }
        ?>
    </div>
    <?php if(is_allowed('UpdateFeaturedPartner')){  ?>
        <form action="featured-partner&order-changed" method="post" id="change-order-form">
            <input type="submit" class="button change-order" value="Change Order " onclick="changeOrderOfFP()"/>
            <span class="desc">Drag and drop the row to change the order of featured partners</span>
        </form>
    <?php
        }
    }
?>


<script>
    // Table row order changes
    $('#sortable-fp').sortable({
        items: '.row:not(.row:first)',
        cursor: 'pointer',
        axis: 'y'
    });

    function changeOrderOfFP(){
        //change order of featured partners
        var partnerID = [];
        $('.tableDetails').find('.row:not(.row:first)').each(function(){
            partnerID.push($(this).children().first().next().prop('id'));
        });

        $('#change-order-form').append('<input type="hidden" value="'+partnerID+'" name="changeorder"/>');
    }

    //Image upload
    function readImage(input){
        if(input.files && input.files[0]){
            var reader = new FileReader();
            reader.onload = function(e){
                $('#thunbmail').attr('src', e.target.result);
            }

            reader.readAsDataURL(input.files[0]);
        }
    }

    $('input[name="Thumbnail"]').on('change', function(){
        readImage(this);
    })
</script>

