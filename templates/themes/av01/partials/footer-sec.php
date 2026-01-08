<footer class="zr-footer fade-in lazy-background" style="background-image: url('data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=');" data-bg="<?php echo renderThemeImage('dots-map-bg.webp') ?>">
      <div class="container">
         <div class="row">
            <div class="col-xl-4 col-lg-6 col-md-12
                  ">
               <div class="footer-content">
                  <a class="navbar-brand" href="<?php echo DOMAIN_NAME; ?>"><img class="lazy" src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" alt="Anderson Vacations logo" data-src="<?php echo renderThemeImage('header-logo.png') ?>"></a>
                  <p class="text-white"><?php echo $sectiondata['footer']['description']; ?></p>
               </div>
            </div>
            <div class="col-xl-2 col-lg-3 col-md-6 col-sm-6 mb-3 mb-sm-0">
               <div class="zr-footer-links">
                  <h3 class="text-white"><?php echo $sectiondata['footer']['menu_1_title']; ?></h3>              
                  <ul>
                     <li><a class="text-white" href="<?php echo LINK_CUSTOM_GROUPS; ?>"  title="Custom Group Tours" target="_self">Custom Group Tours</a></li>
                     <li><a class="text-white" href="<?php echo LINK_INSURANCE; ?>" title="Insurance" target="_self">Insurance</a></li>
                     <li><a class="text-white" href="<?php echo LINK_T_AND_C; ?>" title="Terms & Conditions" target="_self">Terms & Conditions</a></li>
                     <li><a class="text-white" href="<?php echo LINK_FAQ; ?>" title="FAQ" target="_self">FAQ</a></li>
                     <li><a class="text-white" href="<?php echo LINK_TESTIMONIAL; ?>" title="Testimonials" target="_self">Testimonials</a></li>
                     <li><a class="text-white" href="<?php echo LINK_ONLINE_BROCHURE; ?>" title="Online Brochure" target="_blank" rel="nofollow">Online Brochure</a></li>
                     <li><a class="text-white" href="<?php echo LINK_TRAVEL_AGENT_PORTAL; ?>"> Agent Login </a></li>
                  </ul>
               </div>
            </div>
            <div class="col-xl-2 col-lg-3 col-md-6 col-sm-6 ">
               <div class="zr-footer-links">
                  <h3 class="text-white"><?php echo $sectiondata['footer']['menu_2_title']; ?></h3>
                  <ul>
                  <?php foreach($partialContent['menuRegionList'] as $mkey=>$mvalue){ ?>
                     <li><a class="text-white" href="<?php echo REGION_URL.$mvalue['RegionData']['RegionFriendlyUrl']?>"> <?php echo $mvalue['RegionData']['RegionName']?></a></li>
                     <?php } ?>
                  </ul>
               </div>
            </div>
            <div class="col-xl-4 col-lg-7 col-md-8">
               <div class="zr-in-touch">
                  <h3 class="text-white"><?php echo $sectiondata['footer']['foot_box_title']; ?></h3>
                  <ul>
                     <li>
                     <i class='fa-solid fa-phone text-white'></i>
                        <span>
                           <a class="zr-callnow text-white" href="<?php echo $sectiondata['footer']['foot_box_tollfree_link']; ?>"><?php echo $sectiondata['footer']['foot_box_tollfree_title']; ?></a>
                           <a class="zr-callnow text-white" href="<?php echo $sectiondata['footer']['foot_box_local_link']; ?>"><?php echo $sectiondata['footer']['foot_box_local']; ?></a>
                        </span>
                     </li>
                     <li>
                     <i class='fa-solid fa-location-dot text-white'></i>
                        <a href="<?php echo $sectiondata['footer']['map_link']; ?>" target="_blank" class="text-white">
                        <?php echo $sectiondata['footer']['foot_box_address']; ?>
                        </a>
                     </li>
                  </ul>
                  <ul class="social-icons">
                     <?php foreach ($sectiondata['footer']['socials_link'] as $socials_link) { ?>
                        <li>
                           <a href="<?php echo $socials_link['link']; ?>" target="_blank">
                              <?php echo $socials_link['icon_img']; ?>
                           </a>
                        </li>
                     <?php } ?>
                  </ul>
               </div>
            </div>
            <div class="col-12">
               <div id="copyright">© Anderson Vacations <?php echo date('Y');?>, All Rights Reserved</div>
            </div>
         </div>
      </div>
      <div class=" zr-call-fixed-btn">
         <button class="zr-btn-floating zr-call-fixed">
             <a href="<?php echo $sectiondata['footer']['foot_box_tollfree_link']; ?>">
          <i class="fa-solid fa-phone"></i>
            <span><?php echo $sectiondata['footer']['foot_box_tollfree_title']; ?></span>
         </a>
         </button>
      </div>
   </footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>

<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.13.1/jquery-ui.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/dayjs@1/plugin/customParseFormat.js"></script>

<script src="https://cdn.jsdelivr.net/npm/@coreui/coreui-pro@5.6.0/dist/js/coreui.bundle.min.js" integrity="sha384-mLGa1g62d9QzDXVGjvdUasvKUjkIoq7kjvKJsQifgQdr9x+4Ge3SZuGRTHYwvAl/" crossorigin="anonymous"></script>

<script src="https://cdn.jsdelivr.net/npm/dayjs@1/dayjs.min.js"></script>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<?php
if($partialContent['setting']['carousel']==true){
?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<?php
}
?>
<script>
document.addEventListener("DOMContentLoaded", function () {
  // Lazy load for background images
  const lazyBgElements = document.querySelectorAll(".lazy-background");

  const bgObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        const el = entry.target;
        const highResBg = el.getAttribute("data-bg");

        const img = new Image();
        img.src = highResBg;

        img.onload = () => {
          el.style.backgroundImage = `url('${highResBg}')`;
          el.classList.add("loaded");
        };

        observer.unobserve(el); // Stop observing after loading
      }
    });
  });

  lazyBgElements.forEach((el) => bgObserver.observe(el));

  // Lazy load for <img> tags
  const lazyImages = document.querySelectorAll(".lazy");

  const imgObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        const img = entry.target;
        const highResSrc = img.getAttribute("data-src");

        const highResImage = new Image();
        highResImage.src = highResSrc;

        highResImage.onload = () => {
          img.src = highResSrc; // Replace placeholder with the high-quality image
          img.classList.add("loaded"); // Trigger the CSS transition
        };

        observer.unobserve(img); // Stop observing after loading
      }
    });
  });

  lazyImages.forEach((img) => imgObserver.observe(img));
});

</script>

<script src="<?php echo laodThemeJsFile('main.js') ?> "></script>
<script src="<?php echo laodThemeJsFile('popup.js') ?> "></script>