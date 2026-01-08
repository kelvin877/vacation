<h1>
<?php
if ($add) echo 'ADD ';
else if ($edit) echo 'EDIT ';
else if ($delete) echo 'DELETE ';
?>
Agent Training Resources
</h1>
<p>&nbsp;</p>
<?php if ($add || $edit) { ?>
<a href="agent-training-resources" class="button">&larr; &nbsp;BACK</a>
<p>&nbsp;</p>
<form method="POST" action="agent-training-resources">
    <?php if (!empty($_GET['edit']) || !empty($_POST['form']['TrainingID'])) { ?>
    <input type="hidden" name="form[TrainingID]" value="<?=!empty($_GET['edit']) ? $_GET['edit'] : $_POST['form']['TrainingID']?>">
    <?php } ?>
    <div class="dataEntry">
        <?php if (isset($_GET['success'])) { ?>
        <div class="error txtRed">
            Training Resource has been successfully saved.
        </div>
        <?php } 
        if (!empty($errorArray)) { ?>
        <div class="error txtRed backgroundLightRed">
            <?=implode('<br />', $errorArray)?>
        </div>
        <?php } ?>
        <div>
            <label for="form[Title]"<?=isset($TitleError) ? ' class="txtRed osbold"' : ''?>>Title <span class="txtRed">*</span></label>
            <input type="text"id="form[Title]" name="form[Title]" placeholder="Resource Title"<?=!empty($dataValues['Title']) ? ' value="' . $dataValues['Title'] . '"' : ''?>>
        </div>
        <div>
            <label for="form[URL]"<?=isset($URLError) ? ' class="txtRed osbold"' : ''?>>URL <span class="txtRed">*</span></label>
            <input type="text"id="form[URL]" name="form[URL]" placeholder="Resource URL"<?=!empty($dataValues['URL']) ? ' value="' . $dataValues['URL'] . '"' : ''?>>
        </div>
        <div>
            <label for="form[Archive]">Active on Website? <span class="txtRed">*</span></label>
            <select name="form[Archive]" id="form[Archive]">
                <option value="N"<?=!empty($dataValues['Archive']) && $dataValues['Archive'] == 'N' ? ' selected' : ''?>>Yes</option>
                <option value="Y"<?=!empty($dataValues['Archive']) && $dataValues['Archive'] == 'Y' ? ' selected' : ''?>>No</option>
            </select>
        </div>
        <div>
            <input type="submit" value="<?=$add ? 'ADD' : 'EDIT'?> TRAINING RESOURCE">
        </div>
    </div>
</form>
<?php } else if ($delete) { ?>
<a href="agent-training-resources" class="button">&larr; &nbsp;BACK</a>
<p>&nbsp;</p>
<p>&nbsp;</p>
<form action="agent-training-resources" method="POST">
    <input type="hidden" name="delete" value="<?=$_GET['delete']?>">
    Are you sure you want to delete this training resource: '<span class="txtRed"><?=$dataValues['Title']?></span>'?
    <p>&nbsp;</p>
    <input type="submit" value="DELETE TRAINING RESOURCE">
</form>
<?php } else if ($view) { ?>
<?php if (is_allowed('AddAgent')) { ?>
<a href="agent-training-resources&add" class="button">Add Training Resource</a>
<p>&nbsp;</p>
<?php } ?>
<?php if (!empty($_GET['deleteConfirm'])) { ?>
<div class="error txtRed">
    Successfully deleted the training resource: '<?=$_GET['deleteConfirm']?>'
</div>
<p>&nbsp;</p>
<?php } ?>
<div class="floatleft">
    <form action="agent-training-resources" method="GET">
        <select name="searchType">
            <option value="Title"<?=!empty($_GET['searchType']) && $_GET['searchType'] == 'Title' ? ' selected' : ''?>>Title</option>
            <option value="URL"<?=!empty($_GET['searchType']) && $_GET['searchType'] == 'URL' ? ' selected' : ''?>>URL</option>
        </select>
        <input type="text" placeholder="Search Term" name="searchTerm"<?=!empty($_GET['searchTerm']) ? ' value="' . $_GET['searchTerm'] . '"' : ''?>>
        <input type="submit" value="Search">
    </form>
</div>
<div class="floatright">
    <form action="agent-training-resources" method="GET">
        Videos Per Page:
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
        <?php if(is_allowed('UpdateAgent')) { ?>
        <div class="cell small"></div>
        <?php } ?>
        <div class="cell">Title</div>
        <div class="cell">URL</div>
        <div class="cell">Download Count</div>
        <div class="cell">Active?</div>
        <?php if (is_allowed('DeleteAgent')) { ?>
        <div class="cell small"></div>
        <?php } ?>
    </div>
    <?php foreach ($data as $key => $value) { ?>
    <div class="row">
        <?php if (is_allowed('UpdateAgent')) { ?>
        <div class="cell small">
            <a href="agent-training-resources&edit=<?=$key?>" title="Edit <?=$value['Title']?>">EDIT</a>
        </div>
        <?php } ?>
        <div class="cell"><?=$value['Title']?></div>
        <div class="cell">
            <a href="<?=$value['URL']?>" title="<?=$value['Title']?>" target="_blank" rel="nofollow"><?=$value['URL']?></a>
        </div>
        <div class="cell small"><?=$value['DownloadCount']?></div>
        <div class="cell small <?=$value['Archive'] == 'N' ? 'backgroundLightGreen' : 'backgroundLightRed'?>"></div>
        <?php if (is_allowed('DeleteAgent')) { ?>
        <div class="cell small">
            <a href="agent-training-resources&delete=<?=$key?>" title="Delete <?=$value['Title']?>">DELETE</a>
        </div>
        <?php } ?>
    </div>
    <?php } ?>
</div>
<div class="pagination">
    <?php for ($x = 1; $x <= $numOfPages; $x++) { ?>
    <a href="agent-training-resources<?='?' . implode('&', $queriesP)?>&p=<?=$x?>" class="pagination<?=$x?><?=(!empty($_GET['p']) && $_GET['p'] == $x) || (empty($_GET['p']) && $x == 1) ? ' active' : ''?>"><?=$x?></a>
    <?php } ?>
</div>
<?php } ?>