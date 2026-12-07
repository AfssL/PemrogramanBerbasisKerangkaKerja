<?php

namespace App\Services;

use App\Models\TicketCategoryModel;

class TicketService
{
    protected TicketCategoryModel $ticketModel;

    public function __construct()
    {
        $this->ticketModel = new TicketCategoryModel();
    }

    public function createCategory(array $data): int
    {
        return (int) $this->ticketModel->insert($data);
    }

    // PRD Bagian 8.4: Available = Quota - Reserved Qty - Sold Qty
    public function getAvailableStock(array $ticketCategory): int
    {
        return max(0, (int) $ticketCategory['quota'] - (int) $ticketCategory['reserved_qty'] - (int) $ticketCategory['sold_qty']);
    }
}
