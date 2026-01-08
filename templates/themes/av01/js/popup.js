document.addEventListener("DOMContentLoaded", function () {
    let currentStep = 1;
    const form = document.getElementById("threeStepForm");
    const validationMessages = {
        vacation_dates: "Please enter vacation dates.",
        name: "Please enter your name.",
        is_travel_agent: "Please indicate if you are a travel agent.",
        num_travelers: "Please enter the number of travelers.",
        comment: "Please enter additional information.",
        email: "Please enter a valid email address.",
        phone: "Please enter your phone number.",
        newsletter_signup: "Please indicate if you want to subscribe to the newsletter."
    };

    function serializeFormData(form) {
        const data = {};
        new FormData(form).forEach((value, key) => {
            data[key] = data[key] ? [].concat(data[key], value) : value;
        });
        return data;
    }

    function validateStep(step) {
        const customtype = document.getElementById("customtype").value;
        let stepFields;
        if (customtype === "true") {
             stepFields = document.querySelectorAll(`#step${step} input.zr-validate`);
        }
        else{
             stepFields = document.querySelectorAll(`#step${step} input.zr-validate, #vacationdates`);
        }
        
  

        document.querySelectorAll(".error-message").forEach(msg => msg.remove());
        let isValid = true;
        
        stepFields.forEach(field => {
            // Check if the field is empty
            if (!field.value.trim()) {
                isValid = false;
                field.classList.add("is-invalid");
                const errorMessage = document.createElement("span");
                errorMessage.className = "error-message text-danger";
                errorMessage.textContent = validationMessages[field.name] || "This field is required.";
                field.parentNode.insertBefore(errorMessage, field.nextSibling);
            } else {
                // Check if the field is an email and validate its format
                if (field.type === "email" && !validateEmail(field.value)) {
                    isValid = false;
                    field.classList.add("is-invalid");
                    const errorMessage = document.createElement("span");
                    errorMessage.className = "error-message text-danger";
                    errorMessage.textContent = "Please enter a valid email address.";
                    field.parentNode.insertBefore(errorMessage, field.nextSibling);
                } else if (field.name === "phone" && !validatePhone(field.value)) {
                    isValid = false;
                    field.classList.add("is-invalid");
                    const errorMessage = document.createElement("span");
                    errorMessage.className = "error-message text-danger";
                    errorMessage.textContent = "Please enter a valid phone number.";
                    field.parentNode.insertBefore(errorMessage, field.nextSibling);
                }
                else {
                    field.classList.remove("is-invalid");
                }
            }
        });

        return isValid;
    }

    // Function to validate email format using regex
    function validateEmail(email) {
        const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        return emailPattern.test(email);
    }


    function validatePhone(num) {
        phone = num.replace(/[\s().]/g, '');

        const internationalPattern = /^\+?[1-9][0-9-]{7,14}$/;
        const localPattern = /^[0-9-]{8,11}$/;
        
        return internationalPattern.test(phone) || localPattern.test(phone);
    }


    function showStep(step) {
        document.querySelectorAll("#threeStepForm .zr-quote-form-step").forEach(stepDiv => stepDiv.classList.remove("active"));

        // Add the 'active' class to the selected step
        document.querySelector(`#threeStepForm #step${step}`).classList.add("active");
    }


    $('#quote_submit').on('click', function(event){    
        event.preventDefault();
        if (validateStep(currentStep)) {
            const serializedData = serializeFormData(form);
            const formDataToSubmit = {
                name: serializedData.name || "",
                travelagent: serializedData.is_travel_agent ? "YES" : "NO",
                vacation_dates: serializedData["vacation_dates"] || "",
                numadult: serializedData.num_travelers || "0",
                additional: serializedData.comment || "",
                email: serializedData.email || "",
                phone: serializedData.phone || "",
                currentPage: window.location.href,
                newsletterSubscribe: serializedData.newsletter_signup ? "YES" : "NO",
                formtype: 2,
                customQuoteLeadTag: serializedData.customQuoteLeadTag || "",
                customtype: serializedData.customtype || "",
                startvacationdates: serializedData["start_vacation_dates"] || "",
                endvacationdates: serializedData["end_vacation_dates"] || ""
            };
            var url = form.getAttribute("data-url");
            
            const loader = document.getElementById("loader2");
            const submitButton = document.getElementById("quote_submit");
            submitButton.disabled = true;
            loader.style.display = "block";

            $.ajax({
                type: 'POST',
                url: url,
                data: { form: formDataToSubmit },
                dataType: 'json',
                success: function(result, status, xhr) {
                    loader.style.display = "none";
                        if (xhr.status === 200) { 
                            currentStep = 3;
                            showStep(currentStep);
                            if(istest == false){ 
                                fbq('track', 'Lead');
                                if(serializedData.newsletter_signup){
                                    fbq('track', 'Subscribe', {value: '0.00', currency: 'USD', predicted_ltv: '0.00'}); 
                                }
                            }    
                        } else {
                            alert("There was an error submitting the form. Please try again.");
                        }
                },
                error: function() {
                    loader.style.display = "none";
                    alert("There was an error submitting the form. Please try again.");
                },
                complete: function() {
                    submitButton.disabled = false;
                }
            });
        }
    });

    document.querySelectorAll(".zr-step-btn").forEach(button => {
        button.addEventListener("click", function () {
            const next = parseInt(this.getAttribute("data-next-step"));
            if (next && validateStep(currentStep)) {
                currentStep = next;
                showStep(currentStep);
            }
        });
    });

    const backButton = document.getElementById("zr-back-btn");
    if (backButton) {
        backButton.addEventListener("click", function () {
            const prev = parseInt(this.getAttribute("data-prev-step"));
            if (prev) {
                currentStep = prev;
                showStep(currentStep);
            }
        });
    }
    
    document.querySelector("#getTouchPopup #modalCloseButton").addEventListener("click", function() {
        // Resetting the form
        document.querySelector("#threeStepForm").reset();
        
        // Removing error messages
        document.querySelectorAll("#threeStepForm .error-message").forEach(el => el.remove());
        // Showing the first step
        showStep(1);
        const form2 = document.getElementById("zr-date-quote-form2");
        const form1 = document.getElementById("zr-date-quote-form");
        const customTypeInput = document.getElementById("customtype");
        // Show one form and hide the other using classes
        form1.classList.remove("d-none");
        form2.classList.add("d-none");
        document.getElementById("startvacationdates").value = "";
        document.getElementById("endvacationdates").value = "";
        customTypeInput.value = false;
    });
    
    document.querySelector("#getTouchPopup").addEventListener("click", function() {
        // Resetting the form
       // document.querySelector("#threeStepForm").reset();
        
        // Removing error messages
      //  document.querySelectorAll("#threeStepForm .error-message").forEach(el => el.remove());
        
        // Showing the first step
     //   showStep(1);


    });

  
    const inquireButtons = document.querySelectorAll('.zr-inquire-dt-btn');

    if (inquireButtons.length > 0) {
      inquireButtons.forEach(function(button) {
        button.addEventListener("click", function() {
          // Ensure elements exist
          const form2 = document.getElementById("zr-date-quote-form2");
          const form1 = document.getElementById("zr-date-quote-form");
          const startDateInput = document.getElementById("startvacationdates");
          const endDateInput = document.getElementById("endvacationdates");
          const customTypeInput = document.getElementById("customtype");
    
          if (form2 && form1 && startDateInput && endDateInput && customTypeInput) {
            // Show one form and hide the other using classes
            form2.classList.remove("d-none");
            form1.classList.add("d-none");
    
            // Update input values
            const inquirestartDate = this.getAttribute("data-start-date");
            const inquireEndDate = this.getAttribute("data-end-date");
            startDateInput.value = inquirestartDate;
            endDateInput.value = inquireEndDate;
            customTypeInput.value = true;
          } else {
            console.error("One or more required elements are missing.");
          }
        });
      });
    }
    
    

    document.querySelectorAll("#threeStepForm input").forEach(field => {
        field.addEventListener("keyup", function () {
            if (this.value.trim()) {
                this.classList.remove("is-invalid");
                const errorMessage = this.parentNode.querySelector(".error-message");
                if (errorMessage) {
                    errorMessage.remove();
                }
            }
        });
    });

    $(document).ready(function () {
        $(".multi-month-picker").on('click', '.month-button:not(.disabled)', function () {
            const vacationDateValue = $("#threeStepForm #vacationdates").val().trim();
            
            // Check if the vacation date value is not empty
            if (vacationDateValue !== "") {
                // Remove 'is-invalid' class from the #vacationdates input field
                $("#vacationdates").removeClass("is-invalid");
                
                // Find the error message related to #vacationdates and remove it
                const errorMessage = $("#threeStepForm #vacationdates").parent().find(".error-message");
                if (errorMessage.length) {
                    errorMessage.remove();
                }
            }
        });
        $("#floatingInputTravelers").on('input', function () {
            // Get the current value of the input
            let value = $(this).val();
            
            // Remove any non-numeric characters
            value = value.replace(/[^0-9]/g, '');
        
            // Prevent the input from starting with a '0'
            if (value[0] === '0' && value.length > 0) {
                value = value.substring(1); // Remove the leading zero
            }
        
            // If the value is greater than 100, limit it to 100
            if (parseInt(value) > 100) {
                value = '100'; // Prevent entering values above 100
            }
        
            // Set the value back to the input field
            $(this).val(value);
        });

    });
    

    
    const QuoteDateRange = document.getElementById('QuoteDateRange');
    if (QuoteDateRange) {
        dayjs.extend(window.dayjs_plugin_customParseFormat);
        new coreui.DateRangePicker(QuoteDateRange, {
            locale: 'en-US',
            startDate: new Date(),
            endDate: new Date(),
            inputDateFormat: date => dayjs(date).format('MM/DD/YYYY'),
            inputDateParse: date => dayjs(date, 'MM/DD/YYYY', 'en').toDate()
        });
    }

    // Existing modal logic...

    // Reset the form and remove error messages when the modal is closed
    const modalElement = document.getElementById("getTouchPopup");
    modalElement.addEventListener("hidden.bs.modal", function () {
        const form = document.getElementById("threeStepForm");
        form.reset(); // Reset the form fields
        currentStep = 1; // Reset to the first step
        showStep(currentStep); // Show the first step

        // Remove any error messages and reset field styles
        document.querySelectorAll("#getTouchPopup .error-message").forEach(msg => msg.remove());
        document.querySelectorAll("#getTouchPopup .is-invalid").forEach(field => field.classList.remove("is-invalid"));

        $('#vacationdates').multiMonthPicker('reset');
    });
    document.querySelectorAll("#contactusform input, #contactform1 input").forEach(field => {
        field.addEventListener("keyup", function () {
            if (this.value.trim()) {
                this.classList.remove("is-invalid");
                const errorMessage = this.parentNode.querySelector(".error-message");
                if (errorMessage) {
                    errorMessage.remove();
                }
            }
        });
    });



/*************************************Contact Us Form**************************************/    
//Contactus form & gotaquestion form


$('#contactusform input[name="newsletterSubscribe"]').on('click', function(){
    document.querySelectorAll(".error-consent").forEach(msg => msg.remove());
    if ($(this).is(':checked')) {
        $('#contactUsConsentRow').show();
    }
    else {
        $('#contactUsConsentRow').hide();
        $('#contactusform input[name="consent"]').prop('checked', false);
    }
});
$('#zr-supportbtn').on('click', function(event){
    event.preventDefault();
    const inputElement = document.querySelector('#contactUsConsentRow');
    document.querySelectorAll(".error-consent").forEach(msg => msg.remove());
    if ($('#contactusform input[name="newsletterSubscribe"]').is(':checked')) {
        if($('#contactusform input[name="consent"]').is(':checked')){
            // form checked
            sendMoreQuestionEmail('#contactusform');
            inputElement.classList.remove("is-invalid");
        }
        else{
            
            inputElement.classList.add("is-invalid");  

            const errorMessage = document.createElement("span");
            errorMessage.className = "error-message text-danger error-consent";
            errorMessage.textContent = "This field is required.";
            // Insert the error message after the input element
            inputElement.parentNode.insertBefore(errorMessage, inputElement.nextSibling);
        }

    }
    else{
        sendMoreQuestionEmail('#contactusform');

        inputElement.classList.remove("is-invalid");
    }
}); 
 








function validateStep2(formname) {




    // Clear all previous error messages
    $(`${formname} .error-message`).remove();

    let isValid = true;

    // Validate Contact Name Field
    const contactField = $(`${formname} #contact-name`);
    if (!contactField.val().trim()) {
        isValid = false;
        contactField.addClass("is-invalid");

        const errorMessage = $("<span>")
            .addClass("error-message text-danger")
            .text("This field is required.");
        contactField.after(errorMessage);
    } else {
        contactField.removeClass("is-invalid");
    }

    // Validate Email Field
    const emailField = $(`${formname} #contact-email`);
    const emailRegex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;

    if (!emailRegex.test(emailField.val().trim())) {
        isValid = false;
        emailField.addClass("is-invalid");

        const errorMessage = $("<span>")
            .addClass("error-message text-danger")
            .text("Please Enter a Valid Email Address.");
        emailField.after(errorMessage);
    } else {
        emailField.removeClass("is-invalid");
    }
   

    return isValid;
}







async function sendMoreQuestionEmail(formname){
    if (validateStep2(formname)) {
        var title = "Contact Us";
        /* if(formname == "#gotaquestionform") title = "Got a question";
        else if(formname == "#contactusform") title = "Contact us"; */

        var formData = {
            'form' : title,
            'name' : $(formname + ' input[name="name"]').val(),
            'email' : $(formname + ' input[name="email"]').val(),
            'travelagent' : $(formname + ' input[name="travelagent"]').is(':checked') ? 'YES' : 'NO',
            'newsletterSubscribe' : $(formname + ' input[name="newsletterSubscribe"]').is(':checked') ? 'YES' : 'NO',
            'message' : $(formname + ' textarea[name="message"]').val(),
            'currentPage': window.location.href
        }
        //console.log(formData)
        var url = document.getElementById("contactusform").getAttribute("data-url");
        const loader = document.getElementById("loader1");
        const submitButton = document.getElementById("zr-supportbtn");
        submitButton.disabled = true;
        loader.style.display = "block";
    
        $.ajax({
            type: 'POST',
            url: url,
            data: { form: formData },
            dataType: 'json',
            success: function(result, status, xhr) {
                loader.style.display = "none";
               // console.log(result);
                if (xhr.status === 200) { 
                    document.querySelector("#supportPopup #steps1").classList.remove("active");
                    document.querySelector("#supportPopup #thankyou").classList.add("active");
                    if(istest == false){
                        fbq('track', 'Contact');
                    }
                    if($(formname + ' input[name="newsletterSubscribe"]').is(':checked')){
                        if(istest == false){    
                            fbq('track', 'Subscribe', {value: '0.00', currency: 'USD', predicted_ltv: '0.00'});
                        }
                    }
                } else {
                    alert("There was an error submitting the form. Please try again.");
                }
            },
            error: function() {
                loader.style.display = "none";
                alert("There was an error submitting the form. Please try again.");
            },
            complete: function() {
                submitButton.disabled = false;
            }
        }); 
    }
}


const modalElement2 = document.getElementById("supportPopup");
modalElement2.addEventListener("hidden.bs.modal", function () {
    const forms = document.getElementById("contactusform");
    forms.reset(); // Reset the form fields

    document.querySelector("#supportPopup #thankyou").classList.remove("active");
    document.querySelector("#supportPopup #steps1").classList.add("active");
    document.getElementById("loader1").style.display = "none";

    // Remove any error messages and reset field styles
    document.querySelectorAll("#supportPopup .error-message").forEach(msg => msg.remove());
    document.querySelectorAll("#supportPopup .is-invalid").forEach(field => field.classList.remove("is-invalid"));
});

document.getElementById('supportPopup').addEventListener('show.bs.modal', function () {
    const forms = document.getElementById("contactusform");
    forms.reset(); // Reset the form fields

    document.querySelector("#supportPopup #thankyou").classList.remove("active");
    document.querySelector("#supportPopup #steps1").classList.add("active");
    document.getElementById("loader1").style.display = "none";

    // Remove any error messages and reset field styles
    document.querySelectorAll("#supportPopup .error-message").forEach(msg => msg.remove());
    document.querySelectorAll("#supportPopup .is-invalid").forEach(field => field.classList.remove("is-invalid"));
});
/*************************************NewsLetter**************************************/

$(document).ready(function() {
    // Handle keyup event to remove validation error
    $('#newsletterform1 input').on('keyup', function() {
        $(this).next('.error').text('');  // Clear error message when typing
    });

    // Validation function
    function validateForm(formSelector) {
        let isValid = true;
    
        // Validate Name
        if ($('#news-name').val().trim() === '') {
            $('#error-news-name').text('Name is required.');
            isValid = false;
        } else {
            $('#error-news-name').text('');
        }
    
        // Validate Email
        const emailRegex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
        if ($('#news-email').val().trim() === '') {
            $('#error-news-email').text('Email is required.');
            isValid = false;
        } else if (!emailRegex.test($('#news-email').val().trim())) {
            $('#error-news-email').text('Please enter a valid email.');
            isValid = false;
        } else {
            $('#error-news-email').text('');
        }
    
        // // Validate Company - only if Travel Agent is checked
        // if ($('#areYouTravelagent').is(':checked') && $('#news-company').val().trim() === '') {
        //     $('#error-news-company').text('Company is required for travel agents.');
        //     isValid = false;
        // } else {
        //     $('#error-news-company').text('');
        // }
    
        // // Validate IATA - only if Travel Agent is checked
        // if ($('#areYouTravelagent').is(':checked') && $('#news-iata').val().trim() === '') {
        //     $('#error-news-iata').text('IATA# is required for travel agents.');
        //     isValid = false;
        // } else {
        //     $('#error-news-iata').text('');
        // }
    
        // // Validate Consortia - only if Consortia checkbox is checked
        // if ($('#consortia-checkbox').is(':checked') && $('#consortiaField').val().trim() === '') {
        //     $('#error-consortiaField').text('Consortia is required if toggled on.');
        //     isValid = false;
        // } else {
        //     $('#error-consortiaField').text('');
        // }
    
        return isValid;
    }
    

    // Handle form submission via AJAX
// Handle form submission via AJAX
$('#submit-button-newsletter').on('click', async function () {
    const loader = document.getElementById("loaders");

    // Validate the form before submitting
    if (validateForm('#newsletterform1')) {
        loader.style.display = "block";

        // Prepare form data
        const formData = {
            name: $('#news-name').val().trim(),
            email: $('#news-email').val().trim()
        };

        try {
            // Submit form via AJAX
            const response = await $.ajax({
                type: 'POST',
                url: 'submission/zr-newsubmitNewsletter.php',
                data: { form: formData },
                dataType: 'json'
            });

            loader.style.display = "none";

            // Handle success
            if (response) {
        
                // Hide the form after submission
                $('#newsletterform1').hide();

                // Show step 2 (e.g., Thank You message or next section)
                $('#steps2').show();

                // Optionally, reset the form
                $('#newsletterform1')[0].reset();

                if(istest == false){ 
                    fbq('track', 'Subscribe', {value: '0.00', currency: 'USD', predicted_ltv: '0.00'}); 
                }
                
                setTimeout(function() {
                    $('#steps2').hide(); // Hide the Thank You message or next section
                    $('#newsletterform1').show(); // Show the form again
                }, 6000);
                
            } else {
                alert("There was an error submitting the form. Please try again.");
            }
        } catch (error) {
            // Handle error
            loader.style.display = "none";
            alert("There was an error submitting the form. Please try again.");
        } finally {
            // Additional functionality if needed
        }
    }
});

    $('#areYouTravelagent').change(function() {
        // Toggle Company and IATA fields based on Travel Agent checkbox
        $('#news-company, #news-iata').closest('.form-floating').toggle($(this).is(':checked'));
        $('#consortia-toggle').closest('.row').toggle($(this).is(':checked'));
        $('#consortia-checkbox').prop('checked', false).trigger('change'); // Reset consortia checkbox
    });

    $('#consortia-checkbox').change(function() {
        // Toggle Consortia input field based on Consortia checkbox
        $('#consortiaField').closest('.form-floating').toggle($(this).is(':checked'));
    });

    // Initially hide fields
    $('#news-company, #news-iata').closest('.form-floating').hide(); // Hide Company and IATA fields
    $('#consortia-toggle').closest('.row').hide(); // Hide consortia toggle
    $('#consortiaField').closest('.form-floating').hide(); // Hide consortia input field

    
});



});

var myModal = new bootstrap.Modal(document.getElementById('getTouchPopup'), {
    backdrop: 'static',
    keyboard: false
  });

  var myModal = new bootstrap.Modal(document.getElementById('supportPopup'), {
    backdrop: 'static',
    keyboard: false
  });