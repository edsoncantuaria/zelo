<?php

namespace App\Http\Controllers;

use App\Domain\Money\AmountInWords;
use App\Models\Competency;
use App\Models\Receipt;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class ReceiptController extends Controller
{
    public function index(Request $request): View
    {
        $query = Receipt::query()
            ->where('user_id', $request->user()->id)
            ->with('competency.contract.property')
            ->orderByDesc('number_int');

        $search = trim((string) $request->query('q', ''));
        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('number', 'like', "%{$search}%")
                    ->orWhere('tenant_name', 'like', "%{$search}%")
                    ->orWhere('property_nickname', 'like', "%{$search}%");
            });
        }

        return view('receipts.index', [
            'receipts' => $query->paginate(20)->withQueryString(),
            'search' => $search,
        ]);
    }

    public function store(Request $request, Competency $competency): RedirectResponse
    {
        $this->authorize('update', $competency);

        $competency->load('contract.property', 'receipt');

        if (! $competency->isPaid()) {
            return back()->withErrors(['receipt' => 'Marque o recebimento antes de emitir o recibo.']);
        }

        $existing = Receipt::query()
            ->where('competency_id', $competency->id)
            ->whereNull('cancelled_at')
            ->first();

        if ($existing) {
            return redirect()->route('receipts.show', $existing)->with('status', 'Esta competência já tem um recibo ativo.');
        }

        $user = $request->user();
        $contract = $competency->contract;
        $property = $contract->property;

        $number = Receipt::nextNumberForUser($user->id);
        $issuedOn = CarbonImmutable::today('America/Sao_Paulo');
        $reference = CarbonImmutable::parse($competency->reference_month);

        $receipt = Receipt::query()->create([
            'user_id' => $user->id,
            'competency_id' => $competency->id,
            'number' => $number['number'],
            'number_int' => $number['number_int'],
            'landlord_name' => $user->name,
            'landlord_cpf' => $user->cpf,
            'landlord_city' => $user->city,
            'tenant_name' => $contract->tenant_name,
            'tenant_document' => $contract->tenant_document,
            'property_nickname' => $property->nickname,
            'property_address' => $property->address,
            'property_city_state' => $property->city.'/'.$property->state,
            'reference_month' => $reference->startOfMonth()->toDateString(),
            'period_label' => ucfirst($reference->locale('pt_BR')->translatedFormat('F/Y')),
            'amount_cents' => $competency->amount_cents,
            'amount_words' => AmountInWords::fromCents((int) $competency->amount_cents),
            'received_on' => $competency->received_at ? CarbonImmutable::parse($competency->received_at)->toDateString() : null,
            'payment_method' => (string) $competency->payment_method,
            'issued_on' => $issuedOn->toDateString(),
            'issued_place' => $user->city,
        ]);

        return redirect()->route('receipts.show', $receipt)->with('status', 'Recibo emitido.');
    }

    public function show(Request $request, Receipt $receipt): View
    {
        $this->authorize('view', $receipt);

        $receipt->load('competency.contract.property');

        $signedUrl = URL::temporarySignedRoute('receipts.public', now()->addDays(30), ['receipt' => $receipt->id]);

        return view('receipts.show', [
            'receipt' => $receipt,
            'signedUrl' => $signedUrl,
        ]);
    }

    public function pdf(Request $request, Receipt $receipt)
    {
        $this->authorize('view', $receipt);

        $receipt->increment('reprint_count');
        $receipt->refresh();

        $pdf = Pdf::loadView('receipts.pdf', [
            'receipt' => $receipt,
            'public' => false,
        ])->setPaper('a4');

        $filename = 'recibo-'.$receipt->number.'.pdf';

        return $pdf->download($filename);
    }

    public function cancel(Request $request, Receipt $receipt): RedirectResponse
    {
        $this->authorize('update', $receipt);

        if ($receipt->isCancelled()) {
            return back()->withErrors(['receipt' => 'Este recibo já está cancelado.']);
        }

        $data = $request->validate([
            'cancel_reason' => ['required', 'string', 'max:500'],
        ], [
            'cancel_reason.required' => 'Informe o motivo do cancelamento.',
        ]);

        $receipt->update([
            'cancelled_at' => now(),
            'cancel_reason' => $data['cancel_reason'],
        ]);

        return back()->with('status', 'Recibo cancelado.');
    }

    public function publicShow(Request $request, Receipt $receipt): View
    {
        $receipt->load('competency.contract.property');

        return view('receipts.public', [
            'receipt' => $receipt,
        ]);
    }
}
