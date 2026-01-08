<div class="bodyWrapper contact">
    <?php if(!isset($_GET['success']) && !isset($_GET['error'])){
        ?>
        <div class="homepageBanner center" style="background:url(<?=PAGE_IMAGE_URL.$pageName?>.jpg) no-repeat center; background-size:cover;">
            <div id="bannerTitle">
                <div class="rbold">CONTACT US</div>
            </div>
        </div>
        <?php
    }
    ?>
    <section class="contact" <?php if(isset($_GET['success'])) echo 'id="success-bg"'; else if(isset($_GET['error'])) echo 'id="error-bg"' ; ?>>
        <div class="contentWrapper">
            <?php if(isset($_GET['success'])){
                ?>
                    <div class="center msg">
                        <h1>THANK YOU FOR CONTACTING US</h1>
                        <p>Your request has been sent, Thank you!</p>
                    </div>
                <?php
            }else if(isset($_GET['error'])){
                ?>
                <div class="center msg">
                    <h1>FAIL</h1>
                    <p>Your request failed to send, please try again!</p>
                </div>
            <?php
            }else{
            ?>
            <form method="post" action="contact" id="letushelpyouform" >
            <div>
                <div class="title">
                    <div class="rcbold mcolor">LET US HELP YOU</div>
                </div>
                <div class="content row">
                    <!-- <div class="letushelpyou col">
                        <div class="first">
                            <label>First Name:</label><br /><input type="text" name="form[fname]" class="First name" placeholder="First Name"/>
                        </div>
                        <div>
                            <label>Last Name:</label><br /><input type="text" name="form[lname]" class="Last name" placeholder="Last Name"/>
                        </div>
                        <div>
                            <label>Email Address:</label><br /><input type="text" name="form[email]" class="Email" placeholder="Email Address"/>
                        </div>
                        <div>
                            <label>Security: </label><br /><img  id="captcha-img" src="<?php echo IMAGE_URL; ?>CaptchaSecurityImages.php" alt="Captcha" />
                            <br />
                            <input type="text" name="captchacode" placeholder="Type the code shown" />
                        </div>
                        <div>
                            <label>Message:</label><br /><textarea placeholder="Message" name="form[message]"></textarea>
                        </div>
                    </div> -->
                    <div class="col contactus">
                        <div>
                            <div class="center">
                                <span class="sprites contactus"></span> CONTACT US
                            </div>
                            <div>
                                <div>
                                    <p style="color: #d23939; margin-top: 35px">
                                        Due to current social distancing measures our office staff are working remotely. <br />
                                        The best way to contact us is by email
                                    </p>
                                    <!-- Address -->
                                    <p class="title"><span class="sprites address"></span> ADDRESS</span></p>
                                    <span class="desc row">
                                        <div class="col"><b>Calgary Branch: </b></div>
                                        <div class="col">Anderson Vacations 303, 1117 1 Street SW <br /> Calgary, AB, Canada, T2R 0T9</div>
                                    </span>
                                    <span class="desc row">
                                        <div class="col"><b>BC Branch: </b></div>
                                        <div class="col">2148-20800 Westminster Highway <br /> Richmond, BC, Canada, V6V 2W3</div>
                                    </span>
                                    <!-- Phone -->
                                    <p class="title"><span class="sprites phone"></span> PHONE</span></p>
                                    <span class="phone">
                                        <div>(403) 245-6200 <br /> <b>Toll free: </b> 1-866-814-7378</div>
                                    </span>
                                    <!-- Email -->
                                    <p class="title"><span class="sprites email"></span> EMAIL</span></p>
                                    <span class="phone email">
                                        <div><a href="#emailus-popup" rel="modal:open" class="rmedium" title="Email Us">Email Us</a></div>
                                    </span>
                                    <hr />
                                    <div class="whyanderson">
                                        <p><b>WHY ANDERSON ?</b></p>
                                        <p id="list"><span class="sprites smallgroup"></span><span> Over <?php echo YEARS; ?> years offering custom trips and small group tours.</span></p>
                                        <p id="list"><span class="sprites seasonedguide"></span><span> Get the most out of your trip with our seasoned tour guides.</span></p>
                                        <p id="list"><span class="sprites exclusivetour"></span><span> Experience exclusive and unique tours no one else offers.</span></p>
                                        <span class="sprites airplain"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End of row -->
                <!-- <a class="button buttonArrow backgroundNavyBlue txtWhite mediumtext letushelpyou-btn"><input type="submit" value="SEND" /></a> -->
            </div>
            </form>
            <?php
            }
            ?>
        </div>
    </section>
</div>