<script>
    $(document).ready(function(){
        $('#searchType').on('change', function(){
            $('#searchTerm').remove();
            $('#searchDateStart').remove();
            $('#searchDateEnd').remove();
            if ($(this).val() == 'Online') {
                $('#searchType').after(' <select name="searchTerm" id="searchTerm"><option value="Y">Yes</option><option value="N">No</option></select>');
            }
            else if ($(this).val() == 'timestamp') {
                $('#searchType').after(' <input type="date" name="searchTerm[Start]" id="searchDateStart"> <input type="date" name="searchTerm[End]" id="searchDateEnd">');
            }
            else {
                $('#searchType').after(' <input type="text" placeholder="Search Term" name="searchTerm" id="searchTerm">');
            }
        });
    });
</script>
<h1>TAWK</h1>
<p>&nbsp;</p>
<?php if ($deleteSuccess) { ?> 
<div class="error txtRed">The subscriber has been deleted successfully.</div>
<p>&nbsp;</p>
<?php } ?>
<div class="floatleft">
    <form method="GET" action="tawk" id="searchForm" style="display: inline-block;">
        <select id="searchType" name="searchType">
            <option value="FirstName"<?=!empty($_GET['searchType']) && $_GET['searchType'] == 'FirstName' ? ' selected' : ''?>>First Name</option>
            <option value="LastName"<?=!empty($_GET['searchType']) && $_GET['searchType'] == 'LastName' ? ' selected' : ''?>>Last Name</option>
            <option value="Email"<?=!empty($_GET['searchType']) && $_GET['searchType'] == 'Email' ? ' selected' : ''?>>Email</option>
            <option value="Phone"<?=!empty($_GET['searchType']) && $_GET['searchType'] == 'Phone' ? ' selected' : ''?>>Phone</option>
            <option value="Online"<?=!empty($_GET['searchType']) && $_GET['searchType'] == 'Online' ? ' selected' : ''?>>Online</option>
            <option value="timestamp"<?=!empty($_GET['searchType']) && $_GET['searchType'] == 'Timestamp' ? ' selected' : ''?>>Timestamp</option>
        </select>
        <?php if ((!empty($_GET['searchType']) && ($_GET['searchType'] == 'FirstName' || $_GET['searchType'] == 'LastName' || $_GET['searchType'] == 'Email' || $_GET['searchType'] == 'Phone')) || empty($_GET['searchType'])) { ?>
        <input type="text" placeholder="Search Term" id="searchTerm" name="searchTerm"<?=!empty($_GET['searchTerm']) ? ' value="' . $_GET['searchTerm'] . '"' : ''?>>
        <?php } else if (!empty($_GET['searchType']) && $_GET['searchType'] == 'Online') { ?>
        <select id="searchTerm" name="searchTerm">
            <option value="Y">Yes</option>
            <option value="N">No</option>
        </select>
        <?php } else if (!empty($_GET['searchType']) && $_GET['searchType'] == 'timestamp') { ?>
        <input type="date" name="searchTerm[Start]" id="searchDateStart"<?=!empty($_GET['searchTerm']['Start']) ? ' value="' . $_GET['searchTerm']['Start'] . '"' : ''?>>
        <input type="date" name="searchTerm[End]" id="searchDateEnd"<?=!empty($_GET['searchTerm']['End']) ? ' value="' . $_GET['searchTerm']['End'] . '"' : ''?>>
        <?php } ?>
        <input type="submit" value="Search">
    </form>
</div>
<div class="clearfloat"></div><br><br>
<div class="table tableDetails">
    <div class="row">
        <div class="cell">First Name</div>
        <div class="cell">Last Name</div>
        <div class="cell">Email</div>
        <div class="cell">Phone</div>
        <div class="cell small center">Online</div>
        <div class="cell">GCLID</div>
        <div class="cell">GACID</div>
        <div class="cell">Timestamp</div>
        <div class="cell"></div>
    </div>
    <?php foreach ($tawk as $t) { ?>
    <div class="row">
        <div class="cell"><?=$t['FirstName']?></div>
        <div class="cell"><?=$t['LastName']?></div>
        <div class="cell"><?=$t['Email']?></div>
        <div class="cell"><?=$t['Phone']?></div>
        <div class="cell center"><?=$t['Online'] == 'Y' ? 'Yes' : 'No'?></div>
        <div class="cell"><?=$t['GCLID']?></div>
        <div class="cell"><?=$t['GACID']?></div>
        <div class="cell"><?=date('d M Y H:i:s', strtotime($t['timestamp']))?></div>
        <?php if (is_allowed('DeleteTawk')) { ?>
        <div class="cell">
            <a href="tawk?delete=<?=$t['TawkID']?>" target="_self" onclick="return confirm('Are you sure you want to delete this Tawk data?');">DELETE</a>
        </div>
        <?php } ?>
    </div>
    <?php } ?>
</div>