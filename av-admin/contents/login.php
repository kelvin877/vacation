<div class="loginBoxLoc">
	<form method="post" action="<?=LINK_LOGIN?>">
	<div class="loginBox backgroundNavyBlue txtWhite caps abscenter curvedBox">
    	<span class="osbold allcaps center">log into anderson vacations admin center</span>
        <?php if(isset($error)) { ?>
			<div class="backgroundLightRed txtRed curvedBox error">Wrong Username / Password Combo. Please Try Again!</div>
		<? } else { echo '<p>&nbsp;</p>'; }?>
        
		<input type="hidden" name="login[prevPage]" value="<?php if(isset($prevPage) && !empty($prevPage) && $prevPage!='login') echo $prevPage; else echo './'; ?>">
    	<div>
        	<label>username</label>
            <input type="text" placeholder="Username" name="login[username]" />
        </div>
        <div>
        	<label>password</label>
            <input type="password" placeholder="Password" name="login[password]" />
        </div>
        <div class="center">
        	<br />
            <input type="submit" class="brightButton allcaps inline" value="sign in" />
            <div class="inline">
                <a style="padding: 8px 16px; vertical-align: top;"class="button brightButton allcaps osbold" href="forgot-password" target="_self" title="Forgot Password?">Forgot Password?</a>
            </div>
        </div>
    </div>
    </form>
</div>