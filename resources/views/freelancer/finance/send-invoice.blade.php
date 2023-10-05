@extends('layouts.user_profile_app')

@section('content')
    <section id="breadcrum" class="breadcrum">
        <div class="breadcrum-sitemap">
            <div class="container">
                <div class="row">
                    <ul>
                        <li><a href="/">Home</a></li>
                        <li><a href="/freelancer/dashboard">My Dashboard</a></li>
                        <li><a href="/freelancer/finance">Finance</a></li>
                        <li><a href="#">Send Invoice</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="breadcrum-title">
            <div class="container">
                <div class="row">
                    <div class="set-icon registration-icon">
                        <i class="glyphicon glyphicon-edit" aria-hidden="true"></i>
                    </div>
                    <div class="set-title">
                        <h3>Send invoice</h3>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div id="primary-content" class="main-content register">
        <div class="container">
            <div class="row">
                <div class="white-bg contents">
                    @if ($income_record->invoice_id)
                        <div class="alert alert-warning alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                            <h4><i class="icon fa fa-warning"></i> Alert!</h4>Invoice already generated!
                        </div>
                    @else
                        <section class="add_item send_invoice pb30 text-left">
                            <div class="col-md-12 pad0">
                                <div class="text-capitalize finance-page-head text-center">Send invoice</div>
                            </div>
                            <div class="col-md-12 pad0"></div>
                            <div class="col-md-12 pad0">
                                <form id='invoice_form' action="/freelancer/save-send-invoice" method="POST">
                                    <input type="hidden" name="income_id" value="{{ $income_record->id }}" style="display: none;" hidden>
                                    <input type="hidden" name="job_id" value="{{ $income_record->job_id }}" style="display: none;" hidden>
                                    <input type="hidden" name="job_date" value="{{ $income_record->job_date }}" style="display: none;" hidden>
                                    <input type="hidden" name="job_rate" value="{{ $income_record->job_rate }}" style="display: none;" hidden>
                                    @csrf
                                    @method('POST')
                                    <section class="add_item_form form-inline">
                                        <div class="col-md-12" id="form-div">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <div class="col-md-4 information-tile text-right"><a href="javascript:void(0);" title="Click here for your information" data-toggle="collapse" data-target="#yourinfo"><i
                                                               class="fa fa-info-circle" aria-hidden="true"></i>Your information</a></div>
                                                    <div class="col-md-7"></div>
                                                </div>
                                            </div>
                                            <div id="yourinfo" class="collapse">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <div class="col-md-4"><label for="exampleInputPassword1">Your name</label></div>
                                                        <div class="col-md-7">
                                                            <input type="hidden" class="form-control" name="your_email" id="your_email" value="{{ $user_invoice_data['email'] }}" readonly />
                                                            <input type="text" class="form-control" name="your_name" id="your_name" value="{{ $user_invoice_data['name'] }}" readonly required />
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <div class="col-md-4"><label for="exampleInputPassword1">Your address</label></div>
                                                        <div class="col-md-7">
                                                            <textarea class="form-control" placeholder="Address" name="your_address" id="your_address" required readonly>{{ $user_invoice_data['address'] }}</textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <div class="col-md-4"><label for="exampleInputPassword1">Your contact No.</label></div>
                                                        <div class="col-md-7">
                                                            <input type="text" class="form-control" name="your_contact" id="your_contact" placeholder="Contact Number" value="{{ $user_invoice_data['contact_no'] }}" required readonly />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <div class="col-md-4"><label for="exampleInputPassword1">Supplier store Name <i class="fa fa-asterisk required-stars" aria-hidden="true"></i></label></div>
                                                        <div class="col-md-7" id="searchfield">
                                                            <input type="text" id="autocomplete" name="supplier_store" class="form-control" placeholder="Store Name" required value="" autocomplete="off" />
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <input type="hidden" id="supplier_id" name="supplier_id" value="" />
                                                    <div class="form-group">
                                                        <div class="col-md-4"><label for="exampleInputPassword1">Supplier name <i class="fa fa-asterisk required-stars" aria-hidden="true"></i></label></div>
                                                        <div class="col-md-7" id="supplier_name_text">
                                                            <input type="text" id="supplier_name" name="supplier_name" class="form-control" placeholder="Name" required value="" />
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <div class="col-md-4"><label for="exampleInputPassword1">Supplier email id <i class="fa fa-asterisk required-stars" aria-hidden="true"></i></label></div>
                                                        <div class="col-md-7">
                                                            <input type="email" id="supplier_email" name="supplier_email" class="form-control" placeholder="Email" required value="" />
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <div class="col-md-4"><label for="exampleInputPassword1">Supplier address 1</label></div>
                                                        <div class="col-md-7">

                                                            <input type="text" id="supplier_address" name="supplier_address" class="form-control" placeholder="Address" value="" />
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <div class="col-md-4"><label for="exampleInputPassword1">Supplier address 2</label></div>
                                                        <div class="col-md-7">

                                                            <input type="text" id="supplier_address2" name="supplier_address2" class="form-control" placeholder="Address" value="" />
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <div class="col-md-4"><label for="exampleInputPassword1">Town </label></div>
                                                        <div class="col-md-7">
                                                            <input type="text" id="supplier_town" name="supplier_town" class="form-control" placeholder="Town" value="" />
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <div class="col-md-4"><label for="exampleInputPassword1">County </label></div>
                                                        <div class="col-md-7">
                                                            <input type="text" id="supplier_country" name="supplier_country" class="form-control" placeholder="Country" value="" />
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <div class="col-md-4"><label for="exampleInputPassword1">Postcode </label></div>
                                                        <div class="col-md-7">
                                                            <input type="text" id="supplier_postcode" name="supplier_postcode" class="form-control" placeholder="Postcode" value="" />
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <div class="col-md-4"><label for="exampleInputPassword1">Your bank account name </label><i class="fa fa-asterisk required-stars" aria-hidden="true"></i></div>
                                                        <div class="col-md-7">
                                                            <input id="acc-name" name="acc_name" type="text" value="{{ $user_invoice_data['acccount_name'] }}" placeholder="Enter account name" class="form-control" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <div class="col-md-4"><label for="exampleInputPassword1">Your bank account number </label><i class="fa fa-asterisk required-stars" aria-hidden="true"></i></div>
                                                        <div class="col-md-7">
                                                            <input id="acc-number" name="acc_number" type="number" minlength="8" maxlength="8" value="{{ $user_invoice_data['acccount_number'] }}" placeholder="00000000"
                                                                   class="form-control" required>
                                                            <div id="acc_number_error"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <div class="col-md-4"><label for="exampleInputPassword1">Your bank account sort code </label><i class="fa fa-asterisk required-stars" aria-hidden="true"></i></div>
                                                        <div class="col-md-7">
                                                            <input id="acc-sort-code" name="acc_sort_code" type="text" value="{{ $user_invoice_data['acccount_sort_code'] }}" placeholder="XX-XX-XX" class="form-control" required>
                                                            <div id="acc_sort_code_error"></div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-12" id="template-div">
                                                    <div class="form-group">
                                                        <div class="col-md-4"><label for="exampleInputPassword1">Select invoice template</label></div>
                                                        <div class="col-md-7">
                                                            <div class="input-group col-md-12 d-flex" style="display: flex">
                                                                <select class="form-control" name="template-choice" id="template-choice" required>
                                                                    <option value="invoice1" selected>Invoice Template One</option>
                                                                    <option value="invoice2">Invoice Template Two</option>
                                                                </select>
                                                                <span class="input-group-btn">
                                                                    <button type="button" id="change-preview-btn" class="btn btn-info btn-flat">Change & Preview</button>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div id="preview-div" class="mt-4 mb-4"></div>
                                                </div>

                                                <div class="col-md-12">
                                                    <div class="col-md-4"></div>
                                                    <div class="col-md-7">
                                                        <div class="form-group text-center" style="margin-top: 20px;">
                                                            <button type="submit" name="preview_btn" value="preview" class="read-common-btn generated_btn pull-right">Send Invoice</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </section>
                                </form>
                            </div>
                        </section>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {
            /* Injecting supplier data */
            const suppliers = @json($suppliers);
            const supplierObject = [];
            suppliers.forEach(s => {
                let o = {
                    label: s.store_name,
                    value: s.store_name,
                    data: s
                };
                supplierObject.push(o);
            });

            $("#autocomplete").autocomplete({
                    minLength: 0,
                    source: supplierObject,
                    select: function(event, ui) {
                        var selectedSupplier = ui.item.data;
                        $('#supplier_name').val(selectedSupplier.name);
                        $('#supplier_id').val(selectedSupplier.id);
                        $('#supplier_email').val(selectedSupplier.email);
                        $('#supplier_address').val(selectedSupplier.address);
                        $('#supplier_address2').val(selectedSupplier.second_address);
                        $('#supplier_town').val(selectedSupplier.town);
                        $('#supplier_country').val(selectedSupplier.country);
                        $('#supplier_postcode').val(selectedSupplier.postcode);
                    },
                })
                .data("ui-autocomplete")._renderItem = function(ul, item) {
                    console.log(item);
                    return $("<li>")
                        .append("<a>" + item.data.name + "</a>")
                        .appendTo(ul);
                };

        });


        $('form#invoice_form').submit(function() {
            if ($('input#acc-number').val().length !== 8 || $('input#acc-sort-code').val().length !== 8) {
                if ($('input#acc-number').val().length !== 8) {
                    $('#acc_number_error').html(
                        '<div id="user_error" class="css_error">Please Enter Valid Account No .</div>');
                } else {
                    $('#acc_number_error').html('');
                };
                if ($('input#acc-sort-code').val().length !== 8) {
                    $('#acc_sort_code_error').html(
                        '<div id="user_error" class="css_error">Please Enter Valid Sort Code .</div>');
                } else {
                    $('#acc_sort_code_error').html('');
                };
                alert($('input#acc-number').val().length);
                alert($('input#acc-sort-code').val().length);

                return false;
            }

        });
        $('input#acc-number').keydown(function(e) {
            var key = e.charCode || e.keyCode || 0;
            if ($(this).val().length === 8 && key != 8) {
                return false;
            }
        });

        $('#acc-sort-code').keydown(function(e) {
            var key = e.charCode || e.keyCode || 0;
            $acc_sort_code = $(this);

            // Auto-format- do not expose the mask as the user begins to type
            if (key !== 8 && key !== 9) {
                if ($acc_sort_code.val().length === 2) {
                    $acc_sort_code.val($acc_sort_code.val() + '-');
                }
                if ($acc_sort_code.val().length === 5) {
                    $acc_sort_code.val($acc_sort_code.val() + '-');
                }
                if ($acc_sort_code.val().length === 8) {
                    return false;
                }
            }

            // Allow numeric (and tab, backspace, delete) keys only
            return (key == 8 || key == 9 || key == 46 || (key >= 48 && key <= 57) || (key >= 96 && key <= 105));
        }).bind('focus click', function() {
            $acc_sort_code = $(this);

            if ($acc_sort_code.val().length === 0) {
                //$acc_sort_code.val('(');
            } else {
                var val = $acc_sort_code.val();
                $acc_sort_code.val('').val(val); // Ensure cursor remains at the end
            }
        }).blur(function() {
            $acc_sort_code = $(this);

            if ($acc_sort_code.val() === '(') {
                $acc_sort_code.val('');
            }
        });

        $("#change-preview-btn").click(function() {
            let form = document.getElementById("invoice_form");
            if (form.checkValidity() == false) {
                form.reportValidity();
                return;
            }

            $.ajax({
                url: '/ajax/get-invoice-template',
                type: 'POST',
                headers: {
                    "X-CSRF-TOKEN": document.querySelector("meta[name='csrf-token']").content,
                },
                data: $(form).serialize(),
                success: function(result) {
                    if (result.success) {
                        $("#preview-div").html(result.html);
                    } else {
                        alert(result.message)
                    }
                    console.log(result);
                }
            });

        });
    </script>
@endpush
