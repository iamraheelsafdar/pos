<?php

namespace App\Http\Controllers\Api;

use App\DTOs\Receipt\ReceiptDTO;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Receipt\StoreReceiptRequest;
use App\Http\Resources\ReceiptResource;
use App\Interfaces\ReceiptServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ReceiptController extends Controller
{
    protected ReceiptServiceInterface $receiptService;

    /**
     * @param ReceiptServiceInterface $receiptService
     */
    public function __construct(ReceiptServiceInterface $receiptService)
    {
        $this->receiptService = $receiptService;
    }

    /**
     * Get all receipts
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['shop_id', 'order_id', 'is_printed', 'per_page']);
        $receipts = $this->receiptService->getAll($filters);

        return ResponseHelper::success(ReceiptResource::collection($receipts)->response()->getData(true));
    }

    /**
     * Get receipt by ID
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        $receipt = $this->receiptService->getById($id);
        return ResponseHelper::success(new ReceiptResource($receipt));
    }

    /**
     * Create new receipt
     *
     * @param StoreReceiptRequest $request
     * @return JsonResponse
     */
    public function store(StoreReceiptRequest $request): JsonResponse
    {
        $data = $request->validated();

        // Generate receipt number if not provided
        if (!isset($data['receipt_number'])) {
            $data['receipt_number'] = 'RCP-' . strtoupper(Str::random(8));
        }

        $dto = ReceiptDTO::fromRequest($data);
        $receipt = $this->receiptService->create($dto);

        return ResponseHelper::created(new ReceiptResource($receipt), 'Receipt created successfully');
    }

    /**
     * Mark receipt as printed
     *
     * @param string $id
     * @return JsonResponse
     */
    public function markAsPrinted(string $id): JsonResponse
    {
        $receipt = $this->receiptService->markAsPrinted($id);
        return ResponseHelper::success(new ReceiptResource($receipt), 'Receipt marked as printed');
    }
}

