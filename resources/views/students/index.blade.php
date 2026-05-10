@extends('layouts.app')

@section('content')

<h1>Students</h1>

<br>

<a href="{{ route('students.create') }}" class="btn">
    Add Student
</a>

<br><br>

<table width="100%" cellpadding="12" style="background:white; border-collapse:collapse;">

    <tr style="background:#1b8f3a; color:white;">

        <th>LRN</th>
        <th>Name</th>
        <th>Grade</th>
        <th>Section</th>
        <th>Adviser</th>
        <th>QR Code</th>
        <th>Actions</th>

    </tr>

    @foreach($students as $student)

    <tr style="border-bottom:1px solid #ccc;">

        <td>{{ $student->lrn }}</td>

        <td>
            {{ $student->last_name }},
            {{ $student->first_name }}
        </td>

        <td>{{ $student->grade }}</td>

        <td>{{ $student->section }}</td>

        <td>{{ $student->adviser }}</td>

        <td>
        <img
            src="{{ asset($student->qr_code) }}"
            width="180"
            style="background:white; padding:12px;"
        >
        </td>

        <td>

            <a
                href="{{ route('students.edit', $student->id) }}"
                class="btn"
            >
                Edit
            </a>

            <form
                action="{{ route('students.destroy', $student->id) }}"
                method="POST"
                style="display:inline-block;"
            >

                @csrf
                @method('DELETE')

                <button
                    onclick="return confirm('Delete this student?')"
                    class="btn"
                >
                    Delete
                </button>

            </form>

        </td>

    </tr>

    @endforeach

</table>

@endsection
