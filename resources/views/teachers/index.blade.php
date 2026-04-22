<x-layout>
    <h1 class='bg-danger p-1 text-white'>List of Students</h1>

    <a href="{{ route('teachers.create') }}" class="btn btn-sm btn-info">
        Add Student
    </a>
    

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            
            <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Age</th>
                <th>Address</th>
                <th></th>
            </tr>
        </thead>

<tbody>
    @foreach($teachers as $teacher)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $teacher->name }}</td>
            <td>{{ $teacher->age }}</td>
            <td>{{ $teacher->address }}</td>
        <td class="text-center">
    <a href="{{ route('teachers.show', $teacher->id) }}"
       class="btn btn-outline-primary btn-sm px-3 bg-primary text-white">
       Details
    </a>
</td>
        </tr>
    @endforeach
</tbody>
</x-layout>







