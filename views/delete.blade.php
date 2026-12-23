@extends('layout')

@section('title', 'Delete Resource - StudyHub')

@section('content')
<main style="max-width: 600px; margin: 40px auto; padding: 20px; text-align: center;">
    <h2>Delete Resource</h2>

    @if($error)
        <p style="color: red; background: #ffe6e6; padding: 10px; border-radius: 5px;">
            {{ $error }}
        </p>
    @endif

    <p style="font-size: 1.2rem; margin: 20px 0;">
        Are you sure you want to delete <strong>{{ $resource['ResourceTitle'] }}</strong>?
    </p>

    <form method="post">
        <button type="submit" class="button" style="cursor: pointer; background-color: #dc3545; color: white; border: none; padding: 10px 20px; border-radius: 5px; margin-right: 10px;">
            Yes, delete
        </button>
        <a href="index.php" style="text-decoration: none; color: #666; padding: 10px;">Cancel</a>
    </form>
</main>
@endsection