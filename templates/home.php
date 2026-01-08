<?php
$start_execution_time = getExecutionTime( $start_execution_time ,' old template/home.php Entry');

require_once(INC_PATH . 'alpha.php');
$start_execution_time = getExecutionTime( $start_execution_time ,' old template/home.php Checkpoint-1');

?>
</head>
<body id="<?php echo $bodyName; ?>" class="<?=$bodyName == 'tour' && !is_null($tourTypeBodyClass) ? ' ' . $tourTypeBodyClass . '' : ''?> transparentHeader">
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-NQQ9729"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<div id="wrapper">
<?php 
if ($pageName == "keywords") {
  $keywordID = array_key_first($keywordPages);

  if ($keywordID != 89) {
      require_once(INC_PATH . 'newheader.php');
      $start_execution_time = getExecutionTime( $start_execution_time ,' old template/home.php !=89 Checkpoint-1.1');
  }
  else{
    require_once(INC_PATH . 'newheader2.php');
    $start_execution_time = getExecutionTime( $start_execution_time ,' old template/home.php =89 Checkpoint-1.1');
  }
} else {
  require_once(INC_PATH . 'newheader.php');
  $start_execution_time = getExecutionTime( $start_execution_time ,' old template/home.php Checkpoint-1.1');
}


// if(isset($_GET['menutest'])){
//   require_once(INC_PATH . 'newheader.php');
// }else{
//   require_once(INC_PATH . 'header.php');
// }


$pageContent = array_filter($pageContent);
if(isset($pageContent) && is_array($pageContent)):
	$counter = NULL;
  foreach($pageContent as $fileName):	
    if(isset($_GET['newPage'])){
      $fileName = "new" . $fileName;
    }
		require_once(CONTENT_PATH . $fileName);
	endforeach;
endif;


$start_execution_time = getExecutionTime( $start_execution_time ,' old template/home.php Checkpoint-2');

// require_once(INC_PATH . 'footer.php');
if ($pageName == "keywords") {
  $keywordID = array_key_first($keywordPages);

  if ($keywordID != 89) {
      require_once(INC_PATH . 'footer.php');
      
        $start_execution_time = getExecutionTime( $start_execution_time ,' old template/home.php !=89 Checkpoint-2.1');
  }
} else {
  require_once(INC_PATH . 'footer.php');
  $start_execution_time = getExecutionTime( $start_execution_time ,' old template/home.php Checkpoint-2');
}

$start_execution_time = getExecutionTime( $start_execution_time ,' old template/home.php Checkpoint-3');

?>
</div><!--End of wrapper-->
<?php  if($pageName=='home') {?>
<script>
$(function() {
	$('#slider').skdslider({ //main slider
          slideSelector: '.slide',
          delay:15000,
          animationSpeed:2500,
          showNextPrev:false,
		      showNav:true,
          showPlayButton:false,
          autoSlide:false,
          animationType:'sliding'
  });
  // populateDestinations('all');  // default populate destinations
  
  //BANNER SLIDER - arrow
  $('.homepageBanner .slide-prev').on('click',function(){
    if($('.slide-navs').find('.active').prev().length == 0){
      $('.slide-navs').children().last().click();
    }else{
      $('.slide-navs').find('.active').prev().click();
    }
  });

  $('.homepageBanner .slide-next').on('click',function(){
    if($('.slide-navs').find('.active').next().length == 0){
      $('.slide-navs').children().first().click();
    }else{
      $('.slide-navs').find('.active').next().click();
    }
  });

/*   $('#slider .slide').on('click', function(){
    window.location.href="/specials";
  }) */
});
</script>
<?php } ?>
<?php 
$start_execution_time = getExecutionTime( $start_execution_time ,' old template/home.php Checkpoint-4');

require_once(INC_PATH . 'omega.php'); 
$start_execution_time = getExecutionTime( $start_execution_time ,' old template/home.php Checkpoint-5');
?>