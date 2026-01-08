<h1><?php
if($add) echo 'ADD ';
if($edit) echo 'EDIT ';
if($delete) echo 'DELETE ';
?>
SEARCH KEYWORD EXCEPTIONS</h1>
<p>&nbsp;</p>


<?php if($add || $edit) { ?>
<a href="search-keyword-exception" class="button">&larr; &nbsp;BACK</a>
<p>&nbsp;</p>
<form method="post" action="search-keyword-exception">
<?php if(isset($_GET['edit']) || isset($_POST['form']['SearchKeywordExceptionID'])) { ?>
	<input type="hidden" name="form[SearchKeywordExceptionID]" value="<?php if(isset($_GET['edit'])) echo $_GET['edit']; else echo $_POST['form']['SearchKeywordExceptionID']; ?>" />
<?php }?>
<?php if(isset($_POST['form'])) { $dataValues	=	$_POST['form']; } ?>
<div class="dataEntry">
	<?php if(isset($_GET['success'])) {?>
    	<div class="error txtRed">
    		Success Saving Search Keyword Exception
    	</div>
    <?php } ?>
    <?php if(isset($valid) && !$valid) { $errorArray	=	array(); ?>
    	<div class="error txtRed backgroundLightRed"> 
    		<?php
            if(isset($NameError)) 	{ $errorArray[]	=	"Name cannot be left blank"; }
			if(isset($ContentError))	{ $errorArray[]	=	"Testimonial cannot be left blank"; }
			echo implode('<br />',$errorArray);
			?>
    	</div>
    <?php } ?>
	<div>
    	<label for="form[SearchKeywordException]" <?php if(isset($NameError)) echo 'class="txtRed osbold"'; ?>>Search Keyword Exception <span class="txtRed">*</span></label>
        <input id="form[SearchKeywordException]" name="form[SearchKeywordException]" type="text" placeholder="Search Keyword Exception" <?php if(isset($dataValues['SearchKeywordException'])) echo 'value="'.$dataValues['SearchKeywordException'].'"';?> />
    </div>
    
    <div>
    	<label for="form[Archive]">Active on Website? <span class="txtRed">*</span></label>
        <select id="form[Archive]" name="form[Archive]">
        	<option value="N" <?php if(isset($dataValues['Archive']) && $dataValues['Archive']=="N") echo 'selected';?>>Yes</option>
            <option value="Y" <?php if(isset($dataValues['Archive']) && $dataValues['Archive']=="Y") echo 'selected';?>>No</option>
        </select>
    </div>
    
    <div>
        <input type="submit" value="<?php if($add) echo "ADD"; else echo "EDIT";?> SEARCH KEYWORD EXCEPTION" />
    </div>
</div>
</form>
<?php } ?>




<?php if($delete) { ?>
    <a href="search-keyword-exception" class="button">&larr; &nbsp;BACK</a>
    <p>&nbsp;</p>
    <p>&nbsp;</p>
    <form method="post" action="search-keyword-exception">
    	<input type="hidden" name="delete" value="<?=$_GET['delete']?>">
        Are you sure you want to delete Search Keyword Exception by ' <span class="txtRed"><?=$dataValues['SearchKeywordException']?></span> ' ?
        <p>&nbsp;</p>
        <input type="submit" value="DELETE SEARCH KEYWORD EXCEPTION" />
    </form>
<?php } ?>







<?php if($view) { ?>
<?php if(is_allowed('AddSearchKeywordException')) {?><a href="search-keyword-exception&add" class="button">Add Search Keyword Exception</a>
<p>&nbsp;</p><?php }  ?>
<?php if(isset($_GET['dconfirm'])) {?>
    <div class="error txtRed">
        Successfully deleted Search Keyword Exception by: ' <?=$_GET['dconfirm']?> '
    </div>
    <p>&nbsp;</p>
<?php } ?>
<div class="floatleft">
	<form method="get" action="search-keyword-exception">
        <select name="searchType">
            <option value="SearchKeywordException">Search Keyword Exception</option>
        </select>
        <input type="text" placeholder="Search Term" name="searchTerm">
        <input type="submit" value="Search">
	</form>
</div>
<div class="floatright">
	<form method="get" action="search-keyword-exception">
    	Search Keyword Exception Per Page:
        <select name="perPage" onchange="this.form.submit()">
            <option value="15" <?php if(isset($_GET['perPage']) && $_GET['perPage']=="15") echo 'selected'; ?>>15</option>
            <option value="30"<?php if(isset($_GET['perPage']) && $_GET['perPage']=="30") echo 'selected'; ?>>30</option>
            <option value="50"<?php if(isset($_GET['perPage']) && $_GET['perPage']=="50") echo 'selected'; ?>>50</option>
        </select>
	</form>
</div>
<div class="clearfloat"></div>
<?php if(isset($_GET['searchTerm']) && !empty($_GET['searchTerm'])) { ?>
	<br />
	<div class="txtNavyBlue">Showing Search Results for ' <span class="ossbold"><?=$_GET['searchTerm']?></span> '</div>
<?php }?>
<br />
<div class="table tableDetails">
	<div class="row">
    	<?php if(is_allowed('UpdateSearchKeywordException')) {?><div class="cell small"></div><?php } ?>
    	<div class="cell">Search Keyword Exception</div>
        <div class="cell small">Published?</div>
        <?php if(is_allowed('DeleteSearchKeywordException')) {?><div class="cell small"></div><?php } ?>
    </div>
    <?php foreach($data as $ukey=>$uvalue) { ?>
	<div class="row">
    	<?php if(is_allowed('UpdateSearchKeywordException')) {?><div class="cell small"><a href="search-keyword-exception&edit=<?=$ukey?>" title="Edit <?php echo $uvalue['SearchKeywordException']; ?>'s Search Keyword Exception">EDIT</a></div><?php } ?>
    	<div class="cell"><?php echo $uvalue['SearchKeywordException'] ?></div>
        <div class="<?php if($uvalue['Archive']=='Y') echo 'backgroundLightRed'; else echo 'backgroundLightGreen'; ?> cell small"></div>
        <?php if(is_allowed('DeleteSearchKeywordException')) {?><div class="cell small"><a href="search-keyword-exception&delete=<?=$ukey?>" title="Delete <?php echo $uvalue['Name']; ?>'s Tesimonial">DELETE</a></div><?php } ?>
    </div>
	<?php } ?>
</div>
<div class="pagination">
	<?php for($x=1; $x<=$numofPages; $x++) {?>
    <a href="search-keyword-exception<?php echo '?'.implode('&',$queriesP) ?>&p=<?=$x?>" class="pagination<?php echo $x; ?> <?php if((isset($_GET['p']) && $_GET['p']==$x) || ($x=='1' && !isset($_GET['p']))) echo 'active'; ?>" onclick="showhideSearchKeywordException('<?php echo $x; ?>', '<?php echo $totalPageCount; ?>')"><?php echo $x; ?></a>
    <?php }  ?>
</div>
<?php } ?>
  