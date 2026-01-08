<h1>Export Tour CSV</h1>
<br>
<form method="post" action="submission/downloadTourCSV.php">
    <label style="width: 125px; display: inline-block;">Select Currency:</label> 
    <select name="currency">
        <?php foreach($monetaryCollection as $mkey=>$mvalue) { ?>
        <option value="<?=$mkey?>"><?=$mvalue['CurrencyCode']?></option>
        <?php } ?>
    </select>
    <br><br>
    <label style="width: 125px; display: inline-block;">Select Tour Type:</label> 
    <select name="tourType">
        <option value>All</option>
        <?php foreach ($tourTypes as $tourTypeID => $type) { ?>
        <option value="<?=$tourTypeID?>"><?=$type['TourTypeName']?></option>
        <?php } ?>
    </select>
    <br><br>
    <input type="submit" value="Download Tour CSV ">
</form>