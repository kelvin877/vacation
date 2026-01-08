<script>
    $(document).ready(function(){
        var reader     =   new FileReader();
        reader.onload  =   function(e) {
            $("#PromotionImage").attr('src', e.target.result);
        }

        $('#PromotionImageFile').on('change', function(){
            if (this.files && this.files[0]) {
                reader.readAsDataURL(this.files[0]);
            }
            $('#PromotionImage').removeClass('hidden');
        });
    });
</script>
<h1>
<?php
if ($add) echo 'ADD ';
else if ($edit) echo 'EDIT ';
else if ($delete) echo 'DELETE ';
?>
Promotions
</h1>
<p>&nbsp;</p>
<?php if ($add || $edit) { ?>
<a href="promotions" class="button">&larr; &nbsp;BACK</a>
<p>&nbsp;</p>
<form method="POST" action="promotions" enctype="multipart/form-data">
    <?php if (!empty($_GET['edit']) || !empty($_POST['form']['PromotionID'])) { ?>
    <input type="hidden" name="form[PromotionID]" value="<?=!empty($_GET['edit']) ? $_GET['edit'] : $_POST['form']['PromotionID']?>">
    <?php } ?>
    <div class="dataEntry">
        <?php if (isset($_GET['success'])) { ?>
        <div class="error txtRed">
            Promotion has been successfully saved.
        </div>
        <?php } 
        if (!empty($errorArray)) { ?>
        <div class="error txtRed backgroundLightRed">
            <?=implode('<br />', $errorArray)?>
        </div>
        <?php } ?>
        <div>
            <label for="form[PromotionTitle]"<?=isset($PromotionTitleError) ? ' class="txtRed osbold"' : ''?>>Promotion Title <span class="txtRed">*</span></label>
            <input type="text"id="form[PromotionTitle]" name="form[PromotionTitle]" placeholder="Promotion Title"<?=!empty($dataValues['PromotionTitle']) ? ' value="' . $dataValues['PromotionTitle'] . '"' : ''?>>
        </div>
        <div>
            <label for="form[PromotionContent]"<?=isset($PromotionContentError) ? ' class="txtRed osbold"' : ''?> style="vertical-align: top;">Promotion Content <span class="txtRed">*</span></label>
            <textarea id="form[PromotionContent]" name="form[PromotionContent]" placeholder="Promotion Content"><?=!empty($dataValues['PromotionContent']) ? $dataValues['PromotionContent'] : ''?></textarea>
        </div>
        <div>
            <label for="form[PromotionImage]"<?=isset($PromotionImageError) ? ' class="txtRed osbold"' : ''?>>Promotion Image <span class="txtRed">*</span></label>
            <input type="file" name="PromotionImage" id="PromotionImageFile" accept=".png, .jpg, .jpeg">
            <br><br>
            <img id="PromotionImage"<?=!empty($dataValues['PromotionImage']) ? ' src="https://www.andersonvacation.com/images/promo/' . $dataValues['PromotionImage'] . '?v=' . rand(1, 1000) . '"' : ' class="hidden"'?> style="width: 650px;">
        </div>
        <div>
            <label for="form[Archive]">Active on Website? <span class="txtRed">*</span></label>
            <select name="form[Archive]" id="form[Archive]">
                <option value="N"<?=!empty($dataValues['Archive']) && $dataValues['Archive'] == 'N' ? ' selected' : ''?>>Yes</option>
                <option value="Y"<?=!empty($dataValues['Archive']) && $dataValues['Archive'] == 'Y' ? ' selected' : ''?>>No</option>
            </select>
        </div>
        <div>
            <input type="submit" value="<?=$add ? 'ADD' : 'EDIT'?> PROMOTION">
        </div>
    </div>
</form>
<?php } else if ($delete) { ?>
<a href="promotions" class="button">&larr; &nbsp;BACK</a>
<p>&nbsp;</p>
<p>&nbsp;</p>
<form action="promotions" method="POST">
    <input type="hidden" name="delete" value="<?=$_GET['delete']?>">
    Are you sure you want to delete this promotion: '<span class="txtRed"><?=$dataValues['PromotionTitle']?></span>'?
    <p>&nbsp;</p>
    <input type="submit" value="DELETE PROMOTION">
</form>
<?php } else if ($view) { 
    if (is_allowed("EditPromotions")) { ?>
<a href="promotions&add" class="button">Add Promotion</a>
    <?php } ?>
<p>&nbsp;</p>
<?php if (!empty($_GET['deleteConfirm'])) { ?>
<div class="error txtRed">
    Successfully deleted the promotion.
</div>
<p>&nbsp;</p>
<?php } ?>
<div class="floatleft">
    <form action="promotions" method="GET">
        <select name="searchType">
            <option value="PromotionTitle"<?=!empty($_GET['searchType']) && $_GET['searchType'] == 'PromotionTitle' ? ' selected' : ''?>>Promotion Title</option>
            <option value="PromotionContent"<?=!empty($_GET['searchType']) && $_GET['searchType'] == 'PromotionContent' ? ' selected' : ''?>>Promotion Content</option>
        </select>
        <input type="text" placeholder="Search Term" name="searchTerm"<?=!empty($_GET['searchTerm']) ? ' value="' . $_GET['searchTerm'] . '"' : ''?>>
        <input type="submit" value="Search">
    </form>
</div>
<div class="floatright">
    <form action="promotions" method="GET">
        Promotions per page:
        <select name="perPage" onchange="this.form.submit()">
            <option value="15"<?=!empty($_GET['perPage']) && $_GET['perPage'] == '15' ? ' selected' : ''?>>15</option>
            <option value="30"<?=!empty($_GET['perPage']) && $_GET['perPage'] == '30' ? ' selected' : ''?>>30</option>
            <option value="50"<?=!empty($_GET['perPage']) && $_GET['perPage'] == '50' ? ' selected' : ''?>>50</option>
        </select>
    </form>
</div>
<div class="clearfloat"></div>
<?php if (!empty($_GET['searchTerm']) && !empty($_GET['searchType'])) { ?>
<br />
<div class="txtNavyBlue">Showing Search Results for '<span class="ossbold"><?=$_GET['searchTerm']?></span>'</div>
<?php } ?>
<br />
<div class="table tableDetails">
    <div class="row">
        <?php if (is_allowed("EditPromotions")) { ?>
        <div class="cell small"></div>
        <?php } ?>
        <div class="cell">Promotion Title</div>
        <div class="cell">Promotion Content</div>
        <div class="cell">Active?</div>
        <?php if (is_allowed("DeletePromotions")) { ?>
        <div class="cell small"></div>
        <?php } ?>
    </div>
    <?php foreach ($data as $key => $value) { ?>
    <div class="row">
        <?php if (is_allowed("EditPromotions")) { ?>
        <div class="cell small">    
            <a href="promotions&edit=<?=$key?>" title="Edit <?=$value['PromotionTitle']?>">EDIT</a>
        </div>
        <?php } ?>
        <div class="cell"><?=$value['PromotionTitle']?></div>
        <div class="cell"><?=$value['PromotionContent']?></div>
        <div class="cell small <?=$value['Archive'] == 'N' ? 'backgroundLightGreen' : 'backgroundLightRed'?>"></div>
        <?php if (is_allowed("DeletePromotions")) { ?>
        <div class="cell small">            
            <a href="promotions&delete=<?=$key?>" title="Delete <?=$value['Title']?>">DELETE</a>
        </div>
        <?php } ?>
    </div>
    <?php } ?>
</div>
<div class="pagination">
    <?php for ($x = 1; $x <= $numOfPages; $x++) { ?>
    <a href="promotions<?='?' . implode('&', $queriesP)?>&p=<?=$x?>" class="pagination<?=$x?><?=(!empty($_GET['p']) && $_GET['p'] == $x) || (empty($_GET['p']) && $x == 1) ? ' active' : ''?>"><?=$x?></a>
    <?php } ?>
</div>
<?php } ?>