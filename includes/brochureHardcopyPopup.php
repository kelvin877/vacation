<div id="brochureshardcopy-popup" class="modal">
    <div class="title">
        <h1>BROCHURE REQUEST</h1>
    </div>
    <div class="content">
        <span class="sprites prev" id="page-1"></span>
        <fieldset class="request-wrapper page-1">
            <div class="input-packages">
                <div class="row">
                    <div class="col">Title: </div>
                    <div class="col">
                        <div class="selected">
                            <select name="title">
                                <option value="MR">MR</option>
                                <option value="DR">DR</option>
                                <option value="MRS">MRS</option>
                                <option value="MISS">MISS</option>
                                <option value="MS">MS</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col">First Name: </div>
                    <div class="col"><input type="text" name="fname" class="mandatory"/></div>
                </div>
                <div class="row">
                    <div class="col">Last Name: </div>
                    <div class="col"><input type="text" name="lname" class="mandatory"/></div>
                </div>
                <div class="row">
                    <div class="col">E-mail Address: </div>
                    <div class="col"><input type="text" name="email" class="mandatory"/></div>
                </div>
                <div class="row">
                    <div class="col">Phone Number: </div>
                    <div class="col"><input type="number" name="phone" class="mandatory"/></div>
                </div>
               
            </div>
            <div class='submitted'>
                <a class="button buttonArrow backgroundNavyBlue txtWhite rmedium" id="page-1">
                    <input type="button" class="nextbtn" value="NEXT" />
                </a>
            </div>
        </fieldset>
        <fieldset class="hidden request-wrapper page-2">
            <div class="input-packages">
                <div class="row">
                    <div class="col">Street Address: </div>
                    <div class="col">
                        <input type="text" name="address" class="mandatory"/>
                    </div>
                </div>
                <div class="row">
                    <div class="col">City: </div>
                    <div class="col">
                        <input type="text" name="city" class="mandatory"/>
                    </div>
                </div>
                <div class="row">
                    <div class="col">State/Province: </div>
                    <div class="col">
                        <input type="text" name="province" class="mandatory" />
                    </div>
                </div>
                <div class="row">
                    <div class="col">Zip Code: </div>
                    <div class="col zipcode"><input type="text" name="zipcode" class="mandatory"/></div>
                </div>
                <div class="row">
                    <div class="col"><div style="width: 300px; height: 20px;"></div></div>
                    <div class="col txtLeft">
                        <input type="checkbox" name="specialoffer" value="yes" id="specialoffer"/>
                        <label for="specialoffer">Keep me up to date on specials offers</label>
                    </div>
                </div>
            </div>
            <div class='submitted'>
                <a class="button buttonArrow backgroundNavyBlue txtWhite rmedium" id="page-2">
                    <input type="button" class="nextbtn" value="NEXT" />
                </a>
            </div>
        </fieldset>
        <fieldset class="hidden request-wrapper page-3">
            <div class="input-packages">
                <div class="row">
                    <div class="col">Additional Comments</div>
                    <div class="col"><textarea name="additionalcomments"></textarea></div>
                </div>
                <div class="row">
                    <div class="col"><div style="width: 300px; height: 20px;"></div></div>
                    <div class="col txtLeft">
                        <input type="checkbox" name="brochure-travelagent" value="yes" id="brochure-travelagent"/>
                        <label for="brochure-travelagent">Are you a travel agent?</label>
                    </div>
                </div>
                <div class="hidden travelagent-wrapper">
                    <div class="row">
                        <h3>Travel Agencies Only</h3>
                    </div>
                    <div class="row">
                        <div class="col">IATA#: </div>
                        <div class="col"><input type="text" name="iata" /></div>
                    </div>
                    <div class="row">
                        <div class="col">Agency Name: </div>
                        <div class="col"><input type="text" name="agencyname" /></div>
                    </div>
                    <div class="row">
                        <div class="col">Consortia: </div>
                        <div class="col"><input type="text" name="consortia" /></div>
                    </div>
                </div>
            </div>
            <div class='submitted'>
                <a class="button buttonArrow backgroundNavyBlue txtWhite rmedium" id="page-3">
                    <input type="button" class="nextbtn" value="NEXT" />
                </a>
            </div>
        </fieldset>
        <fieldset class="hidden brochure-wrapper page-4">
            <h1>CHOOSE BROCHURE</h1>
            <!-- Brochure here -->
            <div class="row brochure">
                <?php
                    // $brochure = array(
                    //     array("Canada & Alaska <br />Destination Planner", "2019-2021", "canada.jpg", "https://view.joomag.com/canada-usa-destination-planner-2018-19-canada-destination-planner/0952753001542137740"),
                    //     array("Downunder <br />Destination Planner", "2019-2021", "australia.jpg", "https://view.joomag.com/australia-new-zealand-and-the-south-pacific-islands-2019-2021-destination-planner-2019-2020/0194849001560188074"),
                    //     array("Grand Pacific Tours", "2019-2020", "newzealandand.jpg", "https://view.joomag.com/grand-pacific-tours-travel-brochure-grand-pacific-tours-2020-2021/0971300001590427821?short&"),
                    //     array("AAT Kings", "2019-2020", "aus_new.jpg", "https://view.joomag.com/aat-kings-escorted-2019-2020/M0599946001541627528")
                    // );
                    
                    $brochure = array(
                        array("Canada & Alaska <br />Destination Planner", "2020-2021", "canada.jpg", "https://view.joomag.com/canada-usa-destination-planner-canada-usa-destination-planner-20-21/0226635001571266844"),
                        array("Downunder <br />Destination Planner", "2019-2021", "australia.jpg", "https://view.joomag.com/australia-new-zealand-and-the-south-pacific-islands-2019-2021-destination-planner-2019-2020/0194849001560188074"),
                        array("Grand Pacific Tours", "2020-2021", "newzealandand.jpg", "https://view.joomag.com/grand-pacific-tours-travel-brochure-grand-pacific-tours-2020-2021/0971300001590427821?short"),
                        array("AAT Kings", "2020-2021", "aus_new.jpg", "https://view.joomag.com/aat-kings-escorted-2019-2020/M0599946001541627528")
                    );

                    $idx = 0;
                    foreach($brochure as $bvalue){
                        ?>
                        <div class="col">
                            <div class="brochure-img">
                                <img src="<?php echo "./images/brochure/".$bvalue[2]; ?>?v=1" alt="brochure" />
                            </div>
                            <div class="row select-brochure">
                                <div class="col">
                                    <input type="checkbox" id="brochure-<?php echo $idx; ?>" value="<?php echo $bvalue[0]; ?>"/>
                                    <label for="brochure-<?php echo $idx; ?>"></label>
                                </div>
                                <div class="col"><?php echo $bvalue[0] . '<br />' . $bvalue[1]; ?></div>
                            </div>
                            <div class="row">
                                <div class="col">Qty:</div>
                                <div class="col"><input type="number" placeholder="Type quantity" id="quantity" name="brochure-<?php echo $idx; ?>"/></div>
                            </div>
                        </div>
                        <?php
                        $idx++;
                    }
                ?>
            </div>
            <div class='submitted'>
                <a class="button buttonArrow backgroundNavyBlue txtWhite rmedium" id="page-4">
                    <input type="button" class="submitbtn" value="SUBMIT" />
                </a>
            </div>
        </fieldset>
        <fieldset class=" hidden submitted">
            <div><span class="sprites brochureIcons"></span></div>
            <h1 class="av_travel_agent_portal_brochure_request_confirmation">Confirm your request of our brochure</h1>
            <!-- <p>You'll be sent our brochure shortly</p> -->
        </fieldset>
        <span class="sprites next" id="page-1"></span>
    </div>
</div>
