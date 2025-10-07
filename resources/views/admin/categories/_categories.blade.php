@foreach($categories as $categoryItem)
    <option value="{{$categoryItem->id ?? ''}}"
            @isset($category->id)

                @if($category->parent_id == $categoryItem->id)
                    selected
            @endif

            @if($category->id == $categoryItem->id)
                disabled
            @endif


            @else

                @isset($product)
                    @if($product->category_id == $categoryItem->id)
                        selected
        @endif
        @endisset

        @endisset

    >{{ $delimiter ?? '' }}{{ $categoryItem->name ?? ''}}</option>

    @isset($categoryItem->children)
        @include('admin.categories._categories', [
    'categories' => $categoryItem->children,
    'delimiter' => ' - '. $delimiter
    ])
    @endisset

@endforeach
