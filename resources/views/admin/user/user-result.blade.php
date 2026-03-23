                  @if ($users->count() > 0)

                      @foreach ($users as $key => $user)
                          <tr>
                              <td>{{ $key + 1 }}</td>

                              <td>{{ $user->name }}</td>
                              <td>

                                  @if (!empty($user->getRoleNames()))
                                      @foreach ($user->getRoleNames() as $v)
                                          <span style="color: rgb(12 12 12);">{{ $v }}</span>
                                      @endforeach
                                  @endif

                              </td>
                              @can('user-edit')
                                  <td>
                                      <div class="form-check form-switch">
                                          <input class="form-check-input status" type="checkbox" role="switch"
                                              value="{{ $user->id }}" @if ($user->status == 1) checked @endif>
                                      </div>
                                  </td>
                              @endcan

                              <td>

                                  @if ($user->getCreateUser)
                                      <span
                                          style="color: rgb(41 144 69);">{{ ucwords($user->getCreateUser->name) }}</span>

                                  @endif
                              </td>

                              <td>

                                  @if ($user->getUpdateUser)
                                      <span style="color: rgb(18, 44, 163);">{{ ucwords($user->getUpdateUser->name) }}
                                      </span>

                                  @endif

                              </td>

                              @if (auth()->user()->can('user-edit') || auth()->user()->can('user-delete'))
                                  <td>
                                      <ul class="list-unstyled hstack gap-1 mb-0">
                                          @can('user-edit')
                                              <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                                  <a href="#" class="btn btn-sm btn-soft-info editIcon"
                                                      data-id="{{ $user->id }}"><i
                                                          class="mdi mdi-pencil-outline"></i></a>
                                              </li>
                                          @endcan
                                          @can('user-delete')
                                              <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Delete">
                                                  <a href="#" data-bs-toggle="modal"
                                                      class="btn btn-sm btn-soft-danger deleteIcon"
                                                      data-id="{{$user->id}}"><i
                                                          class="mdi mdi-delete-outline"></i></a>
                                              </li>
                                          @endcan
                                      </ul>
                                  </td>
                              @endcan
                      </tr>
                  @endforeach
              @else
                  <tr>
                      <td colspan="7">
                          <p class="text-center">No Data</p>
                      </td>

                  </tr>
              @endif
