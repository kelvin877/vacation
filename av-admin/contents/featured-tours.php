<h1>
<?php
if ($edit) echo 'EDIT ';
?>
FEATURED TOURS
</h1>
<p>&nbsp;</p>

<?php
if ($edit) {
?>
<a href="featured-tours" class="button">&larr; &nbsp;BACK</a>
<p>&nbsp;</p>

<section>
    <div class="contentWrapper popularTrip-wrapper">
        <form method="POST" id="featured-tours-form" action="featured-tours&edit">
            <div class="row fullwidth">
                <!-- All Tours -->
                <div class="col thirdwidth">
                    <label for="allTours">All Tours</label>
                    <select id="allTours" name="form[allTours][]" multiple size="30">
                    <?php
                    foreach ($allTours as $key => $value) {
                    ?>
                        <option value="<?php echo $key; ?>"><?php echo $key . " - " . trim(substr($value['TourName'], 0, 50)); echo strlen($value['TourName']) > 50 ? "..." : ""; ?></option>
                    <?php
                    }
                    ?>
                    </select>
                </div>
                <!-- Move items -->
                <div class="col">
                    <input type="button" name="form[select]" value="SELECT >">
                </div>
                <!-- Tours added to Featured Tours -->
                <div class="col thirdwidth">
                    <label for="featuredTours">
                        Featured Tours
                        <span class="up">▲</span>
                        <span class="down">▼</span>
                    </label>
                    <select id="featuredTours" name="form[featuredTours][]" size="30">
                    <?php
                    foreach ($featuredTours as $key => $value) {
                    ?>
                        <option value="<?php echo $key; ?>"><?php echo $key . " - " . trim(substr($value['TourName'], 0, 50)); echo strlen($value['TourName']) > 50 ? "..." : ""; ?></option>
                    <?php
                    }
                    ?>
                    </select>
                </div>
            </div>
            <div class="row center">
            <?php
            if (isset($_POST['form']) && $saved === false) {
            ?>
                <h3 class="warning">FEATURED TOURS HAVE BEEN REMOVED</h3>
            <?php
            }
            else if (isset($_POST['form']) && $saved === true) {
            ?>
                <h3 class="success">SUCCESSFULLY UPDATED FEATURED TOURS</h3>
            <?php
            }
            ?>
                <input type="submit" value="SAVE" onclick="selectAllFeaturedTours();">
            </div>
        </form>
    </div>
</section>
<?php
}
else {
    if (is_allowed('EditFeaturedTours')) {
    ?>
    <a href="featured-tours&edit" class="button">Edit Featured Tours</a>
    <?php
    }
    ?>
<div class="clearfloat"></div><br>
<br>
<div class="table tableDetails">
    <div class="row">
        <div class="cell">Tour Code</div>
        <div class="cell">Tour Friendly URL</div>
        <div class="cell">Tour Name</div>
        <div class="cell">Display Order</div>
    </div>
    <?php
    foreach ($featuredTours as $key => $value) {
    ?>
    <div class="row">
        <div class="cell"><?php echo $key; ?></div>
        <div class="cell"><a href="<?php echo ORIGIN_WEBSITE_URL . 'trip/' . $value['TourFriendlyUrl'];?>" target="_blank"><?php echo $value['TourFriendlyUrl']; ?></a></div>
        <div class="cell"><?php echo $value['TourName']; ?></div>
        <div class="cell"><?php echo $value['TourOrder']; ?></div>
    </div>
    <?php
    }
    ?>
</div>
<?php
}
?><!-- 
<script type="text/javascript">
$(document).ready(function() {
    $('#allTours').selectize({
        highlight: true,
        maxItems: null
    });
});
</script> -->