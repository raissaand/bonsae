<!-- need to remove -->
<li class="nav-item">
    <a href="{{ route('home') }}" class="nav-link {{ Request::is('home') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Home</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('contacts.index') }}" class="nav-link {{ Request::is('contacts*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Contacts</p>
    </a>
</li>

<li class="nav-item {{ Request::is('relatorios*') ? 'menu-open' : '' }}">
    <a href="#" class="nav-link {{ Request::is('relatorios*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-chart-bar"></i>
        <p>
            Relatórios
            <i class="right fas fa-angle-left"></i>
        </p>
    </a>
    <ul class="nav nav-treeview">
        <li class="nav-item">
            <a href="{{ route('relatorios.index') }}" class="nav-link {{ Request::is('relatorios') && !Request::is('relatorios/assincronos') ? 'active' : '' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>Relatórios Tradicionais</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('relatorios.assincronos') }}" class="nav-link {{ Request::is('relatorios/assincronos') ? 'active' : '' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>Relatórios Assíncronos</p>
            </a>
        </li>
    </ul>
</li>
