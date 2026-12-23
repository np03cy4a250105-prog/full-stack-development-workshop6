@extends('layout')

@section('title', 'Edit Resource - StudyHub')

@section('content')
<main style="max-width: 600px; margin: 40px auto; padding: 20px;">
    <h2>Edit Resource</h2>

    @if($errors)
        <ul style="color: red; background: #ffe6e6; padding: 10px; border-radius: 5px;">
            @foreach($errors as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="post" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 15px;">
        <div>
            <label for="title">Resource Title</label><br>
            <input type="text" id="title" name="title" value="{{ $title }}" style="width: 100%; padding: 8px;">
        </div>

        <div>
            <label for="course_id">Course</label><br>
            <select id="course_id" name="course_id" style="width: 100%; padding: 8px;">
                @foreach($courses as $c)
                    <option value="{{ (int) $c['CourseID'] }}" {{ (int) $c['CourseID'] === $courseId ? 'selected' : '' }}>
                        {{ $c['CourseName'] }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="file">Change Image (JPG, PNG or WEBP, maximum 2 MB)</label><br>
            <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">
            @if(!empty($resource['ThumbnailFile']))
                <p style="font-size: 0.9em; color: #666;">Current image: {{ $resource['ThumbnailFile'] }}</p>
            @endif
        </div>

        <button type="submit" class="button" style="cursor: pointer;">Save Changes</button>
        <a href="index.php" style="text-align: center;">Cancel</a>
    </form>
</main>
@endsection