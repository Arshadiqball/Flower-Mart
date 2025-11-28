@extends('admin.template.layout')
@section('header')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.2/jquery.rateyo.min.css">
    <script src="https://cdn.jsdelivr.net/npm/tinymce@5.9.1/tinymce.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
@stop
@section('content')
    <div class="card mb-5">
        <div class="card-body">
            <div class="">
                <form method="post" id="admin-form" action="{{ url('admin/blogs/save') }}" enctype="multipart/form-data"
                    data-parsley-validate="true">
                    <input type="hidden" name="id" id="cid" value="{{ $id }}">
                    @csrf()

                    <div class="row">

                        <div class="col-lg-12">
                            <div class="form-group">
                                <label>Title<b class="text-danger">*</b></label>
                                <input type="text" name="name" class="form-control" required
                                    data-parsley-required-message="Enter Name"
                                    value="@if ($testimonial != null) {{ $testimonial->name }} @endif">
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="form-group">
                                <label>Slug<b class="text-danger">*</b></label>
                                <input type="text" name="slug" id="slug" class="form-control" required
                                    data-parsley-required-message="Enter Slug"
                                    value="@if ($testimonial != null) {{ $testimonial->slug }} @endif">
                            </div>
                        </div>
                        




                        <div class="col-lg-12">
                            <div class="form-group">
                                <label>Description<b class="text-danger">*</b></label>
                                <!--  -->
                                <textarea id="description" name="description" class="form-control description">
                                @if ($testimonial != null)
                                {{ $testimonial->description }}
                                @endif
                                </textarea>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="form-group">
                                <label>Schema Code</label>
                                <textarea name="schema_code" class="form-control" rows="5" placeholder="Enter Schema Code">
                                    @if ($testimonial != null)
                                    {{ $testimonial->schema_code }}
                                    @endif
                                </textarea>
                                <span class="text-info">Optional: Add JSON-LD or other schema markup for SEO.</span>
                            </div>
                        </div>



                        <div class="col-lg-6">
                            <div class="form-group">
                                <label>Image</label><br>
                                <input type="file" name="image" class="form-control"
                                    @if (empty($id)) required @endif data-role="file-image"
                                    data-preview="image-preview" data-parsley-trigger="change"
                                    data-parsley-fileextension="jpg,png,gif,jpeg,webp"
                                    data-parsley-fileextension-message="Only files with type jpg,png,gif,jpeg,webp are supported">
                                <span class="text-info mt-3 d-block mb-3">Upload image with dimension 1200x650</span>

                                <img id="image-preview" style="width:90px; height:90px; object-fit: cover;"
                                    class="img-fluid rounded-circle mt-2"
                                    src="@if ($testimonial != null) {{ $testimonial->blog_image }}@else{{ asset('admin-assets/assets/img/placeholder.jpg') }} @endif">

                                <div class="form-group mt-2">
                                    <label>Image ALT Text</label>
                                    <input type="text" name="image_alt" class="form-control"
                                        value="{{ $testimonial?->image_alt ?? '' }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label>Status</label>
                                <select name="active" class="form-control">
                                    <option <?= $testimonial != null && $testimonial->active == 1 ? 'selected' : '' ?>
                                        value="1">Active</option>
                                    <option <?= $testimonial != null && $testimonial->active == 0 ? 'selected' : '' ?>
                                        value="0">Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="card mb-2">
                            <div class="card-body">
                                <div class="row  d-flex justify-content-between align-items-center">
                                    <div class="col-md-12 form-group">
                                        <label>Meta Title<b class="text-danger"></b></label>
                                        <input type="text" name="meta_title" class="form-control jqv-input"
                                            data-jqv-required="true"
                                            value="@if ($testimonial != null) {{ $testimonial->meta_title }} @endif">
                                    </div>
                                    <div class="col-md-12 form-group">
                                        <label>Meta Keyword<b class="text-danger"></b></label>
                                        <input type="text" name="meta_keyword" class="form-control jqv-input"
                                            data-jqv-required="true"
                                            value="@if ($testimonial != null) {{ $testimonial->meta_keyword }} @endif">
                                    </div>
                                    <div class="col-md-12 form-group">
                                        <label>Meta Description<b class="text-danger"></b></label>
                                        <textarea type="text" name="meta_description" class="form-control jqv-input" rows="1" data-jqv-required="true">
@if ($testimonial != null)
{{ $testimonial->meta_description }}
@endif
</textarea>
                                    </div>
                                    <!--<div class="col-md-12 form-group d-none">-->
                                    <!--    <label>Slug <b class="text-danger">*</b></label>-->
                                    <!--    <input type="text" name="slug" id="slug" class="form-control jqv-input"-->
                                    <!--         value="{{ $slug ?? '' }}">-->
                                    <!--</div>-->

                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 mt-2">
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
            <div class="col-xs-12 col-sm-6">
            </div>
        </div>
    </div>
@stop
@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.2/jquery.rateyo.min.js"></script>
    <script>
    $(document).ready(function() {
        $('input[name="name"]').on('keyup', function() {
            let title = $(this).val();
            let slug = title.toLowerCase()
                            .replace(/[^a-z0-9\s-]/g, '')     
                            .replace(/\s+/g, '-')             
                            .replace(/-+/g, '-');             
            $('#slug').val(slug);
        });
    });

        App.initFormView();
        // $(document).ready(function() {
        //     if (!$("#cid").val()) {
        //         $(".b_img_div").removeClass("d-none");
        //     }
        // });
        // $(".parent_cat").change(function() {
        //     if (!$(this).val()) {
        //         $(".b_img_div").removeClass("d-none");
        //     } else {
        //         $(".b_img_div").addClass("d-none");
        //     }
        // });
        $('body').off('submit', '#admin-form');
        $('body').on('submit', '#admin-form', function(e) {
            e.preventDefault();
            tinymce.triggerSave();
            var $form = $(this);
            var formData = new FormData(this);

            App.loading(true);
            $form.find('button[type="submit"]')
                .text('Saving')
                .attr('disabled', true);



            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: $form.attr('action'),
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                timeout: 600000,
                dataType: 'json',
                success: function(res) {
                    App.loading(false);

                    if (res['status'] == 0) {
                        if (typeof res['errors'] !== 'undefined') {
                            var error_def = $.Deferred();
                            var error_index = 0;
                            jQuery.each(res['errors'], function(e_field, e_message) {
                                if (e_message != '') {
                                    $('[name="' + e_field + '"]').eq(0).addClass('is-invalid');
                                    $('<div class="invalid-feedback">' + e_message + '</div>')
                                        .insertAfter($('[name="' + e_field + '"]').eq(0));
                                    if (error_index == 0) {
                                        error_def.resolve();
                                    }
                                    error_index++;
                                }
                            });
                            error_def.done(function() {
                                var error = $form.find('.is-invalid').eq(0);
                                $('html, body').animate({
                                    scrollTop: (error.offset().top - 100),
                                }, 500);
                            });
                        } else {
                            var m = res['message'] ||
                                'Unable to save category. Please try again later.';
                            App.alert(m, 'Oops!');
                        }
                    } else {
                        App.alert(res['message'], 'Success!');
                        setTimeout(function() {
                            window.location.href = "{{ url('admin/blogs') }}";
                        }, 1500);

                    }

                    $form.find('button[type="submit"]')
                        .text('Save')
                        .attr('disabled', false);
                },
                error: function(e) {
                    App.loading(false);
                    $form.find('button[type="submit"]')
                        .text('Save')
                        .attr('disabled', false);
                    App.alert(e.responseText, 'Oops!');
                }
            });
        });
    </script>
    <script>
        $(function() {

            $("#rateYo").rateYo({
                starWidth: "30px",
                rating: $('#rating').val(),
                spacing: "5px",
                ratedFill: "#ed5636",
                halfStar: true,
                onChange: function(rating, rateYoInstance) {

                    $('#rating').val(rating);
                }
            });

        });
    </script>


    <script>
    $(document).ready(function() {
    tinymce.init({
        selector: 'textarea.description',
        inline: false,
        
        // Disable all CSS styling
        content_style: false,
        content_css: false,
        inline_styles: false,
        
        // Disable automatic formatting
        forced_root_block: 'p',
        convert_fonts_to_spans: false,
        keep_styles: false,
        invalid_styles: 'all',
        
        // Allow basic elements including heading tags, exclude spans and styling elements
        valid_elements: 'p,br,strong,em,u,b,i,ol,ul,li,a[href|target],img[src|alt],pre,code,blockquote,table,tr,td,th,h1,h2,h3,h4,h5,h6',
        invalid_elements: 'span,div,font,strike,center',
        valid_styles: {},
        
        // Add formatselect to toolbar for heading options
        plugins: [
            'advlist', 'autolink', 'link', 'image', 'lists', 'charmap', 'preview', 'anchor',
            'pagebreak', 'searchreplace', 'wordcount', 'visualblocks', 'code', 'fullscreen',
            'insertdatetime', 'media', 'table', 'emoticons', 'template', 'help'
        ],
        toolbar: 'undo redo | formatselect | bold italic | alignleft aligncenter alignright alignjustify | ' +
            'bullist numlist outdent indent | link image | print preview media fullscreen | ' +
            'forecolor backcolor emoticons | help | code',
        menubar: 'favs file edit view insert format tools table help',
        
        // Format options including headings
        block_formats: 'Paragraph=p; Heading 1=h1; Heading 2=h2; Heading 3=h3; Heading 4=h4; Heading 5=h5; Heading 6=h6',
        
        height: 500,
        relative_urls: false,
        remove_script_host: false,
        convert_urls: false,
        images_upload_url: '{{ route("admin.blogs.upload_image") }}',
        automatic_uploads: true,
        images_upload_credentials: true,
        file_picker_types: 'image',
        
        file_picker_callback: function(callback, value, meta) {
            if (meta.filetype === 'image') {
                const input = document.createElement('input');
                input.setAttribute('type', 'file');
                input.setAttribute('accept', 'image/*');
                input.onchange = function() {
                    const file = this.files[0];
                    const formData = new FormData();
                    formData.append('file', file);
                    formData.append('_token', '{{ csrf_token() }}');

                    fetch('{{ route("admin.blogs.upload_image") }}', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.location) {
                            callback(data.location);
                        } else {
                            alert('Image upload failed.');
                        }
                    })
                    .catch(error => {
                        console.error(error);
                        alert('Image upload failed.');
                    });
                };
                input.click();
            }
        },
        
        setup: function(editor) {
            // Clean OLD content when editor initializes
            editor.on('init', function() {
                var content = editor.getContent();
                var cleanContent = cleanBlogContent(content);
                if (content !== cleanContent) {
                    editor.setContent(cleanContent);
                }
            });
            
            // Clean content before saving/submitting
            editor.on('submit', function() {
                var content = editor.getContent();
                var cleanContent = cleanBlogContent(content);
                editor.setContent(cleanContent);
            });
            
            // Clean content on output
            editor.on('PostProcess', function(e) {
                if (e.content) {
                    e.content = cleanBlogContent(e.content);
                }
            });
            
            // Clean pasted content
            editor.on('PastePreProcess', function(e) {
                e.content = cleanBlogContent(e.content);
            });
            
            // Clean content when getting HTML
            editor.on('GetContent', function(e) {
                if (e.format === 'html') {
                    e.content = cleanBlogContent(e.content);
                }
            });
            
            // Code button functionality
            editor.ui.registry.addButton('code', {
                icon: 'sourcecode',
                tooltip: 'Insert Code',
                onAction: function(_) {
                    editor.windowManager.open({
                        title: 'Insert Code',
                        body: {
                            type: 'panel',
                            items: [{
                                type: 'textarea',
                                name: 'code',
                                label: 'Code',
                                multiline: true,
                                minHeight: 200
                            }]
                        },
                        buttons: [{
                            type: 'cancel',
                            text: 'Cancel'
                        }, {
                            type: 'submit',
                            text: 'Insert',
                            primary: true
                        }],
                        onSubmit: function(api) {
                            const code = api.getData().code;
                            editor.insertContent('<pre><code>' + code + '</code></pre>');
                            api.close();
                        }
                    });
                }
            });
        }
    });
    
    // Function to clean blog content (remove spans and all CSS but preserve headings)
    function cleanBlogContent(html) {
        if (!html) return '';
        
        return html
            // Remove all span tags but keep their content
            .replace(/<span[^>]*>(.*?)<\/span>/g, '$1')
            
            // Remove div tags but keep content (convert to paragraphs, but preserve if they contain headings)
            .replace(/<div[^>]*>([^<]*(?:<(?!\/?div[^>]*>)[^<]*)*)<\/div>/g, function(match, innerContent) {
                // Check if the div contains headings
                if (innerContent.match(/<h[1-6][^>]*>/)) {
                    return innerContent; // Keep content as is if it contains headings
                }
                return '<p>' + innerContent + '</p>'; // Convert to paragraph if no headings
            })
            
            // Remove all style attributes
            .replace(/ style="[^"]*"/g, '')
            
            // Remove all class attributes (except from headings if you want to preserve some classes)
            .replace(/ class="[^"]*"/g, '')
            
            // Remove all id attributes (except from headings if needed)
            .replace(/ id="[^"]*"/g, '')
            
            // Remove inline event handlers
            .replace(/ on\w+="[^"]*"/g, '')
            
            // Remove font tags but keep content
            .replace(/<font[^>]*>(.*?)<\/font>/g, '$1')
            
            // Remove center tags but keep content
            .replace(/<center[^>]*>(.*?)<\/center>/g, '$1')
            
            // Remove deprecated tags
            .replace(/<strike[^>]*>(.*?)<\/strike>/g, '<s>$1</s>')
            
            // Clean up heading tags - remove styles/classes but keep the headings
            .replace(/<(h[1-6])[^>]*>(.*?)<\/\1>/g, function(match, tag, content) {
                return '<' + tag + '>' + content + '</' + tag + '>';
            })
            
            // Remove empty paragraphs
            .replace(/<p[^>]*>(\s|&nbsp;)*<\/p>/g, '')
            
            // Remove empty headings
            .replace(/<h[1-6][^>]*>(\s|&nbsp;)*<\/h[1-6]>/g, '')
            
            // Remove multiple spaces
            .replace(/\s+/g, ' ')
            
            // Remove empty attributes from non-heading tags
            .replace(/<(\w+)([^>]*)>(.*?)<\/\1>/g, function(match, tag, attrs, content) {
                if (tag.match(/^h[1-6]$/)) {
                    // For headings, just remove empty attributes but keep the tag
                    var cleanAttrs = attrs.replace(/\s+\w+=""/g, '');
                    return '<' + tag + cleanAttrs + '>' + content + '</' + tag + '>';
                } else {
                    // For other tags, clean attributes
                    var cleanAttrs = attrs.replace(/\s+\w+="[^"]*"/g, '');
                    return '<' + tag + cleanAttrs + '>' + content + '</' + tag + '>';
                }
            })
            
            // Final cleanup of any remaining empty tags
            .replace(/<(\w+)[^>]*>\s*<\/\1>/g, '')
            
            // Trim the content
            .trim();
    }
    
    // Also clean content on form submission
    $('form').on('submit', function() {
        tinymce.triggerSave();
        $('textarea.description').each(function() {
            var content = $(this).val();
            var cleanContent = cleanBlogContent(content);
            $(this).val(cleanContent);
        });
    });
});



    // $(document).ready(function() {
    //     tinymce.init({
    //         selector: 'textarea.description',
    //         inline: false,
    //         content_style: false,
    //         content_css: false,
    //         inline_styles: false,
            
    //         // Disable automatic formatting
    //       forced_root_block: false,
    //       convert_fonts_to_spans: false,
    //       invalid_styles: 'all',
    //         plugins: [
    //             'advlist', 'autolink', 'link', 'image', 'lists', 'charmap', 'preview', 'anchor',
    //             'pagebreak', 'searchreplace', 'wordcount', 'visualblocks', 'code', 'fullscreen',
    //             'insertdatetime', 'media', 'table', 'emoticons', 'template', 'help'
    //         ],
    //         toolbar: 'undo redo | styles | bold italic | alignleft aligncenter alignright alignjustify | ' +
    //             'bullist numlist outdent indent | link image | print preview media fullscreen | ' +
    //             'forecolor backcolor emoticons | help',
    //         menubar: 'favs file edit view insert format tools table help',
    //         content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:16px }',
    //         height: 500,
    //         relative_urls: false,
    //         remove_script_host: false,
    //         convert_urls: false,
    //         images_upload_url: '{{ route("admin.blogs.upload_image") }}',
    //         automatic_uploads: true,
    //         images_upload_credentials: true,
    //         file_picker_types: 'image',
    //         file_picker_callback: function(callback, value, meta) {
    //             if (meta.filetype === 'image') {
    //                 const input = document.createElement('input');
    //                 input.setAttribute('type', 'file');
    //                 input.setAttribute('accept', 'image/*');
    //                 input.onchange = function() {
    //                     const file = this.files[0];
    //                     const formData = new FormData();
    //                     formData.append('file', file);
    //                     formData.append('_token', '{{ csrf_token() }}');

    //                     fetch('{{ route("admin.blogs.upload_image") }}', {
    //                         method: 'POST',
    //                         body: formData
    //                     })
    //                     .then(response => response.json())
    //                     .then(data => {
    //                         if (data.location) {
    //                             callback(data.location);
    //                         } else {
    //                             alert('Image upload failed.');
    //                         }
    //                     })
    //                     .catch(error => {
    //                         console.error(error);
    //                         alert('Image upload failed.');
    //                     });
    //                 };
    //                 input.click();
    //             }
    //         },
    //         setup: function(editor) {
    //             editor.ui.registry.addButton('code', {
    //                 icon: 'sourcecode',
    //                 tooltip: 'Insert Code',
    //                 onAction: function(_) {
    //                     editor.windowManager.open({
    //                         title: 'Insert Code',
    //                         body: {
    //                             type: 'panel',
    //                             items: [{
    //                                 type: 'textarea',
    //                                 name: 'code',
    //                                 label: 'Code',
    //                                 multiline: true,
    //                                 minHeight: 200
    //                             }]
    //                         },
    //                         buttons: [{
    //                             type: 'cancel',
    //                             text: 'Cancel'
    //                         }, {
    //                             type: 'submit',
    //                             text: 'Insert',
    //                             primary: true
    //                         }],
    //                         onSubmit: function(api) {
    //                             const code = api.getData().code;
    //                             editor.insertContent('<pre><code>' + code + '</code></pre>');
    //                             api.close();
    //                         }
    //                     });
    //                 }
    //             });
    //         }
    //     });
    // });
    </script>

@stop
