@extends('layouts.app')

@section('content')

<h1>Attendance Report</h1>

<br>

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>Name</th>
            <th>LRN</th>
            <th>Grade</th>
            <th>Section</th>
            <th>Scan Type</th>
            <th>Remarks</th>
            <th>Date</th>
            <th>Time</th>
        </tr>
    </thead>

    <tbody>
        @foreach($attendances as $attendance)
            <tr>
                <td>
                    {{ $attendance->student->last_name }},
                    {{ $attendance->student->first_name }}
                </td>
                <td>{{ $attendance->student->lrn }}</td>
                <td>{{ $attendance->student->grade }}</td>
                <td>{{ $attendance->student->section }}</td>
                <td>{{ $attendance->scan_type }}</td>
                <td>{{ $attendance->remarks }}</td>
                <td>{{ $attendance->date }}</td>
                <td>{{ $attendance->time }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

@endsection