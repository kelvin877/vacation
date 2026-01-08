<div class="bodyWrapper why-anderson">
	<div class="homepageBanner center"  style="background:url(<?=PAGE_IMAGE_URL.$pageName?>.jpg) no-repeat center; background-size:cover;">
        <div id="bannerTitle">
          	<div class="rbold">WHY ANDERSON?</div>
        </div>
    </div>
    <section class="why-anderson">
        <div class="contentWrapper">
            <?php include_once(INC_PATH.'whyTakeAnderson.php'); ?>
        </div>
        <div class="content row">
            <div class="contentWrapper">
                <div class="col">
                    <div class="parent">
                        <span class="sprites yearsofexperience child"></span>
                    </div>
                    <div>
                        <p class="bigTxt txtNavyBlue">LET ANDERSON VACATIONS CREATE A <strong>CUSTOM TRIP</strong> FOR YOU</p>
                        <p class="smallTxt  contentTxtInfoColor">Our specialists <span class="rmedium">can take away the stress and create a custom trip tailored</span> to your exact interests and budgets.</p>
                        <p class="rmedium bigTxt txtNavyBlue">Contact Us for Custom Trip Request: <span class="rbold">1 866.814.7378</span></p>
                    </div>
                </div>
                <div class="col">
                    <?php 
                        $whyanderson = array(
                            "PRIVATE & CUSTOMIZABLE" => array(
                                "You can see what you want, when you want, how you want.",
                                "A trip that's perfectly timed and well organized."
                            ),
                            "UNIQUE EXPERIENCE" => array(
                                "Experiences that help you take in the region in a different way.",
                                "Can combine your trip with our group tours.",
                                "Advice to help you get the most out of your trip."
                            ),
                            "FREEDOM TO EXPLORE" => array(
                                "Time to enjoy and take in each place.",
                                "Add days in places you want to explore",
                                "Take only the tours you want to do."
                            )
                        );

                        $logo = array(
                            "<span class='col sprites privateandcustomizable'></span>",
                            "<span class='col sprites uniqueexperience'></span>",
                            "<span class='col sprites freedomtoexplore'></span>"
                        );
                        $counter = 0;
                        foreach($whyanderson as $key => $value){
                            ?>
                            <div class="each-list">
                                <p class="rbold row">
                                    <?php echo $logo[$counter]; ?>
                                    <span class="col title txtNavyBlue"><?php echo $key; ?></span>
                                </p>
                            <?php
                                for($idx = 0; $idx < count($value); $idx++){
                                    ?>
                                    <p class="contentTxtSize contentTxtInfoColor"><span class="sprites bullet-checked"></span> <?php echo $value[$idx]; ?></p>
                                    <?php 
                                }
                            ?>
                            </div>
                            <?php
                            $counter++;
                        }
                    ?>
                </div>
            </div>
        </div>
        <div class="contentWrapper security">
            <?php include_once(INC_PATH.'securityMembers.php'); ?>
        </div>
    </section>
</div>