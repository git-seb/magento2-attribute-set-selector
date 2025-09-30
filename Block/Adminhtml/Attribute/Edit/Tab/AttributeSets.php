<?php
namespace Seb\AttributeSetSelector\Block\Adminhtml\Attribute\Edit\Tab;

use Magento\Backend\Block\Widget\Form\Generic;
use Magento\Backend\Block\Widget\Tab\TabInterface;
use Magento\Eav\Model\ResourceModel\Entity\Attribute\Set\CollectionFactory;
use Magento\Eav\Model\Entity\TypeFactory;
use Magento\Framework\App\ResourceConnection;

class AttributeSets extends Generic implements TabInterface
{
    protected $attributeSetCollectionFactory;
    protected $entityTypeFactory;
    protected $_resource;

    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Framework\Registry $registry,
        \Magento\Framework\Data\FormFactory $formFactory,
        CollectionFactory $attributeSetCollectionFactory,
        TypeFactory $entityTypeFactory,
        ResourceConnection $resource,
        array $data = []
    ) {
        $this->attributeSetCollectionFactory = $attributeSetCollectionFactory;
        $this->entityTypeFactory = $entityTypeFactory;
        $this->_resource = $resource;
        parent::__construct($context, $registry, $formFactory, $data);
    }

    protected function _prepareForm()
    {
        $form = $this->_formFactory->create();

        $fieldset = $form->addFieldset('seb_attribute_sets_fieldset', [
            'legend' => __('Attribute Set Assignment'),
            'class' => 'admin__fieldset'
        ]);

        $entityType = $this->entityTypeFactory->create()->loadByCode('catalog_product');
        $entityTypeId = $entityType->getId();

        $attributeSets = $this->attributeSetCollectionFactory->create()
            ->setEntityTypeFilter($entityTypeId)
            ->setOrder('attribute_set_name', 'ASC');

        $values = [];
        foreach ($attributeSets as $set) {
            $values[] = [
                'value' => $set->getId(),
                'label' => $set->getAttributeSetName()
            ];
        }

        $assignedSetIds = [];
        $attributeId = $this->getRequest()->getParam('attribute_id');
        if ($attributeId) {
            $connection = $this->_resource->getConnection();
            $select = $connection->select()
                ->from('eav_entity_attribute', ['attribute_set_id'])
                ->where('attribute_id = ?', $attributeId);
            $assignedSetIds = $connection->fetchCol($select);
        }

        $fieldset->addField(
            'seb_attribute_sets',
            'multiselect',
            [
                'name' => 'seb_attribute_sets[]',
                'label' => __('Attribute Sets'),
                'title' => __('Attribute Sets'),
                'values' => $values,
                'value' => $assignedSetIds,
                'class' => 'select multiselect admin__control-multiselect',
                'note' => __(
                    'Newly added attribute sets will assign this attribute to the <strong>General</strong> group by default. You can move it to another group via <b>Stores > Attributes > Attribute Set</b>.'
                )
            ]
        );

        $this->setForm($form);
        return parent::_prepareForm();
    }

    public function getTabLabel()
    {
        return __('Attribute Set Assignment');
    }

    public function getTabTitle()
    {
        return $this->getTabLabel();
    }

    public function canShowTab()
    {
        return true;
    }

    public function isHidden()
    {
        return false;
    }
}