<?php

$sectiondata =   loadPageData('province');
$footerdata = loadPageData('footer');


       // if($pageslug == "/province/new-brunswick"){
        //  writeLogItem('Page Content');
        //  writeLogItem($pageContent);
        //}
        
    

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
<!-- Slider Banner-->
<section class="hero-banner innerL-banner zr-MXGP-banner">
    <div class="landingbanner">
        <div id="landingPagecarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-pause="false">
            <div id="landingPagecarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-pause="false">
 
                <div class="carousel-inner">
                    <div class="carousel-item active">
                       <img src="<?php echo renderThemeImage('basketweaving-img.webp'); ?>" class="d-block w-100" >
                    </div>
                    <div class="carousel-item  ">
                       <img src="<?php echo renderThemeImage('metepenagiag-heritage-park.webp'); ?>" class="d-block w-100" >
                    </div>
                    <div class="carousel-item  ">
                       <img src="<?php echo renderThemeImage('bouctouche.webp'); ?>" class="d-block w-100" >
                    </div>
                    <div class="carousel-item  ">
                       <img src="<?php echo renderThemeImage('new-brunswick-banner-img.webp'); ?>" class="d-block w-100" >
                    </div>
                    <div class="carousel-item  ">
                       <img src="<?php echo renderThemeImage('lobster-cruise.webp'); ?>" class="d-block w-100" >  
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
                <h1>Discover New Brunswick</h1>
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
<!-- Slider Banner-->


   <section class="zr-northernTerritory zr-newBrunswick">
      <div class="container">
         <div class="sticky-top zr-sticky-top">
         
         <nav id="zr-northernTerritory-tabs" class="navbar  is-sticky">
               <ul class="nav nav-pills">
                  <li class="nav-item">
                     <a class="nav-link scroll-link active"  href="#zr-newBrunswick-tabs1">Overview</a>
                  </li>
                  <li class="nav-item">
                     <a class="nav-link scroll-link"  href="#zr-newBrunswick-tabs2">Popular Destinations</a>
                  </li>
                  <li class="nav-item">
                     <a class="nav-link scroll-link"  href="#zr-newBrunswick-tabs3">Trending Packages</a>
                  </li>
               </ul>
            </nav>

            <div id="zr-newBrunswick-tabs1" class="tab-pane fade show active">
               <div class="row">
                  <div class="col-lg-7 order-2 order-lg-1">
                      <h2 class="zr-top-subheading mb-0 mb-md-2">GET A SENSE OF ATLANTIC CANADA</h2>
                     <h3 class="zr-main-heading mb-3 mb-md-4">Explore New Brunswick</h3>
                     <p>New Brunswick, Canada's unique bilingual province, presents a compelling destination characterized
                        by its unique blend of dramatic natural landscapes, a rich cultural heritage, and an amazing culinary
                         scene. Situated on the eastern seaboard, the province offers diverse experiences ranging from coastal 
                         exploration to immersion in historical narratives.
                        <br>
                        <br>
                        The geographical distinction of New Brunswick is largely defined by its extensive coastlines 
                        and significant inland wilderness. Most notably, the province borders the <b>Bay of Fundy</b>, 
                        home to the world's highest tides, a natural phenomenon that has sculpted a unique coastal 
                        environment featuring sea caves and geological formations such as the Hopewell Rocks. 
                        Beyond the coast, the province's interior comprises vast forests, rivers, and lakes, 
                        supporting diverse ecosystems and outdoor recreational pursuits.
                        <br>
                        <br>
                        Culturally, New Brunswick is profoundly shaped by its <b>Acadian heritage</b>. This vibrant 
                        Francophone culture, rooted in the descendants of early French settlers, is a cornerstone 
                        of the province's identity. Visitors can engage with Acadian traditions through music, 
                        festivals, and historical sites, particularly along the Acadian Coast. This cultural influence 
                        is complemented by a rich history of Indigenous communities and English Loyalist settlements, 
                        contributing to a diverse social fabric.
                        <br>
                        <br>
                        The culinary landscape of New Brunswick is increasingly recognized for its emphasis on fresh, 
                        locally sourced ingredients. The province's extensive coastline provides an abundant supply of 
                        <b>seafood</b>, including lobster, scallops, and oysters, which are central to its gastronomic offerings. 
                        Inland, agricultural traditions contribute to a farm-to-table movement, featuring local produce, 
                        cheeses, and meats. This commitment to local sourcing ensures a distinctive and authentic dining 
                        experience that reflects the province's natural bounty.
                        <br>
                        <br>
                         New Brunswick thus offers a multifaceted appeal, combining significant natural attractions, 
                         a deep and accessible cultural heritage, and a developing reputation for its authentic culinary 
                         experiences. It stands as a distinct and engaging component of Atlantic Canada, inviting 
                         exploration and discovery.
                    </p>
                     <button href="#" class="btn zr-custom-btn zr-custom-btn-hover hover-slide-right" id="gototours">
                        <span class="zr-btn-text">Explore Tours </span> </button>
                  </div>
                  <div class="col-lg-5 mb-4 mb-lg-0 order-1 order-lg-2">
                     <div class="zr-northernTerritoryTabs-img">
                         <img src="<?php echo renderThemeImage('bay-of-fundy.webp'); ?>"  alt="" class="d-block w-100" >
                      </div>
                  </div>
               </div>
            </div>
            
                <section class="carousel-section zr-tripsSlide-section zr-NT-destination zr-brunswick-sec" > 
                      <div class="container px-0" id="zr-newBrunswick-tabs2">
                        <p class="zr-subheading m-0 text-uppercase "><?php echo $sectiondata['waytotravelsec']['NTdestination']['subtitle']; ?></p>
                        <h2 class="zr-main-heading mb-2 m-0"><?php echo $sectiondata['waytotravelsec']['NTdestination']['title']; ?></h2>
                          <p class="zr-subheading m-0 zr-custom-para  "><?php echo $sectiondata['waytotravelsec']['NTdestination']['description1']; ?></p>
                      </div>
                          <div class="container mt-4 px-0">
                            <div class="swiper-container">
                              <div class="swiper-wrapper">
                                  <?php
                                    foreach ($sectiondata['waytotravelsec']['NTdestination']['places'] as $place) {
                                  ?>
            
                                          <div class="swiper-slide">
                                              <div class="zr-themepageSlider">
                                                <div class="zr-multioptionsTrip">
                                                    <div class="zr-place-img">
                                                      <img src="<?php echo renderThemeImage($place['back_image']);?>" alt="<?php echo $place['title']; ?>">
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
                <section class="zr-trending fade-in zr-region-trending zr-darwinNT-tour zr-brunswick-tour" id="zrdesitnationtours">
                    <div class="container" id="zr-newBrunswick-tabs3" >
                      <p class="zr-subheading m-0 text-uppercase ">OUR TRENDING TRAVEL PACKAGES</p>
                        <h2 class="zr-main-heading text-center pb-3 pb-sm-4 mb-0">New Brunswick Iconic Tours</h2>
                        <div class="row mx-0 g-md-3 gx-3 zr-justify-content-center">
                            <?php
                            foreach ($pageContent['searchedTours'] as $skey => $svalue) {
                        ?>
                            <div class="item col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-sm-6 mb-3 mb-lg-0 px-0 px-sm-2">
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
            
         </div>
      </div>
   </section>
<?php  
   loadThemePartial('blog-sec-2', $pageContent['blogs'], $sectiondata);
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
        slidesPerView: 3, 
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


// Smooth Scroll for internal links
document.querySelectorAll('a.scroll-link').forEach(link => {
  link.addEventListener('click', function(e) {
    e.preventDefault();
    const targetId = this.getAttribute('href').substring(1);
    const target = document.getElementById(targetId);

    if (target) {
      const screenWidth = window.innerWidth;
      const offset = screenWidth < 530 ? 300 : 230;
      const offsetTop = target.getBoundingClientRect().top + window.pageYOffset - offset;

      window.scrollTo({
        top: offsetTop,
        behavior: 'smooth'
      });
    }
  });
});

// Add 'active' to the clicked tab
document.querySelectorAll('#zr-northernTerritory-tabs .nav-link').forEach(tab => {
    tab.addEventListener('click', function () {
      document.querySelectorAll('#zr-northernTerritory-tabs .nav-link').forEach(link => {
        link.classList.remove('active');
      });
      this.classList.add('active');
    });
  });
 // on Scroll tab active
  document.addEventListener("DOMContentLoaded", function () {
    const sections = document.querySelectorAll('#zr-newBrunswick-tabs1, #zr-newBrunswick-tabs2, #zr-newBrunswick-tabs3');
    const navLinks = document.querySelectorAll('#zr-northernTerritory-tabs .nav-link');

    const sectionObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          navLinks.forEach(link => link.classList.remove('active'));
          const activeLink = document.querySelector(`#zr-northernTerritory-tabs .nav-link[href="#${entry.target.id}"]`);
          if (activeLink) {
            activeLink.classList.add('active');
          }
        }
      });
    }, {
      rootMargin: '-200px 10px -60% 0px', 
      threshold: 0.0
    });
    sections.forEach(section => sectionObserver.observe(section));
  });
</script> 
<?php loadThemePartial("footer-last", '', ''); ?>