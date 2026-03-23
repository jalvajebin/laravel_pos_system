<!-- Modal -->
<div class="modal fade bs-example-modal-md" id="accoModal" tabindex="-1" role="dialog"
    aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title heading" id="myExtraLargeModalLabel">Add Accommodation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="accoForm">
                    @csrf
                    <input type="hidden" class="id" name="id" id="id">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="name">University<span style="color:#ff0000">*</span></label>
                            <select name="university_id" id="university_id" class="form-select university_id">
                                <option value=" ">Select University</option>
                                @foreach ($university as $uni)
                                    <option value="{{ $uni->id }}">{{ $uni->name }}
                                    </option>
                                @endforeach
                            </select>
                            <span class="university_validation error-validation" style="color: red;"></span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="name">Name<span style="color:#ff0000">*</span></label>
                            <input id="name" name="name" type="text" class="form-control"
                                placeholder="Accommodation Name">
                            <span class="name_validation error-validation" style="color: red;"></span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="mb-3">
                            <table class="table" id="accoType">
                                <tr>
                                    <th>Room Type</th>
                                    <th>Duration</th>
                                    <th>Fee/Student</th>
                                    <th>Action</th>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>
                                        <button type="button" class="btn btn-success" id="addRow"
                                            onclick="addAccType()">Add</button>
                                    </td>
                                </tr>
                                <tr id="firstTr">
                                    <td>
                                        <input id="name" name="acco[0][type]" type="text" class="form-control"
                                            placeholder="Enter Room Type">
                                        <span class="type_validation error-validation" style="color: red;"></span>
                                    </td>
                                    <td>
                                        <input id="name" name="acco[0][duration]" type="text"
                                            class="form-control" placeholder="Enter Duration ">
                                        <span class="duration_validation error-validation" style="color: red;"></span>
                                    </td>
                                    <td>
                                        <input id="name" name="acco[0][fee]" type="text"
                                            class="form-control numberValidation" placeholder="Enter Fee">
                                        <span class="fee_validation error-validation" style="color: red;"></span>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-danger" id="removeRow"
                                            onclick="removeAccRow(this)">Remove</button>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal"
                            onclick="cancel()">Close</button>
                        <button type="submit" id="accoButton" class="btn btn-primary waves-effect waves-light"
                            onclick="addAccommodation(event)">Add Accommodation</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
