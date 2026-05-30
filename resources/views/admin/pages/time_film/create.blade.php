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
            <form method="POST" action="{{ route('admin.time_film.store') }}">
                @csrf
                {{ $errors ?? dd($errors->all()) }}
                <div class="mb-3">
                    <h3>Start:</h3>
                    <input value='{{ old('start') }}' type="time" class="form-control" placeholder="Enter start" name="start">
                    @error('start')
                        <span style="color: red">{{ $message }}</span>
                    @enderror
                </div>
                <div class="mb-3">
                    <h3>Film</h3>
                    <select class="form-control" name="film_id">
                        <option value="">---Please Select---</option>
                        @foreach ($films as $film )
                            <option {{ old('film_id') == $film->id ? 'selected' : '' }} value="{{ $film->id }}">{{$film->name}}</option>
                        @endforeach
                    </select>
                    @error('film_id')
                        <span style="color: red">{{ $message }}</span>
                    @enderror
                </div>
                <div class="mb-3">
                    <h3>Room</h3>
                    <select class="form-control" name="room_time_id">
                        <option value="">---Please Select---</option>
                        @foreach ($rooms as $room )
                            @if($room->status === 1) 
                                <option {{ old('room_time_id') == $room->id ? 'selected' : '' }} value="{{ $room->id }}">{{$room->name}}</option>
                            @endif
                        @endforeach
                    </select>
                    @error('room_time_id')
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