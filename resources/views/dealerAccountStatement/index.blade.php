<x-app-layout>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header card-header-icon card-header-theme">
                    <div class="card-icon">
                        <i class="material-icons">perm_identity</i>
                    </div>
                    <h4 class="card-title ">Delaer Account Statement
                        <span class="">
                            <div class="btn-group header-frm-btn">
                                @if(auth()->user()->can(['dealer_account_statement_download']))
                                <form method="POST" action="{{ URL::to('dealer_account_statement/download') }}" class="form-horizontal">
                                    @csrf
                                    <div class="d-flex flex-wrap flex-row">
                                        {{--<div class="p-2" style="width:250px;">
                                            <div class="input_Section">
                                                <select name="fyear" id="fyear" class="form-control select2">
                                                    <option value="">Select Year</option>
                                                    @foreach($fYears as $fYear)
                                                    <option value="{!! $fYear !!}">{!! $fYear !!}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>--}}
                                        <div class="p-2" style="width:250px;">
                                            <div class="input_section">
                                                <select class="form-control select2" name="customerid" id="customerid" required>
                                                    <option value="" disabled>Select Customer</option>
                                                </select>
                                                @if($errors->has('customerid'))
                                                <div class="invalid-feedback">
                                                    {{ $errors->first('customerid') }}
                                                </div>
                                                @endif
                                            </div>
                                        </div>


                                        <div class="p-2" style="width:160px;"><input type="text" class="form-control datepicker" id="start_date" name="start_date" placeholder="Start Date" autocomplete="off" required></div>
                                        <div class="p-2" style="width:160px;"><input type="text" class="form-control datepicker" id="end_date" name="end_date" placeholder="End Date" autocomplete="off" required></div>
                                        <!-- <div class="p-2"><button name="download" value="excel" class="btn btn-just-icon btn-theme" title="{!!  trans('panel.global.download') !!} Damage Entries"><i class="material-icons">excel</i></button></div> -->
                                        <div class="p-2"><button name="download" value="pdf" class="btn btn-just-icon btn-theme" title="{!!  trans('panel.global.download') !!} PDF"><i class="material-icons">picture_as_pdf</i></button></div>

                                    </div>
                                </form>
                                @endif
                                <div class="next-btn">
                                    @if(auth()->user()->can(['dealer_account_statement_upload']))
                                    <form action="{{ URL::to('dealer_account_statement_upload') }}" class="form-horizontal" method="post" enctype="multipart/form-data">
                                        {{ csrf_field() }}
                                        <div class="d-flex">
                                            <div class="fileinput-new text-center" data-provides="fileinput">
                                                <span class="btn btn-just-icon btn-theme btn-file">
                                                    <span class="fileinput-new"><i class="material-icons">attach_file</i></span>
                                                    <span class="fileinput-exists">Change</span>
                                                    <input type="hidden">
                                                    <input type="file" name="import_file" required accept=".xls,.xlsx" />
                                                </span>
                                            </div>
                                            <div class="input-group-append">
                                                <button class="btn btn-just-icon btn-theme" title="{!!  trans('panel.global.upload') !!} Dealer Account Statement">
                                                    <i class="material-icons">cloud_upload</i>
                                                    <div class="ripple-container"></div>
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                    @endif
                                    @if(auth()->user()->can(['dealer_account_statement_template']))
                                    <a href="{{ URL::to('dealer_account_statement_template') }}" class="btn btn-just-icon btn-theme" title="{!!  trans('panel.global.template') !!} Manual Transaction"><i class="material-icons">text_snippet</i></a>
                                    @endif
                                </div>
                            </div>
                        </span>
                    </h4>
                </div>

                <div class="card-body">
                    @if(count($errors) > 0)
                    <div class="alert alert-danger">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <i class="material-icons">close</i>
                        </button>
                        <span>
                            @foreach($errors->all() as $error)
                            <li>{{$error}}</li>
                            @endforeach
                        </span>
                    </div>
                    @endif
                    @if(session('message_success'))
                    <div class="alert alert-success">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <i class="material-icons">close</i>
                        </button>
                        <span>
                            {{ session('message_success') }}
                        </span>
                    </div>
                    @endif
                    @if(session('message_danger'))
                    <div class="alert alert-info">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <i class="material-icons">close</i>
                        </button>
                        <span>
                            {{ session('message_danger') }}
                        </span>
                    </div>
                    @endif
                    <div class="alert " style="display: none;">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <i class="material-icons">close</i>
                        </button>
                        <span class="message"></span>
                    </div>

                    <div class="table-responsive">
                        <table id="getAccountStatement" class="table table-striped- table-bordered table-hover table-checkable no-wrap">
                            <thead class=" text-primary">
                                <th>Branch</th>
                                <th>Delaer name</th>
                                <th>Info</th>
                                <th>A/C</th>
                                <th>Serial</th>
                                <th>Date</th>
                                <th>Code</th>
                                <th>Name</th>
                                <th>BillNo</th>
                                <th>Bill Date</th>
                                <th>Cheque</th>
                                <th>Debit</th>
                                <th>Credit</th>
                                <th>Balance</th>
                                <th>D/C</th>
                                <th>Narration</th>
                                <th>Adjusted Bill No</th>
                                <th>Adjusted Bill Date</th>
                                <th>Adj. Amount</th>
                                <th>Num</th>
                                <th>Created Date</th>
                                <th>Sno</th>
                                <th>User ID</th>
                                <th>opening amount</th>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <script src="{{ url('/').'/'.asset('assets/js/jquery.custom.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/4.1.1/crypto-js.min.js"></script>
    <link rel="stylesheet" href="{{ url('/').'/'.asset('lightboxx/css/lightbox.min.css') }}">

    <script type="text/javascript">
        $(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var table = $('#getAccountStatement').DataTable({
                processing: true,
                serverSide: true,
                columnDefs: [{
                    className: 'control',
                    orderable: false,
                    targets: -1
                }],
                "order": [
                    [0, 'desc']
                ],
                "retrieve": true,
                ajax: {
                    url: "{{ route('dealer_account_statement') }}",
                    data: function(d) {
                        d.executive_id = $('#executive_id').val(),
                            d.start_date = $('#start_date').val(),
                            d.end_date = $('#end_date').val(),
                            d.parent_id = $('#parent_id').val()
                    }
                },
                columns: [{
                        data: 'branch.branch_name',
                        name: 'branch.branch_name',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'customer.name',
                        name: 'customer.name',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'info',
                        name: 'info',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'a_c',
                        name: 'a_c',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'serial',
                        name: 'serial',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'date',
                        name: 'date',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'code',
                        name: 'code',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'name',
                        name: 'name',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'billno',
                        name: 'billno',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'bill_date',
                        name: 'bill_date',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'cheque',
                        name: 'cheque',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'debit',
                        name: 'debit',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'credit',
                        name: 'credit',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'balance',
                        name: 'balance',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'd_c',
                        name: 'd_c',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'narration',
                        name: 'narration',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'adjusted_bill_no',
                        name: 'adjusted_bill_no',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'adjusted_bill_date',
                        name: 'adjusted_bill_date',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'adj_amount',
                        name: 'adj_amount',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'num',
                        name: 'num',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'created_date',
                        name: 'created_date',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'sno',
                        name: 'sno',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'user_id',
                        name: 'user_id',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'opening_amount',
                        name: 'opening_amount',
                        orderable: false,
                        searchable: false
                    },
                ]
            });

            $('#executive_id').change(function() {
                table.draw();
            });
            $('#division_id').change(function() {
                table.draw();
            });
            $('#end_date').change(function() {
                table.draw();
            });
            $('#start_date').change(function() {
                var selectedStartDate = $('#start_date').datepicker('getDate');
                $('#end_date').datepicker("option", "minDate", selectedStartDate);
                table.draw();
            });
            $('#active').change(function() {
                table.draw();
            });
            $('#parent_id').change(function() {
                table.draw();
            });
            $('#created_by').change(function() {
                table.draw();
            });
            $('#state_id').change(function() {
                table.draw();
            });
            $('#city_id').change(function() {
                table.draw();
            });
            $('#customertype').change(function() {
                table.draw();
            });
            $('#branch_id').change(function() {
                table.draw();
            });
        });

        $(document).ready(function() {
            setTimeout(() => {
                var $customerSelect = $('#customerid').select2({
                    placeholder: 'Customer',
                    multiple: false,
                    allowClear: true,
                    ajax: {
                        url: "{{ route('getCustomerDataSelect') }}",
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                term: params.term || '',
                                page: params.page || 1
                            }
                        },
                        cache: true
                    }
                });
            }, 1000);
        })
    </script>

</x-app-layout>