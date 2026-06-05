<?php
namespace LearningGraphql\FaqGraphQl\Model;

use Magento\Framework\Model\AbstractModel;

class Faq extends AbstractModel
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(ResourceModel\Faq::class);
    }
}
