<!DOCTYPE html>
<html>
<head>
  <title>Product CRUD</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  {{-- Icon BS --}}
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body class="p-4">

  {{-- Message from function store key name 'message' --}}
  @if(session('message'))
    <div class="alert alert-success" id="success Message">
      {{ session('message') }}
    </div>
  @endif
  {{-- message --}}

<div class="container">
  <h2 class="mb-4 text-center text-dark">Product CRUD (Bootstrap Modals)</h2>

  <!-- Success message -->
  <div class="alert alert-success d-none" id="successMessage">Success message here</div>

  <!-- Add Button -->
  <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addModal">
    <i class="bi bi-plus"></i>
    Add Product
  </button>

  @if (@session('message'))
    <div class="alert alert-success alert-dismissible fade show d-flex justify-between" id="successMessage" role="alert">
      <p class="mb-0">{{ session('message') }}</p>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <table class="table table-bordered">
    <thead>
      <tr class="table-info">
        <th>ID</th><th>Name</th><th>Price</th><th>Action</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($products as $pro)
        <tr>
          <td>{{ $pro->id }}</td>
          <td>{{ $pro->name }}</td>
          <td>${{ $pro->price }}</td>
          <td>
            <button class="btn btn-sm btn-warning" 
                    data-bs-toggle="modal" 
                    data-bs-target="#editModal{{ $pro->id }}">
                    <i class="bi bi-pencil"></i>
                Edit
            </button>
            <button class="btn btn-sm btn-danger" data-bs-toggle="modal" 
                     data-bs-target="#deleteModal{{ $pro->id }}"> 
                     <i class="bi bi-trash"></i>
                              Delete
            </button>
          </td>
      </tr>
       
  
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
    
        <form action="{{ route('create') }}" method="post">
        @csrf {{-- For use method POST --}}
        @method('put');

        <div class="modal-header">
          <h5 class="modal-title">⬇️ Add Product</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        {{-- Body part --}}
        <div class="modal-body">
          <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control">
          </div>

          <div class="mb-3">
            <label>Price</label>
            <input type="number" step="0.01" name="price" class="form-control">
          </div>
        </div>
        {{-- Body part --}}

        {{-- Footer --}}
        <div class="modal-footer">
          <button class="btn btn-success">Save</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
         {{-- Footer --}}
      </form>
    </div>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal{{ $pro->id }}" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="{{ route('update', $pro->id) }}" method="POST">
        @csrf
        @method('PUT')  
        <div class="modal-header">
          <h5 class="modal-title">Edit Product A</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" value="{{ $pro->name }}" class="form-control">
          </div>
          <div class="mb-3">
            <label>Price</label>
            <input type="number" name="price" value="{{ $pro->price }}" class="form-control">
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-success">Update</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal{{ $pro->id }}" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form action="{{ route('delete', $pro->id) }}" method="POST">
       
        @csrf
        @method('DELETE')

        <div class="modal-header">
          <h5 class="modal-title">Delete Product</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          Are you sure you want to delete <strong>{{ $pro->name }}</strong>?
        </div>
        <div class="modal-footer">
          <button class="btn btn-danger">Yes, Delete</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endforeach
</tbody>
</table>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
