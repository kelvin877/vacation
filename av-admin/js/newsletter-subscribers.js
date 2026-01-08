var countryList;
$.ajax({
    type: 'POST',
    url: location.origin + '/av-admin/ajax/getSubscriberCountryList.php',
    success: function(result) {
        countryList =   JSON.parse(result);
    },
    error: function(e) {
        console.log(e);
    }
});

$(document).ready(function(){
    $('.deleteSubscriber').on('click', function(e){
        e.preventDefault();
        if (confirm("Are you sure you want to delete this subscriber? ('" + $(this).data('name') + "')")) {
            window.location.href    =   "./newsletter-subscribers?delete=" + $(this).data('id');
        }
    });
    $('#searchType').on('change', function() {
        $('#searchTerm').remove();
        $('#searchDateStart').remove();
        $('#searchDateEnd').remove();
        if ($(this).val() == 'Name' || $(this).val() == 'Email') {
            $('#searchType').after(' <input type="text" placeholder="Search Term" name="searchTerm" id="searchTerm">');
        }
        else if ($(this).val() == 'Country') {
            $('#searchType').after(' <select name="searchTerm" id="searchTerm"></select>');
            countryList.forEach(function(value, index){
                $('#searchTerm').append('<option value="' + value + '">' + value + '</option>');
            });
        }
        else if ($(this).val() == 'IsAgent') {
            $('#searchType').after(' <select name="searchTerm" id="searchTerm"><option value="Y">Yes</option><option value="N">No</option></select>');
        }
        else {
            $('#searchType').after(' <input type="date" name="searchTerm[Start]" id="searchDateStart"> <input type="date" name="searchTerm[End]" id="searchDateEnd">');
        }
    });
    $('#perPage').on('change', function(){
        let filters =   window.location.href.split('?');
        if (filters.length > 1) {
            url     =   filters[0];
            filters =   filters[1];
            filters =   filters.replace("&perPage=15", "")
            filters =   filters.replace("&perPage=30", "")
            filters =   filters.replace("&perPage=45", "");
            filters +=  '&perPage=' + $(this).val();
            window.location.href    =   url + '?' + filters;
        }
    });
    $('#searchForm').on('submit', function(e) {
        if ($('#searchType').val() == 'Timestamp') {
            const startDate =   new Date($('#searchDateStart').val());
            const endDate   =   new Date($('#searchDateEnd').val());

            if (startDate > endDate) {
                e.preventDefault();
                alert('The start date must be less than the end date!');
            }
        }
    });
});