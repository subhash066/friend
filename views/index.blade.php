
@extends('layout')

@section('title', 'Learning Platform')

@section('content')

<section id="home">
    <h2>Welcome to Learner Hub</h2>

    <p>
        Welcome to the learner hub, a social learning platform
        which is designed to enhance learning skills and
        provide students with different knowledge.
    </p>

    <figure>
        <img src="https://edlinguist.com/wp-content/uploads/2021/01/learn--scaled.jpg"
             alt="Learning together" width="200" height="200">
        <figcaption>Learn and grow</figcaption>
    </figure>
</section>

<section id="courses">

    <h2>Important Courses</h2>

    <a href="add.php">Add New Course</a>

    <br><br>

    <!-- Search and Filter Form -->

    <form method="get" action="index.php">

        <input type="search"
               name="q"
               placeholder="Search"
               value="{{ $search }}">

        <select name="filter">

            <option value="">All</option>

            @foreach($levels as $level)

                <option value="{{ $level['LevelID'] }}"
                    {{ ($filter == $level['LevelID']) ? 'selected' : '' }}>
                    {{ $level['LevelName'] }}
                </option>

            @endforeach

        </select>

        <button type="submit">Search</button>

        <a href="index.php">Reset</a>

    </form>

    <p>
        Showing {{ number_format(count($courses)) }}
        of {{ number_format($totalRecords) }} courses.
    </p>

    <!-- Course List -->

    @forelse($courses as $course)

        <article>

            <img src="{{ $course['image'] }}"
                 alt="{{ $course['alt'] }}"
                 width="200">

            <h3>{{ $course['title'] }}</h3>

            <p>{{ $course['description'] }}</p>

            <p>
                Level: {{ $course['category']['Level'] }}
            </p>

            <p>
                Duration:
                {{ number_format((int)$course['category']['Length']) }} weeks
            </p>

            <a href="edit.php?id={{ $course['id'] }}">Edit</a>

            <a href="delete.php?id={{ $course['id'] }}">Delete</a>

        </article>

    @empty

        <p>No courses match your search.</p>

    @endforelse

    <!-- Pagination -->

    @if($totalPages > 1)

        <div class="pagination">

            @foreach($paginationLinks as $link)

                <a href="{{ $link['url'] }}"
                   class="{{ $link['active'] ? 'active' : '' }}">

                    {{ $link['number'] }}

                </a>

            @endforeach

        </div>

    @endif

</section>

<!-- Beginner Courses -->

<section id="beginner">

    <h2>Beginner Courses</h2>

    @forelse($beginnerCourses as $course)

        <article>

            <img src="{{ $course['image'] }}"
                 alt="{{ $course['alt'] }}"
                 width="200">

            <h3>{{ $course['title'] }}</h3>

            <p>{{ $course['description'] }}</p>

        </article>

    @empty

        <p>No beginner courses available.</p>

    @endforelse

</section>

<!-- Course Summary -->

<section>

    <h2>Course at a Glance</h2>

    <ul>

        @forelse($courseSummaries as $summary)

            <li>{{ $summary }}</li>

        @empty

            <li>No course summaries available.</li>

        @endforelse

    </ul>

</section>

<!-- Total Study Time -->

<section>

    <h2>Total Study Time</h2>

    <p>
        Total study time:
        {{ number_format($totalWeeks) }} weeks
    </p>

</section>

<!-- Learning Resources -->

<section id="resources">

    <h2>Learning Resources</h2>

    @forelse($resources as $resource)

        @include('partials.resource-card', ['resource' => $resource])

    @empty

        <p>No resources available.</p>

    @endforelse

</section>

<!-- Fast Information -->

<aside>

    <h2>Fast Information</h2>

    <ul>
        <li>Free online courses</li>
        <li>Practice Questions</li>
        <li>Free Material</li>
    </ul>

    <h3>Updates</h3>

    <p>New tutorials of web developments are available</p>

</aside>

<!-- Learning Media -->

<section id="media">

    <h2>Learning Media</h2>

    <p class="subtitle">Learn through videos and audio.</p>

    <div class="media-box">

        <div>
            <h3>Watch Video</h3>

            <video controls>
                <source src="https://www.w3schools.com/html/movie.mp4"
                        type="video/mp4">
            </video>
        </div>

        <div>
            <h3>Listen to Audio</h3>

            <audio controls>
                <source src="https://www.w3schools.com/html/horse.ogg"
                        type="audio/ogg">
            </audio>
        </div>

    </div>

</section>

@endsection
