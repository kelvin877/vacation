<!-- Title -->
<h1>POPULAR TRIPS FOR <?php 
    if(isset($_GET['region'])) echo strtoupper($searchQueries['region']);
    else if(isset($_GET['destination'])) echo strtoupper($searchQueries['destination']);
    else if(isset($_GET['province'])) echo strtoupper($searchQueries['province']);
    else if(isset($_GET['place'])) echo strtoupper($searchQueries['place']);
	else if(isset($_GET['keywordlocations'])) echo strtoupper($searchQueries['keywordlocations']);
?></h1>
<p>&nbsp;</p>
<a href="<?php if(isset($_GET['region'])) echo 'regions'; else if(isset($_GET['destination'])) echo 'destinations'; else if(isset($_GET['province'])) echo 'province'; else if(isset($_GET['place'])) echo 'places'; else if(isset($_GET['keywordlocations'])) echo 'keywordslocations';?>" class="button">← BACK</a>
<p>&nbsp;</p>

<section>
    <div class="contentWrapper popularTrip-wrapper">
        <form method="POST" id="popular-tour-form" action="<?php 
                if(isset($_GET['region'])) echo "popular-trip&region=".$_GET['region'];
                else if(isset($_GET['destination'])) echo "popular-trip&destination=".$_GET['destination'];
            ?>">
            <div class="row fullwidth">
                <!-- All Tours -->
                <div class="col thirdwidth">
                    <label for="alltours">All Tours</label>
                    <select id="alltours" name="form[alltours][]" multiple size="30">
                        <?php
                        foreach($allTours as $akey => $avalue){
                            ?>
                            <option value="<?php echo $akey;?>"><?php echo $avalue['TourName']; ?></option>
                            <?php
                        }
                        ?>
                    </select>
                </div>
                <!-- Move items -->
                <div class="col">
                    <input type="button" name="form[select]" value="SELECT  >" />
                </div>
                <!-- Tours added to popular Trip -->
                <div class="col thirdwidth">
                    <label for="populartours">Popular Tours
                        <span class="up">▲</span>
                        <span class="down">▼</span>
                    </label>
                    <select id="populartours" name="form[populartours][]" size="30">
                        <?php
                        foreach($popularTours as $avalue){
                            ?>
                            <option value="<?php echo $avalue['TourID'];?>"><?php echo $avalue['TourName']; ?></option>
                            <?php
                        }
                        ?>
                    </select>
                </div>
            </div>
            <div class="row center">
                <?php if(isset($_POST['form']) && $successfullySaved == false){
                        ?><h3 class="warning">FAIL TO SAVE POPULAR TRIPS</h3><?php
                    }else if(isset($_POST['form']) && $successfullySaved == true){
                        ?><h3 class="success">SUCCESSFULLY SAVED POPULAR TRIP</h3><?php
                    }
                ?>
                <input type="submit" value="SAVE" onclick="selectAllPopularTours();"/>
            </div>
        </form>
    </div>
</section>
