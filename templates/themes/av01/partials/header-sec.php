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
                                <form class="zr-search-box nav-search" id="zr-search-form" method="get" action="<?php echo LINK_SEARCH; ?>">
                                    <span class="btn btn-outline-secondary zr-search-icon-mob"> <i class="fa-solid fa-magnifying-glass"></i> </span>
                                    <div class="zr-search-input">
                                        <input type="text" id="searchInput" class="form-control zr-search-icon" name="searchResults" placeholder="Search..." autocomplete="off" required />
                                        <button type="button" class="btn btn-primary " id="SearchButton"><i class="fa-solid fa-magnifying-glass"></i></button>
                                    </div>
                                    <div class="nav-bar__search-history-wrapper txtNavyBlue zr-search-historyWrapper" >
                                        <div class="floatleft halfwidth pb-3">
                                            <div class="nav-bar__search-history-wrapper_title ">Searches</div>
                                            <div class="nav-bar__search-history--hotsearch-wrapper">

                                                <div>
                                                    <span class="mb-2 pb-1 d-block">Search History</span>
                                                    <ul class="nav-bar__search-li">
                                                        <?php 
                                                            if(isset($partialContent['sh']) && !empty($partialContent['sh'])){
                                                                $sh =    unserialize($partialContent['sh']);
                                                                    if(is_array($sh) && count($sh) > 0){
                                                                        $sh =    array_reverse($sh);
                                                                        foreach($sh as $svalue){
                                                                                        ?>
                                                                            <li data-item="<?=$svalue?>"><a href="<?=LINK_SEARCH?>?searchResults=<?=$svalue?>"
                                                                                    target="_self"><?=$svalue?></a><span>+</span></li>
                                                                        <?php
                                                                        }
                                                                    }else{ ?>
                                                                        <li class="no-data">No Search data</li>
                                                            <?php 
                                                                    }
                                                            }else{  
                                                            ?>
                                                                <li class="no-data">No Search data</li>
                                                            <?php 
                                                            }
                                                            ?>
                                                    </ul>
                                                </div>
                                                <div>
                                                    <span class="mb-2 pb-1 d-block">Recently Viewed Items</span>
                                                    <ul class="nav-bar__search-li nav-bar__search-li--tour">
                                                        <?php
                                                        if(isset($partialContent['searchedTour']) && !empty($partialContent['searchedTour'])){
                                                                $searchedTour = $partialContent['searchedTour'];
                                                                
                                                                foreach($searchedTour as $currentTour){
                                                                    ?>
                                                                        <li data-item="<?=$currentTour['searchTerm']?>">
                                                                            <a href="<?=TOUR_URL . $currentTour['TourFriendlyUrl']?>" target="_self"><?=$currentTour['searchTerm']?></a><span>+</span>
                                                                        </li>
                                                                    <?php
                                                                    
                                                                }
                                                        }
                                                        ?>
                                                    </ul>
                                                </div>
                                                <div class="zr-popularDestinations-title ">
                                                    <span>Popular Destinations</span>
                                                    <ul class="nav-bar__search-li nav-bar__search-li--hotkeyword    ">
                                                        <?php 
                                                        $hotKeywords = $partialContent['hotKeywords'];
                                                                            if(isset($hotKeywords) && is_array($hotKeywords)){
                                                                                foreach($hotKeywords as $hkey => $hvalue){
                                                                                    ?>
                                                        <li data-item="<?=$hvalue['HotKeywordValue']?>"><a
                                                                href="<?=LINK_SEARCH?>?searchResults=<?=$hvalue['HotKeywordValue']?>" target="_self"
                                                                title="<?=$hvalue['HotKeywordValue']?>"><?=str_replace('-',' ',$hvalue['HotKeywordValue'])?></a>
                                                        </li>
                                                        <?php
                                                                                }
                                                                            }
                                                                        ?>
                                                    </ul>
                                                </div>


                                            </div>
                                        </div>
                                        <div class="floatleft halfwidth zr-right-halfwidth">
                                            <div class="nav-bar__search-history-wrapper_title d-flex justify-content-between gap-2 flex-wrap">Popular Trips
                                                <div class="d-flex gap-2">
                                                    <button type="button" class="zr-trip-icons zr-trip-grid active" data-trip="grid" if="zr-trip-grid-icon">
                                                        <svg width="7" height="8" viewBox="0 0 7 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <g clip-path="url(#clip0_1742_144)">
                                                        <path d="M2.33341 0.914062H1.16675C0.683499 0.914062 0.291748 1.30581 0.291748 1.78906V2.95573C0.291748 3.43898 0.683499 3.83073 1.16675 3.83073H2.33341C2.81666 3.83073 3.20842 3.43898 3.20842 2.95573V1.78906C3.20842 1.30581 2.81666 0.914062 2.33341 0.914062Z" fill="#124062"/>
                                                        <path d="M5.83341 0.914062H4.66675C4.1835 0.914062 3.79175 1.30581 3.79175 1.78906V2.95573C3.79175 3.43898 4.1835 3.83073 4.66675 3.83073H5.83341C6.31666 3.83073 6.70842 3.43898 6.70842 2.95573V1.78906C6.70842 1.30581 6.31666 0.914062 5.83341 0.914062Z" fill="#124062"/>
                                                        <path d="M2.33341 4.41406H1.16675C0.683499 4.41406 0.291748 4.80581 0.291748 5.28906V6.45573C0.291748 6.93898 0.683499 7.33073 1.16675 7.33073H2.33341C2.81666 7.33073 3.20842 6.93898 3.20842 6.45573V5.28906C3.20842 4.80581 2.81666 4.41406 2.33341 4.41406Z" fill="#124062"/>
                                                        <path d="M5.83341 4.41406H4.66675C4.1835 4.41406 3.79175 4.80581 3.79175 5.28906V6.45573C3.79175 6.93898 4.1835 7.33073 4.66675 7.33073H5.83341C6.31666 7.33073 6.70842 6.93898 6.70842 6.45573V5.28906C6.70842 4.80581 6.31666 4.41406 5.83341 4.41406Z" fill="#124062"/>
                                                        </g>
                                                        <defs>
                                                        <clipPath id="clip0_1742_144">
                                                        <rect width="7" height="7" fill="white" transform="translate(0 0.625)"/>
                                                        </clipPath>
                                                        </defs>
                                                        </svg>
                                                    </button>
                                                    <button type="button" class="zr-trip-icons zr-trip-list" data-trip="list" if="zr-trip-list-icon">
                                                    <svg width="7" height="8" viewBox="0 0 7 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <g clip-path="url(#clip0_1742_150)">
                                                    <path d="M0.734882 2.28542H1.29748H1.37814C1.26398 2.17126 1.15051 2.05778 1.03635 1.94362V2.50622V2.58688L1.37814 2.24509C1.19084 2.24509 1.00353 2.24509 0.815546 2.24509C0.788886 2.24509 0.761542 2.24509 0.734882 2.24509C0.849042 2.35925 0.962518 2.47272 1.07668 2.58688C1.07668 2.39958 1.07668 2.21227 1.07668 2.02429C1.07668 1.99763 1.07668 1.97028 1.07668 1.94362C1.07668 1.85612 1.0384 1.76384 0.976874 1.70163C0.917401 1.64216 0.820331 1.59772 0.734882 1.60183C0.646698 1.60593 0.555097 1.63464 0.492889 1.70163C0.431366 1.76862 0.393085 1.85065 0.393085 1.94362V2.50622V2.58688C0.393085 2.77145 0.549628 2.92868 0.734882 2.92868H1.29748H1.37814C1.56271 2.92868 1.71994 2.77214 1.71994 2.58688C1.71994 2.39958 1.71994 2.21227 1.71994 2.02429C1.71994 1.99763 1.71994 1.97028 1.71994 1.94362C1.71994 1.75905 1.5634 1.60183 1.37814 1.60183C1.19084 1.60183 1.00353 1.60183 0.815546 1.60183C0.788886 1.60183 0.761542 1.60183 0.734882 1.60183C0.647382 1.60183 0.555097 1.64011 0.492889 1.70163C0.433417 1.7611 0.388983 1.85817 0.393085 1.94362C0.397186 2.03181 0.425897 2.12341 0.492889 2.18561C0.559882 2.24714 0.642597 2.28542 0.734882 2.28542Z" fill="#A6A6A6"/>
                                                    <path d="M2.62087 2.60638H2.98796H3.86911H4.93483H5.85563C6.00397 2.60638 6.153 2.60843 6.30134 2.60638H6.30749C6.39499 2.60638 6.48727 2.5681 6.54948 2.50658C6.60895 2.4471 6.65339 2.35003 6.64929 2.26458C6.64518 2.1764 6.61647 2.0848 6.54948 2.02259C6.48249 1.96107 6.40046 1.92279 6.30749 1.92279C6.18513 1.92279 6.06276 1.92279 5.9404 1.92279C5.64645 1.92279 5.35319 1.92279 5.05925 1.92279C4.70378 1.92279 4.34899 1.92279 3.99352 1.92279C3.68659 1.92279 3.37966 1.92279 3.07272 1.92279C2.92438 1.92279 2.77536 1.92074 2.62702 1.92279C2.62497 1.92279 2.62292 1.92279 2.62087 1.92279C2.53337 1.92279 2.44108 1.96107 2.37888 2.02259C2.3194 2.08206 2.27497 2.17913 2.27907 2.26458C2.28317 2.35277 2.31188 2.44437 2.37888 2.50658C2.44587 2.56742 2.5279 2.60638 2.62087 2.60638Z" fill="#A6A6A6"/>
                                                    <path d="M0.734882 4.43386H1.29748H1.37814C1.26398 4.3197 1.15051 4.20622 1.03635 4.09206V4.65466V4.73532C1.15051 4.62116 1.26398 4.50768 1.37814 4.39352C1.19084 4.39352 1.00353 4.39352 0.815546 4.39352C0.788886 4.39352 0.761542 4.39352 0.734882 4.39352C0.849042 4.50768 0.962518 4.62116 1.07668 4.73532C1.07668 4.54802 1.07668 4.36071 1.07668 4.17272C1.07668 4.14606 1.07668 4.11872 1.07668 4.09206C1.07668 4.00456 1.0384 3.91227 0.976874 3.85007C0.917401 3.79059 0.820331 3.74616 0.734882 3.75026C0.646698 3.75436 0.555097 3.78308 0.492889 3.85007C0.431366 3.91706 0.393085 3.99909 0.393085 4.09206V4.65466V4.73532C0.393085 4.91989 0.549628 5.07712 0.734882 5.07712H1.29748H1.37814C1.56271 5.07712 1.71994 4.92058 1.71994 4.73532C1.71994 4.54802 1.71994 4.36071 1.71994 4.17272C1.71994 4.14606 1.71994 4.11872 1.71994 4.09206C1.71994 3.90749 1.5634 3.75026 1.37814 3.75026C1.19084 3.75026 1.00353 3.75026 0.815546 3.75026C0.788886 3.75026 0.761542 3.75026 0.734882 3.75026C0.647382 3.75026 0.555097 3.78854 0.492889 3.85007C0.433417 3.90954 0.388983 4.00661 0.393085 4.09206C0.397186 4.18024 0.425897 4.27184 0.492889 4.33405C0.559882 4.39557 0.642597 4.43386 0.734882 4.43386Z" fill="#A6A6A6"/>
                                                    <path d="M2.62087 4.75482H2.98796H3.86911H4.93483H5.85563C6.00397 4.75482 6.153 4.75687 6.30134 4.75482H6.30749C6.39499 4.75482 6.48727 4.71654 6.54948 4.65501C6.60895 4.59554 6.65339 4.49847 6.64929 4.41302C6.64518 4.32484 6.61647 4.23324 6.54948 4.17103C6.48249 4.10951 6.40046 4.07122 6.30749 4.07122C6.18513 4.07122 6.06276 4.07122 5.9404 4.07122C5.64645 4.07122 5.35319 4.07122 5.05925 4.07122C4.70378 4.07122 4.34899 4.07122 3.99352 4.07122C3.68659 4.07122 3.37966 4.07122 3.07272 4.07122C2.92438 4.07122 2.77536 4.06917 2.62702 4.07122C2.62497 4.07122 2.62292 4.07122 2.62087 4.07122C2.53337 4.07122 2.44108 4.10951 2.37888 4.17103C2.3194 4.2305 2.27497 4.32757 2.27907 4.41302C2.28317 4.5012 2.31188 4.59281 2.37888 4.65501C2.44587 4.71585 2.5279 4.75482 2.62087 4.75482Z" fill="#A6A6A6"/>
                                                    <path d="M0.734882 6.58229H1.29748H1.37814C1.26398 6.46813 1.15051 6.35466 1.03635 6.2405V6.80309V6.88376C1.15051 6.7696 1.26398 6.65612 1.37814 6.54196C1.19084 6.54196 1.00353 6.54196 0.815546 6.54196C0.788886 6.54196 0.761542 6.54196 0.734882 6.54196C0.849042 6.65612 0.962518 6.7696 1.07668 6.88376C1.07668 6.69645 1.07668 6.50915 1.07668 6.32116C1.07668 6.2945 1.07668 6.26716 1.07668 6.2405C1.07668 6.153 1.0384 6.06071 0.976874 5.9985C0.917401 5.93903 0.820331 5.8946 0.734882 5.8987C0.646698 5.9028 0.555097 5.93151 0.492889 5.9985C0.431366 6.0655 0.393085 6.14753 0.393085 6.2405V6.80309V6.88376C0.393085 7.06833 0.549628 7.22556 0.734882 7.22556H1.29748H1.37814C1.56271 7.22556 1.71994 7.06901 1.71994 6.88376C1.71994 6.69645 1.71994 6.50915 1.71994 6.32116C1.71994 6.2945 1.71994 6.26716 1.71994 6.2405C1.71994 6.05593 1.5634 5.8987 1.37814 5.8987C1.19084 5.8987 1.00353 5.8987 0.815546 5.8987C0.788886 5.8987 0.761542 5.8987 0.734882 5.8987C0.647382 5.8987 0.555097 5.93698 0.492889 5.9985C0.433417 6.05798 0.388983 6.15505 0.393085 6.2405C0.397186 6.32868 0.425897 6.42028 0.492889 6.48249C0.559882 6.54333 0.642597 6.58229 0.734882 6.58229Z" fill="#A6A6A6"/>
                                                    <path d="M2.62087 6.90326H2.98796H3.86911H4.93483H5.85563C6.00397 6.90326 6.153 6.90531 6.30134 6.90326H6.30749C6.39499 6.90326 6.48727 6.86497 6.54948 6.80345C6.60895 6.74398 6.65339 6.64691 6.64929 6.56146C6.64518 6.47327 6.61647 6.38167 6.54948 6.31947C6.48249 6.25794 6.40046 6.21966 6.30749 6.21966C6.18513 6.21966 6.06276 6.21966 5.9404 6.21966C5.64645 6.21966 5.35319 6.21966 5.05925 6.21966C4.70378 6.21966 4.34899 6.21966 3.99352 6.21966C3.68659 6.21966 3.37966 6.21966 3.07272 6.21966C2.92438 6.21966 2.77536 6.21761 2.62702 6.21966C2.62497 6.21966 2.62292 6.21966 2.62087 6.21966C2.53337 6.21966 2.44108 6.25794 2.37888 6.31947C2.3194 6.37894 2.27497 6.47601 2.27907 6.56146C2.28317 6.64964 2.31188 6.74124 2.37888 6.80345C2.44587 6.86429 2.5279 6.90326 2.62087 6.90326Z" fill="#A6A6A6"/>
                                                    </g>
                                                    <defs>
                                                    <clipPath id="clip0_1742_150">
                                                    <rect width="7" height="7" fill="white" transform="translate(0 0.914062)"/>
                                                    </clipPath>
                                                    </defs>
                                                    </svg>
                                                    </button>
                                                </div>
                                            </div>
                                         
                                            <!-- Trip Grid View -->
                                            <div class="nav-bar__search-history--hotitem-wrapper zr-trip-grid-view zr-trip-view active"  id="zr-trip-grid-view">
                                                <!-- Get hot item -->
                                                <?php
                                                $hotItems = (isset($_SESSION['hotItems']))? $_SESSION['hotItems'] : array();
                                                if(count($hotItems) > 0){?>
                                                <ul class="nav-bar__search-history--hotitem-menu ">
                                                    <?php
                                                    $idx = 1;
                                                    foreach($hotItems as $hkey => $hvalue){
                                                        if(file_exists(TOUR_IMAGE_PATH."thumbnail/".$hvalue['TourID'].".jpg") || file_exists(TOUR_IMAGE_PATH."banner/".$hvalue['TourID'].".jpg")) {
                                                            if(file_exists(TOUR_IMAGE_PATH."thumbnail/".$hvalue['TourID'].".jpg")) {
                                                                $imageBackgroundwu	=	TOUR_IMAGE_URL."thumbnail/".$hvalue['TourID'].".jpg";
                                                                $imageBackground	=	"url(".$imageBackgroundwu.") no-repeat left bottom; background-size:cover;";

                                                            } else {
                                                                $imageBackgroundwu	=	TOUR_IMAGE_URL."banner/".$hvalue['TourID'].".jpg";
                                                                $imageBackground	=	"url(".$imageBackgroundwu.") no-repeat left bottom; background-size:cover;";
                                                            }
                                                        } else { // placecholder image
                                                            $imageBackgroundwu	=	IMAGE_URL."thumbplaceholder.jpg";
                                                            $imageBackground	=	"url(".$imageBackgroundwu.") no-repeat left bottom; background-size:cover;";
                                                        }
                                                    ?>   
                                                    <li class="mb-2">
                                                    <a class="flex-column" href="<?=TOUR_URL . $hvalue['TourFriendlyUrl']?>" title="<?=$hvalue['TourName']?>">
                                                    <img src="<?php echo $imageBackgroundwu; ?>" alt="<?php echo $svalue['TourBannerImgAlt']; ?>[]'">
                                                    <div class=" zr-trip-grid-view-list-info">
                                                    <span class="nav-bar__search-history--hotitem-menu-item nav-bar__search-history--hotitem-menu-item-code"><?=strtoupper($hvalue['TourID'])?>
                                                   </span>
                                                    <span class="nav-bar__search-history--hotitem-menu-item"> 
                                                    <?=strtolower($hvalue['TourName'])?></span>
                                                    </div>
                                                    </a></li>
                                                    <?php
                                                        $idx++;
                                                    }
                                                ?>
                                                </ul>
                                                <?php } ?>
                                            </div>
                                            <!-- Trip List View -->
                                            <div class="nav-bar__search-history--hotitem-wrapper zr-trip-view" id="zr-trip-list-view">
                                                <!-- Get hot item -->
                                                <?php
                                                $hotItems = (isset($_SESSION['hotItems']))? $_SESSION['hotItems'] : array();
                                                if(count($hotItems) > 0){?>
                                                <ul class="nav-bar__search-history--hotitem-menu">
                                                    <?php
                                                    $idx = 1;
                                                    foreach($hotItems as $hkey => $hvalue){
                                                        ?>
                                                    <li><a href="<?=TOUR_URL . $hvalue['TourFriendlyUrl']?>" title="<?=$hvalue['TourName']?>">
                                                        <span class="nav-bar__search-history--hotitem-menu-idx"><?=$idx?>.</span> <span
                                                                class="nav-bar__search-history--hotitem-menu-item">[<?=strtoupper($hvalue['TourID'])?>]
                                                                <?=strtolower($hvalue['TourName'])?></span>
                                                    </a></li>
                                                    <?php
                                                        $idx++;
                                                    }
                                                ?>
                                                </ul>
                                                <?php } ?>
                                            </div>
                                        </div>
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
                                        <?php foreach($partialContent['menuRegionList'] as $mkey=>$mvalue){ ?>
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
                                            <?php foreach($partialContent['menuRegionList'] as $mkey=>$mvalue){ ?>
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
 