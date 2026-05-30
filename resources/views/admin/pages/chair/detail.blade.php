@extends('admin.layout.master')

@section('content')
    <div class="content-body">
        <div class="container-fluid">
            <!-- row -->
                <div class="row">
                    <div class="col-xl-12">
                        <form method="POST" action="{{ route('admin.chair.update', ['id' => $chair->id]) }}">
                            @csrf
                            {{ $errors ?? dd($errors->all()) }}
                            <div class="mb-3">
                                <h3>Tinh trang ghe:</h3>
                                <select name="status" class="form-control">
                                    <option {{ old('status') ?? $chair->status == '1' ? 'selected' : ''}} value="1">On</option>
                                    <option {{ old('status') ?? $chair->status == '0' ? 'selected' : ''}}value="0">Off</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <h3>Chon the loai ghe</h3>
                                <select class="form-control" name="chair_category_id" id="chair_category_id">
                                    <option value="">---Please Select---</option>
                                    @foreach ($chairCategories as $chairCategory )
                                        <option {{ old('chair_category_id') ?? $chair->chair_category_id == $chairCategory->id ? 'selected' : '' }} value="{{ $chairCategory->id }}">{{$chairCategory->name.'-'.$chairCategory->row}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
