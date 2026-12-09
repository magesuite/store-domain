<?php

declare(strict_types=1);

namespace MageSuite\StoreDomain\Test\Integration\Plugin\Magento\Framework\App\Request\PathInfoProcessorInterface;

class TrimRequestedCodeFromPathInfoTest extends \PHPUnit\Framework\TestCase
{
    protected ?\Magento\Framework\App\Request\PathInfoProcessorInterface $pathInfoProcessor;
    protected ?\Magento\Framework\App\Request\Http $request;
    protected ?\MageSuite\StoreDomain\Model\UrlParser $urlParser;
    protected ?\Magento\Framework\FlagManager $flagManager;

    protected function setUp(): void
    {
        $objectManager = \Magento\TestFramework\Helper\Bootstrap::getObjectManager();
        $this->request = $objectManager->create(\Magento\Framework\App\Request\Http::class);
        $this->urlParser = $objectManager->create(\MageSuite\StoreDomain\Model\UrlParser::class, [
            'request' => $this->request
        ]);
        $objectManager->addSharedInstance($this->urlParser, \MageSuite\StoreDomain\Model\UrlParser::class, true);

        $this->pathInfoProcessor = $objectManager->create(\Magento\Framework\App\Request\PathInfoProcessorInterface::class);
        $this->flagManager = $objectManager->create(\Magento\Framework\FlagManager::class);

        $this->flagManager->saveFlag(\MageSuite\StoreDomain\Model\StoreUrlMap::STORE_URL_MAP_FLAG, json_encode([
            'localhost' => 'default',
            'localhost/en/' => 'store1',
            'localhost/de/' => 'store2',
        ]));
    }

    /**
     * @magentoAppArea frontend
     * @magentoAppIsolation enabled
     * @magentoDbIsolation enabled
     * @magentoConfigFixture default/web/url/resolve_store_by_url 1
     * @dataProvider uriDataProvider
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('uriDataProvider')]
    public function testItTrimsPathCorrectly(string $uri, string $expectedPath)
    {
        $this->request->setRequestUri($uri);
        $urlParts = $this->urlParser->parse($uri);
        $this->request->setBaseUrl($urlParts->getScheme() . '://' . $urlParts->getHost());
        $path = $this->pathInfoProcessor->process($this->request, $urlParts['path']);
        $this->assertEquals($expectedPath, $path);
    }

    public static function uriDataProvider(): array
    {
        return [
            ['https://example.com/en/path', '/path'],
            ['https://example.com/en/', '/'],
            ['https://example.com/en', '/'],
            ['https://example.com/de/path', '/path'],
            ['https://example.com/de/', '/'],
            ['https://example.com/de', '/'],
            ['https://example.com/', '/']
        ];
    }

    protected function tearDown(): void
    {
        $this->flagManager->deleteFlag(\MageSuite\StoreDomain\Model\StoreUrlMap::STORE_URL_MAP_FLAG);
    }
}
