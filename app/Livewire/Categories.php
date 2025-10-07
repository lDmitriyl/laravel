<?php

namespace App\Livewire;


use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;

class Categories extends Component
{

    use WithPagination;

    protected $queryString = ['sort', 'paginate'];

    public $category;
    public $categoryIds;

    public $sort;

    public $paginate = 12;

    public function mount($category)
    {
        $this->category = $category;

        $this-> categoryIds = $category->getCategoryAndChildrenId($category);

   }

    public function getProducts(){
        $products = Product::whereIn('category_id', $this->categoryIds)
            ->when($this->sort, function ($q){
                $q->when($this->sort == 'nameAsc', function ($q2){
                    $q2->orderBy('name', 'ASC');
                })->when($this->sort == 'nameDesc', function ($q2){
                    $q2->orderBy('name', 'DESC');
                })->when($this->sort == 'priceAsc', function ($q2){
                    $q2->orderBy('price', 'ASC');
                })->when($this->sort == 'priceDesc', function ($q2){
                    $q2->orderBy('price', 'DESC');
                });
            })->paginate($this->paginate);

        $products->setPath(route('category', [$this->category->code, 'sort' => $this->sort, 'paginate' => $this->paginate]));

        return $products;
    }

    public function render()
    {

        return view('livewire.categories')->with('products', $this->getProducts());
    }
}
