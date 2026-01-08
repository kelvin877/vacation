<div class="bodyWrapper">
	<div class="homepageBanner center"  style="background:url(<?=PAGE_IMAGE_URL.$pageName?>.jpg) no-repeat center; background-size:cover;">
        <div id="bannerTitle">
          	<div class="rbold">DISCLAIMER</div>
        </div>
    </div>
    <section>
        <div class="contentWrapper">
            <div>
            <?php
            foreach($disclaimer as $dvalue){
                ?>
                <div class="content txtNavyBlue">
                    <h3><?php echo $dvalue['DCQuestion']; ?></h3>
                    <p id="desc" class="contentTxtSize"><?php echo $dvalue['DCContent']; ?></p>
                </div>
                <?php
            }
            ?>
            </div>
        </div>
    </section>
</div>