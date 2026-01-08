<section class="zr-travel-stories fade-in lazy-background" style="background-image: url('data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=');" data-bg="<?php echo renderThemeImage($sectiondata['blog']['back_image']); ?>">
   <div class="container">
      <h2 class="zr-main-heading text-center text-white"><?php echo $sectiondata['blog']['title']; ?></h2>
      <p class="zr-subheading text-center text-white  "><?php echo $sectiondata['blog']['subtitle']; ?>
      </p>
      <div class="row g-3 zr-justify-content-center">
         <?php
         if (count($partialContent) > 0) {
         $blogs = array_slice($partialContent, 0, 5);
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