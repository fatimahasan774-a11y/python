<div class="row justify-content-center">
    <div class="col-10">
        <div class="card">
            <div class="card-body">
                <p class="fw-bold m-2">Name: {{ $teacher->name }}</p>
                <p class="fw-bold m-2">Address: {{ $teacher->address }}</p>
                <p class="fw-bold m-2">Age: {{ $teacher->age }}</p>
            </div>

            <div class="m-2">

                <!-- UPDATE -->
                <a href="{{ route('teachers.edit', $teacher->id) }}" class="btn btn-warning">
                    Update
                </a>

                <!-- DELETE -->
                <form action="{{ route('teachers.destroy', $teacher->id) }}"
                      method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger"
                        onclick="return confirm('Ma hubtaa inaad delete gareyso?')">
                        Delete
                    </button>
                </form>

                <!-- BACK -->
                <a href="{{ route('teahers.index') }}" class="btn btn-secondary">
                    Back
                </a>

            </div>
        </div>
    </div>
</div>