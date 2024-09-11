<div class="card">
    <div class="card-body">
        <h4 class="card-title mb-4">University Enquiries</h4>
        <div class="table-responsive">
            <table class="table table-nowrap table-hover mb-0">
                <thead>
                    <tr>
                        <th scope="col" width="100px">#</th>
                        <th scope="col" width="600px">University</th>
                        <th scope="col" width="400px">Date</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    $i = 0;
                    @endphp
                    @foreach ($university_enquiry_data as $data)
                    <tr>
                        <td scope="row">{{ $i + 1 }}</td>
                        <td>{{ $data->university->name }}</td>
                        <td>{{ \Carbon\Carbon::parse($data->created_at)->format('d M Y') }}</td>
                        @if ((int) $data->status == 1)
                        <td> <span class="badge rounded-1 badge-soft-success">Requested </span></td>
                        @elseif((int) $data->status == 2)
                        <td> <span class="badge rounded-1 badge-soft-danger">Completed </span></td>
                        @endif
                    </tr>
                    @php
                    $i++;
                    @endphp
                    @endforeach
                    @if ($university_enquiry_data->isEmpty())
                    <tr>
                        <td style="text-align: center" colspan="4">No data found!</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>