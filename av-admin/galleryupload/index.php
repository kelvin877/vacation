<?php header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");


?>
<!DOCTYPE HTML>
<!--
/*
 * jQuery File Upload Plugin Demo
 * https://github.com/blueimp/jQuery-File-Upload
 *
 * Copyright 2010, Sebastian Tschan
 * https://blueimp.net
 *
 * Licensed under the MIT license:
 * http://www.opensource.org/licenses/MIT
 */
-->
<html lang="en">
<head>
<!-- Force latest IE rendering engine or ChromeFrame if installed -->
<!--[if IE]>
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
<![endif]-->
<meta charset="utf-8">
<title>jQuery File Upload Demo</title>
<meta name="description" content="File Upload widget with multiple file selection, drag&amp;drop support, progress bars, validation and preview images, audio and video for jQuery. Supports cross-domain, chunked and resumable file uploads and client-side image resizing. Works with any server-side platform (PHP, Python, Ruby on Rails, Java, Node.js, Go etc.) that supports standard HTML form file uploads.">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<!-- Bootstrap styles -->
<!-- Generic page styles -->
<link rel="stylesheet" href="css/style.css">
<!-- blueimp Gallery styles -->
<link rel="stylesheet" href="//blueimp.github.io/Gallery/css/blueimp-gallery.min.css">
<!-- CSS to style the file input field as button and adjust the Bootstrap progress bars -->
<link rel="stylesheet" href="css/jquery.fileupload.css">
<link rel="stylesheet" href="css/jquery.fileupload-ui.css">
<!-- CSS adjustments for browsers with JavaScript disabled -->
<noscript><link rel="stylesheet" href="css/jquery.fileupload-noscript.css"></noscript>
<noscript><link rel="stylesheet" href="css/jquery.fileupload-ui-noscript.css"></noscript>
<script src="../js/jquery.min.js"></script>
<style>
	.selections > select {float: left;width:40%;}
	.selections > div { float: left; width:20%; text-align:center; }
</style>
</head>
<?php
session_start();
require ($_SERVER['DOCUMENT_ROOT'].'/av-admin/class/DB.php');
require ($_SERVER['DOCUMENT_ROOT'].'/av-admin/includes/config.php');


//$object = new TourSearch();
$CountryID	=	$_GET['country'];

//$locations		=	$object->getLocationInfo(array('sort'=>'city','countryID'=>$CountryID)); 
$images 		= 	$object->run("SELECT * from gallery_image WHERE CountryID='$CountryID' ORDER by ImageID");

//$alltoursshow 	= 	$object->getTour(array('category'=>NULL, 'maxlength'=>NULL, 'minDepart'=>NULL, 'maxDepart'=>NULL, 'activity'=>NULL, 'unique'=>'tour', 'countryID'=>$CountryID));

$imagesArray	=	array();
foreach ($images as $ivalue) {
	$imagesArray[$ivalue['link']]['caption']	=	$ivalue['caption'];
	$imagesArray[$ivalue['link']]['ImageID']	=	$ivalue['ImageID'];
	$imagesArray[$ivalue['link']]['LocationID']	=	$ivalue['LocationID'];
	$imagesArray[$ivalue['link']]['archive']	=	$ivalue['archive'];
	$imagesArray[$ivalue['link']]['copyright']	=	$ivalue['copyright'];
	$imagesArray[$ivalue['link']]['ImageOrder']	=	$ivalue['ImageOrder'];
}
?>
<body>
<div class="container">
    <br>
    <a href="javascript:location.reload(true)">Click here to Refresh this page in case it doesn't load properly / every new image upload</a><br />
    The checkbox determines if archived or not archived.<br /><br />
    Avoid uploading the same image. Also rename your images so that they dont include spaces, commas, semicolons and brackets (aka any special character that isnt a letter or underscore).
    <br /><br />
    <!-- The file upload form used as target for the file upload widget -->
    <form id="fileupload" action="server/php/?country=<?php echo $CountryID; ?>" method="POST" enctype="multipart/form-data">
    	<input type="hidden" value="<?php echo $CountryID; ?>" name="country">
        <!-- The fileupload-buttonbar contains buttons to add/delete files and start/cancel the upload -->
        <div class="row fileupload-buttonbar">
            <div class="col-lg-7">
                <!-- The fileinput-button span is used to style the file input field as button -->
                <span class="btn btn-success fileinput-button">
                    <i class="glyphicon glyphicon-plus"></i>
                    <span>Add files...</span>
                    <input type="file" name="files[]" multiple>
                </span>
                <button type="submit" class="btn btn-primary start">
                    <i class="glyphicon glyphicon-upload"></i>
                    <span>Start upload</span>
                </button>
                <button type="reset" class="btn btn-warning cancel">
                    <i class="glyphicon glyphicon-ban-circle"></i>
                    <span>Cancel upload</span>
                </button>
                <!-- <button type="button" class="btn btn-danger delete">
                    <i class="glyphicon glyphicon-trash"></i>
                    <span>Delete</span>
                </button>
               <input type="checkbox" class="toggle"> -->
                <!-- The global file processing state -->
                <span class="fileupload-process"></span>
            </div>
            <!-- The global progress state -->
            <div class="col-lg-5 fileupload-progress fade">
                <!-- The global progress bar -->
                <div class="progress progress-striped active" role="progressbar" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-bar progress-bar-success" style="width:0%;"></div>
                </div>
                <!-- The extended global progress state -->
                <div class="progress-extended">&nbsp;</div>
            </div>
        </div>
        <!-- The table listing the files available for upload/download -->
        <table role="presentation" class="table table-striped"><tbody class="files">
        <td></td>
        <td style="width: 250px;">Image Preview &nbsp; &nbsp; Archive Status</td>
        <td></td>
        <td>Order</td>
        <td></td>
        </tbody></table>
    </form>
</div>
<!-- The blueimp Gallery widget -->
<div id="blueimp-gallery" class="blueimp-gallery blueimp-gallery-controls" data-filter=":even">
    <div class="slides"></div>
    <h3 class="title"></h3>
    <a class="prev">‹</a>
    <a class="next">›</a>
    <a class="close">×</a>
    <a class="play-pause"></a>
    <ol class="indicator"></ol>
</div>

<!-- The template to display files available for upload -->
<script id="template-upload" type="text/x-tmpl">
{% for (var i=0, file; file=o.files[i]; i++) { %}
    <tr class="template-upload fade">
		<td>&nbsp;</td>
        <td>
            <span class="preview"></span>
        </td>
		<td>
            <!--Copyright Info<br /><input type="text" value="" style="width:90%; margin-top:5px;" />-->
        </td>
        <td>
            <p class="size">Processing...</p>
            <div class="progress progress-striped active" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"><div class="progress-bar progress-bar-success" style="width:0%;"></div></div>
        </td>
        <td>
            {% if (!i && !o.options.autoUpload) { %}
                <button class="btn btn-primary start" disabled>
                    <i class="glyphicon glyphicon-upload"></i>
                    <span>Start</span>
                </button>
            {% } %}
            {% if (!i) { %}
                <button class="btn btn-warning cancel">
                    <i class="glyphicon glyphicon-ban-circle"></i>
                    <span>Cancel</span>
                </button>
            {% } %}
        </td>
    </tr>
{% } %}
</script>
<!-- The template to display files available for download -->
<script id="template-download" type="text/x-tmpl">
{% var loadjImages = new Array(); for (var i=0, file; file=o.files[i]; i++) { /* loadjImages[i]=file.name; */ } /*o.files=loadjImages; */ %}
{% var xcounter = 0; var imageJson = <?php echo json_encode($imagesArray); ?>; for (var i=0, file; file=o.files[i]; i++) {  var selected='selected'; var checked='checked';  %}
    <tr class="template-download fade" id="ExpandID{%=xcounter%}">
		<td style="width:20px;">
			<a href="javascript:void(0)" style="margin-right:20px;" id="PlusID{%=xcounter%}" onclick="expandarea('PlusMinus{%=xcounter%}','Expanded{%=xcounter%}')"><span class="plusminusSign plusSign" id="PlusMinus{%=xcounter%}"></span></a>
        </td>
        <td>
            <span class="preview">
                {% if (file.thumbnailUrl) { %}
                    <a href="{%=file.largeUrl%}" title="{%=file.name%}" download="{%=file.name%}" data-gallery><img src="{%=file.thumbnailUrl%}" width="100"></a>
                {% } %}
            </span>
			<input type="checkbox" name="archive{%=xcounter%}" value="1" onclick="archivestatus('{%=imageJson[file.name]['ImageID']%}');" style="margin-left:30px;" {% if(imageJson[file.name]['archive']=='Y') { %} {%=checked%} {% } %}>
        </td>
		<td>
            <span class="preview">
			{%  showExceptions('exceptions'+xcounter,imageJson[file.name]['ImageID']); %}
                <select id="locationsajax{%=xcounter%}" name="LocationID{%=xcounter%}" >
                        <option>Select a Location Below</option>
                        <?php /*foreach($locations as $lvalue) { ?>
                            <option name="<?php echo $lvalue['LocationID'];?>" value="<?php echo $lvalue['LocationID'];?>" {% if(imageJson[file.name]['LocationID']==<?php echo $lvalue['LocationID'];?>) { %} {%=selected%} {% } %} ><?php echo $lvalue['LocationName1'];?></option>
                        <?php } */ ?>
                    </select>
					<br />
					<input type="text" value="{%=imageJson[file.name]['caption']%}" class="captionslot" id="caption{%=xcounter%}" />
            </span>
        </td>
        <td>
			<input type="text" value="{%=imageJson[file.name]['ImageOrder']%}" class="orderslot" id="order{%=xcounter%}" />
            <!--<span class="size">{%=o.formatFileSize(file.size)%}</span>-->
        </td>
        <td>
			<a class="btn btn-warning save" style="margin-right:10px;" onclick="saveimagesdetails('{%=xcounter%}','{%=file.name%}')" data-type="SAVE">
				<span>Save</span>
			</a>
            {% if (file.deleteUrl) { %}
                <button class="btn btn-danger delete" onclick="deleteimages('<?php echo $CountryID; ?>','{%=file.name%}')" data-type="{%=file.deleteType%}" data-url="{%=file.deleteUrl%}"{% if (file.deleteWithCredentials) { %} data-xhr-fields='{"withCredentials":true}'{% } %}>
                    <i class="glyphicon glyphicon-trash"></i>
                    <span>Delete</span>
                </button>
                <!--<input type="checkbox" name="delete" value="1" class="toggle">-->
            {% } else { %}
                <button class="btn btn-warning cancel">
                    <i class="glyphicon glyphicon-ban-circle"></i>
                    <span>Cancel</span>
                </button>
            {% } %}
        </td>
    </tr>
	<tr id="Expanded{%=xcounter%}" style="display:none;">
		<td></td>
		<td></td>
		<td><div style="display:inline-block;">Tours</div><div style="float:right;">Tour Exceptions</div><br />
			<div class="selections">	
						<select multiple="multiple" size="8" id="tourcodeajax{%=xcounter%}">
                    	<?php /*foreach($alltoursshow as $c) { ?>
							<option value="<?php echo $c['TourID']; ?>"><?php echo $c['TourID']; ?></option>
                        <? } */?>
                    	</select>
						<div>
							<input type='button' id='btnRight{%=xcounter%}' value='   &#8658;    ' onclick="buttonrightclick('btnRight{%=xcounter%}')" /><br />
							<input type='button' id='btnLeft{%=xcounter%}' value='DEL'  onclick="buttonleftclick('btnLeft{%=xcounter%}')" />
						</div>
						<select multiple="multiple" size="8" id="exceptions{%=xcounter%}">
						<?php 
							/*foreach ($gallery_exceptions as $k) {
						?>
							<!--<option value="<?php echo $k['TourID']; ?>"><?php echo $k['TourID']; ?></option> -->
						<?php }  */?>
						</select>
					</div>
		</td>
		<td></td>
		<td>Copyright Info<br /><input type="text" value="{%=imageJson[file.name]['copyright']%}" style="width:90%; margin-top:5px;" id="copyright{%=xcounter%}" /></td>
	</tr>
{% xcounter++; } %}

</script>
<script>
function showTours(e,t,s,r){$("#"+t).prop("selectedIndex",0);$("#"+t).next(".selectbox").children().text("Choose A City");var n;if(e==""){document.getElementById(t).innerHTML="";return}if(window.XMLHttpRequest){n=new XMLHttpRequest}else{n=new ActiveXObject("Microsoft.XMLHTTP")}n.onreadystatechange=function(){if(n.readyState==4&&n.status==200){document.getElementById(t).innerHTML=n.responseText}};n.open("GET","../js/getTourCodeImages.php?q="+e+"&p="+s+"&r="+r,true);n.send();}
function showExceptions(t,s){var n;if(t==""){document.getElementById(t).innerHTML="";return}if(window.XMLHttpRequest){n=new XMLHttpRequest}else{n=new ActiveXObject("Microsoft.XMLHTTP")}n.onreadystatechange=function(){if(n.readyState==4&&n.status==200){document.getElementById(t).innerHTML=n.responseText}};n.open("GET","../js/getTourImagesExceptions.php?p="+s,true);n.send();}
function archivestatus(e) {
	var xmlhttp;
	if (window.XMLHttpRequest) {
	  xmlhttp=new XMLHttpRequest();
	} else {
	  xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
	}
	xmlhttp.onreadystatechange=function() {
	  	if (xmlhttp.readyState==4 && xmlhttp.status==200) {
		document.getElementById("myDiv").innerHTML=xmlhttp.responseText;
		}
	}
	xmlhttp.open("GET","server/php/archive.php?q="+e,true);
	xmlhttp.send();
}
function saveimagesdetails(e,s) {
	var selectoptions = [];
	$('#exceptions'+e+ ' option').each(function() {
		selectoptions.push(this.value);
	});
	var LocationID	=	$('#locationsajax'+e).val();
	var caption		=	$('#caption'+e).val();
	var copyright	=	$('#copyright'+e).val();
	var order		=	$('#order'+e).val();
	var xmlhttp;
	if (window.XMLHttpRequest) {
		xmlhttp=new XMLHttpRequest();
	} else {
		xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
	}
		xmlhttp.onreadystatechange=function() {
	  		if (xmlhttp.readyState==4 && xmlhttp.status==200) {
				document.getElementById("myDiv").innerHTML=xmlhttp.responseText;
			}
		}
	xmlhttp.open("POST","server/php/savedetail.php",true);
	xmlhttp.setRequestHeader("Content-type","application/x-www-form-urlencoded");
	xmlhttp.send("q="+LocationID+"&p="+caption+"&s="+s+"&r="+selectoptions+"&c="+copyright+"&o="+order);
	alert('Saved');
}
function expandarea(x,t) {
	if($('#'+x).hasClass("plusSign")) {
		$('#'+x).removeClass("plusSign");
		$('#'+x).addClass("minusSign");
		$('#'+t).css({'display':''});
	} else {
		$('#'+x).removeClass("minusSign");
		$('#'+x).addClass("plusSign");
		$('#'+t).css({'display':'none'});
	}
	
}
function deleteimages(e,t) {
	document.location.href = "server/php/delete.php?q=" + e + "&p=" + t;
}
function buttonrightclick(e) {
	if (!$('#'+e).parent().prev('select').find('option:selected').is(':disabled')) { 
		$('#'+e).parent().prev('select').find('option:selected').clone().appendTo($('#'+e).parent().next('select'));
	}
	$('#'+e).parent().prev('select').find('option:selected').attr('disabled','disabled');
};
function buttonleftclick(e) {
	var myArray = [];
	$.each($('#'+e).parent().next('select').find("option:selected"), function(index, value) {
	  myArray.push($(this).text());
	});
	for(var x=0; x<myArray.length; x++) {
		$('#'+e).parent().prev('select').find("option[value=" + myArray[x] + "]").removeAttr("disabled");
	}
	$('#'+e).parent().next('select').find("option:selected").remove();
};
</script>
<!-- The jQuery UI widget factory, can be omitted if jQuery UI is already included -->
<script src="js/vendor/jquery.ui.widget.js"></script>
<!-- The Templates plugin is included to render the upload/download listings -->
<script src="js/tmpl.min.js"></script>
<!-- The Load Image plugin is included for the preview images and image resizing functionality -->
<script src="js/load-image.min.js"></script>
<!-- The Canvas to Blob plugin is included for image resizing functionality -->
<script src="js/canvas-to-blob.min.js"></script>
<!-- Bootstrap JS is not required, but included for the responsive demo navigation -->
<script src="js/bootstrap.min.js"></script>
<!-- blueimp Gallery script -->
<script src="js/blueimp-gallery.min.js"></script>
<!-- The Iframe Transport is required for browsers without support for XHR file uploads -->
<script src="js/jquery.iframe-transport.js"></script>
<!-- The basic File Upload plugin -->
<script src="js/jquery.fileupload.js"></script>
<!-- The File Upload processing plugin -->
<script src="js/jquery.fileupload-process.js"></script>
<!-- The File Upload image preview & resize plugin -->
<script src="js/jquery.fileupload-image.js"></script>
<!-- The File Upload audio preview plugin -->
<script src="js/jquery.fileupload-audio.js"></script>
<!-- The File Upload video preview plugin -->
<script src="js/jquery.fileupload-video.js"></script>
<!-- The File Upload validation plugin -->
<script src="js/jquery.fileupload-validate.js"></script>
<!-- The File Upload user interface plugin -->
<script src="js/jquery.fileupload-ui.js"></script>
<!-- The main application script -->
<script src="js/main.php?country=<?php echo $_GET['country']; ?>"></script>
<!-- The XDomainRequest Transport is included for cross-domain file deletion for IE 8 and IE 9 -->
<!--[if (gte IE 8)&(lt IE 10)]>
<script src="js/cors/jquery.xdr-transport.js"></script>
<![endif]-->
</body>
</html>
