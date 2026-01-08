<?php 
require_once(INC_PATH . 'alpha.php');


?>
</head>
<body id="<?php echo $bodyName; ?>">
<div id="wrapper">
<?php 
require_once(INC_PATH . 'header.php');

echo '<div class="bodyWrapper">';
$pageContent = array_filter($pageContent);
if(isset($pageContent) && is_array($pageContent)):
	$counter = NULL;
	foreach($pageContent as $fileName):	
		require_once(CONTENT_PATH . $fileName);
	endforeach;
endif;
echo '</div>';
require_once(INC_PATH . 'footer.php');
?>
</div><!--End of wrapper-->
<?php 
require_once(INC_PATH . 'omega.php'); 
?>