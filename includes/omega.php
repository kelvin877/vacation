<?php
if(isset($_GET['popuptest'])){
  include(INC_PATH.'customQuotePopupTest.php');
}
else{
  include(INC_PATH.'customQuotePopup.php');
}


include(INC_PATH.'howWeTravelPopup.php');
include(INC_PATH.'contactUsPopup.php');
include(INC_PATH.'gotAQuestionPopup.php');

if(isset($_GET['newsletter'])){ //only direct url can be accessed to newsletter popup from homepage
       include(INC_PATH.'footerGeneral.php');
}

if($pageName == "home") {
  include(INC_PATH.'emergencyMsgPopup.php');
}

include(INC_PATH . 'newBrochurePopup.php');

?>

<?php // Nov 06 2019 removed as per Ryan 

//Tawk.to Script
//include(INC_PATH.'TawkTo.php');

//Call Rail
//include(INC_PATH.'callRail.php');
?>

<? // Experiment Javascript load CSS - TO BE CONTINUED

/* <script>
var cb = function() {
  var l = document.createElement('link'); l.rel = 'stylesheet';
  l.href = '../css/layout.css';
  var h = document.getElementsByTagName('head')[0]; h.parentNode.insertBefore(l, h);
};
var raf = requestAnimationFrame || mozRequestAnimationFrame ||
	webkitRequestAnimationFrame || msRequestAnimationFrame;
if (raf) raf(cb);
else window.addEventListener('load', cb);
</script> */ ?>

<?php if($pageName=="tour-reservation") { ?><script type="text/javascript" src="<?=JS_PATH?>trip-reservation.js" async></script><?php } ?>
<?php if(!isset($_GET['admintest'])){?>
  <script src="<?=JS_PATH?>jfunctions.js" async></script>
  <script src="<?=JS_PATH?>popup.js"></script>
<?php } ?>
  <!-- <script type="text/javascript">
    (async() => {
      console.log('Waiting for Tawk to load.');
      while (!window.hasOwnProperty("Tawk_API")) {
        await new Promise(resolve => setTimeout(resolve, 1000));
      }
      console.log('Tawk has loaded');
    })();
  </script> -->
  
  <? if(isset($_GET['ajax'])) { ?>
  	<script>
  		$.ajax({
			type: 'POST',
			url: 'https://tg3access.com:444/testingajaxco.php',
			data: {
			   'firstname': 'test',
			},
			success: function(result) {
			   console.log(result);
			}
		 });

	</script>
  <? } ?>

<script src="<?=JS_PATH?>vgnav.min.js?v=<?=$scriptRefresh?>" async></script>

</body>
</html>