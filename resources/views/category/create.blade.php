<!DOCTYPE html>
<html>
<head>
    <title>Create Category</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h2>Create Category</h2>

    <a href="{{ route('category.index') }}" class="btn btn-secondary mb-3">
        Back
    </a>

    <form action="{{ route('category.store') }}" method="POST">
        @csrf

        <!-- Category Name -->
        <div class="mb-3">
            <label class="form-label">Category Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <!-- Category Type (Dropdown) -->
        <div class="mb-3">
            <label class="form-label">Category Type</label>
            <select name="type" class="form-control" required>
                <option value="">-- Select Type --</option>
                <option value="food">Food</option>
                <option value="drinks">Drinks</option>
                <option value="clothes">Clothes</option>
                <option value="lemon">Lemon</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">
            Save
        </button>

    </form>

</div>

</body>
</html>