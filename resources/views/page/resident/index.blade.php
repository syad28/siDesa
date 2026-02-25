@extends('layout.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Data Siswa</h1>
        <a href="/resident/create" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-plus fa-sm text-white-50"></i> Tambah</a>
    </div>
    {{-- Table --}}
    <div class="row">
        <div class="col">
            <div class="card">
                <table class="table table-responsive table-bordered table-hovered">
                    <thead>
                        <tr>
                            <th>NIS</th>
                            <th>NAMA</th>
                            <th>Jenis Kelamin</th>
                            <th>Tempat, Tanggal Lahir</th>
                            <th>Alamat</th>
                            <th>Agama</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    @if (count($residents) < 1)
                        <tbody>
                            <tr>
                                <td colspan="11">
                                    <p class="pt-3 text-center">Tidak Ada Data</p>

                                </td>
                            </tr>
                        </tbody>
                    @else
                        <tbody>
                            @foreach ($residents as $item)
                                <tr>
                                    <td>{{$item->nis}}</td>
                                    <td>{{$item->nama}}</td>
                                    <td>{{$item->gender}}</td>
                                    <td>{{$item->birth_place}},{{$item->birth_date}}</td>
                                    <td>{{$item->address}}</td>

                                    <td>{{$item->religion}}</td>
                                    <td>{{$item->status}}</td>

                                    <td>
                                        <div class="d-flex">
                                            <a href="/resident/{{$item->id}}" class="d-inline-block mr-2 btn btn-sm btn-warning">
                                                <i class="fas fa-pen"></i>
                                            </a>
                                            <a href="/resident/{{$item->id}}" class="btn btn-sm btn-danger">
                                                <i class="fas fa-eraser"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    @endif
                </table>
            </div>
        </div>
    </div>
@endsection