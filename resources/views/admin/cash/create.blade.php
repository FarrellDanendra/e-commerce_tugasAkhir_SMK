<div class="container">
    <h2>Add New Cash</h2>
    
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.cash.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="name_method" class="form-label">Name Methode Pembayaran</label>
            <input type="text" name="name_method" class="form-control" required>
        </div>
        
        <div class="mb-3">
            <label for="nomor_rek" class="form-label">Nomor Rekening</label>
            <input type="text" name="nomor_rek" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="atas_nama" class="form-label">Atas Nama</label>
            <input type="text" name="atas_nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Image</label>
            <input type="file" name="image" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Add Cash</button>
        <a href="{{ route('admin.cash.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
