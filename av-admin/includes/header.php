<header class="block backgroundNavyBlue">
	<div class="contentWrapper">
        <a href='<?php echo WEBSITE_URL; ?>' class="logo block"></a>
        <div class="admincenterloginout ossbold">
			<?php if(!isset($_SESSION['LoggedStatus']['Stat']) || !$_SESSION['LoggedStatus']['Stat'] ) {?>
            <a href="<?php echo WEBSITE_URL; ?>login" title="Log in">Log in</a>
            <?php } else { ?>
            <div class="menuWrapper"><?php include(INC_PATH.'menu.php');?></div>
            <a href="<?php echo WEBSITE_URL; ?>logout" title="Log out">Log out</a>
            <?php } ?>
        </div>
    </div>
</header>