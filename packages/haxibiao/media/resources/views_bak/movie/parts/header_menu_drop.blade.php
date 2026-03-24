@foreach (movie_types() as $key => $category)
    @if (isset($cate) && $cate == $category)
        <li class="{{ $item_class }} active"><a href={{ $key }}>{{ $category }}</a>
        </li>
    @else
        <li class="{{ $item_class }}"><a href={{ $key }}>{{ $category }}</a></li>
    @endif
@endforeach
