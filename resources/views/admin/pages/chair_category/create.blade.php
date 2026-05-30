@extends('admin.layout.master')

@section('content')
    <div class="content-body">
        <div class="container-fluid">
            <!-- row -->
                <div class="row">
                    <div class="col-xl-12">
                        <form method="POST" action="{{ route('admin.chair_category.store') }}">
                            @csrf
                            {{ $errors ?? dd($errors->all()) }}
                            <div class="mb-3">
                                <h3>Ten ghe:</h3>
                                <input type="text" class="form-control" placeholder="Enter row" name="name">
                                @error('name')
                                    <span style="color: red">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <h3>Hàng ngang:</h3>
                                <input type="text" class="form-control" placeholder="Enter row" name="row">
                                {{-- @error('name')
                                    <span style="color: red">{{ $message }}</span>
                                @enderror --}}
                            </div>
                            <div class="mb-3">
                                <h3>Hàng dọc:</h3>
                                <input type="number" class="form-control" placeholder="Enter colunm" name="col">
                            </div>
                            <div class="mb-3">
                                <h3>Price:</h3>
                                <input type="number" class="form-control" placeholder="Enter price"  name="price">
                            </div>
                            <div class="mb-3">
                                <h3>Chon gio:</h3>
                                <select class="form-control" name="time_id">
                                    <option value="">---Please Select---</option>
                                    @foreach ($timeFilms as $timeFilm ) 
                                        <option value="{{ $timeFilm->id }}">{{$timeFilm->start}}-{{$timeFilm->end}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Create</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
