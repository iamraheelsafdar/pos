<?php

namespace App\Http\Controllers\Api;

use App\DTOs\Payment\PaymentDTO;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Payment\StorePaymentRequest;
use App\Http\Resources\PaymentResource;
use App\Interfaces\PaymentServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    protected PaymentServiceInterface $paymentService;

    /**
     * @param PaymentServiceInterface $paymentService
     */
    public function __construct(PaymentServiceInterface $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    /**
     * Get all payments
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['shop_id', 'order_id', 'payment_method', 'date_from', 'date_to', 'per_page']);
        $payments = $this->paymentService->getAll($filters);

        return ResponseHelper::success(PaymentResource::collection($payments)->response()->getData(true));
    }

    /**
     * Get payment by ID
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        $payment = $this->paymentService->getById($id);
        return ResponseHelper::success(new PaymentResource($payment));
    }

    /**
     * Create new payment
     *
     * @param StorePaymentRequest $request
     * @return JsonResponse
     */
    public function store(StorePaymentRequest $request): JsonResponse
    {
        $dto = PaymentDTO::fromRequest($request->validated());
        $payment = $this->paymentService->create($dto);

        return ResponseHelper::created(new PaymentResource($payment), 'Payment created successfully');
    }

    /**
     * Delete payment
     *
     * @param string $id
     * @return JsonResponse
     */
    public function destroy(string $id): JsonResponse
    {
        $this->paymentService->delete($id);
        return ResponseHelper::success(null, 'Payment deleted successfully');
    }
}

