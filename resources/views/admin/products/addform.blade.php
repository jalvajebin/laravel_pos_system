<div class="col-12">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title mb-3 university_heading"></h4>
            <form id="productForm">
                @csrf
                <input type="hidden" name="id" id="id">
                <input type="hidden" name="code" id="code">
                <div class="row">
                    <div class="col-sm-4">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 me-3">
                                <img src="{{ asset('assets/images/flags/emty.png') }}" alt=""
                                    class="avatar-md rounded-circle img-thumbnail1">
                            </div>
                            <div class="flex-grow-1 align-self-center">
                                <div class="mb-3">
                                    <label for="formFile" class="form-label">Product Image<span
                                            style="color:#ff0000">*</span> </label>
                                    <input class="form-control" type="file" id="uploadFile1" name="product_image">
                                </div>
                                <span class="image_validation error-validation" style="color: red;"></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="mb-3">
                            <label for="name">Product Name <span style="color:#ff0000">*</span></label>
                            <input id="name" name="name" type="text" class="form-control"
                                placeholder="Enter Product Name">
                            <span class="name_validation error-validation" style="color: red;"></span>
                        </div>
                    </div>

                    <div class="col-sm-4">
                        <div class="mb-3">
                            <label for="category">Category <span style="color:#ff0000">*</span></label>
                            <select name="category" id="category" class="form-control select2"
                                aria-placeholder="Select Category">
                                <option value="" disabled selected>Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <span class="category_validation error-validation" style="color: red;"></span>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="mb-3">
                            <label for="category">Units <span style="color:#ff0000">*</span></label>
                            <select name="unit" id="unit" class="form-control select2"
                                aria-placeholder="Select unit">
                                <option value="" disabled selected>Select unit</option>
                                @foreach ($units as $unit)
                                    <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                                @endforeach
                            </select>
                            <span class="unit_validation error-validation" style="color: red;"></span>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="mb-3">
                            <label for="price">Price <span style="color:#ff0000">*</span></label>
                            <input id="price" name="price" type="text" class="form-control numberValidation"
                                placeholder="Enter Product Price">
                            <span class="price_validation error-validation" style="color: red;"></span>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="mb-3">
                            <label for="price">Offer price <span style="color:#ff0000">*</span></label>
                            <input id="offer_price" name="offer_price" type="text"
                                class="form-control numberValidation" placeholder="Enter Product Price">
                            <span class="offer_validation error-validation" style="color: red;"></span>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="mb-3">
                            <label for="stock">Stock <span style="color:#ff0000">*</span></label>
                            <input id="stock" name="stock" type="text" class="form-control numberValidation"
                                placeholder="Enter Product Stock">
                            <span class="stock_validation error-validation " style="color: red;"></span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="description">Description <span style="color:#ff0000">*</span></label>
                            <textarea class="form-control" id="description" name="description" rows="2" placeholder="Enter Description"></textarea>
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-wrap left_side gap-2">
                    <button type="submit" id="proButton" onclick="addProduct(event)"
                        class="btn btn-x btn-primary waves-effect waves-light">Add
                    </button>
                    <button type="button" onclick="productAddForm(3)"
                        class="btn btn-x btn-secondary waves-effect waves-light">Cancel</button>
                </div>
            </form>

        </div>
    </div>
</div>
