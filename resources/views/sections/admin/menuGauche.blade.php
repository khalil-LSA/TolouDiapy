<div id="sidebar" class="sidebar">
    <div data-scrollbar="true" data-height="100%">
        <ul class="nav">
            <li class="nav-profile">
                <a href="javascript:;" data-toggle="nav-profile">
                    <div class="cover with-shadow"></div>
                    <div class="image">
                        <img src="{{ asset('templates/templateAdmin/assets/img/user/user-13.jpg') }}" alt="" />
                    </div>
                    <div class="info">
                        <b class="caret pull-right"></b>
                        {{ Auth::user()->nom ?? 'Admin Tolou' }}
                        <small>Administrateur</small>
                    </div>
                </a>
            </li>
            <li>
                <ul class="nav nav-profile">
                    <li><a href="javascript:;"><i class="fa fa-cog"></i> Settings</a></li>
                    <li><a href="javascript:;"><i class="fa fa-pencil-alt"></i> Send Feedback</a></li>
                    <li><a href="javascript:;"><i class="fa fa-question-circle"></i> Helps</a></li>
                </ul>
            </li>
        </ul>
        <ul class="nav">
            <li class="nav-header">Navigation</li>

            {{-- Dashboard --}}
            <li class="{{ Route::is('admin.dashboard') ? 'active' : '' }}">
                <a href="{{ route('admin.dashboard') }}">
                    <i class="fa fa-th-large"></i>
                    <span>Tableau de bord</span>
                </a>
            </li>

            {{-- Produits --}}
            <li class="{{ Route::is('produits.*') ? 'active' : '' }}">
                <a href="{{ route('produits.index') }}">
                    <i class="fa fa-leaf"></i>
                    <span>Produits</span>
                </a>
            </li>

            {{-- Catégories --}}
            <li class="{{ Route::is('categories.*') ? 'active' : '' }}">
                <a href="{{ route('categories.index') }}">
                    <i class="fa fa-tags"></i>
                    <span>Catégories</span>
                </a>
            </li>

            {{-- Déconnexion --}}
            <li class="text-danger">
                <form method="POST" action="{{ route('logout') }}" id="logout-form" style="display: none;">
                    @csrf
                </form>
                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fa fa-sign-out-alt"></i>
                    <span>Déconnexion</span>
                </a>
            </li>

            <li><a href="javascript:;" class="sidebar-minify-btn" data-click="sidebar-minify"><i class="fa fa-angle-double-left"></i></a></li>
            </ul>
        </div>
    </div>
<div class="sidebar-bg"></div>
