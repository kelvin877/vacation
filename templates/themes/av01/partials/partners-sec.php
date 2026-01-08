<section class="zr-partner fade-in">
   <div class="container">
      <h2 class="zr-main-heading text-center"><?php echo $sectiondata['partners']['title']; ?></h2>
      <p class=" zr-description text-center"><?php echo $sectiondata['partners']['subtitle']; ?></p>
      <?php
         if (count($partialContent) > 0) {
      ?>
      <div class="owl-carousel owl-theme zr-owl-carousel zr-partner-owl-carousel">
        <?php
            foreach ($partialContent as $fvalue) {
        ?>
         <div class="item">
            <?php if($fvalue['FeaturedPartnerLink']){ ?>
            <a href="<?php echo $fvalue['FeaturedPartnerLink']; ?>" target="_blank" rel="nofollow">
               <?php } ?>
               <img class="lazy" src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="<?php echo  IMAGE_URL?>featured_partner/thumbnail/<?php echo $fvalue['ThumbnailUrl']?>"
                  title="<?php echo $fvalue['FeaturedPartnerTitle']; ?>" alt="">
               <?php if($fvalue['FeaturedPartnerLink'] !== ""){ ?>
            </a>
            <?php } ?>
         </div>
        <?php 
            } 
        ?>
      </div>
      <?php 
         }
      ?>
   </div>
   </div>
</section>