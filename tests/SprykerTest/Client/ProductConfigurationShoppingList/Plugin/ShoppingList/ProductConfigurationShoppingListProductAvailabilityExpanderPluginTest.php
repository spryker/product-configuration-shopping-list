<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Client\ProductConfigurationShoppingList\Plugin\ShoppingList;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\ProductConfigurationInstanceTransfer;
use Generated\Shared\Transfer\ProductViewTransfer;
use Generated\Shared\Transfer\ShoppingListItemTransfer;
use Spryker\Client\ProductConfigurationShoppingList\Plugin\ShoppingList\ProductConfigurationShoppingListProductAvailabilityExpanderPlugin;
use SprykerTest\Client\ProductConfigurationShoppingList\ProductConfigurationShoppingListClientTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Client
 * @group ProductConfigurationShoppingList
 * @group Plugin
 * @group ShoppingList
 * @group ProductConfigurationShoppingListProductAvailabilityExpanderPluginTest
 * Add your own group annotations below this line
 */
class ProductConfigurationShoppingListProductAvailabilityExpanderPluginTest extends Unit
{
    protected const string LOCALE_NAME = 'en_US';

    protected const int AVAILABLE_QUANTITY = 2;

    protected const int SHOPPING_LIST_ITEM_QUANTITY = 3;

    protected ProductConfigurationShoppingListClientTester $tester;

    public function testExpandProductViewTransferKeepsProductAvailableWhenProductConfigurationHasNoAvailableQuantity(): void
    {
        // Arrange
        $productViewTransfer = $this->createAvailableProductViewTransfer(null, static::SHOPPING_LIST_ITEM_QUANTITY);

        // Act
        $productViewTransfer = (new ProductConfigurationShoppingListProductAvailabilityExpanderPlugin())
            ->expandProductViewTransfer($productViewTransfer, [], static::LOCALE_NAME);

        // Assert
        $this->assertTrue($productViewTransfer->getAvailable());
    }

    public function testExpandProductViewTransferSetsProductUnavailableWhenShoppingListItemQuantityExceedsAvailableQuantity(): void
    {
        // Arrange
        $productViewTransfer = $this->createAvailableProductViewTransfer(static::AVAILABLE_QUANTITY, static::SHOPPING_LIST_ITEM_QUANTITY);

        // Act
        $productViewTransfer = (new ProductConfigurationShoppingListProductAvailabilityExpanderPlugin())
            ->expandProductViewTransfer($productViewTransfer, [], static::LOCALE_NAME);

        // Assert
        $this->assertFalse($productViewTransfer->getAvailable());
    }

    protected function createAvailableProductViewTransfer(?int $availableQuantity, int $shoppingListItemQuantity): ProductViewTransfer
    {
        return (new ProductViewTransfer())
            ->setAvailable(true)
            ->setProductConfigurationInstance((new ProductConfigurationInstanceTransfer())->setAvailableQuantity($availableQuantity))
            ->setShoppingListItem((new ShoppingListItemTransfer())->setQuantity($shoppingListItemQuantity));
    }
}
