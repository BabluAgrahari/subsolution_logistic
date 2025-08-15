<table class="table table-sm table-striped">
    <thead>
        <tr>
            <th>Date Time</th>
            <th>Status</th>
            <th>Location</th>
            <th>Details</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($tracking as $track)
        <tr>
            <td>{{date('d M,Y h:i A', strtotime($track['datetime']))}}</td>
            <td>{{$track['status']??''}}</td>
            <td>{{$track['location']??''}}</td>
            <td>{{$track['details']??''}}</td>
        </tr>
        @endforeach
    </tbody>
</table>