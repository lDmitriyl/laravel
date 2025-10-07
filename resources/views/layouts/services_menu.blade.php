<ul class="dropdown-menu dropdown-menu-end res1">
    @foreach($services as $key => $service)

        <li>
            <a class="dropdown-item" href="{{ route('service', $service->code) }}">{{  $service->menu_name ?? '' }}</a>
        </li>

    @endforeach
</ul>


