<style>
    .contentWrapper > div {
        padding: 10px 0;
    }
</style>
<div class="bodyWrapper">
	<div class="homepageBanner center" style="background:url(<?=PAGE_IMAGE_URL.$pageName?>.jpg?v=3) no-repeat center; background-size:cover;">
        <div id="bannerTitle">
          	<!-- <div class="rbold">Black Friday Week</div> -->
        </div>
    </div>
    <section>
        <div class="contentWrapper">
            <div style="float: right;">
                    <img src="../images/cyber_week_image.jpg" style="height: 420px;">
            </div>
            <div class="halfwidth">
                <h2>CYBER WEEK</h2>
                Don’t miss the ultimate travel event of the year! Whether you want to travel independently or join an escorted group tour, our <strong>Cyber Week</strong> deals have you covered. Lock in your travel plans and embark on your next extraordinary adventure.
            </div>
            <div class="halfwidth">
                <h2 style="text-decoration: underline;">Unlock Escorted Tours!</h2>
                <strong>Save $300 on 2025 Small Group Tours!</strong><br>
            </div>
            <div class="halfwidth">
                <h2 style="text-decoration: underline;">Travel in Style with FIT Upgrades!</h2>
                <ul style="list-style-type: disc; list-style-position: inside;">
                    <li>
                        <strong>FREE car category upgrades</strong> on select Self Drive packages.
                    </li>
                    <li>
                        <strong>FREE room upgrades</strong> with travel packages at participating hotels.
                    </li>
                    <li>
                        <strong>FREE upgrade from Economy to Business Class</strong> on our Ontario and Quebec Train Packages.
                    </li>
                </ul>
            </div>
            <div>
                <strong>These offers* are only available until December 6<sup>th</sup>, 2024.</strong>
            </div>
            <div>
                Browse our best-selling packages below!
            </div>
            <!-- <div style="float: right;">
                    <img src="../images/black_friday_aurora.png" style="height: 420px;">
            </div>
            <div class="halfwidth">
                <h2>BLACK FRIDAY WEEK</h2>
                Don’t miss the ultimate travel event of the year! Whether you want to travel independently or join an escorted group tour, our <strong>Black Friday Week</strong> deals have you covered. Lock in your travel plans and embark on your next extraordinary adventure.
            </div>
            <div class="halfwidth">
                <h2 style="text-decoration: underline;">Unlock Escorted Tours!</h2>
                <strong>Save $500 on 2025 Small Group Tours!</strong><br>
                <strong>+ Secure a 40% Reduced Deposit!</strong>
            </div>
            <div class="halfwidth">
                <h2 style="text-decoration: underline;">Travel in Style with FIT Upgrades!</h2>
                <ul style="list-style-type: disc; list-style-position: inside;">
                    <li>
                        <strong>FREE car category upgrades</strong> on select Self Drive packages.
                    </li>
                    <li>
                        <strong>FREE room upgrades</strong> with travel packages at participating hotels.
                    </li>
                    <li>
                        <strong>FREE upgrade from Economy to Business Class</strong> on our Ontario and Quebec Train Packages.
                    </li>
                </ul>
            </div>
            <div>
                <strong>These offers* are only available from November 29<sup>th</sup> to December 2<sup>nd</sup>, 2024.</strong>
            </div>
            <div>
                Browse our best-selling packages below!
            </div> -->
        </div>
    </section>
    <section class="notmargin addPadding" style="padding-top: 0px !important; padding-bottom: 0px !important;">
        <div class="contentWrapper extraSectionPaddingBoth" style="padding-top: 0px;">
            <p class="lineUnderText center mainHeaderTextSize allcaps rcregular">
                <span class="rcbold">ESCORTED GROUP TOURS</span>
            </p>
            <div class="tourSlider">
            <?php foreach ($escortedGroupTours as $skey => $svalue) { ?>
                <div class="floatLeft searchResult">
                    <?php include(INC_PATH.'tourBox.php'); ?>
                </div>
            <?php } ?>
            </div>
        </div>
        <div class="contentWrapper extraSectionPaddingBoth" style="padding-top: 0px;">
            <p class="lineUnderText center mainHeaderTextSize allcaps rcregular">
                <span class="rcbold">SELF DRIVE TOURS</span>
            </p>
            <div class="tourSlider">
            <?php foreach ($selfDriveTours as $skey => $svalue) { ?>
                <div class="floatLeft searchResult">
                    <?php include(INC_PATH.'tourBox.php'); ?>
                </div>
            <?php } ?>
            </div>
        </div>
        <div class="contentWrapper extraSectionPaddingBoth" style="padding-top: 0px;">
            <p class="lineUnderText center mainHeaderTextSize allcaps rcregular">
                <span class="rcbold">RAIL TRIP TOURS</span>
            </p>
            <div class="tourSlider">
            <?php foreach ($railTripTours as $skey => $svalue) { ?>
                <div class="floatLeft searchResult">
                    <?php include(INC_PATH.'tourBox.php'); ?>
                </div>
            <?php } ?>
            </div>
        </div>
        <div class="contentWrapper extraSectionPaddingBoth" style="padding-top: 0px;">
            <p class="lineUnderText center mainHeaderTextSize allcaps rcregular">
                <span class="rcbold">CITY STAY TOURS</span>
            </p>
            <div class="tourSlider">
            <?php foreach ($cityStaysTours as $skey => $svalue) { ?>
                <div class="floatLeft searchResult">
                    <?php include(INC_PATH.'tourBox.php'); ?>
                </div>
            <?php } ?>
            </div>
        </div>
    </section>
    <section style="padding-top: 0px !important; margin-top: 0px !important;">
        <div class="contentWrapper">
            <div>
                <h2>Terms & Conditions</h2>
                <p>This deal is ONLY available on new bookings of small group escorted tours made between December 3rd and December 6th, 2024. Packages must be booked through Anderson Vacations direct booking between 9am and 5pm MST or online by 5pm MST on December 6th, 2024. The $300 discount applies to Canadian escorted tour packages departing in 2025. Specific tours eligible for the discount will be listed on our website. Additional terms may apply at time of booking. A deposit of $500 is required to secure the booking. Final payment details will be provided upon booking. This offer cannot be combined with any other promotions, discounts, or offers. All bookings are subject to availability and additional terms and conditions at the time of booking. This offer is valid for travel agents booking on behalf of their clients. Other restrictions may apply. </p>
                <p>Limited to one free upgrade per booking. Rail upgrades apply only on Ontario and Quebec travel from Economy to Business Class and does not apply to Sleeper Plus and Prestige Class. Packages must be booked through Anderson Vacations between 9am and 5pm MST between December 3rd and December 6th, 2024. Upgrade options are subject to availability. Upgrades may be applicable to additional packages not listed, talk to your Anderson Vacations representative for more details. Additional terms may apply at time of booking. A non-refundable deposit of $500 is required to secure the booking. Final payment details will be provided upon booking. This offer cannot be combined with any other promotions, discounts, or offers. All bookings are subject to availability and additional terms and conditions at the time of booking. This offer is valid for travel agents booking on behalf of their clients and direct clients. Other restrictions may apply.</p>
            </div>
            <!-- <div>
                <h2>Terms & Conditions</h2>
                <p>Escorted Tours: This deal is ONLY available on new bookings of small group escorted tours made between November 29th and December 2nd, 2024. Packages must be booked through Anderson Vacations direct booking between 9am and 5pm MST or online by 5pm MST on December 2nd, 2024. The $500 discount applies to Canadian escorted tour packages departing in 2025. Specific tours eligible for the discount will be listed on our website. Additional terms may apply at time of booking. A non-refundable deposit of $200 is required to secure the booking. Final payment details will be provided upon booking. This offer cannot be combined with any other promotions, discounts, or offers. All bookings are subject to availability and additional terms and conditions at the time of booking. This offer is valid for travel agents booking on behalf of their clients. Other restrictions may apply.</p>
                <p>FIT Upgrades: Limited to one free upgrade per booking. Rail upgrades apply only on Ontario and Quebec travel from Economy to Business Class and does not apply to Sleeper Plus and Prestige Class. Packages must be booked through Anderson Vacations between 9am and 5pm MST. Upgrade options are subject to availability. Upgrades may be applicable to additional packages not listed, talk to your Anderson Vacations representative for more details. Additional terms may apply at time of booking. A non-refundable deposit of $500 is required to secure the booking. Final payment details will be provided upon booking. This offer cannot be combined with any other promotions, discounts, or offers. All bookings are subject to availability and additional terms and conditions at the time of booking. This offer is valid for travel agents booking on behalf of their clients. Other restrictions may apply.</p>
            </div> -->
        </div>
    </section>
</div>
<br><br>