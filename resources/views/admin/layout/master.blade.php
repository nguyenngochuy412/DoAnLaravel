
<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from sego.w3itexpert.com/ by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 20 Dec 2023 07:09:00 GMT -->
<!-- Added by HTTrack --><meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->
<head>
    <!-- Meta -->
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="author" content="DexignZone">
<meta name="robots" content="">

<meta name="keywords" content="	admin dashboard, admin template, administration, analytics, bootstrap, cafe admin, elegant, food, health, kitchen, modern, responsive admin dashboard, restaurant dashboard, restaurant, chef, customer, breakfast, fastfood, nutrition,">
<meta name="description" content="Experience the ultimate in restaurant management with Sego - the Restaurant Bootstrap Admin Dashboard. Streamline your restaurant operations, from reservations to menu updates, with this powerful and user-friendly admin tool. Elevate your dining experience today.">

<meta property="og:title" content="Sego - Restaurant Admin Dashboard Bootstrap HTML Template">
<meta property="og:description" content="Experience the ultimate in restaurant management with Sego - the Restaurant Bootstrap Admin Dashboard. Streamline your restaurant operations, from reservations to menu updates, with this powerful and user-friendly admin tool. Elevate your dining experience today.">
<meta property="og:image" content="../products.imageslelo.com/images/sego_ogimage.png">
<meta name="format-detection" content="telephone=no">

<!-- Mobile Specific -->
<meta name="viewport" content="width=device-width, initial-scale=1">
    <title>[Home Page] Sego - Restaurant Admin Dashboard Bootstrap HTML Template</title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('admin/images/favicon.png') }}">
    <!-- Bottom CSS -->
    
	<link rel="stylesheet" href="{{ asset('admin/vendor/chartist/css/chartist.min.css') }}">
	<link href="{{ asset('admin/vendor/bootstrap-datepicker-master/css/bootstrap-datepicker.min.css') }}" rel="stylesheet">

    <link href="{{ asset('admin/vendor/bootstrap-select/dist/css/bootstrap-select.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/css/style.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&amp;family=Roboto:wght@100;300;400;500;700;900&amp;display=swap" rel="stylesheet">

	<link rel="icon" type="image/png" sizes="16x16" href="images/favicon.png">
    <!-- Bottom CSS -->
    
	<link href="{{ asset('admin/vendor/datatables/css/jquery.dataTables.min.css') }}" rel="stylesheet">
	<link href="{{ asset('admin/vendor/select2/css/select2.min.css') }}" rel="stylesheet">
    
</head>
<body>
    
<!--*******************
        Preloader start
    ********************-->
@include('admin.pages.header')

<!--*******************
        Preloader end
    ********************-->

<!--**********************************
	Content body start
***********************************-->
@yield('content');
<!--**********************************
	Content body end
***********************************-->

        <!--**********************************
    Footer start
***********************************-->
<div class="footer">
    <div class="copyright">
        <p>Copyright © Designed &amp; Developed by <a href="http://dexignzone.com/" target="_blank">DexignZone</a> 2023</p>
    </div>
</div>
<!--**********************************
    Footer end
***********************************-->


    <!--**********************************
        Main wrapper end
    ***********************************-->
    
	<!--**********************************
		Scripts
	***********************************-->
	<!-- Required vendors -->
	<script src="{{ asset('admin/vendor/global/global.min.js') }}"></script>
	<script src="{{ asset('admin/vendor/bootstrap-select/dist/js/bootstrap-select.min.js') }}"></script>
	<script src="{{ asset('admin/vendor/bootstrap-datepicker-master/js/bootstrap-datepicker.min.js') }}"></script>
	<script src="{{ asset('admin/vendor/chart.js/Chart.bundle.min.js') }}"></script>
	<script src="{{ asset('admin/js/custom.min.js') }}"></script>
	<script src="{{ asset('admin/js/deznav-init.js') }}"></script>
	<script src="{{ asset('admin/vendor/select2/js/select2.full.min.js') }}"></script>
	<script src="{{ asset('admin/js/plugins-init/select2-init.js') }}"></script>
	<script src="{{ asset('admin/js/dashboard/cms.js') }}"></script>

	<!-- Chart piety plugin files -->
	<script src="{{ asset('admin/vendor/peity/jquery.peity.min.js') }}"></script>

	<!-- Apex Chart -->
	<script src="{{ asset('admin/vendor/apexchart/apexchart.js') }}"></script>

	<!-- Dashboard 1 -->
	<script src="{{ asset('admin/js/dashboard/dashboard-1.js') }}"></script>

	<script src="{{asset('admin/vendor/ckeditor/ckeditor.js') }}"></script>

	<!-- City -->
	<script src="{{asset('admin/js/user_js.js') }}"></script>

	@yield('js-custom')

</body>

<!-- Mirrored from sego.w3itexpert.com/ by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 20 Dec 2023 07:09:42 GMT -->
</html>
