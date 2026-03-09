<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Hugo 0.84.0">
    <title>Sekolah</title>

    <link rel="canonical" href="https://getbootstrap.com/docs/5.0/examples/dashboard/">

    

    <!-- Bootstrap core CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <style>
        .bd-placeholder-img {
            font-size: 1.125rem;
            text-anchor: middle;
            -webkit-user-select: none;
            -moz-user-select: none;
            user-select: none;
            }

        @media (min-width: 768px) {
            .bd-placeholder-img-lg {
                font-size: 3.5rem;
            }
        }
    </style>

    
    <!-- Custom styles for this template -->
    <link href="{{ asset('css/dashboard.css') }}" rel="stylesheet">
</head>
<body>
    
@include('component.header')

<div class="container-fluid">
    <div class="row">
        @include('component.sidebar')

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Sekolah</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahSekolahModal">
                        Tambah Sekolah
                    </button>
                </div>
            </div>
            <div>
                <table class="table table-striped table-sm" style="width: 100%">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Yayasan</th>
                            <th>Nama Sekolah</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $sekolah)
                        <tr>
                            <td>{{ $sekolah->id }}</td>
                            <td>{{ $sekolah->yayasan->yayasan }}</td>
                            <td>{{ $sekolah->sekolah }}</td>
                            <td>{{ $sekolah->alamat }}</td>
                            <td>
                                <button 
                                    type="button" class="btn btn-sm btn-warning edit" 
                                    data-idEdit = "{{ $sekolah->id }}" 
                                    data-idYayasan = "{{ $sekolah->yayasan->id }}" 
                                    data-sekolah="{{ $sekolah->sekolah }}" 
                                    data-alamat="{{ $sekolah->alamat }}"
                                    data-url="{{ route('sekolah.update', $sekolah->id) }}"
                                >
                                    Edit
                                </button>
                                <form action="{{ route('sekolah.destroy', $sekolah->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="tambahSekolahModal" tabindex="-1" aria-labelledby="tambahSekolahModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tambahSekolahModalLabel">Tambah Sekolah</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('sekolah.store') }}">
                <div class="modal-body">
                    @csrf
                    <div class="mb-3">
                        <label for="listYayasan" class="form-label">List Yayasan</label>
                        <select class="form-select" id="listYayasan" name="id_yayasan" required>
                            <option value="" disabled selected>Pilih Yayasan</option>
                            @foreach ($listYayasan as $yayasan)
                                <option value="{{ $yayasan->id }}">{{ $yayasan->yayasan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Sekolah</label>
                        <input type="text" class="form-control" id="sekolah" name="sekolah" required>
                    </div>
                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <input type="text" class="form-control" id="alamat" name="alamat" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editSekolahModal" tabindex="-1" aria-labelledby="editSekolahModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editSekolahModalLabel">Edit Sekolah</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('sekolah.update', ':id') }}">
                <div class="modal-body">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id" value="">
                    <div class="mb-3">
                        <label for="listYayasanEdit" class="form-label">List Yayasan</label>
                        <select class="form-select" id="listYayasanEdit" name="id_yayasan" required>
                            <option value="" disabled selected>Pilih Yayasan</option>
                            @foreach ($listYayasan as $yayasan)
                                <option value="{{ $yayasan->id }}">{{ $yayasan->yayasan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Sekolah</label>
                        <input type="text" class="form-control" id="sekolahEdit" name="sekolah" required>
                    </div>
                    <div class="mb-3">
                        <label for="alamatEdit" class="form-label">Alamat</label>
                        <input type="text" class="form-control" id="alamatEdit" name="alamat" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

<script src="https://cdn.jsdelivr.net/npm/feather-icons@4.28.0/dist/feather.min.js" integrity="sha384-uO3SXW5IuS1ZpFPKugNNWqTZRRglnUJK6UAZ/gxOX80nxEkN9NcGZTftn6RzhGWE" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js" integrity="sha384-zNy6FEbO50N+Cg5wap8IKA4M/ZnLJgzc6w2NqACZaK0u0FXfOWRRJOnQtpZun8ha" crossorigin="anonymous"></script>
<script src="{{ asset('js/dashboard.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script type="text/javascript">
    $(".edit").click(function () {
        var idEdit = $(this).data('idedit');
        var idYayasan = $(this).data('idyayasan');
        var sekolah = $(this).data('sekolah');
        var alamat = $(this).data('alamat');
        var url = $(this).data('url');

        $("#idEdit").val(idEdit);
        $("#listYayasanEdit").val(idYayasan).change();
        $("#sekolahEdit").val(sekolah);
        $("#alamatEdit").val(alamat);
        $("#editSekolahModal form").attr('action', url);
        $("#editSekolahModal").modal('show');
    });
</script>

</body>
</html>
