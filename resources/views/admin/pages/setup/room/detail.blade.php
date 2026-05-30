@extends('admin.layout.master')

@section('content')
    <div class="content-body">
        <!-- row -->
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="table-responsive rounded card-table">
                        <table class="table border-no order-table mb-4 table-responsive-lg dataTablesCard" id="example5">
                            <div class="margin-bottom">
                                <form action="{{ route('admin.room.update', ['id' => $room->id])}}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <h3>Name:</h3>
                                        <input value='{{ old('name') ?? $room->name }}' type="text" name="name" class="form-control" placeholder="Room name">
                                        @error('name')
                                            <span style="color: red"> {{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <h3>Status:</h3>
                                        <select name="status" class="form-control">
                                            <option {{ old('status') ?? $room->status == '1' ? 'selected' : ''}} value="1">On</option>
                                            <option {{ old('status') ?? $room->status == '0' ? 'selected' : ''}} value="0">Off</option>
                                        </select>
                                        @error('status')
                                            <span style="color: red"> {{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <h3>Date:</h3>
                                        <select name="date_id" class="form-control">
                                            <option value="">Vui lòng chọn cinema</option>
                                            @foreach ($dates as $date )
                                                <option {{ old('date_id') ?? $date->date_id == $date->id ? 'selected' : '' }} value="{{ $date->id }}">{{$date->date}}</option>
                                            @endforeach
                                        </select>
                                        @error('date_id')
                                            <span style="color: red"> {{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="margin-setup-2-left">
                                        <button class="btn btn-primary">Update Room</button>
                                    </div>
                                </form>
                            </div>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection