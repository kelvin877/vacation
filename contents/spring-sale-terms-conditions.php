<style>
    .contentWrapper > div {
        padding: 10px 0;
    }
</style>
<div class="bodyWrapper">
	<div class="homepageBanner center" style="background:url(<?=PAGE_IMAGE_URL.$pageName?>.jpg?v=1) no-repeat center; background-size:cover;">
        <div id="bannerTitle">
          	<div class="rbold">SPRING SALE TERMS & CONDITIONS</div>
        </div>
    </div>
    <section>
        <div class="contentWrapper">
            <div>
                <h2>Offer</h2>
                In celebration of spring, receive $100 off per person on any escorted group tour or $150 per booking on FIT self-drives. Promotion valid from April 1 – May 31st, 2024. Present code to sales agent at time of booking: SpringSale2024.
            </div>
            <div>
                <h2>Travel Credit Redemption</h2>
                The $100 per person escorted tour or $150 per booking FIT self-drive travel credit can be redeemed towards the total cost of the booked travel package with Anderson Vacations. It cannot be exchanged for cash or transferred to another individual.
            </div>
            <div>
                <h2>Booking Requirements</h2>
                To qualify for the travel credit, bookings must be made directly through Anderson Vacations via their official website, authorized agents, or customer service representatives. This offer cannot be combined with any other offers or promotions unless explicitly stated by Anderson Vacations.
            </div>
            <div>
                <h2>Modification & Cancellation</h2>
                Anderson Vacations reserves the right to modify or cancel these offers at any time without prior notice. Any changes to the terms and conditions will be updated on the Anderson Vacations website. Other restrictions may apply, inquire for more details.
            </div>
        </div>
    </section>
    <?php if (count($tours) > 0) { ?>
    <section class="extraMargin">
        <div class="contentWrapper">
            <p class="lineUnderText center mainHeaderTextSize">
                <span class="rcbold">EXPLORE POPULAR TOURS</span>
            </p>
            <div class="tourSlider">
                <?php
                foreach ($tours as $skey => $svalue) {
                ?>
                <div class="floatleft searchResult">
                    <?php include(INC_PATH . 'tourBox.php'); ?>
                </div>
                <?php
                }
                ?>
            </div>
        </div>
    </section>
    <?php
    }
    ?>
</div>