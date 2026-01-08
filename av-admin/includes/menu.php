<?php
$menuPermissions	=	$users->menuPermissions();

$ViewAPI = false;

if(count(array_intersect($menuPermissions['Tours'],$userData['Permissions']))>0) { $ViewTours	=	true; }
if(count(array_intersect($menuPermissions['Testimonials'],$userData['Permissions']))>0) { $ViewTestimonials	=	true; }
if(count(array_intersect($menuPermissions['Users'],$userData['Permissions']))>0) { $ViewUsers	=	true; }
if(count(array_intersect($menuPermissions['Permissions'],$userData['Permissions']))>0) { $ViewPermissions	=	true; }
if(count(array_intersect($menuPermissions['Currency'],$userData['Permissions']))>0) { $ViewCurrency	=	true; }
if(count(array_intersect($menuPermissions['Discounts'],$userData['Permissions']))>0) { $ViewDiscounts	=	true; }
if(count(array_intersect($menuPermissions['FeaturedActivities'],$userData['Permissions']))>0) { $ViewActivities	=	true; }
if(count(array_intersect($menuPermissions['WebsiteDetails'],$userData['Permissions']))>0) { $ViewWebsiteDetails	=	true; }
if(count(array_intersect($menuPermissions['Redirects'],$userData['Permissions']))>0) { $ViewRedirects	=	true; }
if(count(array_intersect($menuPermissions['Specials'],$userData['Permissions']))>0) { $ViewSpecials	=	true; }
if(count(array_intersect($menuPermissions['Agent'],$userData['Permissions']))>0) { $ViewAgent	=	true; }
if(count(array_intersect($menuPermissions['FeaturedPartner'],$userData['Permissions']))>0) {$ViewFeaturedPartner = true;}
if(count(array_intersect($menuPermissions['Province'],$userData['Permissions']))>0) {$ViewProvince = true;}
if(count(array_intersect($menuPermissions['API'], $userData['Permissions']))>0) {$ViewAPI = true;}
if(count(array_intersect($menuPermissions['DefaultDeposits'],$userData['Permissions']))>0) { $ViewDefaultDeposits	=	true; }
if(count(array_intersect($menuPermissions['FormSubmissions'],$userData['Permissions']))>0) { $ViewFormSubmissions	=	true; }
if(count(array_intersect($menuPermissions['Blogs'],$userData['Permissions']))>0) { $ViewBlogs   =   true; }
if(count(array_intersect($menuPermissions['NewsletterSubscribers'],$userData['Permissions']))>0) { $ViewNewsletterSubscribers = true; }
if(count(array_intersect($menuPermissions['TermsAndConditions'],$userData['Permissions']))>0) { $ViewTermsAndConditions = true; }
if(count(array_intersect($menuPermissions['ProcessPayment'],$userData['Permissions']))>0) { $ViewProcessPayments    =   true; }
if(count(array_intersect($menuPermissions['Promotions'],$userData['Permissions']))>0) { $ViewPromotions =   true; }
if(count(array_intersect($menuPermissions['Tawk'],$userData['Permissions']))>0) { $ViewTawk =   true; }
if(count(array_intersect($menuPermissions['Bookings'],$userData['Permissions']))>0) { $ViewBookings =   true; }


if($ViewTours) { $ViewToursMenu	=	true; } 
if($ViewUsers || $ViewPermissions) { $ViewUserPermissionMenu	=	true; }
if($ViewDiscounts || $ViewActivities || $ViewSpecials || $ViewAPI) { $ViewMisc	=	true; }
if($ViewAgent) { $ViewAgentPortal	=	true; }

?>

<div class="topnav" id="myTopnav">
  <a href="./" <?php if($pageName=="home") echo 'class="active"';?>>Home</a>
  
  <?php if($ViewToursMenu) { ?>
  <div class="dropdown<?php if($pageName=="tours") echo ' active';?>">
    <button class="dropbtn">Tour Details
      <i class="fa fa-caret-down"></i>
    </button>
    <div class="dropdown-content">
      <?php if($ViewTours) { ?><a href="tours">View Tours</a><?php } ?>
      <?php if($ViewTours) { ?><a href="regions">View Regions</a><?php } ?>
      <?php if($ViewTours) { ?><a href="destinations">View Destinations</a><?php } ?>
      <?php if($ViewTours) { ?><a href="province">View Province</a><?php } ?>
      <?php if($ViewTours) { ?><a href="places">View Places</a><?php } ?>
      <?php if($ViewTours) { ?><a href="keywords">View Keywords</a><?php } ?>
      <?php if($ViewTours) { ?><a href="keywordslocations">View Custom Keywords Location Landing Pages</a><?php } ?>
      <?php if($ViewTours) { ?><a href="hotels">View Hotels</a><?php } ?>
      <?php if($ViewTours) { ?><a href="featured-tours">View Featured Tours</a><?php } ?>
      <?php if($ViewTours) { ?><a href="search-popular-tours">View On Search Popular Tours</a><?php } ?>
	  <?php /* if ($ViewTours) { ?><a href="standalone-landing-pages">View Standalone Landing Pages</a><?php } */ ?>
    </div>
  </div>
  <?php } ?>
  <?php if($ViewCurrency) { ?><a href="currencies" <?php if($pageName=="currencies") echo 'class="active"';?>>Currency</a><?php } ?>
  <?php if($ViewTestimonials) { ?><a href="testimonials" <?php if($pageName=="testimonials") echo 'class="active"';?>>Testimonials</a><?php } ?>
  <?php if($ViewWebsiteDetails) { ?><a href="website-details" <?php if($pageName=="website-details") echo 'class="active"';?>>Website Details</a><?php } ?>
  <?php if($ViewRedirects) { ?><a href="redirects" <?php if($pageName=="redirects") echo 'class="active"';?>>Redirects</a><?php } ?>
  
  <div class="dropdown<?php if($pageName=="discounts" || $pageName=="featured-activities") echo ' active';?>">
    <button class="dropbtn">Misc
      <i class="fa fa-caret-down"></i>
    </button>
    <div class="dropdown-content">
		
	  <?php if($ViewBookings) { ?><a href="list-bookings">View Online Bookings</a><?php } ?>
      <?php if($ViewDiscounts) { ?><a href="discounts">View Discounts</a><?php } ?>
	  <?php if($ViewDefaultDeposits) { ?><a href="deposits">View Default &amp; Sales Deposits</a><?php } ?>
      <?php if($ViewActivities) { ?><a href="featured-activities">View Featured Activities</a><?php } ?>
      <?php if($ViewSpecials) { ?><a href="specials">View Specials</a><?php } ?>
      <?php if($ViewFeaturedPartner) {?><a href="featured-partner">View Featured Partner</a><?php } ?>
      <?php if($ViewAPI) {?><a href="export-tour-csv">Export Tour CSV</a><?php } ?>
	  <?php if($ViewWebsiteDetails) { ?><a href="search-keyword-exception">View Search Keyword Exceptions</a><?php } ?>
	  <?php if($ViewFormSubmissions) { ?><a href="form-submissions">View Form Submissions</a><?php } ?>
	  <?php if($ViewBlogs) { ?><a href="blogs">View Blogs</a><?php } ?>
      <?php if($ViewNewsletterSubscribers) { ?><a href="newsletter-subscribers">View Newsletter Subscribers</a><?php } ?>
      <?php if($ViewTermsAndConditions) { ?><a href="terms-and-conditions">View Terms and Conditions</a><?php } ?>
      <?php if($ViewPromotions) { ?><a href="promotions">View Promotions</a><?php } ?>
      <!-- <?php if($ViewTawk) { ?><a href="tawk">View Tawk</a><?php } ?> -->
    </div>
  </div>


  <?php if($ViewAgentPortal) { ?>
    <div class="dropdown<?php if($pageName=="agents" || $pageName=="local-contacts" || $pageName=="agent-deals" || $pageName=="agent-flyer-materials" || $pageName=="agent-video") echo ' active';?>">
    <button class="dropbtn">Staff / Agents
      <i class="fa fa-caret-down"></i>
    </button>
    <div class="dropdown-content">
      <?php if($ViewAgent) { ?><a href="agents">View Agents</a><?php } ?>
      <?php if($ViewAgent) { ?><a href="local-contacts">View Staff/Local Contacts</a><?php } ?>
      <?php if($ViewAgent) { ?><a href="agent-deals">View Agent Deals</a><?php } ?>
      <?php if($ViewAgent) { ?><a href="agent-flyer-materials">View Agent Flyers</a><?php } ?>
      <?php if($ViewAgent) { ?><a href="agent-video">View Agent Videos</a><?php } ?>
      <?php if($ViewAgent) { ?><a href="agent-gallery">View Agent Gallery</a><?php } ?>
      <?php if($ViewAgent) { ?><a href="agent-webinar-recordings">View Agent Happy Hour Series</a><?php } ?>
      <?php if($ViewAgent) { ?><a href="agent-training-resources">View Agent Training Resources</a><?php } ?>
    </div>  
  </div>
  <?php } ?>


  <?php if($ViewUserPermissionMenu) { ?>
    <div class="dropdown<?php if($pageName=="users" || $pageName=="permissions") echo ' active';?>">
    <button class="dropbtn">Users
      <i class="fa fa-caret-down"></i>
    </button>
    <div class="dropdown-content">
      <?php if($ViewUsers) { ?><a href="users">View Users</a><?php } ?>
      <?php if($ViewPermissions) { ?><a href="permissions">View Permissions</a><?php } ?>
    </div>  
  </div>
  <?php } ?>

  <?php if($ViewProcessPayments) { ?><a href="tour-payment" <?php if($pageName=="tour-payment") echo 'class="active"';?>>Process Payments</a><?php } ?>

  
  <a href="javascript:void(0);" style="font-size:15px;" class="icon" onclick="menu()">&#9776;</a>
</div>