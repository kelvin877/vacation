<?php
$sectiondata =   loadPageData('contact');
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

<section class="hero-banner contact-banner">
   <div class=" zr-banner-content visible aos-init aos-animate">
   </div>
   <div class="contact-banner-img">
      <img src="<?php echo renderThemeImage($sectiondata['contact_us']['back_image']) ?>">
   </div>
</section>

   <section class="zr-contact-sec">
      <div class="container">
         <div class="row">
            <div class="col-lg-6">
               <div class="contact-sec-form">
                  <div class="contact-sec-form-detail zr-quote-form-step active" id="step-contact">
                     <h3><?php echo $sectiondata['contact_us']['title'] ?></h3>
                     <h4><?php echo $sectiondata['contact_us']['subtitle'] ?></h4>
                     <p><?php echo $sectiondata['contact_us']['description'] ?></p>
                     <form class="zr-message-form" id="contactform1" data-url="<?php echo DOMAIN_NAME;?>/submission/zr-newsubmitMoreQuestions.php">
                        <div class="form-group form-floating mb-3">
                           <input type="text" class="form-control zr-floating-input required" placeholder="Name" id="contact-name" name="name" aria-describedby="emailHelp">
                           <label for="floatingInput">Name</label>
                        </div>
                        <div class="form-group form-floating mb-3">
                           <input type="email" class="form-control zr-floating-input required" placeholder="Email Address" name="email" id="contact-email">
                           <label for="floatingInput">Email Address</label>
                        </div>
                        
                        <div class="form-group form-floating mb-3">
                           <textarea class="form-control zr-floating-textarea required" placeholder="Enter Your Message" name="message" id="contact-description"></textarea>
                           <label for="floatingInput">Question or Comments</label>
                        </div>
                        <div class="zr-contact-submit-btn">
                        <button  type="button" class="btn zr-custom-btn zr-custom-btn-hover hover-slide-right" id="submit-button-contact"><span class="zr-btn-text">Submit</span></button>
                        </div>
                     </form>
                  </div>
                  <div class="zr-quote-form-step zr-quote-confirm" id="thankyou">
                     <div class="zr-quote-detail"> 
                        <div class="zr-quote-thankyou">
                           <img src="<?php echo renderThemeImage('confirm-image.png'); ?>" alt="Mail Icon" >
                           <h3 cass="d-flex justify-content-center zr-modal-heading ">Thank you!</h3>
                           <h4 class="justify-content-center zr-modal-subheading ">Your inquiry has been sent to us successfully.</h4>
                           <p class="justify-content-center">Someone will contact you very soon.</p>
                        </div>
                     </div>
                  </div>
                  <div id="loader-contact" class="loader" style="display: none;">
                     <div class="lds-spinner-box">
                        <div class="lds-spinner">
                           <div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div>
                        </div>
                     </div>
                  </div> 
               </div>
            </div>
            <div class="col-lg-6">
               <div class="contact-sec-detail">
                 
                  <div class="contact-detail">
                      <div><img src="<?php echo renderThemeImage($sectiondata['contact_details_sec1']['icon_img']) ?>"></div>
                     <div class="zr-detail-location">
                        <h3><?php echo $sectiondata['contact_details_sec1']['title'] ?></h3>
                        <?php foreach ($sectiondata['contact_details_sec1']['addresses'] as $addresses) { ?>
                        <h4><?php echo $addresses['Location']; ?></h4>
                        <a href="<?php echo $addresses['link']; ?>"><?php echo $addresses['address_text']; ?></a>
                        <?php } ?>
                     </div>
                  </div>
                   
                  <div class="contact-detail">
                      <div><img src="<?php echo renderThemeImage($sectiondata['contact_details_sec2']['icon_img']) ?>"></div>
                     <div class="zr-detail-mail">
                        <h3><?php echo $sectiondata['contact_details_sec2']['title'] ?></h3>
                        <?php foreach ($sectiondata['contact_details_sec2']['emails'] as $emails) { ?>
                        <p><?php echo $emails['text']; ?> <a href="<?php echo $emails['link']; ?>"><?php echo $emails['email_text']; ?></a></p>
                        <?php } ?>
                     </div>
                  </div>
                 
                  <div class="contact-detail">
                      <div><img src="<?php echo renderThemeImage($sectiondata['contact_details_sec3']['icon_img']) ?>"></div>
                     <div class="zr-detail-questions">
                        <h3><?php echo $sectiondata['contact_details_sec3']['title'] ?></h3>
                        <p><?php echo $sectiondata['contact_details_sec2']['subtitle'] ?></p>
                        <ul class="zr-contact-phones">
                           <li> <a href="<?php echo $sectiondata['contact_details_sec3']['tollfree_link'] ?>"><?php echo $sectiondata['contact_details_sec3']['tollfree_title'] ?></a> </li>
                           <li> <a href="<?php echo $sectiondata['contact_details_sec3']['local_link'] ?>"><?php echo $sectiondata['contact_details_sec3']['local'] ?></a> </li>
                        </ul>
                        <ul class="social-icons">
                           <?php foreach ($sectiondata['contact_details_sec3']['socials_link'] as $socials_link) { ?>
                              <li>
                                 <a href="<?php echo $socials_link['link']; ?>" target="_blank">
                                    <?php echo $socials_link['icon_img']; ?>
                                 </a>
                              </li>
                           <?php } ?>
                        </ul>
                     </div>
                  </div>
                   <div class="contact-detail">
                     <div><img src="<?php echo renderThemeImage($sectiondata['contact_details_sec4']['icon_img']) ?>"></div>
                     <div class="zr-detail-hour">
                        <h3><?php echo $sectiondata['contact_details_sec4']['title'] ?></h3>
                        <ul>
                           <?php foreach ($sectiondata['contact_details_sec4']['days'] as $days) { ?>
                              <li><?php echo $days['text']; ?> <span>-</span> <span><?php echo $days['text2']; ?></span></li>
                           <?php } ?>
                        </ul>
                        <p><span>Note:</span> <?php echo $sectiondata['contact_details_sec4']['note'] ?></p>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
   <section class="zr-contact-map">
      <div class="container-fluid px-0">
      <iframe
         src="<?php echo $sectiondata['map_link'] ?>"
         width="600" height="450" style="border:0; padding:0;" allowfullscreen="" loading="lazy"
         referrerpolicy="no-referrer-when-downgrade"></iframe>
         </div>
   </section>


<?php 
loadThemePartial('newsletter-sec', '', $sectiondata); 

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
  
      function validateStepContact(formname) {




// Clear all previous error messages
$(`${formname} .error-message`).remove();

let isValid = true;

// Validate Contact Name Field
const contactField = $(`${formname} #contact-name`);
if (!contactField.val().trim()) {
    isValid = false;
    contactField.addClass("is-invalid");

    const errorMessage = $("<span>")
        .addClass("error-message text-danger")
        .text("This field is required.");
    contactField.after(errorMessage);
} else {
    contactField.removeClass("is-invalid");
}

// Validate Email Field
const emailField = $(`${formname} #contact-email`);
const emailRegex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;

if (!emailRegex.test(emailField.val().trim())) {
    isValid = false;
    emailField.addClass("is-invalid");

    const errorMessage = $("<span>")
        .addClass("error-message text-danger")
        .text("Please Enter a Valid Email Address.");
    emailField.after(errorMessage);
} else {
    emailField.removeClass("is-invalid");
}


return isValid;
}
   


$('#submit-button-contact').on('click', function(event){
    event.preventDefault();
    // form checked

    const formname = "#contactform1";

    if (validateStepContact(formname)) {
        var title = "Contact Us Page";
        /* if(formname == "#gotaquestionform") title = "Got a question";
        else if(formname == "#contactusform") title = "Contact us"; */

        var formData = {
            'form' : title,
            'name' : $(formname + ' input[name="name"]').val(),
            'email' : $(formname + ' input[name="email"]').val(),
            'message' : $(formname + ' textarea[name="message"]').val(),
            'currentPage': window.location.href
        }
        //console.log(formData)
        var url = document.getElementById("contactform1").getAttribute("data-url");
        const loader = document.getElementById("loader-contact");
        const submitButton = document.getElementById("submit-button-contact");
        submitButton.disabled = true;
        loader.style.display = "block";
    
        $.ajax({
            type: 'POST',
            url: url,
            data: { form: formData },
            dataType: 'json',
            success: function(result, status, xhr) {
                loader.style.display = "none";
               // console.log(result);
                if (xhr.status === 200) { 
                    document.querySelector(".contact-sec-form #step-contact").classList.remove("active");
                    document.querySelector(".contact-sec-form #thankyou").classList.add("active");
                     if(istest == true){ 
                        fbq('track', 'Contact');
                     }
                } else {
                    alert("There was an error submitting the form. Please try again.");
                }
            },
            error: function() {
                loader.style.display = "none";
                alert("There was an error submitting the form. Please try again.");
            },
            complete: function() {
                submitButton.disabled = false;
            }
        }); 
    }
});
});
</script>

<?php loadThemePartial("footer-last", '', ''); ?>