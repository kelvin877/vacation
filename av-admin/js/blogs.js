$(document).ready(function(){
    $('.deleteBlog').on('click', function(e){
        e.preventDefault();
        if (confirm("Are you sure you want to delete this blog post? ('" + $(this).data('name') + "')")) {
            window.location.href    =   "./blogs?delete=" + $(this).data('id');
        }
    });

    var imageReader     =   new FileReader();
    imageReader.onload  =   function(e) {
        $('#PostSEOImage').attr('src', e.target.result);
    }

    tinymce.init({
        selector: '.blog-tinymce',
		menubar: "edit view insert format table",
		menu: {
			edit: { title: 'Edit', items: 'undo redo | cut copy paste | selectall | searchreplace' },
    		view: { title: 'View', items: 'code wordcount' },
			insert: { title: 'Insert', items: 'image link media template codesample inserttable | charmap emoticons hr | pagebreak nonbreaking anchor toc | customReadMoreButton' },
			format: { title: 'Format', items: 'bold italic underline strikethrough superscript subscript codeformat | formats blockformats fontformats fontsizes align lineheight | forecolor backcolor | removeformat' },
		  },
        toolbar: 'undo redo | formatselect styleselect fontsizeselect | bold italic underline | alignleft aligncenter alignright alignjustify bullist numlist | link image | customReadMoreButton',
        plugins: 'image link autolink lists wordcount table insertdatetime textcolor code searchreplace',
        width: '70%',
        height: '600',
		rel_list: [
			{title: 'Internal Link', value: ''},
			{title: 'External Link', value: 'nofollow'}
		  ],
		images_upload_url: './js/blog_image_upload.php',
        setup: function (editor) {
            editor.ui.registry.addMenuItem('customReadMoreButton', {
                text: 'Insert Cut-Off Point',
                onAction: function(_) {
                    editor.insertContent('<strong>[READ_MORE]</strong>');
                }
            });
			editor.ui.registry.addButton('customReadMoreButton', {
                text: 'Insert Cut-Off Point',
                onAction: function(_) {
                    editor.insertContent('<strong>[READ_MORE]</strong>');
                }
            });
        },
        image_caption: true,
        // content_css: "./css/custom-tinymce.css"
    });
    $('#PostSEOTitle').on('keyup', function(){
        let postTitle   =   $(this).val();
        let postUrl     =   postTitle.toLowerCase().replaceAll(" ", "-").replaceAll("'", "");
        $('#PostFriendlyUrl').val(postUrl);
    });
    $('#PostFriendlyUrl').on('keyup', function(){
        $(this).val($(this).val().replaceAll("'", ""));
    });
    $('#PostSEOImageFile').on('change', function(){
        if (this.files && this.files[0]) {
            imageReader.readAsDataURL(this.files[0]);
        }
        $('#PostSEOImage').removeClass('hidden');
    });
    $('#searchType').on('change', function() {
        $('#searchTerm').remove();
        if ($(this).val() == 'PostName') {
            $('#searchType').after(' <input type="text" placeholder="Search Term" name="searchTerm" id="searchTerm">');
        }
        else if ($(this).val() == 'PublishStatus' || $(this).val() == 'HasDraft') {
            $('#searchType').after(' <select name="searchTerm" id="searchTerm"><option value="Y">Yes</option><option value="N">No</option></select>');
        }
        else {
            $('#searchType').after(' <select name="searchTerm" id="searchTerm"><option value="N">Yes</option><option value="Y">No</option></select>');
        }
    });
    $('#perPage').on('change', function() {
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
});