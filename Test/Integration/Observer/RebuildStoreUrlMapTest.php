<?php

declare(strict_types=1);

namespace MageSuite\StoreDomain\Test\Integration\Observer;

class RebuildStoreUrlMapTest extends \PHPUnit\Framework\TestCase
{
    protected ?\Magento\Framework\ObjectManagerInterface $objectManager;
    protected ?\Magento\Framework\Event\Manager $eventManager;
    protected ?\Magento\Framework\FlagManager $flagManager;
    protected ?\Magento\Framework\Serialize\SerializerInterface $serializer;

    protected function setUp(): void
    {
        $this->objectManager = \Magento\TestFramework\Helper\Bootstrap::getObjectManager();
        $this->eventManager = $this->objectManager->create(\Magento\Framework\Event\Manager::class);
        $this->flagManager = $this->objectManager->create(\Magento\Framework\FlagManager::class);
        $this->serializer = $this->objectManager->create(\Magento\Framework\Serialize\SerializerInterface::class);
    }

    /**
     * @SuppressWarnings(PHPMD.LongMethodName)
     * @dataProvider cacheFlushEventDataProvider
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('cacheFlushEventDataProvider')]
    public function testItRebuildsStaleStoreUrlMapOnFirstLoadAfterCacheFlush(string $eventName): void
    {
        $this->flagManager->saveFlag(\MageSuite\StoreDomain\Model\StoreUrlMap::STORE_URL_MAP_FLAG, $this->serializer->serialize(['stale.example' => 'default']));

        $this->eventManager->dispatch($eventName);
        $this->assertEmpty($this->flagManager->getFlagData(\MageSuite\StoreDomain\Model\StoreUrlMap::STORE_URL_MAP_FLAG));

        $this->objectManager->create(\MageSuite\StoreDomain\Model\StoreUrlMap::class)->load();
        $flagData = $this->flagManager->getFlagData(\MageSuite\StoreDomain\Model\StoreUrlMap::STORE_URL_MAP_FLAG);
        $this->assertEquals([
            'localhost/index.php/' => 'default',
            'localhost' => 'default'
        ], $this->serializer->unserialize($flagData));
    }

    public static function cacheFlushEventDataProvider(): array
    {
        return [
            'flush magento cache' => ['adminhtml_cache_flush_system'],
            'flush cache storage' => ['adminhtml_cache_flush_all'],
        ];
    }

    protected function tearDown(): void
    {
        $this->flagManager->deleteFlag(\MageSuite\StoreDomain\Model\StoreUrlMap::STORE_URL_MAP_FLAG);
    }
}
