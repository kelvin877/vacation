<h1><?php
if($edit) echo 'EDIT ';
?>
GALLERY EDIT FOR <?php if(isset($_GET['edit'])) echo $_GET['edit']; else echo $_POST['form']['id']; ?></h1>
<p>&nbsp;</p>

<iframe id="galleryuploadid" src="<?=GALLERY_URL?>" width="100%" height="800" scrolling="yes" style="border:none; width:980px; height:700px; overflow-y:auto; background:transparent;"></iframe>