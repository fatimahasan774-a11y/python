<x-layout>
    <div class="container">
        <div class="row flex justify-content-center">
            <div class="col-8">
                <div class="display-6 text-center">Add Students</div>

                <form action="{{ route('students.store') }}" method="POST">
                    
                    @csrf

                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control">

                    <label class="form-label">Address</label>
                    <input type="text" name="address" class="form-control">

                    <label class="form-label">Age</label>
                    <input type="number" name="age" class="form-control">

                    
                    

                    <button type="submit" class="btn btn-primary mt-2 w-100">
                        Add Student
                    </button>
                </form>

            </div>
        </div>
    </div>
</x-layout>