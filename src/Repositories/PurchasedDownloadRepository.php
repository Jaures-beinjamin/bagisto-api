<?php

namespace Webkul\BagistoApi\Repositories;

use Webkul\Sales\Contracts\DownloadableLinkPurchased;
use Webkul\Sales\Repositories\DownloadableLinkPurchasedRepository;

class PurchasedDownloadRepository extends DownloadableLinkPurchasedRepository
{
    /**
     * Identify the API refusal without spending a download. Core checks the allowance again under lock.
     */
    public function refusal(DownloadableLinkPurchased $link): ?string
    {
        if ($this->hasUnlimitedDownloads($link)) {
            return null;
        }

        if ($link->download_used >= $this->getInvoicedDownloads($link)) {
            return 'download_limit_exceeded';
        }

        return $this->getRemainingDownloads($link) <= 0 ? 'no_downloads_remaining' : null;
    }
}
