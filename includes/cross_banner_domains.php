<?php
if(!isset($_GET['adminBanner'])) {
	$crossDomains	=	array (
		'adventures-abroad'	=>	array (
									'url'	=>	'https://www.adventures-abroad.com',
									'image'	=>	IMAGE_PATH.'cross-domain-banners/adventuresabroad.png',
									'title' => 	'Adventures Abroad',
									'tag'	=>	$language == 'FR' ? 'Visites internationales en petit groupe' : 'International Small Group Tours',
								),
		/*'andersonvacation'	=>	array (
									'url'	=>	'https://www.andersonvacation.com',
									'image'	=>	IMAGE_PATH.'cross-domain-banners/andersonvacation.png',
									'title' => 	'Anderson Vacations',
									'tag'	=>	'Travel within Canada',
								), */
		'magicyachtcharters'=>	array (
									'url'	=>	'https://www.magicyachtcharters.com',
									'image'	=>	IMAGE_PATH.'cross-domain-banners/magicyachtcharters.png',
									'title' => 	'Magic Yacht Charters',
									'tag'	=>	$language == 'FR' ? 'Location de yachts à Vancouver' : 'Vancouver Yacht Charters',
								),
		'educationalworldtours'=>	array (
		 							'url'	=>	'http://www.eduworldtours.com',
		 							'image'	=>	IMAGE_PATH.'cross-domain-banners/educationalworldtours.png',
									'title' => 	'Educational World Tours',
									'tag'	=>	$language == 'FR' ? 'Voyage éducatif' : 'Educational Travel',
		 						),
	);
?>

<script>
	
	
	if($(window).width() <= 1240){
		$('body').removeClass('transparentHeader');
	}
	
	
	$(document).scroll(function(){
		var scrollTop = window.pageYOffset || document.documentElement.scrollTop;
		if(scrollTop >= 100){   //scrolled down
			$('body').removeClass('transparentHeader');
		}else{  // scrolled up
			if($(window).width() <= 1240){
				$('body').removeClass('transparentHeader');
			} else {
				$('body').addClass('transparentHeader');
			}
			
		}
	});
	$( window ).on( "resize", function() {
		var scrollTop = window.pageYOffset || document.documentElement.scrollTop;
		if($(window).width() <= 1240){
			$('body').removeClass('transparentHeader');
		} else {
			if(scrollTop >= 100){
				$('body').removeClass('transparentHeader');
			}else{
				$('body').addClass('transparentHeader');
			}
			
		}
	});
</script>

<style>
	<?php if($tourTypeID!=4) { ?>
.bodyWrapper{
	padding-top: 161px !important;
}
	<?php } ?>

	
	
	body.transparentHeader header.header-navbar .topBar {
		background: linear-gradient(180deg, rgba(0,0,0,0.7085599669555323) 0%, rgba(0,0,0,0.3385599669555323) 70%,rgba(255,255,255,0) 100%) !important;
		backdrop-filter: blur(1.4px);
	}
	body.transparentHeader  .bodyWrapper {
		padding-top: 60px !important;
	}
	body.transparentHeader  .vg-nav > ul > li > a {
		color:#fff !important;	
	}
	body.transparentHeader header  {
		box-shadow: none !important;	
	}
	body.transparentHeader  .largeBackground > img {
		height: max-content !important;
	}
	body.transparentHeader  .largeBackground {
		max-height: 900px;
		overflow: hidden;
	}

	
	
	@media only screen and (max-width: 1123px) {
		body.transparentHeader .bodyWrapper {
			padding-top: 50px !important;
		}
	}
	
	<? if(isset($_GET['newVersion'])){ ?>
	<? } ?>
	
.header-navbar > .block{
	padding-top: 76px;
}
.header-navbar > .block.closed{
	padding-top: 10px;
}
.crossDomainBanner .contentWrapper{
	display: table;
	margin: auto;
}
.crossDomainBanner {
	position:fixed;
	top:0;
	z-index:999;
	padding:5px 0;
	height:63px;
	width:100%;
	display:block;
	background:#fff;	
}
.crossDomainBanner.closed{
	top: -65px;
	/* transition: all 0.5s ease-in; */
}
.crossDomainBanner__spirtes{
	background-image: url('../images/cross-domain-banners/banners-sprites-desktop.png');
	display: block;
	background-repeat: no-repeat;
	background-size: 786px 44px;
	float: left;
	height: 62px;
	position: relative;
	filter: grayscale(1);
	opacity: 0.45;
}
.crossDomainBanner__spirtes--adventures-abroad:hover,
.crossDomainBanner__spirtes--andersonvacation:hover,
.crossDomainBanner__spirtes--magicyachtcharters:hover,
.crossDomainBanner__spirtes--educationalworldtours:hover{
	opacity: 1;
	filter: unset;
}
.crossDomainBanner__spirtes--adventures-abroad{
	width: 215px;
	margin-right: 10px;
	background-size: 606px;
	background-position: 28px 1px;
}
.crossDomainBanner__spirtes--andersonvacation{
	background-position: -270px -8px;
	width: 141px;
	margin-left: 0px;
}
.crossDomainBanner__spirtes--educationalworldtours{
	background-position: -702px -2px;
	width: 103px;
	margin-left: 50px;
	margin-right: 5px;
}
.crossDomainBanner__spirtes--magicyachtcharters{
	background-position: -470px -8px;
	width: 180px;
	margin-left: 30px;
}
.crossDomainBanner__spirtes--andersonvacation:after,
.crossDomainBanner__spirtes--magicyachtcharters:after,
.crossDomainBanner__spirtes--educationalworldtours:after{
	content: '';
	display: block;
	width: 1px;
	height: 32px;
	background: #ccc;
	left: -20px;
	top: 0;
	bottom: 0;
	margin: auto;
	position: absolute;
}
.crossDomainBanner__tagline {
	font-size:0.7em;
	position:absolute;
	left:0;
	right:0;
	margin-right:auto;
	margin-left:auto;
	bottom:6px;
	text-align:center;
	color:#000;
}
@media only screen and (max-width: 1123px) {
	.crossDomainBanner {
		display: none;
	}
	.header-navbar > .block{
		padding-top: 0px;
	}
	.header-navbar > .block.closed{
		padding-top: 0px;
	}
}
/* @media only screen and (max-width: 888px){
	.header-navbar{margin-top: 45px;}
	.bodyWrapper{padding-top: 224px !important; }
	.header-navbar.closed{
		margin-top: 0;
	}
	.header-navbar > .block{
		padding-top: 43px !important;
	}
	.header-navbar > .block.closed{
		padding-top: 0px !important;
	}
}
@media only screen and (max-width: 580px){
	.header-navbar > .block{
		padding-top: 0px !important;
	}
	.crossDomainBanner{
		height: 26px;
	}
	.bodyWrapper{
		padding-top: 165px !important;
	}
	.crossDomainBanner__spirtes{
		background-image: url('../images/cross-domain-banners/banners-sprites.png');
		display: block;
		background-repeat: no-repeat;
		background-size: 361px 22px;
		float: left;
		height: 26px;
		position: relative;
		filter: brightness(0);
		opacity: 0.4;
		background-position-y: 0px;
	}
	.crossDomainBanner__spirtes--andersonvacation{
		background-position-x: -120px;
		width: 70px;
		margin-right: 20px;
	}
	.crossDomainBanner__spirtes--magicyachtcharters{
		background-position-x: -218px;
		width: 100px;
		margin-left: 30px;
	}
	.crossDomainBanner__spirtes--educationalworldtours{
		background-position-x: -330px;
		width: 40px;
		margin-left: 30px;
	}
	.crossDomainBanner__spirtes--adventures-abroad{
		width: 100px;
		background-position:inherit;
		margin-right:20px;
	}
	.crossDomainBanner__spirtes--educationalworldtours:before,
	.crossDomainBanner__spirtes--magicyachtcharters:before,
	.crossDomainBanner__spirtes--andersonvacation:before{
		content: unset;
	}
	.crossDomainBanner__tagline {
		display:none;	
	}
	
} */
</style>

<div class="crossDomainBanner">
	<div class="contentWrapper">
		<?php foreach($crossDomains as $ckey => $cvalue){ ?>
			<a href="<?=$cvalue['url']?>" title="<?=$cvalue['title']?>" target="_blank">
				<div class="<?='crossDomainBanner__spirtes crossDomainBanner__spirtes--'.$ckey?>">
					<span class="crossDomainBanner__tagline"><?=$cvalue['tag']?></span>
                </div>
			</a>
		<?php } ?>
	</div>
</div>
<?php }
?>
<script>
	var p = $( "html" ).first();
	var offset = p.offset();
	if(offset.top >= 50){
			$('.crossDomainBanner').addClass('closed');
			$('.header-navbar .block').addClass('closed');
			$('.header-navbar').addClass('closed');
			//$('.navBar').addClass('showup');
			if($(window).width() <= 1240){
				$(".navBar").css("display", "inline-block");
				$(".destinationSubMenu").removeClass("TopBar");
			}
		}else{
			$('.crossDomainBanner').removeClass('closed');
			$('.header-navbar .block').removeClass('closed');
			$('.header-navbar').removeClass('closed');
			if($(window).width() <= 1240){
				//$(".navBar").css("display", "none");
				$(".destinationSubMenu").addClass("TopBar");
			}
		}
	$(document).scroll(function(){
		if($(document).scrollTop() >= 50){
			$('.crossDomainBanner').addClass('closed');
			$('.header-navbar .block').addClass('closed');
			$('.header-navbar').addClass('closed');
			//$('.navBar').addClass('showup');
			if($(window).width() <= 1240){
				$(".navBar").css("display", "inline-block");
				$(".destinationSubMenu").removeClass("TopBar");
			}
		}else{
			$('.crossDomainBanner').removeClass('closed');
			$('.header-navbar .block').removeClass('closed');
			$('.header-navbar').removeClass('closed');
			if($(window).width() <= 1240){
				//$(".navBar").css("display", "none");
				$(".destinationSubMenu").addClass("TopBar");
			}
		}
	})
</script>