<x-layout>


    <div class="container">
        <div class="row flex justify-content-center">
            <div class="col-8">
                <div class="display-6 text-center">Add Teacher</div>
                <form action="{{ route('teachers.update' , $teacher->id)}}" method="post" class="form-group">
                    @csrf
                    @method('PUT') 
                    <label for="" class="form-label">Name</label>
                    <input value="{{$teacher->name}}" type="text" name="name" class="form-control">
                    <label for="" class="form-label">Address</label>
                    <input value="{{$teacher->address}}" type="text" name="address" class="form-control">
                    <label for="" class="form-label">Age</label>
                    <input value="{{$teacher->age}}" type="number" name="age" class="form-control">
                    <input type="submit" class="btn form-control btn-primary mt-2" value="Update">
                </form>
            </div>
        </div>
    </div>

</x-layout>