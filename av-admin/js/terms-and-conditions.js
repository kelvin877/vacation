var currentCategoryID;
var currentTCAmount;

$(document).ready(function(){
    currentCategoryID   =   $('#CurrentCategoryID').val();
    currentTCAmount     =   $('div.cell.small > a[data-id]').length;

    tinymce.init({
        selector: '.tcCategoryDescription',
        menubar: "false",
        toolbar: 'undo redo | bold italic underline',
        extended_valid_elements: 'p[class=contentTxtSize]',
        width: 640
    });

    $('#tcCategory').on('change', function(){
        let url =   window.location.href.split('?')[0];
        window.location.href    =   url + '?tcCategory=' + $(this).val();
    });
    $('#addTC').on('click', function(e){
        e.preventDefault();

        $('.table.tableDetails').append('<div class="row"> <div class="cell small"> <a href="#" class="saveTC" data-category="' + currentCategoryID + '">SAVE</a> </div> <div class="cell small"> <input type="number" value="' + (currentTCAmount + 1) + '"> </div> <div class="cell"> <input type="text"> </div> <div class="cell third2width"> <textarea class="tcContent"></textarea> </div> <div class="cell small"> <a href="#" class="cancelTC">CANCEL</a> </div> </div>');
        tinymce.init({
            selector: '.tcContent',
            menubar: "false",
            toolbar: 'undo redo | bold italic underline',
            extended_valid_elements: 'p[class=contentTxtSize]'
        });
        $('body, html').animate({
            scrollTop: $('.table.tableDetails div.row:last-child').offset().top
        }, 500);
        // $(window).scrollTop($('.table.tableDetails div.row:last-child').offset().top);
        $('.table.tableDetails div.row:last-child').dimBackground({darkness: 0.5});
    });
    $('.table.tableDetails').on('click', '.editTC', function(e){
        e.preventDefault();

        $(this).removeClass('editTC');
        $(this).addClass('saveTC');
        $(this).empty();
        $(this).append('SAVE');

        let secondColumn    =   $(this).parents(".row").find('.cell:nth-child(2)');
        let tcOrder         =   secondColumn.html();
        secondColumn.empty();
        secondColumn.append('<input type="number" value="' + tcOrder + '">');
        secondColumn.append('<input type="hidden" value="' + tcOrder + '" id="oldTCOrder">');

        let thirdColumn     =   $(this).parents(".row").find('.cell:nth-child(3)');
        let tcSection       =   thirdColumn.html();
        thirdColumn.empty();
        thirdColumn.append('<input type="text" value="' + tcSection + '">');
        thirdColumn.append('<input type="hidden" value="' + tcSection + '" id="oldTCSection">');

        let fourthColumn    =   $(this).parents(".row").find('.cell:nth-child(4)');
        let tcContent       =   fourthColumn.html();
        fourthColumn.empty();
        fourthColumn.append('<textarea class="tcContent">' + tcContent + '</textarea>');
        fourthColumn.append('<textarea id="oldTCContent" style="display: none;">' + tcContent + '</textarea>');

        tinymce.init({
            selector: '.tcContent',
            menubar: "false",
            toolbar: 'undo redo | bold italic underline',
            extended_valid_elements: 'p[class=contentTxtSize]'
        });

        let deleteButton    =   $(this).parents(".row").find('.cell:nth-child(5) a');
        deleteButton.removeClass('deleteTC');
        deleteButton.addClass('cancelTC');
        deleteButton.empty();
        deleteButton.append('CANCEL');

        $('body, html').animate({
            scrollTop: $(this).parents(".row").offset().top - $(this).parents(".row").height() * 2
        }, 500);

        $(this).parents(".row").dimBackground({darkness: 0.5});
    });

    $('.table.tableDetails').on('click', '.saveTC', function(e){
        e.preventDefault();

        var valid   =   true;

        let tcID        =   $(this).data('id') ? $(this).data('id') : null;
        // Check for empty values
        let secondColumn    =   $(this).parents(".row").find('.cell:nth-child(2)');
        let tcOrder         =   secondColumn.find('input').val();

        let thirdColumn     =   $(this).parents(".row").find('.cell:nth-child(3)');
        let tcSection       =   thirdColumn.find('input').val();

        let tcContent       =   tinymce.activeEditor.getContent();

        if (tcOrder === '' || tcSection === '' || tcContent === '') valid   =   false;
        
        if (valid) {
            if ((tcID && tcOrder > currentTCAmount) || (!tcID && tcOrder > currentTCAmount + 1)) {
                alert('You have entered an order number greater than the current amount of terms & conditions!');
            }
            else if (tcOrder < 1) {
                alert('You cannot enter an order number less than 1!');
            }
            else {
                let tcCategory  =   $(this).data('category');
                let userID      =   $('#CurrentUserID').val();

                $.ajax({
                    type: 'POST',
                    url: location.origin + '/av-admin/ajax/termsAndConditions.php',
                    data: {
                        Action:     'Update',
                        TCID:       tcID,
                        TCCategory: tcCategory,
                        TCOrder:    tcOrder,
                        TCQuestion: tcSection,
                        TCContent:  tcContent,
                        ModifiedBy: userID
                    },
                    success: function(result) {
                        if (result == 'true') {
                            alert('Terms successfully updated.');
                        }
                        else {
                            alert('There was a problem with updating the terms. Please try again.')
                        }
                        window.location.reload();
                    },
                    error: function(e) {
                        console.log(e);
                    }
                });

                /* $(this).removeClass('saveTC');
                $(this).addClass('editTC');
                $(this).empty();
                $(this).append('EDIT');
        
                secondColumn.empty();
                secondColumn.append(tcOrder);
        
                thirdColumn.empty();
                thirdColumn.append(tcSection);
        
                fourthColumn.empty();
                fourthColumn.append(tcContent);
        
                let cancelButton    =   $(this).parents(".row").find('.cell:nth-child(5) a');
                cancelButton.removeClass('cancelTC');
                cancelButton.addClass('deleteTC');
                cancelButton.empty();
                cancelButton.append('DELETE');
        
                $(this).parents(".row").undim(); */
            }
        }
        else {
            alert('All fields are required!');
        }
    });

    $('.table.tableDetails').on('click', '.cancelTC', function(e){
        e.preventDefault();

        let saveButton  =   $(this).parents(".row").find('.cell:first-child a');
        if (saveButton.data('id')) {
            saveButton.removeClass('saveTC');
            saveButton.addClass('editTC');
            saveButton.empty();
            saveButton.append('EDIT');
    
            let secondColumn    =   $(this).parents(".row").find('.cell:nth-child(2)');
            let oldTCOrder      =   $('#oldTCOrder').val();
            secondColumn.empty();
            secondColumn.append(oldTCOrder);
    
            let thirdColumn     =   $(this).parents(".row").find('.cell:nth-child(3)');
            let oldTCSection    =   $('#oldTCSection').val();
            thirdColumn.empty();
            thirdColumn.append(oldTCSection);
    
            let fourthColumn    =   $(this).parents(".row").find('.cell:nth-child(4)');
            let oldTCContent    =   $('#oldTCContent').val();
            fourthColumn.empty();
            fourthColumn.append(oldTCContent);
    
            $(this).removeClass('cancelTC');
            $(this).addClass('deleteTC');
            $(this).empty();
            $(this).append('DELETE');

            $(this).parents(".row").undim();
        }
        else {
            $(this).parents(".row").undim();
            $(this).parents(".row").remove();
        }
    });

    $('.table.tableDetails').on('click', '.deleteTC', function(e){
        e.preventDefault();

        if (confirm('Are you sure you want to delete these terms? (' + $(this).data('name') + ')')) {
            let tcID        =   $(this).parents(".row").find('.cell:first-child a').data('id');
            let tcOrder     =   $(this).parents(".row").find('.cell:nth-child(2)').html();
            let tcCategory  =   $(this).parents(".row").find('.cell:first-child a').data('category');
            if (tcID) {
                $.ajax({
                    type: 'POST',
                    url: location.origin + '/av-admin/ajax/termsAndConditions.php',
                    data: {
                        Action:     'Delete',
                        TCID:       tcID,
                        TCOrder:    tcOrder,
                        TCCategory: tcCategory
                    },
                    success: function(result) {
                        if (result == 'true') {
                            alert('Terms successfully deleted!');
                        }
                        else {
                            console.log(JSON.parse(result));
                            alert('There was a problem with deleting the terms. Please try again.');
                        }
                        window.location.reload();
                    },
                    error: function(e) {
                        console.log(e);
                    }
                });
            }
        }
    });
    $('[data-delete]').on('click', function(e){
        e.preventDefault();
        if (confirm('Are you sure you want to delete this category?')) {
            window.location.href    =   window.location.href.split('?')[0] + '?delete=' + $(this).data('delete');
        }
    });
});