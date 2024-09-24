<div class="modal-body p-4">
    <div class="row">
        <div class="col-sm-6">
            <div class="mb-4">
                <label for="date">Date</label>
                <div class="input-group">
                <input id="date" name="date" type="text" disabled class="form-control date" value="{{ \Carbon\Carbon::parse( $data->date )->format('d-M-Y') }}">
                    <div class="input-group-append">
                        <span class="input-group-text" style="font-size: 20px;"><i class='bx bxs-calendar'></i></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="mb-4">
                <label for="title">Expense Title</label>
                <input id="title" name="title" type="text" disabled class="form-control title" value="{{ $data->title }}">
            </div>
        </div>
        <div class="col-sm-6">
            <div class="mb-4">
                <label for="warehouse">Warehouse</label>
                <input id="warehouse" name="warehouse" type="text" disabled class="form-control warehouse" value="{{ $data->Warehouse->warehouse_name }}">
            </div>
        </div>
        <div class="col-sm-6">
            <div class="mb-4">
                <label for="expense_category">Expense Category</label>
                <input id="title" name="title" type="text" disabled class="form-control title" value="{{ $data->Category->espense_category_name }}">
            </div>
        </div>
        <div class="col-sm-6">
            <div class="mb-4">
                <label for="amount">Amount<span class="text-danger">*</span></label>
                <div class="input-group">
                    <input type="text" class="form-control amount" disabled id="amount" name="amount" value="{{ $data->amount }}">
                    <div class="input-group-append" style="font-size: 18px;">
                        <span class="input-group-text">{{$application->Currency->currency_symbol}}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="mb-4">
                <label for="details">Details</label>
                <textarea id="details" name="details" rows="5" disabled class="form-control details">{{ $data->details }}</textarea>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="mb-4">
                <label for="craeted_at">Created At</label>
                <input id="craeted_at" name="craeted_at" type="text" disabled class="form-control craeted_at" value="{{ \Carbon\Carbon::parse( $data->created_at )->format('d-M-Y') }}">
            </div>
        </div>
        <div class="col-sm-6">
            <div class="mb-4">
                <label for="updated_at">Updated At</label>
                <input id="updated_at" name="updated_at" type="text" disabled class="form-control updated_at" value="{{ \Carbon\Carbon::parse( $data->updated_at )->format('d-M-Y') }}">
            </div>
        </div>
    </div>
</div>