<?php

declare(strict_types=1);

namespace MageSuite\StoreDomain\Test\Integration\Observer;

class RebuildStoreUrlMapTest extends \PHPUnit\Framework\TestCase
{
    protected ?\Magento\Framework\Event\Manager $eventManager;
    protected ?\Magento\Framework\FlagManager $flagManager;
    protected ?\Magento\Framework\Serialize\SerializerInterface $serializer;

    protected function setUp(): void
    {
        $objectManager = \Magento\TestFramework\Helper\Bootstrap::getObjectManager();
        $this->eventManager = $objectManager->create(\Magento\Framework\Event\Manager::class);
        $this->flagManager = $objectManager->create(\Magento\Framework\FlagManager::class);
        $this->serializer = $objectManager->create(\Magento\Framework\Serialize\SerializerInterface::class);
    }

    public function testItRebuildsStoreMapAfterCacheClean(): void
    {
        $flagData = $this->flagManager->getFlagData(\MageSuite\StoreDomain\Model\StoreUrlMap::STORE_URL_MAP_FLAG);
        $this->assertNull($flagData);

        $this->eventManager->dispatch('adminhtml_cache_flush_system');
        $flagData = $this->flagManager->getFlagData(\MageSuite\StoreDomain\Model\StoreUrlMap::STORE_URL_MAP_FLAG);
        $this->assertNotEmpty($flagData);
        $this->assertEquals([
            'localhost/index.php/' => 'default',
            'localhost' => 'default'
        ], $this->serializer->unserialize($flagData));
    }

    protected function tearDown(): void
    {
        $this->flagManager->deleteFlag(\MageSuite\StoreDomain\Model\StoreUrlMap::STORE_URL_MAP_FLAG);
    }
}
