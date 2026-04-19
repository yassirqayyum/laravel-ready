@if($items)

    @foreach($items as $item)

        @include('partials.links.link', ['item' => $item])

    @endforeach

@endif
