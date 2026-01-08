<div class="tourSideNav backgroundNavyBlue closeSideNav">
	<div class="container">
        <div class="floatleft twentywidth">
            <a class="buttonSideNav"><div class="sprites arrow"></div></a>
        </div>
        <div class="floatleft eightywidth">
        	<a href="javascript:;" onclick="smoothScroll('TripDescription')" title="Trip Description"><span class="sprites tripDescription"></span>TRIP DESCRIPTION</a>
            <a href="javascript:;" onclick="smoothScroll('TopHighlights')" title="Top Highlights"><span class="sprites highlights"></span>TOP HIGHLIGHTS</a>
            <a href="javascript:;" onclick="smoothScroll('DatesAndPrices')" title="Dates &amp; Prices"><span class="sprites datesAndPrices"></span>DATES &amp; PRICES</a>
            <?php if(count($hotels)>0) {?><a href="javascript:;" onclick="smoothScroll('Accommodations')" title="Accommodations"><span class="sprites accommodations"></span>ACCOMMODATIONS</a><?php } ?>
            <a href="javascript:;" onclick="smoothScroll('FAQ')" title="Frequently Asked Questions"><span class="sprites faqInfo"></span>FAQ</a>
            <a href="javascript:;" onclick="smoothScroll('SimilarTrips')" title="Similar Trips"><span class="sprites similarTours"></span>SIMILAR TRIPS</a>
        </div>
        <div class="clearfloat"></div>
	</div>
</div>     