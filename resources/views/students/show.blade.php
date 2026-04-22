<div class="row justify-content-center">
    <div class="col-10">
        <div class="card">
            <div class="card-body">
                <p class="fw-bold m-2">Name: {{ $student->name }}</p>
                <p class="fw-bold m-2">Address: {{ $student->address }}</p>
                <p class="fw-bold m-2">Age: {{ $student->age }}</p>
            </div>

            <div class="m-2">

                <!-- UPDATE -->
                <a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning">
                    Update
                </a>

                <!-- DELETE -->
                <form action="{{ route('students.destroy', $student->id) }}"
                      method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger"
                        onclick="return confirm('Ma hubtaa inaad delete gareyso?')">
                        Delete
                    </button>
                </form>

                <!-- BACK -->
                <a href="{{ route('students.index') }}" class="btn btn-secondary">
                    Back
                </a>

            </div>
        </div>
    </div>
</div>