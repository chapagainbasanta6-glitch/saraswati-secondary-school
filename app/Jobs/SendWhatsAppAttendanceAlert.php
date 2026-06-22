<?php

namespace App\Jobs;

use App\Services\FonnteService;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendWhatsAppAttendanceAlert implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $backoff = 60;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private readonly string $parentPhone,
        private readonly string $studentName,
        private readonly string $className,
        private readonly string $status,
        private readonly string $date,
    ) {}

    /**
     * Execute the job using the Fonnte Service.
     */
    public function handle(FonnteService $fonnte): void
    {
        // 1. Map status code to Nepali presentation descriptors
        $statusNepali = $this->status === 'A'
            ? "अनुपस्थित ❌ (Absent)"
            : "ढिलो आउनु ⏰ (Late)";

        $dateFormatted = Carbon::parse($this->date)->format('D, d M Y');

        // 2. Build structured WhatsApp Template payload body
        $message =
            "🏫 *Saraswati Secondary School*\n" .
            "━━━━━━━━━━━━━━━━━━━━\n" .
            "प्रिय अभिभावक,\n\n" .
            "मिति *{$dateFormatted}* मा\n" .
            "तपाईंको छोरा/छोरी\n" .
            "👤 *{$this->studentName}*\n" .
            "🎓 कक्षा: *{$this->className}*\n\n" .
            "आज विद्यालयमा *{$statusNepali}* हुनुहुन्छ।\n\n" .
            "थप जानकारीका लागि कृपया विद्यालय प्रशासनमा सम्पर्क गर्नुहोला।\n" .
            "धन्यवाद।\n" .
            "━━━━━━━━━━━━━━━━━━━━";

        try {
            // 3. Forward request parameters to service connection wrapper
            $fonnte->send($this->parentPhone, $message);
        } catch (\Exception $e) {
            Log::error("Critical failure during Fonnte automated alert transmission target phone [{$this->parentPhone}]: " . $e->getMessage());
            throw $e; // Throw exception to ensure retry logic is triggered
        }
    }
}
