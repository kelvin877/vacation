<?php
$sectiondata =   loadPageData('destination');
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
   ?>


<!--  inner sections -->
<!-- Australia’s MXGP Banner-->
<section class="hero-banner innerL-banner zr-MXGP-banner">
    <div class="landingbanner">
        <div id="landingPagecarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                   <img src="<?php echo renderThemeImage('australia-MXGP-pre.webp'); ?>" class="d-block w-100" >
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#landingPagecarousel"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#landingPagecarousel"
                data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
        <div class="text-center content-container zr-landinginnerPBcontent">
             <div class="zr-trip-title">
                <h1>Australia’s MXGP Pre and Post Tours</h1>
            </div>
            
            <div class="d-flex column-gap-3 justify-content-center align-items-center zr-TourDetailBannerbtn">
                <button id="MXGP-exploreBtn" class="hero-link zr-btn-border zr-border-btn-hover zr-exploreBtn">Explore Tours</button>
                 
            
                
            
            </div>
            <div class="banner-breadcrumb">
                <div class="zr-banner-breadcrumb">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mt-4 mt-sm-5">
                            <?php echo $pageContent['setting']['breadCrumb'];?>

                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Australia’s MXGP Banner-->

 <!-- Northern Territory Section starts  -->
   <section class="zr-northernTerritory">
      <div class="container">
         <div class="sticky-top zr-sticky-top">
            <nav id="zr-northernTerritory-tabs" class="navbar  is-sticky">
               <ul class="nav nav-pills">
                  <li class="nav-item">
                     <a class="nav-link active" data-bs-toggle="tab" href="#zr-northernTerritory-tabs1">Overview</a>
                  </li>
                  <li class="nav-item">
                     <a class="nav-link" data-bs-toggle="tab" href="#zr-northernTerritory-tabs2">Things to do</a>
                  </li>
                  <li class="nav-item">
                     <a class="nav-link" data-bs-toggle="tab" href="#zr-northernTerritory-tabs3">MXGP of Australia</a>
                  </li>
               </ul>
            </nav>

            <div class="tab-content mt-3">
               <div id="zr-northernTerritory-tabs1" class="tab-pane fade show active">
                  <div class="row">
                     <div class="col-lg-7 order-2 order-lg-1">
                         <h2 class="zr-top-subheading mb-0 mb-md-2">LET’S PLAN YOUR TRIP TO</h2>
                        <h3 class="zr-main-heading mb-3 mb-md-4">Northern Territory</h3>
                        <p>Welcome to the heart of Australia, the Northern Territory, where rugged
                           landscapes
                           meet rich
                           Indigenous culture, and
                           extraordinary adventures await! The iconic red sands of the Outback stretch as far as the eye
                           can
                           see, showcasing
                           ancient rock formations like Uluru-Kata Tjuta and Kings Canyon. These stunning sites invite
                           visitors to witness
                           breathtaking sunsets and explore their spiritual significance.
                           <br>
                           <br>
                           Immerse yourself in the vibrant city of Darwin, where a fusion of cultures, bustling markets,
                           and
                           delicious cuisine
                           await your exploration. Encounter diverse wildlife in Kakadu and Litchfield National Parks,
                           home to
                           stunning waterfalls,
                           vast wetlands, and abundant native flora and fauna.
                           <br>
                           <br>
                           Whether discovering the ancient stories of the land with Indigenous guides or experiencing
                           the
                           thrill of outback
                           adventures, the Northern Territory promises a journey of discovery, cultural richness, and
                           awe-inspiring natural beauty
                           that will leave a lasting impression on every traveler’s soul.
                        </p>
                        <button href="#" class="btn zr-custom-btn zr-custom-btn-hover hover-slide-right" id="gototours">
                           <span class="zr-btn-text">Explore Tours </span> </button>
                     </div>
                     <div class="col-lg-5 mb-4 mb-lg-0 order-1 order-lg-2">
                        <div class="zr-northernTerritoryTabs-img">
                            <img src="<?php echo renderThemeImage('northern-territory-01.webp'); ?>"  alt="Northern Territory" class="d-block w-100" >
                         </div>
                     </div>
                  </div>
               </div>

               <div id="zr-northernTerritory-tabs2" class="tab-pane fade">
                  <div class="row">
                     <div class="col-lg-7 order-2 order-lg-1">
                        <h3 class="zr-main-heading mb-3 mb-md-4">Things to do</h3>
                        <p class="  mb-0">
                           Approach the Northern Territory with an open mindset—this area offers more than just dry
                           desert landscapes. You will
                           also discover lush wetlands and billabongs teeming with wildlife, natural hot springs, and
                           beautiful tropical islands.
                           Each of these locations is distinctly shaped by the rich cultural heritage of the world’s
                           oldest living cultures, making
                           your journey to the Northern Territory both thrilling and enlightening.
                           <br>
                           <br>
                        </p>
                        <ul>
                           <li><img src="<?php echo renderThemeImage('green-li-icon.svg');?>" alt="check icon"> Experience a sunset over Uluru while riding a camel.</li>
                           <li><img src="<?php echo renderThemeImage('green-li-icon.svg');?>" alt="check icon">Savor a Top End sunset while enjoying a meal at one of Darwin’s markets.</li>
                           <li><img src="<?php echo renderThemeImage('green-li-icon.svg');?>" alt="check icon">Swim in one of the Northern Territory's waterfalls, waterholes, or thermal pools.</li>
                           <li><img src="<?php echo renderThemeImage('green-li-icon.svg');?>" alt="check icon">Take a cruise to spot crocodiles.</li>
                           <li><img src="<?php echo renderThemeImage('green-li-icon.svg');?>" alt="check icon">Discover 50,000-year-old rock art in Kakadu National Park.</li>
                           <li><img src="<?php echo renderThemeImage('green-li-icon.svg');?>" alt="check icon">Explore the unique magnetic termite mounds in Litchfield National Park.</li>
                           <li><img src="<?php echo renderThemeImage('green-li-icon.svg');?>" alt="check icon">Canoe through the stunning Katherine Gorge in Nitmiluk National Park.</li>
                           <li><img src="<?php echo renderThemeImage('green-li-icon.svg');?>" alt="check icon">Learn about Aboriginal culture and art.</li>
                           <li><img src="<?php echo renderThemeImage('green-li-icon.svg');?>" alt="check icon">Meet local Territorians.</li>
                           <li><img src="<?php echo renderThemeImage('green-li-icon.svg');?>" alt="check icon">Understand the Territory’s role in World War II.</li>
                        </ul>
                     </div>
                     <div class="col-lg-5 mb-4 mb-lg-0 order-1 order-lg-2">
                        <div class="zr-northernTerritoryTabs-img">
                            <img src="<?php echo renderThemeImage('northern-territory-02.webp'); ?>"  alt="Northern Territory" class="d-block w-100" >
                         </div>
                     </div>
                  </div>

               </div>

               <div id="zr-northernTerritory-tabs3" class="tab-pane fade">
                  <div class="row">
                     <div class="col-lg-7  order-2 order-lg-1">
                        <h2 class="zr-top-subheading mb-0 mb-md-2">The FIM Motocross World Championship.</h2>
                        <h3 class="zr-main-heading mb-3 mb-md-4">The premier championship of motocross racing.</h3>
                        <p>From September 19 to 21, 2025, the world’s greatest riders, teams, and bikes will converge in
                           the Top End of Australia
                           for one of the premier events on the motorsport calendar: the MXGP of Australia. Experience
                           the adrenaline-fueled action
                           up close with legendary racing heroes and their incredible machines.
                           <br>
                           <br>
                           This event, hosted by the Northern Territory Major Events Company, will be held on a
                           specially designed track at the
                           Hidden Valley Motorsports Complex in Darwin, which will be broadcast to over 100 countries.
                           The custom-built track will
                           feature exceptional spectator areas, allowing fans to enjoy the competition as the top
                           motocross riders from around the
                           globe compete.
                           <br>
                           <br>
                           Australian riders will participate in all three international classes: MXGP, MX2, and WMX.
                           If you are traveling to the event, you should explore the amazing regions of the Northern
                           Territories. We offer pre- and
                           post-tours that will allow you to visit this iconic place in Australia.
                        </p>
                        <button href="#" class="btn zr-custom-btn zr-custom-btn-hover hover-slide-right"  id="gototours2">
                           <span class="zr-btn-text">Explore Tours </span> </button>
                     </div>
                     <div class="col-lg-5 mb-4 mb-lg-0 order-1 order-lg-2">
                        <div class="zr-northernTerritoryTabs-img">
                           <img src="<?php echo renderThemeImage('MXGP.webp'); ?>"  alt="MXGP" class="d-block w-100" >
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>

   <!-- Northern Territory Section ends  -->

 <section class="carousel-section zr-tripsSlide-section zr-NT-destination"  >
      <div class="container">
         <p class="zr-subheading m-0 text-uppercase "><?php echo $sectiondata['waytotravelsec']['NTdestination']['subtitle']; ?></p>
         <h2 class="zr-main-heading mb-2 m-0"><?php echo $sectiondata['waytotravelsec']['NTdestination']['title']; ?></h2>
          <p class="zr-subheading m-0 zr-custom-para  "><?php echo $sectiondata['waytotravelsec']['NTdestination']['description1']; ?></p>
      </div>
          <div class="container mt-4">
            <div class="swiper-container">
               <div class="swiper-wrapper">
                  <?php
                     foreach ($sectiondata['waytotravelsec']['NTdestination']['places'] as $place) {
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
   <!--  -->
<section class="zr-trending fade-in zr-region-trending zr-darwinNT-tour" id="zrdesitnationtours">
    <div class="container">
      <p class="zr-subheading m-0 text-uppercase ">OUR TRENDING TRAVEL PACKAGES</p>
        <h2 class="zr-main-heading text-center pb-3 pb-sm-4 mb-0">Darwin & Northern Territory Tours </h2>
        <div class="row mx-0 g-3 zr-justify-content-center">
            <?php
            foreach ($pageContent['setting']['zrstaticTours'] as $skey => $svalue) {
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

    </div>
</section>   
   <?php  
   loadThemePartial('blog-sec', $pageContent['blogs'], $sectiondata);
?>
<section class="zr-willReceive fade-in"
  style="background-image: url('<?php echo renderThemeImage($sectiondata['our_vision']['back_image']); ?>');">
  <div class="container">
    <p class="zr-top-subheading mb-0 text-center">
      <?php echo $sectiondata['our_vision']['title']; ?>
    </p>
    <h2 class="zr-main-heading text-center mb-5">
      <?php echo $sectiondata['our_vision']['subtitle']; ?>
    </h2>
    <div class="row">
      <?php
            if (count($sectiondata['our_vision']['items']) > 0) {
                foreach ($sectiondata['our_vision']['items'] as $ourvisionitem) {  
        ?>
      <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 col-12">
        <div class="receive-outer-block">
          <div class="receive-inner-block">
            <div class="svg-block">
              <img src="<?php echo renderThemeImage($ourvisionitem['icon_img'])?>" alt="Benefit icon">
            </div>
            <h3>
              <?php echo $ourvisionitem['title']; ?>
            </h3>
            <p>
              <?php echo $ourvisionitem['description']; ?>
            </p>
          </div>
        </div>
      </div>
      <?php 
                    }
                }
        ?>
    </div>
  </div>
</section>
<!-- Will Receive Ends -->

<!-- Feedback Section Start -->
<?php  
   loadThemePartial('feedback-sec', $pageContent["testimonials"], $sectiondata);
?>
<!-- Feedback Section End -->
<!-- FAQ starts-->
<section class="zr-faq fade-in">
  <div class="container">
    <p class="zr-top-subheading mb-0 text-center">
      <?php echo $sectiondata['faq']['title']; ?>
    </p>
    <h2 class="zr-main-heading text-center mb-5">
      <?php echo $sectiondata['faq']['subtitle']; ?>
    </h2>
    <div class="faq-inner">
      <div class="row">
        <div class="col-lg-8 col-md-7 col-sm-12 col-12">
          <?php
            if (count($sectiondata['faq']['question_block']) > 0) {
                foreach ($sectiondata['faq']['question_block'] as $key => $questionblock) {
            ?>
          <div class="faq-block mb-4">
            <h3 class="zr-faq-head">
              <?php echo $questionblock['block_title']; ?>
            </h3>
            <div class="accordion accordion-flush" id="faqBlock<?php echo $key; ?>">
              <?php
                        if (count($questionblock['question']) > 0) {
                            foreach ($questionblock['question'] as $qkey => $question) {  
                    ?>
              <div class="accordion-item">
                <h4 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#faq-collapse<?php echo $key;?>q<?php echo $qkey;?>" aria-expanded="false"
                    aria-controls="faq-collapse<?php echo $key;?>q<?php echo $qkey;?>">
                    <i class="fa-solid fa-circle-check me-2"></i>
                    <?php echo $question['question']; ?>
                  </button>
                </h4>
                <div id="faq-collapse<?php echo $key;?>q<?php echo $qkey;?>" class="accordion-collapse collapse"
                  data-bs-parent="#faqBlock<?php echo $key;?>">
                  <div class="accordion-body">
                    <?php echo $question['description']; ?>
                  </div>
                </div>
              </div>
              <?php 
                            }
                        }
                    ?>
            </div>
          </div>
          <?php 
                        }
                    }
                ?>

        </div>
        <div class="col-lg-4 col-md-5 col-sm-12 col-12">
          <div class="zr-queryBlock">
            <div class="zr-qInner">
              <img src="<?php echo renderThemeImage($sectiondata['faq']['side_icon']);?>" alt="Icon of chat">
              <h3 class="zr-inner-heading">
                <?php echo $sectiondata['faq']['side_title']; ?>
              </h3>
              <p>
                <?php echo $sectiondata['faq']['side_description']; ?>
              </p>
              <a href="<?php echo LINK_CONTACT_US; ?>"
                class="btn zr-custom-btn zr-askQ-btn zr-custom-btn-hover hover-slide-right"><span class="zr-btn-text">
                  <?php echo $sectiondata['faq']['button_title']; ?>
                </span></a>
              <p class="mb-0">or</p>
              <a href="<?php echo $footerdata['contact_us']['call_link']; ?>" class="zr-callUs-link link--underline">
                <span class="d-inline-block">
                  <?php echo $sectiondata['faq']['call_up_title']; ?>
                </span><br>
                <?php echo $footerdata['contact_us']['call_number']; ?>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- FAQ Ends-->




<?php 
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
            slidesPerView: 4,
            spaceBetween: 16,
          },
          1800: { 
            slidesPerView: 4,
            spaceBetween: 16,
          },
          1512: { 
            slidesPerView: 4,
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

    </script>
<script>
function gotodate() {
        const target = document.getElementById('zrdesitnationtours');
        const offset = -150; // Adjust this value to scroll slightly above the section

        const targetPosition = target.getBoundingClientRect().top + window.scrollY + offset;

        window.scrollTo({
            top: targetPosition,
            behavior: 'smooth' // Enables smooth scrolling
        });
}
if (document.getElementById('MXGP-exploreBtn')) {

    document.getElementById('MXGP-exploreBtn').addEventListener('click', function() {
        gotodate();
    });
}
if (document.getElementById('gototours')) {

    document.getElementById('gototours').addEventListener('click', function() {
        gotodate();
    });
}
if (document.getElementById('gototours2')) {

document.getElementById('gototours2').addEventListener('click', function() {
    gotodate();
});
}
</script>
<?php loadThemePartial("footer-last", '', ''); ?>