@extends('admin.template.layout')

@section('header')
<script src="https://cdn.jsdelivr.net/npm/tinymce@5.9.1/tinymce.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<style>

/* Create a custom checkbox */
.checkmark {
    position: absolute;
    top: 0;
    left: 30px;
    height: 25px;
    width: 25px;
    background-color: #eee;
}

/* On mouse-over, add a grey background color */
.container:hover input ~ .checkmark {
    background-color: #ccc;
}

/* When the checkbox is checked, add a blue background */
.container input:checked ~ .checkmark {
    background-color: #FFC087;
}

/* Create the checkmark/indicator (hidden when not checked) */
.checkmark:after {
    content: "";
    position: absolute;
    display: none;
}

/* Show the checkmark when checked */
.container input:checked ~ .checkmark:after {
    display: block;
}

/* Style the checkmark/indicator */
.container .checkmark:after {
    left: 9px;
    top: 5px;
    width: 5px;
    height: 10px;
    border: solid #000;
    border-width: 0 2.5px 2.5px 0;
    -webkit-transform: rotate(45deg);
    -ms-transform: rotate(45deg);
    transform: rotate(45deg);
}
</style>
   
@stop
@section('content')
    <div class="card mb-5">
        <div class="card-body">
            <div class="">
              <form method="post" id="admin-form-ocasion" action="{{ url('admin/save_freshflower') }}" enctype="multipart/form-data" data-parsley-validate="true">
                    @csrf
                    <input type="hidden" name="id" id="cid" value="{{ $id }}">
                    <div class="row">

                        {{-- Title --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Title<b class="text-danger">*</b></label>
                                <input type="text" name="name" class="form-control" required
                                    data-parsley-required-message="Enter Title" value="{{ $name }}">
                            </div>
                        </div>

                        {{-- Meta Title --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Meta Title</label>
                                <input type="text" name="meta_title" class="form-control" value="{{ $meta_title ?? '' }}">
                            </div>
                        </div>

                        {{-- Meta Description --}}
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Meta Description</label>
                                <textarea name="meta_description" class="form-control" rows="3">{{ $meta_description ?? '' }}</textarea>
                            </div>
                        </div>

                        {{-- Meta Keywords --}}
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Meta Keywords</label>
                                <input type="text" name="meta_keywords" class="form-control" value="{{ $meta_keywords ?? '' }}">
                            </div>
                        </div>

                        {{-- Image --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Image</label><br>
                                <img id="image-preview" style="width:100px; height:90px;" class="img-responsive"
                                    @if ($image) src="{{ asset($image) }}" @endif>
                                <br><br>
                                <input type="file" name="image" class="form-control" data-role="file-image" data-preview="image-preview" 
                                    data-parsley-fileextension="webp" data-parsley-fileextension-message="Only .webp files are supported">
                            </div>
                        </div>

                        {{-- Banner Image --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Banner Image</label><br>
                                <img id="image-preview-b" style="width:300px; height:93px;" class="img-responsive"
                                    @if ($banner_image) src="{{ asset($banner_image) }}" @endif>
                                <br><br>
                                <input type="file" name="banner_image" class="form-control" onclick="this.value=null;" 
                                    data-role="file-image" data-preview="image-preview-b" 
                                    data-parsley-fileextension="webp" data-parsley-fileextension-message="Only .webp files are supported">
                            </div>
                        </div>

                        {{-- Custom URL --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Custom URL (Slug)<b class="text-danger">*</b></label>
                                <input type="text" name="slug" class="form-control" value="{{ $slug ?? '' }}" required data-parsley-required-message="Enter custom URL">
                                <small class="text-muted">Example: birthday-flowers</small>
                            </div>
                        </div>

                        {{-- Status --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Status</label>
                                <select name="active" class="form-control">
                                    <option value="1" {{ $active == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ $active == 0 ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                        </div>

                        {{-- Short Description --}}
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Short Description</label>
                                <textarea name="short_description" class="form-control description" rows="3">{{ $short_description ?? '' }}</textarea>
                            </div>
                        </div>

                        {{-- Page Description --}}
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Page Description</label>
                                <textarea name="page_description" class="form-control description" rows="6">{{ $page_description ?? '' }}</textarea>
                            </div>
                        </div>

                        {{-- Schema Code --}}
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Schema Code</label>
                                <textarea name="schema_code" class="form-control" rows="5">{{ $schema_code ?? '' }}</textarea>
                            </div>
                        </div>

                        <div class="col-md-12 mt-2">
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
    <script>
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
        $("#activity-id").change(function(){
            $(".parent_cat").attr('disabled','');
            html = '<option value="">None</option>';
            $(".parent_cat").html(html);
            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: $(this).data('url'),
                data: {
                    "activity_id" :$(this).val(),
                    "_token": "{{ csrf_token() }}"
                },
                dataType: 'json',
                success: function(res) {
                    if(res['status'] == '1'){
                        $(".parent_cat").html(res['cat_view']);
                        $(".parent_cat").removeAttr('disabled');
                    }
                },
                error: function(e) {
                    App.alert(e.responseText, 'Oops!');
                }
            });
        })
        $('body').off('submit', '#admin-form-ocasion');
        $('body').on('submit', '#admin-form-ocasion', function(e) {
            e.preventDefault();
            var $form = $(this);
            var formData = new FormData(this);

            App.loading(true);
            $form.find('button[type="submit"]')
                .text('Saving')
                .attr('disabled', true);

            var parent_tree = $('option:selected', "#parent_id").attr('data-tree');
            formData.append("parent_tree", parent_tree);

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
                                setTimeout(function(){
                                    window.location.href ="{{ url('admin/freshflower') }}";
                                },1500);
                       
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

    $('#parent-category').on('change', function () {
        const selectedValue = $(this).val();
        if (selectedValue) {
            $('#main-category-wrapper').hide(); 
        } else {
            $('#main-category-wrapper').show(); 
        }
    });

    // Trigger the logic on page load
    $(document).ready(function () {
        $('#parent-category').trigger('change');
    });
</script>

<script>
$(document).ready(function () {
    tinymce.init({
        selector: 'textarea.description', // only page_description textarea
        plugins: [
            'advlist autolink link image lists charmap preview anchor pagebreak',
            'searchreplace wordcount visualblocks code fullscreen insertdatetime media',
            'table emoticons template help'
        ],
        toolbar: 'undo redo | styles | bold italic underline | alignleft aligncenter alignright alignjustify | ' +
                 'bullist numlist outdent indent | link image media | code fullscreen preview | ' +
                 'forecolor backcolor emoticons help',
        menubar: 'file edit view insert format tools table help',
        content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:16px }',
        link_auto_convert_url: false,
        remove_script_host: false,
        auto_cleanup_word: false,
        relative_urls: false,
        convert_urls: false,
        verify_html: false,
        height: 300,
        setup: function (editor) {
            // Add a custom "Insert Code" button
            editor.ui.registry.addButton('insertcode', {
                icon: 'sourcecode',
                tooltip: 'Insert Code Block',
                onAction: function (_) {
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
                        buttons: [
                            { type: 'cancel', text: 'Cancel' },
                            { type: 'submit', text: 'Insert', primary: true }
                        ],
                        onSubmit: function (api) {
                            var code = api.getData().code;
                            editor.insertContent('<pre><code>' + code + '</code></pre>');
                            api.close();
                        }
                    });
                }
            });
        }
    });
});
$(document).ready(function() {
    let $slugInput = $('input[name="slug"]');
    let $nameInput = $('input[name="name"]');

    let userEditedSlug = $slugInput.val().trim().length > 0; // true if slug has value initially

    $slugInput.on('input', function() {
        userEditedSlug = $(this).val().trim().length > 0;
    });

    $nameInput.on('keyup', function() {
        if (!userEditedSlug) {
            let name = $(this).val();
            let slug = name.toLowerCase()
                           .trim()
                           .replace(/\s+/g, '-')        // spaces to dash
                           .replace(/[^\w\-]+/g, '')    // remove non-word chars
                           .replace(/\-\-+/g, '-')      // collapse multiple dashes
                           .replace(/^-+/, '')          // trim starting dash
                           .replace(/-+$/, '');         // trim ending dash
            $slugInput.val(slug);
        }
    });
});



</script>

@stop
