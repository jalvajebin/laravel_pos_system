<table class="table table-bordered align-middle nowrap" id="myTable-service">
    @if($data->User->name)
    <tr>
        <th>Username</th>
        <td>{{$data->User->name}}</td>
    </tr>
    @endif
    @if($data->course->name)
    <tr>
        <th>Course Name</th>
        <td>{{$data->course->name}}</td>
    </tr>
    @endif
    @if($data->course->university->name)
    <tr>
        <th>University</th>
        <td>{{$data->course->university->name}}</td>
    </tr>
    @endif
    @if($data->course->country->country_name)
    <tr>
        <th>Country</th>
        <td>{{$data->course->country->country_name}}</td>
    </tr>
    @endif
    @if($data->intakeMonth)
    <tr>
        <th>Intake Month</th>
        <td>{{$data->intakeMonth->month}}</td>
    </tr>
    @endif
    @if($data->intake_year)
    <tr>
        <th>Intake Year</th>
        <td>{{$data->intake_year}}</td>
    </tr>
    @endif
    @if($data->User->phone)
    <tr>
        <th>Phone Number</th>
        <td>{{$data->User->phone}}</td>
    </tr>
    @endif
    @if($data->email)
    <tr>
        <th>E-Mail</th>
        <td>{{$data->email}}</td>
    </tr>
    @endif
    @if($data->getUpdateUser)
    <tr>
        <th>Updated By</th>
        <td>{{ ucwords($data->getUpdateUser->name) }}</td>
    </tr>
    @endif
    @if($data->status)
    <tr>
        <th>Status</th>
        <td>@if($data->status == 1)
            <span class="badge rounded-1 badge-soft-success">Application Processed</span>
            @elseif($data->status == 2)
            <span class="badge rounded-1 badge-soft-info">Offer Letter Initiated</span>
            @elseif($data->status == 3)
            <span class="badge rounded-1 badge-soft-warning">Interview Conducted</span>
            @elseif($data->status == 4)
            <span class="badge rounded-1 badge-soft-danger">University Confirmation</span>
            @elseif($data->status == 5)
            <span class="badge rounded-1 badge-soft-primary">Visa Processed</span>
            @elseif($data->status == 6)
            <span class="badge rounded-1 badge-soft-success">Successful Journey</span>
            @endif
        </td>
    </tr>
    @endif
    @if($data->created_at)
    <tr>
        <th>Appiled Date</th>
        <td>{{$data->created_at}}</td>
    </tr>
    @endif
</table>