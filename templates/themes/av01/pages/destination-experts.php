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

<!-- Navbar -->
<section class="hero-banner zr-destination-expert-banner">
   
   <div class=" zr-banner-content  visible aos-init aos-animate">
  
   </div>
   <div class="zr-expert-banner-content">
      <div class="container">
     <h1>Our Destination Experts</h1>
   </div>
   </div>
</section>
<!-- FAQ starts-->
<section class="zr-destination-expert fade-in">
   <div class="container">
    <div class="zr-destination-expert-header">
    <p class="zr-top-subheading mb-0 text-center">Let our specialists guide you to the best destinations and experiences</p>
    <h2 class="zr-main-heading text-center">Meet our Destination Experts</h2>
    </div>
    <?php  
    if (count($pageContent['staffList']) > 0) {
        foreach ($pageContent['staffList'] as  $svalue) { 
            if($svalue['Position']=="Travel Sales Specialist"  ||  
                $svalue['Position']=="Group Sales Specialist" || 
                $svalue['Position']=="Operations Manager" || 
                $svalue['Position']=="FIT Operations" || 
                $svalue['Position']=="Senior Lead of Group Operations"
                ){
    ?>
                <div class="zr-expert-block " id="expert-<?php echo strtolower(str_replace(' ', '-', $svalue['Name'])); ?>">
                    <div class="zr-expert-cols">
                    <div class="row">
                        <div class="col-xl-4 col-lg-5 col-md-5 col-sm-12 col-12">
                        <div class="zr-expert-img-block">
                            <div class="zr-qInner ">
                                <div class="zr-expert-img">
                                <img  class="lazy" src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="<?php echo 'images/'.$svalue['ImageUrl']; ?>" alt="">
                                </div>
                                <div class="staff-desc">
                                <?php  
                                if (count($svalue['Email']) > 0) {
                                ?>
                                    <p><span class="sprites email"><img src="<?php echo renderThemeImage('mail-icon.svg'); ?>"></span><a target="_blank" href="mailto:<?php echo $svalue['Email']; ?>"><?php echo $svalue['Email']; ?></a></p>
                                <?php  
                                }
                                if (count($svalue['Phone']) > 0) {
                                ?>   
                                    <p><span class="sprites phone"><img src="<?php echo renderThemeImage('call-icon.svg'); ?>"></span><a target="_blank" href="tel:<?php echo $svalue['Phone']; ?>"><?php echo $svalue['Phone']; ?></a></p>
                                <?php  
                                }
                                ?>
                                </div>
                            </div>
                        </div>
                        </div>
                        <div class="col-xl-8 col-lg-7 col-md-7 col-sm-12 col-12">
                        <div class="zr-expert-detail">
                            <div class="staff-title">
                                <h2 class="rregular"><?php echo $svalue['Name']; ?></h2>
                                <p><?php echo $svalue['Position']; ?></p>
                            </div>
                        <p><?php echo $svalue['Content']; ?></p>
                  
                        
                        
                        </div>
                    </div>
                    </div>
                    </div>
                </div>
        <?php  
            }
        }
    }
   ?>
</section>

<?php 
loadThemePartial("modal-group"); 

?>


<?php
$footcontent = [
   'menuRegionList' => $pageContent['menuRegionList'],
   'setting' => $pageContent['setting'],
];

loadThemePartial("footer-sec", $footcontent, $footerdata); 

?>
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
});

   </script>

<?php loadThemePartial("footer-last", '', ''); ?>