<?php

namespace App\Http\Controllers;

use App\Services\KPrimeSmsService;
use Illuminate\Http\Request;

class WhatsAppTesterController extends Controller
{
    protected function service(Request $request): KPrimeSmsService
    {
        $token = $request->input('token', config('kprimesms.token', ''));
        $key   = $request->input('key', config('kprimesms.key', ''));

        return new KPrimeSmsService($token, $key);
    }

    public function index()
    {
        return view('pages.tester', [
            'defaultToken' => config('kprimesms.token', ''),
            'defaultKey'   => config('kprimesms.key', ''),
        ]);
    }

    // GET /api/templates
    public function templates(Request $request)
    {
        try {
            $result = $this->service($request)->getTemplates();
            return response()->json($result, $result['status']);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 500,
                'ok'      => false,
                'body'    => ['error' => $e->getMessage()],
            ], 200); // 200 pour que le JS affiche la réponse proprement
        }
    }

    // POST /api/text-message
    public function textMessage(Request $request)
    {
        $request->validate([
            'country'      => 'required|string|max:4',
            'phone_number' => 'required|string',
            'title'        => 'required|string|max:160',
            'content'      => 'required|string|max:5000',
        ]);

        $result = $this->service($request)->sendTextMessage(
            $request->country,
            $request->phone_number,
            $request->title,
            $request->content,
        );

        return response()->json($result, $result['status']);
    }

    // POST /api/otp-message
    public function otpMessage(Request $request)
    {
        $request->validate([
            'country'      => 'required|string|max:4',
            'phone_number' => 'required|string',
            'content'      => 'required|string',
        ]);

        $result = $this->service($request)->sendOtpMessage(
            $request->country,
            $request->phone_number,
            $request->content,
        );

        return response()->json($result, $result['status']);
    }

    // POST /api/test-message
    public function testMessage(Request $request)
    {
        $request->validate([
            'country'      => 'required|string|max:4',
            'phone_number' => 'required|string',
        ]);

        $result = $this->service($request)->sendTestMessage(
            $request->country,
            $request->phone_number,
        );

        return response()->json($result, $result['status']);
    }

    // POST /api/register-webhook
    public function registerWebhook(Request $request)
    {
        $request->validate([
            'webhook_url'    => 'required|url',
            'webhook_secret' => 'required|string',
            'webhook_type'   => 'required|in:webhook_register,wa_phone_register',
        ]);

        $result = $this->service($request)->registerWebhook(
            $request->webhook_url,
            $request->webhook_secret,
            $request->webhook_type,
        );

        return response()->json($result, $result['status']);
    }

    // POST /api/check-webhook
    public function checkWebhook(Request $request)
    {
        $request->validate([
            'webhook_id' => 'required|string',
        ]);

        $result = $this->service($request)->checkWebhookEndpoint($request->webhook_id);

        return response()->json($result, $result['status']);
    }

    // POST /api/upload-document
    public function uploadDocument(Request $request)
    {
        $request->validate([
            'attachment_file' => 'required|file|mimes:pdf,doc,docx,xls,xlsx|max:102400',
        ]);

        $file   = $request->file('attachment_file');
        $result = $this->service($request)->uploadDocument(
            $file->getRealPath(),
            $file->getClientOriginalName(),
        );

        return response()->json($result, $result['status']);
    }
}
