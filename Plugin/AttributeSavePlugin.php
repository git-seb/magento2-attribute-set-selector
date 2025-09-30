<?php
namespace Seb\AttributeSetSelector\Plugin;

use Magento\Framework\App\RequestInterface;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Eav\Model\ResourceModel\Entity\Attribute\Set\CollectionFactory as AttributeSetCollectionFactory;
use Magento\Eav\Model\ResourceModel\Entity\Attribute\Group\CollectionFactory as AttributeGroupCollectionFactory;

class AttributeSavePlugin
{
    protected $request;
    protected $eavSetupFactory;
    protected $attributeSetCollectionFactory;
    protected $attributeGroupCollectionFactory;

    public function __construct(
        RequestInterface $request,
        EavSetupFactory $eavSetupFactory,
        AttributeSetCollectionFactory $attributeSetCollectionFactory,
        AttributeGroupCollectionFactory $attributeGroupCollectionFactory
    ) {
        $this->request = $request;
        $this->eavSetupFactory = $eavSetupFactory;
        $this->attributeSetCollectionFactory = $attributeSetCollectionFactory;
        $this->attributeGroupCollectionFactory = $attributeGroupCollectionFactory;
    }

    public function afterSave(
        \Magento\Catalog\Model\ResourceModel\Eav\Attribute $subject,
        $result
    ) {
        $entityTypeId = $subject->getData('entity_type_id');
        $attributeCode = $subject->getData('attribute_code');

        if ($entityTypeId != 4) {
            return $result;
        }

        $postData = $this->request->getPostValue();
        $selectedSets = isset($postData['seb_attribute_sets']) ? (array)$postData['seb_attribute_sets'] : [];

        $setCollection = $this->attributeSetCollectionFactory->create()
            ->setEntityTypeFilter($entityTypeId);

        $allSetIds = [];
        foreach ($setCollection as $set) {
            $allSetIds[] = $set->getId();
        }

        $eavSetup = $this->eavSetupFactory->create();

        foreach ($allSetIds as $setId) {
            $groupCollection = $this->attributeGroupCollectionFactory->create()->setAttributeSetFilter($setId);
            $groupId = null;
            foreach ($groupCollection as $group) {
                if ($group->getAttributeGroupName() === 'General') {
                    $groupId = $group->getId();
                    break;
                }
            }
            if (!$groupId && $groupCollection->count()) {
                $groupId = $groupCollection->getFirstItem()->getId();
            }
            if (!$groupId) continue;

            if (in_array($setId, $selectedSets)) {
                $eavSetup->addAttributeToSet(
                    4, // catalog_product entity type id
                    $setId,
                    $groupId,
                    $attributeCode
                );
            } else {
                // Remove attribute from set by direct DB operation
                $connection = $eavSetup->getSetup()->getConnection();
                $entityAttributeTable = $eavSetup->getSetup()->getTable('eav_entity_attribute');
                $connection->delete(
                    $entityAttributeTable,
                    [
                        'attribute_set_id = ?' => $setId,
                        'attribute_id = ?' => $subject->getId()
                    ]
                );
            }
        }
        return $result;
    }
}