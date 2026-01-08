<?php 
require_once(INC_PATH . 'alpha.php');


?>
</head>
<body id="<?php echo $bodyName; ?>">
<div id="wrapper">
<?php 
require_once(INC_PATH . 'newheader.php');

// if(isset($_GET['menutest'])){
//   require_once(INC_PATH . 'newheader.php');
// }else{
//   require_once(INC_PATH . 'header.php');
// }

$pageContent = array_filter($pageContent);
if(isset($pageContent) && is_array($pageContent)):
	$counter = NULL;
	foreach($pageContent as $fileName):	
		require_once(CONTENT_PATH . $fileName);
	endforeach;
endif;
require_once(INC_PATH . 'footer.php');
?>
</div><!--End of wrapper-->
<?php 
require_once(INC_PATH . 'omega.php'); 
?>