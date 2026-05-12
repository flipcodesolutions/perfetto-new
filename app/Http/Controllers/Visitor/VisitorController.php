<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Throwable;

class VisitorController extends Controller
{
    /**
     * Reusable header for SEO crawlers.
     */
    private const X_ROBOTS_TAG = 'index, follow';

    // Show home page
    public function home()
    {
        return response()
            ->view('visitor.home.index')
            ->header('X-Robots-Tag', self::X_ROBOTS_TAG);
    }

    // Show about page
    public function about()
    {
        return response()
            ->view('visitor.about.index')
            ->header('X-Robots-Tag', self::X_ROBOTS_TAG);
    }

    // Show services page
    public function services()
    {
        return response()
            ->view('visitor.services.index')
            ->header('X-Robots-Tag', self::X_ROBOTS_TAG);
    }

    // Show technology page
    public function technology()
    {
        return response()
            ->view('visitor.technology.index')
            ->header('X-Robots-Tag', self::X_ROBOTS_TAG);
    }

    // Show contact page
    public function contact()
    {
        return response()
            ->view('visitor.contact.index')
            ->header('X-Robots-Tag', self::X_ROBOTS_TAG);
    }

    // Handle contact form submission and email delivery
    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email:rfc,dns', 'max:150'],
            'phone' => ['required', 'string', 'min:7', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
            'subject' => ['required', 'string', 'min:3', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ], [
            'name.required' => 'Please enter your name.',
            'name.min' => 'Name must be at least :min characters.',
            'name.max' => 'Name must not exceed :max characters.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'email.max' => 'Email must not exceed :max characters.',
            'phone.required' => 'Please enter your phone number.',
            'phone.min' => 'Phone number must be at least :min characters.',
            'phone.max' => 'Phone number must not exceed :max characters.',
            'phone.regex' => 'Phone number can contain only digits, spaces, +, -, and parentheses.',
            'subject.required' => 'Please enter a subject.',
            'subject.min' => 'Subject must be at least :min characters.',
            'subject.max' => 'Subject must not exceed :max characters.',
            'message.required' => 'Please enter your message.',
            'message.min' => 'Message must be at least :min characters.',
            'message.max' => 'Message must not exceed :max characters.',
        ]);

        $toEmail = config('mail.contact_to', env('MAIL_FROM_ADDRESS'));

        try {
            Mail::send([], [], function ($mail) use ($validated, $toEmail) {
                $mail
                    ->to($toEmail)
                    ->cc('flipcodesolutions@gmail.com', 'ravirajsinh.m.gohil@gmail.com')
                    ->cc('ravirajsinh.m.gohil@gmail.com', 'Ravi Rajsinh M. Gohil')
                    ->replyTo($validated['email'], $validated['name'])
                    ->subject('New Contact Form Enquiry: ' . $validated['subject'])
                    ->html(
                        view('visitor.contact.mail', [
                            'name' => $validated['name'],
                            'email' => $validated['email'],
                            'phone' => $validated['phone'],
                            'subjectLine' => $validated['subject'],
                            'messageBody' => $validated['message'],
                        ])->render()
                    );
            });
        } catch (Throwable $e) {
            report($e);

            $errorMessage = 'Your message could not be sent right now. Please try again.';
            if (config('app.debug')) {
                $errorMessage = 'Mail error: ' . $e->getMessage();
            }

            return back()
                ->withInput()
                ->with('error', $errorMessage);
        }

        return back()->with('success', 'Thank you! Your message has been sent successfully.');
    }
}
