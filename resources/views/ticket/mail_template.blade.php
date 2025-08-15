<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$record['subject']??''}}</title>
    <style>
        /* Reset some default styles */
        body,
        html {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }

        /* Main container */
        .container {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            /* background: #f9f9f9; */
            border-radius: 8px;
            /* box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); */
        }

        /* Header */
        .header {
            /* background: #007bff; */
            /* color: #fff; */
            padding: 10px;
            border-radius: 8px 8px 0 0;
        }

        /* Body */
        .body {
            padding: 20px;
        }

        /* Footer */
        .footer {
            /* background: #007bff; */
            /* color: #fff; */
            padding: 10px;
            border-radius: 0 0 8px 8px;
        }
    </style>
</head>
@php
$record = (object)$record['record'];
@endphp

<body>
    <div class="container">
        <div class="body">
            <p><b>Ticket ID:</b> {{$record->request_id}}</p>
            <p><b>AWB/LRN(s):</b>
                @foreach($record->awbs as $key=>$awb)
                <span class="badge bg-secondary">{{$awb}}</span>
                @if((count($record->awbs)-1) !=$key)
                ,
                @endif
                @endforeach
            </p>
            <p><b>Issue - </b><br><b>{{$record->issue_type??''}} -</b> {{$record->sub_issue_type}}</p>
            <p><b>Customer :</b> {{Auth::user()->full_name??''}}</p>
            <p> {{$record->message??''}}</p>
        </div>
        <div class="footer">
            <p>Best Regards,</p>
            <p>{{Auth::user()->full_name??''}}</p>
        </div>
    </div>
</body>

</html>