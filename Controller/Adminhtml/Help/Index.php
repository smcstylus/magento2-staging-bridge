<?php
declare(strict_types=1);

/**
 * ============================================================
 *  SMCstylus_StagingBridge – Help page controller
 * ============================================================
 *
 * Renders the bridge manual. The page itself comes from the shared
 * template in SMCstylus_MainCore.
 *
 * @package   SMCstylus_StagingBridge
 * @category  Controller
 * @version   1.0.2
 * @license   MIT
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com>
 * @author    SMCstylus Dev Team <https://www.smcstylus.com/>
 */

namespace SMCstylus\StagingBridge\Controller\Adminhtml\Help;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\Page;
use Magento\Framework\View\Result\PageFactory;

class Index extends Action
{
    /** Admin ACL permission required for this page */
    public const ADMIN_RESOURCE = 'SMCstylus_StagingBridge::help';

    /** @var PageFactory */
    private PageFactory $resultPageFactory;

    /**
     * @param Context $context
     * @param PageFactory $resultPageFactory
     */
    public function __construct(
        Context $context,
        PageFactory $resultPageFactory
    ) {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
    }

    /**
     * @return Page
     */
    public function execute()
    {
        /** @var Page $page */
        $page = $this->resultPageFactory->create();
        $page->setActiveMenu('SMCstylus_StagingBridge::help');
        $page->getConfig()->getTitle()->prepend(__('SMCstylus Staging Bridge - Help'));

        return $page;
    }
}
