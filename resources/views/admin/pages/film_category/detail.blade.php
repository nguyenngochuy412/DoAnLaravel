@extends('admin.layout.master')

@section('content')
    <div class="content-body">
        <div class="container-fluid">
            <!-- row -->
                <div class="row">
                    <div class="col-xl-12">
                        <form method="POST" action="{{ route('admin.film_category.update', ['id' => $filmCategory->id]) }}">
                            @csrf
                            <div class="mb-3">
                                <h3>Name:</h3>
                                <input id="name" type="text" class="form-control" placeholder="Enter name" name="name" value="{{ old('name') ?? $filmCategory->name }}">
                                @error('name')
                                    <span style="color: red">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <h3>Slug:</h3>
                                <input id="slug" type="text" class="form-control" name="slug" value="{{ old('slug') ?? $filmCategory->slug }}">
                                @error('slug')
                                    <span style="color: red">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <h3>Note:</h3>
                                <div class="card h-auto">
                                    <div class="card-body custom-ekeditor pt-4">
                                        <textarea id="ckeditor" name="note" >{!! old('note') ?? $filmCategory->note !!}</textarea>
                                    </div>
                                </div>
                                @error('note')
                                    <span style="color: red">{{ $message }}</span>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js-custom')
  <script type="text/javascript">
    $(document).ready(function() {
      //selector
      $('#name').on('keyup', function(){ //keypress
        var nameValue = $(this).val();
        console.log(nameValue);

        $.ajax({
          method: 'POST', //method of form
          url: '{{ route('admin.film_category.slug') }}', //action of form
          data: {
            name: nameValue,
            _token: '{{ csrf_token() }}'
          },

          success: function(response) {
            //Fill data to input
             console.log(response);
            $('#slug').val(response.slug);
          }
        });
      });
    });
  </script>
@endsection