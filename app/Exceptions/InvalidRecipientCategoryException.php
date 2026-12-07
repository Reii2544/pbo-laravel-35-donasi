<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Signals a recipient category disallowed by a campaign type.
 *
 * Demonstrates Custom Exception PBO by isolating recipient eligibility failures
 * from generic runtime errors.
 */
class InvalidRecipientCategoryException extends RuntimeException
{
    /**
     * Creates a typed invalid-category failure.
     *
     * @param  string  $category  Category rejected by the campaign.
     * @param  string[]  $allowedCategories  Categories accepted by the campaign.
     */
    public function __construct(string $category, array $allowedCategories)
    {
        parent::__construct(sprintf(
            'Recipient category "%s" is invalid. Allowed categories: %s.',
            $category,
            implode(', ', $allowedCategories)
        ));
    }
}
