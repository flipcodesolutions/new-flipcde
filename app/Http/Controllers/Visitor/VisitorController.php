<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Career;
use App\Models\CareerApplication;
use App\Models\Contact;
use App\Models\NewsLetters;
use App\Models\Projects;
use App\Models\Service;
use App\Models\Services;
use App\Models\Technology;
use App\Mail\CareerApplicationSubmitted;
use App\Mail\ContactFormSubmitted;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class VisitorController extends Controller
{
    //

    public function home()
    {
        $technology = Technology::select('slug', 'image')->get();
        $services = Services::all();
        return view('Visitor.home.home', compact('services', 'technology'));
    }
    public function about()
    {
        return view('Visitor.about.about');
    }
    public function project()
    {
        $projects = Projects::query()
            ->where(function ($q) {
                $q->where('status', 'active')->orWhereNull('status');
            })
            ->orderByDesc('id')
            ->get();

        return view('Visitor.project.project', compact('projects'));
    }
    public function career()
    {
        $careers = Career::all();
        return view('Visitor.career.career', compact('careers'));
    }

    public function careerApply(Request $request)
    {
        $validated = $request->validate([
            'fullname' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'phone' => 'required|regex:/^[0-9]{10,15}$/',
            'city' => 'required|string|max:100',
            'position' => 'required|string|max:200',
            'cv' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ], [
            'fullname.required' => 'Please enter your full name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'phone.required' => 'Please enter your phone number.',
            'city.required' => 'Please enter your city.',
            'position.required' => 'Please enter the position you are applying for.',
            'cv.required' => 'Please upload your CV.',
            'cv.mimes' => 'CV must be a PDF, DOC, or DOCX file.',
        ]);

        $cvPath = $request->file('cv')->store('career-cvs', 'public');

        $application = CareerApplication::create([
            'full_name' => $validated['fullname'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'city' => $validated['city'],
            'position' => $validated['position'],
            'cv_path' => $cvPath,
        ]);

        $recipients = config('contact.notification_recipients', []);
        if ($recipients !== []) {
            try {
                Mail::to($recipients)->send(new CareerApplicationSubmitted($application));
            } catch (\Throwable $e) {
                Log::error('Career application notification email failed.', [
                    'message' => $e->getMessage(),
                    'career_application_id' => $application->id,
                ]);
            }
        }

        return redirect()->back()->with('success', 'Thank you! Your application has been submitted successfully.');
    }

    public function blog()
    {
        $blogs = Blog::orderBy('id', 'desc')->paginate(6);
        return view('Visitor.blog.blog', compact('blogs'));
    }
    public function blogDetail($slug)
    {
        $blog = Blog::where('slug', $slug)->firstOrFail();
        $titles = Blog::select('title', 'slug')->get();

        return view('Visitor.blog.blogDetail', compact('blog', 'titles'));
    }

    public function contact()
    {
        return view('Visitor.contact.contact');
    }
    public function contactStore(Request $request)
    {
        $validated = $request->validate([
            'firstName' => 'required|string|max:100',
            'lastName'  => 'required|string|max:100',
            'email'     => 'required|email|max:150',
            'phone'     => 'required|regex:/^[0-9]{10,15}$/',
            'subject'   => 'required|string|max:150',
            'message'   => 'required|string|max:1000',
            'g-recaptcha-response' => 'required|string',
        ], [
            'firstName.required' => 'Please enter your first name.',
            'lastName.required'  => 'Please enter your last name.',
            'email.required'     => 'Please enter your email address.',
            'email.email'        => 'Please enter a valid email address.',
            'phone.required'     => 'Please enter your phone number.',
            'subject.required'   => 'Please enter a subject.',
            'message.required'   => 'Please enter your message.',
            'g-recaptcha-response.required' => 'Please verify that you are not a robot.',
        ]);

        $recaptchaSecret = config('services.recaptcha.secret_key');
        if (!empty($recaptchaSecret)) {
            $recaptchaResponse = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $recaptchaSecret,
                'response' => $validated['g-recaptcha-response'],
                'remoteip' => $request->ip(),
            ]);

            $recaptchaPassed = (bool) data_get($recaptchaResponse->json(), 'success', false);
            if (!$recaptchaPassed) {
                return back()
                    ->withErrors(['g-recaptcha-response' => 'reCAPTCHA verification failed. Please try again.'])
                    ->withInput();
            }
        }

        $contact = new Contact();
        $contact->firstName = $request->firstName;
        $contact->lastName = $request->lastName;
        $contact->email = $request->email;
        $contact->phone = $request->phone;
        $contact->subject = $request->subject;
        $contact->message = $request->message;
        $contact->save();

        $recipients = config('contact.notification_recipients', []);
        if ($recipients !== []) {
            try {
                Mail::to($recipients)->send(new ContactFormSubmitted($contact));
            } catch (\Throwable $e) {
                Log::error('Contact form notification email failed.', [
                    'message' => $e->getMessage(),
                    'contact_id' => $contact->id,
                ]);
            }
        }

        return redirect()->back()->with('success', 'Thank you! Your message has been sent successfully.');
    }

    public function newsletterSubscribe(Request $request)
    {
        $validated = $request->validateWithBag('newsletter', [
            'email' => 'required|email|max:150|unique:newsletters,email',
        ], [
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already subscribed.',
        ]);

        NewsLetters::create([
            'email' => $validated['email'],
        ]);

        return redirect()->back()->with('newsletter_success', 'Thanks for subscribing to our newsletter.');
    }

    public function service($slug)
    {
        $service = Services::where('slug', $slug)->firstOrFail();
        return view('Visitor.service.service', compact('service'));
    }
    public function technology($slug)
    {
        $technology = Technology::where('slug', $slug)->firstOrFail();
        return view('Visitor.technology.technology', compact('technology'));
    }
}
