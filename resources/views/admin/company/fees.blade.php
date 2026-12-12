@extends('admin.master')

@section('content')
<section class="content pt-3">
  <div class="container-fluid">
    <div class="row justify-content-md-center">
      <div class="col-md-12">

        @if(session('success'))
          <div class="alert alert-success pt-3 mb-3">{{ session('success') }}</div>
        @endif

        @if($errors->any())
          <div class="alert alert-danger mb-3">
            <ul class="mb-0">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <div class="card card-secondary">
          <div class="card-header">
            <h3 class="card-title">Fees</h3>
          </div>

          <form action="{{ route('admin.fees') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
                <div class="form-group">
                    <label>Fees <span class="text-danger">*</span></label>
                    <textarea name="fees" class="form-control summernote @error('fees') is-invalid @enderror" rows="4">{!! $fees->long_description !!}</textarea>
                </div>

                <div class="form-group">
                    <label>Funding Policy PDF</label>
                    @if ($fees->image)
                        <div class="mb-2">
                            <a href="{{ asset('images/master/' . $fees->image) }}" target="_blank"
                              class="btn btn-sm btn-outline-info">
                                <i class="fas fa-file-pdf"></i> View current file
                            </a>
                        </div>
                    @endif
                    <input type="file" name="image" accept=".pdf,application/pdf"
                          class="form-control @error('image') is-invalid @enderror">
                    @error('image')
                        <span class="invalid-feedback d-block" role="alert">{{ $message }}</span>
                    @enderror
                    <small class="form-text text-muted">Upload a new PDF to replace the existing one (max 5 MB).</small>
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-secondary">Update</button>
            </div>
          </form>


        </div>

      </div>
    </div>
  </div>
</section>
@endsection