<h1><?php
if($edit) echo 'EDIT ';
?>
DEALS PRICES FOR <?=(isset($pricesInfo['DealsName']))? $pricesInfo['DealsName'] : ''?></h1>
<p>&nbsp;</p>


<?php if($add || $edit) { ?>
<a href="deals" class="button">&larr; &nbsp;BACK</a>
<p>&nbsp;</p>
<form method="post" action="dealsprices" class="scheduled">
	<?php if(isset($_GET['edit']) || isset($_POST['form']['id'])) { ?>
		<input type="hidden" name="form[id]" value="<?php if(isset($_GET['edit'])) echo $_GET['edit']; else echo $_POST['form']['id']; ?>" />
	<?php }?>

	<br />
	<div class="dataEntry">
			<?php if(isset($_GET['success'])) {?>
			<div class="error txtRed">
				Success Saving Prices
			</div>
			<?php } ?>
		
		<ul id="tabs-titles">
		<?php $curIndex=1; foreach($currencies as $dkey=>$dvalue) { ?>
		<li <?php if($curIndex==1) echo 'class="current"'; ?>>
			<?=$dvalue['CurrencyCode']?>
		</li>
		<?php $curIndex++; } ?>
	</ul>
	<div class="table dealsprices__table">
			<div class="row">
				<div class="cell">
					<ul id="tabs-contents" class="priceDets">
						<?php for($x=1; $x<(count($currencies)+1); $x++) {?>
						<li>
							<div class="content">
								<div style="display:inline-block" class="appenddatepricebutton<?=$x?>">
									<label class="dealsprices__lbl">Deal Price: </label>
									<input type="text" placeholder="<?=$currencies[$x]['CurrencyCode']?>" name="form[<?=$x?>]" value="<?=(isset($pricesInfo['DealsPrices'][$x]['LandCost']) && !empty(isset($pricesInfo['DealsPrices'][$x]['LandCost'])))? $pricesInfo['DealsPrices'][$x]['LandCost'] : ''?>"/>
								</div>
							</div>
						</li>
						<?php } ?>
					</ul>
				</div>
			</div>
	</div>
	<div class="clearfloat"></div>
		<div>
			<input type="submit" value="<?php if($add) echo "ADD"; else echo "EDIT";?> DEAL PRICES" />
		</div>
	</div>
</form>

<script>
</script>

<?php } ?>