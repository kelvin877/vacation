<?php
$sectiondata =   loadPageData('keywords');
$footerdata = loadPageData('footer');
// Page Head Call   
loadThemePartial('head-sec', $pageContent['setting']);


// Body Start 
loadThemePartial('body-start');
?>

  <?php  
      $headerdata = loadPageData('header');  
      loadThemePartial('header-sec', $pageContent, $headerdata);
   ?>

<section class="hero-banner zr-home-banner zr-small-group-banner">
   <div class="hero-slider-container owl-carousel fade-in visible" id="hero-slider" >
      <?php foreach ($sectiondata['slider'] as $slide) { ?>
      <div class="hero-slide animateBackground" style="background-image: url('<?php echo renderThemeImage($slide['slider_image']); ?>');width:100%;">
         <div class="hero-content">
            <div class="zr-hero-content-details text-center">
               <h1><?php echo htmlspecialchars($slide['title'] ); ?></h1>
               <p><?php echo htmlspecialchars($slide['subtitle'] ); ?></p>
                  <a type="button" class="hero-link zr-btn-border zr-border-btn-hover" data-bs-toggle="modal" data-bs-target="#getTouchPopup"><span class="zr-btn-text"><?php echo htmlspecialchars($slide['button_title'] ); ?></span></a>
            </div>
         </div>
      </div>
      <?php } ?>
   </div>
</section>


   <!-- Small Group Tours Section start here -->
   <section class="zr-discoverTour">
      <div class="container">
         <div class="row">
            <div class="col-lg-6">
               <div class="zr-discoverTour-img">
                  <img class="lazy" src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="<?php echo renderThemeImage($sectiondata['about_us']['back_image']); ?>" alt="Happy travelers">
               </div>
            </div>
            <div class="col-lg-6 align-self-center">
               <div class="zr-discoverTour-text pt-md-0 pt-5">
                  <h2 class=""><?php echo $sectiondata['about_us']['title']; ?></h2>
                  <p class="mb-0"><?php echo $sectiondata['about_us']['description']; ?></p>

                  <p class="mb-0"><?php echo $sectiondata['about_us']['description2']; ?></p>

                 
                  <button id="gototrips" class="btn zr-discoverTour-btn-hover zr-discoverTour-btn-hover1 hover-filled-slide-right"><span>Explore More</span></button>
               </div>
            </div>

         </div>
      </div>
   </section>

   <!-- small-group-tour section start here -->
   <section class="zr-small-group-tour lazy-background" style="background-image: url('data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=');" data-bg="<?php echo renderThemeImage($sectiondata['service']['back_image']); ?>">
      <h2 class="zr-small-group-tour-heading zr-main-heading"><?php echo $sectiondata['service']['title']; ?></h2>
      <div class="zr-small-group-tour-container">
      <?php foreach ($sectiondata['service']['items'] as $service) { ?>
         <div class="zr-small-group-tour-block">
            <div class="d-flex align-items-center justify-content-between">
               <h3 class="text-white"><?php echo htmlspecialchars($service['number'] ); ?></h3>
               <img class="arrows lazy" src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="<?php echo renderThemeImage($service['icon_link']); ?>" alt="Arrow icon">
            </div>
            <div class="zr-egroup-tour-Description">
               <h4 class="text-white"><?php echo htmlspecialchars($service['title'] ); ?></h4>
               <p class="text-white mb-0"> <?php echo htmlspecialchars($service['description'] ); ?></p>
            </div>
         </div>
         <?php } ?>
      </div>
   </section>





   <!-- Small Group Tours Section start here -->

<?php
// trending starts
   if (count($pageContent['zrkeywordTours']) > 0) {
?>
<section class="zr-trending fade-in" id="featuredTours">
   <div class="container">
    
   <h2 class="zr-main-heading text-center mb-0"><?php echo $sectiondata['feature_trips']['subtitle']; ?></h2>
      <p class="zr-subheading text-center mb-4"><?php echo $sectiondata['feature_trips']['title']; ?></p>
      <div class="row g-3 zr-justify-content-center zr-trending-owl-carousel" id="featuredToursContainer">
         <?php
            foreach ($pageContent['zrkeywordTours'] as $skey => $svalue) {
         ?>
            <div class="item col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-sm-6 mb-2 mb-lg-0 visible">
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
   } 
// trending Ends
 
// Feedback Section Start
   loadThemePartial('feedback-sec', $pageContent["testimonials"], $sectiondata);
// Feedback Section End
?>

<section class="zr-travel-stories fade-in lazy-background" style="background-color:#fff;background-image: url('data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=');" data-bg="<?php echo renderThemeImage($sectiondata['blog']['back_image']); ?>">
   <div class="container">
      <h2 class="zr-main-heading text-center "><?php echo $sectiondata['blog']['title']; ?></h2>
      <p class="zr-subheading text-center  "><?php echo $sectiondata['blog']['subtitle']; ?>
      </p>
      <div class="row g-3 zr-justify-content-center">
         <?php
         if (count($pageContent['blogs']) > 0) {
         $blogs = array_slice($pageContent['blogs'], 0, 3);
         foreach  ($blogs as $blog) {     
      ?>
         <div class=" col-lg-4 mb-4 mb-lg-0">
            <div class="zr-travel-blog">
               <a href="<?php echo DOMAIN_NAME; ?>/blog/<?php echo $blog['PostFriendlyUrl']?>" target="_self">
                  <div class="zr-travel-img">
                     <img class="lazy" src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="<?php echo DOMAIN_NAME; ?>/images/blogs/banner/<?php echo $blog['PostSEOImage']; ?>"
                        alt="Blog post image">
                  </div>
               </a>
               <div class="zr-blog-content zr-travel-height">
                  <h3><a href="<?php echo DOMAIN_NAME; ?>/blog/<?php echo $blog['PostFriendlyUrl']?>" target="_self"
                        title="<?php echo $blog['PostName']?>"> <?php echo $blog['PostName']; ?></a></h3>
                  <a href="<?php echo BLOG_URL.$blog['PostFriendlyUrl']?>" target="_self"
                     title="<?php echo $blog['PostName']?>" class="read-more">Read More</a>
               </div>
            </div>
         </div>
         <?php 
         }
         }
         else{

         
      ?>
      <div class="col-12">
            <p class="text-center text-white">No content available yet.</p>
      </div>
      <?php 
         }
      ?>
      </div>
      <div class="mt-5 text-center zr-all-blogs">
        <a href="<?php echo BLOG_URL;?>" class="btn zr-custom-btn zr-custom-btn-hover hover-slide-right"><span class="zr-btn-text">View all Blogs <i class="fa-solid fa-angle-right"></i></span></a>
      </div>
   </div>
</section>



<?php
// Newsletter Section Start
    loadThemePartial('newsletter-sec', '', $sectiondata); 
// Newsletter Section Ends
// Contact Us Section Starts
   loadThemePartial('contact-us-sec', '', $footerdata);
// Contact Us Section Ends  

    loadThemePartial("modal-group"); 
?>
<?php
$footcontent = [
   'menuRegionList' => $pageContent['menuRegionList'],
   'setting' => $pageContent['setting'],
];

loadThemePartial("footer-sec", $footcontent, $footerdata); ?>



<script>
   $(document).ready(function() {
      var $element = $('.zr-qInner');
      var stickyOffset = 155; // distance from top
      $(window).scroll(function() {
         if ($(window).scrollTop() > stickyOffset) {
            $element.css({
               'position': 'sticky',
               'top': stickyOffset + 'px',
               'z-index': '1' // Ensure it's above other elements
            });
         } else {
            $element.css({
               'position': 'static'
            });
         }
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

   document.getElementById('gototrips').addEventListener('click', function() {
 
   const target = document.getElementById('featuredTours');
        const offset = -150; // Adjust this value to scroll slightly above the section

        const targetPosition = target.getBoundingClientRect().top + window.scrollY + offset;

        window.scrollTo({
            top: targetPosition,
            behavior: 'smooth' // Enables smooth scrolling
        });
 
   });
   window.addEventListener("scroll", function () {
      const heroSlider = document.querySelector(".hero-slider-container");
      const scrollPosition = window.scrollY;
      // Adjust the scale factor as needed, e.g., 1 + scrollPosition / 1000
      const scaleFactor = 1 + scrollPosition / 4000;
      // Apply the scale to the background image using `transform`
      heroSlider.style.backgroundSize = `${100 * scaleFactor}% auto`;
   });

});
</script>

<?php loadThemePartial("footer-last", '', ''); ?>