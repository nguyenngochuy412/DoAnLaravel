@extends('admin.layout.master')

@section('content')
    <!--**********************************
	Content body start
***********************************-->
<div class="content-body">
	<div class="container-fluid">
		<!-- row -->
			<div class="row">
				<div class="col-xl-12">
                    <form method="POST" action="{{ route('admin.film.update',['id' => $film->id]) }}" enctype="multipart/form-data">
                        @csrf
                        {{ $errors ?? dd($errors->all()) }}
                        <div class="mb-3">
                            <h3>Name:</h3>
                            <input value='{{ old('name') ?? $film->name }}' id="name" type="text" class="form-control" placeholder="Enter name" name="name">
                            @error('name')
                                <span style="color: red">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <h3>Slug:</h3>
                            <input value='{{ old('slug') ?? $film->slug }}' id="slug" type="text" class="form-control" name="slug">
                        </div>
                        <div class="mb-3">
                            <h3>Description:</h3>
                            <div class="card h-auto">
								<div class="card-body custom-ekeditor pt-4">
									<textarea id="description" name="description">{!! old('description') ?? $film->description !!}</textarea>
								</div>
							</div>
                            @error('description')
                                <span style="color: red">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <h3>Image Big:</h3>
                            <input type="file" name="image_big" class="form-control" id="image_big">
                            @error('image_big')
                                <span style="color: red">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <h3>Image 1:</h3>
                            <input type="file" name="image_1" class="form-control" id="image_1">
                            @error('image_1')
                                <span style="color: red">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <h3>Image 2:</h3>
                            <input type="file" name="image_2" class="form-control" id="image_2">
                            @error('image_2')
                                <span style="color: red">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <h3>Image 3:</h3>
                            <input type="file" name="image_3" class="form-control" id="image_3">
                            @error('image_3')
                                <span style="color: red">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <h3>Demo:</h3>
                            <input type="text" name="demo" class="form-control" value='{{ old('demo') ?? $film->demo }}'>
                            @error('demo')
                                <span style="color: red">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <h3>Film Category</h3>
                            <select class="form-control" name="film_category_id" id="film_category_id">
                                <option value="">---Please Select---</option>
                                @foreach ($filmCategories as $filmCategory )
                                    <option {{ old('film_category_id') ?? $film->film_category_id == $filmCategory->id ? 'selected' : '' }} value="{{ $filmCategory->id }}">{{$filmCategory->name}}</option>
                                @endforeach
                            </select>
                            @error('film_category_id')
                                <span style="color: red">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <h3>Cinema</h3>
                            <select class="form-control" name="cinema_film_id" >
                                <option value="">---Please Select---</option>
                                @foreach ($cinemas as $cinema )
                                    <option {{ old('cinema_film_id') ?? $film->cinema_film_id == $cinema->id ? 'selected' : '' }} value="{{ $cinema->id }}">{{$cinema->name}}</option>
                                @endforeach
                            </select>
                            @error('film_category_id')
                                <span style="color: red">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <h3>Time</h3>
                            <input type="time" value={{ old('time') ?? $film->time }} class="form-control" name="time" id="time">

                            @error('time')
                                <span style="color: red">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Upadte</button>
                    </form>
				</div>
			</div>
		</div>
	</div>
</div>
<!--**********************************
	Content body end
***********************************-->
@endsection

@section('js-custom')
    <script type="text/javascript">
        $(document).ready(function() {
            ClassicEditor
                .create( document.querySelector( '#description' ), {
                    ckfinder: {
                        uploadUrl:'{{ route('admin.film.image.upload').'?_token='.csrf_token() }}'
                    }
                })
                .catch( error => {
                    console.error( error );
                });

                $('#name').on('keyup', function(){ //keypress
                var nameValue = $(this).val();
                console.log(nameValue);

                $.ajax({
                    method: 'POST', //method of form
                    url: '{{ route('admin.film.slug') }}', //action of form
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
        })
    </script>
@endsection