<div class="card">
    <div class="card-body">
        <h4 class="card-title mb-4">Service Requests</h4>
        <div class="table-responsive">
            <table class="table table-nowrap table-hover mb-0">
                <thead>
                    <tr>
                        <th scope="col" width="100px">#</th>
                        <th scope="col" width="600px">Course</th>
                        <th scope="col" width="400px">Date</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    $i = 0;
                    @endphp
                    @foreach ($service_applications as $application)
                    <tr>
                        <td scope="row">{{ $i + 1 }}</td>
                        <td>{{ $application->Service->service_name }}</td>
                        <td>{{ \Carbon\Carbon::parse($application->created_at)->format('d M Y') }}</td>
                        @if ((int) $application->status == 1)
                        <td> <span class="badge rounded-1 badge-soft-success">Requested </span></td>
                        @elseif((int) $application->status == 2)
                        <td> <span class="badge rounded-1 badge-soft-danger">Completed </span></td>
                        @endif
                    </tr>
                    @php
                    $i++;
                    @endphp
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>