<x-layout>
    <h1>This is the about page</h1>
    <h1>Age: {{$age}}</h1>
    @if($age >55)
    <h1 class="red">you are adult</h1>
    @else
    <h1 class="green">your are still young</h1>
     @endif
</x-layout>