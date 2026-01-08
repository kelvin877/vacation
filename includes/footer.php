<footer class="backgroundNavyBlue">
	
    <?php if($pageName=="tour") { ?>
    	<?php include(INC_PATH.'footerMoreQuestions.php'); ?>
    <?php } ?>
    <?php include(INC_PATH.'footerGeneral.php'); ?>
    <div class="footerContainer">
		<div class="footercontent content contentWrapper footerMenu">
			   <div>
                <label for="toggle1" class="newsletter" data-type="accordion"><div class="sprites aboutus"></div><?=$language == 'FR' ? 'À propos de nous' : 'About Us'?></label>
                <input type="checkbox" id="toggle1">
                    <p>
                        <a href='<?php echo LINK_ABOUT_US; ?>' title="<?=$language == 'FR' ? 'À propos de nous' : 'About Us'?>"><?=$language == 'FR' ? 'À propos de nous' : 'About Us'?></a><br />
                        <a href='<?php echo LINK_HOW_WE_TRAVEL; ?>' title="<?=$language == 'FR' ? 'Comment nous voyageons' : 'How We Travel'?>"><?=$language == 'FR' ? 'Comment nous voyageons' : 'How We Travel'?></a><br />
                        <a href='<?php echo LINK_PREFERRED_PARTNERS; ?>' title="<?=$language == 'FR' ? 'Partenaires préférés' : 'Preferred Partners'?>"><?=$language == 'FR' ? 'Partenaires préférés' : 'Preferred Partners'?></a><br />
                        <a href='<?php echo LINK_ACCREDITATIONS; ?>' title="<?=$language == 'FR' ? 'Accréditations &amp; Adhésion' : 'Accreditations &amp; Membership'?>"><?=$language == 'FR' ? 'Accréditations &amp; Adhésion' : 'Accreditations &amp; Membership'?></a><br />
                        <a href="<?php echo LINK_DISCLAIMER; ?>" class="faqfooter" target="_self" title="<?=$language == 'FR' ? 'Clause de non-responsabilité' : 'Disclaimer'?>"><?=$language == 'FR' ? 'Clause de non-responsabilité' : 'Disclaimer'?></a><br />
                  	</p> 
            </div>
            <div>
                <label for="toggle2" class="contactinfo" data-type="accordion"><div class="sprites destinations"></div><?=$language == 'FR' ? 'Régions' : 'Regions'?></label>
                <input type="checkbox" id="toggle2">
                    <p>
                        <?php foreach($regions as $skey=>$svalue) { if($svalue['Hidden']=='Y') continue;?>
                        <a href="<?php echo REGION_URL.$svalue['RegionFriendlyUrl']; ?>" target="_self" title=""><?php echo $svalue['RegionName']; ?></a><br />
                        <?php } ?>
                  	</p> 
            </div>
            <div>
                <label for="toggle3" class="contactinfo" data-type="accordion"><div class="sprites resources"></div><?=$language == 'FR' ? 'Ressources' : 'Resources'?></label>
                <input type="checkbox" id="toggle3">
                    <p>
                        <? /* <a  href="#customquote-popup" rel="modal:open"  target="_self" title="<?=$language == 'FR' ? 'Demandes de groupe personnalisées' : 'Custom Group Requests'?>"><?=$language == 'FR' ? 'Demandes de groupe personnalisées' : 'Custom Group Requests'?></a><br /> */ ?>
                        <a href="<?php echo LINK_CUSTOM_GROUPS?>" target="_self" title="Custom Group Tours">Custom Group Tours</a><br />
						<a href="<?php echo LINK_INSURANCE; ?>" target="_self" title="<?=$language == 'FR' ? 'Assurance' : 'Insurance'?>"><?=$language == 'FR' ? 'Assurance' : 'Insurance'?></a><br />
                        <a href="<?php echo LINK_T_AND_C; ?>" class="faqfooter" target="_self" title="<?=$language == 'FR' ? 'Termes et Conditions' : 'Terms & Conditions'?>"><?=$language == 'FR' ? 'Termes et Conditions' : 'Terms & Conditions'?></a><br />
                        <a href="<?php echo LINK_FAQ; ?>" class="faqfooter" target="_self" title="<?=$language == 'FR' ? 'FAQ\'s' : 'FAQ'?>"><?=$language == 'FR' ? 'FAQ\'s' : 'FAQ'?></a><br />
                        <a href="<?php echo LINK_TESTIMONIAL; ?>" class="faqfooter" target="_self" title="<?=$language == 'FR' ? 'Témoignages' : 'Testimonials'?>"><?=$language == 'FR' ? 'Témoignages' : 'Testimonials'?></a><br />
                        <a class="faqfooter" target="_blank" title="<?=$language == 'FR' ? 'Brochure en ligne' : 'Online Brochure'?>"  href="https://issuu.com/andersonvacationscanada/docs/canada-2023" rel="nofollow" ><?=$language == 'FR' ? 'Brochure en ligne' : 'Online Brochure'?></a><br />
                  	</p> 
            </div>
            <div>
                <label for="toggle4" class="contactinfo" data-type="accordion"><div class="sprites contact"></div>Contact</label>
                <input type="checkbox" id="toggle4">
                    <p>
                        303, 1117 1st Street SW<br />
                        Calgary, AB | T2R 0T9<br />
                        <br />
                        <?=$language == 'FR' ? 'Le numéro vert' : 'Toll Free'?>: <?php echo PHONE_NUMBER;?> <br />
                        <?=$language == 'FR' ? 'Locale' : 'Local'?>: <?php echo PHONE_NUMBER_LOCAL;?><br /><br />
                  	</p> 
            </div>
            <div>
                <label for="toggle5" class="contactinfo" data-type="accordion"><div class="sprites contact"></div><?=$language == 'FR' ? 'Relier' : 'Connect'?></label>
                <input type="checkbox" id="toggle5">
                    <p>
                        <?=$language == 'FR' ? 'Suivez-nous' : 'Follow Us'?>:<br /><a class="sprites facebookIcon" href="https://www.facebook.com/AndersonVacationsCA/" rel="nofollow" target="_blank"></a>&nbsp;<a class="sprites pinterestIcon" href="https://www.pinterest.ca/andersonvacationscanada/" rel="nofollow" target="_blank"></a>&nbsp;<a class="sprites instagramIcon" href="https://www.instagram.com/andersonvacations/" rel="nofollow" target="_blank"></a>
                        <br /><br />
                        <a href="#emailus-popup" rel="modal:open" class="rmedium" title="Email Us"><?=$language == 'FR' ? 'Envoyez-nous un email' : 'Email Us'?> &gt;</a>
                  	</p> 
            </div>
        </div>
        <div class="clearfloat"></div>
        <div class="contentWrapper">
            <div id="copyright">&copy; <?php echo $webDetails['base']['WebsiteName'].' '. date("Y"); ?>, <?=$language == 'FR' ? 'Tous les droits sont réservés' : 'All Rights Reserved'?></div>
        </div>
	</div>
    <!-- LinkedIn Insight Tag -->    	
    <script type="text/javascript"> _linkedin_partner_id = "4589956"; window._linkedin_data_partner_ids = window._linkedin_data_partner_ids || []; window._linkedin_data_partner_ids.push(_linkedin_partner_id); </script><script type="text/javascript"> (function(l) { if (!l){window.lintrk = function(a,b){window.lintrk.q.push([a,b])}; window.lintrk.q=[]} var s = document.getElementsByTagName("script")[0]; var b = document.createElement("script"); b.type = "text/javascript";b.async = true; b.src = "https://snap.licdn.com/li.lms-analytics/insight.min.js"; s.parentNode.insertBefore(b, s);})(window.lintrk); </script> <noscript> <img height="1" width="1" style="display:none;" alt="" src="https://px.ads.linkedin.com/collect/?pid=4589956&fmt=gif" /> </noscript>
</footer>