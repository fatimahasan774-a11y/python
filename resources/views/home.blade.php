    <x-layout>
    <h1m class='bed'>This of students</h1>
    <ul>
        @foreach($students as $student)
            <li> 
                Name: {{ $student['name']}} 
                Address: {{ $student['address']}} 
                Grade: {{ $student['grade']}}
            </li>
            @endforeach
    </ul>
    </x-layout>






