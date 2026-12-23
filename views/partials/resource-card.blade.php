<article class="course-card">
    @if(!empty($resource['ThumbnailFile']))
        <img src="uploads/{{ rawurlencode($resource['ThumbnailFile']) }}" alt="{{ $resource['Title'] }}">
    @else
        <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=500" alt="Course placeholder">
    @endif

    <div class="card-content">
        <h3>{{ $resource['Title'] }}</h3>
        <p>{{ $resource['Description'] ?? '' }}</p>
        <p><strong>{{ $resource['CourseName'] }}</strong></p>
        <div style="margin-top: 10px;">
            <a href="edit.php?id={{ (int) $resource['ResourceID'] }}">Edit</a> |
            <a href="delete.php?id={{ (int) $resource['ResourceID'] }}">Delete</a>
        </div>
    </div>
</article>