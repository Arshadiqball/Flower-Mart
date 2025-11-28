@extends('admin.template.layout')
@section('header')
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
            
                <form method="post" id="admin-form" action="{{ url('admin/save_areas') }}" enctype="multipart/form-data"
                    data-parsley-validate="true">
                    <input type="hidden" name="id" id="cid" value="{{ $id }}">
                    @csrf()
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <div class="form-group">
                                <label>Name<b class="text-danger">*</b></label>
                                <input type="text" name="name" class="form-control" required data-parsley-required-message="Enter Name" value="{{ $name }}">
                            </div>
                        </div>
                        <div class="col-md-6 mb-2">
                            <div class="form-group">
                                <label>Country<b class="text-danger">*</b></label>
                                <select name="country_id" class="form-control" required
                                data-parsley-required-message="Select Country" data-role="country-change" data-input-city="country-city-id">
                                    <option value="">Select</option>
                                    @foreach ($countries as $cnt)
                                        <option <?= $country_id == $cnt->id ? 'selected' : '' ?> value="{{ $cnt->id }}">
                                            {{ $cnt->name }}</option>
                                    @endforeach;
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6 mb-2" >
                            <div class="form-group">
                                <label>City<b class="text-danger">*</b></label>
                                <select name="city_id" class="form-control"  required
                                data-parsley-required-message="Select City" id="country-city-id">
                                    <option value="">Select</option>
                                    @foreach ($cities as $st)
                                    <option <?= $city_id == $st->id ? 'selected' : '' ?> value="{{ $st->id }}">
                                        {{ $st->name }}</option>
                                @endforeach;
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6 mb-2">
                            <div class="form-group">
                                <label>Status</label>
                                <select name="active" class="form-control">
                                    <option <?= $active == 1 ? 'selected' : '' ?> value="1">Active</option>
                                    <option <?= $active == 0 ? 'selected' : '' ?> value="0">Inactive</option>
                                </select>
                            </div>
                        </div>
                         <div class="col-md-6 mb-2">
                            <div class="form-group">
                                <label>Shipping Price</label>
                                <input type="number" step="0.01" name="shipping_price" class="form-control" 
                                    value="{{ $shipping_price ?? 0 }}">
                            </div>
                        </div>
                        <div class="col-md-6 mb-2">
                            <div class="form-group">
                                <label>Free Shipping Amount Limit</label>
                                <input type="number" step="0.01" name="free_shipping_limit" 
                                    class="form-control"
                                    value="{{ $free_shipping_limit ?? 0 }}">
                                <small class="text-muted">Orders above this amount will get free shipping.</small>
                            </div>
                        </div>

                        
                         <div class="col-lg-6">
                            <label class="container ml-5">Free Shipping
                                <input hidden="" name="is_free_shipping" type="checkbox" value="1" @if(!empty($is_free_shipping)) @if($is_free_shipping == 1) checked @endif @endif data-parsley-multiple="is_free_shipping">
                                <span class="checkmark"></span>
                            </label>
                           
                        </div>
                        

                       

                        <div class="col-md-12">
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            <div class="col-xs-12 col-sm-6">
            </div>
        </div>
    </div>
@stop
@section('script')
    <script>
        App.initFormView();
        $('body').off('submit', '#admin-form');
        $('body').on('submit', '#admin-form', function(e) {
            e.preventDefault();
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
                            var m = res['message'];
                            App.alert(m, 'Oops!');
                        }
                    } else {
                        App.alert(res['message'], 'Success!');
                                setTimeout(function(){
                                    window.location.href = "{{url('/admin/areas')}}";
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
    </script>
@stop
