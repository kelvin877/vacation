<h1>
    <?php 
    if ($add) echo 'ADD ';
    else if ($edit) echo 'EDIT ';
    else if ($delete) echo 'DELETE ';
    ?>
    BLOGS
</h1>
<p>&nbsp;</p>
<?php if ($add || $edit) { ?>
<a href="blogs" class="button">&larr; &nbsp;BACK</a>
<p>&nbsp;</p>
<form method="post" action="blogs" enctype="multipart/form-data">
    <?php if ($edit) { ?> 
    <input type="hidden" name="form[PostID]" value="<?=$postID?>">
    <?php } ?>
    <div class="dataEntry">
        <?php if ($saveDraftSuccess || $publishSuccess || !empty($errors)) { ?>
        <div class="success" style="text-align: left; border: 1px solid green; padding: 10px;">
            <?php if ($saveDraftSuccess) { ?> 
            The draft has been saved successfully.
            <?php } else if ($publishSuccess) {?>
            The post has been published successfully.
            <?php } else if (!empty($errors)) {
                foreach ($errors as $key => $value) { ?>
            <?=$value?><br />
                <?php }
            } ?>
        </div>
        <?php } ?>
        <span class="txtRed">* Required</span><br />
        <?php if ($draft) { ?> 
        <br />
        <strong>You are looking at a draft of the post!</strong>
        <?php } ?>
        <div class="ossbold mediumlargetext">Blog Post</div>
        <div>
            <label <?=!empty($errors['PostName']) ? 'class="txtRed osbold"' : ''?>>Post Name (Max 70 Chararacters) <span class="txtRed">*</span></label>
            <input name="form[PostName]" type="text" placeholder="Post Name"<?=!empty($blog['PostName']) ? ' value="' . $blog['PostName'] . '"' : ''?> maxlength="70">
        </div>
        <div>
            <label <?=!empty($errors['PostContent']) ? 'class="txtRed osbold"' : ''?>>Post Content <span class="txtRed">*</span></label><br /><br />
            <textarea name="form[PostContent]" class="blog-tinymce"><?=!empty($blog['PostContent']) ? $blog['PostContent'] : ''?></textarea>
        </div>
        <div>
            <label>Linked Tour</label>
            <select name="form[LinkTourID]">
                <option value selected>None</option>
                <?php foreach ($tours as $tourID) { ?>
                <option value="<?=$tourID?>"<?=!empty($blog['LinkTourID']) && $blog['LinkTourID'] == $tourID ? ' selected' : ''?>><?=$tourID?></option>
                <?php } ?>
            </select>
        </div>
        <div>
            <label>Linked Destination</label>
            <select name="form[LinkDestinationID]">
                <option value selected>None</option>
                <?php foreach ($destinations as $destinationID => $destinationName) { ?>
                <option value="<?=$destinationID?>"<?=!empty($blog['LinkDestinationID']) && $blog['LinkDestinationID'] == $destinationID ? ' selected' : ''?>><?=$destinationName?></option>
                <?php } ?>
            </select>
        </div>
        <div>
            <label>Linked Region</label>
            <select name="form[LinkRegionID]">
                <option value selected>None</option>
                <?php foreach ($regions as $regionID => $regionName) { ?>
                <option value="<?=$regionID?>"<?=!empty($blog['LinkRegionID']) && $blog['LinkRegionID'] == $regionID ? ' selected' : ''?>><?=$regionName?></option>
                <?php } ?>
            </select>
        </div>
        <div>
            <label>Linked Province</label>
            <select name="form[LinkProvinceID]">
                <option value selected>None</option>
                <?php foreach ($provinces as $provinceID => $provinceName) { ?>
                <option value="<?=$provinceID?>"<?=!empty($blog['LinkProvinceID']) && $blog['LinkProvinceID'] == $provinceID ? ' selected' : ''?>><?=$provinceName?></option>
                <?php } ?>
            </select>
        </div>
        <div>
            <label>Linked Way to Travel</label>
            <select name="form[LinkKeywordID]">
                <option value selected default>Select a way to travel</option>
                <?php foreach ($keywords as $keywordID => $keywordName) { ?>
                <option value="<?=$keywordID?>"<?=!empty($blog['LinkKeywordID']) && $blog['LinkKeywordID'] == $keywordID ? ' selected' : ''?>><?=$keywordName?></option>
                <?php } ?>
            </select>
        </div>
        <div>
            <label>Visibility <span class="txtRed">*</span></label>
            <select name="form[Archive]">
                <option value="N"<?=!empty($blog['Archive']) && $blog['Archive'] == 'N' ? 'selected' : ''?>>Public</option>
                <option value="Y"<?=!empty($blog['Archive']) && $blog['Archive'] == 'Y' ? 'selected' : ''?>>Private</option>
            </select>
        </div>
        <div class="ossbold mediumlargetext">SEO Data</div>
        <div>
            <label <?=!empty($errors['PostSEOTitle']) ? 'class="txtRed osbold"' : ''?>>Post SEO Title <span class="txtRed">*</span></label>
            <input id="PostSEOTitle" name="form[PostSEOTitle]" type="text" placeholder="Post SEO Title"<?=!empty($blog['PostSEOTitle']) ? ' value="' . $blog['PostSEOTitle'] . '"' : ''?>>
        </div>
        <div>
            <label <?=!empty($errors['PostSEOKeywords']) ? 'class="txtRed osbold"' : ''?>>Post SEO Keyword <span class="txtRed">*</span></label>
            <input id="PostSEOKeywords" name="form[PostSEOKeywords]" type="text" placeholder="Post SEO Keyword"<?=!empty($blog['PostSEOKeywords']) ? ' value="' . $blog['PostSEOKeywords'] . '"' : ''?>>
        </div>
        <div>
            <label <?=!empty($errors['PostFriendlyUrl']) ? 'class="txtRed osbold"' : ''?>>Post Friendly URL <span class="txtRed">*</span></label>
            <input id="PostFriendlyUrl" name="form[PostFriendlyUrl]" type="text" placeholder="Post Friendly URL"<?=!empty($blog['PostFriendlyUrl']) ? ' value="' . $blog['PostFriendlyUrl'] . '"' : ''?>>
        </div>
        <div>
            <label style="vertical-align: top;">Post SEO Description</label>
            <textarea name="form[PostSEODescription]" placeholder="Post SEO Description"><?=!empty($blog['PostSEODescription']) ? $blog['PostSEODescription'] : ''?></textarea>
        </div>
        <!-- <div>
            <label>Post SEO Keyboard</label>
            <input name="form[PostSEOKeyboard]" type="text" placeholder="Post SEO Keyboard"<?=!empty($blog['PostSEOKeyboard']) ? ' value="' . $blog['PostSEOKeyboard'] . '"' : ''?>>
        </div> -->
        <div class="ossbold mediumlargetext">Post SEO Image</div>
        <span class="smalltext">(please upload an image at least 1920px width (ex 1920x600) with a ratio of 16:5)</span><br /><br />
        <input type="file" name="PostSEOImage" id="PostSEOImageFile" accept=".png, .jpg, .jpeg"><br /><br />
        <img width="640" id="PostSEOImage"<?=!empty($postSEOImageURL) ? ' src="' . $postSEOImageURL . '?v=' . rand(1, 1000) . '"' : ' class="hidden"'?>>
        <div class="clearfloat"></div>
    </div>
    <br />
    <input type="submit" name="form[SaveDraft]" value="SAVE DRAFT" class="blogSaveDraft">
    <input type="submit" name="form[Publish]" value="<?=$blog['PublishStatus'] == 'Y' ? 'UPDATE PUBLISHED BLOG' : 'PUBLISH BLOG'?>">
    <?php if ($edit) { ?>
    <a href="https://www.andersonvacation.com/blog?preview=<?=$postID?>" target="_blank"><button type="button" class="floatright">PREVIEW</button></a>
    <?php } ?>
</form>
<?php 
} else if ($view) {
    if (is_allowed('AddBlog')) { ?>
<a href="blogs?add" class="button">Add Blog</a>
    <?php } ?>
<p>&nbsp;</p>
<?php if ($deleteSuccess) { ?>
<div class="error txtRed">
    Blog post has been deleted successfully.
</div>
<p>&nbsp;</p>
<?php } ?>
<div class="floatleft">
    <form method="get" action="blogs">
        <select name="searchType" id="searchType">
            <option value="PostName"<?=!empty($_GET['searchType']) && $_GET['searchType'] == 'PostName' ? ' selected' : ''?>>Post Name</option>
            <option value="PublishStatus"<?=!empty($_GET['searchType']) && $_GET['searchType'] == 'PublishStatus' ? ' selected' : ''?>>Publish Status</option>
            <option value="Archive"<?=!empty($_GET['searchType']) && $_GET['searchType'] == 'Archive' ? ' selected' : ''?>>Active</option>
            <option value="HasDraft"<?=!empty($_GET['searchType']) && $_GET['searchType'] == 'HasDraft' ? ' selected' : ''?>>Pending Draft</option>
        </select>
        <?php if ((!empty($_GET['searchType']) && $_GET['searchType'] == 'PostName') || empty($_GET['searchType'])) { ?>
        <input type="text" placeholder="Search Term" name="searchTerm" id="searchTerm"<?=!empty($_GET['searchTerm']) ? ' value="' . $_GET['searchTerm'] . '"' : ''?>>
        <?php } else if (!empty($_GET['searchType']) && ($_GET['searchType'] == 'PublishStatus' || $_GET['searchType'] == 'HasDraft')) { ?>
        <select name="searchTerm" id="searchTerm">
            <option value="Y"<?=!empty($_GET['searchTerm']) && $_GET['searchTerm'] == 'Y' ? ' selected' : ''?>>Yes</option>
            <option value="N"<?=!empty($_GET['searchTerm']) && $_GET['searchTerm'] == 'N' ? ' selected' : ''?>>No</option>
        </select>
        <?php } else { ?>
        <select name="searchTerm" id="searchTerm">
            <option value="N"<?=!empty($_GET['searchTerm']) && $_GET['searchTerm'] == 'N' ? ' selected' : ''?>>Yes</option>
            <option value="Y"<?=!empty($_GET['searchTerm']) && $_GET['searchTerm'] == 'Y' ? ' selected' : ''?>>No</option>
        </select>
        <?php } ?>
        <input type="submit" value="Search">
    </form>
</div>
<div class="floatright">
    <form method="get" action="blogs">
        Blogs Per Page:
        <select name="perPage" id="perPage">
            <option value="15"<?=!empty($_GET['perPage']) && $_GET['perPage'] == '15' ? ' selected' : ''?>>15</option>
            <option value="30"<?=!empty($_GET['perPage']) && $_GET['perPage'] == '30' ? ' selected' : ''?>>30</option>
            <option value="45"<?=!empty($_GET['perPage']) && $_GET['perPage'] == '45' ? ' selected' : ''?>>45</option>
        </select>
    </form>
</div>
<div class="clearfloat"></div><br />
<div class="table tableDetails">
    <div class="row">
        <div class="cell small"></div>
        <div class="cell halfwidth">Post Name</div>
        <div class="cell center">Publish Date</div>
        <div class="cell small">Unique Visits</div>
        <div class="cell small">Total Visits</div>
        <div class="cell small">Active</div>
        <div class="cell small">Pending Draft</div>
        <div class="cell small">Author</div>
        <div class="cell small"></div>
    </div>
    <?php foreach ($blogs as $blog) { ?>
        <div class="row">
            <div class="cell small">
                <?php if (is_allowed('UpdateBlog')) { ?>
                <a href="./blogs?edit=<?=$blog['PostID']?>" target="_self">EDIT</a>
                <?php } ?>
            </div>
            <div class="cell"><?=$blog['PostName']?></div>
            <div class="cell small"><?=!empty($blog['PublishInitialDate']) ? date('d M Y', strtotime($blog['PublishInitialDate'])) : ''?></div>
            <div class="cell small"><?=$blog['UniqueVisits']?></div>
            <div class="cell small"><?=$blog['TotalVisits']?></div>
            <div class="<?=$blog['Archive'] == 'N' ? 'backgroundLightGreen ' : 'backgroundLightRed '?>cell small"></div>
            <div class="<?=!empty($blog['PostSecondaryDraft']) || (empty($blog['PostSecondaryDraft']) && $blog['PublishStatus'] == 'N') ? 'backgroundLightGreen ' : 'backgroundLightRed '?>cell small"></div>
            <div class="cell small"><?=$users->getUserFullName($blog['CreatedBy'])?></div>
            <div class="cell small">
                <?php if (is_allowed('DeleteBlog')) { ?>
                <a href="#" target="_self" data-id="<?=$blog['PostID']?>" data-name="<?=$blog['PostName']?>" class="deleteBlog">DELETE</a>
                <?php } ?>
            </div>
        </div>
    <?php } ?>
</div>
<div class="pagination">
    <?php for ($x = 1; $x <= $numOfPages; $x++) { ?> 
    <a href="blogs<?='?' . implode('&', $queriesP)?>&p=<?=$x?>" class="pagination<?=$x?><?=(!empty($_GET['p']) && $_GET['p']== $x) || (empty($_GET['p']) && $x == '1') ? ' active' : ''?>"><?=$x?></a>
    <?php } ?>
</div>
<?php } ?>