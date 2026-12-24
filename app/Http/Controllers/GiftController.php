<?php

namespace App\Http\Controllers;

use App\Models\GiftSetting;
use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class GiftController extends Controller
{
    /**
     * Display the mobile-first 4-screen Christmas gift experience.
     */
    public function show(): View
    {
        $gift = GiftSetting::current();

        return view('gift.show', compact('gift'));
    }

    /**
     * Verify the 4-digit passcode against the configured PIN.
     */
    public function verifyPin(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'pin' => ['required', 'digits:4'],
        ]);

        $gift = GiftSetting::current();

        return response()->json([
            'ok' => hash_equals($gift->pin_code, $validated['pin']),
        ]);
    }

    /**
     * Show the customization page and QR code generator.
     */
    public function customize(): View
    {
        $gift = GiftSetting::current();
        $targetUrl = $gift->qr_url ?: url('/');
        $qrSvg = $this->generateQrSvg($targetUrl);

        return view('gift.customize', compact('gift', 'targetUrl', 'qrSvg'));
    }

    /**
     * Persist updated text, PIN, QR URL, and uploaded photos.
     */
    public function update(Request $request): RedirectResponse
    {
        $gift = GiftSetting::current();

        $validated = $request->validate([
            'greeting' => ['required', 'string', 'max:80'],
            'cover_prompt' => ['required', 'string', 'max:120'],
            'pin_code' => ['required', 'digits:4'],
            'pin_hint' => ['required', 'string', 'max:160'],
            'success_title' => ['required', 'string', 'max:80'],
            'success_subtitle' => ['required', 'string', 'max:120'],
            'success_button' => ['required', 'string', 'max:80'],
            'letter_title' => ['required', 'string', 'max:120'],
            'letter_body' => ['required', 'string', 'max:5000'],
            'polaroid_1_caption' => ['nullable', 'string', 'max:40'],
            'polaroid_2_caption' => ['nullable', 'string', 'max:40'],
            'polaroid_3_caption' => ['nullable', 'string', 'max:40'],
            'qr_url' => ['nullable', 'url', 'max:255'],
            'cover_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,gif,webp,mp4,webm,mov,m4v', 'max:51200'],
            'polaroid_1_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,gif,webp,mp4,webm,mov,m4v', 'max:51200'],
            'polaroid_2_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,gif,webp,mp4,webm,mov,m4v', 'max:51200'],
            'polaroid_3_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,gif,webp,mp4,webm,mov,m4v', 'max:51200'],
        ]);

        $imageFields = [
            'cover_image',
            'polaroid_1_image',
            'polaroid_2_image',
            'polaroid_3_image',
        ];

        $uploadDir = public_path('uploads/gift');
        File::ensureDirectoryExists($uploadDir);

        foreach ($imageFields as $field) {
            if ($request->boolean('remove_' . $field) && $gift->{$field}) {
                $oldPath = public_path($gift->{$field});
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
                $gift->{$field} = null;
            }

            if ($request->hasFile($field)) {
                if ($gift->{$field}) {
                    $oldPath = public_path($gift->{$field});
                    if (File::exists($oldPath)) {
                        File::delete($oldPath);
                    }
                }

                $file = $request->file($field);
                $filename = $field . '_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move($uploadDir, $filename);
                $validated[$field] = 'uploads/gift/' . $filename;
            } else {
                unset($validated[$field]);
            }
        }

        $gift->fill($validated);
        $gift->save();

        return redirect()
            ->route('gift.customize')
            ->with('status', 'Your Christmas gift and QR code have been updated!');
    }

    /**
     * Download the generated QR code as a crisp SVG file.
     */
    public function downloadQr(): Response
    {
        $gift = GiftSetting::current();
        $targetUrl = $gift->qr_url ?: url('/');
        $svg = $this->generateQrSvg($targetUrl);

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Content-Disposition' => 'attachment; filename="christmas-gift-qr.svg"',
        ]);
    }

    /**
     * Render a clean SVG QR code for the given URL.
     */
    private function generateQrSvg(string $url): string
    {
        $options = new QROptions([
            'outputType' => QRMarkupSVG::class,
            'outputBase64' => false,
            'scale' => 8,
            'quietzoneSize' => 2,
            'svgAddXmlHeader' => false,
        ]);

        return (new QRCode($options))->render($url);
    }
}
