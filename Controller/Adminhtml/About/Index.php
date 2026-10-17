<?php
declare(strict_types=1);

/**
 * ============================================================
 *  SMCstylus_StagingBridge – About Controller
 * ============================================================
 *
 * @package   SMCstylus_StagingBridge
 * @category  Controller
 * @version   1.0.0
 * @license   MIT
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com>
 * @author    SMCstylus Dev Team <https://www.smcstylus.com/>
 */

namespace SMCstylus\StagingBridge\Controller\Adminhtml\About;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;

class Index extends Action
{
    public const ADMIN_RESOURCE = 'SMCstylus_StagingBridge::about';

    /**
     * @var PageFactory
     */
    private PageFactory $resultPageFactory;

    /**
     * === SECTION: Constructor
     */
    public function __construct(Context $context, PageFactory $resultPageFactory)
    {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
    }

    /**
     * === SECTION: Execute
     */
    public function execute()
    {
        $page = $this->resultPageFactory->create();
        $page->setActiveMenu('SMCstylus_StagingBridge::about');
        $page->getConfig()->getTitle()->prepend(__('SMCstylus Staging Bridge - About'));

        return $page;
    }
}
