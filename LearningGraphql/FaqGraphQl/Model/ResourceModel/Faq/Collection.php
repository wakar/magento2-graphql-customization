<?php
namespace LearningGraphql\FaqGraphQl\Model\ResourceModel\Faq;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use LearningGraphql\FaqGraphQl\Model\Faq;
use LearningGraphql\FaqGraphQl\Model\ResourceModel\Faq as FaqResource;

class Collection extends AbstractCollection
{
    /**
     * Initialize collection
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(Faq::class, FaqResource::class);
    }
}
