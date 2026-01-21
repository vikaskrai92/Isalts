<!-- For Large Devices -->
<nav class="sidebar sidebar-lg">
    <div class="d-flex justify-content-center align-items-center mb-3 border-bottom border-white">
        <div class="navbar-header-logoc pb-2">
            @if (Auth::user()->type == 1)
                <a class="text-white fs-4">{{ trans('labels.admin_title') }}</a>
            @elseif(Auth::user()->type == 4)
                <a class="text-white fs-4">{{ trans('labels.employee') }}</a>
            @endif
        </div>
    </div>
    @include('admin.theme.sidebarcontent')
</nav>
<!-- For Small Devices -->
<nav class="collapse-horizontal sidebar sidebar-md collapse" id="sidebarcollapse">
    <div
        class="d-flex justify-content-lg-center justify-content-between align-items-center mb-4 border-bottom border-white">
        <a href="{{ URL::to('admin/home') }}" class="text-white fs-4">
            @if (Auth::user()->type == 1)
                {{ trans('labels.admin_title') }}
            @elseif(Auth::user()->type == 4)
                {{ trans('labels.employee') }}
            @endif
        </a>
        <button class="btn text-white d-lg-none" type="button" data-bs-toggle="collapse"
            data-bs-target="#sidebarcollapse" aria-expanded="false" aria-controls="sidebarcollapse"><i
                class="fa-light fa-xmark"></i></button>
    </div>
    @include('admin.theme.sidebarcontent')
</nav>
