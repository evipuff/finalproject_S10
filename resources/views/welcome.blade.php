@extends('layouts.app')

@section('content')
<style>
    /* Full background image covering entire page */
    body {
        background-image: url('{{ asset("images/auf_background.jpg") }}');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed; /* makes it full-page & stable */
    }

    /* Dark overlay for readability (optional) */
    .welcome-overlay {
        min-height: calc(100vh - -300px - 500px); /* full height minus header + footer */
        display: flex;
        justify-content: center;
        align-items: center;
        text-align: center;
    }

    .welcome-container h1 {
        font-size: 3rem;
        color: #ffffff;
        margin-bottom: 20px;
        line-height: 1.2;
        font-weight: 700;
        text-shadow: 1px 1px 5px rgba(0,0,0,0.4);
    }

    .welcome-container .subline {
        font-size: 2rem;
        color: #FFCC00; /* AUF Gold */
        display: block;
        margin-top: 8px;
    }

    .btn-enter {
        font-size: 1.5rem;
        padding: 10px 30px;
        border: 2px solid #FFCC00;
        color: #FFCC00;
        background-color: transparent;
        transition: 0.3s;
        border-radius: 50px;
    }

    .btn-enter:hover {
        background-color: #003366;
        color: #FFCC00;
        font-weight: 600;
    }
</style>

<div class="welcome-overlay">
    <div class="welcome-container">
        <h1>
            Angeles University Foundation's
            <br>
            <span class="subline">Student Information System</span>
        </h1>

        <a href="{{ route('students.index') }}" class="btn btn-enter mt-3">
            Continue
        </a>
    </div>
</div>

@endsection
