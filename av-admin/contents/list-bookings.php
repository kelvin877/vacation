<h1><?php
if($view) echo 'View ';
?>
Online Bookings</h1>
<p>&nbsp;</p>


<?php if($view) { ?>
<a href="list-bookings" class="button">&larr; &nbsp;BACK</a>
<div id="bookingDetails">
	<div class="MainTraveller">
		
		<div class="details">
			<div class="floatleft width50"><span class="label">Tour:</span><?php echo '<strong>'.$dataValues['TourID'].'</strong>: '.$dataValues['TourName'];?></div><div class="floatleft width50"><span class="label">Base Land Cost:</span><?php echo $dataValues['CurrencyCode'].' '.$dataValues['TourPerPerson']; ?></div>
			<div class="floatleft width50"><span class="label">Trip Start:</span><?php echo date('D, d M Y',strtotime($dataValues['Schedule'])); ?></div>
			<div class="floatleft width50"><span class="label">Total Travellers:</span><strong><?php echo $dataValues['NumOfTravellers']; ?></strong></div>
			<div class="floatleft width50"><span class="label">Total Deposit:</span><strong><?php echo $dataValues['CurrencyCode'].' '.number_format($dataValues['Deposit']); ?></strong></div>
			<div class="floatleft width50"><span class="label">Total Cost of Trip:</span><strong><?php echo $dataValues['CurrencyCode'].' '.number_format($dataValues['FinalPrice']); ?></strong></div>
			<div class="floatleft width50"><span class="label">Booked on:</span><?php echo date('D, d M Y. G:i:s',strtotime($dataValues['DateModified'])); ?></div>
            <div class="floatleft width50"><span class="label">Status:</span><strong class="txtRed"><?php echo ($dataValues['Result']=='Y')?'Paid':'Not Paid'; ?></strong></div>
			<div class="floatleft width50"><span class="label">Payment Intent ID:</span><?php echo $dataValues['PaymentIntentID']; ?></div>
			<div class="clearfloat"></div>
		</div>
		
		 <div class="details">
			<div class="patitle">Main traveller</div>
			<?php foreach($mainTraveller as $mkey=>$mvalue) { ?>
			<div class="floatleft width50"><span class="label"><?php echo $mkey; ?>:</span><?php echo (!empty($mvalue))?'<strong style="word-wrap: break-word;">'.stripslashes($mvalue).'</strong>':'Not Available'; ?></div>
			<?php } ?>
			<div class="clearfloat"></div>
		</div>
	</div>	
</div>


<?php } else { ?>
<p>&nbsp;</p>
<div class="floatleft">
	<form method="get" action="list-bookings">
        <select name="searchType">
            <option value="First Name">First Name</option>
			<option value="Last Name">Last Name</option>
            <option value="GCLID">GCLID</option>
            <option value="Email">Email</option>
            <option value="Phone">Phone</option>
			<option value="TourID">Tour ID</option>
			<option value="TourName">Tour Name</option>
        </select>
        <input type="text" placeholder="Search Term" name="searchTerm">
        <input type="submit" value="Search">
	</form>
</div>
<div class="floatright">
	<form method="get" action="list-bookings">
    	Bookings Per Page:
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
<?php } ?>
<br />
<div class="table tableDetails">
	<div class="row">
    	<div class="cell small"></div>
    	<div class="cell">Name</div>
        <div class="cell">TourID</div>
        <div class="cell">TourName</div>
		<div class="cell">Schedule</div>
        <div class="cell small">HAS GCLID</div>
        <div class="cell small">Booked Successfully (Paid)?</div>
		<div class="cell">Booked Date</div>
		<div class="cell">Payment Intent ID</div>
    </div>
    <?php foreach($allUserData as $ukey=>$uvalue) { ?>
	<div class="row">
    	<div class="cell small"><a href="list-bookings&view=<?=$ukey?>" title="View Booking <?php echo $uvalue['BookingID']; ?>">VIEW</a></div>
    	<div class="cell"><?php echo $uvalue['FirstName'].' '.$uvalue['LastName']; ?></div>
        <div class="cell"><?php echo $uvalue['TourID']; ?></div>
        <div class="cell"><?php echo $uvalue['TourName']; ?></div>
		<div class="cell"><?php echo date('D, d M Y',strtotime($uvalue['Schedule'])); ?></div>
		<div class="<?php if(empty($uvalue['GCLID'])) echo 'backgroundLightRed'; else echo 'backgroundLightGreen'; ?> cell small"></div>
        <div class="<?php if($uvalue['Result']!='Y') echo 'backgroundLightRed'; else echo 'backgroundLightGreen'; ?> cell small"></div>
		<div class="cell"><?php echo date('D, d M Y. G:i:s',strtotime($uvalue['DateModified'])); ?></div>
		<div class="cell"><?php echo $uvalue['PaymentIntentID']; ?></div>
    </div>
	<?php } ?>
</div>
<div class="pagination">
	<?php for($x=1; $x<=$numofPages; $x++) {?>
    <a href="list-bookings<?php echo '?'.implode('&',$queriesP) ?>&p=<?=$x?>" class="pagination<?php echo $x; ?> <?php if((isset($_GET['p']) && $_GET['p']==$x) || ($x=='1' && !isset($_GET['p']))) echo 'active'; ?>" onclick="showhideTestimonial('<?php echo $x; ?>', '<?php echo $totalPageCount; ?>')"><?php echo $x; ?></a>
    <?php } ?>
</div>
<?php } ?>
  