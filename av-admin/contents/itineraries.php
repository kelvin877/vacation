<h1><?php
if($add) echo 'ADD ';
if($edit) echo 'EDIT ';
if($delete) echo 'DELETE ';
?>
ITINERARIES FOR <?php if(isset($_GET['edit'])) echo $_GET['edit']; else echo $_POST['form']['id']; ?></h1>
<p>&nbsp;</p>


<?php if($add || $edit) { ?>
<a href="tours" class="button">&larr; &nbsp;BACK</a>
<?php
if ($edit) {
?>
<div class="floatright">
    <label>Language:</label>
    <select id="language">
        <option value="EN" selected>English</option>
        <option value="FR" <?php if (!empty($_GET['language']) && $_GET['language'] == 'FR') echo "selected"; ?>>French</option>
    </select>
</div>
<?php
}
?>
<p>&nbsp;</p>
<form method="post" action="itineraries<?php if (isset($_GET['admin'])) echo "&admin"; ?>" enctype="multipart/form-data">
<?php 
if (isset($_GET['edit']) || isset($_POST['form']['id'])) { ?>
<input type="hidden" name="form[id]" value="<?php if(isset($_GET['edit'])) echo $_GET['edit']; else echo $_POST['form']['id']; ?>" />
<?php 
}
if (!empty($_GET['language']) || !empty($_POST['form']['language'])) {
?>
<input type="hidden" name="form[language]" value="<?=!empty($_GET['language']) ? $_GET['language'] : $_POST['form']['language']?>">
<input type="hidden" name="form[originalID]" value="<?=!empty($_GET['edit']) ? $_GET['edit'] : $_POST['form']['originalID']?>">
<?php
}
?>
<div class="dataEntry">
    <span class="txtRed">Please re-upload images if you changed the itinerary order!</span>
<?php if (!$editable) echo '<span class="txtNavyBlue">** Language Independent (not editable)</span><br>'; ?>
    	<?php if(isset($_GET['success'])) {?>
    	<div class="error txtRed">
    		Success Saving Tour
    	</div>
		<?php } ?>
    <div>
        <div style="display: <?=!$editable ? 'none' : 'inline-block'?>;" class="appenditinerarybutton"><label></label><input type="button" value="&#43; Add More Itinerary Days" style="margin-left:6px" class="increment appendingitinerary"></div>
    </div>
	<br />
    
    <div>
    <input type="submit" value="<?php if($add) echo "ADD"; else echo "EDIT";?> ITINERARY" />
    </div>
</div>


</form>
<script>
        var i=1;
        $(".appendingitinerary").click(function(){
              createitinerary("","","","","","",null,"");
        });
        function createitinerary(DayHeader,DayDescription,Hotel,Overnight,Breakfast,Lunch,Dinner,Image=null,Day) {

            //remove slashes
            DayHeader       =   DayHeader.replace(/\\/g, '');
            DayDescription  =   DayDescription.replace(/\\/g, '');
            Overnight       =   Overnight.replace(/\\/g, '');


			if(Breakfast=="1") 	{ Breakfast	="checked"; }
			if(Lunch=="1") 		{ Lunch		="checked"; }
			if(Dinner=="1") 	{ Dinner	="checked"; }
            var htmlString  =   '<div class="itinerary" id="itineraryappend'+i+'"><label class="bold">Itinerary Order:</label><input type="number" name="form[itinerary]['+i+'][Day]" value="'+Day+'" required><div><label>Title</label><input type="text" name="form[itinerary]['+i+'][DayHeader]" placeholder="Itinerary Title" value="'+DayHeader+'"><?php if ($editable) { ?><a class="removebutton" onclick="removeline(\'itineraryappend\','+i+')" style="font-size:12px;margin-left:5px;cursor:pointer">remove</a><?php } ?></div><div><label>Itinerary Description</label><textarea placeholder="Itinerary Description"  name="form[itinerary]['+i+'][DayDescription]" >'+DayDescription+'</textarea></div><div><div><label>Overnight Location<?=!$editable ? ' <span class="txtNavyBlue">**</span>' : ''?></label><select class="selectPlace" name="form[itinerary]['+i+'][Overnight]" <?=!$editable ? 'disabled' : ''?>><option value="">None</option><?php foreach($places as $pkey=>$pvalue) { ?><option value="<?=$pvalue['PlaceID']?>"><?=preg_replace("/[^a-zA-Z0-9\s]/", "", $pkey).', '.$pvalue['DestinationName'];?></option><?php } ?></select></div><div><label>Hotel<?=!$editable ? ' <span class="txtNavyBlue">**</span>' : ''?></label><select class="selectHotel" name="form[itinerary]['+i+'][HotelID]" <?=!$editable ? 'disabled' : ''?>><option value="">None</option><?php foreach($hotels as $hkey=>$hvalue) { ?><option value="<?=$hkey?>" <?php if($hvalue['HotelID']=='n') echo 'selected';?>><?=preg_replace("/[^a-zA-Z0-9\s]/", "", $hvalue['HotelName']);?></option><?php } ?></select></div><div class="mealprep"><label>Meals<?=!$editable ? ' <span class="txtNavyBlue">**</span>' : ''?></label><input type="checkbox" name="form[itinerary]['+i+'][Breakfast]"  '+Breakfast+' id="breakfast'+i+'" <?=!$editable ? 'disabled' : ''?>><label for="breakfast'+i+'" class="mealslabel">Breakfast</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" name="form[itinerary]['+i+'][Lunch]"  '+Lunch+' id="lunch'+i+'" <?=!$editable ? 'disabled' : ''?>><label for="lunch'+i+'" class="mealslabel">Lunch</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" name="form[itinerary]['+i+'][Dinner]"  '+Dinner+' id="dinner'+i+'" <?=!$editable ? 'disabled' : ''?>><label for="dinner'+i+'" class="mealslabel">Dinner</label></div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div><div><label>Image<?=!$editable ? ' <span class="txtNavyBlue">**</span>' : ''?></label><input type="file" name="images['+i+']" <?=!$editable ? 'disabled' : ''?>></div>';
            if (Image !== null) {
                htmlString  +=  "<div><label></label><img src='" + Image + "?v=<?=rand(1, 65535)?>' width='200'></div>";
            }
            htmlString      +=  '<p>&nbsp;</p><br /><p>&nbsp;</p></div>';
            $(".appenditinerarybutton").before(htmlString);
			$('#itineraryappend'+i+' .selectHotel option[value='+Hotel+']').attr('selected','selected');
			$('#itineraryappend'+i+' .selectPlace option[value='+Overnight+']').attr('selected','selected');
			
            i++;
        }
		
        <?php 
        $count  =   0;
        if (!empty($itineraries)) {
            foreach($itineraries as $data) {
                $count++;
                if (file_exists($imagesPath . $count . ".jpg")) {
                    $image  =   $imagesUrl . $count . ".jpg";
                }
                else {
                    $image  =   null;
                }
            ?>
            createitinerary('<?=addslashes($data['DayHeader']); ?>','<?=preg_replace( "/\r|\n/", "", (addslashes($data['DayDescription']))); ?>','<?=($data['HotelID']); ?>','<?=addslashes($data['Overnight']); ?>','<?=$data['Breakfast']?>','<?=$data['Lunch']?>','<?=$data['Dinner']?>', '<?=$image?>', <?=$data['Day']?>);
            <?php 
            } 
        } 
        else if (!empty($originalItineraries)) {
            foreach ($originalItineraries as $data) {
                $count++;
                if (file_exists($imagesPath . $count . ".jpg")) {
                    $image  =   $imagesUrl . $count . ".jpg";
                }
                else {
                    $image  =   null;
                }
                ?>
                createitinerary('','','<?=($data['HotelID']); ?>','<?=addslashes($data['Overnight']); ?>','<?=$data['Breakfast']?>','<?=$data['Lunch']?>','<?=$data['Dinner']?>', '<?=$image?>', <?=$data['Day']?>);
                <?php 
            }
        }
        ?>
</script>
<?php } ?>