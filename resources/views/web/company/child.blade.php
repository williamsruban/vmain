<ul>
    @foreach ($children as $child)
        <li><span class="text-capitalize">{{ $child->title }}</span>
            @if ($child->children->count() > 0)
                @include('web.company.child', ['children' => $child->children])
            @endif
        </li>
    @endforeach
</ul>