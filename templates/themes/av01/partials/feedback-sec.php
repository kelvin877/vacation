<section class="zr-feedback fade-in lazy-background" style="background-image: url('data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=');"   data-bg="<?php echo renderThemeImage($sectiondata['feedback']['back_image']); ?>">
   <div class="container">
      <div class="row align-items-center">
         <div class="col-lg-6 mb-5 mb-lg-0">
            <p class="zr-subheading mb-0 text-white text-uppercase"><?php echo $sectiondata['feedback']['title']; ?></p>
            <h2 class="zr-main-heading text-white"><?php echo $sectiondata['feedback']['subtitle']; ?></h2>
            <p class="text-white zr-description"><?php echo $sectiondata['feedback']['description']; ?></p>
            <div class="d-flex align-items-center gap-3 zr-platform">
               <a class=" zr-platform-btn text-white mt-1" href="https://g.page/r/CZRXMJ7aTY0AEAI"><img src="<?php echo renderThemeImage($sectiondata['feedback']['sec_image']); ?>"
                  alt="Google"></a>
               <a  class=" zr-platform-btn text-white mt-1" href="https://www.feefo.com/reviews/anderson-vacations"><img src="<?php echo renderThemeImage($sectiondata['feedback']['sec_image2']); ?>"
                  alt="feefo"></a>
            </div>
         </div>
         <div class="col-lg-6">
            <div id="zr-feedback-carousel" class="carousel slide" data-bs-ride="false">
               <div class="owl-carousel owl-theme zr-owl-carousel zr-feedback-owl-carousel">
                  <?php foreach ($partialContent as $testimonial): ?>
                     <?php if(str_word_count($testimonial["Content"]) < 60 ){ ?>
                  <div class="item <?php echo $loop->first ? "active" : ""; ?>">
                     <div class="zr-feedback-item zr-feedback-height">
                        <div class="zr-quote-rating position-relative">
                     <div class="feedback-quote">
                        <p>
                        <img src="<?php echo renderThemeImage('quote-left.svg'); ?>" class="zr-quote-left-icon" alt="Qoute Left Icon">
                       
                        </p>
                        <p>
                        <img src="<?php echo renderThemeImage('quote-right.svg'); ?>" class="zr-quote-right-icon" alt="Qoute Right Icon">
                           
                        </p>
                     </div>
                     <div class="zr-rating-star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i> 
                     </div>
                     </div>
                     <div class="zr-carousel-caption text-white">
                        <p><?php echo htmlspecialchars($testimonial["Content"], ENT_QUOTES, "UTF-8"); ?>
                     </p>
                        <p class="zr-client-name"><?php echo htmlspecialchars($testimonial["Name"], ENT_QUOTES, "UTF-8"); ?></p>
                     </div>
                  </div>
                  </div>
                  <?php 
                     }
               endforeach; ?>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>