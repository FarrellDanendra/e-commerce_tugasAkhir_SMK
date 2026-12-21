@include('admin.layouts.style')
@include('admin.layouts.sidebar')
<div class="main-panel">
    <div class="main-header">
        @include('admin.layouts.header')
    </div>
    @include('admin.layouts.script_admin')
    <title>Kelola Toko - Metode Pembayaran</title>
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <div class="container">
        <div class="page-inner">
            <div class="row">

                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <!-- Tombol Tambah Kategori -->
                                <button class="btn btn-primary btn-round ms-auto" data-bs-toggle="modal"
                                    data-bs-target="#addRowModal">
                                    <i class="fa fa-plus"></i>
                                    <a href="{{ route('admin.cash.create') }}" class="btn btn-primary">Tambah Metode
                                        Pembayaran</a>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="add-row" class="display table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Name Metode Pembayaran</th>
                                            <th>Nomor Rekening</th>
                                            <th>Atas Nama</th>
                                            <th>Image</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($cashes as $cash)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $cash->name_method }}</td>
                                                <td>{{ $cash->nomor_rek }}</td>
                                                <td>{{ $cash->atas_nama }}</td>
                                                <td>
                                                    @if ($cash->image)
                                                        <img src="{{ asset($cash->image) }}" alt="Image"
                                                            width="100px">
                                                    @else
                                                        No Image
                                                    @endif
                                                </td>
                                                <td>
                                                    <button class="btn btn-warning" data-bs-toggle="modal"
                                                        data-bs-target="#editModal{{ $cash->id }}">Edit</button>
                                                    <button class="btn btn-danger" data-bs-toggle="modal"
                                                        data-bs-target="#deleteModal{{ $cash->id }}">Delete</button>
                                                </td>
                                            </tr>

                                            <!-- Edit Modal -->
                                            <div class="modal fade" id="editModal{{ $cash->id }}" tabindex="-1"
                                                aria-labelledby="editModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="editModalLabel">Edit Cash</h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <form action="{{ route('admin.cash.update', $cash->id) }}"
                                                            method="POST" enctype="multipart/form-data">
                                                            @csrf
                                                            @method('PUT')
                                                            <div class="modal-body">
                                                                <div class="mb-3">
                                                                    <label for="name_method" class="form-label">Nama
                                                                        Metode Pembayaran</label>
                                                                    <input type="text" name="name_method"
                                                                        class="form-control"
                                                                        value="{{ $cash->name_method }}" required>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="nomor_rek" class="form-label">Nomor
                                                                        Rekening</label>
                                                                    <input type="text" name="nomor_rek"
                                                                        class="form-control"
                                                                        value="{{ $cash->nomor_rek }}" required>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="atas_nama" class="form-label">Atas
                                                                        Nama</label>
                                                                    <input type="text" name="atas_nama"
                                                                        class="form-control"
                                                                        value="{{ $cash->atas_nama }}" required>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="image"
                                                                        class="form-label">Image</label>
                                                                    <input type="file" name="image"
                                                                        class="form-control">
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">Close</button>
                                                                <button type="submit" class="btn btn-primary">Save
                                                                    changes</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Delete Modal -->
                                            <div class="modal fade" id="deleteModal{{ $cash->id }}" tabindex="-1"
                                                aria-labelledby="deleteModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="deleteModalLabel">Delete Cash
                                                            </h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            Are you sure you want to delete this cash?
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Cancel</button>
                                                            <form action="{{ route('admin.cash.destroy', $cash->id) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit"
                                                                    class="btn btn-danger">Delete</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
