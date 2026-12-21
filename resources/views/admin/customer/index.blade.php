@include('admin.layouts.style')
@include('admin.layouts.sidebar')
<div class="main-panel">
    <div class="main-header">
        @include('admin.layouts.header')
    </div>
    @include('admin.layouts.script_admin')
    <title>Kelola Pelanggan</title>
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
                                <h4 class="card-title">Daftar Pelanggan</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            @if (session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Pelanggan</th>
                                            <th>Alamat</th>
                                            <th>Nomor Telepon</th>
                                            <th>Email</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($users as $user)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $user->name }}</td>
                                                <td>{{ $user->alamat }}</td>
                                                <td>{{ $user->nomor_telepon }}</td>
                                                <td>{{ $user->email }}</td>
                                                <td>
                                                    <form id="delete-form-{{ $user->id }}"
                                                        action="{{ route('admin.customer.destroy', $user->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" class="btn btn-danger btn-sm"
                                                            onclick="confirmDelete('{{ $user->id }}', '{{ $user->name }}', '{{ $user->email }}')">
                                                            Blokir
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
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
    <script>
        function confirmDelete(id, name, email) {
            if (confirm(`Apakah Anda yakin ingin memblokir akun ${name} (${email})?`)) {
                document.getElementById('delete-form-' + id).submit();
            }
        }
    </script>
