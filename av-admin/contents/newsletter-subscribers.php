<h1>
    <?php
    if ($viewData)  echo "VIEWING SUBSCRIBER'S DATA";
    else            echo "NEWSLETTER SUBSCRIBERS";
    ?>
</h1>
<p>&nbsp;</p>
<?php if ($viewData) { ?> 
<a href="newsletter-subscribers" class="button">&larr; &nbsp;BACK</a>
<p>&nbsp;</p>
<div class="dataEntry">
    <div>
        <label>Name:</label>
        <?=!empty($subscriber['Title']) ? $subscriber['Title'] . ' ' : ''?><?=$subscriber['Name']?>
    </div>
    <div>
        <label>Email:</label>
        <?=$subscriber['Email']?>
    </div>
    <?php if (!empty($subscriber['PhoneNumber'])) { ?> 
    <div>
        <label>Phone Number:</label>
        <?=$subscriber['PhoneNumber']?>
    </div>
    <?php } ?>
    <div>
        <label>Country:</label>
        <?=$subscriber['Country']?>
    </div>
    <div>
        <label>Agent:</label>
        <?=$subscriber['IsAgent'] == 'Y' ? 'YES' : 'NO'?>
    </div>
    <div>
        <label>Subscribe Date:</label>
        <?=date("d M Y, g:i A", strtotime($subscriber['Timestamp']))?>
    </div>
    <?php if (!empty($subscriber['Consortia'])) { ?>
    <div>
        <label>Consortia:</label>
        <?=$subscriber['Consortia']?>
    </div>
    <?php } ?>
    <?php if (!empty($subscriber['Company'])) { ?>
    <div>
        <label>Company:</label>
        <?=$subscriber['Company']?>
    </div>
    <?php } ?>
    <?php if (!empty($subscriber['IATA'])) { ?>
    <div>
        <label>IATA:</label>
        <?=$subscriber['IATA']?>
    </div>
    <?php } ?>
    <?php if (!empty($subscriber['GCLID'])) { ?>
    <div>
        <label>GCLID:</label>
        <?=$subscriber['GCLID']?>
    </div>
    <?php } ?>
</div>
<?php if (is_allowed('DeleteNewsletterSubscribers')) { ?>
<p>&nbsp;</p>
<a href="#" target="_self" data-id="<?=$subscriber['SubscriberID']?>" data-name="<?=$subscriber['Name']?>" class="deleteSubscriber button">DELETE</a>
<?php } ?>
<?php } else if ($view) { ?>
<?php if ($deleteSuccess) { ?> 
<div class="error txtRed">The subscriber has been deleted successfully.</div>
<p>&nbsp;</p>
<?php } ?>
<div class="floatleft">
    <form method="get" action="newsletter-subscribers" id="searchForm" style="display: inline-block;">
        <select name="searchType" id="searchType">
            <option value="Name"<?=!empty($_GET['searchType']) && $_GET['searchType'] == 'Name' ? ' selected' : ''?>>Name</option>
            <option value="Email"<?=!empty($_GET['searchType']) && $_GET['searchType'] == 'Email' ? ' selected' : ''?>>Email</option>
            <option value="Country"<?=!empty($_GET['searchType']) && $_GET['searchType'] == 'Country' ? ' selected' : ''?>>Country</option>
            <option value="IsAgent"<?=!empty($_GET['searchType']) && $_GET['searchType'] == 'IsAgent' ? ' selected' : ''?>>Is Agent?</option>
            <option value="Timestamp"<?=!empty($_GET['searchType']) && $_GET['searchType'] == 'Timestamp' ? ' selected' : ''?>>Date Range</option>
        </select>
        <?php if ((!empty($_GET['searchType']) && ($_GET['searchType'] == 'Name' || $_GET['searchType'] == 'Email')) || empty($_GET['searchType'])) { ?> 
        <input type="text" placeholder="Search Term" name="searchTerm" id="searchTerm"<?=!empty($_GET['searchTerm']) ? ' value="' . $_GET['searchTerm'] . '"' : ''?>>
        <?php } else if (!empty($_GET['searchType']) && $_GET['searchType'] == 'Country') { ?> 
        <select name="searchTerm" id="searchTerm">
            <?php foreach ($countries as $country) { ?>
            <option value="<?=$country?>"<?=!empty($_GET['searchTerm']) && $_GET['searchTerm'] == $country ? ' selected' : ''?>><?=$country?></option>
            <?php } ?>
        </select>
        <?php } else if (!empty($_GET['searchType']) && $_GET['searchType'] == 'IsAgent') { ?>
        <select name="searchTerm" id="searchTerm">
            <option value="Y"<?=!empty($_GET['searchTerm']) && $_GET['searchTerm'] == 'Y' ? ' selected' : ''?>>Yes</option>
            <option value="N"<?=!empty($_GET['searchTerm']) && $_GET['searchTerm'] == 'N' ? ' selected' : ''?>>No</option>
        </select>
        <?php } else { ?>
        <input type="date" name="searchTerm[Start]" id="searchDateStart"<?=!empty($_GET['searchTerm']['Start']) ? ' value="' . $_GET['searchTerm']['Start'] . '"' : ''?>>
        <input type="date" name="searchTerm[End]" id="searchDateEnd"<?=!empty($_GET['searchTerm']['End']) ? ' value="' . $_GET['searchTerm']['End'] . '"' : ''?>>
        <?php } ?>
        <input type="submit" value="Search">
    </form>
    <form method="post" action="submission/downloadNewsletterSubscribersCSV.php" style="display: inline-block;">
        <?php if (!empty($_GET['searchType']) && !empty($_GET['searchTerm'])) { ?> 
        <input type="hidden" name="searchType" value="<?=$_GET['searchType']?>">
        <?php if (is_array($_GET['searchTerm'])) { ?> 
        <input type="hidden" name="searchTerm[Start]" value="<?=$_GET['searchTerm']['Start']?>">
        <input type="hidden" name="searchTerm[End]" value="<?=$_GET['searchTerm']['End']?>">
        <?php } else { ?>
        <input type="hidden" name="searchTerm" value="<?=$_GET['searchTerm']?>">
        <?php } ?>
        <?php } ?>
        <input type="submit" value="Download CSV<?=!empty($_GET['searchType']) && !empty($_GET['searchTerm']) ? " Based on Search Results" : ""?>">
    </form>
</div>
<div class="floatright">
    <form method="get" action="newsletter-subscribers">
        Subscribers Per Page:
        <select name="perPage" id="perPage">
            <option value="15"<?=!empty($_GET['perPage']) && $_GET['perPage'] == '15' ? ' selected' : ''?>>15</option>
            <option value="30"<?=!empty($_GET['perPage']) && $_GET['perPage'] == '30' ? ' selected' : ''?>>30</option>
            <option value="45"<?=!empty($_GET['perPage']) && $_GET['perPage'] == '45' ? ' selected' : ''?>>45</option>
        </select>
    </form>
</div>
<div class="clearfloat"></div><br />
<strong>
    <?php if (!empty($searchArray['searchType']) && !empty($searchArray['searchTerm'])) { 
        if ($subscriberCount > 0) { ?>
    There <?=$subscriberCount > 1 ? 'are' : 'is'?> <?=$subscriberCount?> subscriber<?=$subscriberCount > 1 ? 's' : ''?> found.
        <?php } else { ?> 
    No subscribers are found.    
        <?php } ?>
    <?php } else { ?> 
    There is a total of <?=$subscriberCount?> subscribers.
    <?php } ?>
</strong>
<div class="clearfloat"></div><br />
<div class="table tableDetails">
    <div class="row">
        <div class="cell small"></div>
        <div class="cell thirdwidth">Name</div>
        <div class="cell thirdwidth">Email</div>
        <div class="cell center">Country</div>
        <div class="cell center">Subscribe Date</div>
        <div class="cell small">Agent?</div>
        <?php if (is_allowed('DeleteNewsletterSubscribers')) { ?><div class="cell small"></div><?php } ?>
    </div>
    <?php foreach ($subscribers as $subscriber) { ?> 
    <div class="row">
        <div class="cell small">
            <a href="newsletter-subscribers?viewData=<?=$subscriber['SubscriberID']?>" target="_self">VIEW DATA</a>
        </div>
        <div class="cell thirdwidth"><?=$subscriber['Name']?></div>
        <div class="cell thirdwidth"><?=$subscriber['Email']?></div>
        <div class="cell center"><?=$subscriber['Country']?></div>
        <div class="cell center"><?=date("d M Y, g:i A", strtotime($subscriber['Timestamp']))?></div>
        <div class="<?=$subscriber['IsAgent'] == 'Y' ? 'backgroundLightGreen ' : 'backgroundLightRed '?>cell small"></div>
        <?php if (is_allowed('DeleteNewsletterSubscribers')) { ?>
        <div class="cell small">
            <a href="#" target="_self" data-id="<?=$subscriber['SubscriberID']?>" data-name="<?=$subscriber['Name']?>" class="deleteSubscriber">DELETE</a>
        </div>
        <?php } ?>
    </div>
    <?php } ?>
</div>
<div class="pagination">
    <?php for ($x = 1; $x <= $numOfPages; $x++) { ?> 
    <a href="newsletter-subscribers<?='?' . implode('&', $queriesP)?>&p=<?=$x?>" class="pagination<?=$x?><?=(!empty($_GET['p']) && $_GET['p'] == $x) || (empty($_GET['p']) && $x == '1') ? ' active' : ''?>"><?=$x?></a>
    <?php } ?>
</div>
<?php } ?>
