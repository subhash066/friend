<div class="resource-card">

    <h3>{{ $resource['ResourceTitle'] }}</h3>

    <p>Resource ID: {{ $resource['ResourceID'] }}</p>

    <p>Course ID: {{ $resource['CourseID'] }}</p>

    <p>Type: {{ $resource['ResourceType'] }}</p>

    <a href="{{ $resource['ResourceURL'] }}" target="_blank">
        Open Resource
    </a>

</div>
