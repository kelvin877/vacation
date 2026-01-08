<?php if ($emailSent) { ?> 
<div class="loginBoxLoc">
    <div class="loginBox backgroundNavyBlue txtWhite abscenter curvedBox" style="text-align: center;">
        <div class="osbold center">
            The password reset email has been sent to your email address.<br />
            Please click the link within the email to reset your password.
        </div>
        <p>&nbsp;</p>
        <a class="brightButton allcaps center button" href="login" target="_self" title="Login">Back to Login Page</a>
        <p>&nbsp;</p>
    </div>
</div>
<?php } else if ($hashError) { ?>
    <div class="loginBoxLoc">
    <div class="loginBox backgroundNavyBlue txtWhite abscenter curvedBox" style="text-align: center;">
        <div class="osbold center">
            The password reset link is invalid or has expired.<br />Please try to request a password reset again.
        </div>
        <p>&nbsp;</p>
        <a class="brightButton allcaps center button" href="forgot-password" target="_self" title="Forgot Password">Back to Forgot Password Page</a>
        <p>&nbsp;</p>
    </div>
</div>
<?php } else if ($emailConfirmation) { ?>
    <div class="loginBoxLoc">
	<form method="post" action="forgot-password">
        <div class="loginBox backgroundNavyBlue txtWhite abscenter curvedBox">
            <div class="osbold allcaps center">Enter your new password</div>
            <?php if ($passwordError) { ?>
            <div class="backgroundLightRed txtRed curvedBox error">The two passwords entered must be equal!</div>
            <?php } else { ?>
            <p>&nbsp;</p>
            <?php } ?>
            <input type="hidden" name="form[userID]" value="<?=$userID?>">
            <div>
                <label>Password</label>
                <input type="password" placeholder="Password" name="form[password]" required />
            </div>
            <div>
                <label>Password</label>
                <input type="password" placeholder="Confirm Password" name="form[confirmPassword]" required />
            </div>
            <div>
                <br />
                <input type="submit" class="brightButton allcaps center block" value="submit" />
            </div>
        </div>
    </form>
</div>
<?php } else if ($reset) { ?>
    <div class="loginBoxLoc">
    <div class="loginBox backgroundNavyBlue txtWhite abscenter curvedBox" style="text-align: center;">
        <div class="osbold center">
            Your password has been reset successfully.<br />
            You can now login to your account with the new password.
        </div>
        <p>&nbsp;</p>
        <a class="brightButton allcaps center button" href="login" target="_self" title="Login">Back to Login Page</a>
        <p>&nbsp;</p>
    </div>
</div>
<?php } else { ?> 
<div class="loginBoxLoc">
	<form method="post" action="forgot-password">
        <div class="loginBox backgroundNavyBlue txtWhite abscenter curvedBox">
            <div class="osbold allcaps center">Enter your email address</div>
            <?php if ($error) { ?>
            <div class="backgroundLightRed txtRed curvedBox error">The email address you entered does not exist!</div>
            <?php } else if ($emailNotSent) { ?>
            <div class="backgroundLightRed txtRed curvedBox error">There was a problem with sending the password reset email. Please try again.</div>
            <?php } else if ($formatError) { ?>
            <div class="backgroundLightRed txtRed curvedBox error">The email address you entered is in an incorrect format!</div>
            <?php } else { ?>
            <p>&nbsp;</p>
            <?php } ?>
            <div>
                <label>Email</label>
                <input type="text" placeholder="Email" name="form[email]" required />
            </div>
            <div>
                <br />
                <input type="submit" class="brightButton allcaps center block" value="submit" />
            </div>
        </div>
    </form>
</div>
<?php } ?>