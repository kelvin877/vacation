<?php
    $sectiondata =   loadPageData('region');
    $footerdata = loadPageData('footer');
    loadThemePartial('head-sec', $pageContent['setting']);
    loadThemePartial('body-start');
// Navbar
    $headerdata = loadPageData('header');  
    loadThemePartial('region-header-sec', $pageContent, $headerdata);
// Navbar
?>
<section class="hero-banner innerL-banner " >
  <div class="landingbanner">
    <div id="landingPagecarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-pause="false" >
    <div class="carousel-inner">
      <?php
        if (count($sectiondata['carousel']) > 0) {
          foreach ($sectiondata['carousel'] as $key => $carouselitem) {  
          $key++;
      ?>

        <div class="carousel-item <?php if($key == 1){ echo "active"; } ?>">
          <div class="text-center content-container landingPBcontent landingPBcontent-item-<?php echo $key; ?>">
            <h1 class="landingb-firstline lh"><?php echo $carouselitem['title']; ?></h1>
            <h2 class="landingb-firstline fsize"><?php echo $carouselitem['title2']; ?></h2>
            <p class="landingb-firstline"><span><?php echo $carouselitem['title3']; ?></span><img
                src="<?php echo renderThemeImage($carouselitem['icon_img']); ?>" alt="Australia G'day" class="gday"></p>
          </div>
          <img src="<?php echo renderThemeImage($carouselitem['back_image']); ?>" class="d-block w-100" alt="<?php echo $carouselitem['back_image_alt']; ?>">
        </div>
        <?php
        }
        }
        ?>
        
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#landingPagecarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#landingPagecarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>

    <div class="k-logo"><img src="<?php echo renderThemeImage('australia-K-logo.svg'); ?>" alt="Australia logo"></div>
  </div>
</section>

<div class="image-outer-div position-relative w-100">
  <div class="kangro-illus-div">
    <img src="<?php echo renderThemeImage('b-kangroo.png'); ?>" alt="Kangaroo">
  </div>
</div>

<section class="zr-aboutus fade-in" style="background-image: url('<?php echo renderThemeImage($sectiondata['about_region']['back_image']); ?>');">
  <div class="container">
    <div class="row">
      <div class="col-lg-7 col-md-8">
        <div class="icon-container position-relative">
          <img src="<?php echo renderThemeImage($sectiondata['about_region']['icon_image']); ?>" alt="Star icon"
            class="zr-about-icon">
          <p class="zr-top-subheading mb-0">
            <?php echo $sectiondata['about_region']['title']; ?>
          </p>
        </div>
        <h2 class="zr-main-heading mb-3">
          <?php echo $pageContent['region']['RegionName']; ?>
        </h2>
        <p class="zr-description">
          <?php echo $pageContent['region']['RegionShortDescription']; ?>
        </p>
        <div class="d-flex gap-3">
          <button id="goto-exploreReg"
            class="btn zr-custom-btn text-white zr-custom-btn-hover hover-slide-right text-uppercase "> <span
              class="zr-btn-text"> Choose Your Experience</span></button>
        </div>
      </div>
    </div>
    </form>
  </div>
</section>
<!-- kangaroo CTA Starts-->
<section class="zr-contact-local-travel">
  <div class="container">
    <div class="zr-contact-local-content">
      <div class="zr-contact-local-block">
        <div class="row zr-contact-local-row">
          <div class="col-lg-7 col-md-7">
            <h2>Connect with a local travel expert to transform your Australian dream vacation into a reality!</h2>
            <!-- <a class="" href="">Get In Touch <i class="fa-solid fa-arrow-right-long"></i></a> -->
             <div class="zr-contact-local-btn">
            <button type="button" class=" " data-bs-toggle="modal" data-bs-target="#getTouchPopup"><span
                class="zr-btn-text mt-0">Get in touch <i class="fa-solid fa-arrow-right-long"></i></span></button>
          </div>
          </div>
          <div class="col-lg-5 col-md-5">
            <div class="zr-contact-local-img">
              <img src="<?php echo renderThemeImage('b-kangroo-img.svg'); ?>" alt="Illustration of a koala with the Sydney Opera House">
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- kangaroo CTA Ends-->

<section class="zr-trending fade-in zr-region-trending">
  <div class="container">
    <p class="zr-subheading text-center mb-0">
      <?php echo $sectiondata['feature_trips']['title']; ?>
    </p>
    <h2 class="zr-main-heading text-center mb-4">
      <?php echo $sectiondata['feature_trips']['subtitle']; ?>
    </h2>
    <?php
                if (count($pageContent['regionTours']) > 0) {
            ?>
    <div class="row g-3 zr-justify-content-center  zr-trending-owl-carousel" id="featuredToursContainer">
      <?php
                    foreach ($pageContent['regionTours'] as $skey => $svalue) {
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
      <button id="showMoreBtn" class="mx-auto mt-5 btn zr-custom-btn zr-custom-btn-hover hover-slide-right"
        style="display: none;">
        <span class="zr-btn-text">Show More</span></button>
    </div>
    <?php
                }
            ?>
  </div>
</section>


<section class="zr-exploreAus fade-in" id="zr-exploreReg">
  <div class="container">
    <p class="zr-top-subheading mb-0 text-center text-white">
      <?php echo $sectiondata['service']['title']; ?>
    </p>
    <h2 class="zr-main-heading text-center mb-5 text-white">
      <?php echo $sectiondata['service']['subtitle']; ?>
      <?php echo $pageContent['region']['RegionName']; ?>
    </h2>
    <div class="expCategory-outer">
      <div class="expCategory-inner">
        <?php
                    if (count($sectiondata['service']['items']) > 0) {
                        foreach ($sectiondata['service']['items'] as $serviceitem) {  
                ?>
        <a href="<?php echo DOMAIN_NAME; ?>/ways-to-travel/<?php echo strtolower($pageContent['region']['RegionName']); ?>/<?php echo $serviceitem['link']; ?>"
          class="expCategory-link">
          <div class="zr-EC-block">
            <div class="d-flex align-items-center justify-content-between">
              <div class="contentBlock d-flex align-items-center">
                <img src="<?php echo renderThemeImage($serviceitem['icon_img']); ?>"
                  alt="<?php echo $serviceitem['title']; ?>">
                <h3 class="text-white">
                  <?php echo $serviceitem['title']; ?>
                </h3>

              </div>
              <img class="arrows" src="<?php echo renderThemeImage('arrow-EA.svg'); ?>" alt="Arrow icon">
            </div>
            <div class="zr-exploreDescription">
              <p>
                <?php echo $serviceitem['description']; ?>
              </p>
            </div>
          </div>
        </a>
        <?php
                            }
                        }
                    ?>
      </div>
    </div>
  </div>
</section>
<section class="zr-chooseDest fade-in">
  <div class="container">
    <p class="zr-top-subheading mb-0 text-center">
      <?php echo $sectiondata['destinations']['title']; ?>
    </p>
    <h2 class="zr-main-heading text-center mb-5">
      <?php echo $pageContent['region']['RegionName']; ?>
      <?php echo $sectiondata['destinations']['subtitle']; ?>
    </h2>
    <div class="row row-gap-3 gx-3">
      <?php 
                if (count($pageContent['destinations']) > 0) {
                    $count=0;
                    foreach($pageContent['destinations'] as $dkey=>$dvalue) {
                    $count++;  
                ?>
      <div
        class="item col-lg-3 col-md-6 col-sm-6 col-12 <?php echo $count > 4 ? ' zr-hidden-destination-item' : ''; ?>">
        <div class=" zr-trending-place">
          <div class="zr-place-img">
            <?php
                        if(file_exists(IMAGE_PATH."destination/banner/".$dvalue['DestinationID'].".jpg")) {
                            $tourBackground = IMAGE_URL."destination/banner/".$dvalue['DestinationID'].".jpg";
                        }
                        ?>
            <img src="<?php echo $tourBackground; ?>" alt="Australia destination image">
          </div>
          <div class="zr-place-detail">
            <h3><a href="<?php echo DESTINATION_URL; ?><?php echo $dvalue['DestinationFriendlyUrl']?>">
                <?php echo $dvalue['DestinationName']?>
              </a></h3>
            <p class="zr-description">
              <?php  echo implode(' ', array_slice(explode(' ', strip_tags($dvalue['DestinationShortDescription'])), 0, 30)) . '...'; ?>
            </p>
            <a href="<?php echo DESTINATION_URL; ?><?php echo $dvalue['DestinationFriendlyUrl']?>"
              class="d-flex align-items-center justify-content-center gap-2 zr-more-detail">View Trips <i
                class="fa-solid fa-arrow-right-long"></i></a>
          </div>
        </div>
      </div>
      <?php 
                        }
                    }
            ?>

    </div>
    <div class="mt-5 text-center">
      <button id="zr-read-more" class="btn zr-custom-btn zr-custom-btn-hover hover-slide-right"><span
          class="zr-btn-text">
          <?php echo $sectiondata['destinations']['button_text']; ?> <i class="fa-solid fa-angle-down"></i>
        </span></button>
    </div>
  </div>
</section>
<!-- Recommends CTA Starts-->
<section class="zr-recommends-travel">
  <div class="container">
    <div class="zr-recommends-content">
      <div class="zr-recommends-block">
        <div class="row gx-3 align-items-center">
          <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4">
            <div class="zr-recommends-img">
              <img src="<?php echo renderThemeImage('recommends-trips-2025.png'); ?>" alt="Australia recommends badge">
            </div>
          </div>
          <div class="col-xxl-8 col-xl-8 col-lg-8 col-md-8 ">
            <div class="zr-recommends-text ">
                 <h2 class="mb-0">10 Places to discover in 2025</h2>
                  <div class="zr-recommends-btn">
                  <a class="btn zr-custom-btn zr-custom-btn-hover hover-slide-right"
                    href="<?php echo WEBSITE_URL;?>blog/top-ten-must-visit-destinations-in-australia-for-2025-adventures"><span class="zr-btn-text">SEE THE LIST
                    </span></a>
                </div>
               </div>
            </div>
          </div>
        </div>
      </div>
    </div>
</section>
<!-- Recommends CTA Ends-->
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
<!-- Contact Us Starts-->
<?php  
   loadThemePartial('contact-us-sec', '', $footerdata);
?>
<!-- Contact Us ends-->
<?php loadThemePartial("modal-group"); ?>
</div>
<?php
$footcontent = [
   'menuRegionList' => $pageContent['menuRegionList'],
   'setting' => $pageContent['setting'],
];
loadThemePartial("footer-sec", $footcontent, $footerdata); ?>

<div class="modal zr-custom-modal fade" id="regionInfo" tabindex="-1" cr-attached="true" data-bs-backdrop="static"
  data-bs-keyboard="false" aria-labelledby="regionInfoModal" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0">
      <div class="zr-region-know">
        <div class="row ">
          <div class="col-lg-5 pe-0 d-none d-lg-block zr-region-know-left">
            <div class="zr-agent-modal-img">
              <img src="<?php echo renderThemeImage($sectiondata['about_region']['modal_image']); ?>" alt=" Niagara Falls with water thundering down into the river"
                class="zr-overlay-image">
              <h4>
                <?php echo $pageContent['region']['RegionName']; ?>
              </h4>
            </div>
          </div>
          <div class="col-lg-7 ps-lg-0">
            <div class="modal-body pe-0">
              <div class="modal-header zr-modal-header pt-0 ps-0 border-0">
                <h5 class=" zr-modal-heading" id="zr-get-touch-modal-label">
                  <?php echo $pageContent['region']['RegionName']; ?>
                </h5>
                <button id="modalCloseButton" type="button" class="btn-close" data-bs-dismiss="modal"
                  aria-label="Close"></button>
              </div>
              <div class="zr-region-know-para ">
                <?php echo nl2br($pageContent['region']['RegionDescription']); ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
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

  $('#zr-read-more').click(function () {
    $('.zr-hidden-destination-item').slideDown('slow') // Show hidden items
    $(this).hide(); // Hide the "Read More" button
  });
  $("#goto-exploreReg").click(function () {
    $('html,body').animate({
      scrollTop: $("#zr-exploreReg").offset().top - 100
    }, 'slow');
  });

</script>
<?php loadThemePartial("footer-last", '', ''); ?>