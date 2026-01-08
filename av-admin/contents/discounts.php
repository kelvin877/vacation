<h1><?php
if($add) echo 'ADD ';
if($edit) echo 'EDIT ';
if($delete) echo 'DELETE ';
?>
<?php echo (isset($_GET['type']))? strtoupper($_GET['type']) : "REGION"; ?> DISCOUNTS </h1>

<p>&nbsp;</p>
<!-- Menu -->
<ul id="discount-menu">
    <li><a href="discounts?type=region">REGION</a></li>
    <li><a href="discounts?type=province">PROVINCE</a></li>
    <li><a href="discounts?type=destination">DESTINATION</a></li>
    <li><a href="discounts?type=tour">TOUR</a></li>
</ul>
<p>&nbsp;</p>

<!-- Search -->
<div class="floatleft">
    <form method="get" action="discounts?type=<?php echo (isset($_GET['type']))? strtoupper($_GET['type']) : "REGION"; ?>">
        <select name="searchType">
            <option value="name"><?php echo (isset($_GET['type']))? ($_GET['type'] == 'tour')? "Tour Code" : ucfirst($_GET['type']) . " Name" : "Region Name"; ?></option>
        </select>
        <input type="text" placeholder="Search Term" name="searchTerm" />
        <input type="submit" value="Search" />
    </form>
</div>

