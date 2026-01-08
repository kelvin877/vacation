<div class="bodyWrapper">
	<div class="homepageBanner center" style="background:url(<?=PAGE_IMAGE_URL.$pageName?>.jpg?v=1) no-repeat center; background-size:cover;">
        <div id="bannerTitle">
          	<div class="rbold">ABOUT US</div>
        </div>
    </div>
    <section>
        <div class="contentWrapper about-us">
            <div class="row">
                <div class="col menu">
                    <ul>
                        <li <?php if(isset($_GET['about-anderson-vacations']) || count($_GET) <= 1) echo "id='selected'"?>><a href="./about-us?about-anderson-vacations">ABOUT ANDERSON VACATIONS</a></li>
                        <li <?php if(isset($_GET['current-staff'])) echo "id='selected'"?>><a href="./about-us?current-staff">CURRENT STAFF</a></li>
                        <li <?php if(isset($_GET['company-awards'])) echo "id='selected'"?>><a href="./about-us?company-awards">RETREATS & COMPANY AWARDS</a></li>
                        <li <?php if(isset($_GET['preferred-partners'])) echo "id='selected'"?>><a href="./about-us?preferred-partners">PREFERRED PARTNERS</a></li>
                        <li <?php if(isset($_GET['accrediations-membership'])) echo "id='selected'"?>><a href="./about-us?accrediations-membership">ACCREDIATIONS & MEMBERSHIP</a></li>

                    </ul>
                </div>
                <div class="col content">
                    <?php
                    if(isset($_GET['current-staff'])){
                        ?>
                        <div>
                            <div class="title rcbold txtNavyBlue"> <p>MEET THE STAFF</p> </div>
                            <p class="contentTxtSize txtNavyBlue">
                                We are known and respected in the Canadian market for our specialist knowledge on Canada, Australia, New Zealand and the Cook Islands as destinations; 
                                we rely on this as our point of difference and never undervalue this key ingredient in our success. Staff have regular opportunities to visit, explore, 
                                and experience destinations from coast to coast, and pass their experiences onto our customers so they can ensure they make the most of your holidays. 
                                We are pleased to present the Anderson Vacations Team:
                            </p>
                            <?php
                            include_once(INC_PATH."currentStaff.php");
                            ?>
                        </div>
                        <?php
                    }else if(isset($_GET['company-awards'])){
                        ?>
                        <div>
                            <div class="title rcbold txtNavyBlue"> <p>STAFF RETREATS & COMPANY AWARDS</p> </div>
                            <p class="contentTxtSize txtNavyBlue">
                                Staff Retreats & Company Awards
                                Anderson Vacations Staff Retreats have become a major part of the annual company calendar. 
                                They are an opportunity to give Anderson Team members specialist & expert knowledge for the destination they are visiting while at the same time providing 
                                a platform for team building, strategic company planning as well as forecasting and budgeting for the year to come. <br /><br />
                                In addition, every year the host destination is challenged to come up with their own version of “The Amazing Race” in which Anderson team members are drawn completely 
                                by random into teams and quite literally “race” around the Destination on the Saturday morning. It is an opportunity for the team to really get out and explore intimately 
                                the destination. Team members race for pride but also for company bragging rights which they will hold for the entire year.<br /><br />
                                The retreat also allows Anderson to recognize staff and agent partners at their annual company awards. Click on the years below to see where the Anderson Team has been 
                                and who were the award winners each year.
                            </p>
                            <?php
                            include_once(INC_PATH."companyAwards.php");
                            ?>
                        </div>
                        <?php
                    }else if(isset($_GET['preferred-partners'])){
                        ?>
                        <div>
                            <div class="title rcbold txtNavyBlue"><p>PREFERRED PARTNERS</p></div>
                            <p class="contentTxtSize txtNavyBlue">As destination experts we rely on strategic marketing & training partnerships. We partner with destination marketing organizations around the globe and within the destinations we offer. These include the following (click on the logo for more destination information):</p>
                            <div class="partner">
                                <div class="desc backgroundLightGray">
                                    Canada & Alaska Strategic Marketing & Training Partners:
                                </div>
                                <div class="partner-logo">
                                    <img src="../images/logos/partners/banff.png?>" />
                                    <img src="../images/logos/partners/explore-edmonton.png" />
                                    <img src="../images/logos/partners/manitoba.png" />
                                    <img src="../images/logos/partners/new-brunswick.png" />
                                    <img src="../images/logos/partners/newfoundland-labrador.png" />
                                    <img src="../images/logos/partners/nova-scotia.png" />
                                    <img src="../images/logos/partners/quebec-original.png" />
                                    <img src="../images/logos/partners/rocky-mountineer.png" />
                                    <img src="../images/logos/partners/toronto.png" />
                                    <img src="../images/logos/partners/calgary.png" />
                                    <img src="../images/logos/partners/saskatchewan.png" />
                                    <img src="../images/logos/partners/travel-alberta.png" />
                                    <img src="../images/logos/partners/viarail.png" />
                                    <img src="../images/logos/partners/anchorage.png" />
                                    <img src="../images/logos/partners/yukon.png" />
                                </div>
                                <div class="desc backgroundLightGray">
                                    Australia & New Zealand Marketing & Training Partners:
                                </div>
                                <div class="partner-logo">
                                    <img src="../images/logos/partners/aatkings.png" />
                                    <img src="../images/logos/partners/airnewzealand.png" />
                                    <img src="../images/logos/partners/apt.png" />
                                    <img src="../images/logos/partners/grandpacific.png" />
                                    <img src="../images/logos/partners/austalia.png" />
                                </div>
                                <div class="desc backgroundLightGray">
                                    South Pacific Islands Marketing & Training Partners:
                                </div>
                                <div class="partner-logo">
                                    <img src="../images/logos/partners/cookislands.png" />
                                    <img src="../images/logos/partners/fijiairways.png" />
                                    <img src="../images/logos/partners/fiji.png" />
                                </div>
                                <div class="desc backgroundLightGray">
                                    Sustainability Partners:
                                </div>
                                <div class="partner-logo">
                                    <br>
                                    <a href="../sustainability" title="Sustainability" style="vertical-align: top; display: inline-block; width: 120px; margin: 192px 0;">
                                        <img src="../images/logos/partners/trees-for-travel.png" style="margin: 0;" />
                                    </a>
                                    <img src="<?=IMAGE_URL?>ITDF.png" style="width: 256px; margin: 64px;">
                                </div>
                            </div>
                        </div>
                        <?php
                    }else if(isset($_GET['accrediations-membership'])){
                        ?>
                        <div>
                            <div class="title rcbold txtNavyBlue"><p>ACCREDIATIONS & MEMBERSHIP</p></div>
                            <p class="contentTxtSize txtNavyBlue">
                                The following partners have preferred agreements in place with Anderson Vacations, and are well versed in our product offering. Any of them would be more than pleased to make an enquiry on your behalf with us and carry it through to a personalized travel experience for you.
                            </p>
                            <div class="partner membership">
                                <div class="desc backgroundLightGray">
                                    Anderson Vacations Preferred North America Travel Agency Partners:
                                </div>
                                <?php
                                $partners = array(
                                    ["Carlson Wagonlit Travel", "agents_logo1.jpg", "CWT is a world leader in leisure travel services. They have exclusive offers through the CWT Vacation Club, opportunity to Earn RBC Rewards ® points, plus you can earn even when you redeem. Over 175 locations across Canada to walk into.", "0"],
                                    ["Expedia CruiseShipCenters", "agents_logo2.jpg", "Mission to “Make Dreams Come True”. Global leader in the marketing and sales of travel packages and cruise vacations. Over 180 independently owned franchise locations and 4000 Consultants across North America.", "0"],
                                    ["Maritime Travel", "agents_logo3.png", "One of Canada’s largest independently owned travel companies, Maritime Travel has more than 100 locations across Canada to work with. Receive personalized care from a dedicated travel councilor.", "0"],
                                    ["Canadian Automobile Association", "agents_logo4.png", "The Canadian Automobile Association is one of the largest consumer based organizations in Canada. They provide freedom and peace of mind to 6 million members through 9 clubs over 140 offices across Canada.", "1"],
                                    ["Western Association of Travel Agents", "agents_logo5.jpg", "The Western Association of Travel Agents is a cooperative group in the Western USA of independent travel agencies who work together to promote professionalism, integrity and superior supplier relationships.", "2"],
                                    ["Travel Leaders Network", "TLNETWORK_Supplier_stacked_4c.jpg", "Travel Leaders Network® is a leading leisure travel marketing organization serving a network of almost 5,100 travel agency locations throughout the U.S. and Canada.", "2"],
                                    ["Travelsavers", "agents_logo7.jpg", "TRAVELSAVERS' experienced travel advisors can help make your travel dreams come true - all at significant savings. With more than 3,000 travel advisors in 22 countries, TRAVELSAVERS knows travel inside and out!", "0"],
                                    ["Ensemble Travel Group", "Ensemble-logo.png", "Ensemble Travel Group creates authentic travel experiences with exclusive benefits that will inspire your passion for travel. They are based in Canada and the U.S.", "0"]
                                );

                                ?>
                                <div class="row">
                                <?php
                                foreach($partners as $pvalue){
                                ?>
                                    <div class="card col">
                                        <div <?php if($pvalue[3] == "1") echo "class='small'"; else if($pvalue[3] == "2") echo "class='medium'";?>>
                                            <img src="<?php echo '../images/logos/accrediations/'.$pvalue[1]; ?>" />
                                        </div>
                                        <p class="txtNavyBlue"><strong><?php echo $pvalue[0]; ?></strong></p>
                                        <p class="contentTxtSize contentTxtInfoColor"><?php echo $pvalue[2]; ?></p>
                                    </div>
                                <?php
                                }
                                ?>
                                </div>
                                <div class="desc backgroundLightGray">
                                    Anderson Vacations North American Tour Operator Partners and Associations:
                                </div>
                                <?php
                                $partners = array(
                                    ["Travel Alliance Partners", "agents_logo11.jpg", "Travel Alliance Partners, LLC is a member-owned organization of premier tour operators in the United States and Canada. Each is a regional expert with new and unique itineraries. Each Member operates under the highest standards for business ethics and product quality. Members purchase products in a profitable fashion, pass the savings on to the consumers and increase market share with key suppliers. Anderson Vacations is the destination expert for Canada, Australia, New Zealand and the South Pacific Islands for TAP.", "1"],
                                    ["National Tour Association", "agents_logo12.jpg", "NTA (National Tour Association) is the leading business-building association for professionals serving customers traveling to, from and within North America.", "1"],
                                    ["Select Traveller/ Bank Travel", "agents_logo13.jpg", "Americas organization for more than 5000 top tier decision makers for affluent groups including Bank Travel members.", "1"],
                                 );

                                ?>
                                <div class="row tour-operator">
                                <?php
                                foreach($partners as $pvalue){
                                ?>
                                    <div class="card col">
                                        <div <?php if($pvalue[3] == "1") echo "class='small'"; else if($pvalue[3] == "2") echo "class='medium'";?>>
                                            <img src="<?php echo '../images/logos/accrediations/'.$pvalue[1]; ?>" />
                                        </div>
                                        <p class="txtNavyBlue"><strong><?php echo $pvalue[0]; ?></strong></p>
                                        <p class="contentTxtSize contentTxtInfoColor"><?php echo $pvalue[2]; ?></p>
                                    </div>
                                <?php
                                }
                                ?>
                                </div>
                                <div class="desc backgroundLightGray">
                                    Anderson Vacations International Wholesale Partners By Country:
                                </div>
                                <div class="row country">
                                    <div class="col txtNavyBlue">
                                        <strong>
                                            Canada Traveller<br />
                                            Adventure World<br />
                                            House of Travel<br />
                                            Destination Headquarters<br />
                                            Destination International<br />
                                            Relaxaway Holidays<br />
                                            Adventure Destinations<br />
                                            Air New Zealand Holidays<br />
                                            Flight Centre<br />
                                            World Journeys<br />
                                            Qantas Vacations<br />
                                            Go Holidays<br />
                                            Venture Holidays<br />
                                            Momento Travel Services<br />
                                            Pinpoint Travel Group<br />
                                            Infinity Holidays<br />
                                            Seven Oceans<br />
                                        </strong>
                                    </div>
                                    <div class="col txtNavyBlue">
                                        <strong>
                                            1st Class Holidays<br />
                                            Wexas<br />
                                            Prestige Holidays<br />
                                            Canadian Sky<br />
                                            Complete North America<br />
                                            World Discovery Tours<br />
                                            Frontier Travel
                                        </strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                    }else{
                    ?>
                        <div>
                            <div class="title rcbold txtNavyBlue"><p>ABOUT ANDERSON VACATIONS</p></div>

                            <div class="sub-title">
                                <strong>Anderson Vacations</strong> has over 25 years' experience in the travel industry operating small group cultural and nature tours to North America, Oceania, and the South Pacific. 
                            </div>
                            <p class="contentTxtSize txtNavyBlue">
                                Anderson Vacations is a Canadian-based company founded on the principle that travel is more than just a vacation, 
                                it is a way to broaden your perspective as well as forming life-long memories. On our tours travellers can experience other cultures and a different way of life; 
                                thus, opening their eyes to the global community. Anderson Vacations' tours also allow our travellers to engage with the natural world. North America, 
                                Oceania, and the South Pacific are all locations renowned for their natural beauty and biodiversity. These experiences are the quintessential makings of 
                                the Anderson difference. <br /><br />
                                The reason we have such a long-lasting operation, as well as loyal customers, is that all our tours are held to a high standard as well as maintaining a high value to our clients. <br />
                                Since we design, develop, and manage our own tours no one is more familiar with the intricacies of our product than us. When you book with us you take advantage 
                                of this first-hand knowledge, and our extensive network of contacts; you're in good hands with Anderson Vacations. Our clients' experiences on tour are of the utmost importance 
                                to us as travel is what we love and we want to ensure our travellers do as well. Our team at Anderson Vacations all have the same passion and from it stems 
                                from a staggering number of years of travel experience among our office staff and Tour Leaders. This shines through in our tours and serves as a lynchpin in our successful operations. 
                                <br /><br />
                                As of 2016, Anderson Vacations has been incorporated into the Adventures Abroad Group, a cultural tour specialist founded in 1987, whose broad network of international travel contacts and suppliers can now be leveraged to benefit our valued clients. 
                            </p>
                            <div class="company">
                                <div class="desc backgroundLightGray">
                                    Companies in the Adventures Abroad Group:
                                </div>
                                <img src="<?php echo IMAGE_URL.'logos/aa.jpg'; ?>" />
                                <img src="<?php echo IMAGE_URL.'logos/myc.png'; ?>" />
                                <img src="<?php echo IMAGE_URL.'logos/bell.jpg'; ?>" />
                                <img src="<?php echo IMAGE_URL.'logos/ewt.jpg'; ?>" />
                                <img src="<?php echo IMAGE_URL.'logos/jibca.jpg'; ?>" />
                                <img src="<?php echo IMAGE_URL.'logos/privatecustomtours.jpg'; ?>" />
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </section>
</div>