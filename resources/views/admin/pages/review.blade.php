@extends('admin.layout.master')

@section('content')
    <!--**********************************
        Content body start
    ***********************************-->
    <div class="content-body">
        <!-- row -->
        <div class="container-fluid">
            <div class="d-sm-flex d-block align-items-end">
                <div class="card-action card-tabs mb-sm-4 mb-3 me-auto">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#All" role="tab" aria-selected="true">
                                All
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#Published" role="tab" aria-selected="false">
                                Published
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#Today" role="tab" aria-selected="false">
                                Deleted
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="dropdown custom-dropdown mb-4">
                    <div class="btn btn-sm btn-primary light d-flex align-items-center svg-btn" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M22.4281 2.856H21.8681V1.428C21.8681 0.56 21.2801 0 20.4401 0C19.6001 0 19.0121 0.56 19.0121 1.428V2.856H9.71606V1.428C9.71606 0.56 9.15606 0 8.28806 0C7.42006 0 6.86006 0.56 6.86006 1.428V2.856H5.57206C2.85606 2.856 0.560059 5.152 0.560059 7.868V23.016C0.560059 25.732 2.85606 28.028 5.57206 28.028H22.4281C25.1441 28.028 27.4401 25.732 27.4401 23.016V7.868C27.4401 5.152 25.1441 2.856 22.4281 2.856ZM5.57206 5.712H22.4281C23.5761 5.712 24.5841 6.72 24.5841 7.868V9.856H3.41606V7.868C3.41606 6.72 4.42406 5.712 5.57206 5.712ZM22.4281 25.144H5.57206C4.42406 25.144 3.41606 24.136 3.41606 22.988V12.712H24.5561V22.988C24.5841 24.136 23.5761 25.144 22.4281 25.144Z" fill="#2F4CDD"></path></g></svg>
                        <div class="text-start ms-3">
                            <span class="d-block fs-16">Filter Periode</span>
                            <small class="d-block fs-13">4 June 2020 - 4 July 2020</small>
                        </div>
                        <i class="fa fa-angle-down scale5 ms-3"></i>
                    </div>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" href="javascript:void(0);">4 June 2020 - 4 July 2020</a>
                        <a class="dropdown-item" href="javascript:void(0);">5 july 2020 - 4 Aug 2020</a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-9 col-xxl-8">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="All">
                                    <div class="card">
                                        <div class="card-header border-0 pb-0 d-sm-flex d-block">
                                            <div>
                                                <h4 class="card-title mb-1 fs-28 font-w600">Recent Review</h4>
                                                <p class="mb-0">Here is customer review about your restaurant </p>
                                            </div>

                                            <select class="form-control style-2 me-3 default-select mb-3 mt-sm-0 mt-3">
                                                <option>Latest</option>
                                                <option>OLD</option>
                                            </select>
                                        </div>
                                        <div class="card-body p-0">
                                            <div class="media review-box">
                                                <img class="me-3 img-fluid btn-rounded" width="55" src="images/avatar/1.jpg" alt="DexignZone">
                                                <div class="media-body">
                                                    <h4 class="mt-0 mb-0 text-black">Glee Smiley</h4>
                                                    <ul class="review-meta mb-3 d-block d-sm-flex align-items-center">
                                                        <li class="me-3"><small>Head Marketing</small></li>
                                                        <li class="me-3"><small>24 June 2020</small></li>
                                                        <li class="ms-auto mt-sm-0 mt-3"><span class="badge badge-rounded bg-primary font-w500 ">Excelent</span></li>
                                                    </ul>
                                                    <p class="mb-3">We recently had dinner with friends at David CC and we all walked away with a great experience. Good food, pleasant environment, personal attention through all the evening. Thanks to the team and we will be back!</p>
                                                </div>
                                                <div class="media-footer align-self-center">
                                                    <div class="star-review text-md-center">
                                                        <span class="text-secondary">4.5</span>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-gray"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="media review-box">
                                                <img class="me-3 img-fluid btn-rounded" width="55" src="images/avatar/2.jpg" alt="DexignZone">
                                                <div class="media-body">
                                                    <h4 class="mt-0 mb-0 text-black">Samuel Hawkins</h4>
                                                    <ul class="review-meta mb-3 d-block d-sm-flex align-items-center">
                                                        <li class="me-3"><small>Head Marketing</small></li>
                                                        <li class="me-3"><small>24 June 2020</small></li>
                                                        <li class="ms-auto  mt-sm-0 mt-3">
                                                            <span class="badge badge-rounded bg-primary font-w500 mb-1">Recomended</span>
                                                            <span class="badge badge-rounded bg-primary font-w500 ms-1">Great</span>
                                                        </li>
                                                    </ul>
                                                    <p class="mb-3">We recently had dinner with friends at David CC and we all walked away with a great experience. Good food, pleasant environment, personal attention through all the evening. Thanks to the team and we will be back!</p>
                                                </div>
                                                <div class="media-footer align-self-center">
                                                    <div class="star-review text-md-center">
                                                        <span class="text-secondary">4.8</span>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-gray"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="media review-box">
                                                <img class="me-3 img-fluid btn-rounded" width="55" src="images/avatar/3.jpg" alt="DexignZone">
                                                <div class="media-body">
                                                    <h4 class="mt-0 mb-0 text-black">Dicky Sitompul</h4>
                                                    <ul class="review-meta mb-3 d-block d-sm-flex align-items-center">
                                                        <li class="me-3"><small>Head Marketing</small></li>
                                                        <li class="me-3"><small>24 June 2020</small></li>
                                                        <li class="ms-auto  mt-sm-0 mt-3"><span class="badge badge-rounded bg-primary font-w500">Excelent</span></li>
                                                    </ul>
                                                    <p class="mb-3">We recently had dinner with friends at David CC and we all walked away with a great experience. Good food, pleasant environment, personal attention through all the evening. Thanks to the team and we will be back!</p>
                                                </div>
                                                <div class="media-footer align-self-center">
                                                    <div class="star-review text-md-center">
                                                        <span class="text-secondary">4.0</span>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-gray"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="media review-box">
                                                <img class="me-3 img-fluid btn-rounded" width="55" src="images/avatar/4.jpg" alt="DexignZone">
                                                <div class="media-body">
                                                    <h4 class="mt-0 mb-0 text-black">Dracule Mihawk</h4>
                                                    <ul class="review-meta mb-3 d-block d-sm-flex align-items-center">
                                                        <li class="me-3"><small>Head Marketing</small></li>
                                                        <li class="me-3"><small>24 June 2020</small></li>
                                                    </ul>
                                                    <p class="mb-3">We recently had dinner with friends at David CC and we all walked away with a great experience. Good food, pleasant environment, personal attention through all the evening. Thanks to the team and we will be back!</p>
                                                </div>
                                                <div class="media-footer align-self-center">
                                                    <div class="star-review text-md-center">
                                                        <span class="text-secondary">2.0</span>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-gray"></i>
                                                        <i class="fa fa-star text-gray"></i>
                                                        <i class="fa fa-star text-gray"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="media review-box">
                                                <img class="me-3 img-fluid btn-rounded" width="55" src="images/avatar/5.jpg" alt="DexignZone">
                                                <div class="media-body">
                                                    <h4 class="mt-0 mb-0 text-black">Samuel Hawkins</h4>
                                                    <ul class="review-meta mb-3 d-block d-sm-flex align-items-center">
                                                        <li class="me-3"><small>Head Marketing</small></li>
                                                        <li class="me-3"><small>24 June 2020</small></li>
                                                        <li class="ms-auto  mt-sm-0 mt-3">
                                                            <span class="badge badge-rounded bg-primary font-w500 mb-1">Delcious</span>
                                                            <span class="badge badge-rounded bg-primary font-w500 ms-1 mb-1">Excelent</span>
                                                            <span class="badge badge-rounded bg-primary font-w500 ms-1">Good Services</span>
                                                        </li>
                                                    </ul>
                                                    <p class="mb-3">We recently had dinner with friends at David CC and we all walked away with a great experience. Good food, pleasant environment, personal attention through all the evening. Thanks to the team and we will be back!</p>
                                                </div>
                                                <div class="media-footer align-self-center">
                                                    <div class="star-review text-md-center">
                                                        <span class="text-secondary">3.0</span>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-gray"></i>
                                                        <i class="fa fa-star text-gray"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="media review-box">
                                                <img class="me-3 img-fluid btn-rounded" width="55" src="images/avatar/1.jpg" alt="DexignZone">
                                                <div class="media-body">
                                                    <h4 class="mt-0 mb-0 text-black">Sanji Lee</h4>
                                                    <ul class="review-meta mb-3 d-block d-sm-flex align-items-center">
                                                        <li class="me-3"><small>Head Marketing</small></li>
                                                        <li class="me-3"><small>24 June 2020</small></li>
                                                        <li class="ms-auto  mt-sm-0 mt-3"><span class="badge badge-rounded bg-primary font-w500">Excelent</span></li>
                                                    </ul>
                                                    <p class="mb-3">We recently had dinner with friends at David CC and we all walked away with a great experience. Good food, pleasant environment, personal attention through all the evening. Thanks to the team and we will be back!</p>
                                                </div>
                                                <div class="media-footer align-self-center">
                                                    <div class="star-review text-md-center">
                                                        <span class="text-secondary">1.0</span>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-gray"></i>
                                                        <i class="fa fa-star text-gray"></i>
                                                        <i class="fa fa-star text-gray"></i>
                                                        <i class="fa fa-star text-gray"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-footer border-0 text-center">
                                            <nav>
                                                <ul class="pagination style-1 mb-0">
                                                    <li class="page-item page-indicator">
                                                        <a class="page-link" href="javascript:void(0)">
                                                            <i class="la la-angle-left"></i>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <ul>
                                                            <li class="page-item active"><a class="page-link" href="javascript:void(0)">1</a></li>
                                                            <li class="page-item"><a class="page-link" href="javascript:void(0)">2</a></li>
                                                            <li class="page-item"><a class="page-link" href="javascript:void(0)">3</a></li>
                                                            <li class="page-item"><a class="page-link" href="javascript:void(0)">4</a></li>
                                                        </ul>
                                                    </li>
                                                    <li class="page-item page-indicator">
                                                        <a class="page-link" href="javascript:void(0)">
                                                            <i class="la la-angle-right"></i>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </nav>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="Published">
                                    <div class="card">
                                        <div class="card-header border-0 pb-0 d-sm-flex d-block">
                                            <div>
                                                <h4 class="card-title mb-1 fs-28 font-w600">Published</h4>
                                                <p class="mb-0">Here is customer review about your restaurant </p>
                                            </div>
                                            <div class="dropdown mt-sm-0 mt-3">
                                                <button type="button" class="btn btn-primary dropdown-toggle light fs-14" data-bs-toggle="dropdown" aria-expanded="false">
                                                    Latest
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item" href="javascript:void(0);">Latest</a>
                                                    <a class="dropdown-item" href="javascript:void(0);">OLD</a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body p-0">
                                            <div class="media review-box">
                                                <img class="me-3 img-fluid btn-rounded" width="55" src="images/avatar/1.jpg" alt="DexignZone">
                                                <div class="media-body">
                                                    <h4 class="mt-0 mb-0 text-black">Glee Smiley</h4>
                                                    <ul class="review-meta mb-3 d-block d-sm-flex align-items-center">
                                                        <li class="me-3"><small>Head Marketing</small></li>
                                                        <li class="me-3"><small>24 June 2020</small></li>
                                                        <li class="ms-auto  mt-sm-0 mt-3"><span class="badge badge-rounded bg-primary font-w500">Excelent</span></li>
                                                    </ul>
                                                    <p class="mb-3">We recently had dinner with friends at David CC and we all walked away with a great experience. Good food, pleasant environment, personal attention through all the evening. Thanks to the team and we will be back!</p>
                                                </div>
                                                <div class="media-footer align-self-center">
                                                    <div class="star-review text-md-center">
                                                        <span class="text-secondary">4.5</span>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-gray"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="media review-box">
                                                <img class="me-3 img-fluid btn-rounded" width="55" src="images/avatar/2.jpg" alt="DexignZone">
                                                <div class="media-body">
                                                    <h4 class="mt-0 mb-0 text-black">Samuel Hawkins</h4>
                                                    <ul class="review-meta mb-3 d-block d-sm-flex align-items-center">
                                                        <li class="me-3"><small>Head Marketing</small></li>
                                                        <li class="me-3"><small>24 June 2020</small></li>
                                                        <li class="ms-auto  mt-sm-0 mt-3">
                                                            <span class="badge badge-rounded bg-primary font-w500 mb-1">Recomended</span>
                                                            <span class="badge badge-rounded bg-primary font-w500 ms-1">Great</span>
                                                        </li>
                                                    </ul>
                                                    <p class="mb-3">We recently had dinner with friends at David CC and we all walked away with a great experience. Good food, pleasant environment, personal attention through all the evening. Thanks to the team and we will be back!</p>
                                                </div>
                                                <div class="media-footer align-self-center">
                                                    <div class="star-review text-md-center">
                                                        <span class="text-secondary">4.8</span>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-gray"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="media review-box">
                                                <img class="me-3 img-fluid btn-rounded" width="55" src="images/avatar/3.jpg" alt="DexignZone">
                                                <div class="media-body">
                                                    <h4 class="mt-0 mb-0 text-black">Dicky Sitompul</h4>
                                                    <ul class="review-meta mb-3 d-block d-sm-flex align-items-center">
                                                        <li class="me-3"><small>Head Marketing</small></li>
                                                        <li class="me-3"><small>24 June 2020</small></li>
                                                        <li class="ms-auto  mt-sm-0 mt-3"><span class="badge badge-rounded bg-primary font-w500">Excelent</span></li>
                                                    </ul>
                                                    <p class="mb-3">We recently had dinner with friends at David CC and we all walked away with a great experience. Good food, pleasant environment, personal attention through all the evening. Thanks to the team and we will be back!</p>
                                                </div>
                                                <div class="media-footer align-self-center">
                                                    <div class="star-review text-md-center">
                                                        <span class="text-secondary">4.0</span>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-gray"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="media review-box">
                                                <img class="me-3 img-fluid btn-rounded" width="55" src="images/avatar/1.jpg" alt="DexignZone">
                                                <div class="media-body">
                                                    <h4 class="mt-0 mb-0 text-black">Sanji Lee</h4>
                                                    <ul class="review-meta mb-3 d-block d-sm-flex align-items-center">
                                                        <li class="me-3"><small>Head Marketing</small></li>
                                                        <li class="me-3"><small>24 June 2020</small></li>
                                                        <li class="ms-auto  mt-sm-0 mt-3"><span class="badge badge-rounded bg-primary font-w500">Excelent</span></li>
                                                    </ul>
                                                    <p class="mb-3">We recently had dinner with friends at David CC and we all walked away with a great experience. Good food, pleasant environment, personal attention through all the evening. Thanks to the team and we will be back!</p>
                                                </div>
                                                <div class="media-footer align-self-center">
                                                    <div class="star-review text-md-center">
                                                        <span class="text-secondary">1.0</span>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-gray"></i>
                                                        <i class="fa fa-star text-gray"></i>
                                                        <i class="fa fa-star text-gray"></i>
                                                        <i class="fa fa-star text-gray"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-footer border-0 text-center py-4">
                                            <nav>
                                                <ul class="pagination style-1 mb-0">
                                                    <li class="page-item page-indicator">
                                                        <a class="page-link" href="javascript:void(0)">
                                                            <i class="la la-angle-left"></i>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <ul>
                                                            <li class="page-item active"><a class="page-link" href="javascript:void(0)">1</a></li>
                                                            <li class="page-item"><a class="page-link" href="javascript:void(0)">2</a></li>
                                                            <li class="page-item"><a class="page-link" href="javascript:void(0)">3</a></li>
                                                            <li class="page-item"><a class="page-link" href="javascript:void(0)">4</a></li>
                                                        </ul>
                                                    </li>
                                                    <li class="page-item page-indicator">
                                                        <a class="page-link" href="javascript:void(0)">
                                                            <i class="la la-angle-right"></i>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </nav>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="Today">
                                    <div class="card">
                                        <div class="card-header border-0 pb-0 d-sm-flex d-block">
                                            <div>
                                                <h4 class="card-title mb-1 fs-28 font-w600">Today</h4>
                                                <p class="mb-0">Here is customer review about your restaurant </p>
                                            </div>
                                            <div class="dropdown mt-sm-0 mt-3">
                                                <button type="button" class="btn btn-primary dropdown-toggle light fs-14" data-bs-toggle="dropdown" aria-expanded="false">
                                                    Latest
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item" href="javascript:void(0);">Latest</a>
                                                    <a class="dropdown-item" href="javascript:void(0);">OLD</a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body p-0">
                                            <div class="media review-box">
                                                <img class="me-3 img-fluid btn-rounded" width="55" src="images/avatar/1.jpg" alt="DexignZone">
                                                <div class="media-body">
                                                    <h4 class="mt-0 mb-0 text-black">Glee Smiley</h4>
                                                    <ul class="review-meta mb-3 d-block d-sm-flex align-items-center">
                                                        <li class="me-3"><small>Head Marketing</small></li>
                                                        <li class="me-3"><small>24 June 2020</small></li>
                                                        <li class="ms-auto  mt-sm-0 mt-3"><span class="badge badge-rounded bg-primary font-w500">Excelent</span></li>
                                                    </ul>
                                                    <p class="mb-3">We recently had dinner with friends at David CC and we all walked away with a great experience. Good food, pleasant environment, personal attention through all the evening. Thanks to the team and we will be back!</p>
                                                </div>
                                                <div class="media-footer align-self-center">
                                                    <div class="star-review text-md-center">
                                                        <span class="text-secondary">4.5</span>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-gray"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="media review-box">
                                                <img class="me-3 img-fluid btn-rounded" width="55" src="images/avatar/2.jpg" alt="DexignZone">
                                                <div class="media-body">
                                                    <h4 class="mt-0 mb-0 text-black">Samuel Hawkins</h4>
                                                    <ul class="review-meta mb-3 d-block d-sm-flex align-items-center">
                                                        <li class="me-3"><small>Head Marketing</small></li>
                                                        <li class="me-3"><small>24 June 2020</small></li>
                                                        <li class="ms-auto  mt-sm-0 mt-3">
                                                            <span class="badge badge-rounded bg-primary font-w500 mb-1">Recomended</span>
                                                            <span class="badge badge-rounded bg-primary font-w500 ms-1">Great</span>
                                                        </li>
                                                    </ul>
                                                    <p class="mb-3">We recently had dinner with friends at David CC and we all walked away with a great experience. Good food, pleasant environment, personal attention through all the evening. Thanks to the team and we will be back!</p>
                                                </div>
                                                <div class="media-footer align-self-center">
                                                    <div class="star-review text-md-center">
                                                        <span class="text-secondary">4.8</span>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-gray"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="media review-box">
                                                <img class="me-3 img-fluid btn-rounded" width="55" src="images/avatar/1.jpg" alt="DexignZone">
                                                <div class="media-body">
                                                    <h4 class="mt-0 mb-0 text-black">Sanji Lee</h4>
                                                    <ul class="review-meta mb-3 d-block d-sm-flex align-items-center">
                                                        <li class="me-3"><small>Head Marketing</small></li>
                                                        <li class="me-3"><small>24 June 2020</small></li>
                                                        <li class="ms-auto  mt-sm-0 mt-3"><span class="badge badge-rounded bg-primary font-w500">Excelent</span></li>
                                                    </ul>
                                                    <p class="mb-3">We recently had dinner with friends at David CC and we all walked away with a great experience. Good food, pleasant environment, personal attention through all the evening. Thanks to the team and we will be back!</p>
                                                </div>
                                                <div class="media-footer align-self-center">
                                                    <div class="star-review text-md-center">
                                                        <span class="text-secondary">1.0</span>
                                                        <i class="fa fa-star text-primary"></i>
                                                        <i class="fa fa-star text-gray"></i>
                                                        <i class="fa fa-star text-gray"></i>
                                                        <i class="fa fa-star text-gray"></i>
                                                        <i class="fa fa-star text-gray"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-footer border-0 text-center py-4">
                                            <nav>
                                                <ul class="pagination style-1 mb-0">
                                                    <li class="page-item page-indicator">
                                                        <a class="page-link" href="javascript:void(0)">
                                                            <i class="la la-angle-left"></i>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <ul>
                                                            <li class="page-item active"><a class="page-link" href="javascript:void(0)">1</a></li>
                                                            <li class="page-item"><a class="page-link" href="javascript:void(0)">2</a></li>
                                                            <li class="page-item"><a class="page-link" href="javascript:void(0)">3</a></li>
                                                            <li class="page-item"><a class="page-link" href="javascript:void(0)">4</a></li>
                                                        </ul>
                                                    </li>
                                                    <li class="page-item page-indicator">
                                                        <a class="page-link" href="javascript:void(0)">
                                                            <i class="la la-angle-right"></i>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </nav>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-xxl-4">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card h-auto sticky">
                                <div class="card-header border-0 pb-0 ">
                                    <div>
                                        <h3 class="card-title mb-1 fs-28 font-w600">🔥 Newest</h3>
                                    </div>
                                    <div class="testimonial-one-navigation owl-clienr-btn pull-left">
                                        <span id="next-slide" class="prev me-3"><i class="fa fa-chevron-left"></i></span>
                                        <span id="prev-slide" class="next"><i class="fa fa-chevron-right"></i></span>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="testimonial-one owl-carousel">
                                        <div class="items">
                                            <div class="">
                                                <p class="mb-3">“This was not just great cooking but exceptional cooking using only the best ingredients.</p>
                                                <p class="mb-3">Fast, professional and friendly service, we ordered the six course tasting menu and every dish was spectacular”</p>
                                                <div class="media align-items-center mb-3">
                                                    <img class="me-3 img-fluid rounded-circle" width="50" src="images/avatar/1.jpg" alt="DexignZone">
                                                    <div class="media-body">
                                                        <h4 class="mt-0 mb-1 text-black">Samuel Hawkins</h4>
                                                        <small class="mb-0">Head Marketing</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="items">
                                            <div class="">
                                                <p class="mb-3">“This was not just great cooking but exceptional cooking using only the best ingredients.</p>
                                                <p class="mb-3">Fast, professional and friendly service, we ordered the six course tasting menu and every dish was spectacular”</p>
                                                <div class="media align-items-center mb-3">
                                                    <img class="me-3 img-fluid rounded-circle" width="50" src="images/avatar/2.jpg" alt="DexignZone">
                                                    <div class="media-body">
                                                        <h4 class="mt-0 mb-1 text-black">James Kowalski</h4>
                                                        <small class="mb-0">Head Marketing</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer border-0 text-center py-4 gradient-bg rounded-xl">
                                    <div class="star-review text-md-center d-flex justify-content-center align-items-center">
                                        <span class="text-white fs-32 font-w600 me-3">4.0</span>
                                        <i class="fa fa-star fs-22 mx-1 text-white"></i>
                                        <i class="fa fa-star fs-22 mx-1 text-white"></i>
                                        <i class="fa fa-star fs-22 mx-1 text-white"></i>
                                        <i class="fa fa-star fs-22 mx-1 text-white"></i>
                                        <i class="fa fa-star fs-22 mx-1 text-white op3"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--**********************************
        Content body end
    ***********************************-->
@endsection

