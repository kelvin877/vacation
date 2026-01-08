<h1>Export Tour CSV</h1>
<form method="post" action="submission/downloadTourCSV.php">
    Select Currency: <select name="currency">
        <?php foreach($monetaryCollection as $mkey=>$mvalue) { ?>
        <option value="<?=$mkey?>"><?=$mvalue['CurrencyCode']?></option>
        <?php } ?>
    </select>
    <p /><input type="submit" value="Download Tour CSV ">
</form>