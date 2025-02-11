<table class="table table-bordered align-middle nowrap" id="myTable-service">
    @if (isset($data->User->name))
        <tr>
            <th>Username</th>
            <td>{{ $data->User->name }}</td>
        </tr>
    @endif
    @if (isset($data->Country->country_name))
        <tr>
            <th>Country</th>
            <td>{{ $data->Country->country_name }}</td>
        </tr>
    @endif
    @if (isset($data->Service->service_name))
        <tr>
            <th>Service</th>
            <td>{{ $data->Service->service_name }}</td>
        </tr>
    @endif
    @if (isset($data->University->name))
        <tr>
            <th>University</th>
            <td>{{ $data->University->name }}</td>
        </tr>
    @endif
    @if (isset($data->status))
        <tr>
            <th>Status</th>
            <td>
                @if ($data->status == 1)
                    <span class="badge rounded-1 badge-soft-success">Requested </span>
                @elseif($data->status == 2)
                    <span class="badge rounded-1 badge-soft-danger">Completed </span>
                @endif
            </td>
        </tr>
    @endif
    @if (isset($meta_data))
        @foreach ($meta_data as $key => $data)
            <tr>
                <th>{{ $key }}</th>
                <td>{{ $data }}</td>
            </tr>
        @endforeach
    @endif
</table>
