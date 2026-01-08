<?php
   $sectiondata =   loadPageData('home');
   $footerdata = loadPageData('footer');
   // Page Head Call   
   loadThemePartial('head-sec', $pageContent['setting']);
   //Body Start
?>
<link rel="stylesheet" href="<?php echo laodThemeCssFile('prism.css') ?>">
<link href="https://unpkg.com/maplibre-gl@1.15.2/dist/maplibre-gl.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<?php 
   loadThemePartial('body-start');
   // Navbar Start
   $headerdata = loadPageData('header');  
   loadThemePartial('header-sec', $pageContent, $headerdata);
   // Navbar End
?>
<section class="hero-banner zr-home-banner">
   <div class="hero-slider-container owl-carousel visible" id="hero-slider">
      <?php foreach ($sectiondata['slider'] as $slide) { ?>
      <div class="hero-slide animateBackground" style="background-image: url('<?php echo renderThemeImage($slide['slider_image']); ?>');">
         <div class="hero-content">
            <div class="zr-hero-content-details text-center">
               <h1><?php echo htmlspecialchars($slide['title'] ); ?></h1>
               <p><?php echo htmlspecialchars($slide['subtitle'] ); ?></p>
               <a href="<?php echo htmlspecialchars($slide['region_link'] ); ?>"
                  class="hero-link zr-btn-border zr-border-btn-hover"><?php echo htmlspecialchars($slide['button_title'] ); ?></a>
            </div>
         </div>
      </div>
      <?php } ?>
   </div>
  
   <div class="banner-form">
      <form action="<?php echo LINK_SEARCH;?>" method="get" class="d-flex gap-4 align-items-end ">
         <div class="form-group">
            <label for="zr-want-to-go">Where do you want to go? </label>
            <div class="zr-custom-select">
               <select id="zr-want-to-go" placeholder="Where do you want to go?" name="destination">
                  <option value="Destination" >Where do you want to go?</option>
                  <?php foreach ($pageContent["destinations"] as $dkey => $dvalue) { ?>
                  <option value="<?php echo $dvalue["DestinationName"]; ?>" <?php if (isset($_GET["destination"]) && $_GET["destination"] == $dvalue["DestinationName"]) { echo "selected"; } ?>><?php echo $dvalue["DestinationName"]; ?></option>
                  <?php } ?>
               </select>
            </div>
         </div>
         <div class="form-group">
            <label for="zr-experience-select">What do you want to experience?</label>
            <div class="zr-custom-select">
            <select id="zr-experience-select" placeholder="What do you want to experience?" name="waysToTravel">

            </select>
            </div>
         </div>
         <button type="submit" id="zr-find-trip" class="btn zr-custom-btn zr-custom-btn-hover hover-slide-right">
            <span class="zr-btn-text"> Find Trips</span></button>
      </form>
   </div>
</section>
<?php  
   // About Section Call Start
   loadThemePartial('about-sec', '', $sectiondata);
   // About Section Call End
   // Service Section Start
?>
<section class="zr-receive fade-in lazy-background"  style="background-image: url('data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=');" data-bg="<?php echo renderThemeImage($sectiondata['service']['back_image']); ?>">
   <div class="container">
      <div class="row">
         <div class="col-xl-6 col-lg-7 align-self-center order-2 order-lg-1">
            <h2 class="zr-main-heading"><?php echo $sectiondata['service']['title']; ?></h2>
            <div class="pt-4">
               <?php foreach ($sectiondata['service']['items'] as $service) { ?>
               <div class="zr-receive-point d-flex gap-3">
                  <div class="zr-receive-icon">
                     <img class="lazy" src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="<?php echo renderThemeImage($service['icon_link']); ?>" alt="Benefit icon">
                  </div>
                  <div class="zr-receive-list-text">
                     <h3 class="mb-1"><?php echo htmlspecialchars($service['title'] ); ?></h3>
                     <p><?php echo htmlspecialchars($service['description'] ); ?></p>
                  </div>
               </div>
               <?php } ?>

            </div>
         </div>
         <div class="col-xl-6 col-lg-5 order-1 order-lg-2">
            <div class="zr-about-images position-relative justify-content-end d-flex">
               <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="<?php echo renderThemeImage($sectiondata['service']['sec_image']); ?>" alt="A walking trail in a forest"
                  class="zr-bg-image lazy">
               <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="<?php echo renderThemeImage($sectiondata['service']['sec_image2']); ?>" alt="An elderly couple on vacation"
                  class="zr-overlay-image lazy">
            </div>
         </div>
      </div>
   </div>
</section>
<?php  
// Service Section ends
// Feedback Section Start
   loadThemePartial('feedback-sec', $pageContent["testimonials"], $sectiondata);
// Feedback Section End
// map starts
?>
<section class="fade-in zr-maping lazy-background" style="background-image: url('data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=');" data-bg="<?php echo renderThemeImage($sectiondata['featured_map']['back_image']); ?>">
   <div class="container">
      <p class="zr-subheading  mb-0 text-center"><?php echo $sectiondata['featured_map']['title']; ?></p>
      <h2 class="zr-main-heading text-center"><?php echo $sectiondata['featured_map']['subtitle']; ?></h2>
      <div class="tabs-container">
         <div class="tabs">
            <span class="tab active-tab" onclick="showCountry('canada')">Canada & Alaska</span>
            <span class="tab" onclick="showCountry('united_states')">United States</span>
            <span class="tab" onclick="showCountry('australia')">Australia</span>
            <span class="tab" onclick="showCountry('new_zealand')">New Zealand</span>
            <span class="tab" onclick="showCountry('south_pacific')">South Pacific Islands</span>
         </div>
         <div class="tab-content">
            <div class="tab-pane fade show active" id="canada" role="tabpanel" aria-labelledby="canada-tab">
               <div class="d-flex justify-content-center align-items-center gap-3 flex-wrap">
                  <div class="button-container">
                     <span id="country-button" class="button active-button" onclick="showData('states')">Provinces</span>
                     <span class="button" onclick="showData('cities')">Cities</span>
                     <span class="button" onclick="showData('sights')">Sights</span>
                  </div>
               </div>
               <div id="map" class="map mx-auto"></div>
            </div>
         </div>
      </div>
</section>
<?php  
// Map ends
// Newsletter starts
loadThemePartial('newsletter-sec', '', $sectiondata); 
// Newsletter Ends
// trending starts
   if (count($pageContent['featuredTours']) > 0) {
?>
<section class="zr-trending fade-in">
   <div class="container">
      <p class="zr-subheading text-center mb-0"><?php echo $sectiondata['feature_trips']['title']; ?></p>
      <h2 class="zr-main-heading text-center mb-4"><?php echo $sectiondata['feature_trips']['subtitle']; ?></h2>
      <div class="row g-3 zr-justify-content-center zr-trending-owl-carousel" id="featuredToursContainer">
         <?php
            foreach ($pageContent['featuredTours'] as $skey => $svalue) {
         ?>
            <div class="item col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-sm-6 mb-2 mb-lg-0">
               <?php  
                  loadTourBox('tourBox', $skey, $svalue, $footerdata);    
               ?>
            </div>
         <?php
            }
         ?>
      </div>
      <div class="text-center">
      <button id="showMoreBtn" class="mx-auto mt-5 btn zr-custom-btn zr-custom-btn-hover hover-slide-right" style="display: none;">
         <span class="zr-btn-text">Show More</span></button>

      <a href="<?php echo DOMAIN_NAME.'/'.$pageContent['keywordPageurl']; ?>" class="mx-auto mt-5 btn zr-custom-btn hover-slide-right zr-custom-btn-hover">
         <span class="zr-btn-text">See All Small Group Tours</span></a>
      </div>

   </div>
</section>
<?php
   } 
// trending Ends
// Feature starts
?>
<section class=" zr-featured fade-in">
   <div class="zr-featured-bg">
      <img class="lazy" src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="<?php echo renderThemeImage($sectiondata['popular_trips']['back_image']); ?>" alt="Scenic travel destination">
   </div>
   <div class="container">
   <p class="zr-subheading text-white text-center"><?php echo $sectiondata['popular_trips']['subtitle']; ?></p>
      <h2 class="zr-main-heading text-white text-center"><?php echo $sectiondata['popular_trips']['title']; ?></h2>
      
      <ul class="nav nav-pills zr-featured-nav-tabs  " id="zr-featuredTabs" role="tablist">
         <li class="nav-item" role="presentation">
            <button class="nav-link active" id="tab-01-tab" data-bs-toggle="pill" data-bs-target="#tab-01" type="button"
               role="tab" aria-controls="tab-01" aria-selected="true">Canada & Alaska</button>
         </li>
         <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-02-tab" data-bs-toggle="pill" data-bs-target="#tab-02" type="button"
               role="tab" aria-controls="tab-02" aria-selected="false">United States</button>
         </li>
         <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-03-tab" data-bs-toggle="pill" data-bs-target="#tab-03" type="button"
               role="tab" aria-controls="tab-03" aria-selected="false">Australia</button>
         </li>
         <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-04-tab" data-bs-toggle="pill" data-bs-target="#tab-04" type="button"
               role="tab" aria-controls="tab-04" aria-selected="false">New Zealand</button>
         </li>
         <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-05-tab" data-bs-toggle="pill" data-bs-target="#tab-05" type="button"
               role="tab" aria-controls="tab-05" aria-selected="false">South Pacific</button>
         </li>
      </ul>
      <div class="tab-content" id="zr-featuredTabsContent">
         <div class="tab-pane fade show active" id="tab-01" role="tabpanel" aria-labelledby="tab-01-tab">
            <div class="row g-3 zr-justify-content-center">
               <?php
                  if (count($pageContent['regionTours']['Canada']) > 0) {
                  $tours = array_slice($pageContent['regionTours']['Canada'], 0, 8);
                  foreach ($tours as $skey => $svalue) {
               ?>
               <div class="item col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-sm-6 mb-2 mb-lg-0">
                  <?php loadTourBox('tourBox', $skey, $svalue, $footerdata);?>
               </div>
               <?php
                  }
                  }
               ?>
            </div>
            <div class="text-center">
                  <a href="/search?region=Canada+and+Alaska&destination=&tripStyle=Independent&waysToTravel=&availability=" class="mx-auto mt-5 btn zr-custom-btn hover-slide-right zr-custom-btn-hover"><span class="zr-btn-text">Explore More Tours</span></a>
            </div>            
         </div>
         <div class="tab-pane fade" id="tab-02" role="tabpanel" aria-labelledby="tab-02-tab">
            <div class="row g-3 zr-justify-content-center">
               <?php
                  if (count($pageContent['regionTours']['United States']) > 0) {
                  $tours = array_slice($pageContent['regionTours']['United States'], 0, 8);
                  foreach ($tours as $skey => $svalue) {
               ?>
               <div class="item col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-sm-6 mb-2 mb-lg-0">
                  <?php loadTourBox('tourBox', $skey, $svalue, $footerdata);?>
               </div>
               <?php
                  }
                  }
               ?>
            </div>
            <div class="text-center">
                  <a href="/search?region=United%20States&destination=&tripStyle=Independent&waysToTravel=&availability=" class="mx-auto mt-5 btn zr-custom-btn hover-slide-right zr-custom-btn-hover"><span class="zr-btn-text">Explore More Tours</span></a>
            </div>
         </div>
         <div class="tab-pane fade" id="tab-03" role="tabpanel" aria-labelledby="tab-03-tab">
            <div class="row g-3 zr-justify-content-center">
               <?php
                  if (count($pageContent['regionTours']['Australia']) > 0) {
                  $tours = array_slice($pageContent['regionTours']['Australia'], 0, 8);
                  foreach ($tours as $skey => $svalue) {
               ?>
               <div class="item col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-sm-6 mb-2 mb-lg-0">
                  <?php loadTourBox('tourBox', $skey, $svalue, $footerdata);?>
               </div>
               <?php
                  }
                  }
               ?>
            </div>
            <div class="text-center">
                  <a href="/search?region=Australia&destination=&tripStyle=Independent&waysToTravel=&availability=" class="mx-auto mt-5 btn zr-custom-btn hover-slide-right zr-custom-btn-hover"><span class="zr-btn-text">Explore More Tours</span></a>
            </div>
         </div>
         <div class="tab-pane fade" id="tab-04" role="tabpanel" aria-labelledby="tab-04-tab">
            <div class="row g-3 zr-justify-content-center">
               <?php
                  if (count($pageContent['regionTours']['New Zealand']) > 0) {
                  $tours = array_slice($pageContent['regionTours']['New Zealand'], 0, 8);
                  foreach ($tours as $skey => $svalue) {
               ?>
               <div class="item col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-sm-6 mb-2 mb-lg-0">
                  <?php loadTourBox('tourBox', $skey, $svalue, $footerdata);?>
               </div>
               <?php
                  }
                  }
               ?>
            </div>
            <div class="text-center">
               <a href="/search?region=New%20Zealand&destination=&tripStyle=Independent&waysToTravel=&availability=" class="mx-auto mt-5 btn zr-custom-btn hover-slide-right zr-custom-btn-hover"><span class="zr-btn-text">Explore More Tours</span></a>
            </div>
         </div>
         <div class="tab-pane fade" id="tab-05" role="tabpanel" aria-labelledby="tab-05-tab">
            <div class="row g-3 zr-justify-content-center">
               <?php
                  if (count($pageContent['regionTours']['South Pacific Islands']) > 0) {
                  $tours = array_slice($pageContent['regionTours']['South Pacific Islands'], 0, 8);
                  foreach ($tours as $skey => $svalue) {
               ?>
               <div class="item col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-sm-6 mb-2 mb-lg-0">
                  <?php loadTourBox('tourBox', $skey, $svalue, $footerdata);?>
               </div>
               <?php
                  }
                  }
               ?>
            </div>
            <div class="text-center">
                  <a href="/search?region=South%20Pacific%20Islands&destination=&tripStyle=Independent&waysToTravel=&availability=" class="mx-auto mt-5 btn zr-custom-btn hover-slide-right zr-custom-btn-hover"><span class="zr-btn-text">Explore More Tours</span></a>
            </div>
         </div>
      </div>
   </div>
</section>
<?php  
// Feature ends
// Travel Specialist starts 
?>
<section class="zr-specialist fade-in lazy-background" style="background-image: url('data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=');" data-bg="<?php echo renderThemeImage($sectiondata['travel_specialist']['back_image']); ?>">
   <div class="container">
      <h2 class="zr-main-heading text-center"><?php echo $sectiondata['travel_specialist']['title']; ?></h2>
      <p class="zr-description text-center"><?php echo $sectiondata['travel_specialist']['subtitle']; ?></p>
      <?php  if (count($pageContent['staffList']) > 0) { ?>
      <div class="owl-carousel owl-theme zr-owl-carousel zr-specialist-owl-carousel">
         <?php
           
            foreach ($pageContent['staffList'] as  $svalue) { 
            if($svalue['Position']=="Travel Sales Specialist"  ||  
               $svalue['Position']=="Group Sales Specialist" || 
               $svalue['Position']=="Operations Manager" || 
               $svalue['Position']=="FIT Operations" || 
               $svalue['Position']=="Senior Lead of Group Operations"
               ){
         ?>
         <div class="item">
            <div class="zr-specialist-detail">
               <div class="zr-specialist-img">
                  <img class="lazy" src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" alt="Profile image of specialist" data-src="<?php echo 'images/'.$svalue['ImageUrl']; ?>" />
               </div>
               <div class="detail-text zr-specialist-height">
                  <h3><?php echo $svalue['Name']; ?></h3>
                  <h4><?php echo $svalue['Position']; ?></h4>
                  <p class="zr-description"><?php  echo implode(' ', array_slice(explode(' ', strip_tags($svalue['Content'])), 0, 24)) . '...'; ?>
                  <a href="<?php echo LINK_DESTINATION_EXPERTS; ?>#expert-<?php echo strtolower(str_replace(' ', '-', $svalue['Name'])); ?>">Read More</a>
                  </p>
               </div>
            </div>
         </div>
         <?php
            }
            }
         ?>
      </div>
   <?php  
   }
   ?>
   </div>
</section>
<?php  
// Travel Specialist Ends
// Blog Section Starts
   loadThemePartial('blog-sec', $pageContent['blogs'], $sectiondata);
// Blog Section Ends
// Partners Starts 
   loadThemePartial('partners-sec', $pageContent['featuredPartners'], $sectiondata);
// Partners Ends
// Contact Us Starts
   loadThemePartial('contact-us-sec', '', $footerdata);
// Contact Us Ends
// Modal Group Starts
   loadThemePartial("modal-group");
// Modal Group Ends
// Footer Section Starts
$footcontent = [
   'menuRegionList' => $pageContent['menuRegionList'],
   'setting' => $pageContent['setting'],
];
loadThemePartial("footer-sec", $footcontent, $footerdata); 
// Footer Section Ends
?>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>

         document.addEventListener('DOMContentLoaded', () => {
         const items = document.querySelectorAll('#featuredToursContainer .item');
         const showMoreBtn = document.getElementById('showMoreBtn');
         const itemsPerPage = 8;
         let visibleCount = 0;

         // Check if there are more than itemsPerPage
         if (items.length > itemsPerPage) {
            showMoreBtn.style.display = 'inline-block'; // Show the button only if there are more than 8 items
         }

         // Show the initial set of items
         const showItems = (count) => {
            for (let i = visibleCount; i < visibleCount + count && i < items.length; i++) {
                  items[i].classList.add('visible');
            }
            visibleCount += count;
            setTrendingHeights();
         };

         // Initially show the first set
         showItems(itemsPerPage);

         // Add event listener to the button
         showMoreBtn.addEventListener('click', () => {
            showItems(itemsPerPage);
            if (visibleCount >= items.length) {
                  showMoreBtn.style.display = 'none'; // Hide the button when all items are visible
            }
         });
      });

    var keywordListPerDestination = <?php echo json_encode($pageContent["getDestinationRegionAvailableNew"]["Search"]); ?>;

    $(document).ready(function () {
      $('select#zr-experience-select').append(`<option value="Ways to Travel">What do you want to experience?</option>`);
      $('select#zr-experience-select').append(`<option value="Ways to Travel">Show all trip types</option>`);
      $.each(keywordListPerDestination['Rockies'], function(key, value) {
            $('select#zr-experience-select').append(`<option value="${value['KeywordName']}">${value['KeywordName']}</option>`);
      });
      //$('#zr-experience-select').trigger('chosen:updated');

      $('select#zr-want-to-go').on('change',function() {
         $('#zr-experience-select').next('.select2-container').addClass('zn-loadforrsec');
         setTimeout(() => {
            $('#zr-experience-select').next('.select2-container').removeClass('zn-loadforrsec');
         }, 1500);
         $('select#zr-experience-select').find('option').remove();
         $('select#zr-experience-select').append(`<option value="Ways to Travel">What do you want to experience?</option>`);
         $('select#zr-experience-select').append(`<option value="Ways to Travel">Show all trip types</option>`);
         $.each(keywordListPerDestination[$(this).val()], function(key, value) {
            $('select#zr-experience-select').append(`<option value="${value['KeywordName']}">${value['KeywordName']}</option>`);
         });
      //   $('#zr-experience-select').trigger('chosen:updated');
      });




      var config = {
      '#zr-want-to-go' : {},
      '#zr-experience-select' : {}
      }
      for (var selector in config) {
      //   $(selector).chosen(config[selector]);
      }

      $('#zr-want-to-go').select2();
      $('#zr-experience-select').select2();

    });

   $("#hero-slider").owlCarousel({
      items: 1,
      loop: true,
      autoplay: true,
      autoplayTimeout: 5000,
      dots: false,
      nav: false,
      animateIn: 'fadeIn',
      animateOut: 'fadeOut',
      smartSpeed: 1000
   });

   window.addEventListener("scroll", function () {
      const heroSlider = document.querySelector(".hero-slider-container");
      const scrollPosition = window.scrollY;
      // Adjust the scale factor as needed, e.g., 1 + scrollPosition / 1000
      const scaleFactor = 1 + scrollPosition / 4000;
      // Apply the scale to the background image using `transform`
      heroSlider.style.backgroundSize = `${100 * scaleFactor}% auto`;
   });


//   Our Specialist
   $('.zr-specialist-owl-carousel ').owlCarousel({
      loop: true,
      margin: 16,
      nav: true,
      autoplay: false,
      autoplayTimeout: 3000,
      autoplayHoverPause: false,
      dots: false,
      responsive: {
         0: {
            items: 1
         },
         600: {
            items: 2
         },

         1000: {
            items: 3
         },
         1400: {
            items: 4
         }
      }
   })

// Feedback Quotes
   $('.zr-feedback-owl-carousel').owlCarousel({
      loop: true,
      margin: 30,
      autoplay: true,
      autoplayTimeout: 3000,
      autoplayHoverPause: false,
      dots: false,
      nav: false,
      responsive: {
         0: {
            items: 1
         },
         1000: {
            items: 1
         }
      }
   })

//   Our Partners
   $('.zr-partner-owl-carousel ').owlCarousel({
      loop: true,
      margin: 30,
      nav: false,
      autoplay: false,
      autoplayTimeout: 3000,
      autoplayHoverPause: false,
      dots: true,
      responsive: {
         0: {
            items: 2
         },
         500: {
            items: 4
         },
         1000: {
            items: 5
         },
         1400: {
            items: 7
         }
      }
   })
   
</script>


<script src="<?php echo laodThemeJsFile('prism.js') ?>" type="text/javascript" charset="utf-8"></script>

<link href="https://api.mapbox.com/mapbox-gl-js/v3.7.0/mapbox-gl.css" rel="stylesheet">
<script src="https://api.mapbox.com/mapbox-gl-js/v3.7.0/mapbox-gl.js"></script>
<script src="https://unpkg.com/maplibre-gl@1.15.2/dist/maplibre-gl.js"></script>
<?php
// Assuming $pageContent['getRegionCoordinates'] is already defined
$pageContent1 = json_encode($pageContent['getRegionCoordinates']);
?>

<script>
  maplibregl.accessToken = 'pk.eyJ1Ijoic2FyYWJ6aW5yZWV0IiwiYSI6ImNtMzk2N291cDBvOHUya29neWpwbjQ2dmMifQ.v7Pg6NMvb75QpDHnUgADcw';

  const map = new maplibregl.Map({
    container: 'map',
    style: 'mapbox://styles/sarabzinreet/cm39y8sba001101pn3dkf10do',
    center: [-85.45135, 61.58309], // Default center on Canada
    zoom: 2.5,
    scrollZoom: false,
    pitch: 10, 
  });

  map.addControl(new maplibregl.NavigationControl(), 'top-right');
  
  const partialContent1 = <?php echo $pageContent1 ; ?>;

  const countryData = {};
  for (const country in partialContent1) {
    let formattedCountry = country.replace(/\s+/g, '_').toLowerCase(); // Default format

    if (formattedCountry === 'canada_and_alaska') {
      formattedCountry = 'canada';
    } else if (formattedCountry === 'south_pacific_islands') {
      formattedCountry = 'south_pacific';
    }

    const countryDataContent = partialContent1[country];
    const regionCoordinates = JSON.parse(countryDataContent.regionCoordinates);
    const provinces = countryDataContent.provinces;

    countryData[formattedCountry] = {
      center: regionCoordinates,
      zoom: 3.2, // Default zoom level
      statesData: {
        type: "FeatureCollection",
        features: []
      },
      citiesData: {
        type: "FeatureCollection",
        features: []
      },
      sightsData: {
        type: "FeatureCollection",
        features: []
      }
    };
    for (const province in provinces) {
      const provinceData = provinces[province];
      
      if (provinceData.provinceCoordinates) {
        countryData[formattedCountry].statesData.features.push({
          type: "Feature",
          geometry: {
            type: "Point",
            coordinates: JSON.parse(provinceData.provinceCoordinates)
          },
          properties: {
            name: province
          }
        });
      }

      provinceData.places.forEach(place => {
        let coordinates = null;
         try {
            coordinates = JSON.parse(place.placeCoordinates);
         } catch (e) {
            console.error("Invalid coordinates:", place.placeCoordinates); 
            return; 
         }

         if (coordinates) {
            countryData[formattedCountry].sightsData.features.push({
               type: "Feature",
               geometry: {
               type: "Point",
               coordinates: coordinates,
               },
               properties: {
               name: place.placeName
               }
            });
         }
         });


         provinceData.cities.forEach(city => {

         let coordinates = null;
         try {
            coordinates = JSON.parse(city.cityCoordinates);
         } catch (e) {
            console.error("Invalid coordinates:", city.cityCoordinates);
            return;
         }

         if (coordinates) {
            countryData[formattedCountry].citiesData.features.push({
               type: "Feature",
               geometry: {
               type: "Point",
               coordinates: coordinates,
               },
               properties: {
               name: city.cityName
               }
            });
         }
         });

      provinceData.cities.forEach(city => {
        countryData[formattedCountry].citiesData.features.push({
          type: "Feature",
          geometry: {
            type: "Point",
            coordinates: JSON.parse(city.cityCoordinates)
          },
          properties: {
            name: city.cityName
          }
        });
      });
    }
  }
  
  map.on('load', function () {
    map.addSource('locations', { type: 'geojson', data: countryData.canada.statesData });
    
    // States Layer
    map.addLayer({
      id: 'red-circle',
      type: 'circle',
      source: 'locations',
      paint: {
        'circle-radius': 5.5,
        'circle-color': '#FF0000',
        'circle-blur': 0.3
      }
    });


    // State Labels Layer
    map.addLayer({
      id: 'state-labels',
      type: 'symbol',
      source: 'locations',
      layout: {
        'text-field': ['get', 'name'],
        'text-font': ['Open Sans Bold', 'Arial Unicode MS Bold'],
        'text-size': 12,
        'text-offset': [0.7, 0],
        'text-anchor': 'left'
      },
      paint: {
        'text-color': '#000000',
        'text-halo-color': '#FFFFFF',
        'text-halo-width': 2,
        'text-halo-blur': 1
      }
    });

    map.on('click', 'state-labels', (e) => {
      let stateName = e.features[0].properties.name;
      stateName = stateName.toLowerCase().replace(/[\s/,]+/g, '-');

      const type = document.querySelector('.active-button').getAttribute('onclick').match(/'([^']+)'/)[1];
      let customLink;

      if (type === 'cities') {
        customLink = `<?php echo LINK_SEARCH_PLACE; ?>${encodeURIComponent(stateName)}`;
      } else if (type === 'sights') {
        customLink = `<?php echo DESTINATION_URL; ?>${encodeURIComponent(stateName)}`;
      } else {
        customLink = `<?php echo PROVINCE_URL; ?>${encodeURIComponent(stateName)}`;
      }
      
      window.location.href = customLink;
    });

    map.on('mouseenter', 'red-circle', () => {
      map.getCanvas().style.cursor = 'pointer';
    });

    map.on('mouseleave', 'red-circle', () => {
      map.getCanvas().style.cursor = '';
    });

    map.on('mouseenter', 'state-labels', () => {
      map.getCanvas().style.cursor = 'pointer';
    });

    map.on('mouseleave', 'state-labels', () => {
      map.getCanvas().style.cursor = '';
    });

    document.querySelectorAll('.tabs .tab')[0].classList.add('active-tab');
  });

  function showCountry(country) {
    const countryInfo = countryData[country];
    const bbox = getBoundingBox(countryInfo.statesData.features);
    const defaultType = countryInfo.statesData.features.length > 0
      ? 'states'
      : (countryInfo.citiesData.features.length > 0 ? 'cities' : (countryInfo.sightsData.features.length > 0 ? 'sights' : null));

    if (!defaultType) {
      console.error("No data available for this country.");
      return;
    }

    map.fitBounds(bbox, { padding: 50, maxZoom: countryInfo.zoom });
    map.getSource('locations').setData(countryInfo[`${defaultType}Data`]);

    document.querySelectorAll('.tab').forEach(tab => tab.classList.remove('active-tab'));
    document.querySelector(`.tab[onclick="showCountry('${country}')"]`).classList.add('active-tab');
    showData(defaultType);

    ['states', 'cities', 'sights'].forEach((type, index) => {
      document.querySelector(`.button-container .button:nth-child(${index + 1})`).classList.toggle('hidden', countryInfo[`${type}Data`].features.length === 0);
    });
    const countryButton = document.getElementById('country-button');
    if (country === 'canada') {
      countryButton.textContent = 'Provinces';
    } else {
      countryButton.textContent = 'States';
    }
  }

  function showData(type) {
    const country = document.querySelector('.active-tab').getAttribute('onclick').match(/'([^']+)'/)[1];
    const countryInfo = countryData[country];
    let data;

    if (type === 'cities') {
      data = countryInfo.citiesData;
    } else if (type === 'sights') {
      data = countryInfo.sightsData;
      
      // Check if the country is south_pacific and type is sights
      if (country === 'south_pacific') {
        // Center the map to the specific coordinates
        map.setCenter([180.02105, -17.49095]);
        map.setZoom(countryInfo.zoom); // Set the zoom level if needed
        return; // Exit the function early since we don't need to fit bounds
      }
    } else {
      data = countryInfo.statesData;
    }
    
    const bbox = getBoundingBox(data.features);
    map.fitBounds(bbox, {
      padding: 50,
      maxZoom: countryInfo.zoom,
    });
    map.getSource('locations').setData(data);

    document.querySelectorAll('.button').forEach(button => button.classList.remove('active-button'));
    document.querySelector(`.button[onclick="showData('${type}')"]`).classList.add('active-button');
  }

  function getBoundingBox(features) {
    let minLng = Infinity, minLat = Infinity, maxLng = -Infinity, maxLat = -Infinity;

    features.forEach(feature => {
      const coords = feature.geometry.coordinates;
      const [lng, lat] = coords;

      minLng = Math.min(minLng, lng);
      minLat = Math.min(minLat, lat);
      maxLng = Math.max(maxLng, lng);
      maxLat = Math.max(maxLat, lat);
    });

    if (minLng === Infinity || minLat === Infinity || maxLng === -Infinity || maxLat === -Infinity) {
      return [[-180, -90], [180, 90]]; // Default bounding box
    }

    return [[minLng, minLat], [maxLng, maxLat]];
  }

  // Wait for the page to fully load
window.addEventListener('load', () => {
   setTimeout(() => {
       const elements = document.getElementsByClassName('zr-map-active');
       if (elements.length > 0) {
           elements[0].click();
       } else {
           console.warn('Element with class "zr-map-active" not found.');
       }
   }, 500);
});
</script>


<?php loadThemePartial("footer-last", '', ''); ?>