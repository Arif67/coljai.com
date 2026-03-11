@extends('backEnd.layouts.master')
@section('title','Dashboard')
@section('css')
<!-- Plugins css -->
<link href="{{asset('backEnd/')}}/assets/libs/flatpickr/flatpickr.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('backEnd/')}}/assets/libs/selectize/css/selectize.bootstrap3.css" rel="stylesheet"
    type="text/css" />

@endsection
@section('content')
<!-- Start Content-->
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">Dashboard</h4>
            </div>
        </div>
    </div>

<div class="row g-3">
    @php
        $cards = [
            ['title'=>'Total Orders', 'count'=>$total_order_count, 'amount'=>$total_order_amount,
                'icon'=>'fe-shopping-cart', 'color'=>'#0EA2AC', 'icon_bg'=>'#ffffff',
                'link'=>route('admin.orders',['slug'=>'all'])
            ],
              ['title'=>"Today's Orders", 'count'=>$today_order_count, 'amount'=>$today_order_amount,
                'icon'=>'fe-shopping-bag', 'color'=>'#0f821d', 'icon_bg'=>'#ffffff',
                'link'=>null
            ],
            ['title'=>'Pending Orders', 'count'=>$pending_count, 'amount'=>$pending_amount,
                'icon'=>'fe-clock', 'color'=>'#2DAC37', 'icon_bg'=>'#ffffff',
                'link'=>route('admin.orders',['slug'=>'pending'])
            ],
            ['title'=>'On Hold', 'count'=>$on_hold_count, 'amount'=>$on_hold_amount,
                'icon'=>'fe-pause', 'color'=>'#133F5C', 'icon_bg'=>'#ffffff',
                'link'=>route('admin.orders',['slug'=>'on-hold'])
            ],
            ['title'=>'Returned', 'count'=>$cancelled_count, 'amount'=>$cancelled_amount,
                'icon'=>'fe-rotate-ccw', 'color'=>'#EA5E5D', 'icon_bg'=>'#ffffff',
                'link'=>route('admin.orders',['slug'=>'cancelled'])
            ],
            ['title'=>'Delivered', 'count'=>$completed_count, 'amount'=>$completed_amount,
                'icon'=>'fe-truck', 'color'=>'#EA3E5D', 'icon_bg'=>'#ffffff',
                'link'=>route('admin.orders',['slug'=>'completed'])
            ],
            ['title'=>'In Courier', 'count'=>$in_courier_count, 'amount'=>$in_courier_amount,
                'icon'=>'fe-map-pin', 'color'=>'#ee0979', 'icon_bg'=>'#ffffff',
                'link'=>route('admin.orders',['slug'=>'in-courier'])
            ],
            ['title'=>"Didn't Receive Call", 'count'=>$didnt_receive_count, 'amount'=>$didnt_receive_amount,
                'icon'=>'fe-phone-missed', 'color'=>'#033587', 'icon_bg'=>'#ffffff',
                'link'=>route('admin.orders',['slug'=>'didnt-receive-call'])
            ],
          
            ['title'=>'Products', 'count'=>$total_product, 'amount'=>null,
                'icon'=>'fe-database', 'color'=>'#00a160', 'icon_bg'=>'#ffffff',
                'link'=>route('products.index')
            ],
            ['title'=>'Customers', 'count'=>$total_customer, 'amount'=>null,
                'icon'=>'fe-user', 'color'=>'#ee0979', 'icon_bg'=>'#ffffff',
                'link'=>null
            ]
        ];
    @endphp

    @foreach($cards as $card)
        <div class="col-md-6 col-xl-3">
            @if($card['link'])
            <a href="{{ $card['link'] }}" class="text-decoration-none">
            @endif
                <div class="card border-0 shadow-sm" 
                     style="background: {{ $card['color'] }}; border-radius:20px; transition: transform 0.3s;">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <!-- Icon -->
                            <div class="col-5 d-flex justify-content-center">
                                <div class="avatar-lg rounded-circle d-flex align-items-center justify-content-center shadow-sm"
                                     style="background: {{ $card['icon_bg'] }}; border:2px solid rgba(255,255,255,0.3);">
                                    <i class="{{ $card['icon'] }}" style="font-size:28px; color: {{ $card['color'] }}"></i>
                                </div>
                            </div>

                            <!-- Stats -->
                            <div class="col-7 text-end">
                                <h2 class="fw-bold mb-1 text-white" style="font-size:32px;">
                                    <span data-plugin="counterup">{{ $card['count'] }}</span>
                                </h2>
                                <p class="fw-semibold text-white mb-1" style="font-size:15px; letter-spacing:0.5px;">
                                    {{ $card['title'] }}
                                </p>
                                @if($card['amount'] !== null)
                                    <small class="fw-bold" style="color: #FFD700; font-size:14px;">
                                        Amount: {{ number_format($card['amount'],2) }}৳
                                    </small>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @if($card['link'])
            </a>
            @endif
        </div>
    @endforeach
</div>

<!-- Optional: Add hover effect -->
<style>
.card:hover {
    transform: translateY(-5px);
}
</style>



    <div class="row">
        <div class="col-xl-6">
            <div class="card">
                <div class="card-body">

                    <h4 class="header-title mb-3">Latest 5 Orders</h4>

                    <div class="table-responsive">
                        <table class="table table-borderless table-hover table-nowrap table-centered m-0">

                            <thead class="table-light">
                                <tr>
                                    <th colspan="2">Id</th>
                                    <th>Invoice</th>
                                    <th>Amount</th>
                                    <th>Customer</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($latest_order as $order)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td style="width: 36px;">
                                        @if($order->product)
                                        <img src="{{asset($order->product->image?$order->product->image->image:'')}}"
                                            alt="contact-img" title="contact-img" class="rounded-circle avatar-sm" />
                                        @endif
                                    </td>

                                    <td>
                                        {{$order->invoice_id}}
                                    </td>

                                    <td>
                                        {{$order->amount}}
                                    </td>

                                    <td>
                                        {{$order->customer?$order->customer->name:''}}
                                    </td>
                                    <td>
                                        {{$order->order_status}}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div> <!-- end col -->

        <div class="col-xl-6">
            <div class="card">
                <div class="card-body">
                    <div class="dropdown float-end">
                        <a href="#" class="dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <i class="mdi mdi-dots-vertical"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <!-- item-->
                            <a href="javascript:void(0);" class="dropdown-item">Edit Report</a>
                            <!-- item-->
                            <a href="javascript:void(0);" class="dropdown-item">Export Report</a>
                            <!-- item-->
                            <a href="javascript:void(0);" class="dropdown-item">Action</a>
                        </div>
                    </div>

                    <h4 class="header-title mb-3">Latest Customers</h4>

                    <div class="table-responsive">
                        <table class="table table-borderless table-nowrap table-hover table-centered m-0">

                            <thead class="table-light">
                                <tr>
                                    <th>Id</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($latest_customer as $customer)
                                <tr>
                                    <td>
                                        <h5 class="m-0 fw-normal">{{$loop->iteration}}</h5>
                                    </td>

                                    <td>
                                        {{$customer->name}}
                                    </td>

                                    <td>
                                        {{$customer->phone}}
                                    </td>

                                    <td>
                                        {{$customer->created_at->format('d-m-Y')}}
                                    </td>

                                    <td>
                                        {{$customer->status}}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div> <!-- end .table-responsive-->
                </div>
            </div> <!-- end card-->
        </div> <!-- end col -->
    </div>
    <!-- end row -->

</div>




</div> <!-- container -->
@endsection
@section('script')
<!-- Plugins js-->
<script src="{{asset('backEnd/')}}/assets/libs/flatpickr/flatpickr.min.js"></script>
<script src="{{asset('backEnd/')}}/assets/libs/apexcharts/apexcharts.min.js"></script>
<script src="{{asset('backEnd/')}}/assets/libs/selectize/js/standalone/selectize.min.js"></script>

<script>
    var colors = ["#f1556c"],
            dataColors = $("#total-revenue").data("colors");
        dataColors && (colors = dataColors.split(","));
        var options = {

                chart: {
                    height: 242,
                    type: "radialBar"
                },
                plotOptions: {
                    radialBar: {
                        hollow: {
                            size: "65%"
                        }
                    }
                },
                colors: colors,
                labels: ["Delivery"]
            },
            chart = new ApexCharts(document.querySelector("#total-revenue"), options);
        chart.render();
        colors = ["#1abc9c", "#4a81d4"];
        (dataColors = $("#sales-analytics").data("colors")) && (colors = dataColors.split(","));
        options = {
            series: [{
                name: "Revenue",
                type: "column",
                data: [@foreach($monthly_sale as $sale) {{$sale->amount}}, @endforeach]
            }, {
                name: "Sales",
                type: "line",
                data: [@foreach($monthly_sale as $sale) {{$sale->amount}}, @endforeach]
            }],
            chart: {
                height: 378,
                type: "line",
            },
            stroke: {
                width: [2, 3]
            },
            plotOptions: {
                bar: {
                    columnWidth: "50%"
                }
            },
            colors: colors,
            dataLabels: {
                enabled: !0,
                enabledOnSeries: [1]
            },
            labels: [@foreach($monthly_sale as $sale) {{date('d', strtotime($sale->date))}} + '-' + {{date('m', strtotime($sale->date))}}+ '-' + {{date('Y', strtotime($sale->date))}}, @endforeach],
            legend: {
                offsetY: 7
            },
            grid: {
                padding: {
                    bottom: 20
                }
            },
            fill: {
                type: "gradient",
                gradient: {
                    shade: "light",
                    type: "horizontal",
                    shadeIntensity: .25,
                    gradientToColors: void 0,
                    inverseColors: !0,
                    opacityFrom: .75,
                    opacityTo: .75,
                    stops: [0, 0, 0]
                }
            },
            yaxis: [{
                title: {
                    text: "Net Revenue"
                }
            }]
        };
        (chart = new ApexCharts(document.querySelector("#sales-analytics"), options)).render(), $("#dash-daterange").flatpickr({
            altInput: !0,
            mode: "range",
        });
</script>
@endsection