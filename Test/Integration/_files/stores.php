<?php

declare(strict_types=1);

/** @var \Magento\TestFramework\ObjectManager $objectManager */
$objectManager = \Magento\TestFramework\Helper\Bootstrap::getObjectManager();

$website = $objectManager->create(\Magento\Store\Model\Website::class);
$website->setName('Test Website');
$website->setCode('test_website');
$website->save();

$group = $objectManager->create(\Magento\Store\Model\Group::class);
$group->setWebsiteId($website->getId());
$group->setName('Test Group');
$group->setCode('test_group');
$group->save();

$stores = [
    [
        'code' => 'store2',
        'website_id' => $website->getId(),
        'group_id' => $group->getId(),
        'name' => 'Store 2',
        'sort_order' => 20,
        'is_active' => 1,
    ],
    [
        'code' => 'store1',
        'website_id' => 1,
        'group_id' => 1,
        'name' => 'Store 1',
        'sort_order' => 10,
        'is_active' => 1,
    ],
    [
        'code' => 'store3',
        'website_id' => 1,
        'group_id' => 1,
        'name' => 'Store 3',
        'sort_order' => 30,
        'is_active' => 0,
    ],
    [
        'code' => 'store4',
        'website_id' => $website->getId(),
        'group_id' => $group->getId(),
        'name' => 'Store 4',
        'sort_order' => 50,
        'is_active' => 1,
    ]
];

foreach ($stores as $storeData) {
    $store = $objectManager->create(\Magento\Store\Model\Store::class);
    $store->setData($storeData);
    $store->save();
}

