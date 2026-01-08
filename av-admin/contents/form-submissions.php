<h1><?php
if($viewData) echo 'VIEWING DATA OF ';
if($delete) echo 'DELETE ';
if($deleteall) echo 'DELETE ALL ';
?>
FORM SUBMISSIONS</h1>
<p>&nbsp;</p>


<?php if($viewData) { ?>
<a href="form-submissions" class="button">&larr; &nbsp;BACK</a>
<p>&nbsp;</p>
<? $dataValues['Content']	=	json_decode($dataValues['Content']);?>
    <div class="dataEntry">
		<div>
			<label>Form Type: </label>
  			<?=$dataValues['FormName']?>
		</div>
		<div>
			<label>Name: </label>
  			<?=$dataValues['Name']?>
		</div>
		<div>
			<label>Email: </label>
  			<?=$dataValues['Email']?>
		</div>
		<?php foreach($dataValues['Content'] as $ckey=>$cvalue) { ?>
		
		<div>
			<label><?=$ckey?></label>
			<?=$cvalue?>
		</div>
		
		
		
		<?php 	} ?>
	</div>
<p>&nbsp;</p>
<a href="form-submissions&delete=<?=$_GET['viewData']?>" title="Delete <?php echo $uvalue['Name']; ?>'s Form Submissions" class="button">DELETE</a>
<?php } ?>


<?php if($delete) { ?>
    <a href="form-submissions" class="button">&larr; &nbsp;BACK</a>
    <p>&nbsp;</p>
    <p>&nbsp;</p>
    <form method="post" action="form-submissions">
    	<input type="hidden" name="delete" value="<?=$_GET['delete']?>">
        Are you sure you want to delete Form Submissions by ' <span class="txtRed"><?=$dataValues['Name']?></span> ' ?
        <p>&nbsp;</p>
        <input type="submit" value="DELETE Form Submissions" />
    </form>
<?php } ?>

<?php if($deleteall) { ?>
    <a href="form-submissions" class="button">&larr; &nbsp;BACK</a>
    <p>&nbsp;</p>
    <p>&nbsp;</p>
    <form method="post" action="form-submissions">
    	<input type="hidden" name="deleteall" value="">
        Are you sure you want to delete ALL Form Submissions?
        <p>&nbsp;</p>
        <input type="submit" value="DELETE ALL Form Submissions" />
    </form>
<?php } ?>

<?php if($deleteposts) { ?>
    <a href="form-submissions" class="button">&larr; &nbsp;BACK</a>
    <p>&nbsp;</p>
    <p>&nbsp;</p>
    <form method="post" action="form-submissions">
    	<input type="hidden" name="deletethoseposts" value="">
        Are you sure you want to delete those Form Submissions?
        <p>&nbsp;</p>
        <input type="submit" value="DELETE those Form Submissions" />
    </form>
<?php } ?>


<?php if($view) { ?>
<p>&nbsp;</p>
<?php if(isset($_GET['dconfirm'])) {?>
    <div class="error txtRed">
        Successfully deleted Form Submissions by: ' <?=$_GET['dconfirm']?> '
    </div>
    <p>&nbsp;</p>
<?php } ?>
<div class="floatleft">
	<form method="get" action="form-submissions" class="inline">
        <select name="formType" onchange="this.form.submit()">
			<option value="" <? if(isset($extraGET['formType']) && $extraGET['formType']=='') echo 'selected' ?>>Show All Forms</option>
            <option value="Contact Us" <? if(isset($extraGET['formType']) && $extraGET['formType']=='Contact Us') echo 'selected' ?>>Contact Us</option>
			<option value="Custom Quote" <? if(isset($extraGET['formType']) && $extraGET['formType']=='Custom Quote') echo 'selected' ?>>Custom Quote</option>
			<option value="Got A Question" <? if(isset($extraGET['formType']) && $extraGET['formType']=='Got A Question') echo 'selected' ?>>Got A Question</option>
			<option value="Brochure" <? if(isset($extraGET['formType']) && $extraGET['formType']=='Brochure') echo 'selected' ?>>Brochure</option>
			<!-- <option value="Newsletter Signup" <? if(isset($extraGET['formType']) && $extraGET['formType']=='Newsletter Signup') echo 'selected' ?>>Newsletter Signup</option> -->
        </select>
	</form>
	&nbsp; OR  &nbsp;
	<form method="get" action="form-submissions" class="inline">
        <select name="searchType">
			<option value="Name">Name</option>
			<option value="Email">Email</option>
        </select>
        <input type="text" placeholder="Search Term" name="searchTerm">
        <input type="submit" value="Search">
	</form>
</div>
<div class="floatright">
	<form method="get" action="form-submissions">
    	Form Submissions Per Page:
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
<form method="post" action="form-submissions">
	
<strong><?=$userCount?></strong> forms submissions in total<br />
<div class="table tableDetails">
	<div class="row">
		<div class="cell small"></div>
    	<div class="cell small"></div>
    	<div class="cell">Form Type</div>
        <div class="cell">Name</div>
		<div class="cell">Email</div>
		<div class="cell">Date and Time</div>
        <?php if(is_allowed('DeleteFormSubmissions')) {?><div class="cell small"></div><? } ?>
    </div>
    <?php foreach($data as $ukey=>$uvalue) { ?>
	<div class="row">
		<div class="cell small"><input type="checkbox" name="deleteposts[]" value="<?=$ukey?>"></div>
    	<div class="cell small"><a href="form-submissions&viewData=<?=$ukey?>" title="View Data: <?php echo $uvalue['Name']; ?>'s Form Submissions">VIEW DATA</a></div>
		<div class="cell"><?php echo $uvalue['FormName'] ?></div>
    	<div class="cell"><?php echo $uvalue['Name'] ?></div>
        <div class="cell"><?php echo $uvalue['Email'] ?></div>
		<div class="cell"><?php echo date('d M Y H:i:s',strtotime($uvalue['DateCreated'])); ?></div>
        <?php if(is_allowed('DeleteFormSubmissions')) {?><div class="cell small"><a href="form-submissions&delete=<?=$ukey?>" title="Delete <?php echo $uvalue['Name']; ?>'s Form Submissions">DELETE</a></div><? } ?>
    </div>
	<?php } ?>
</div>

<div class="pagination">
	<?php for($x=1; $x<=$numofPages; $x++) {?>
    <a href="form-submissions<?php echo '?'.implode('&',$queriesP) ?>&p=<?=$x?>" class="pagination<?php echo $x; ?> <?php if((isset($_GET['p']) && $_GET['p']==$x) || ($x=='1' && !isset($_GET['p']))) echo 'active'; ?>" onclick="showhideSearchKeywordException('<?php echo $x; ?>', '<?php echo $totalPageCount; ?>')"><?php echo $x; ?></a>
    <?php }  ?>
</div>

<?php if(is_allowed('DeleteFormSubmissions')) {?><p>&nbsp;</p><p>&nbsp;</p><div class="cell small"><input type="submit" value="DELETE CHECKED FORM SUBMISSIONS"></div><? } ?>
<?php if(is_allowed('DeleteFormSubmissions')) {?><p>&nbsp;</p><div class="cell small"><a href="form-submissions&deleteAll" title="Delete All Form Submissions" class="button">DELETE All FORM SUBMISSIONS</a></div><? } ?>

	
</form>	
<?php } ?>
  