<div class="card">
    <div class="card-body">
        <h4 class="card-title mb-4">Course Requests</h4>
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
                    @foreach ($course_applications as $application)
                        <tr>
                            <td scope="row">{{ $i + 1 }}</td>
                            <td>{{ $application->course->name }}</td>
                            <td>{{ \Carbon\Carbon::parse($application->created_at)->format('d M Y') }}</td>
                            @if ((int) $application->status == 1)
                                <td> <span class="badge rounded-1 badge-soft-success">Application Processed</span></td>
                            @elseif((int) $application->status == 2)
                                <td> <span class="badge rounded-1 badge-soft-info"> Offer Letter Initiated</span>
                                </td>
                            @elseif((int) $application->status == 3)
                                <td><span class="badge rounded-1 badge-soft-warning"> Interview Conducted</span></td>
                            @elseif((int) $application->status == 4)
                                <td> <span class="badge rounded-1 badge-soft-danger"> University Confirmation</span>
                                </td>
                            @elseif((int) $application->status == 5)
                                <td> <span class="badge rounded-1 badge-soft-primary"> Visa Processed</span></td>
                            @else
                                <td> <span class="badge rounded-1 badge-soft-success"> Successful Journey</span></td>
                            @endif
                        </tr>
                        @php
                            $i++;
                        @endphp
                    @endforeach

                    @if ($course_applications->isEmpty())
                        <tr>
                            <td style="text-align: center" colspan="4">No data found!</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
