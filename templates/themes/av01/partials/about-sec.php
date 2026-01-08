<section class="zr-aboutus fade-in lazy-background" style="background-image: url('data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=');" data-bg="<?php echo renderThemeImage($sectiondata['about_us']['back_image']); ?>">
   <div class="container">
      <div class="row">
         <div class="col-lg-7 col-md-8">
            <div class="icon-container position-relative">
               <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="<?php echo renderThemeImage($sectiondata['about_us']['icon_image']); ?>" alt="Star icon" class="zr-about-icon lazy">
               <p class="zr-top-subheading mb-0"><?php echo $sectiondata['about_us']['title']; ?></p>
            </div>
            <h2 class="zr-main-heading mb-3"><?php echo $sectiondata['about_us']['subtitle']; ?></h2>
            <p class="zr-description"><?php echo $sectiondata['about_us']['description']; ?>
            </p>
            <div class="d-flex gap-3">
               <a href="<?php echo LINK_ABOUT_US; ?>" class="btn zr-custom-btn text-white zr-custom-btn-hover hover-slide-right text-uppercase "> <span class="zr-btn-text"> Learn more</span></a>
            </div>
         </div>
      </div>
      </form>
   </div>
</section>