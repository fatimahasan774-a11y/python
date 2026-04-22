<x-layout>
    <h1 class='bg-danger p-1 text-white'>List of Students</h1>

    <a href="{{ route('students.create') }}" class="btn btn-sm btn-info">
        Add Student
    </a>
    

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            
            <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Age</th>
                <th>Address</th>
                <th>Details</th>
            </tr>
        </thead>

<tbody>
    @foreach($students as $student)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $student->name }}</td>
            <td>{{ $student->age }}</td>
            <td>{{ $student->address }}</td>
        <td class="text-center">
    <a href="{{ route('students.show', $student->id) }}"
       class="btn btn-outline-primary btn-sm px-3 bg-primary text-white">
       Details
    </a>
</td>
        </tr>
    @endforeach
</tbody>
</x-layout>







