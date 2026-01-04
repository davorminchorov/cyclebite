<?php

declare(strict_types=1);

namespace App\Contracts;

/**
 * Marker interface for queries.
 *
 * Queries represent requests for data without side effects.
 * They are named as questions (e.g., GetRecipeDetail, SearchRecipes).
 */
interface QueryInterface
{
}
