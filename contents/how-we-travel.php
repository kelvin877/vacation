<div class="bodyWrapper how-we-travel">
	<div class="homepageBanner center"  style="background:url(<?=PAGE_IMAGE_URL.$pageName?>.jpg) no-repeat center; background-size:cover;">
        <div id="bannerTitle">
          	<div class="rbold">HOW WE TRAVEL</div>
        </div>
    </div>
    <section class="how-we-travel">
        <div class="contentWrapper">
            <div>
                <div class="title center margin-bottom">
                    <div class="rcbold mcolor larger">ANDERSON TOUR STYLES</div>
                    <p class="contentTxtSize txtNavyBlue">Anderson Vacations has four categories of tours: Classic, Distinction, Independent, and Custom Groups. <br />
                        This allows us to offer tours that suit our clients' preferences, as well as offering a variety of destinations.
                    </p>
                </div>
                <div class="tourType row">
                    <?php
                        include(INC_PATH.'howWeTravelDetails.php');
                        $tourlogo = [
                            ['<span class="sprites logo classic"></span>', '<p class="title classic">CLASSIC TOURS</p>'],
                            ['<span class="sprites logo distinction"></span>', '<p class="title distinction">TOURS OF DISTINCTION</p>'],
                            ['<span class="sprites logo custom"></span>', '<p class="title custom">INDEPENDENT TRAVEL</p>'],
                            ['<span class="sprites logo bubble"></span>', '<p class="title bubble">CUSTOM GROUPS</p>']
                        ];
                        
                        $counter = 0;

                        foreach($tourtype as $key => $value){
                            ?>
                            <div class="col card center">
                                <!-- image here -->
                                <?php echo $tourlogo[$counter][0]; ?>
                                <?php echo $tourlogo[$counter][1]; ?> 
                                <div class="list left">
                                <?php 
                                    if ($key == "CLASSIC TOURS") {
                                        echo "<p class='left contentTxtSize contentTxtInfoColor'><strong>Types of Trips:</strong> Escorted Tours to 'Must See' attractions</p><p class='contentTxtSize contentTxtInfoColor'>Travellers have enjoyed our escorted Classic Tours for over 20 years. These tours feature inclusive itineraries to popular destinations including the 'must see' sites and attractions.</p><br />";
                                    }
                                    else if ($key == "DISTINCTION TOURS") {
                                        echo "<p class='left contentTxtSize contentTxtInfoColor'><strong>Types of Trips:</strong> Escorted Tours with 'off the beaten path' experiences</p><p class='contentTxtSize contentTxtInfoColor'>These tours are defined by their incomparably unique itineraries, featuring 'off the beaten path’ destinations and immersive experiences. An intimate group size allows us to dive deep into each destination's local culture and traditions.</p><br />";
                                    }
                                    else if ($key == "INDEPENDENT TRAVEL") {
                                        echo "<p class='left contentTxtSize contentTxtInfoColor'><strong>Types of Trips:</strong> Independent Travel (FIT), Self Drive, and Rail Travel</p><p class='left contentTxtSize contentTxtInfoColor'>These travel experiences are fully customizable to better fit your needs. Every itinerary is created based on your comfort level, accommodation choices, and personal interests. Whether you are looking for a rail adventure, self drive holiday, unique experiences, or a short city stay our team will work with you on combining accommodation, transportation, and activities based on your preferences to create the perfect itinerary for you.</p><br />";
                                    }
                                    else if ($key == 'CUSTOM GROUPS') {
                                        // echo "<p class='left contentTxtSize contentTxtInfoColor'><strong>Types of Bubble Tours:</strong> Independent Travel (FIT), Self-Drive Small Custom Groups limited to 12 persons</p><br />"; 
                                        echo "<p class='left contentTxtSize contentTxtInfoColor'><strong>Types of Trips:</strong> Private Custom Group Tours</p><p class='contentTxtSize contentTxtInfoColor'>These travel experiences are available for private groups ranging in size starting at 8 passengers and is fully customizable for whatever you are looking to do. Travel programs to all parts of Canada including Yukon, Western & Central Canada and the Maritimes Fall, winter and spring travel ideas.</p><br />"; 
                                    }
                                ?>
                                
                                <?php
                                for($idx = 0; $idx < count($value); $idx++){
                                    ?>
                                    <div class="contentTxtSize contentTxtInfoColor">
                                        <span class="sprites bullet-checked left"></span>
                                        <?php echo $value[$idx]; ?>
                                    </div>
                                    <?php
                                }
                                ?>
                                </div>
                                <!-- <div class="small left" <?php if($key=='BUBBLE TOURS') { ?>style="min-height:39px"<?php } ?>> -->
                                <div class="small left">
                                    <!-- <?php $star = ($key == 'BUBBLE TOURSs')? '' : '*';?> -->
                                    <?php $star = '*'; ?>
                                    <!-- <?php if($key!='BUBBLE TOURS') { echo $star.$tourTypeDescription[$counter]; } ?> -->
                                </div>
                                <div<?=$key != 'CLASSIC TOURS' && $key != 'DISTINCTION TOURS' ? ' style="visibility: hidden;"' : ''?>>NOTE: In remote areas with limited services, we provide the best available accommodation and transportation.</div>
                                <div>
                                    <br />
                                    <?php $tripStyleExplode	=	explode(' ',$key); $tripStyle	=	ucfirst(strtolower($tripStyleExplode[0]));
										if(substr($key, -1) != 'S') { $key.='S'; }
										$fullTypeName	=	$key;
										if ($fullTypeName=="DISTINCTION TOURS") {
											$fullTypeName="TOURS OF DISTINCTION";
										}
									?>
									<?php if($tripStyle == 'Classic' || $tripStyle == 'Distinction') { ?>
                                    	<a href="<?=LINK_SEARCH.'?tripStyle='.$tripStyle?>" class=" buttonArrow button standardButton btnBackgroundColor txtWhite">VIEW ALL <?=$fullTypeName?></a>
									<?php } else if ($tripStyle == 'Independent') { ?>
										<!-- <a href="<?=LINK_SEARCH.'?tripStyle='.$tripStyle.'+escorted'?>" class=" buttonArrow button standardButton btnBackgroundColor txtWhite buttonEBubble">VIEW ALL<br />ESCORTED BUBBLE TRIPS</a>
										<br /><br />
										<a href="<?=LINK_SEARCH.'?tripStyle='.$tripStyle.'+custom'?>" class=" buttonArrow button standardButton btnBackgroundColor txtWhite">VIEW ALL<br />SELF-DRIVE / INDEPENDENT<br />BUBBLE TRIPS</a> -->
                                        <a href="<?=LINK_SEARCH.'?tripStyle='.$tripStyle . ($tripStyle == 'Custom' ? '+Groups' : '') ?>" class=" buttonArrow button standardButton btnBackgroundColor txtWhite">VIEW ALL SAMPLE ITINERARIES</a>
									<?php } else { ?>
                                        <a href="<?=LINK_CUSTOM_GROUPS?>" class="buttonArrow button standardButton btnBackgroundColor txtWhite">LEARN MORE</a>
                                    <?php } ?>
                                </div>
                            </div>
                            <?php
                            $counter++;
                        }
                    ?>
                </div>
                <p class="center small note txtNavyBlue">* Regardless of Category all our tours are run with some similarities to ensure our clients' comfort and enjoyment, below is some further details of Anderson Vacation product.</p>
            </div>
            <div class="details-wrapper">
            <?php
                $details = [
                    ["Small Group", 
                        "Our professionally-guided tours include shared accommodation in three- and four-star hotel properties. 
                        Two meals per day-breakfast and dinner-are provided on all tours; some tours include some lunches. 
                        All transportation while on tour is included, plus sightseeing/entrance fees as specified in our day-by-day itineraries. 
                        Porter service, where available, is also included. Arrival/departure transfers are included for all Land & Air clients, 
                        including early arrivals / late departures if extra hotel nights are booked through us. All gratuities for hotel staff, 
                        meals, coach captains, and local guides are included.",
                        "<span class='sprites smallgroup'></span>"
                    ],
                    ["Itineraries", 
                        'All itineraries are created with the utmost care to ensure that our clients get the most out of their tour, without exception each itinerary undergoes careful scrutiny during  
                        crafting, thereby ensuring maximum detail, accuracy, and appropriate pacing for every trip. With small group travel, especially with tours of distinction, we are able to  
                        easily venture "off the beaten path" or visit interesting places while getting around by special means; activities that will only enrich your travel experience. Pacing is  
                        also very important. Our trips are VERY busy with lots of moving around, with walking tours of  
                        towns and cities, some long days, and possibly remote locations; our travellers choose us because they prefer tours that are NOT slowed down specifically for people  
                        with serious mobility issues. If you are uncertain about your suitability for any of our tours, please contact us.',
                        "<span class='sprites itineraries'></span>"
                    ],
                    ["Inclusions", 
                        "Our groups comprise 18 to 24 participants depending on the category of tour plus your Anderson Vacations Tour Leader. With Anderson Vacations you can do more and see more at an easier pace, enjoy the peace, and quiet of that special place you've always dreamed of, and actually hear the local guide!",
                        "<span class='sprites inclusions'></span>"
                    ],
                    // ["Our Travellers",
                    //     "Our clients are a particular brand of unique individuals: interesting, curious, active, and often very well-travelled singles, couples or friends. Our English-speaking tours  
                    //     attract travellers mostly from Canada and the USA, but we're delighted when travellers join us from the UK, Australia, or New Zealand (among others). Though some of  
                    //     our advertising includes references to 'tours for seniors,' this does not mean that our itineraries are in any way slowed down (see above entry under 'Itineraries').
                    //     Our tours are open to adults of all ages, and the large number of 'mature' travellers (45+) who join us are attracted by our busy programs and ability to move around a lot,  
                    //     efficiently and agilely, in a small group of adventurers who like to be 'on the go'",
                    //     "<span class='sprites ourtravellers'></span>"
                    // ],
                    ["Singles, Couples, and Friends", 
                        "If you're travelling alone our twin share program saves you money as long as you don't mind sharing a room. If you would prefer having a single room while on our tours  
                        you also have the option to pay a single supplement. For travelling friend groups we request a twin room, or even triple share accommodations which are subject to  
                        availability. If you have something slightly or drastically different in mind, let us know what you're thinking-we can then customize trips for your club, group, company,  
                        extended family, or class reunion.",
                        "<span class='sprites singlescouplesandfriends'></span>"
                    ],
                    ["Accommodation", 
                        "Our accommodation is chosen to reflect our clients' desire for clean, well-located, three and four-star properties with private bath facilities. Though all our
                        hotels, inns, and lodges are carefully chosen our tours are not about accommodation, as are most beach holidays. Hotels are for laying down your weary head;  
                        they shouldn't be the main focus on tour.",
                        "<span class='sprites accommodation'></span>"
                    ],
                ];

                if(!isset($_GET['admin'])){?>
                    <div class="row fullwidth">
                        <div class="floatleft halfwidth">
                            <div class="details">
                                <div class="mcolor title"><span><?php echo $details[0][2]; ?></span><?php echo $details[0][0]; ?></div>
                                <p class="contentTxtSize txtNavyBlue"><?php echo $details[0][1];?></p>
                            </div> 
                            <div class="details">
                                <div class="mcolor title"><span><?php echo $details[1][2]; ?></span><?php echo $details[1][0]; ?></div>
                                <p class="contentTxtSize txtNavyBlue"><?php echo $details[1][1];?></p>
                            </div>
                        </div>
                        <div class="floatleft halfwidth">
                            <div class="details">
                                <div class="mcolor title"><span><?php echo $details[2][2]; ?></span><?php echo $details[2][0]; ?></div>
                                <p class="contentTxtSize txtNavyBlue"><?php echo $details[2][1];?></p>
                            </div>
                            <div class="details">
                                <div class="mcolor title"><span><?php echo $details[3][2]; ?></span><?php echo $details[3][0]; ?></div>
                                <p class="contentTxtSize txtNavyBlue"><?php echo $details[3][1];?></p>
                            </div>
                            <div class="details">
                                <div class="mcolor title"><span><?php echo $details[4][2]; ?></span><?php echo $details[4][0]; ?></div>
                                <p class="contentTxtSize txtNavyBlue"><?php echo $details[4][1];?></p>
                            </div>
                        </div>
                    </div>
                <?php }else{
                    for($idx=0; $idx < count($details); $idx++){
                        ?>
                        <div class="details">
                            <div class="mcolor title"><span><?php echo $details[$idx][2]; ?></span><?php echo $details[$idx][0]; ?></div>
                            <p class="contentTxtSize txtNavyBlue"><?php echo $details[$idx][1];?></p>
                        </div>
                        <?php
                    }
                } ?>
            </div>
        </div>
    </section>
</div>