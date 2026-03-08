{{-- Section Head --}}
@include('sections.admin.head')

<body>
	<!-- Section loader -->
    @include('sections.admin.loader')

	<!-- Section container -->
	<div id="page-container" class="fade page-sidebar-fixed page-header-fixed">
		<!-- section menu haut -->
        @include('sections.admin.menuHaut')

		<!-- section menu gauche -->
        @include('sections.admin.menuGauche')

		<!-- section content -->
        @include('sections.admin.baseContent')

		<!-- section config -->
        @include('sections.admin.config')

		<!-- section scroll to top -->
		<a href="javascript:;" class="btn btn-icon btn-circle btn-success btn-scroll-to-top fade" data-click="scroll-top"><i class="fa fa-angle-up"></i></a>

    </div>

	<!-- Section script  -->
    @include('sections.admin.script')

</body>
</html>
