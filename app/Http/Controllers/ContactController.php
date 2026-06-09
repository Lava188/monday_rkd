<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Models\Contact;
use App\Services\RecaptchaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    /**
     * Store a new contact form submission.
     */
    public function store(StoreContactRequest $request, RecaptchaService $recaptcha): JsonResponse
    {
        try {
            // Verify reCAPTCHA (tạm thời optional nếu không có token)
            $recaptchaToken = $request->input('recaptcha_token');
            if ($recaptchaToken) {
                $verification = $recaptcha->verify($recaptchaToken);

                if (!$verification['success'] || !$recaptcha->isScoreValid($verification['score'], 0.5)) {
                    Log::warning('reCAPTCHA verification failed', [
                        'success' => $verification['success'],
                        'score' => $verification['score'],
                        'error' => $verification['error'],
                    ]);

                    return response()->json([
                        'success' => false,
                        'message' => 'Xác thực Captcha thất bại. Vui lòng thử lại.',
                    ], 422);
                }
            } else {
                Log::info('No reCAPTCHA token provided, skipping verification');
            }

            // Create contact
            $contact = Contact::create([
                'full_name' => $request->input('fullName'),
                'phone' => $request->input('phone'),
                'email' => $request->input('email'),
                'company' => $request->input('company'),
                'size' => $request->input('size'),
                'role' => $request->input('role'),
                'message' => $request->input('message'),
                'source' => $this->determineSource($request),
                'status' => 'new',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            Log::info('New contact form submission', ['contact_id' => $contact->id]);

            return response()->json([
                'success' => true,
                'message' => 'Cảm ơn bạn đã liên hệ! Chúng tôi sẽ phản hồi sớm nhất.',
                'data' => [
                    'id' => $contact->id,
                    'full_name' => $contact->full_name,
                ]
            ], 201);

        } catch (\Exception $e) {
            Log::error('Contact form submission error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra. Vui lòng thử lại sau.',
            ], 500);
        }
    }

    /**
     * Determine the source of the contact form submission
     */
    private function determineSource(Request $request): string
    {
        // Check if it's from the modal form
        if ($request->has('cf-name') && !$request->has('cf-name-final')) {
            return 'modal';
        }

        // Check if it's from the footer form
        if ($request->has('cf-name-final')) {
            return 'footer';
        }

        return 'other';
    }
}
