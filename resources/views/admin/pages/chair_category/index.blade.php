@extends('admin.layout.master')


@section('content')
    <!--**********************************
        Content body start
    ***********************************-->
    <div class="content-body">
        <!-- row -->
        <div class="container-fluid">

            @if(session('msg'))
                <div class="alert alert-success" role="alert">
                    {{ session('msg') }}
                </div>
            @endif
            <div class="row">
                <div class="col-lg-12">
                    <div class="table-responsive rounded card-table">
                        <div class="flex">
                            <div class="dropdown custom-dropdown mb-md-4 mb-2">
                                <button type="button" class="btn btn-primary light d-flex align-items-center svg-btn" data-bs-toggle="dropdown" aria-expanded="false">
                                    <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M24.5 6.125H12.25C12.25 5.15987 11.4651 4.375 10.5 4.375H8.75C7.78487 4.375 7 5.15987 7 6.125H3.5C3.017 6.125 2.625 6.51612 2.625 7C2.625 7.48388 3.017 7.875 3.5 7.875H7C7 8.84013 7.78487 9.625 8.75 9.625H10.5C11.4651 9.625 12.25 8.84013 12.25 7.875H24.5C24.983 7.875 25.375 7.48388 25.375 7C25.375 6.51612 24.983 6.125 24.5 6.125ZM8.75 7.875V6.125H10.5L10.5009 6.9965C10.5009 6.99825 10.5 6.99913 10.5 7C10.5 7.00087 10.5009 7.00175 10.5009 7.0035V7.875H8.75Z" fill="#EA7A9A" />
                                        <path d="M24.5 13.125H19.25C19.25 12.1599 18.4651 11.375 17.5 11.375H15.75C14.7849 11.375 14 12.1599 14 13.125H3.5C3.017 13.125 2.625 13.5161 2.625 14C2.625 14.4839 3.017 14.875 3.5 14.875H14C14 15.8401 14.7849 16.625 15.75 16.625H17.5C18.4651 16.625 19.25 15.8401 19.25 14.875H24.5C24.983 14.875 25.375 14.4839 25.375 14C25.375 13.5161 24.983 13.125 24.5 13.125ZM15.75 14.875V13.125H17.5L17.5009 13.9965C17.5009 13.9983 17.5 13.9991 17.5 14C17.5 14.0009 17.5009 14.0017 17.5009 14.0035V14.875H15.75Z" fill="#EA7A9A" />
                                        <path d="M24.5 20.125H12.25C12.25 19.1599 11.4651 18.375 10.5 18.375H8.75C7.78487 18.375 7 19.1599 7 20.125H3.5C3.017 20.125 2.625 20.5161 2.625 21C2.625 21.4839 3.017 21.875 3.5 21.875H7C7 22.8401 7.78487 23.625 8.75 23.625H10.5C11.4651 23.625 12.25 22.8401 12.25 21.875H24.5C24.983 21.875 25.375 21.4839 25.375 21C25.375 20.5161 24.983 20.125 24.5 20.125ZM8.75 21.875V20.125H10.5L10.5009 20.9965C10.5009 20.9983 10.5 20.9991 10.5 21C10.5 21.0009 10.5009 21.0017 10.5009 21.0035V21.875H8.75Z" fill="#EA7A9A" />
                                    </svg>
                                    <span class="fs-16 ms-3">Filter</span>
                                    <i class="fa fa-angle-down scale5 ms-3"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a class="dropdown-item" href="javascript:void(0);">2020</a>
                                    <a class="dropdown-item" href="javascript:void(0);">2019</a>
                                    <a class="dropdown-item" href="javascript:void(0);">2018</a>
                                    <a class="dropdown-item" href="javascript:void(0);">2017</a>
                                    <a class="dropdown-item" href="javascript:void(0);">2016</a>
                                </div>
                            </div>
                            <div class="margin-left">
                                <a href="{{ route('admin.chair_category.create') }}" class="btn btn-primary">Create New Chair Category</a>
                            </div>
                        </div>
                        @foreach ($rooms as $rooms)
                            <h2>Room: {{ $rooms->name }}</h2>
                            @foreach ($rooms->timeFilms as $timeFilms)
                                <h4>From:{{ $timeFilms->start }} To: {{ $timeFilms->end }}</h4>
                                <table class="table border-no order-table mb-4 table-responsive-lg dataTablesCard" id="example5">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Chair Category Name</th>
                                            <th>Hang ngang</th>
                                            <th>Hang doc</th>
                                            <th>Gia</th>
                                            <th>So luong ghe</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($timeFilms->chairCategories as $chairCategories)
                                            <tr class="alert alert-dismissible border-0">
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $chairCategories->name }}</td>
                                                <td>{{ $chairCategories->row }}</td>
                                                <td>{{ $chairCategories->col }}</td>
                                                <td>{{ number_format($chairCategories->price, 3) }}đ</td>
                                                <td>{{ count($chairCategories->chairs) }}</td>
                                                <td>
                                                    <div class="dropdown">
                                                        <a href="javascript:void(0)" data-bs-toggle="dropdown" aria-expanded="false">
                                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#3E4954" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                                <path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#3E4954" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                                <path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#3E4954" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                            </svg>
                                                        </a>
                                                        <div class="dropdown-menu dropdown-menu-end">
                                                            <a class="dropdown-item" href="javascript:void(0);">
                                                                <form action="{{ route('admin.chair_category.destroy', ['id' => $chairCategories->id]) }}" method="POST">
                                                                    @csrf
                                                                    <button type="submit" class="btn btn-primary">Delete</button>
                                                                </form>
                                                            </a>
                                                            <a href="javascript:void(0);" data-bs-dismiss="alert" aria-label="Close" class="dropdown-item">
                                                                <a href="{{ route('admin.chair_category.detail', ['id' => $chairCategories->id])}}" class="btn btn-primary userEdit_1">Detail</a>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endforeach
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--**********************************
        Content body end
    ***********************************-->
@endsection