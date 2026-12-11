    <?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Attributes\Fillable;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\Relations\BelongsTo;

    #[Fillable([
        'product_id',
        'name',
        'delta',
        'stock',
    ])]
    class ProductVariant extends Model
    {
        protected function casts(): array
        {
            return [
                'delta' => 'decimal:2',
                'stock' => 'integer',
            ];
        }

        public function product(): BelongsTo
        {
            return $this->belongsTo(Product::class);
        }
    }
