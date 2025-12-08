<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Interfaces\OrderServiceInterface;
use App\Interfaces\ItemServiceInterface;
use App\Interfaces\CustomerServiceInterface;
use App\Interfaces\TableServiceInterface;
use App\Interfaces\DiscountServiceInterface;
use App\Interfaces\ShiftServiceInterface;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    protected OrderServiceInterface $orderService;
    protected ItemServiceInterface $itemService;
    protected CustomerServiceInterface $customerService;
    protected TableServiceInterface $tableService;
    protected DiscountServiceInterface $discountService;
    protected ShiftServiceInterface $shiftService;

    /**
     * @param OrderServiceInterface $orderService
     * @param ItemServiceInterface $itemService
     * @param CustomerServiceInterface $customerService
     * @param TableServiceInterface $tableService
     * @param DiscountServiceInterface $discountService
     * @param ShiftServiceInterface $shiftService
     */
    public function __construct(
        OrderServiceInterface $orderService,
        ItemServiceInterface $itemService,
        CustomerServiceInterface $customerService,
        TableServiceInterface $tableService,
        DiscountServiceInterface $discountService,
        ShiftServiceInterface $shiftService
    ) {
        $this->orderService = $orderService;
        $this->itemService = $itemService;
        $this->customerService = $customerService;
        $this->tableService = $tableService;
        $this->discountService = $discountService;
        $this->shiftService = $shiftService;
    }

    /**
     * Show orders list page
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        return view('orders.index');
    }

    /**
     * Show create order page
     *
     * @return View
     */
    public function create(): View
    {
        return view('orders.create');
    }

    /**
     * Show order details page
     *
     * @param string $id
     * @return View
     */
    public function show(string $id): View
    {
        return view('orders.show', ['id' => $id]);
    }
}

