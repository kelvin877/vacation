//jQuery.noConflict();

// fade in transition
// window.addEventListener('load', function() {
//   const fadeInSections = document.querySelectorAll('.fade-in');
//   fadeInSections.forEach(section => {
//     section.classList.add('visible');
//   });
// });



// Map Script
function openMapModal(mapType) {
    var mapModal = new bootstrap.Modal(document.getElementById('mapModal'));
    var mapImage = document.getElementById('modalMapImage');
    var mapModalLabel = document.getElementById('mapModalLabel');
 
 
    mapModalLabel.innerText = 'Map of ' + mapType;
    mapImage.src = 'img/map_' + mapType.toLowerCase().replace(/\s+/g, '_') + '.png';
    mapModal.show();
 }
 
 function openMapModal(mapType) {
    var mapModal = new bootstrap.Modal(document.getElementById('mapModal'));
    var mapImage = document.getElementById('modalMapImage');
    var mapModalLabel = document.getElementById('mapModalLabel');
 
 
    mapModalLabel.innerText = 'Map of ' + mapType;
 
    var imagePath = 'img/map_' + mapType.toLowerCase().replace(/\s+/g, '_') + '.png';
 
    var img = new Image();
    img.src = imagePath;
    img.onload = function () {
 
       mapImage.src = imagePath;
    };
    img.onerror = function () {
       mapImage.src = 'img/map.png';
    };
 
    mapModal.show();
 }
 
 
 
 function checkMaxValue(input) {
    if (input.value > 10) {
       input.value = 10;
    }
 }
 
 window.addEventListener("scroll", function () {
    const banner = document.querySelector(".zr-banner-content");
    const topbar = document.querySelector(".zr-topbar");
    const navbar = document.querySelector(".zr-nav-top");
 
    if (window.scrollY > 0) {
       banner.classList.add("zr-fixed-banner");
       topbar.classList.add("zr-fixed-topbar");
       navbar.classList.add("zr-fixed-navbar");
    } else {
       banner.classList.remove("zr-fixed-banner");
       topbar.classList.remove("zr-fixed-topbar");
       navbar.classList.remove("zr-fixed-navbar");
    }
 });
 
 

 // Function to equalize heights of specified sections inside a container
 function setEqualHeights(container, selectors) {
    var maxHeights = {};
 
    // Reset heights for all selectors
    selectors.forEach(selector => {
       $(`${container} ${selector}`).css("height", "auto");
       maxHeights[selector] = 0; // Initialize max height for each selector
    });
 
    // Calculate the maximum heights for each selector
    $(`${container} .zr-place-detail`).each(function () {
       selectors.forEach(selector => {
          var elementHeight = $(this).find(selector).outerHeight();
          if (elementHeight > maxHeights[selector]) {
             maxHeights[selector] = elementHeight;
          }
       });
    });
 
    // Apply the maximum heights to all elements
    selectors.forEach(selector => {
       $(`${container} ${selector}`).height(maxHeights[selector]);
    });
 }
 
 // Wrapper functions for specific sections
 function setTrendingHeights() {
    setEqualHeights(".zr-trending .item", ["h3", ".zr-place-weather-cols",  ".zr-place-weather", ".zr-place-visit"]);
 }
 
 function setFeaturedHeights() {
    setEqualHeights(".zr-featured .item", ["h3", ".zr-place-weather-cols",  ".zr-place-weather", ".zr-place-visit"]);
 }
 
 function setDestinationHeights() {
     setEqualHeights(".zr-chooseDest .item", ["h3", ".zr-description"]);
  }
 
 // Call the functions on window resize and after carousel initializes
 $(document).ready(function () {

    $(".zr-trip-icons").on("click", function () {
            var tripview = $(this).attr("data-trip");
            $(".zr-trip-icons").removeClass('active');
            $(this).addClass('active');
            $(".zr-trip-view").removeClass('active');
            $("#zr-trip-"+tripview+"-view").addClass('active');     
                 
    });

    $("#SearchButton").on("click", function () {
        if (istest === true) {
            fbq('track', 'Search');
        }
    
        // Check if the form is valid
        const form = document.getElementById("zr-search-form");
        if (form.checkValidity()) {
            // Submit the form if validation passes
            form.submit();
        } else {
            // If validation fails, show validation messages
            form.reportValidity();
        }
    });
    
     $("#topCallBtn").on("click", function () {
        if(istest == false){
            fbq('track', 'Contact'); // Track the "Contact" event
        }

    });
    $("#zr-find-trip").on("click", function () {
        if(istest == false){
            fbq('track', 'Search'); // Track the "Contact" event
        }

    });
    
    
    
     $(".zr-place-call").on("click", function () {
        if(istest == false){
         fbq('track', 'Contact');
        }
     });
     $(".zr-callnow").on("click", function () {
        if(istest == false){
         fbq('track', 'Contact');
        }
     });
     $(".zr-callnow").on("click", function () {
        if(istest == false){
         fbq('track', 'Contact');
        }
     });   
    setTrendingHeights();
    setFeaturedHeights();
    setDestinationHeights();
 
    $(window).resize(function () {
       setTrendingHeights();
       setFeaturedHeights();
       setDestinationHeights();
    });
 
    // Optional: Reapply heights on Owl Carousel content change
    $(".zr-trending .owl-carousel").on('changed.owl.carousel', function () {
       setTrendingHeights();
    });
 
    $(".zr-featured .owl-carousel").on('changed.owl.carousel', function () {
       setFeaturedHeights();
    });
    $(".zr-featured .nav-link").on("click", function () {
       setFeaturedHeights();
    });
 });
 
 
 
 
 // Function to initialize uniform height adjustments
 function initializeUniformHeight() {
      const groups = [
         '.zr-feedback-height',
        '.zr-specialist-height',
        '.zr-specialist-para',
        '.zr-specialist-heading',
         '.zr-travel-height',
        '.receive-outer-block',
         
     ];
 
     groups.forEach(selector => {
         setUniformHeight(selector);
     });
 }
  window.addEventListener('load', initializeUniformHeight);
 window.addEventListener('resize', initializeUniformHeight);
 
 
 
 
 //  Fade down animation
 function initializeAOS(duration = 1000, once = true) {
     AOS.init({
         duration: duration,
         once: once
     });
 }
 initializeAOS(1000, true);
 
 
 
 $(document).ready(function () {
    // Listen for the 'shown.bs.modal' event to trigger when the modal is fully shown
    $('#badgemodalClassic, #badgemodalDistinction, #badgemodalIndependent').on('shown.bs.modal', function (e) {
       // Get the clicked image's data-bs-image-url attribute
       var imageUrl = $(e.relatedTarget).data('bs-image-url');
 
       // Set the background image of the modal header
       $(this).find('.modal-header').css('background-image', 'url(' + imageUrl + ')');
    });
 });
 
 
 
 // Function to set all items in a group to the height of the tallest one
 function setUniformHeight(selector) {
     const items = document.querySelectorAll(selector);
     
     let maxHeight = 0;
     items.forEach(item => {
         item.style.height = 'auto';  
         const itemHeight = item.offsetHeight;
         if (itemHeight > maxHeight) {
             maxHeight = itemHeight;
         }
     });
     
     items.forEach(item => {
         item.style.height = maxHeight + 'px';  
     });
 }
  
 
 document
   .querySelectorAll(".dropdown-submenu")
   .forEach(function (submenu) {
     submenu.addEventListener("click", function (e) {
       // If the target is the <a> tag and not the <li>, let it navigate
       if (e.target.tagName === "A") {
         return;
       }
 
       // Prevent default behavior and stop propagation for <li> click
       e.preventDefault();
       e.stopPropagation();
 
       // Toggle the visibility of the submenu
       const submenuDropdown = this.querySelector(".dropdown-menu");
       if (submenuDropdown) {
         submenuDropdown.classList.toggle("show");
       }
     });
   });
 
   document.querySelectorAll('.dropdown-menu a').forEach(item => {
     item.addEventListener('click', function(event) {
         event.stopPropagation(); // Prevent the menu from closing
     });
 });
   // Multi Month Picker
 
   (function ($) {
     'use strict';
 
     $.MultiMonthPicker = {
         VERSION: '1.0',
         months: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
     };
 
     $.widget("oaksio.multiMonthPicker", {
         options: {
             monthFormat: 'yyyy-mm',
             value: [],
             multiselect: true, // Allow multiple months to be selected
         },
 
         _value: function () {
             if (Array.isArray(this.options.value))
                 this.options.value = new Set(this.options.value);
             else
                 throw new Error('Invalid "value" option. It must be an array.');
         },
 
         _create: function () {
             this._value();
             this._currentYear = new Date().getFullYear();
             this._currentMonth = new Date().getMonth(); // Current month index (0-11)
             this._createElements();
             this._bindEvents();
             this._refresh();
         },
 
         _createElements: function () {
             $(this.element).attr("autocomplete", "off");
 
             this.wrapper = $("<div>", {
                 class: "multi-month-picker"
             });
             this._createTable();
             this.wrapper.appendTo('body');
         },
 
         _createTable: function () {
             const $table = $("<table>");
             const $prev = this._createHeaderButton("Prev", "prev-button");
             const $next = this._createHeaderButton("Next", "next-button");
             const $year = this._createHeaderButton(this._currentYear, "year");
             const $thead = $("<thead>").append($("<tr>").append($prev, $year, $next));
             const $tbody = $("<tbody>");
 
             for (let i = 0; i < 4; i++) {
                 const $tr = $("<tr>");
                 for (let j = 0; j < 3; j++) {
                     const monthIndex = 3 * i + j;
                     const $td = $("<td>").html(this._createMonthButton(monthIndex));
                     $tr.append($td);
                 }
                 $tbody.append($tr);
             }
 
             $table.append($thead, $tbody);
             this.wrapper.append($table);
             this.wrapper.append(this._createFooterButton());
         },
 
         _createHeaderButton: function (text, className) {
             return $("<th>").html($("<a>", { text, class: className }));
         },
 
         _createMonthButton: function (monthIndex) {
             const isCurrentYear = this._currentYear === new Date().getFullYear();
             const isBeforeCurrentMonth = isCurrentYear && monthIndex < this._currentMonth;
 
             const monthButton = $("<a>", {
                 text: $.MultiMonthPicker.months[monthIndex],
                 class: "month-button",
                 data: { monthIndex, value: this._format(this._currentYear, monthIndex) }
             });
 
             // Disable months from past years or months before current month in the current year
             if (this._currentYear < new Date().getFullYear() || isBeforeCurrentMonth) {
                 monthButton.addClass('disabled');
                 monthButton.attr('disabled', 'disabled');
             }
 
             return monthButton;
         },
 
         _createFooterButton: function () {
             const $clear = $("<button>", {
                 text: "Clear",
                 class: "clear-button"
             });
             const $done = $("<button>", {
                 text: "Done",
                 class: "done-button"
             });
             return $("<div>", {
                 class: "footer"
             }).append($clear, $done);
         },
 
         _bindEvents: function () {
             const that = this;
 
             this.wrapper.on('click', '.prev-button', function (e) {
                 e.stopPropagation();
                 if (that._currentYear > new Date().getFullYear()) {
                     that._currentYear--;
                     that._refresh();
                 }
             });
 
             this.wrapper.on('click', '.next-button', function (e) {
                 e.stopPropagation();
                 that._currentYear++;
                 that._refresh();
             });
 
             this.wrapper.on('click', '.month-button:not(.disabled)', function (e) {
                 e.stopPropagation();
                 const data = $(this).data('value');
 
                 if (that.options.multiselect) {
                     // Multi-select logic
                     if (that.options.value.has(data)) {
                         that.options.value.delete(data);
                     } else {
                         that.options.value.add(data);
                     }
                 } else {
                     // Single-select logic
                     that.options.value.clear();
                     that.options.value.add(data);
                 }
 
                 // Check if there are selected values in the Set
                 // if (that.options.value.size > 0) {
                 //     // Remove the 'is-invalid' class if the value is not empty
                 //     $(that.element).removeClass("is-invalid");
                 //     // Remove the error message if it exists
                 //     const errorMessage = $(that.element).parent().find(".error-message");
                 //     if (errorMessage.length) {
                 //         errorMessage.remove();
                 //     }
                 // }
 
                 that._refresh();
 
             });
 
             this.wrapper.on('click', '.clear-button', function (e) {
                 e.stopPropagation();
                 that.reset();
             });
 
             this.wrapper.on('click', '.done-button', function (e) {
                 e.stopPropagation();
                 that._close();
             });
 
             this.element.on('click', function (e) {
                 e.stopPropagation();
                 that._open();
             });
 
             $(document).on('click', function (event) {
                 const widget = $(that.wrapper);
                 if (!widget.is(event.target) && widget.has(event.target).length === 0) {
                     that._close();
                 }
             });
         },
 
         _open: function () {
             const top = this.element.offset().top + this.element.height() + 7;
             const left = this.element.offset().left;
 
             $(this.wrapper).css({
                 left: `${left}px`,
                 top: `${top}px`
             });
             this.wrapper.addClass('show');
         },
 
         _close: function () {
             this.wrapper.removeClass('show');
         },
 
         _format: function (year, month) {
             const tokens = {
                 'yyyy': year.toString(),
                 'yy': year.toString().slice(-2),
                 'mmm': $.MultiMonthPicker.months[month],
                 'mm': `${month + 1}`.padStart(2, '0'),
                 'm': `${month + 1}`
             };
 
             return this.options.monthFormat.replace(/yyyy|yy|mmm|mm|m/g, function (match) {
                 return tokens[match];
             });
         },
 
         _refresh: function () {
             const that = this;
             this.wrapper.find('.year').html(this._currentYear);
 
             this.wrapper.find('.month-button').each(function () {
                 const monthIndex = $(this).data('monthIndex');
                 const data = {
                     monthIndex: monthIndex,
                     value: that._format(that._currentYear, monthIndex)
                 };
                 $(this).data(data).removeClass('active');
 
                 const isCurrentYear = that._currentYear === new Date().getFullYear();
                 const isBeforeCurrentMonth = isCurrentYear && monthIndex < that._currentMonth;
 
                 if (that._currentYear < new Date().getFullYear() || isBeforeCurrentMonth) {
                     $(this).addClass('disabled');
                     $(this).attr('disabled', 'disabled');
                 } else {
                     $(this).removeClass('disabled');
                     $(this).removeAttr('disabled');
                 }
 
                 if (that.options.value.has(data.value)) {
                     $(this).addClass('active');
                 }
             });
 
             this.element.val(Array.from(this.options.value).join(', '));
             
         },
 
         reset: function () {
             this.options.value.clear();
             this._currentYear = new Date().getFullYear();
             this._currentMonth = new Date().getMonth();
             this._refresh();
         },
 
         destroy: function () {
             this.element.removeAttr("autocomplete");
             this.wrapper.remove();
         },
 
         value: function () {
             return Array.from(this.options.value);
         }
     });
 })(jQuery);
 
 $(document).ready(function () {
     $('#vacationdates').multiMonthPicker({
         monthFormat: 'mmm yyyy',
         multiselect: false // Enable single-select mode
     });
 });
 
 
 
 // Top Search Bar
 const searchBox = document.querySelector('.zr-search-box');
 const searchIcon = document.querySelector('.zr-search-icon');
 const searchIconMob = document.querySelector('.zr-search-icon-mob');
 const searchButton = document.getElementById('SearchButton');
 const searchInput = document.querySelector('#searchInput');
 
 if (searchIconMob) {
     searchIconMob.addEventListener('click', (e) => {
         e.stopPropagation();  
         searchBox.classList.toggle('open');
         searchInput.focus();
         document.querySelector('.nav-bar__search-history-wrapper').addClass('active');  
     });
 }
 
 if (searchBox) {
     document.addEventListener('click', (e) => {
         if (!searchBox.contains(e.target) && !e.target.classList.contains('zr-search-icon-mob')) {
             searchBox.classList.remove('open');
             document.querySelector('.nav-bar__search-history-wrapper').classList.remove('active');  
         }
     });
 }
 
 if (searchInput && searchButton) {
     searchInput.addEventListener('keydown', (e) => {
         if (e.key === 'Enter') {
             searchButton.click();
         }
     });
 }
 
 document.addEventListener('DOMContentLoaded', () => {
     if (window.innerWidth > 574) {
         const searchInputDesktop = document.querySelector('.zr-search-icon');
 
         if (searchInputDesktop) {
             searchInputDesktop.addEventListener('focus', () => {
                 const searchDiv = searchInputDesktop.closest('.zr-search-input');
                 if (searchDiv) {
                     searchDiv.style.width = '240px';
                 }
             });
 
             searchInputDesktop.addEventListener('blur', () => {
                 const searchDiv = searchInputDesktop.closest('.zr-search-input');
                 if (searchDiv && !searchInputDesktop.value.trim()) {
                     searchDiv.style.removeProperty('width');
                 }
             });
         }
     }
 });
 

 $('.nav-search .form-control').on('focus', function(){
    console.log('test');
    $('.nav-bar__search-history-wrapper').addClass('active');

    $(document).on('click', function(e){ //close the search history tab
        let currentItem = $(e.target);
        console.log(currentItem);
        if(currentItem.parents('.nav-search').length == 1){
        }else  $('.nav-bar__search-history-wrapper').removeClass('active');
    });
});



$('.nav-bar__search-li li').on('click', 'span', function(e){ //Search History - Remove Clicked
	e.stopImmediatePropagation();
	e.preventDefault();

	let currentItem = $(e.target).parent().data('item');

	if($(e.target).parents('.nav-bar__search-li--tour').length > 0){
		//send item to remove from cookie
		if(currentItem){
			$.ajax({
				type: 'POST',
				url: location.origin, //send data to home page in order to remove data
				data: {
					'searchedTour': currentItem
				},
				success: function(result){ 
					console.log(result);
				},
				error: function(e){
					console.log(e);
				}
			});
		}
	}else{
		//send item to remove from cookie
		if(currentItem){
			$.ajax({
				type: 'POST',
				url: location.origin, //send data to home page in order to remove data
				data: {
					'searchHistory': currentItem
				},
				success: function(result){ 
					console.log(result);
				},
				error: function(e){
					console.log(e);
				}
			});
		}
	}
	$(e.target).parent().remove(); //remove current tag

	//check if no item left
	if($('.nav-bar__search-li').find('li').length == 0){ //show no search data
		$('.nav-bar__search-li').append('<li class="no-data">No Search data</li>');
	}
});