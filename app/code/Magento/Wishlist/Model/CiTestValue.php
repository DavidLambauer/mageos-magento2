<?php
/**
 * Copyright © Mage-OS. All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Magento\Wishlist\Model;

/**
 * Only used by a CI test
 */
class CiTestValue
{
    /**
     * Return a fixed value
     *
     * @return int
     */
    public function getValue(): int
    {
        return 1;
    }

    public function withoutDocBlock($value)
    {
        return $value;
    }
}
