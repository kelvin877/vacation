<h1><?php
if($edit) echo 'EDIT ';
?>
PRICES FOR <?php if(isset($_GET['edit'])) echo $_GET['edit']; else echo $_POST['form']['id']; ?></h1>
<p>&nbsp;</p>


<?php if($add || $edit) { ?>

<a href="tours" class="button">&larr; &nbsp;BACK</a>
<p>&nbsp;</p>
<form method="post" action="prices" class="scheduled">
<?php if(isset($_GET['edit']) || isset($_POST['form']['id'])) { ?>
	<input type="hidden" name="form[id]" value="<?php if(isset($_GET['edit'])) echo $_GET['edit']; else echo $_POST['form']['id']; ?>" />
<?php }?>

<br />
<div class="dataEntry">
	<h2>Scheduled</h2>Checkbox determine Guaranteed Status<br /><br />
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
<div class="table pricedatetableEdit">
        <div class="row">
            <div class="cell">
				<div class="appenddatepricesloc"></div>
            </div>
            <div class="cell">
                <ul id="tabs-contents" class="priceDets">
                    <?php for($x=1; $x<(count($currencies)+1); $x++) {?>
                    <li>
                        <div class="content">
                            <div style="display:inline-block" class="appenddatepricebutton<?=$x?>"></div>
                        </div>
                    </li>
                    <?php } ?>
                </ul>
            </div>
            <div class="cell">
				<div class="appenddateGuaranteed"></div>
            </div>
        </div>
</div>
<div class="clearfloat"></div>

    <label></label><input type="button" value="&#43; Add More Departure Dates" style="margin-left:6px" class="increment appendingdateprice">
    
	<br />
    
    <div>
    <input type="submit" value="<?php if($add) echo "ADD"; else echo "EDIT";?> SCHEDULED PRICES" />
    </div>
</div>
</form>



<p>&nbsp;</p>
<form method="post" action="prices" class="custom">
<?php if(isset($_GET['edit']) || isset($_POST['cform']['id'])) { ?>
	<input type="hidden" name="cform[id]" value="<?php if(isset($_GET['edit'])) echo $_GET['edit']; else echo $_POST['cform']['id']; ?>" />
<?php }?>

<br />
<div class="dataEntry">
	<h2>Custom</h2><br /><br />
    <?php if(isset($_GET['csuccess'])) {?>
    <div class="error txtRed">
        Success Saving Prices
    </div>
    <?php } ?>
    <ul id="ctabs-titles">
        <?php $curIndex=1; foreach($currencies as $dkey=>$dvalue) { ?>
        <li <?php if($curIndex==1) echo 'class="current"'; ?>>
            <?=$dvalue['CurrencyCode']?>
        </li>
        <?php $curIndex++; } ?>
    </ul>
    <div class="table pricedatetableEdit">
        <div class="row">
            <div class="cell">
                <div class="appenddatecustommsg"></div>
            </div>
            <div class="cell">
                <ul id="ctabs-contents" class="priceDets">
                    <?php for($x=1; $x<(count($currencies)+1); $x++) {?>
                    <li>
                        <div class="content">
                            <div style="display:inline-block" class="appendcustombutton<?=$x?>"></div>
                        </div>
                    </li>
                    <?php } ?>
                </ul>
            </div>
            <div class="cell">
                <div class="opt-ext-wrapper"></div>
            </div>
            <div class="cell">
                <div class="appendCustomDelete"></div>
            </div>
        </div>
    </div>
    <div class="clearfloat"></div>
    <label></label><input type="button" value="&#43; Add More Custom Prices" style="margin-left:6px" class="increment appendingcustom">
	<br />
    <div>
    	<input type="submit" value="<?php if($add) echo "ADD"; else echo "EDIT";?> CUSTOM PRICES" />
    </div>
</div>
<!-- Popup - Extension -->
<div class="opt-ext-popup-wrapper">
	<div class="popup">
		<div class="popup-header">
			<span class="popup-close">+</span>
		</div>
		<div class="popup-content">
			<h2></h2>
			<!-- Start of form -->
			<div class="form">
				<div class="form-start-dest-wrapper">
					<!-- Start dest -->
					<label>Start Destination: </label><br />
					<div class="form-start-dest-input-wrapper">
						<select class="select select--region">
							<option value="-">SELECT A REGION FIRST</option>
							<?php foreach($regions as $rkey => $rvalue){ ?>
								<option value="<?=$rkey?>"><?=$rvalue['RegionName']?></option>
							<?php } ?>
						</select>
						<select class="select select--dest">
							<option value="-">←</option>
						</select>
						<select class="select select--place" >
							<option value="-">←</option>
						</select>
					</div>
				</div>
				<div class="form-end-dest-wrapper">
					<!-- End dest -->
					<label>End Destination: </label><br />
					<div class="form-end-dest-input-wrapper">
						<select class="select select--region">
							<option value="-">SELECT A REGION FIRST</option>
							<?php foreach($regions as $rkey => $rvalue){ ?>
								<option value="<?=$rkey?>"><?=$rvalue['RegionName']?></option>
							<?php } ?>
						</select>
						<select class="select select--dest">
							<option value="-">←</option>
						</select>
						<select class="select select--place">
							<option value="-">←</option>
						</select>
					</div>
				</div>
				<div class="btn opt-ext--save-btn">Save</div>
			</div> 
			<!-- Eof Form -->
		</div>
	</div>
</div>
</form>
<p>&nbsp;</p>
<form method="POST" action="prices">
    <?php if (isset($_GET['edit']) || isset($_POST['aform']['id'])) { ?>
    <input type="hidden" name="aform[id]" value="<?=!empty($_POST['aform']['id']) ? $_POST['aform']['id'] : $_GET['edit']?>">
    <?php } ?> 
    <div class="dataEntry">
        <h2>Availability</h2>
        <br><br>
        <? if(count($availabilities)!=0) { ?>
			<?php if (isset($_GET['asuccess'])) { ?>
            <div class="error txtRed">
                Success Saving Availability
            </div>
            <?php } ?>
            <div class="table pricedatetableEdit">
                <?php foreach ($availabilities as $depID => $availability) { ?>
                <div class="row">
                    <div class="cell"><?=$availability['Label']?></div>
                    <div class="cell">
                        <select name="aform[departures][<?=$depID?>]">
                            <option value="Available"<?=$availability['Availability'] == 'Available' ? ' selected' : ''?>>Available</option>
                            <option value="Limited"<?=$availability['Availability'] == 'Limited' ? ' selected' : ''?>>Limited</option>
                            <option value="Sold Out"<?=$availability['Availability'] == 'Sold Out' ? ' selected' : ''?>>Sold Out</option>
                            <option value="Guaranteed"<?=$availability['Availability'] == 'Guaranteed' ? ' selected' : ''?>>Guaranteed</option>
                        </select>
                    </div>
                </div>
                <?php } ?>
            </div>
            <br>
            <div>
                <input type="submit" value="EDIT AVAILABILITIES">
            </div>
        <? } else { ?>
        	Please add a Scheduled or Custom price above first.
        <? } ?>
    </div>
</form>
<p>&nbsp;</p>
<form method="post" action="prices">
	<?php if(isset($_GET['edit']) || isset($_POST['pform']['id'])) { ?>
		<input type="hidden" name="pform[id]" value="<?php if(isset($_GET['edit'])) echo $_GET['edit']; else echo $_POST['pform']['id']; ?>" />
	<?php }?>
    <div class="dataEntry">
        <h2>Removed Pricing Text</h2><br /><br />
        <?php if (isset($_GET['psuccess'])) { ?>
        <div class="error txtRed">
            Success Saving Removed Pricing Text
        </div>
        <?php } ?>
        <span>If empty, the default text displayed will be: "Interested in this trip? Contact Us for <?=date('Y') + 1?> dates and prices".</span>
        <div>
            <label>Removed Pricing Text:</label>
            <input type="text" name="pform[text]" placeholder="Removed Pricing Text"<?=!empty($removedPricingText) ? ' value="' . $removedPricingText . '"' : ''?>>
        </div>
        <div>
            <input type="submit" value="UPDATE TEXT">
        </div>
    </div>
</form>
<br>
<span class="txtRed">
    *Note on pricing types:<br>
    Scheduled prices are for tour types: Classic, Distinction, and Partners.<br>
    Custom prices are for tour types: Independent, Bubble Escorted, and Custom Groups.
</span>
<script>
		  $( function() {
			$( ".datepicker" ).datepicker({
				dateFormat: 'd MM yy',
				changeMonth: true,
      			changeYear: true
			});
			
			$('.scheduled ul.tabs li').click(function(){
				var tab_id = $(this).attr('data-tab');
		
				$('.scheduled ul.tabs li').removeClass('current');
				$('.scheduled .tab-content').removeClass('current');
		
				$(this).addClass('current');
				$("#"+tab_id).addClass('current');
			});
			
			$('.custom ul.tabs li').click(function(){
				var tab_id = $(this).attr('data-tab');
		
				$('.custom ul.tabs li').removeClass('current');
				$('.custom .tab-content').removeClass('current');
		
				$(this).addClass('current');
				$("#"+tab_id).addClass('current');
			});
			
			
		  });
        var i=1;
        $(".appendingdateprice").click(function(){
            createdate("");
			for(x=1; x<=<?php echo (count($currencies)+1); ?>; x++) {
				createprice(x,"","","");
			}
			$( ".datepicker" ).datepicker({
				dateFormat: 'd MM yy',
				changeMonth: true,
      			changeYear: true
			});
			createguaranteed("");
			i++;
        });
			
        function createdate(Depart) {
			$(".appenddatepricesloc").before('<div class="dateprice datepriceappend'+i+'"><input type="text" name="form[dateprice]['+i+'][date]" class="datepicker" size="30" placeholder="Departure Date" value="'+Depart+'">');
        }
		function createprice(location,LandCost,Discount,SingleSup) {
            $(".appenddatepricebutton"+location).before('<div class="dateprice datepriceappend'+i+'"><input type="text" name="form[dateprice]['+i+'][currency]['+location+'][LandCost]" placeholder="Price" value="'+LandCost+'" >&nbsp;<input type="text" name="form[dateprice]['+i+'][currency]['+location+'][Discount]" placeholder="Discount" value="'+Discount+'" >&nbsp;&nbsp;<input type="text" name="form[dateprice]['+i+'][currency]['+location+'][SingleSup]" placeholder="Single Supplement" value="'+SingleSup+'" ></div>');    
        }
		function createguaranteed(Guaranteed) {
			if(Guaranteed=='y') { Guaranteed='checked="checked"'; } else { Guaranteed=''; }
            $(".appenddateGuaranteed").before('<div class="dateprice datepriceappend'+i+'" style="height:41.9px; margin:10px 0 0 5px;"><input type="checkbox" name="form[dateprice]['+i+'][Guaranteed]" '+Guaranteed+'>&nbsp;<a class="removebutton" onclick="removedates(\'datepriceappend\','+i+')" style="font-size:12px;margin-left:5px;cursor:pointer">remove</a></div>');     
        }
		
		var qw=1;
		$(".appendingcustom").click(function(){
            createcustom("");
			createOptExtCbx('false', '', '');
			for(y=1; y<=<?php echo (count($currencies)+1); ?>; y++) {
				createcustomprice(y,"","","");
			}
			createdeleteCustom();
			qw++;
        });
		function createcustom(Message) {
			
			$(".appenddatecustommsg").before('<div class="dateprice customappend'+qw+'"><input type="text" class="custom-price-name" name="cform[custom]['+qw+'][NameOfCustomPrice]"  size="30" placeholder="Accommodation Name" value="'+Message+'">');
		}
		function createOptExtCbx(status, startLog, endLog){
			//optional extension
			status = (status == 'true')? 'checked' : '';
			let optionalExtensionBtn = '<div class="btn btn--opt-ext-edit"><span>EDIT</span></div>';
			let optionalExtensionStatus = (status == 'checked')? 'customappend--opt-ext-editable' : '';
			let optionalExtension = '<div class="customappend customappend--opt-ext customappend'+qw+' '+optionalExtensionStatus+'" data-id="customappend'+qw+'"><input type="checkbox" name="cform[custom]['+qw+'][OptionalExtension]" '+status+' class="opt-edit-cbx"/>'+optionalExtensionBtn+'</div>';
			$('.opt-ext-wrapper').append(optionalExtension);

			//start & end dest
			$('.opt-ext-wrapper').find('.customappend'+qw).append('<input type="hidden" name="cform[custom]['+qw+'][StartPlaceID]" class="start-p-id" value="'+startLog+'"/>');
			$('.opt-ext-wrapper').find('.customappend'+qw).append('<input type="hidden" name="cform[custom]['+qw+'][EndPlaceID]" class="end-p-id" value="'+endLog+'"/>');
		}
		function createcustomprice(location,LandCost,Discount) {
            $(".appendcustombutton"+location).before('<div class="dateprice customappend'+qw+'"><input type="text" name="cform[custom]['+qw+'][currency]['+location+'][LandCost]" placeholder="Price" value="'+LandCost+'" >&nbsp;<input type="text" name="cform[custom]['+qw+'][currency]['+location+'][Discount]" placeholder="Discount" value="'+Discount+'" ></div>');    
        }
		function createdeleteCustom() {
            $(".appendCustomDelete").before('<div class="dateprice customappend'+qw+'" style="height:41.9px; margin:10px 0 0 5px;"><a class="removebutton" onclick="removedates(\'customappend\','+qw+')" style="font-size:12px;margin-left:5px;cursor:pointer">remove</a></div>');     
        }

		function removedates(j,i) { $("."+j+i).remove();	}

        <?php foreach($prices as $dkey=>$data) {
			$Guaranteed	=	$prices[$dkey]['Guaranteed'];
			?>
            createdate('<?=date('j F Y',strtotime($dkey))?>');
			<?php for($x=1; $x<(count($currencies)+1); $x++) {?>
			createprice('<?=$x?>','<?=(isset($data[$x]['LandCost']))?$data[$x]['LandCost']:''?>','<?=(isset($data[$x]['Discount']))?$data[$x]['Discount']:''?>','<?=(isset($data[$x]['SingleSup']))?$data[$x]['SingleSup']:''?>');
			<?php } ?>
			createguaranteed('<?=$Guaranteed?>');
			i++;
        <?php } ?>
		
		<?php foreach($customPrices as $cdkey=>$cdata) {
			?>
            createcustom('<?=$cdkey?>');
			
			createOptExtCbx('<?=(isset($cdata['OptionalExt']) && $cdata['OptionalExt'] == 'Y')? 'true' : 'false'?>', '<?=(isset($cdata['StartPlaceID']))? $cdata['StartPlaceID'] : ''?>', '<?=(isset($cdata['EndPlaceID']))? $cdata['EndPlaceID'] : ''?>');
			<?php for($r=1; $r<(count($currencies)+1); $r++) {?>
			createcustomprice('<?=$r?>','<?=(isset($cdata[$r]['LandCost']))?$cdata[$r]['LandCost']:''?>','<?=(isset($cdata[$r]['Discount']))?$cdata[$r]['Discount']:''?>');
			<?php } ?>
			createdeleteCustom();
			qw++;
        <?php } ?>
		
		
		//Popup Content
		function openOptExtPopup(cObj){
			//remove previous message
			$('.select--place').removeClass('err');
			$('.form-end-dest-wrapper').find('.err-msg').remove();


			//title
			let msg = $('.' + cObj).find('.custom-price-name').val();
			$('.popup-content').find('h2').text(msg);

			$('.opt-ext--save-btn').attr('data-id', cObj);

			//start log
			var startPlaceID = $('.' + cObj).find('.start-p-id').val();
			var endPlaceID = $('.' + cObj).find('.end-p-id').val();

			if(startPlaceID !== "" || endPlaceID !== ""){
				$.ajax({
					type: 'POST',
					url: location.href,
					data: {
						getDataByPlace: {
							startPlaceID: startPlaceID,
							endPlaceID: endPlaceID
						}
					},
					dataType: 'json',
					success: function(data){
						if(data.startPlace){
							//region
							$('.form-start-dest-input-wrapper').find('.select--region').val(data.startPlace.RegionID);

							//dest
							$('.form-start-dest-input-wrapper').find('.select--dest').empty();
							$('.form-start-dest-input-wrapper').find('.select--dest').append('<option value="-">Select Destination</option>');
							for(let key in data.startPlace.DestList){
								$('.form-start-dest-input-wrapper').find('.select--dest').append('<option value="'+key+'">'+data.startPlace.DestList[key].DestinationName+'</option>');
							}
							$('.form-start-dest-input-wrapper').find('.select--dest').val(data.startPlace.DestID);

							//place
							$('.form-start-dest-input-wrapper').find('.select--place').empty();
							$('.form-start-dest-input-wrapper').find('.select--place').append('<option value="-">Select Place</option>');
							for(let key in data.startPlace.PlaceList){
								$('.form-start-dest-input-wrapper').find('.select--place').append('<option value="'+key+'">'+data.startPlace.PlaceList[key].PlaceName+'</option>');
							}
							$('.form-start-dest-input-wrapper').find('.select--place').val(startPlaceID);
						}else{
							//empty end place form
							$('.form-start-dest-input-wrapper').find('.select--region').val('-');
							$('.form-start-dest-input-wrapper').find('.select--dest').empty();
							$('.form-start-dest-input-wrapper').find('.select--dest').append('<option value="-">←</option>');
							$('.form-start-dest-input-wrapper').find('.select--place').empty();
							$('.form-start-dest-input-wrapper').find('.select--place').append('<option value="-">←</option>');
						}
						
						if(data.endPlace){
							//region
							$('.form-end-dest-input-wrapper').find('.select--region').val(data.endPlace.RegionID);

							//dest
							$('.form-end-dest-input-wrapper').find('.select--dest').empty();
							$('.form-end-dest-input-wrapper').find('.select--dest').append('<option value="-">Select Destination</option>');
							for(let key in data.endPlace.DestList){
								$('.form-end-dest-input-wrapper').find('.select--dest').append('<option value="'+key+'">'+data.endPlace.DestList[key].DestinationName+'</option>');
							}
							$('.form-end-dest-input-wrapper').find('.select--dest').val(data.endPlace.DestID);

							//place
							$('.form-end-dest-input-wrapper').find('.select--place').empty();
							$('.form-end-dest-input-wrapper').find('.select--place').append('<option value="-">Select Place</option>');
							for(let key in data.endPlace.PlaceList){
								$('.form-end-dest-input-wrapper').find('.select--place').append('<option value="'+key+'">'+data.endPlace.PlaceList[key].PlaceName+'</option>');
							}
							$('.form-end-dest-input-wrapper').find('.select--place').val(endPlaceID);
						}else{
							//empty end place form
							$('.form-end-dest-input-wrapper').find('.select--region').val('-');
							$('.form-end-dest-input-wrapper').find('.select--dest').empty();
							$('.form-end-dest-input-wrapper').find('.select--dest').append('<option value="-">←</option>');
							$('.form-end-dest-input-wrapper').find('.select--place').empty();
							$('.form-end-dest-input-wrapper').find('.select--place').append('<option value="-">←</option>');
						}
					},
					error: function(err){
						console.log(err);
					}
				});
			}else{
				//both empty
				$('.form-start-dest-input-wrapper').find('.select--region').val('-');
				$('.form-end-dest-input-wrapper').find('.select--region').val('-');

				$('.form-end-dest-input-wrapper').find('.select--dest').empty();
				$('.form-end-dest-input-wrapper').find('.select--dest').append('<option value="-">←</option>');
				$('.form-start-dest-input-wrapper').find('.select--dest').empty();
				$('.form-start-dest-input-wrapper').find('.select--dest').append('<option value="-">←</option>');

				$('.form-end-dest-input-wrapper').find('.select--place').empty();
				$('.form-end-dest-input-wrapper').find('.select--place').append('<option value="-">←</option>');
				$('.form-start-dest-input-wrapper').find('.select--place').empty();
				$('.form-start-dest-input-wrapper').find('.select--place').append('<option value="-">←</option>');
			}
		}

		$('.popup-close').on('click', function(){
			$(".opt-ext-popup-wrapper").removeClass('active');
		});

		$(document).on('click', '.opt-edit-cbx', function(e){
			if($(e.target).is(':checked')){ //if button checked
				//update button
				$(e.target).attr('checked', false);
				// $(e.target).parents('.customappend--opt-ext').addClass('customappend--opt-ext-editable');
				$(".opt-ext-popup-wrapper").addClass('active'); //show popup
				openOptExtPopup($(e.target).parents('.customappend--opt-ext').data('id'));
				
			}else{
				$(e.target).parents('.customappend--opt-ext').removeClass('customappend--opt-ext-editable');
			}
		});

		$(document).on('click', '.customappend--opt-ext-editable span', function(e){
			$(".opt-ext-popup-wrapper").addClass('active'); //show popup
			openOptExtPopup($(e.target).parents('.customappend--opt-ext').data('id'));
		});

		$('.select--region').on('change', function(e){
			let regionID = $(e.target).children(':selected').val();
			var currentWrapper = $(this).parent();
			currentWrapper.find('.select--dest').empty();
			currentWrapper.find('.select--place').empty();
			currentWrapper.find('.select--place').append('<option value="-">←</option>');
			if(regionID !== '-'){
				
				currentWrapper.find('.select--dest').append('<option value="-">Select Destination</option>');
				$.ajax({
					type: 'POST',
					url: location.href,
					data: {
						getDest: regionID
					},
					dataType: 'json',
					success: function(result){
						//update dest
						let data = result;
						for(let key in data){
							currentWrapper.find('.select--dest').append('<option value="'+key+'">'+data[key].DestinationName+'</option>');
						}
					}
				});
			}else{
				currentWrapper.find('.select--dest').append('<option value="-">←</option>');
			}
		});

		$('.select--dest').on('change', function(e){
			let destID	=	$(e.target).children(':selected').val();
			var currentWrapper = $(this).parent();

			currentWrapper.find('.select--place').empty();
			if(destID !== "-"){
				currentWrapper.find('.select--place').empty();
				currentWrapper.find('.select--place').append('<option value="-">Select Place</option>');

				$.ajax({
					type: 'POST',
					url: location.href,
					data: {
						getPlace: destID
					},
					dataType: 'json',
					success: function(result){
						//update dest
						let data = result;
						for(let key in data){
							currentWrapper.find('.select--place').append('<option value="'+key+'">'+data[key].PlaceName+'</option>');
						}
					}
				});
			}else{
				currentWrapper.find('.select--place').append('<option value="-">←</option>');
			}
		});

		$('.opt-ext--save-btn').on('click', function(e){ //save the saved data
			let id = $(e.target).attr('data-id');

			let startDest = $('.form-start-dest-wrapper').find('.select--place').children(':selected').val();
			let endDest = $('.form-end-dest-wrapper').find('.select--place').children(':selected').val();

			startDest = (startDest == '-')? '' : startDest;
			endDest = (endDest == '-') ? '' : endDest;

			$('.select--place').removeClass('err');
			$('.form-end-dest-wrapper').find('.err-msg').remove();

			if(startDest == '' || endDest == ''){
				if(startDest == '') $('.form-start-dest-input-wrapper').find('.select--place').addClass('err');
				if(endDest == '') $('.form-end-dest-input-wrapper').find('.select--place').addClass('err');
				$('.form-end-dest-wrapper').append('<span class="err-msg">Place cannot be left empty.</span>');
				$('.customappend--opt-ext.'+id).removeClass('customappend--opt-ext-editable');
			}else{
				$('.opt-ext-wrapper').find('.'+id+ ' .start-p-id').val(startDest);
				$('.opt-ext-wrapper').find('.'+id+ ' .end-p-id').val(endDest);
				
				$('.opt-ext-popup-wrapper').removeClass('active');
				$('.customappend--opt-ext.'+id).find('.opt-edit-cbx').prop( "checked", true );
				$('.customappend--opt-ext.'+id).addClass('customappend--opt-ext-editable');
			}
		});
        </script>
<?php } ?>