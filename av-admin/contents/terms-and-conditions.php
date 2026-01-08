<h1>
    <?php if ($edit) echo 'EDIT ';
    else if ($add) echo 'ADD '; ?>
    TERMS AND CONDITIONS
</h1>
<p>&nbsp;</p>
<?php if ($add || $edit) { ?> 
<a href="terms-and-conditions" class="button">&larr;&nbsp;BACK</a>
<p>&nbsp;</p>
<form method="post" action="terms-and-conditions">
    <?php if ($edit) { ?>
    <input type="hidden" name="form[TCCategoryID]" value="<?=$tcCategoryID?>">
    <?php } ?>
    <div class="dataEntry">
        <?php if ($addSuccess || $editSuccess || !empty($errors)) { ?>
        <div class="error txtRed">
            <?php if ($addSuccess) { ?> 
            The category has been added successfully.
            <?php } else if ($editSuccess) { ?> 
            The category has been updated successfully.
            <?php } else if (!empty($errors)) {
                foreach ($errors as $key => $value) { ?>
            <?=$value?><br />
            <?php }
            } ?>
        </div>
        <?php } ?>
        <span class="txtRed">* Required</span><br />
        <div>
            <label>Category Name <span class="txtRed">*</span></label>
            <input name="form[TCCategory]" type="text" placeholder="Category Name" value="<?=!empty($tcCategory['TCCategory']) ? $tcCategory['TCCategory'] : ''?>">
        </div>
        <div>
            <label class="floatleft" style="margin-right: 4px;">Category Description <span class="txtRed">*</span></label>
            <textarea name="form[TCCategoryDescription]" placeholder="Category Description" class="tcCategoryDescription"><?=!empty($tcCategory['TCCategoryDescription']) ? $tcCategory['TCCategoryDescription'] : ''?></textarea>
        </div>
    </div>
    <br />
    <input type="submit" name="form[Submit]" value="SUBMIT" class="button">
    <?php if ($edit) { ?>
    <input type="button" value="DELETE" class="button floatright" data-delete="<?=$tcCategoryID?>">
    <?php } ?>
</form>
<?php } else if ($view) { ?> 
<?php if ($deleteSuccess) { ?>
<div class="error txtRed">
    Blog post has been deleted successfully.
</div>
<p>&nbsp;</p>
<?php } ?>
<?php if (is_allowed("AddTC")) { ?>
<a href="terms-and-conditions?add" class="button">Add Category</a>
<?php }
if (is_allowed("UpdateTC")) { ?>
<a href="terms-and-conditions?edit=<?=$searchArray['tcCategory']?>" class="button">Edit Current Category</a>
<?php }
if (is_allowed("DeleteTC")) { ?>
<a href="#" class="button" data-delete="<?=$searchArray['tcCategory']?>">Delete Current Category</a>
<?php } ?>
<p>&nbsp;</p>
<div class="floatleft">
    <form method="get" action="terms-and-conditions">
        <label style="font-size: 20px;">Viewing: </label>
        <select name="tcCategory" id="tcCategory">
            <?php foreach ($tcCategories as $category) { ?> 
            <option value="<?=$category['TCCategoryID']?>"<?=!empty($_GET['tcCategory']) && $_GET['tcCategory'] == $category['TCCategoryID'] ? ' selected' : ''?>><?=$category['TCCategory']?></option>
            <?php } ?>
        </select>
    </form>
</div>
<?php if (is_allowed("UpdateTC")) { ?>
<div class="floatright">
    <a href="#" class="button" id="addTC">Add TC</a>
</div>
<?php } ?>
<div class="clearfloat"></div><br />
<input type="hidden" id="CurrentUserID" value="<?=$_SESSION['LoggedStatus']['ID']?>">
<input type="hidden" id="CurrentCategoryID" value="<?=$searchArray['tcCategory']?>">
<div class="table tableDetails">
    <div class="row">
        <div class="cell small"></div>
        <div class="cell small">Order</div>
        <div class="cell">Section</div>
        <div class="cell third2width">Content</div>
        <div class="cell small"></div>
    </div>
    <?php foreach ($tc as $section) { ?> 
    <div class="row">
        <div class="cell small">
            <?php if (is_allowed("UpdateTC")) { ?>
            <a href="#" class="editTC" data-id="<?=$section['TCID']?>" data-category="<?=$searchArray['tcCategory']?>">EDIT</a>
            <?php } ?>
        </div>
        <div class="cell small"><?=$section['TCOrder']?></div>
        <div class="cell"><?=$section['TCQuestion']?></div>
        <div class="cell third2width"><?=$section['TCContent']?></div>
        <div class="cell small">
            <?php if (is_allowed("UpdateTC")) { ?>
            <a href="#" class="deleteTC" data-name="<?=$section['TCQuestion']?>">DELETE</a>
            <?php } ?>
        </div>
    </div>
    <?php } ?>
</div>
<?php } ?>