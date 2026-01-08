const currencies    =   {
    1: "CAD",
    2: "USD",
    3: "GBP",
    4: "AUD",
    5: "NZD",
    6: "EUR"
}

$(document).ready(function(){
    $('#SelectedTourID').on('change', function(){
        let tourID  =   $(this).val();
        $.ajax({
            type: 'POST',
            url: location.origin + '/av-admin/ajax/getTourDatesAndPrices.php',
            data: {
                TourID: tourID
            },
            success: function(result) {
                let datesAndPrices  =   JSON.parse(result);
                $('#SelectedTourDatesAndPrices').empty();
                if (!$.isEmptyObject(datesAndPrices.Scheduled)) {
                    $('#SelectedTourDatesAndPrices').append('<div class="ossbold mediumlargetext">List of dates and prices:</div><br />');
                    $('#SelectedTourDatesAndPrices').append('<table> <tbody> <thead> <tr> <th>Departure Date</th> <th>Price</th> <th></th> </tr> </thead> </tbody> </table>')
                    let dates   =   Object.keys(datesAndPrices.Scheduled);
                    dates.forEach(date => {
                        $('#SelectedTourDatesAndPrices tbody').append('<tr> <td>' + datesAndPrices.Scheduled[date]['FormattedDate'] + '</td> <td>' + datesAndPrices.Scheduled[date][1]['LandCost'] + ' CAD</td> <td> <button type="button" data-type="scheduled">SELECT</button> <input type="hidden" value="' + datesAndPrices.Scheduled[date][1]['LandCost'] + '" class="tourPrice"> <input type="hidden" value="' + currencies[1] + '" class="tourCurrency"> </td> </tr>');
                    });
                }
                else if (!$.isEmptyObject(datesAndPrices.Accommodations)) {
                    $('#SelectedTourDatesAndPrices').append('<div class="ossbold mediumlargetext">List of prices by accommodation:</div><br />');
                    $('#SelectedTourDatesAndPrices').append('<table> <tbody> <thead> <tr> <th>Accommodation</th> <th>Price</th> <th></th> </tr> </thead> </tbody> </table>');
                    let accommodations  =   Object.keys(datesAndPrices.Accommodations);
                    accommodations.forEach(accommodation => {
                        $('#SelectedTourDatesAndPrices tbody').append('<tr> <td>' + accommodation + '</td> <td>' + datesAndPrices.Accommodations[accommodation][1]['LandCost'] + ' CAD</td> <td> <button type="button" data-type="accommodations">SELECT</button> <input type="hidden" value="' + datesAndPrices.Accommodations[accommodation][1]['LandCost'] + '" class="tourPrice"> <input type="hidden" value="' + currencies[1] + '" class="tourCurrency"> </td> </tr>');
                    });
                }
                else {
                    $('#SelectedTourDatesAndPrices').append('<div class="ossbold mediumlargetext">There are no upcoming scheduled dates or customized prices for this tour:</div><br />');
                }
            },
            error: function(e) {
                console.log(e);
            }
        });
    });
    $('#SelectedTourDatesAndPrices').on('click', 'button[type=button]', function(){
        let type        =   $(this).data('type');
        let price       =   $(this).parent().find('input.tourPrice').val();
        let currency    =   $(this).parent().find('input.tourCurrency').val();

        $('.dataEntry').append('<input type="hidden" name="select[Type]" value="' + type + '">');
        $('.dataEntry').append('<input type="hidden" name="select[Price]" value="' + price + '">');
        $('.dataEntry').append('<input type="hidden" name="select[Currency]" value="' + currency + '">');

        if (type == 'scheduled') {
            let date            =   $(this).parents('tr').find('td:first-child').html(); 
            $('.dataEntry').append('<input type="hidden" name="select[Date]" value="' + date + '">');
        }
        else if (type == 'accommodations') {
            let accommodation   =   $(this).parents('tr').find('td:first-child').html();
            $('.dataEntry').append('<input type="hidden" name="select[Accommodation]" value="' + accommodation + '">');
        }

        $('.dataEntry').parent().submit();
    });
    $('input[name="confirm[TravellerNum]"]').on('change', function(){
        let price       =   $('input[name="confirm[Price]"]').val();
        let currency    =   $('input[name="confirm[Currency]"]').val();
        $('#PriceInfo').val((parseInt(price) * parseInt($(this).val())) + ' ' + currency);
    });
    $('#paymentForm').on('submit', function(e){
        if (!confirm('Are you sure you want to process this payment?')) {
            e.preventDefault();
        }
    });
    $('input[name="confirm[CCNumber]"]').on('keyup', function(){
        let length  =   $(this).val().length;
        if (length > 19) {
            $(this).val($(this).val().substring(0, $(this).val().length - 1));
        }
    });
    $('input[name="confirm[CVN]"]').on('keyup', function(){
        let length  =   $(this).val().length;
        if (length > 5) {
            $(this).val($(this).val().substring(0, $(this).val().length - 1));
        }
    });
});