<?php foreach($tourtype as $tkey=>$tvalue) {
	$fullTypeName	=	$tkey;
	if($fullTypeName=="DISTINCTION TOURS") {
		$fullTypeName="TOURS OF DISTINCTION";
	}
	$typeName	=	explode(' ',strtolower($tkey));
	$typeName	=	$typeName[0];	

	if($typeName=="classic") {
		$output	=	$tourTypeDescription[0];
	} else if(($typeName=="distinction")) {
		$output	=	$tourTypeDescription[1];
	} else if(($typeName=="independent")) {
		$output	=	$tourTypeDescription[2];
	} else if(($typeName=="bubble")) {
		$output	=	$tourTypeDescription[3];
	}
?>
<div id="<?=$typeName.'DetailsPopup'?>" class="modal howWeTravelDescription">
	<div class="container">
		<div class="center"><span class="sprites logo <?=$typeName?>"></span><p class="rmedium header <?=$typeName?>"><?=$fullTypeName == 'CUSTOM TRIPS' ? 'INDEPENDENT TRIPS' : $fullTypeName?></p></div>
        <p>&nbsp;</p>
        <div>
			<?php 
			if($fullTypeName == "INDEPENDANT TRIPS") 
				echo "<p class='left'><strong>Types of Independent Trips:</strong> Independent Travel (FIT), Self Drive, and Private Custom Group Tours</p><br />";
			else if($fullTypeName == 'BUBBLE TOURS')
				// echo "<p class='left'><strong>Types of Bubble Tours:</strong> Independent Travel (FIT), Self-Drive Small Custom Groups limited to 12 persons</p><br />";
				echo "<p class='left'><strong>Types of Bubble Tours:</strong> Self-drive \"travel with your bubble\" itineraries based on 6 pax AND Bubble Tours with a guide based on 12 pax </p><br />";
			?>
        	<ul class="txtBlack mediumtext blackCheck">
            	<?php foreach($tvalue as $tDescription) {?>
                	<li><?=$tDescription?></li>
                <?php } ?>
            </ul>
			<p>&nbsp;</p>
			<?php
			// $star = ($tkey == 'BUBBLE TOURS')? '' : '*';
			$star = '*';
			?>
            <?php if($tkey != 'BUBBLE TOURS') { ?><div class="slightlysmallmediumtext txtDarkGray"><?=$star.$output?></div><?php } ?>
        </div>
    </div>
</div>



<?php } ?>


<?php foreach($tourtype as $tkey=>$tvalue) {
	$fullTypeName	=	$tkey;
	if($fullTypeName=="DISTINCTION TOURS") {
		$fullTypeName="TOURS OF DISTINCTION";
	}
	$typeName	=	explode(' ',strtolower($tkey));
	$typeName	=	$typeName[0];
	if($typeName=="classic") {
		$output	=	$tourTypeDescription[0];
	} else if(($typeName=="distinction")) {
		$output	=	$tourTypeDescription[1];
	} else if(($typeName=="independent")) {
		$output	=	$tourTypeDescription[2];
	} else if(($typeName=="bubble")) {
		$output	=	$tourTypeDescription[3];
	}
	else if(($typeName=="custom")) {
		$output	=	$tourTypeDescription[2];
	}
?>
<div id="<?=$typeName.'Details'?>" class="howWeTravelDescriptionToolTip">
	<div class="container">
        <div>
        	<strong><?=($typeName == 'custom')? 'CUSTOM GROUPS' : ucfirst($fullTypeName)?></strong>
            <br /><br />
        	<?php echo $output; ?>
            <br /><br />
            Click Icon to Read More.
        </div>
    </div>
</div>



<?php } ?>