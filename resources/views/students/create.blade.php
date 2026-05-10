@extends('layouts.app')

@section('content')

<h1>Add Student</h1>

<br>

<form method="POST" action="{{ route('students.store') }}">

    @csrf

    <input type="text" name="lrn" placeholder="LRN" required>
    <br><br>

    <input type="text" name="last_name" placeholder="Last Name" required>
    <br><br>

    <input type="text" name="first_name" placeholder="First Name" required>
    <br><br>

    <input type="text" name="middle_name" placeholder="Middle Name">
    <br><br>

    <input type="text" name="grade" placeholder="Grade" required>
    <br><br>

    <input type="text" name="section" placeholder="Section" required>
    <br><br>

    <input type="text" name="adviser" placeholder="Adviser">
    <br><br>

    <button class="btn">
        Save Student
    </button>

</form>

@endsection