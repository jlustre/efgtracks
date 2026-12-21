<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\Finance\ExpenseAttachment;
use App\Models\Finance\ReceiptInbox;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReceiptDownloadController extends Controller
{
    public function inbox(ReceiptInbox $receipt): StreamedResponse
    {
        abort_unless(auth()->user()?->can('finance.receipts.manage'), 403);
        abort_unless((int) $receipt->businessProfile->user_id === (int) auth()->id(), 403);

        return Storage::disk($receipt->disk)->download(
            $receipt->path,
            $receipt->original_name,
            ['Content-Type' => $receipt->mime_type],
        );
    }

    public function attachment(ExpenseAttachment $attachment): StreamedResponse
    {
        abort_unless(auth()->user()?->can('finance.receipts.manage'), 403);
        abort_unless(
            (int) $attachment->expense->businessProfile->user_id === (int) auth()->id(),
            403,
        );

        return Storage::disk($attachment->disk)->download(
            $attachment->path,
            $attachment->original_name,
            ['Content-Type' => $attachment->mime_type],
        );
    }
}
