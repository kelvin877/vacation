
$(document).ready(function(){
	$( '.date-pick' ).datepicker({
		dateFormat: 'd M yy',
		changeMonth: true,
     	changeYear: true,
		yearRange: '1973:+5',
	});
	
	var tabs = $('#tabs-titles li'); //grab tabs
	var contents = $('#tabs-contents li'); //grab contents
	
	tabs.bind('click',function(){
	  contents.hide(); //hide all contents
	  tabs.removeClass('current'); //remove 'current' classes
	  $(contents[$(this).index()]).show(); //show tab content that matches tab title index
	  $(this).addClass('current'); //add current class on clicked tab title
	});
	
	var ctabs = $('#ctabs-titles li'); //grab tabs
	var ccontents = $('#ctabs-contents li'); //grab contents
	
	ctabs.bind('click',function(){
	  ccontents.hide(); //hide all contents
	  ctabs.removeClass('current'); //remove 'current' classes
	  $(ccontents[$(this).index()]).show(); //show tab content that matches tab title index
	  $(this).addClass('current'); //add current class on clicked tab title
	});
	
	
	
	$(".numbersOnly").keyup(function(){ 
		  var isValid = $(this).val().match(/^(?=.*[0-9])[- +()0-9]+$/);
		  if(!isValid){
			//alert('Only Numbers and Hyphens allowed in text box');
			var value = $(this).val();
		   $(this).val(value.substr(0, value.length - 1));
			
			return false;
		 }
	});
	$(".priceOnly").keyup(function(){ 
		  var isValid = $(this).val().match(/^[0-9]*\.?[0-9]*$/);
		  if(!isValid){
			//alert('Only prices allowed in text box');
			var value = $(this).val();
		   $(this).val(value.substr(0, value.length - 1));
			
			return false;
		 }
	});
	
	
	var reader = new FileReader();
	reader.onload = function (e) {
		$('#tourImage').attr('src', e.target.result);
	}
	var reader2 = new FileReader();
	reader2.onload = function (e) {
		$('#tourMap').removeClass('hidden');
		$('#tourMap').attr('src', e.target.result);
	}
	var reader3 = new FileReader();
	reader3.onload = function (e) {
		$('#mainImage').attr('src', e.target.result);
	}
	var reader4 = new FileReader();
	reader4.onload = function (e) {
		$('#thumbnail').removeClass('hidden');
		$('#thumbnail').attr('src', e.target.result);
	}
	
	var reader5 = new FileReader();
	reader5.onload = function (e) {
		$('#thumbnailtwo').attr('src', e.target.result);
	}
	
   
   function readURL(input) {
        if (input.files && input.files[0]) {
            reader.readAsDataURL(input.files[0]);
        }
    }
	function readURL2(input) {
        if (input.files && input.files[0]) {
            reader2.readAsDataURL(input.files[0]);
        }
    }
	function readURL3(input) {
        if (input.files && input.files[0]) {
            reader3.readAsDataURL(input.files[0]);
        }
    }
	function readURL4(input) {
        if (input.files && input.files[0]) {
            reader4.readAsDataURL(input.files[0]);
        }
    }
	function readURL5(input) {
        if (input.files && input.files[0]) {
            reader5.readAsDataURL(input.files[0]);
        }
    }
    
    $("#imgInp").change(function(){
        readURL(this);
    });
	$("#imgInpMap").change(function(){
        readURL2(this);
    });
	$("#imgInpmain").change(function(){
        readURL3(this);
    });
	$("#imgInpThumbnail").change(function(){
        readURL4(this);
    });
	$("#imgInpThumbnailtwo").change(function(){
        readURL5(this);
    });
	tinymce.init({
		selector:'.descriptionMCE',
		height: 250,
		width: '60%',
		menubar: false,
        toolbar: 'formatselect | bold italic underline strikethrough | bullist numlist | link',
		plugins: 'image link autolink lists wordcount table insertdatetime textcolor code searchreplace'
		// extended_valid_elements: 'h3[class="txtNavyBlue"]'
	});
	// Language Change
	$('#language').on("change", function(){
		var language	=	$(this).find(":selected").val();
		location.href	=	URL_add_parameter(location.href, 'language', language);
	});
	$('input[name="form[base][TourName]"]').on('keyup', function(){
		$('input[name="form[base][TourFriendlyUrl]"]').val($(this).val().replaceAll("-", "").replaceAll(" ", "-").replaceAll("(", "").replaceAll(")", "").toLowerCase());
	});
});

function menu() {
  var x = document.getElementById("myTopnav");
  if (x.className === "topnav") {
    x.className += " responsive";
  } else {
    x.className = "topnav";
  }
}
function removeline(j,i) { $("#"+j+i).remove();	}

// POPULAR TRIP PAGE
$('input[name="form[select]"]').on('click', function(){
	$('#alltours option:selected').each(function(){ // multiple options moving from all tours to popular tour
		$('#populartours').append('<option value="'+ $(this).val() +'">'+$(this).text()+'</option>');
		$(this).remove();
	});
});
$(document).on('click', '#populartours option', function(event){
	if(event.offsetX >= ($(this).width() - 15)){
		$('#alltours').append('<option value="'+ $(this).val() +'">'+$(this).text()+'</option>');
		$(this).remove();
	}
});

//change order of popular tours
$('#popular-tour-form .up').on('click', function(){
	var selectedOption = $('#populartours option:selected');
	selectedOption.prev().before(selectedOption);
});
$('#popular-tour-form .down').on('click', function(){
	var selectedOption = $('#populartours option:selected');
	selectedOption.next().after(selectedOption);
});

function selectAllPopularTours(){ //select all popular tours
	var popularTours = document.getElementById('populartours');
	popularTours.multiple = true;
	for(var i = 0; i < popularTours.options.length; i++){ 
		popularTours.options[i].selected = true; 
	}

	if(popularTours.options.length == 0){ //if no data exists
		$('#popular-tour-form').prepend('<input type="hidden" name="form[populartours]" value=""/>');
	}
}
// Eof Popular trip page
/* FEATURED TOURS PAGE */
// Add tour to Featured Tours
$('input[name="form[select]"').on('click', function() {
	$('#allTours option:selected').each(function() {
		$('#featuredTours').append('<option value="' + $(this).val() + '">' + $(this).text() + '</option>');
		$(this).remove();
	});
});
// Remove tour from Featured Tours
$(document).on('click', '#featuredTours option', function(event) {
	if (event.offsetX >= ($(this).width() - 15)) {
		$('#allTours').append('<option value="' + $(this).val() + '">' + $(this).text() + '</option>');
		$(this).remove();
	}
});
// Change order of Featured Tours
$('#featured-tours-form .up').on('click', function() {
	var selectedOption = $('#featuredTours option:selected');
	selectedOption.prev().before(selectedOption);
});
$('#featured-tours-form .down').on('click', function() {
	var selectedOption = $('#featuredTours option:selected');
	selectedOption.next().after(selectedOption);
});

// Select all Featured Tours
function selectAllFeaturedTours() {
	var featuredTours = document.getElementById('featuredTours');
	featuredTours.multiple = true;
	for (var i = 0; i < featuredTours.options.length; i++) {
		featuredTours.options[i].selected = true;
	}
	// If no data exists
	if (featuredTours.options.length == 0) {
		$('#featured-tours-form').prepend('<input type="hidden" name="form[featuredTours]" value="">');
	}
}

function selectAllSearchPopularTours() {
	var searchPopularTours = document.getElementById('searchPopularTours');
	searchPopularTours.multiple = true;
	for (var i = 0; i < searchPopularTours.options.length; i++) {
		searchPopularTours.options[i].selected = true;
	}
	// If no data exists
	if (searchPopularTours.options.length == 0) {
		$('#search-popular-tours-form').prepend('<input type="hidden" name="form[searchPopularTours]" value="">');
	}
}

$('input[name="form[selectSearchPopularTour]"]').on('click', function() {
	$('#allTours option:selected').each(function() {
		$('#searchPopularTours').append('<option value="' + $(this).val() + '">' + $(this).text() + '</option>');
		$(this).remove();
	});
});
// Remove tour from Featured Tours
$(document).on('click', '#searchPopularTours option', function(event) {
	if (event.offsetX >= ($(this).width() - 15)) {
		$('#allTours').append('<option value="' + $(this).val() + '">' + $(this).text() + '</option>');
		$(this).remove();
	}
});
// Change order of Featured Tours
$('#search-popular-tours-form .up').on('click', function() {
	var selectedOption = $('#searchPopularTours option:selected');
	selectedOption.prev().before(selectedOption);
});
$('#search-popular-tours-form .down').on('click', function() {
	var selectedOption = $('#searchPopularTours option:selected');
	selectedOption.next().after(selectedOption);
});
/* EOF FEATURED TOURS PAGE */

// Function to add get parameters to the URL
function URL_add_parameter(url, param, value) {
	var hash		=	{};
	var parser		=	document.createElement('a');

	parser.href		=	url;

	var parameters	=	parser.search.split(/\?|&/);

	for (var i = 0; i < parameters.length; i++) {
		if (!parameters[i])
			continue;
		
		var ary			=	parameters[i].split('=');
		if (ary[0] == 'success')
			continue;
		hash[ary[0]]	=	ary[1];
	}

	hash[param]		=	value;
	var list		=	[];
	Object.keys(hash).forEach(function (key) {
		list.push(key + '=' + hash[key]);
	});

	parser.search	=	'?' + list.join('&');
	return parser.href;
}

// Function to confirm user whether they would like to change a tour's Tour ID
function confirmTourIDChange() {
	var oldTourID	=	$('input[name="form[id]"]').val();
	var newTourID	=	$('input[name="form[base][TourID]"]').val();
	if (oldTourID != newTourID) {
		return confirm('Are you sure you would like to change the Tour ID?');
	}
	else {
		return true;
	}
}
