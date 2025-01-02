<?php

declare(strict_types=1);

namespace MageSuite\StoreDomain\Test\Integration\Model;

class StoreProviderTest extends \PHPUnit\Framework\TestCase
{
    protected ?\MageSuite\StoreDomain\Model\StoreProvider $storeProvider;

    protected function setUp(): void
    {
        $objectManager = \Magento\TestFramework\Helper\Bootstrap::getObjectManager();
        $this->storeProvider = $objectManager->create(\MageSuite\StoreDomain\Model\StoreProvider::class);
    }

    /**
     * @magentoDbIsolation enabled
     * @magentoAppIsolation enabled
     * @magentoDataFixture MageSuite_StoreDomain::Test/Integration/_files/stores.php
     */
    public function testItReturnsCorrectData(): void
    {
        $stores = $this->storeProvider->getStores();
        $this->assertCount(4, $stores);

        $storeCodes = array_map(function($store) {
            return $store->getCode();
        }, $stores);

        $this->assertNotContains(\Magento\Store\Model\Store::ADMIN_CODE, $storeCodes);
        $this->assertNotContains('store3', $storeCodes); //disabled store

        $this->assertEquals('default', $stores[0]->getCode());
        $this->assertEquals(0, $stores[0]->getSortOrder());
        $this->assertEquals('store1', $stores[1]->getCode());
        $this->assertEquals(10, $stores[1]->getSortOrder());
        $this->assertEquals('store2', $stores[2]->getCode());
        $this->assertEquals(20, $stores[2]->getSortOrder());
        $this->assertEquals('store4', $stores[3]->getCode());
        $this->assertEquals(50, $stores[3]->getSortOrder());
    }
}
