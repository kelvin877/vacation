<section class="zr-newsletter fade-in" style="background-image: url('<?php echo renderThemeImage($sectiondata['newsletter']['back_image']); ?>');">
   <div class="container">
      <div class="row align-items-center">
         <div class="col-xl-5 mb-3 mb-xl-0">
            <h2 class="zr-main-heading text-white"><?php echo $sectiondata['newsletter']['title']; ?></h2>
            <p class="zr-description text-white"><?php echo $sectiondata['newsletter']['subtitle']; ?></p>
         </div>
         <div class="col-xl-7">
            <div class="zr-news-email">
               <form class=" news-email-form form-floating" id="newsletterform1">
                  <?php if (!empty($_GET['gclid'])) { ?> 
                     <input type="hidden" name="gclid" value="<?php echo $_GET['gclid']; ?>">
                  <?php } ?>
                  <div class="row ">
                     <div class="col-md-12">
                     <div class="row align-items-end">
                     <div class="col-md-4 mb-3">
                        <div class="form-floating form-group zr-form-group">
                           <input type="text" class="form-control zr-floating-input" id="news-name" name="news-name" autocomplete="off" placeholder="">
                           <label for="news-name">Name</label>
                           <span class="error text-danger" id="error-news-name"></span>
                        </div>
                     </div>
                     <div class="col-md-5 mb-3">
                        <div class="form-floating form-group zr-form-group">
                           <input type="email" class="form-control zr-floating-input" id="news-email" name="news-email" autocomplete="off" placeholder="">
                           <label for="news-email">Email Address</label>
                           <span class="error text-danger" id="error-news-email"></span>
                        </div>
                     </div>
                     
                     <div class="col-md-3 mb-3 text-end">
                        <button type="button" class="button zr-btn-border zr-custom-btn-hover hover-slide-right" id="submit-button-newsletter"><span>Submit</span></button>
                     </div>
                  </div>
                  </div>
                
                  
               </div>
                <p class="zr-travel-advisor">If you are a travel advisor, please sign up through the <a href="<?php echo LINK_TRAVEL_AGENT_PORTAL; ?>">Travel Advisor Portal</a></p>

            </form>
            <div id="steps2" style="display: none;">
               <h3>Subscription successful. Welcome aboard!</h3>
            </div>
           
         </div>
      </div>
       </div>
      <span class="zr-consent mt-0"> By clicking the submit button, you agree to receive e-newsletters from Anderson Vacations.</span>
      </div>
         <div id="loaders" style="display: none;">
            <div class="lds-spinner-box">
               <div class="lds-spinner">
                  <div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div>
               </div>
            </div>
         </div> 
</section>