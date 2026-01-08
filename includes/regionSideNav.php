<div class="tourSideNav backgroundNavyBlue closeSideNav">
	<div class="container">
        <div class="floatleft twentywidth">
            <a class="buttonSideNav"><div class="sprites arrow"></div></a>
        </div>
        <div class="floatleft eightywidth">
        	<a href="javascript:;" onclick="smoothScroll('About')" title="About Region"><span class="sprites about"></span>ABOUT REGION</a>
            <a href="javascript:;" onclick="smoothScroll('PopularTrips')" title="Top Highlights"><span class="sprites highlights"></span>POPULAR TRIPS</a>
            <a href="javascript:;" onclick="smoothScroll('Destinations')" title="Dates &amp; Prices"><span class="sprites destinations"></span>DESTINATION</a>
            <a href="javascript:;" onclick="smoothScroll('TourStyles')" title="Accommodations"><span class="sprites tourstyles"></span>TOUR STYLE</a>
            <a href="javascript:;" onclick="smoothScroll('CustomQuote')" title="Frequently Asked Questions"><span class="sprites customQuote"></span>CUSTOM QUOTE</a>
            <?php if(count($additionalInfo) > 0){ ?>
                <a href="javascript:;" onclick="smoothScroll('AdditionalInfo')" title="Additional Information"><span class="sprites additionalInfoNav"></span>ADDITIONAL INFO</a>
            <?php } ?>
        </div>
        <div class="clearfloat"></div>
	</div>
</div>     