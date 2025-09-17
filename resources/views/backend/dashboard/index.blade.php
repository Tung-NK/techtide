<!doctype html>
<html lang="en">

<!-- Mirrored from techzaa.getappui.com/reback/admin/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 21 Jul 2024 07:54:42 GMT -->

<head>
    @include('backend.dashboard.component.head')

</head>

<body>
    <!-- START Wrapper -->
    <div class="wrapper">
        <!-- ========== Topbar Start ========== -->
        @include('backend.dashboard.component.nav')

        <!-- ========== Topbar End ========== -->

        <!-- ========== App Menu Start ========== -->
       @include('backend.dashboard.component.sidebar')

        <!-- ========== App Menu End ========== -->


        <!-- ==================================================== -->
        <!-- Start right Content here -->
        <!-- ==================================================== -->
        <div class="page-content">
            <!-- Start Container -->
            @include($template)
            <!-- End Container -->

            <!-- ========== Footer Start ========== -->
           @include('backend.dashboard.component.footer')
            <!-- ========== Footer End ========== -->

        </div>
        <!-- ==================================================== -->
        <!-- End Page Content -->
        <!-- ==================================================== -->
    </div>
    <!-- END Wrapper -->

    <!-- Vendor Javascript (Require in all Page) -->
   @include('backend.dashboard.component.script')
</body>

<!-- Mirrored from techzaa.getappui.com/reback/admin/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 21 Jul 2024 07:55:20 GMT -->

</html>
