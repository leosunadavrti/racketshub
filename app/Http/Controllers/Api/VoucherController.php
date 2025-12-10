<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * @group Gestão de Vouchers
 *
 * APIs para criar e validar vouchers de desconto.
 */
class VoucherController extends Controller
{
    /**
     * Criar Novo Voucher
     *
     * Cria um novo voucher de desconto.
     * (Nota: No futuro, esta rota deve ser protegida para ser acessível apenas por administradores ou patrocinadores).
     *
     * @authenticated
     * @bodyParam code string required O código do voucher. Deve ser único. Example: "VERAO25"
     * @bodyParam discount_type string required O tipo de desconto. Valores possíveis: `percentage`, `fixed`. Example: "percentage"
     * @bodyParam value number required O valor do desconto. Example: 25.00 (para 25%)
     * @bodyParam expires_at datetime nullable A data de expiração do voucher. Example: "2025-12-31 23:59:59"
     * @bodyParam max_uses integer nullable O número máximo de vezes que o voucher pode ser usado. Example: 100
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:vouchers,code',
            'discount_type' => ['required', Rule::in(['percentage', 'fixed'])],
            'value' => 'required|numeric|min:0',
            'expires_at' => 'nullable|date|after:now',
            'max_uses' => 'nullable|integer|min:1',
            'sponsor_id' => 'nullable|integer|exists:sponsors,id',
        ]);

        $voucher = Voucher::create($validated);

        return response()->json($voucher, 201);
    }

    /**
     * Validar Código de Voucher
     *
     * Verifica se um código de voucher é válido e retorna os seus detalhes.
     *
     * @authenticated
     * @urlParam code string required O código do voucher a ser validado. Example: "VERAO25"
     */
    public function show($code)
    {
        $voucher = Voucher::where('code', $code)->first();

        if (!$voucher) {
            return response()->json(['message' => 'Voucher inválido.'], 404);
        }

        if ($voucher->expires_at && $voucher->expires_at->isPast()) {
            return response()->json(['message' => 'Este voucher expirou.'], 410);
        }

        if ($voucher->max_uses && $voucher->uses >= $voucher->max_uses) {
            return response()->json(['message' => 'Este voucher atingiu o limite de utilizações.'], 410);
        }

        return response()->json($voucher);
    }
}
