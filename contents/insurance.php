<div class="bodyWrapper insurance">
    <div class="homepageBanner center" style="background:url(<?=PAGE_IMAGE_URL.$pageName?>.jpg) no-repeat center; background-size:cover;">
        <div id="bannerTitle">
            <div class="rbold">INSURANCE</div>
        </div>
    </div>
    <?php
    //Non Canadian
    if(isset($_SESSION['CurrentCountry']) && $_SESSION['CurrentCountry']=="Canada") {
        ?>
        <section class="insurance">
            <div class="contentWrapper txtNavyBlue">
                <div class="companyDetails canadian contentTxtSize">
                    Trip insurance offers peace of mind, as well as financial protection. We encourage you to get trip cancellation and interruption insurance to protect against unforeseen events that might prevent you from travelling or completing your trip. To facilitate this, we offer travel insurance from industry leaders.<br /><br />
                    If you are Canadian, you are able to purchase Manulife Insurance. Click on the link below to learn more about Manulife coverage (Trip cancellation, Non-medical, Package), or call one of our reservation agents for more information and/or a quote for your specific journey.
                    <!-- Trip insurance offers peace of mind, as well as financial protection. 
                    We encourage you to get trip cancellation and interruption insurance to protect against unforeseen events that might prevent you travelling or completing your trip. 
                    To facilitate this, we offer travel insurance from industry leader Manulife Insurance. 
                    Click on the link below to learn more about Manulife coverage (Trip cancellation, Non-medical, Deluxe), 
                    or call one of our reservation agents for more information and / or a quote for your specific journey. -->
                    <span>
                        <img src="../images/Manulife_Banner.jpg" alt="manulife" />
                    </span>
                    <a href="https://www.igoinsured.com/direct/manulifeglobal.aspx?ag=ANDTCAV" target="_blank" title="Request a quote"  rel="nofollow"><div class="insurancequote">Click here for a Manulife Insurance quote</div></a>
                </div>
            </div>
        </section>
        <?php
    }else{
        ?>
        <section class="insurance">
            <div class="contentWrapper txtNavyBlue">
                <div class="companyDetails non-canadian contentTxtSize">
                    Trip insurance offers peace of mind, as well as financial protection. We encourage you to get trip cancellation and interruption insurance to protect against unforeseen events that might prevent you from travelling or completing your trip. To facilitate this, we offer travel insurance from industry leaders.<br /><br />
                    If you are American, you are able to purchase John Hancock Insurance. Click on the link below to learn more about John Hancock coverage (Trip cancellation, Non-medical, Package). You will require the following agency code 11000 when requesting a quote.
                    <!-- We encourage you to get travel insurance to help protect against certain unforeseen events that might prevent you traveling or completing your trip. 
                    To facilitate this, we offer travel insurance from an industry leader, John Hancock Travel Protection. 
                    Click on the link below to learn more about John Hancock coverage or call one of our reservation agents for a quote for your specific journey. -->
                    <span>
                        <img src="../images/johnhancock.jpg" alt="john hancock" />
                    </span>
                    <span class="banner">
                        <img src="../images/insurance-banner.png" />
                        <span>Affordable Coverage and <strong>24 / 7 Emergency Assistance</strong> Serving Over 3 Milion Travelers a Year</span>
                    </span>
                    <a href="https://www.johnhancocktravel.com/?agentcode=11000" target="_blank"  title="Request a quote" rel="nofollow"><div class="insurancequote" style="font-size: 1em;">Click here for a John Hancock Insurance quote</div></a>
                </div>
            </div>
        </section>
        <?php
    }?>
</div>