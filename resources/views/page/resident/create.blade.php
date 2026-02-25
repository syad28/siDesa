@extends('layout.app')

@section('content')
 <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tambah Data Siswa</h1>
    </div>
    <div class="row">
        <div class="col">
            <form action="/resident" method="post">
                @csrf
                @method('POST')
                <div class="card">
                 <div class="card-body">
                        <div class="form-group mb-3">
                            <label for="nis">NIS</label>
                            <input type="number" inputmode="numeric" 
                            name="nis" id="nis"  class="form-control @error('nis') is-invalid @enderror" value="{{ old('nis') }}">
                            @error('nis')
                            <span class="invalid-feedback">
                                {{  $message }}
                            </span>
                            @enderror
                        </input>
                        </div>
                        <div class="form-group mb-3">
                            <label for="nama">Nama Lengkap</label>
                            <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror"  value="{{ old ('nama') }}">
                            @error('nama')
                            <span class="invalid-feedback">
                                {{  $message }}
                            </span>
                            @enderror
                        </input>
                        </div>
                        <div class="form-group mb-3">
                            <label for="gender">Jenis Kelamin</label>
                            <select name="gender" id="gender" class="form-control @error('gender') is-invalid @enderror">
                           @foreach ([
                            (object) [
                                "label" => "Laki-Laki",
                                "value" => "male",
                            ],
                                 (object) [
                                "label" => "Perempuan",
                                "value" => "female",
                            ],
                                
                           ] as $item )
                            <option value="{{  $item-> value }}" @selected(old('gender') == $item->value)>
                           @endforeach
                                <option value="male">Laki - Laki</option>
                                <option value="female">Perempuan</option>
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label for="birth_date">Tanggal Lahir</label>
                            <input type="date" name="birth_date" id="birth_date" class="form-control @error('birth_date') is-invalid @enderror" value="{{ old('birth_date') }}">
                            @error('birth_date')
                            <span class="invalid-feedback">
                                {{  $message }}
                            </span>
                            @enderror 
                        </input>
                        </div>
                        <div class="form-group mb-3">
                            <label for="birth_place">Tempat Lahir</label>
                            <input type="text" name="birth_place" id="birth_place" class="form-control @error('birth_place') is-invalid @enderror" value="{{ old('birth_place') }}">
                            @error('birth_place')
                            <span class="invalid-feedback">
                                {{  $message }}
                            </span>
                            @enderror
                        </input>
                        </div>
                         <div class="form-group mb-3">
                            <label for="address">Alamat</label>
                            <textarea name="address" id="address" cols="30" rows="10" class="form-control @error('address') is-invalid @enderror" value="{{ old('address')  }}">
                              </textarea>
                                @error('address')
                            <span class="invalid-feedback">
                                {{  $message }}
                            </span> 
                            @enderror
                        </div>
                         <div class="form-group mb-3">
                            <label for="religion">Agama</label>
                            <input type="text" name="religion" id="religion" class="form-control @error('religion') is-invalid @enderror">
                            @error('religion')
                            <span class="invalid-feedback">
                                {{  $message }}
                            </span>
                            @enderror
                        </input>
                        </div>
                             <div class="form-group mb-3">
                                  <label for="status">Status</label>
                              <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
                            @error('status')
                            <span class="invalid-feedback">
                                {{  $message }}
                            </span>
                            @enderror
                                 <option value="active">Aktif</option>
                                  <option value="moved">Pindah</option>
                                  <option value="deceased">Keluar</option>
                             </select>
                             </div>
              
                             <div class="card-footer">
                                 <div class="d-flex justify-content-end" style="gap: 10px;">
                                     <a href="/resident" class="btn btn-outline btn-secondary">Kembali</a>

                                    <button type="submit" class="btn btn-primary">Save</button>
                             </div>
                        </div>
                     </div>
                </div>
            </form>
        </div>
    </div>
@endsection