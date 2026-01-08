<header class="block header-navbar">
<?php include(INC_PATH.'cross_banner_domains.php');
$specials = $object->getSpecials();	
?>

<?php  //include(INC_PATH.'covid_alert.php'); ?>
    <div id="office-hours">
        <a class="floatright" href="tel:<?=str_replace(".", "-", PHONE_NUMBER)?>">Call Us: <span><?=str_replace(".", "-", PHONE_NUMBER)?></span></a>
    </div>
    <div class="block backgroundNavyBlue topBar txtWhite">
        <div class="anderson-logo">
            <a href="/"><img src="../images/anderson_logo.png?v=1" /></a>
        </div>
        <!-- Menu -->
        <span class="mobile-open">
            <hr /><hr /><hr />
        </span>
        <ul class="menu-list">
            <li>
                <span><?=$language == 'FR' ? 'Régions' : 'Regions'?></span>
                <ul class="region-list sub-list">
                    <?php
                    foreach($regions as $svalue){
                        if($svalue['Hidden'] == 'Y') continue;
                        ?>
                        <li><a href="<?=REGION_URL.$svalue['RegionFriendlyUrl']?>" title="<?=$svalue['RegionName']?>" class="<?=StrToUrl($svalue['RegionName'])?>-MenuItem"><?=$svalue['RegionName']?></a></li>
                        <?php
                    }
                    ?>
                </ul>
            </li>
            <?php 
            
            if(count($specials) > 0){  ?>
                <li><a href="/specials" title="Specials" class="<?=StrToUrl('Specials')?>-MenuItem">Specials</a></li>
            <?php } ?>
            <li>
                <span><?=$language == 'FR' ? 'Pourquoi Anderson?' : 'Why Anderson?'?></span>
                <ul class="about-list sub-list">
                    <li><a href="/why-anderson" title="Why Anderson" class="<?=StrToUrl('Why Anderson')?>-MenuItem">Why Anderson?</a></li>
                    <li><a href="/how-we-travel" title="How We Travel" class="<?=StrToUrl('How We Travel')?>-MenuItem">How We Travel</a></li>
                    <li><a href="/about-us?accrediations-membership" title="Accreditations & Membership" class="<?=StrToUrl('Accreditations & Membership')?>-MenuItem">Accreditations & Membership</a></li>
                    <li><a href="/about-us?about-anderson-vacations" title="Company Info" class="<?=StrToUrl('Company Info')?>-MenuItem">Company Info</a></li>
                    <li><a href="/sustainability" title="Sustainability" class="<?=StrToUrl('Sustainability')?>-MenuItem">Sustainability</a></li>
                    <li><a href="/itdf" title="ITDF" class="<?=StrToUrl('ITDF')?>-MenuItem">ITDF</a></li>
                </ul>
            </li>
            <li>
                <span>Resources</span>
                <ul class="resources-list sub-list">
                    <? /* <li><a href="#customquote-popup" rel="modal:open" target="_self" title="Custom Group Requests">Custom Group Requests</a></li> */ // removal requested by Adrienne Aug 15 2022?>
					<li><a href="<?=LINK_CUSTOM_GROUPS?>" target="_self" title="Custom Group Tours">Custom Group Tours</a></li>
                    <li><a href="/insurance" title="Insurance" target="_self">Insurance</a></li>
                    <li><a href="/terms-conditions" title="Terms & Conditions" target="_self">Terms & Conditions</a></li>
                    <li><a href="/faqs" title="FAQ" target="_self">FAQ</a></li>
                    <li><a href="/testimonials" title="Testimonials" target="_self">Testimonials</a></li>
                    <li><a href="https://issuu.com/andersonvacationscanada/docs/canada-2023" title="Online Brochure" target="_blank" rel="nofollow">Online Brochure</a></li>
                    <li><a href="/covid-safety" title="Covid Safety" class="<?=StrToUrl('Covid Safety')?>-MenuItem"><?=$language == 'FR' ? 'Sécurité Covid' : 'Covid Safety'?></a></li>
                </ul>
            </li>
            <li>
                <a href="/blog" title="Blog Posts" target="_self">Blog</a>
            </li>
            <li>
                <span>Contact</span>
                <ul class="contact-list sub-list">
                    <li><a href="#emailus-popup" rel="modal:open" title="Email Us">Email Us</a></li>
                    <hr />
                    <span>Phone</span>
                    <li><a href="tel:<?=str_replace(".", "-", PHONE_NUMBER)?>" title="Phone Number">Toll-Free: <?=str_replace(".", "-", PHONE_NUMBER)?></a></li>
                    <hr />
                    <span>Address</span>
                    <li class="not-hover">303, 1117 1st Street SW <br />Calgary, AB | T2R 0T9</li>
                </ul>
            </li>
            <!-- Travel agent - only show in mobile -->
            <li>
                <span><a href="<?=LINK_TRAVEL_AGENT_PORTAL?>"><?=$language == 'FR' ? 'Portail des agents de voyages' : 'Travel Agent Portal'?></a></span>
            </li>
            <?php
            if (isset($_GET['admin'])) {
            ?>
            <li>
                <a class="language-select" href="language-select?language=<?=$language == 'FR' ? 'EN' : 'FR'?>"><?=$language == 'FR' ? 'English' : 'Français'?></a>
            </li>
            <?php
            }
            ?>
        </ul>
        
        
			<nav class="vg-nav">
	<ul class="vg-nav-wrapper">
    	<li class="dropdown">
      		<a href="#">Regions</a>
      			<ul class="left">
				<? foreach($menuRegionList as $mkey=>$mvalue){ ?>
					<li class="dropdown"><a href="<?=REGION_URL.$mvalue['RegionData']['RegionFriendlyUrl']?>" title="<?=$mvalue['RegionData']['RegionName']?>" class="<?=StrToUrl($mvalue['RegionData']['RegionName'])?>-MenuItem"><?=$mvalue['RegionData']['RegionName']?></a>
						<ul class="left">
							<li>
								<a href="<?=REGION_URL.$mvalue['RegionData']['RegionFriendlyUrl']?>" title="<?=$mvalue['RegionData']['RegionName']?>" class="<?=StrToUrl($mvalue['RegionData']['RegionName'])?>-MenuItem">View All <?=$mvalue['RegionData']['RegionName']?> Tours</a>
							</li>
							<li class="dropdown">
								<a href="#">By Place</a>
								<ul class="left">
									<? foreach($mvalue['Destination'] as $mdkey=>$mdvalue){ ?>
									<li>
										<a href="<?=DESTINATION_URL.$mdvalue['DestinationFriendlyUrl']?>" title="<?=$mdvalue['DestinationName']?>" class="<?=StrToUrl($mdvalue['DestinationName'])?>-MenuItem"><?=$mdvalue['DestinationName']?></a>
									</li>
									<? } ?>
								</ul>
							</li>
							<? if(count($mvalue['KeywordLocations']['1'])>0) { ?>
							<li class="dropdown">
              					<a href="#">By Interest</a>
             					<ul class="left">
									<? foreach($mvalue['KeywordLocations']['1'] as $mkkey=>$mkvalue){ ?>
									<li>
										<a href="<?=WEBSITE_URL.$mkvalue['KeywordsLocationsFriendlyUrl']?>" title="<?=$mkvalue['KeywordsLocationsName']?>" class="<?=StrToUrl($mkvalue['KeywordsLocationsName'])?>-MenuItem"><?=$mkvalue['KeywordsLocationsName']?></a>
									</li>
									<? } ?>
								</ul>
							</li>
							<? } ?>
							<? if(count($mvalue['Province'])>0) { ?>
							<li class="dropdown">
              					<a href="#">By <? echo ($mkey==1)?'Province':'State'; ?></a>
              					<ul class="left">
									<? foreach($mvalue['Province'] as $mpkey=>$mpvalue){ ?>
									<li>
										<a href="<?=PROVINCE_URL.$mpvalue['ProvinceFriendlyUrl']?>" title="<?=$mpvalue['ProvinceName']?>" class="<?=StrToUrl($mpvalue['ProvinceName'])?>-MenuItem"><?=$mpvalue['ProvinceName']?></a>
									</li>
									<? } ?>
								</ul>
							</li> 
							<? } ?>
							<? if(count($mvalue['KeywordLocations']['2'])>0) { ?>
							<li class="dropdown">
              					<a href="#">By Style</a>
             					<ul class="left">
									<? foreach($mvalue['KeywordLocations']['2'] as $mkkey=>$mkvalue){ ?>
									<li>
										<a href="<?=WEBSITE_URL.$mkvalue['KeywordsLocationsFriendlyUrl']?>" title="<?=$mkvalue['KeywordsLocationsName']?>" class="<?=StrToUrl($mkvalue['KeywordsLocationsName'])?>-MenuItem"><?=$mkvalue['KeywordsLocationsName']?></a>
									</li>
									<? } ?>
								</ul>
							</li>
							<? } ?>
						</ul>
					</li>
				<?php } ?>
			</ul>
		</li>
		
		<?php 
            
            if(count($specials) > 0){  ?>
                <li><a href="/specials" title="Specials" class="<?=StrToUrl('Specials')?>-MenuItem">Specials</a></li>
            <?php } ?>
		
		<li class="dropdown">
			<a href="#">Why Anderson?</a>
			<ul class="left">
				<li><a href="/why-anderson" title="Why Anderson" class="<?=StrToUrl('Why Anderson')?>-MenuItem">Why Anderson?</a></li>
				<li><a href="/how-we-travel" title="How We Travel" class="<?=StrToUrl('How We Travel')?>-MenuItem">How We Travel</a></li>
				<li><a href="/about-us?accrediations-membership" title="Accreditations & Membership" class="<?=StrToUrl('Accreditations & Membership')?>-MenuItem">Accreditations & Membership</a></li>
				<li><a href="/about-us?about-anderson-vacations" title="Company Info" class="<?=StrToUrl('Company Info')?>-MenuItem">Company Info</a></li>
				<li><a href="/sustainability" title="Sustainability" class="<?=StrToUrl('Sustainability')?>-MenuItem">Sustainability</a></li>
                <li><a href="/itdf" title="ITDF" class="<?=StrToUrl('ITDF')?>-MenuItem">ITDF</a></li>
			</ul>
		</li>
		<li class="dropdown">
			<a href="#">Resources</a>
			<ul class="left">
				<? /* <li><a href="#customquote-popup" rel="modal:open" target="_self" title="Custom Group Requests">Custom Group Requests</a></li> */ // removal requested by Adrienne Aug 15 2022?>
				<li><a href="<?=LINK_CUSTOM_GROUPS?>" target="_self" title="Custom Group Tours">Custom Group Tours</a></li>
				<li><a href="/insurance" title="Insurance" target="_self">Insurance</a></li>
				<li><a href="/terms-conditions" title="Terms & Conditions" target="_self">Terms & Conditions</a></li>
				<li><a href="/faqs" title="FAQ" target="_self">FAQ</a></li>
				<li><a href="/testimonials" title="Testimonials" target="_self">Testimonials</a></li>
				<li><a href="https://issuu.com/andersonvacationscanada/docs/canada-2023" title="Online Brochure" target="_blank" rel="nofollow">Online Brochure</a></li>
				<li><a href="/covid-safety" title="Covid Safety" class="<?=StrToUrl('Covid Safety')?>-MenuItem"><?=$language == 'FR' ? 'Sécurité Covid' : 'Covid Safety'?></a></li>
			</ul>
		</li>
		<li>
        	<a href="/blog" title="Blog Posts" target="_self">Blog</a>
        </li>
		<li class="dropdown">
		  <a href="#">Contact</a>
		  <ul class="left">
			<li><a href="#emailus-popup" rel="modal:open" title="Email Us">Email Us</a></li>
			<li class="vg-nav-text"><span>Phone: </span></li>
			<li><a href="tel:<?=str_replace(".", "-", PHONE_NUMBER)?>" title="Phone Number">Toll-Free: <?=str_replace(".", "-", PHONE_NUMBER)?></a></li>
			<li class="vg-nav-text"><span>Address: </span><br />303, 1117 1st Street SW <br>Calgary, AB | T2R 0T9</li>
		  </ul>
		</li>
		<li>
		  <a href="<?=LINK_TRAVEL_AGENT_PORTAL?>">Travel Agent Portal</a>
		</li>
	</ul>
</nav>
		<script>
$(document).ready(function() {
	new VGNav({
    	expand: 'md',
    	hover: true,
    	sidebar: {
			placement:'left',
    		clone:null,
    		width: 250
    	}
	});
});

</script>
		
        <!-- Search bar -->
        <div class="nav-search">
            <a class="main-phone" href="tel:<?=str_replace(".", "-", PHONE_NUMBER)?>"><?=$language == 'FR' ? 'Des questions?' : 'Call Us'?>: <span><?=str_replace(".", "-", PHONE_NUMBER)?></span></a>
            <form method="get" action="<?=LINK_SEARCH?>">
                <div class="input-group">
                    <input type="text" name="searchResults" class="form-control" placeholder="Search..." autocomplete="off" />
					<span class="input-group-append">
                        <button type="submit" id="SearchButton" class="btn btn-outline-light"><img src="../images/searchIcon.png" /></button>
                    </span>
					
					<div class="nav-bar__search-history-wrapper txtNavyBlue <? if(!isset($_GET['avsearchHistory'])) { echo 'hideHistory2'; } ?>">
						<div class="floatleft halfwidth">
							<div class="nav-bar__search-history-wrapper_title">SEARCHES</div>
							<div class="nav-bar__search-history--hotsearch-wrapper">
							
								<div>
                                                    <span>Search History</span>
                                                    <ul class="nav-bar__search-li">
                                                        <?php 
                                                            if(isset($_COOKIE['sh']) && !empty($_COOKIE['sh'])){
                                                                $sh =    unserialize($_COOKIE['sh']);
                                                                if(is_array($sh) && count($sh) > 0){
                                                                    $sh =    array_reverse($sh);
                                                                    foreach($sh as $svalue){
                                                                        ?>
                                                                        <li data-item="<?=$svalue?>"><a href="<?=LINK_SEARCH?>?searchResults=<?=$svalue?>" target="_self"><?=$svalue?></a><span>+</span></li>
                                                                        <?php
                                                                    }
                                                                }else{ ?>
                                                                    <li class="no-data">No Search data</li>
                                                                <?php }
                                                            }else{?>
                                                                <li class="no-data">No Search data</li>
                                                            <?php }
                                                        ?>
                                                    </ul>
                                                </div>
                                                <div>
                                                    <span>Recently Viewed Items</span>
                                                    <ul class="nav-bar__search-li nav-bar__search-li--tour">
                                                        <?php /*
                                                        if(isset($_COOKIE['searchedTour']) && !empty($_COOKIE['searchedTour'])){
                                                            $st =   unserialize($_COOKIE['searchedTour']);
                                                            if(is_array($st) && count($st) > 0){
                                                                $st = array_reverse($st);
                                                                foreach($st as $svalue){
                                                                    $searchParam = array();
                                                                    $searchParam['search'] = $svalue;
                                                                    $searchParam['TourID'] = true;
                                                                    $currentTour = $object->searchTours($searchParam, $_SESSION['DepartureCountry']);
                                                                    if(isset($currentTour) && count($currentTour)==1){
                                                                        ?>
                                                                        <li data-item="<?=$svalue?>">
                                                                            <a href="<?=TOUR_URL . $currentTour[$svalue]['TourFriendlyUrl']?>" target="_self"><?=$svalue?></a><span>+</span>
                                                                        </li>
                                                                        <?php
                                                                    }
                                                                }
                                                            }
                                                        } */
                                                        ?>
                                                    </ul>
                                                </div>
                                                <div>
                                                    <span>Popular Destinations</span>
                                                    <ul class="nav-bar__search-li nav-bar__search-li--hotkeyword">
                                                        <?php 
                                                            if(isset($hotKeywords) && is_array($hotKeywords)){
                                                                foreach($hotKeywords as $hkey => $hvalue){
                                                                    ?>
                                                                    <li data-item="<?=$hvalue['HotKeywordValue']?>"><a href="<?=LINK_SEARCH?>?searchResults=<?=$hvalue['HotKeywordValue']?>" target="_self" title="<?=$hvalue['HotKeywordValue']?>"><?=str_replace('-',' ',$hvalue['HotKeywordValue'])?></a></li>
                                                                    <?php
                                                                }
                                                            }
                                                        ?>
                                                    </ul>
                                                </div>
								
							
							</div>
						</div>
						<div class="floatleft halfwidth">
							<div class="nav-bar__search-history-wrapper_title">POPULAR TOURS</div>
							<div class="nav-bar__search-history--hotitem-wrapper">
								<!-- Get hot item -->
								<?php
								$hotItems = (isset($_SESSION['hotItems']))? $_SESSION['hotItems'] : array();
								if(count($hotItems) > 0){?>
								<ul class="nav-bar__search-history--hotitem-menu">
								<?php
									$idx = 1;
									foreach($hotItems as $hkey => $hvalue){
										?>
										<a href="<?=TOUR_URL . $hvalue['TourFriendlyUrl']?>" title="<?=$hvalue['TourName']?>">
											<li><span class="nav-bar__search-history--hotitem-menu-idx"><?=$idx?>.</span> <span class="nav-bar__search-history--hotitem-menu-item">[<?=strtoupper($hvalue['TourID'])?>] <?=strtolower($hvalue['TourName'])?></span></li>
										</a>
										<?php
										$idx++;
									}
								?>
								</ul>
								<?php } ?>
							</div>
						</div>
					</div>
                    
					
                </div>
            </form>
        </div>
    </div>
    <?php 
    /* if(isset($_SESSION['travelAgent'])){ ?>
        <!-- <a class="travelAgentLogin" href="/travel-agent-portal"><span class="sprites travelAgentIcon"></span>TRAVEL AGENT LOGIN</a> -->
        <span class="travelAgentLogin"><span class="sprites travelAgentIcon"></span><a href="<?=LINK_TRAVEL_AGENT_PORTAL?>" class="txtNavyBlue"><?=$_SESSION['travelAgent']['AgentName']?></a> | <a class="txtNavyBlue" href="<?=LINK_TRAVEL_AGENT_PORTAL?>&logout">Sign Out</a></span>
    <?php }else{ ?>
        <a class="travelAgentLogin" href="/travel-agent-portal"><span class="sprites travelAgentIcon"></span><?=$language == 'FR' ? 'CONNEXION AGENT DE VOYAGES' : 'TRAVEL AGENT LOGIN'?></a>
    <?php } */?>
<!--     <a href="#newBrochure-popup" rel="modal:open">
        <div class="newBrochureSprite newBrochureSprite-moreInfo"></div>
    </a> -->
</header>

<script>
    // Mobile
    $('.mobile-open').on('click', function(){
        if($('.menu-list').css('display') == 'none') $('.menu-list').css('display', 'block');
        else $('.menu-list').css('display', 'none');
    });

    $('.menu-list li').on('click', function(){
        if($(window).width() > 888) return;

        var currentList = $(this).find('.sub-list');
        var currentIndex = $(this).index();
        $('.menu-list').children('li').each(function(){
            let idx = $(this).index();
            if(currentIndex == idx){
                if(currentList.css('display') == 'none') currentList.css('display', 'block');
                else currentList.css('display', 'none');
            }else{
                $(this).find('.sub-list').css('display', 'none');
            }
        });
    });
</script>	