@extends('layouts.app')

@section('content')

<h1>Edit Student</h1>

<br>

<form method="POST" action="{{ route('students.update', $student->id) }}">

    @csrf
    @method('PUT')

    <input type="text" name="lrn" value="{{ $student->lrn }}" required>
    <br><br>

    <input type="text" name="last_name" value="{{ $student->last_name }}" required>
    <br><br>

    <input type="text" name="first_name" value="{{ $student->first_name }}" required>
    <br><br>

    <input type="text" name="middle_name" value="{{ $student->middle_name }}">
    <br><br>

    <input type="text" name="grade" value="{{ $student->grade }}" required>
    <br><br>

    <input type="text" name="section" value="{{ $student->section }}" required>
    <br><br>

    <input type="text" name="adviser" value="{{ $student->adviser }}">
    <br><br>

    <button class="btn">
        Update Student
    </button>

</form>

@endsection