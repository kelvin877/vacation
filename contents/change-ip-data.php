<div class="bodyWrapper testimonials">
    <div class="homepageBanner center" style="background:url(<?=PAGE_IMAGE_URL.$pageName?>.jpg) no-repeat center; background-size:cover;">
        <div id="bannerTitle">
          	<div class="rcbold"><span><i>CHANGE IP DATA</i></span></div>
        </div>
    </div>
    <section>
        <div class="contentWrapper currency-wrapper">
            <h1>What is your IP data?</h1>
            <!-- Display current currency -->
            <p><span>Your IP: </span><span><?php echo $clientIP; ?></span></p>
            <p><span>Your Current Country: </span><span><?php echo $_SESSION['CurrentCountry']; ?></span></p>
            <p><span>Your Currency: </span><span><?php echo $_SESSION['CurrencyCode']; ?></span></p>
            <hr />
            <h1>Change IP data</h1>
            <form method="post">
                <div class="row">
                    <div class="col">Choose IP data: </div>
                    <div class="col">
                        <div class="selected">
                            <select name="form[currency]">
                                <option value="CAD" <?php if($_SESSION['CurrencyCode'] == 'CAD') echo 'selected'; ?> >Canada (CAD)</option>
                                <option value="USD" <?php if($_SESSION['CurrencyCode'] == 'USD') echo 'selected'; ?> >United States (USD)</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <input type="submit" value="Submit" />
                </div>
            </form>
        </div>
    </section>
</div>