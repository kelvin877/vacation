<div class="bodyWrapper">
	<div class="homepageBanner center" style="background:url(<?=PAGE_IMAGE_URL.$pageName?>.jpg) no-repeat center; background-size:cover;">
        <div id="bannerTitle">
          	<div class="rbold">FREQUENTLY ASKED QUESTIONS</div>
        </div>
    </div>
    <section>
        <div class="contentWrapper faqs">
            <?php
            foreach($faq as $fvalue){
                ?>
                <div class="faq">
                    <h3>Tour Questions:</h3>
                    <?php foreach($faq[1][1] as $fvalue) {?>
                        <div class="container">
                            <div class="row eachquestion">
                                <div class="col">
                                    <div class="sprites clickable"></div>
                                </div>
                                <div class="col"><h3 class="rmedium"><?php echo $fvalue['FaqQuestion']; ?></h3></div>
                            </div>
                            <div class="desc">
                                <p class="contentTxtSize txtNavyBlue"><?=nl2br($fvalue['FaqContent']);?></p>
                            </div>
                        </div>
                    <?php } ?>
                    <h3>Booking & Flight Questions</h3>
                    <?php foreach($faq[1][2] as $fvalue) {?>
                        <div class="container">
                            <div class="row eachquestion">
                                <div class="col">
                                    <div class="sprites clickable"></div>
                                </div>
                                <div class="col"><h3 class="rmedium"><?php echo $fvalue['FaqQuestion']; ?></h3></div>
                            </div>
                            <div class="desc">
                                <p class="contentTxtSize txtNavyBlue"><?=nl2br($fvalue['FaqContent']);?></p>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            <?php
            }
            ?>
            <div>If you can't find your answer here please <span class="rbold">email bookings@andersonvacations.ca</span> or <span class="rbold">call 1 866 814 7378</span></div>
        </div>
    </section>
</div>


<script type="text/javascript">
    function accordion(){   //Accordion
        if($(this).attr('id') !== "displayed"){
            $('.container').removeAttr('id');
            $('.desc').slideUp(500);
            $('.clicked').each(function(){
                $(this).prev().children().first().css('transform', 'rotate(270deg)');
            });
            
            $(this).attr('id', 'displayed');
            $(this).children().last().slideDown(500);
            //css
            $(this).children().first().children().last().attr('class', 'clicked');
            $(this).children().first().children().first().css('display', 'initial');
            
            //Rotate 
            $(this).children().first().children().first().children().first().css('transform', 'rotate(360deg)');
        }else{
            $(this).removeAttr('id');
            $(this).children().last().slideUp(500);
            $(this).children().first().children().first().children().first().css('transform', 'rotate(270deg)');
        }
    }

$('.container').on('click', accordion);
</script>