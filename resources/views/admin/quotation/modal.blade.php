<div class="modal fade bs-example-modal-xl" id="quotationModal" tabindex="-1" role="dialog"
    aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header p-4">
                <h5 class="modal-title heading" id="myExtraLargeModalLabel">
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form class="quotationForm" id="quotationForm">
                @csrf
                <input type="hidden" class="id" name="id" id="id">
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="mb-4">
                                <label for="date">Date<span style="color:#ff0000">*</span></label>
                                <div class="input-group">
                                    <input id="date" name="date" autocomplete="off" type="text" class="form-control date" placeholder="DD-MM-YYYY">
                                    <div class="input-group-append">
                                        <span class="input-group-text" style="font-size: 20px;"><i class='bx bxs-calendar'></i></span>
                                    </div>
                                </div>
                                <span class="date-validation error-validation" style="color:red;"></span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-4">
                                <label for="customer">Customer<span style="color:#ff0000">*</span></label>
                                <select class="form-select select2 customer" name="customer" id="customer">
                                    <option value="" selected disabled>Select Customer</option>
                                    @if($customers)
                                    @foreach($customers as $key=> $customer)
                                    <option value="{{$customer->id}}">{{$customer->customer_name}}</option>
                                    @endforeach
                                    @endif
                                </select>
                                <span class="customer-validation error-validation" style="color:red;"></span>
                            </div>
                        </div>  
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
                                        <th width="300px;">price</th>
                                        <th width="300px;">Quantity</th>
                                        <th width="400px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="productRender" name="productRender" class="productRender">
                                    <tr class="noData">
                                        <td colspan="3" style="text-align: center;">No Data Available
                                        </td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-4">
                                <label for="payment_status">Payment Status<span style="color:#ff0000">*</span></label>
                                <select class="form-select select2 payment_status" name="payment_status" id="payment_status">
                                    <option value="" selected disabled>Select Payment Status</option>
                                    <option value="PAID">paid</option>
                                    <option value="UNPAID">unpaid</option>
                                </select>
                                <span class="status-validation error-validation" style="color:red;"></span>
                            </div>
                        </div> 
                        <div class="col-sm-6">
                            <div class="mb-4">
                                <label for="payment_type">Payment Type<span style="color:#ff0000">*</span></label>
                                <input class="form-control payment_type" id="payment_type" name="payment_type" type="text">
                                <span class="type-validation error-validation" style="color:red;"></span>
                            </div>
                        </div> 
                        <div class="col-sm-6">
                            <div class="mb-4">
                                <label for="sub_total">Sub Total<span style="color:#ff0000">*</span></label>
                                <input class="form-control subtotal" id="subtotal" name="subtotal" type="text">
                                <span class="subtotal-validation error-validation" style="color:red;"></span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-4">
                                <label for="shipping">Shipping<span style="color:#ff0000">*</span></label>
                                <input class="form-control shipping" id="shipping" name="shipping" type="number" value="30" onchange="calculateTotal()">
                                <span class="shipping-validation error-validation" style="color:red;"></span>
                            </div>
                        </div>       
                        <div class="col-sm-6">
                            <div class="mb-4">
                                <label for="grand_total">Grant Total<span style="color:#ff0000">*</span></label>
                                <input class="form-control grandTotal" id="grandTotal" name="grandTotal" type="text">
                                <span class="grant-validation error-validation" style="color:red;"></span>
                            </div>
                        </div>                
                    </div>
                </div>
                <div class="modal-footer p-4">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary waves-effect waves-light" id="espense-btn" onclick="addQuotation(event)">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade bs-example-modal-xl" id="quotationSaleModal" tabindex="-1" role="dialog"
    aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header p-4">
                <h5 class="modal-title heading" id="myExtraLargeModalLabel">
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form class="quotationSaleForm" id="quotationSaleForm">
                @csrf
                <input type="hidden" class="id" name="id" id="id">
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="mb-4">
                                <label for="date">Date<span style="color:#ff0000">*</span></label>
                                <div class="input-group">
                                    <input id="date" name="date" autocomplete="off" type="text" class="form-control date" placeholder="DD-MM-YYYY">
                                    <div class="input-group-append">
                                        <span class="input-group-text" style="font-size: 20px;"><i class='bx bxs-calendar'></i></span>
                                    </div>
                                </div>
                                <span class="date-validation error-validation" style="color:red;"></span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-4">
                                <label for="customer">Customer<span style="color:#ff0000">*</span></label>
                                <select class="form-select select2 customer" name="customer" id="customer">
                                    <option value="" selected disabled>Select Customer</option>
                                    @if($customers)
                                    @foreach($customers as $key=> $customer)
                                    <option  value="{{$customer->id}}">{{$customer->customer_name}}</option>
                                    @endforeach
                                    @endif
                                </select>
                                <span class="customer-validation error-validation" style="color:red;"></span>
                            </div>
                        </div>  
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
                                        <th width="300px;">price</th>
                                        <th width="300px;">Quantity</th>
                                        <th width="400px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="productRender" name="productRender" class="productRender">
                                    <tr class="noData">
                                        <td colspan="3" style="text-align: center;">No Data Available
                                        </td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-4">
                                <label for="payment_status">Payment Status<span style="color:#ff0000">*</span></label>
                                <select class="form-select select2 payment_status" name="payment_status" id="payment_status">
                                    <option value="" selected disabled>Select Payment Status</option>
                                    <option value="PAID">paid</option>
                                    <option value="UNPAID">unpaid</option>
                                </select>
                                <span class="status-validation error-validation" style="color:red;"></span>
                            </div>
                        </div> 
                        <div class="col-sm-6">
                            <div class="mb-4">
                                <label for="payment_type">Payment Type<span style="color:#ff0000">*</span></label>
                                <input class="form-control payment_type" id="payment_type" name="payment_type" type="text">
                                <span class="type-validation error-validation" style="color:red;"></span>
                            </div>
                        </div> 
                        <div class="col-sm-6">
                            <div class="mb-4">
                                <label for="sub_total">Sub Total<span style="color:#ff0000">*</span></label>
                                <input class="form-control subtotal" id="subtotal" name="subtotal" type="text">
                                <span class="subtotal-validation error-validation" style="color:red;"></span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-4">
                                <label for="shipping">Shipping<span style="color:#ff0000">*</span></label>
                                <input class="form-control shipping" id="shipping" name="shipping" type="number" value="30" onchange="calculateTotal()">
                                <span class="shipping-validation error-validation" style="color:red;"></span>
                            </div>
                        </div>       
                        <div class="col-sm-6">
                            <div class="mb-4">
                                <label for="grand_total">Grant Total<span style="color:#ff0000">*</span></label>
                                <input class="form-control grandTotal" id="grandTotal" name="grandTotal" type="text">
                                <span class="grant-validation error-validation" style="color:red;"></span>
                            </div>
                        </div>                
                    </div>
                </div>
                <div class="modal-footer p-4">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary waves-effect waves-light" id="espense-btn" onclick="addQuatationSale(event)">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>