@extends('frontEnd.layouts.master')
@section('title', $category?->name)
@push('css')
<link rel="stylesheet" href="{{ asset('frontEnd/css/jquery-ui.css') }}" />
@endpush
@push('seo')
<meta name="app-url" content="{{ route('category', $category?->slug) }}" />
<meta name="robots" content="index, follow" />
<meta name="description" content="{{ $category?->meta_description }}" />
<meta name="keywords" content="{{ $category?->slug }}" />

<!-- Twitter Card data -->
<meta name="twitter:card" content="product" />
<meta name="twitter:site" content="{{ $category?->name }}" />
<meta name="twitter:title" content="{{ $category?->name }}" />
<meta name="twitter:description" content="{{ $category?->meta_description }}" />
<meta name="twitter:creator" content="gomobd.com" />
<meta property="og:url" content="{{ route('category', $category?->slug) }}" />
<meta name="twitter:image" content="{{ asset($category?->image) }}" />

<!-- Open Graph data -->
<meta property="og:title" content="{{ $category?->name }}" />
<meta property="og:type" content="product" />
<meta property="og:url" content="{{ route('category', $category?->slug) }}" />
<meta property="og:image" content="{{ asset($category?->image) }}" />
<meta property="og:description" content="{{ $category?->meta_description }}" />
<meta property="og:site_name" content="{{ $category?->name }}" />
@endpush
@section('content')
<section class="homeproduct product-section">
    <div class="container">
        <div class="sorting-section">
            <div class="row">
                <div class="col-sm-6">
                    <div class="category-breadcrumb d-flex align-items-center">
                        <a href="{{ route('home') }}">Home</a>
                        <span>/</span>
                        <strong>{{ $category?->name }}</strong>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="showing-data">
                                <span>Showing {{ $products->firstItem() }}-{{ $products->lastItem() }} of
                                    {{ $products->total() }} Results</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="filter_sort">
                                <div class="filter_btn">
                                    <i class="fa fa-list-ul"></i>
                                </div>
                                <div class="page-sort">
                                    <form action="" class="sort-form">
                                        <select name="sort" class="form-control form-select sort">
                                            <option value="1" @if(request()->get('sort')==1)selected @endif>Product:
                                                Latest</option>
                                            <option value="2" @if(request()->get('sort')==2)selected @endif>Product:
                                                Oldest</option>
                                            <option value="3" @if(request()->get('sort')==3)selected @endif>Price: High
                                                To Low</option>
                                            <option value="4" @if(request()->get('sort')==4)selected @endif>Price: Low
                                                To High</option>
                                            <option value="5" @if(request()->get('sort')==5)selected @endif>Name: A-Z
                                            </option>
                                            <option value="6" @if(request()->get('sort')==6)selected @endif>Name: Z-A
                                            </option>
                                        </select>
                                        <input type="hidden" name="min_price" value="{{request()->get('min_price')}}" />
                                        <input type="hidden" name="max_price" value="{{request()->get('max_price')}}" />
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-3 filter_sidebar">
                <div class="filter_close"><i class="fa fa-long-arrow-left"></i> Filter</div>
                <form action="" class="attribute-submit">
                   
                    <!--sidebar item end-->
                    <div class="sidebar_item wraper__item">
                        <div class="accordion" id="price_sidebar">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button  style="background: #782B90;" class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapsePrice" aria-expanded="true"
                                        aria-controls="collapseOne">
                                        Price
                                    </button>
                                </h2>
                                <div id="collapsePrice" class="accordion-collapse collapse show"
                                    data-bs-parent="#price_sidebar">
                                    <div class="accordion-body cust_according_body">
                                        <div class="category-filter-box category__wraper" id="categoryFilterBox">
                                            <div class="category-filter-item">
                                                <div class="filter-body">
                                                    <div class="slider-box">
                                                        <div class="filter-price-inputs">
                                                            <p class="min-price">৳<input type="text" name="min_price"
                                                                    id="min_price" readonly="" />
                                                            </p>
                                                            <p class="max-price">৳<input type="text" name="max_price"
                                                                    id="max_price" readonly="" />
                                                            </p>
                                                        </div>
                                                        <div id="price-range" class="slider form-attribute"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--sidebar item end-->
                    <div class="sidebar_item wraper__item">
                        <div class="accordion" id="filter_sidebar">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button  style="background: #782B90;" class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFilter" aria-expanded="true"
                                        aria-controls="collapseOne">
                                        Filter
                                    </button>
                                </h2>
                                <div id="collapseFilter" class="accordion-collapse collapse show"
                                    data-bs-parent="#filter_sidebar">
                                    <div class="accordion-body cust_according_body">
                                        <div class="filter-body">
                                            <ul class="space-y-3">
                                                @foreach ($subcategories as $subcategory)
                                                <li class="subcategory-filter-list">
                                                    <label for="{{ $subcategory->slug . '-' . $subcategory->id }}"
                                                        class="subcategory-filter-label">
                                                        <input class="form-checkbox form-attribute"
                                                            id="{{ $subcategory->slug . '-' . $subcategory->id }}"
                                                            name="subcategory[]" value="{{ $subcategory->id }}"
                                                            type="checkbox" @if (is_array(request()->get('subcategory'))
                                                        && in_array($subcategory->id, request()->get('subcategory')))
                                                        checked @endif />
                                                        <p class="subcategory-filter-name">
                                                            {{ $subcategory->subcategoryName }}</p>
                                                    </label>
                                                </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--sidebar item end-->
                    {{-- Writer Filter Section --}}
                    @if($writers->count() > 0)
                    <div class="sidebar_item wraper__item">
                        <div class="accordion" id="writer_sidebar">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button  style="background: #782B90;" class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseWriter" aria-expanded="true"
                                        aria-controls="collapseWriter">
                                        Writer
                                    </button>
                                </h2>
                                <div id="collapseWriter" class="accordion-collapse collapse show"
                                    data-bs-parent="#writer_sidebar">
                                    <div class="accordion-body cust_according_body">
                                        <ul class="list-unstyled">
                                            @foreach ($writers as $writer)
                                            <li>
                                                <label>
                                                    <input type="checkbox" name="writer_id[]" value="{{ $writer->id }}"
                                                        class="form-checkbox form-attribute"
                                                        @if(is_array(request()->get('writer_id')) &&
                                                    in_array($writer->id, request()->get('writer_id'))) checked @endif
                                                    >
                                                    {{ $writer->title }}
                                                </label>
                                            </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- Publisher Filter Section --}}
                    @if($publishers->count() > 0)
                    <div class="sidebar_item wraper__item">
                        <div class="accordion" id="publisher_sidebar">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" style="background: #782B90;" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapsePublisher" aria-expanded="true"
                                        aria-controls="collapsePublisher">
                                        Publisher
                                    </button>
                                </h2>
                                <div id="collapsePublisher" class="accordion-collapse collapse show"
                                    data-bs-parent="#publisher_sidebar">
                                    <div class="accordion-body cust_according_body">
                                        <ul class="list-unstyled">
                                            @foreach ($publishers as $pub)
                                            <li>
                                                <label>
                                                    <input type="checkbox" name="publisher_id[]" value="{{ $pub->id }}"
                                                        class="form-checkbox form-attribute"
                                                        @if(is_array(request()->get('publisher_id')) &&
                                                    in_array($pub->id, request()->get('publisher_id'))) checked @endif
                                                    >
                                                    {{ $pub->title }}
                                                </label>
                                            </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- Subject Filter Section --}}
                    @if($subjects->count() > 0)
                    <div class="sidebar_item wraper__item">
                        <div class="accordion" id="subject_sidebar">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button  style="background: #782B90;" class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseSubject" aria-expanded="true"
                                        aria-controls="collapseSubject">
                                        Subject
                                    </button>
                                </h2>
                                <div id="collapseSubject" class="accordion-collapse collapse show"
                                    data-bs-parent="#subject_sidebar">
                                    <div class="accordion-body cust_according_body">
                                        <ul class="list-unstyled">
                                            @foreach ($subjects as $subj)
                                            <li>
                                                <label>
                                                    <input type="checkbox" name="subject_id[]" value="{{ $subj->id }}"
                                                        class="form-checkbox form-attribute"
                                                        @if(is_array(request()->get('subject_id')) &&
                                                    in_array($subj->id, request()->get('subject_id'))) checked @endif
                                                    >
                                                    {{ $subj->title }}
                                                </label>
                                            </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif


                </form>
            </div>
            <div class="col-sm-9">
                <div class="product_sliders">
                    @foreach ($products as $key => $value)
                    <div class="product_item wist_item">
                        <div class="product_item_inner">
                            @if($value->variable_count > 0 && $value->type == 0)
                            @if($value->variable->old_price)
                            <div class="discount">
                                <p>@php $discount=(((($value->variable->old_price)-($value->variable->new_price))*100) /
                                    ($value->variable->old_price)) @endphp -{{ number_format($discount, 0) }}%</p>

                            </div>
                            @endif
                            @else
                            @if($value->old_price)
                            <div class="discount">
                                <p>@php $discount=(((($value->old_price)-($value->new_price))*100) /
                                    ($value->old_price)) @endphp -{{ number_format($discount, 0) }}%</p>
                            </div>
                            @endif
                            @endif
                           

                              <style>
                                @media (max-width: 767px) {
                                    .pro_img {
                                        height: 240px !important;
                                    }
                                }

                                @media (min-width: 768px) {
                                    .pro_img {
                                        height: 270px !important;
                                    }
                                }
                            </style>

                            <div class="pro_img" style="width: 100%; height: 260px; overflow: hidden;">
                                <a href="{{ route('product', $value->slug) }}" style="display: block; width: 100%; height: 100%;">
                                    <img src="{{ asset($value->image ? $value->image->image : '') }}" 
                                        alt="{{ $value->name }}" 
                                        style="width: 100%; height: 100%; object-fit: cover; display: block !important;" />
                                </a>
                            </div>




                            <div class="pro_des">
                                <div class="pro_name">
                                    <a href="{{ route('product', $value->slug) }}">{{ Str::limit($value->name, 40)
                                        }}</a>
                                </div>
                                <div class="pro_price">
                                    @if($value->variable_count > 0 && $value->type == 0)
                                    <p>
                                        @if ($value->variable->old_price)
                                        <del>৳ {{ $value->variable->old_price }}</del>
                                        @endif

                                        ৳ {{ $value->variable->new_price }}

                                    </p>
                                    @else
                                    <p>
                                        @if ($value->old_price)
                                        <del>৳ {{ $value->old_price }}</del>
                                        @endif

                                        ৳ {{ $value->new_price }}

                                    </p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if($value->variable_count > 0 && $value->type == 0)
                        <div class="pro_btn">

                            <div class="cart_btn order_button" style="background: #1a81b7;">
                                <a style="background: #1a81b7;" href="{{ route('product', $value->slug) }}"
                                    class="addcartbutton">অর্ডার করুন </a>
                            </div>
                        </div>
                        @else
                        <div class="pro_btn" style="background: #1a81b7;">

                            <form action="{{ route('cart.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="id" value="{{ $value->id }}" />
                                <input type="hidden" name="qty" value="1" />
                                <input type="hidden" name="order_now" value="অর্ডার করুন" />
                                <button style="background: #1a81b7;" type="submit">অর্ডার করুন</button>
                            </form>
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="custom_paginate">
                    {{ $products->links('pagination::bootstrap-4') }}

                </div>
            </div>
        </div>
    </div>
</section>

@endsection
@push('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.11.2/jquery-ui.min.js"></script>
<script>
    $("#price-range").click(function() {
            $(".price-submit").submit();
        })
        $(".form-attribute").on('change click',function(){
            $(".attribute-submit").submit();
        })
        $(".sort").change(function() {
            $(".sort-form").submit();
        })
        $(".form-checkbox").change(function() {
            $(".subcategory-submit").submit();
        })
</script>
<script>
    $(function() {
            $("#price-range").slider({
                step: 5,
                range: true,
                min: {{ $min_price }},
                max: {{ $max_price }},
                values: [
                    {{ request()->get('min_price') ? request()->get('min_price') : $min_price }},
                    {{ request()->get('max_price') ? request()->get('max_price') : $max_price }}
                ],
                slide: function(event, ui) {
                    $("#min_price").val(ui.values[0]);
                    $("#max_price").val(ui.values[1]);
                }
            });
            $("#min_price").val({{ request()->get('min_price') ? request()->get('min_price') : $min_price }});
            $("#max_price").val({{ request()->get('max_price') ? request()->get('max_price') : $max_price }});
            $("#priceRange").val($("#price-range").slider("values", 0) + " - " + $("#price-range").slider("values",
                1));

            $("#mobile-price-range").slider({
                step: 5,
                range: true,
                min: {{ $min_price }},
                max: {{ $max_price }},
                values: [
                    {{ request()->get('min_price') ? request()->get('min_price') : $min_price }},
                    {{ request()->get('max_price') ? request()->get('max_price') : $max_price }}
                ],
                slide: function(event, ui) {
                    $("#min_price").val(ui.values[0]);
                    $("#max_price").val(ui.values[1]);
                }
            });
            $("#min_price").val({{ request()->get('min_price') ? request()->get('min_price') : $min_price }});
            $("#max_price").val({{ request()->get('max_price') ? request()->get('max_price') : $max_price }});
            $("#priceRange").val($("#price-range").slider("values", 0) + " - " + $("#price-range").slider("values",
                1));

        });
</script>
@endpush