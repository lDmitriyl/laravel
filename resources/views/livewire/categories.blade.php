<div>

    <div class="row">
        <div class="col-sm-6">
            <div class="input-group mb-3">
                <span class="input-group-text">Сортировка по:</span>
                <select wire:model.change="sort" class="form-select" aria-label="Сортировка по:">
                    <option value="nameAsc">Название (a-z)</option>
                    <option value="nameDesc">Название (z-a)</option>
                    <option value="priceAsc">Цена в порядке возрастания</option>
                    <option value="priceDesc">Цена в порядке убывания</option>
                </select>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="input-group mb-3">
                <span class="input-group-text">Показать:</span>
                <select wire:model.change="paginate" class="form-select" aria-label="Показать:">
                    <option value="12">12</option>
                    <option value="24">24</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
        </div>
    </div>


    <div class="row">
        <hr>
        <div class="row">
            @foreach($products as $product)
                <div class="col-lg-3 col-sm-6 mb-3">
                    <div class="product-card">
                        <div class="product-thumb">
                            <a href="{{ route('product', [isset($category->code) ? $category->code : $product->category->code, $product->code]) }}">
                                <img src="{{ Storage::url($product->getImages()[0]) }}" alt="">
                            </a>
                        </div>
                        <div class="product-details">
                            <h4>
                                <a href="{{ route('product', [isset($category->code) ? $category->code : $product->category->code, $product->code]) }}">{{ $product->name }}</a>
                            </h4>
                            <p class="product-excerpt">{{ $product->description }}</p>
                            <div class="product-bottom-details d-flex justify-content-between">
                                <div class="product-price">
                                    {{ $product->price }} BYN/m2
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            {{ $products->links() }}
        </div>
    </div>
</div>
</div>
