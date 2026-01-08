<?php
	$pageslug = explode('?', $_SERVER['REQUEST_URI'])[0];
    if($pageslug == "/region/australia"){
        $classname = " innerL-banner";
    }
    else if (strpos($pageslug, '/trip/') !== false) {
        $classname = " innerL-banner";
    }
?>


<div class="zr-banner-content visible<?php echo $classname; ?>">
    <header class="zr-header">
        <div class="zr-topbar ">
            <div class="container">
                <div class="d-flex align-items-center justify-content-between">
                    <div >
                        <div class="d-flex align-items-center gap-2">
                            <a href="<?php echo $sectiondata['header']['map_link']; ?>" target="_blank" class="mb-0 text-white zr-top-mob-none zr-top-location"><i class="fa-solid fa-location-dot"></i><?php echo $sectiondata['header']['address']; ?></a>
                          <a class="text-white d-flex align-items-center zr-agent-btn-mob zr-agent-btn-mob-left" href="<?php echo LINK_TRAVEL_AGENT_PORTAL; ?>">
                                 <span class="zr-agent-icon">  
                                 
                                 <img src="<?php echo renderThemeImage('user-icon.svg'); ?>" class="zr-agent-icon" alt="Agent Login Icon"> 
                            </span> 
                           <span>Agent Login</span>
                         </a>
                          <div class="zr-tooltip" >
                                    <span class="text" >Agent Login</span>
                                     <span class="zr-tooltip-arrow"></span>
                                </div>
                        </div>
                    </div>
                    <div class="top-search">
                        <ul class="d-flex align-items-center p-0 m-0 zr-topbar-list">
                            <li class="zr-top-searchbar">
                                <form class="zr-search-box" id="zr-search-form" method="get" action="<?php echo LINK_SEARCH; ?>">
                                    <span class="btn btn-outline-secondary zr-search-icon-mob"> <i class="fa-solid fa-magnifying-glass"></i> </span>
                                    <div class="zr-search-input">
                                        <input type="text" class="form-control zr-search-icon" name="searchResults" placeholder="Search..." autocomplete="off" required />
                                        <button type="button" class="btn btn-primary " id="SearchButton"><i class="fa-solid fa-magnifying-glass"></i></button>
                                    </div>
                                </form>
                             </li>
                            <li class=" zr-top-mob-none"><a class="text-white" href="<?php echo LINK_FAQ; ?>"> FAQ</a></li>
                            <li class=" zr-top-mob-none"><a href="" class="dropdown-item text-white" data-bs-toggle="modal" data-bs-target="#supportPopup">Support</a></li>
                             <li class="zr-agent-text"> <a class="text-white d-flex align-items-center zr-agent-btn-mob" href="<?php echo LINK_TRAVEL_AGENT_PORTAL; ?>">
                                    
                           <span>Agent Login</span>
                         </a>
                        </li>
                        <li class=" zr-top-mob zr-top-mob-block zr-top-call-mob-none ">
                                <a  id="topCallBtn" type="button" class="text-white zr-top-mobile zr-top-call-mob " title="tel:<?php echo $sectiondata['header']['phone']; ?>" href="tel:<?php echo $sectiondata['header']['phone']; ?>">
                                <span class="btn zr-custom-btn zr-custom-btn-hover hover-slide-right">       
                                <i class="fa-solid fa-phone zr-phone-icon"></i>
                                      <p class="zr-top-call-mob-text mb-0">Call Now</p>     
                                     <span><?php echo $sectiondata['header']['phone']; ?></span>
                                    </span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="zr-nav-top">
            <div class="container navbar-container">
                <nav class="navbar navbar-expand-lg zr-navbar">
                    <a class="navbar-brand" href="<?php echo DOMAIN_NAME; ?>"><img src="<?php echo renderThemeImage('header-logo.png'); ?>"  alt="Anderson Vacations logo"> </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-toggle" aria-controls="navbar-toggle" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse justify-content-end" id="navbar-toggle">
                        <div id="zr-desk-navmenu" class="zr-navmenu">
                            <ul class="navbar-nav ms-lg-auto ms-auto ">
                                <li class="nav-item dropdown">
                                    <a class="nav-link link--underline text-white" role="button" data-bs-toggle="dropdown" aria-expanded="false">Regions <i class="fa fa-caret-down" aria-hidden="true"></i></a>
                                    <ul class="dropdown-menu">
                                        <?php foreach($partialContent as $mkey=>$mvalue){ ?>
                                            <li class="dropdown">
                                                <a class="dropdown-item" href="<?php echo REGION_URL.$mvalue['RegionData']['RegionFriendlyUrl']?>" title="<?php echo $mvalue['RegionData']['RegionName']?>">
                                                    <?php echo $mvalue['RegionData']['RegionName']?>
                                                </a>
                                                <ul class="dropdown-menu-second">
                                                    <li>
                                                        <a class="dropdown-item" href="<?php echo REGION_URL.$mvalue['RegionData']['RegionFriendlyUrl']?>" title="<?php echo $mvalue['RegionData']['RegionName']?>" class="dropdown-item">View All <?php echo $mvalue['RegionData']['RegionName']?> Tours</a>
                                                    </li>
                                                    <li class="dropdown">
                                                        <a class="dropdown-item">By Place</a>
                                                        <ul class="dropdown-menu-third">
                                                            <?php foreach($mvalue['Destination'] as $mdkey=>$mdvalue){ ?>
                                                                <li>
                                                                    <a href="<?php echo DESTINATION_URL.$mdvalue['DestinationFriendlyUrl']?>" title="<?php echo $mdvalue['DestinationName']?>" class="dropdown-item">
                                                                        <?php echo $mdvalue['DestinationName']?>
                                                                    </a>
                                                                </li>
                                                                <?php } ?>
                                                                    <div class="arrow"></div>
                                                        </ul>
                                                    </li>
                                                    <?php if(count($mvalue['KeywordLocations']['1'])>0) { ?>
                                                        <li class="dropdown">
                                                            <a class="dropdown-item">By Interest</a>
                                                            <ul class="dropdown-menu-third">
                                                                <?php foreach($mvalue['KeywordLocations']['1'] as $mkkey=>$mkvalue){ ?>
                                                                    <li>
                                                                        <a href="<?php echo WEBSITE_URL.$mkvalue['KeywordsLocationsFriendlyUrl']?>" title="<?php echo $mkvalue['KeywordsLocationsName']?>" class="dropdown-item">
                                                                            <?php echo $mkvalue['KeywordsLocationsName']?>
                                                                        </a>
                                                                    </li>
                                                                    <?php } ?>
                                                                        <div class="arrow"></div>
                                                            </ul>
                                                        </li>
                                                        <?php } ?>
                                                            <?php if(count($mvalue['Province'])>0) { ?>
                                                                <li class="dropdown">
                                                                    <a class="dropdown-item">By <?php echo ($mkey==1)?'Province':'State'; ?></a>
                                                                    <ul class="dropdown-menu-third">
                                                                        <?php foreach($mvalue['Province'] as $mpkey=>$mpvalue){ ?>
                                                                            <li>
                                                                                <a href="<?php echo PROVINCE_URL.$mpvalue['ProvinceFriendlyUrl']?>" title="<?php echo $mpvalue['ProvinceName']?>" class="dropdown-item">
                                                                                    <?php echo $mpvalue['ProvinceName']?>
                                                                                </a>
                                                                            </li>
                                                                            <?php } ?>
                                                                                <div class="arrow"></div>
                                                                    </ul>
                                                                </li>
                                                                <?php } ?>
                                                                    <?php if(count($mvalue['KeywordLocations']['2'])>0) { ?>
                                                                        <li class="dropdown">
                                                                            <a class="dropdown-item">By Style</a>
                                                                            <ul class="dropdown-menu-third">
                                                                                <?php foreach($mvalue['KeywordLocations']['2'] as $mkkey=>$mkvalue){ ?>
                                                                                    <li>
                                                                                        <a href="<?php echo WEBSITE_URL.$mkvalue['KeywordsLocationsFriendlyUrl']?>" title="<?php echo $mkvalue['KeywordsLocationsName']?>" class="dropdown-item">
                                                                                            <?php echo $mkvalue['KeywordsLocationsName']?>
                                                                                        </a>
                                                                                    </li>
                                                                                    <?php } ?>
                                                                                        <div class="arrow"></div>
                                                                            </ul>
                                                                        </li>
                                                                        <?php } ?>
                                                                            <div class="arrow second-color"></div>
                                                </ul>
                                            </li>
                                            <?php } ?>
                                    </ul>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link link--underline text-white" role="button" data-bs-toggle="dropdown" aria-expanded="false">Why Anderson? <i class="fa fa-caret-down" aria-hidden="true"></i></a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="<?php echo LINK_WHY_ANDERSON; ?>" title="Why Anderson" target="_self">Why Anderson?</a></li>
                                        <li><a class="dropdown-item" href="<?php echo LINK_HOW_WE_TRAVEL; ?>" title="How We Travel" target="_self">How We Travel</a></li>
                                        <li><a class="dropdown-item" href="<?php echo LINK_ACCREDITATIONS; ?>" title="Accreditations & Membership" target="_self">Accreditations & Membership</a></li>
                                        <li><a class="dropdown-item" href="<?php echo LINK_COMPANY_INFO; ?>" title="Company Info" target="_self">Company Info</a></li>
                                        <li><a class="dropdown-item" href="<?php echo LINK_SUSTAINABILITY; ?>" title="Sustainability" target="_self">Sustainability</a></li>
                                        <li><a class="dropdown-item" href="<?php echo LINK_ITDF; ?>" title="ITDF" target="_self">ITDF</a></li>
                                    </ul>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link link--underline text-white" role="button" data-bs-toggle="dropdown" aria-expanded="false">Resources <i class="fa fa-caret-down" aria-hidden="true"></i></a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="<?php echo LINK_CUSTOM_GROUPS; ?>" title="Custom Group Tours" target="_self">Custom Group Tours</a></li>
                                        <li><a class="dropdown-item" href="<?php echo LINK_INSURANCE; ?>" title="Insurance" target="_self">Insurance</a></li>
                                        <li><a class="dropdown-item" href="<?php echo LINK_T_AND_C; ?>" title="Terms & Conditions" target="_self">Terms & Conditions</a></li>
                                        <li><a class="dropdown-item" href="<?php echo LINK_FAQ; ?>" title="FAQ" target="_self">FAQ</a></li>
                                        <li><a class="dropdown-item" href="<?php echo LINK_TESTIMONIAL; ?>" title="Testimonials" target="_self">Testimonials</a></li>
                                        <li><a class="dropdown-item" href="<?php echo LINK_ONLINE_BROCHURE; ?>" title="Online Brochure" target="_blank" rel="nofollow">Online Brochure</a></li>
                                        <li><a class="dropdown-item" href="<?php echo LINK_COVID_SAFETY; ?>">Covid Safety</a></li>
                                    </ul>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link link--underline text-white zr-arrow-none" href="<?php echo BLOG_URL; ?>">Blog</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link link--underline text-white zr-arrow-none" href="<?php echo LINK_CONTACT_US; ?>">Contact</a>
                                </li>
                            </ul>
                            <div class="get-quote-btn ">
                                <button type="button" class="btn zr-custom-btn zr-custom-btn-hover hover-slide-right" data-bs-toggle="modal" data-bs-target="#getTouchPopup"><span class="zr-btn-text">Get Quote </span></button>
                            </div>
                        </div>

                        <div id="zr-mob-navmenu" class="zr-navmenu">
                            <div class="zr-navmenu-lists">
                                <ul class="navbar-nav">
                                    <li class="nav-item dropdown zr-first-menu">
                                        <a class="nav-link dropdown-toggle"  id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">Regions</a>
                                        <ul class="dropdown-menu zr-second-dropdown" aria-labelledby="navbarDropdown">
                                            <?php foreach($partialContent as $mkey=>$mvalue){ ?>
                                                <li class="dropdown-submenu dropdown-item dropdown-toggle">
                                                    <a class="zr-region-nav-style" href="<?php echo REGION_URL.$mvalue['RegionData']['RegionFriendlyUrl']?>" title="<?php echo $mvalue['RegionData']['RegionName']?>">
                                                        <?php echo $mvalue['RegionData']['RegionName']?>
                                                    </a>
                                                    <ul class="dropdown-menu zr-third-dropdown">
                                                        <li class=" zr-third-inner-submenu"><a class="dropdown-item" href="<?php echo REGION_URL.$mvalue['RegionData']['RegionFriendlyUrl']?>" title="<?php echo $mvalue['RegionData']['RegionName']?>" class="dropdown-item">View All
                                                            <?php echo $mvalue['RegionData']['RegionName']?> Tours</a></li>
                                                
                                                        <li class="dropdown-submenu dropdown-item dropdown-toggle zr-third-inner-submenu">
                                                            <a class="" > By Place </a>
                                                            <ul class="dropdown-menu zr-inner-dropdown">
                                                                <?php foreach($mvalue['Destination'] as $mdkey=>$mdvalue){ ?>
                                                                    <li>
                                                                        <a class="dropdown-item" href="<?php echo DESTINATION_URL.$mdvalue['DestinationFriendlyUrl']?>" title="<?php echo $mdvalue['DestinationName']?>">
                                                                            <?php echo $mdvalue['DestinationName']?>
                                                                        </a>
                                                                    </li>
                                                                    <?php } ?>
                                                            </ul>
                                                        </li>
                                         
                                                        <?php if(count($mvalue['KeywordLocations']['1'])>0) { ?>
                                                            <li class="dropdown-submenu dropdown-item dropdown-toggle zr-third-inner-submenu">
                                                                <a class="" > By Interest </a>
                                                                <ul class="dropdown-menu zr-inner-dropdown">
                                                                    <?php foreach($mvalue['KeywordLocations']['1'] as $mkkey=>$mkvalue){ ?>
                                                                        <li>
                                                                            <a class="dropdown-item" href="<?php echo WEBSITE_URL.$mkvalue['KeywordsLocationsFriendlyUrl']?>" title="<?php echo $mkvalue['KeywordsLocationsName']?>">
                                                                                <?php echo $mkvalue['KeywordsLocationsName']?>
                                                                            </a>
                                                                        </li>
                                                                        <?php } ?>
                                                                </ul>
                                                            </li>
                                                            <?php } ?>
                                                     
                                                                <?php if(count($mvalue['Province'])>0) { ?>
                                                                    <li class="dropdown-submenu dropdown-item dropdown-toggle zr-third-inner-submenu">
                                                                        <a class="" > By
                                                                        <?php echo ($mkey==1)?'Province':'State'; ?> </a>
                                                                        <ul class="dropdown-menu zr-inner-dropdown">
                                                                            <?php foreach($mvalue['Province'] as $mpkey=>$mpvalue){ ?>
                                                                                <li>
                                                                                    <a class="dropdown-item" href="<?php echo PROVINCE_URL.$mpvalue['ProvinceFriendlyUrl']?>" title="<?php echo $mpvalue['ProvinceName']?>">
                                                                                        <?php echo $mpvalue['ProvinceName']?>
                                                                                    </a>
                                                                                </li>
                                                                                <?php } ?>
                                                                        </ul>
                                                                    </li>
                                                                    <?php } ?>
                                                                  
                                                                        <?php if(count($mvalue['KeywordLocations']['2'])>0) { ?>
                                                                            <li class="dropdown-submenu dropdown-item dropdown-toggle zr-third-inner-submenu">
                                                                                <a class="" > By Style </a>
                                                                                <ul class="dropdown-menu zr-inner-dropdown">
                                                                                    <?php foreach($mvalue['KeywordLocations']['2'] as $mkkey=>$mkvalue){ ?>
                                                                                        <li>
                                                                                            <a href="<?php echo WEBSITE_URL.$mkvalue['KeywordsLocationsFriendlyUrl']?>" title="<?php echo $mkvalue['KeywordsLocationsName']?>" class="dropdown-item">
                                                                                                <?php echo $mkvalue['KeywordsLocationsName']?>
                                                                                            </a>
                                                                                        </li>
                                                                                        <?php } ?>
                                                                                </ul>
                                                                            </li>
                                                                            <?php } ?>
                                                    </ul>
                                                </li>
                                                <?php } ?>
                                        </ul>
                                    </li>
                    
                                    <li class="nav-item zr-first-menu zr-single-menu ">
                                        <a class="nav-link dropdown-toggle"  id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false"> Why Anderson?</a>
                                        <ul class="dropdown-menu " aria-labelledby="navbarDropdown">
                                            <li><a class="dropdown-item" href="<?php echo LINK_WHY_ANDERSON; ?>" title="Why Anderson" target="_self">Why Anderson?</a></li>
                                            <li><a class="dropdown-item" href="<?php echo LINK_HOW_WE_TRAVEL; ?>" title="How We Travel" target="_self">How We Travel</a></li>
                                            <li><a class="dropdown-item" href="<?php echo LINK_ACCREDITATIONS; ?>" title="Accreditations & Membership" target="_self">Accreditations & Membership</a></li>
                                            <li><a class="dropdown-item" href="<?php echo LINK_COMPANY_INFO; ?>" title="Company Info" target="_self">Company Info</a></li>
                                            <li><a class="dropdown-item" href="<?php echo LINK_SUSTAINABILITY; ?>" title="Sustainability" target="_self">Sustainability</a></li>
                                            <li><a class="dropdown-item" href="<?php echo LINK_ITDF; ?>" title="ITDF" target="_self">ITDF</a></li>
                                        </ul>
                                    </li>
                    
                                    <li class="nav-item zr-first-menu zr-single-menu">
                                        <a class="nav-link dropdown-toggle"  id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">Resources</a>
                                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                            <li><a class="dropdown-item" href="<?php echo LINK_CUSTOM_GROUPS; ?>" title="Custom Group Tours" target="_self">Custom Group Tours</a></li>
                                            <li><a class="dropdown-item" href="<?php echo LINK_INSURANCE; ?>" title="Insurance" target="_self">Insurance</a></li>
                                            <li><a class="dropdown-item" href="<?php echo LINK_T_AND_C; ?>" title="Terms & Conditions" target="_self">Terms & Conditions</a></li>
                                            <li><a class="dropdown-item" href="<?php echo LINK_FAQ; ?>" title="FAQ" target="_self">FAQ</a></li>
                                            <li><a class="dropdown-item" href="<?php echo LINK_TESTIMONIAL; ?>" title="Testimonials" target="_self">Testimonials</a></li>
                                            <li><a class="dropdown-item" href="<?php echo LINK_ONLINE_BROCHURE; ?>" title="Online Brochure" target="_blank" rel="nofollow">Online Brochure</a></li>
                                            <li><a class="dropdown-item" href="<?php echo LINK_COVID_SAFETY; ?>">Covid Safety</a></li>
                                        </ul>
                                    </li>
                        
                                    <li class="nav-item">
                                        <a class="nav-link link--underline text-white zr-arrow-none" href="<?php echo BLOG_URL; ?>">Blog</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link link--underline text-white zr-arrow-none" href="<?php echo LINK_FAQ; ?>"> FAQ</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link link--underline text-white zr-arrow-none" href="<?php echo LINK_CONTACT_US; ?>" rel="modal:open">Contact</a>
                                    </li>

                                </ul>
                                <div class="get-quote-btn ">
                                    <button type="button" class="btn zr-custom-btn zr-custom-btn-hover hover-slide-right" data-bs-toggle="modal" data-bs-target="#getTouchPopup">
                                        <span class="zr-btn-text">Get Quote </span></button>
                                    <button type="button" class="btn zr-custom-btn zr-custom-btn-hover hover-slide-right zr-support-popup-btn" data-bs-toggle="modal" data-bs-target="#supportPopup">
                                        <span class="zr-btn-text"><i class="fa-regular fa-user"></i>Support</span></button>
                                    </div>
                                </div>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </header>
        </div>
 