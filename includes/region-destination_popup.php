<?php if(isset($_GET['preview'])) { ?>

<style>
.backgroundGrayBlue {
	background: #4f9fd4;
}
.selectDestination  {
	font-family:rbold;
	width: 290px;
	padding: 10px 18px;
	font-size: 1.2em;
	color: #fff;
	margin:0 auto;
	border-radius:3px;
	display: block;
}
.darkenedBackground, #region-destination_search-popup {
	display:none;
}
.darkenedBackground.active {
	position:absolute;
	width:100%;
	height:100%;
	top:0;
	z-index: 9999;
	background:rgba(0,0,0,0.7);
}
#region-destination_search-popup.active {
	position:fixed;
	z-index:9999;
	width:400px;
	height:450px;
	left:0;
	right:0;
	top:0;
	margin:0 auto;
	transform: translateY(35%) scale(1);
	background:rgba(220,220,220,1);
	border-radius:5px;
	z-index: 10000;
	overflow-y:auto;
	box-shadow: 0px 0px 5px rgba(0,0,0,0.8),0px 0px 15px rgba(0,0,0,0.6);
	transition: height 0.2s ease;
}
#region-destination_search-popup #rdform .rdHeader {
	padding:35px 0;
	width:100%;
	text-align:center;
	border:0 solid rgba(200,200,200,1);
	border-collapse:collapse;
	border-width: 0 0 1px 0;
}
#region-destination_search-popup .container {
	height: 100%;
	width: 100%;
	display: block;
	overflow: hidden;
	position: absolute;	
}
#region-destination_search-popup .close {
	display:inline-block;
	padding:4px 2px;
	transform:rotate(45deg) scale(1.4);
	right:20px;
	font-size:1.8em;
	cursor:pointer;
	position: absolute;
	z-index: 1;
}
#region-destination_search-popup #rdform fieldset {
    border: none;
    box-sizing: border-box;
    text-align: center;
    overflow-y: hidden;
    position: absolute;
    width: 100%;
    height: calc(100%);
}

/*Hide all except first fieldset*/
#region-destination_search-popup fieldset:not(:first-of-type) {
	display: none;
}

#region-destination_search-popup fieldset input[type=button].nextPlan, #region-destination_search-popup fieldset a {
	width:100%;
	border:0 solid rgba(200,200,200,1);
	border-collapse:collapse;
	border-width: 0 0 1px 0;
	padding:14px 22px;
	background: url(../images/rightfacingarrow.png) no-repeat center #fff;
	background-position:  calc(100% - 20px) 17px;
	color: #4f9fd4;
	text-align:left;
	font-size:0.92em;
	cursor:pointer;
	display:block;
}
#region-destination_search-popup fieldset input[type=button].nextPlan:hover, #region-destination_search-popup fieldset a:hover {
	background: url(../images/wrightfacingarrow.png) no-repeat center rgb(57,149,206);
	background: url(../images/wrightfacingarrow.png) no-repeat center -moz-linear-gradient(top, rgba(57,149,206,1) 0%, rgba(79,159,212,1) 50%, rgba(57,149,206,1) 100%);
	background: url(../images/wrightfacingarrow.png) no-repeat center -webkit-linear-gradient(top, rgba(57,149,206,1) 0%,rgba(79,159,212,1) 50%,rgba(57,149,206,1) 100%);
	background: url(../images/wrightfacingarrow.png) no-repeat center linear-gradient(to bottom, rgba(57,149,206,1) 0%,rgba(79,159,212,1) 50%,rgba(57,149,206,1) 100%);
	
	background-position: calc(100% - 20px) 17px;
	font-family:rbold;
	color:#fff;
	padding:13px 22px;
}
#region-destination_search-popup fieldset input[type=button].previousPlan {
	position:absolute;
	top:40px;
	left: 24px;
	background: url(../images/rightfacingarrow.png) no-repeat center;
	transform: rotate(180deg);
	filter: brightness(0.52) hue-rotate(10deg);
	width:20px;
	height:20px;
	border:none;
	line-height:90px;
	cursor:pointer;
}
.scrollable {
	height: calc(100% - 125px);
	overflow-y:scroll;
	overflow-y: -moz-scrollbars-none;
	scrollbar-width:none;
}
.scrollable::-webkit-scrollbar {
    width: 0px;
    background: transparent; /* make scrollbar transparent */
}
.selectDestination.buttonArrow::after {
	transform: rotate(270deg);
	-moz-transform: rotate(270deg);
	background-position: -693px -31px;
	text-decoration: none;
}
.downArrow {
	display:none;
	z-index:9;
	position:absolute;
	bottom:0;
	cursor:pointer;
	margin:0 auto;	
	left:0; right:0;
}
.downArrow img {
	display:block;
	margin:0 auto 3px;	
}

@media only screen and (min-width: 2248px) {
	#region-destination_search-popup {
		transform: scale(1.3) translateY(55%) !important;
	}
}
@media only screen and (max-width: 600px) {
	#region-destination_search-popup {
		transform: translateY(28%) !important;
	}
	.scrollable {
		overflow-y:auto;
	}
	/*.downArrow, .upArrow {
		display:none !important;	
	} */
}

</style>
<div class="darkenedBackground"></div>
<div id="region-destination_search-popup">
    <div class="mobile">
    	<div class="container">
        <div class="close">+</div>
		<!-- multistep form -->
        	<form id="rdform" action="thank-you" method="post">
            <!-- fieldsets -->
            <fieldset id="firstPlan">
                <div class="rdHeader"><h2 class="rmedium slightlymediumlargetext txtNavyBlue">Which Region?</h2></div>
                <?php foreach($regions as $skey=>$svalue){ if($svalue['Hidden'] == 'Y') continue; ?>
                <input type="button" name="next" class="nextPlan action-button submiteHost btnToStep2" data-value="<?=$skey?>" value="<?=$svalue['RegionName']?>" />
                <?php } ?>
            </fieldset>
            <fieldset>
                <div class="rdHeader"><h2 class="rmedium slightlymediumlargetext txtNavyBlue">Select Your Destination:</h2></div>         
                <div id="ajaxDataReceive" class="scrollable"></div>
                <input type="button" name="previous" class="previousPlan action-button btnBackToStep1" />
            </fieldset>
        </form>
        </div>
	</div>
	<div class="downArrow"><img src="<?=IMAGE_URL.'selectDownArrow.png'?>"></div>
	<div id="clear" style="clear:both;"></div>
</div>

<script>

var current_fs, next_fs, previous_fs; //fieldsets
var left, opacity, scale; //fieldset properties which we will animate
var animating; //flag to prevent quick multi-click glitches
var defaultWindowSize	=	450;
var extraSpacingBelow	=	320;
var fadeSpeed			=	150;


$(".nextPlan").click(function(){
	if(animating) return false;
	animating = true;
	
	current_fs = $(this).parent();
	next_fs = $(this).parent().next();

	//activate next step on progressbar using the index of next_fs
	$("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");
	
	//show the next fieldset
	next_fs.show(); 
	//hide the current fieldset with style
	current_fs.animate({opacity: 0}, {
		step: function(now, mx) {
			//as the opacity of current_fs reduces to 0 - stored in "now"
			//1. scale current_fs down to 80%
			scale = 1 - (1 - now) * 0.2;
			//2. bring next_fs from the right(50%)
			left = (now * 50)+"%";
			//3. increase opacity of next_fs to 1 as it moves in
			opacity = 1 - now;
			current_fs.css({'transform': 'scale('+scale+')'});
			next_fs.css({'left': left, 'opacity': opacity});
		}, 
		duration: 800, 
		complete: function(){
			current_fs.hide();
			animating = false;
		}, 
		//this comes from the custom easing plugin
		easing: 'easeInOutBack'
	});
});

$(".previousPlan").click(function(){
	if(animating) return false;
	animating = true;
	
	current_fs = $(this).parent();
	previous_fs = $(this).parent().prev();
	
	//de-activate current step on progressbar
	$("#progressbar li").eq($("fieldset").index(current_fs)).removeClass("active");
	
	//show the previous fieldset
	previous_fs.show(); 
	//hide the current fieldset with style
	current_fs.animate({opacity: 0}, {
		step: function(now, mx) {
			//as the opacity of current_fs reduces to 0 - stored in "now"
			//1. scale previous_fs from 80% to 100%
			scale = 0.8 + (1 - now) * 0.2;
			//2. take current_fs to the right(50%) - from 0%
			left = ((1-now) * 50)+"%";
			//3. increase opacity of previous_fs to 1 as it moves in
			opacity = 1 - now;
			current_fs.css({'left': left});
			previous_fs.css({'transform': 'scale('+scale+')', 'opacity': opacity});
		}, 
		duration: 800, 
		complete: function(){
			current_fs.hide();
			animating = false;
		}, 
		//this comes from the custom easing plugin
		easing: 'easeInOutBack'
	});
	$("#region-destination_search-popup.active").height(defaultWindowSize);
	$("#region-destination_search-popup.active").css({"transform":"translateY(35%) scale(1)"});
	$(".downArrow").hide();
	$(".upArrow").hide();
});

$(".submiteHost").click(function() {
	$("#ajaxDataReceive").html('');	
	$(document.body).css({'cursor' : 'wait'});
	var values	=	{};
	values	=	{id:$(this).attr("data-value"), name:$(this).val()};
	$.ajax({
	  url: "../../ajax/regionDestination_popup.php",  // GET DESTINATION RESULTS
	  data: values,
	  type: 'post',
	  success: function(data) {
		  $(document.body).css({'cursor' : 'default'});
		  $("#ajaxDataReceive").html(data);
		  if($(".destinationContent").innerHeight()>350) {
			  scrollable($(".destinationContent").innerHeight());	
		  }
	  }
	});
});


$("#region-destination_search-popup .close").click(function() {
	$(".darkenedBackground").trigger( "click" );
});


function openRegionDestinationPopUp() {
	$(".darkenedBackground").addClass("active");
	$("#region-destination_search-popup").addClass("active");
	$("body").css({"overflow":"hidden"});
	$(".darkenedBackground").fadeIn(fadeSpeed);
	$("#region-destination_search-popup").fadeIn(fadeSpeed);
}
$( ".darkenedBackground" ).click(function() {
	$(".previousPlan").trigger( "click" );
	$(".darkenedBackground").fadeOut(fadeSpeed, function() {
		$(".darkenedBackground").removeClass("active");
	});
	$("#region-destination_search-popup").fadeOut(fadeSpeed, function() {
		$("#region-destination_search-popup").removeClass("active");
	});
	$("body").css({"overflow":"auto"});
});

function scrollable(height) {
	$(".downArrow").show();
	window.windowHeight = defaultWindowSize+(height-extraSpacingBelow);
}
$(".downArrow").click(function() {
	$("#ajaxDataReceive").animate({ scrollTop: $(document).height() }, 1000);
	$("#region-destination_search-popup.active").height(window.windowHeight);
	heightAdjustment	=	(350/window.windowHeight)*35;
	$("#region-destination_search-popup.active").css({"transform":"translateY("+heightAdjustment+"%) scale(1)"});
	$(".downArrow").hide();
});
</script>




<?php } ?>