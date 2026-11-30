<?php

namespace App\Dto\Concerns;

use App\Rules\Attributes\MaxLimitWithFallback;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\IntegerType;
use Spatie\LaravelData\Attributes\Validation\Min;
use Spatie\LaravelData\Optional;


/**
 *  @OA\Parameter(
 *    name="limit",
 *    in="query",
 *    @OA\Schema(type="integer")
 *  ),
 */
trait HasLimitParameter
{
    use PreparesData;

    // Minimum allowed limit is 25, maximum handled by MaxLimitWithFallback.
    #[IntegerType, Min(25), MaxLimitWithFallback]
    public int|Optional $limit;
}
