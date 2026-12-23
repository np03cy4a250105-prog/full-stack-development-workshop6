@extends('layout')

@section('title', 'StudyHub - Student Learning Platform')

@section('content')
<div class="page-layout">

    <main>
        <section class="hero" id="home">
            <div class="hero-text">
                <h1>Learn Better. Achieve More.</h1>
                <p>
                    Welcome to StudyHub! Explore learning materials,
                    discover new courses and improve your knowledge
                    with useful educational resources.
                </p>
                <a href="#courses" class="button">Explore Courses</a>
            </div>

            <figure>
                <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=700" alt="Students studying together">
                <figcaption>Learning together for a brighter future.</figcaption>
            </figure>
        </section>

        <section class="content-section" id="courses">
            <h2>Popular Courses</h2>
            <p class="section-description">Explore our popular learning subjects.</p>

            <form method="get" action="index.php" style="margin-bottom: 20px; display: flex; gap: 10px;">
                <input type="search" name="q" placeholder="Search resources" 
                       value="{{ $search }}" style="padding: 8px; flex: 1; border: 1px solid #ccc; border-radius: 4px;">
                       
                <select name="course" style="padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                    <option value="">All courses</option>
                    @foreach($courses as $c)
                        <option value="{{ (int) $c['CourseID'] }}"
                            {{ (int) $c['CourseID'] === $courseId ? 'selected' : '' }}>
                            {{ $c['CourseName'] }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="button" style="cursor: pointer; padding: 8px 15px;">Search</button>
                <a href="index.php" style="padding: 8px; text-decoration: none; color: #333; display: flex; align-items: center;">Reset</a>
            </form>

            <div class="course-grid">
                @forelse($resources as $resource)
                    @include('partials.resource-card', ['resource' => $resource])
                @empty
                    <p>No resources match your search.</p>
                @endforelse
            </div>

            <div class="pagination" style="margin-top: 30px; text-align: center;">
                @for($i = 1; $i <= $totalPages; $i++)
                    @php
                        $linkParams = ['page' => $i];
                        if ($search !== '') {
                            $linkParams['q'] = $search;
                        }
                        if ($courseId !== false && $courseId > 0) {
                            $linkParams['course'] = $courseId;
                        }
                        $url = 'index.php?' . http_build_query($linkParams);
                        $style = ($i === $page) ? 'font-weight: bold; color: #000; font-size: 1.2rem;' : 'color: #6c5ce7; font-size: 1.2rem;';
                    @endphp
                    <a href="{{ $url }}" style="margin: 0 8px; text-decoration: none; {{ $style }}">{{ $i }}</a>
                @endfor
            </div>
        </section>

        <section class="content-section" id="resources">
            <h2>Learning Resources</h2>
            <p class="section-description">Find useful materials to support your studies.</p>

            <div class="resource-grid">
                <article class="resource-card">
                    <h3>📚 Study Notes</h3>
                    <p>Access organised notes for different subjects.</p>
                    <a href="https://www.khanacademy.org/" target="_blank" rel="noopener noreferrer">Explore Notes →</a>
                </article>
                <article class="resource-card">
                    <h3>📖 Online Books</h3>
                    <p>Read free educational books and textbooks.</p>
                    <a href="https://openstax.org/" target="_blank" rel="noopener noreferrer">Read Books →</a>
                </article>
                <article class="resource-card">
                    <h3>💻 Practice Exercises</h3>
                    <p>Improve your skills with practical exercises.</p>
                    <a href="https://www.w3schools.com/" target="_blank" rel="noopener noreferrer">Start Practising →</a>
                </article>
                <article class="resource-card">
                    <h3>📝 Revision Guides</h3>
                    <p>Prepare for examinations using revision materials.</p>
                    <a href="https://www.bbc.co.uk/bitesize" target="_blank" rel="noopener noreferrer">View Guides →</a>
                </article>
            </div>
        </section>

        <section class="content-section" id="tutorials">
            <h2>Video and Audio Learning</h2>
            <p class="section-description">Learn through multimedia educational content.</p>

            <div class="media-grid">
                <article class="media-card">
                    <h3>Educational Video</h3>
                    <video controls>
                        <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4" type="video/mp4">
                        Your browser does not support video.
                    </video>
                    <p>Watch educational multimedia content.</p>
                </article>

                <article class="media-card">
                    <h3>Audio Learning</h3>
                    <div class="audio-box">
                        <span>🎧</span>
                        <p>Study Focus Audio</p>
                    </div>
                    <audio controls>
                        <source src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3" type="audio/mpeg">
                        Your browser does not support audio.
                    </audio>
                    <p>Listen to audio while studying.</p>
                </article>
            </div>
        </section>
    </main>

    <aside>
        <section class="sidebar-card">
            <h3>📢 Announcements</h3>
            <article>
                <h4>Welcome to StudyHub!</h4>
                <p>Explore our learning resources and start your learning journey.</p>
            </article>
            <article>
                <h4>New Study Materials</h4>
                <p>New educational resources are available for students.</p>
            </article>
        </section>

        <section class="sidebar-card">
            <h3>💡 Study Tips</h3>
            <ul>
                <li>Set daily study goals.</li>
                <li>Take regular breaks.</li>
                <li>Make organised notes.</li>
                <li>Practise regularly.</li>
                <li>Stay motivated.</li>
            </ul>
        </section>

        <section class="sidebar-card">
            <h3>Useful Websites</h3>
            <ul>
                <li><a href="https://www.khanacademy.org/" target="_blank" rel="noopener noreferrer">Khan Academy</a></li>
                <li><a href="https://www.coursera.org/" target="_blank" rel="noopener noreferrer">Coursera</a></li>
                <li><a href="https://www.w3schools.com/" target="_blank" rel="noopener noreferrer">W3Schools</a></li>
                <li><a href="https://www.edx.org/" target="_blank" rel="noopener noreferrer">edX</a></li>
            </ul>
        </section>

        <figure class="sidebar-image">
            <img src="https://images.unsplash.com/photo-1497366754035-f200968a6e72?w=500" alt="A comfortable study workspace">
            <figcaption>A good environment helps you learn.</figcaption>
        </figure>
    </aside>

</div>
@endsection