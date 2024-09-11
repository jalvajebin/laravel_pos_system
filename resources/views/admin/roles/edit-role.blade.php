<form method="post" data-content="role-permission/role-update/{{$role->id}}" id="role_form" enctype="multipart/form-data">

    @csrf
    <div class="modal-body">

        <div class="panel-body">

            <table id="new-role" class="table table-bordered table-hover">
                <tbody>
                    <tr>
                        <td class="bg-clr">Role <span style="color: red;"> *</span></td>
                        <td>
                            <input type="text" name="name" class="form-control" value="{{$role->name}}">
                            <span class="error-validation"></span>

                        </td>
                    </tr>

                    {{-- <tr>
                        <td class="bg-clr">Description </td>
                        <td>
                            <input type="text" name="description" class="form-control arabic" value="{{$role->description}}">
                            <span class="error-validation"></span>

                        </td>
                    </tr> --}}

                    <!-- <tr>
                        <td class="bg-clr">Is Driver </td>
                        <td>
                            <input type="checkbox" name="is_driver" class="form-control is_driver isdriver_checkbox_edit" @if($role->is_driver == '1') checked @endif >


                        </td>
                    </tr> -->

                </tbody>
            </table>

            <div class="col-md-12">

                <div class="row">
                    <table class="table">
                        <thead>
                            <tr>
                                <th width="20%"></th>
                                <th width="7%">Read</th>

                                <th width="7%">Add</th>

                                <th width="7%">Modify</th>

                                <th width="7%">Delete</th>
                            </tr>
                        </thead>

                        <tbody>

                            <span class="permission-error error-validation" style="color: red;"></span>

                            @if ($permissions)
                            @php
                            $pids = [];
                            $pids2 = [];
                            @endphp
                            @for ($i = 0; $i <= $permisionCount; $i++) <tr>
                                @if ($i == 11)
                                <th colspan="4"></th>
                                @endif
                                <th>{{ rolePages()[$i] }}</th>

                                @php

                                $c1 = 0;
                                @endphp
                                @foreach ($permissions as $key => $permision)
                                @if (!in_array($permision->id, $pids))
                                <td>
                                    <input {{ in_array($permision->id, $rolePermissions) ? 'checked' : '' }} type="checkbox" name="permission[]" value="{{ $permision->name }}" class="myCheck_edit">

                                </td>
                                @php
                                $c1++;
                                array_push($pids, $permision->id);
                                @endphp
                                @if ($c1 == 4)
                                @break
                                @endif
                                @endif
                                @endforeach
                                </tr>
                                @endfor
                                @endif
                        </tbody>

                    </table>
                </div>
            </div>
        </div>

    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary waves-effect"
            data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary waves-effect waves-light" id="state-btn">Save
            changes</button>
    </div>
</form>