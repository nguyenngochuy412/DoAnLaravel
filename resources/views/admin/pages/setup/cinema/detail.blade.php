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
                                <form action="{{ route('admin.cinema.update',['id' => $cinema->id])}}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <h3>Name Cinema:</h3>
                                        <input value='{{ old('name') ?? $cinema->name }}' type="text" name="name" class="form-control" placeholder="Cinema name">
                                        @error('name_cinema')
                                            <span style="color: red"> {{ $message }} </span>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <h3>Address Cinema:</h3>
                                        <input value='{{ old('address') ?? $cinema->address }}' type="text" name="address" class="form-control" placeholder="Cinema address">
                                        @error('address')
                                            <span style="color: red"> {{ $message }} </span>
                                        @enderror
                                    </div>
                                     <button type="submit" class="btn btn-primary">Upadte</button>
                                </form>
                            </div>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection