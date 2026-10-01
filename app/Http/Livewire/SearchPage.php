<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Lunar\Models\Product;

class SearchPage extends Component
{
    use WithPagination;

    /**
     * {@inheritDoc}
     */
    protected $queryString = [
        'term',
    ];

    /**
     * The search term.
     *
     * @var string
     */
    public ?string $term = null;

    /**
     * Return the search results.
     *
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function getResultsProperty()
    {
        $term = '%'.mb_strtolower(trim((string) $this->term)).'%';

        // attribute_data is a JSON column (binary collation in MySQL), so lower it for a
        // case-insensitive match. The SKU lives on the product variants, not on the product.
        return Product::where(function ($query) use ($term) {
            $query->whereRaw('LOWER(CAST(attribute_data AS CHAR)) LIKE ?', [$term])
                ->orWhereHas('variants', function ($query) use ($term) {
                    $query->whereRaw('LOWER(sku) LIKE ?', [$term]);
                });
        })->paginate(50);
    }

    public function render()
    {
        return view('livewire.search-page');
    }
}
