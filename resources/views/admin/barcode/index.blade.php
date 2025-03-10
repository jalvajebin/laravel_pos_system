@extends('admin.layout.app')
@section('title')
    Veuz-Pos | Print-Barcode
@endsection
@section('css')
<meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .product-list {
            display: none;
            list-style: none;
            padding-left: 3px;
            border: 1px solid #ced4da;
        }

        .product-list li {
            padding: 5px 10px;
        }

        .product-list li:hover {
            background-color: #556ee6;
            color: #fff
        }
    </style>
@endsection

@section('content')
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4>Print-Barcode</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                                <li class="breadcrumb-item active">Print-Barcode</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row heading_row">
                <div class="col-lg-12">
                    <div class="card top-hd-box-border">
                        <div class="card-body">
                            <div class="top-hd-box">
                                <h5 class="card-title my-2">Print Barcode</h5>
                                <div class="top-hd-box-right">
                                    <div class="top-hd-btns">

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-content text-muted product_list">
                <div class="tab-pane active" id="tbl1" role="tabpanel">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <form id="printForm">
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label for="name">Product Name<span
                                                        style="color:#ff0000">*</span></label>
                                                <input id="name" name="name" type="text" class="form-control"
                                                    placeholder="Enter product name">
                                                <ul class="product-list">

                                                </ul>
                                                <span class="product_validation error-validation"
                                                    style="color: rgb(139, 124, 124);"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <table class="table">
                                                <thead>
                                                    <tr>
                                                        <th width="400px;">Product</th>
                                                        <th width="300px;">Quantity</th>
                                                        <th width="400px;" style="text-align: center;">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="productRender">
                                                    <tr class="noData">
                                                        <td colspan="3" style="text-align: center;">No Data Available
                                                        </td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="col-md-12 d-flex mt-5 w-50">
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label for="name">Show Product Name</label>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input course-status" type="checkbox"
                                                            role="switch" id="showProduct" name="show_product" checked>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label for="name">Show Price</label>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input course-status" type="checkbox"
                                                            role="switch" id="showPrice" name="show_price" checked>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <button type="submit" id="barcodeButton"
                                                class="btn btn-primary waves-effect waves-light"
                                                onclick="generateBarcode(event)">Print <i class="mdi mdi-printer"></i>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- End Page-content -->
@endsection


@section('js')
    @include('admin.products.js.barcode')
@endsection
