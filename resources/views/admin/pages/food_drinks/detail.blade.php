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
                    <form method="POST" action="{{ route('admin.food_drinks.update', ['id' => $food_drink->id]) }}" enctype="multipart/form-data">
                        @csrf
                        {{ $errors ?? dd($errors->all()) }}
                        <div class="mb-3">
                            <h3>Name:</h3>
                            <input value='{{ old('name') ?? $food_drink->name}}' id="name" type="text" class="form-control" placeholder="Enter name" name="name">
                            @error('name')
                                <span style="color: red">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <h3>Price:</h3>
                            <input value='{{ old('price') ?? $food_drink->price }}' type="number" class="form-control" placeholder="Enter price"  name="price">
                            @error('price')
                                <span style="color: red">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <h3>Qty:</h3>
                            <input value='{{ old('qty') ?? $food_drink->qty }}' type="number" class="form-control" placeholder="Enter quanlity"  name="qty">
                            @error('qty')
                                <span style="color: red">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <h3>Image</h3>
                            <input type="file" name="image_url" class="form-control" id="image_url">
                            @error('image_url')
                                <span style="color: red">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <h3>Cinema</h3>
                            <select class="form-control" name="cinema_food_drinks_id" >
                                <option value="">---Please Select---</option>
                                @foreach ($cinemas as $cinema )
                                    <option {{ old('cinema_food_drinks_id ') ?? $food_drink->cinema_food_drinks_id == $cinema->id ? 'selected' : '' }} value="{{ $cinema->id }}">{{$cinema->name}}</option>
                                @endforeach
                            </select>
                            @error('cinema_food_drinks_id')
                                <span style="color: red">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Create</button>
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