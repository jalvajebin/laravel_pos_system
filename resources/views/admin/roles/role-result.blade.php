                  @if ($roles->count() > 0)
                      @foreach ($roles as $key => $role)
                          @if ($role->id != 1 && $role->id != Auth::user()->role_id)
                              <tr>
                                  <td>{{ $key + 1 }}</td>

                                  <td>{{ $role->name }}</td>
                                  <td>

                                      @if ($role->created_by)
                                          <span
                                              style="color: rgb(41 144 69);">{{ ucwords($role->created_by) }}</span>
                                      @endif
                                  </td>

                                  <td>

                                      @if ($role->updated_by)
                                          <span
                                              style="color: rgb(18, 44, 163);">{{ ucwords($role->updated_by) }}
                                          </span>
                                      @endif



                                  </td>
                                  @if (auth()->user()->can('role-permission-edit') || auth()->user()->can('role-permission-delete'))
                                      <td>
                                          <ul class="list-unstyled hstack gap-1 mb-0">
                                              @can('role-permission-edit')
                                                  <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                                      <a href=" " class="btn btn-sm btn-soft-info edit_role"
                                                          data-id="{{ $role->id }}"><i
                                                              class="mdi mdi-pencil-outline"></i></a>
                                                  </li>
                                              @endcan
                                              @can('role-permission-delete')
                                                  <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Delete">
                                                      <a href="#" data-bs-toggle="modal"
                                                          class="btn btn-sm btn-soft-danger delete_role"
                                                          data-id="{{ $role->id }}"><i
                                                              class="mdi mdi-delete-outline"></i></a>
                                                  </li>
                                              @endcan
                                          </ul>
                                      </td>
                                  @endif

                              </tr>
                          @endif
                      @endforeach
                  @else
                      <tr>
                          <td colspan="5">
                              <p class="text-center">No Data</p>
                          </td>
                      </tr>
                  @endif
