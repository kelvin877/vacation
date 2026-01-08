<?php
if(!isset($_GET['testalert']) && $tourTypeID!=4) {
?>

<style>
.bodyWrapper{
	padding-top: 231px !important;
}
.header-navbar > .block{
	padding-top: 20px;
}
.header-navbar > .block.closed{
	padding-top: 10px;
}
.covid-alert{
	margin-top: 65px;
	text-align: center;
	padding: 15px 0;
	/* background: #007ba7 !important; */
	/* background: #ffff90 !important; */
    background: url(../images/cyber_week_background.jpg) !important;
	border-top: 1px solid rgba(0, 0, 0, 0.05);
	font-size: 0.9em;
	background-size: cover !important;
}
.covid-alert a{	
	/* color: #fff;  */
	color: #14385F;
	position: relative;
}
.covid-alert a:hover{
	text-decoration: underline;
}
.covid-alert a:not(.noalert):before{
	content: '';
    background: url(../images/i_notice.gif) 20px 50% no-repeat;
    display: block;
    width: 60px;
    height: 30px;
    position: absolute;
    left: -70px;
    zoom: 0.75;
}
.covid-alert.closed{
	/* margin-top: -53px; */
	margin-top: 0px;
	display: none;
}
@media only screen and (max-width: 888px){
	.header-navbar{margin-top: 45px;}
	.bodyWrapper{padding-top: 250px !important; }
	.header-navbar.closed{
		margin-top: 0;
	}
	.header-navbar > .block{
		padding-top: 43px !important;
	}
	.header-navbar > .block.closed{
		padding-top: 0px !important;
	}
	.covid-alert{
		margin-top: 25px;
	}
	.topBar:not(.closed) a.main-phone:after{top: 100px;}
	.topBar:not(.closed) .mobile-open{top: 100px;}
}
@media only screen and (max-width: 550px){
	.covid-alert{
		margin-top: 0;
	}
	.header-navbar > .block{
		padding-top: 0px !important;
	}
	.bodyWrapper{
		padding-top: 240px !important;
	}
	.topBar:not(.closed) a.main-phone:after{top: 100px;}
	.topBar:not(.closed) .mobile-open{top: 100px;}
}
</style>

<div class="covid-alert">
	<div class="contentWrapper">
		<!-- <a href="./contact">How to contact us during Covid</a>
        <br /> -->
		<a href="./black-friday-week" target="_blank" style="font-size:22px; font-weight: bold; display:inline-block;" class="noalert">
		<!-- Limited time, only $100 deposits -->
		<!-- Book Now, Travel Later with only a $100 RISK FREE Deposit -->
            <strong>CYBER WEEK IS HERE! $300 OFF Small Group Travel + Free Independent Travel Upgrades. Last Chance—Valid Until Dec 6th!</strong>
	    </a>
	</div>
</div>
<?php }
?>

<script>
	$(document).scroll(function(){
		if($(document).scrollTop() >= 100){
			// $('.covid-alert').addClass('closed');
            $('.covid-alert').css('margin-top', '0px');
			$('.header-navbar .block').addClass('closed');
			$('.header-navbar').addClass('closed');
		}else{
			// $('.covid-alert').removeClass('closed');
            $('.covid-alert').css('margin-top', '65px');
			$('.header-navbar .block').removeClass('closed');
			$('.header-navbar').removeClass('closed');
		}
	})
</script>