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
                                <form action="{{ route('admin.date.update', ['id' => $date->id])}}" method="POST">
                                    @csrf
                                    <div class="flex-setup">
                                        <input id="date" type="date" class="form-control" name="date" value="{{ $dateNew }}">
                                        <select name="cinema_id" class="form-control">
                                            @foreach ($cinemas as $cinema )
                                                <option value="{{ $cinema->id }}">{{$cinema->name}}</option>
                                            @endforeach
                                        </select>
                                        <div class="margin-setup-3-left">
                                            <button class="btn btn-primary">Update Date</button>
                                        </div>
                                    </div>
                                    @error('date')
                                        <span style="color: red">{{ $message }}</span>
                                    @enderror
                                </form>
                            </div>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection