<section class="zr-contact-us fade-in lazy-background" style="background-image: url('data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=');" data-bg="<?php echo renderThemeImage($sectiondata['contact_us']['back_image']); ?>">
   <div class="container">
      <div class="zr-contact-detail">
         <h2 class="zr-main-heading text-white"><?php echo $sectiondata['contact_us']['title']; ?></h2>
         <p class="zr-subheading text-white "><?php echo $sectiondata['contact_us']['subtitle']; ?></p>
         <button type="button" class="btn zr-custom-btn zr-custom-btn-hover hover-slide-right" data-bs-toggle="modal"
            data-bs-target="#getTouchPopup"><span class="zr-btn-text mt-0"><?php echo $sectiondata['contact_us']['buttitle']; ?> <i
                  class="fa-solid fa-arrow-right-long"></i></span></button>
         <span><?php echo $sectiondata['contact_us']['call_top_text']; ?><br>
            <a href="<?php echo $sectiondata['contact_us']['call_link']; ?>"
               class="zr-callnow link--underline"><?php echo $sectiondata['contact_us']['call_number']; ?></a></span>
      </div>
   </div>
</section>