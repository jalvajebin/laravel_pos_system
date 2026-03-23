<div class="col-12">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title mb-3 university_heading">Add Announcement</h4>
            <form id="accForm">
                @csrf
                <div class="row">

                    <div class="col-sm-6">
                        <div class="mb-3">
                            <label for="title">Title<span style="color:#ff0000">*</span></label>
                            <input id="title" name="title" type="text" class="form-control"
                                placeholder="Add Title">
                            <span class="title_validation error-validation" style="color: red;"></span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="mb-3">
                            <label for="users">Select Users <span style="color:#ff0000">*</span></label>
                            <select class="select2 form-control" multiple="multiple" id="users" name="users[]"
                                data-placeholder="Select Users">
                                <option value="All">All</option>
                                @foreach ($customer as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                            <span class="users_validation error-validation" style="color: red;"></span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="description">Description <span style="color:#ff0000">*</span></label>
                            <textarea class="form-control" id="description" name="description" rows="2" placeholder="Add Description"></textarea>
                            <span class="description_validation error-validation" style="color: red;"></span>
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-wrap left_side gap-2 justify-content-end">
                    <button type="submit" id="universitySubmitButton" onclick="addAnnouncement(event)"
                        class="btn btn-x btn-primary waves-effect waves-light">Add
                    </button>
                    <button type="button" onclick="AddAccForm(3)"
                        class="btn btn-x btn-secondary waves-effect waves-light">Cancel</button>
                </div>
            </form>

        </div>
    </div>
</div>
