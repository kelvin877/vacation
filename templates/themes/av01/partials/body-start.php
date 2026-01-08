<script>
var is_testmode = <?php echo getConfigItem('is_testmode');?>;
if(is_testmode == 0) {
   istest = false;
}
else{
   istest = true;
}
</script>
<?php
   if(getConfigItem('is_testmode') == 0) {
    loadThemePartial('pixels');
   }

   
	$pageslug = explode('?', $_SERVER['REQUEST_URI'])[0];

   if (strpos($pageslug, '/trip/') !== false) {
      $classname = "lp-descriptionPage";
   }

?>
</head>
<body class="<?php echo $classname; ?>">
<?php
if(getConfigItem('is_testmode') == 0) {
?>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-NQQ9729"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<noscript><img height="1" width="1" src="https://www.facebook.com/tr?id=500552291518080&ev=PageView&noscript=1"/></noscript>
<?php
}
?>