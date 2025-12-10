<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Helpers\ResponseHelper;
use App\Models\ShopSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ShopSettingController extends \App\Http\Controllers\Controller
{
    /**
     * Get shop settings
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $shopId = $request->get('shop_id');
        
        if (!$shopId) {
            $user = auth()->user();
            $shopId = $user?->shop_id;
        }
        
        if (!$shopId) {
            return ResponseHelper::error('Shop ID is required', 400);
        }
        
        $settings = ShopSetting::where('shop_id', $shopId)->first();
        
        if (!$settings) {
            // Return default settings
            return ResponseHelper::success([
                'shop_id' => $shopId,
                'currency' => '₹',
                'tax_rate_cash' => 23.00,
                'tax_rate_card' => 5.00,
                'tax_rate_wallet' => 0.00,
                'tax_enabled' => true,
                'shop_name' => null,
                'shop_address' => null,
                'shop_addresses' => [],
                'shop_phone' => null,
                'shop_phones' => [],
                'shop_email' => null,
                'receipt_footer_message' => null,
            ]);
        }
        
        return ResponseHelper::success($settings);
    }

    /**
     * Create or update shop settings
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'shop_id' => 'required|uuid|exists:shops,id',
            'currency' => 'nullable|string|max:10',
            'tax_rate_cash' => 'nullable|numeric|min:0|max:100',
            'tax_rate_card' => 'nullable|numeric|min:0|max:100',
            'tax_rate_wallet' => 'nullable|numeric|min:0|max:100',
            'tax_enabled' => 'nullable|boolean',
            'shop_name' => 'nullable|string|max:255',
            'shop_address' => 'nullable|string',
            'shop_addresses' => 'nullable|array',
            'shop_addresses.*' => 'nullable|string',
            'shop_phone' => 'nullable|string|max:50',
            'shop_phones' => 'nullable|array',
            'shop_phones.*' => 'nullable|string|max:50',
            'shop_email' => 'nullable|email|max:255',
            'receipt_footer_message' => 'nullable|string',
        ]);
        
        if ($validator->fails()) {
            return ResponseHelper::error($validator->errors()->first(), 422);
        }
        
        $shopId = $request->get('shop_id');
        $settings = ShopSetting::where('shop_id', $shopId)->first();
        
        $data = $request->only([
            'currency',
            'tax_rate_cash',
            'tax_rate_card',
            'tax_rate_wallet',
            'tax_enabled',
            'shop_name',
            'shop_address',
            'shop_addresses',
            'shop_phone',
            'shop_phones',
            'shop_email',
            'receipt_footer_message',
        ]);
        
        // Convert arrays to JSON if provided
        if (isset($data['shop_addresses']) && is_array($data['shop_addresses'])) {
            $data['shop_addresses'] = array_filter($data['shop_addresses']); // Remove empty values
            if (empty($data['shop_addresses'])) {
                $data['shop_addresses'] = null;
            }
        }
        
        if (isset($data['shop_phones']) && is_array($data['shop_phones'])) {
            $data['shop_phones'] = array_filter($data['shop_phones']); // Remove empty values
            if (empty($data['shop_phones'])) {
                $data['shop_phones'] = null;
            }
        }
        
        if ($settings) {
            $settings->update($data);
        } else {
            $data['id'] = (string) Str::uuid();
            $data['shop_id'] = $shopId;
            $settings = ShopSetting::create($data);
        }
        
        return ResponseHelper::success($settings, 'Settings saved successfully');
    }
}
