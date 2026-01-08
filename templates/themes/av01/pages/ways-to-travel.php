<?php
$sectiondata =   loadPageData('ways-to-travel');
$footerdata = loadPageData('footer');
// Page Head Call   
loadThemePartial('head-sec', $pageContent['setting']);

?>


<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@latest/swiper-bundle.min.css">


<?php
// Body Start 
loadThemePartial('body-start');
?>

<?php  
    $headerdata = loadPageData('header');  
    loadThemePartial('header-sec', $pageContent, $headerdata);


    $waystotravel = $pageContent['setting']['waystotravel'];


?>
<section class="hero-banner innerL-banner zr-wayTravel-banner">
      <div class="landingbanner">
         <div id="landingPagecarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner">
              <div class="carousel-item active">
                <img src="<?php echo renderThemeImage($sectiondata['waytotravelsec'][$waystotravel]['back_image']);?>" class="d-block w-100" alt="...">
              </div>
            </div>
          </div>
         <div class="text-center content-container zr-tripBanner-content">
            <h1><?php echo $pageContent['region']['RegionName']; ?><br>
               <span><?php echo $sectiondata['waytotravelsec'][$waystotravel]['title']; ?></span>
            </h1>
            <p class="zr-trippagesubheading"><?php echo $sectiondata['waytotravelsec'][$waystotravel]['description']; ?></p>
            <div class="container">
               <div class="row gx-3 align-items-center justify-content-center">
                  <?php
                     $length = count($sectiondata['waytotravelsec'][$waystotravel]['gotosec']);
                     foreach ($sectiondata['waytotravelsec'][$waystotravel]['gotosec'] as $secs) {
                  ?>
                  <div <?php if($length < 2){ ?> class="col-md-6 col-sm-12 mt-4" <?php } else { ?>  class="col-md-6 col-sm-12 col-12 mt-4"  <?php } ?>>
                     <div class="zr-tripContent-block">
                        <h2><?php echo $secs['title']; ?></h2>
                        <p><?php echo $secs['description']; ?></p>
                        <a id="<?php echo $secs['linkid']; ?>" class="d-inline-flex align-items-center gap-2 zr-exploreBtn">Explore<i class="fa-solid fa-arrow-right-long"></i></a>
                     </div>
                  </div>
                  <?php
                     }
                  ?>
               </div>
            </div>
         </div>
      </div>
 </section>
<?php
   if (count($sectiondata['waytotravelsec'][$waystotravel]['places']) > 0) {
?>                        
   <section class="carousel-section zr-tripsSlide-section" id="seewaylife">
      <div class="container">
         <p class="zr-subheading m-0 text-uppercase"><?php echo $sectiondata['waytotravelsec'][$waystotravel]['subtitle2']; ?></p>
         <h2 class="zr-main-heading mb-4"><?php echo $sectiondata['waytotravelsec'][$waystotravel]['title2']; ?></h2>
      </div>
         <img class="wine-svg" src="<?php echo renderThemeImage($sectiondata['waytotravelsec'][$waystotravel]['back_image2']);?>" alt="svg file of wine bottle with grapes">
         <div class="container">
            <div class="swiper-container">
               <div class="swiper-wrapper">
                  <?php
                     foreach ($sectiondata['waytotravelsec'][$waystotravel]['places'] as $place) {
                  ?>

                           <div class="swiper-slide">
                              <div class="zr-themepageSlider">
                                 <div class="zr-multioptionsTrip">
                                    <div class="zr-place-img">
                                       <img src="<?php echo renderThemeImage($place['back_image']);?>" alt="Australia destinations  ">
                                       <div class="zr-place-detail">
                                       <h3><?php echo $place['title']; ?></h3>
                                       <p><?php echo $place['description']; ?></p>
                                    </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                  <?php
                     }
                  ?>
               </div>
               <!-- Navigation Buttons -->
               <div class="swiper-navigation">
                  <div class="swiper-button-prev"></div>
                  <div class="swiper-button-next"></div>
               </div>
               <!-- Pagination Dots -->

               <div class="swiper-pagination"></div>
            </div>
         </div>
   </section>
<?php
}

// Most Popular trips starts
   if (count($pageContent['wttTours']) > 0) {
?>
   <section class="zr-trending fade-in zr-exploremoretheme" id="seewaylifetrip">
   <div class="container">
      <p class="zr-top-subheading mb-0 text-center"><?php echo $sectiondata['waytotravelsec'][$waystotravel]['subtitle3']; ?></p>
      <h2 class="zr-main-heading text-center mb-5"><?php echo $sectiondata['waytotravelsec'][$waystotravel]['title3']; ?></h2>
      <div class="row row-gap-3 gx-3 zr-justify-content-center" id="featuredToursContainer">
         <?php
           
            foreach ($pageContent['wttTours'] as $skey => $svalue) {
         ?>
         <div class="item col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-sm-6 mb-2 mb-lg-0">
            <?php loadTourBox('tourBox', $skey, $svalue, $footerdata);?>
         </div>
         <?php
            }
            
         ?>
      </div>
      <div class="text-center mt-5">
      <button id="showMoreBtn" class="mx-2 mt-3 btn zr-custom-btn zr-custom-btn-hover hover-slide-right" style="display: none;">
         <span class="zr-btn-text">Show More</span></button>
      <a href="<?php echo LINK_SEARCH_REGION;?>Australia" class="mx-2 mt-3 btn zr-custom-btn zr-custom-btn-hover hover-slide-right zr-allAustrliaTours">
         <span class="zr-btn-text">See All Australia Tours</span></a>
      </div>
   </div>
   </section>
<?php
   }
// Most Popular trips Ends
// Newsletter starts
loadThemePartial('newsletter-sec', '', $sectiondata); 
// Newsletter Ends
?>
<section class="zr-specialist fade-in lazy-background zr-wayTravel-specialist" style="background-image: url('data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=');" data-bg="<?php echo renderThemeImage($sectiondata['travel_specialist']['back_image']); ?>">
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
                  <img class="lazy" src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="<?php echo 'images/'.$svalue['ImageUrl']; ?>" />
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
// Contact Us Starts
loadThemePartial('contact-us-sec', '', $footerdata);
// Contact Us Ends
// Modal Group Starts

loadThemePartial("modal-group"); 

?>


<?php

$footcontent = [
   'menuRegionList' => $pageContent['menuRegionList'],
   'setting' => $pageContent['setting'],
];

loadThemePartial("footer-sec", $footcontent, $footerdata); 

?>


<script src="https://cdn.jsdelivr.net/npm/swiper@latest/swiper-bundle.min.js"></script>

<script>
         document.addEventListener('DOMContentLoaded', () => {
         const items = document.querySelectorAll('#featuredToursContainer .item');
         const showMoreBtn = document.getElementById('showMoreBtn');
         const itemsPerPage = 4;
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
      const swiper = new Swiper('.swiper-container', {
        slidesPerView: 4, 
        spaceBetween: 16,
        autoplay: {
          delay: 4000,
          disableOnInteraction: false,
        },
        loop: true,
        navigation: {
          nextEl: '.swiper-button-next',
          prevEl: '.swiper-button-prev',
        },
        pagination: {
          el: '.swiper-pagination',
          clickable: true,
        },
        breakpoints: {
       
          2560: { 
            slidesPerView: 3,
            spaceBetween: 16,
          },
          1800: { 
            slidesPerView: 3,
            spaceBetween: 16,
          },
          1512: { 
            slidesPerView: 3,
            spaceBetween: 16,
          },
          1024: {
            slidesPerView: 3,
            spaceBetween: 16,
          },
          768: {
            slidesPerView: 2,
            spaceBetween: 10,
          },
          480: {
            slidesPerView: 1,
            spaceBetween: 10,
          },
          320: {
            slidesPerView: 1,
            spaceBetween: 8,
          },
        },
      });
    </script>

<script>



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


$("#goseewaylife").click(function() { 
    $('html,body').animate({ 
        scrollTop: $("#seewaylife").offset().top - 100 
    }, 'slow'); 
});

$("#goseewaylifetrip").click(function() { 
    $('html,body').animate({ 
        scrollTop: $("#seewaylifetrip").offset().top - 100 
    }, 'slow'); 
});
function setwayFeaturedHeights() {
    setEqualHeights(".zr-exploremoretheme .item", ["h3", ".zr-place-weather", ".zr-place-visit"]);
}
function setseewaylifeHeights() {
    setEqualHeights("#seewaylife .swiper-slide", ["h3", "p"]);
}

$(document).ready(function () {
    setwayFeaturedHeights(); 
    setseewaylifeHeights(); 
    $(window).resize(function () {
        setwayFeaturedHeights(); 
        setseewaylifeHeights();        
    });
});
</script>

<?php loadThemePartial("footer-last", '', ''); ?>