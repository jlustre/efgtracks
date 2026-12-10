<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Request an Invitation | EFGTracks</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#050505] font-sans text-white antialiased">
    @include('layouts.partials.page-chrome')
    <header class="border-b border-[#d4af37]/20 px-6 py-5">
        <div class="mx-auto flex max-w-4xl items-center justify-between">
            <a href="{{ url('/') }}" class="text-xl font-bold text-[#d4af37]">EFGTracks.com</a>
            <a href="{{ url('/') }}" class="text-sm font-semibold text-[#d4af37]">&larr; Back to Home</a>
        </div>
    </header>
    <main class="mx-auto max-w-3xl px-6 py-16">
        <h1 class="text-center text-3xl font-bold text-[#d4af37]">Request an Invitation</h1>
        <p class="mt-5 text-center text-gray-300">EFGTracks is a private portal for Experior Financial Group teams. Tell us about yourself and our leadership team will follow up.</p>

        @if (session('status') === 'invitation-request-submitted')
            <div class="mt-10 rounded-xl border border-[#d4af37] p-6 text-center">
                Thank you. Your request has been received and our team will review it.
            </div>
        @else
            <form method="POST" action="{{ route('invitation-requests.store') }}" class="mt-10 rounded-xl border border-white/10 bg-white/5 p-6">
                @csrf
                <div class="grid gap-6 md:grid-cols-2">
                    @foreach ([
                        'full_name' => ['Full Name', 'text', true],
                        'email' => ['Email Address', 'email', true],
                        'phone' => ['Phone Number', 'tel', false],
                        'occupation' => ['Current Occupation', 'text', false],
                        'city' => ['City', 'text', false],
                        'state' => ['State / Province', 'text', false],
                        'sponsor_name' => ['Sponsor or Referrer', 'text', false],
                    ] as $name => [$label, $type, $required])
                        <div>
                            <label for="{{ $name }}" class="text-sm font-semibold">{{ $label }}{{ $required ? ' *' : '' }}</label>
                            <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name) }}" @required($required) class="mt-2 block w-full rounded-lg border-white/10 bg-white/5 text-white">
                            @error($name)<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                        </div>
                    @endforeach
                    @foreach ([
                        'referral_source' => ['How Did You Hear About Us?', ['Sponsor or Referral', 'Social Media', 'Search Engine', 'Event or Conference', 'Other']],
                        'preferred_contact_method' => ['Preferred Contact Method', ['Email', 'Phone', 'Text']],
                        'best_time_to_contact' => ['Best Time to Contact You', ['Morning', 'Afternoon', 'Evening']],
                    ] as $name => [$label, $options])
                        <div>
                            <label for="{{ $name }}" class="text-sm font-semibold">{{ $label }}</label>
                            <select id="{{ $name }}" name="{{ $name }}" class="mt-2 block w-full rounded-lg border-white/10 bg-gray-900 text-white">
                                <option value="">No preference</option>
                                @foreach ($options as $option)
                                    <option value="{{ $option }}" @selected(old($name) === $option)>{{ $option }}</option>
                                @endforeach
                            </select>
                            @error($name)<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                        </div>
                    @endforeach
                    <div class="md:col-span-2">
                        <label for="interest_reason" class="text-sm font-semibold">Why are you interested in joining EFGTracks? *</label>
                        <textarea id="interest_reason" name="interest_reason" rows="5" required class="mt-2 block w-full rounded-lg border-white/10 bg-white/5 text-white">{{ old('interest_reason') }}</textarea>
                        @error('interest_reason')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>
                </div>
                <button type="submit" class="mt-8 w-full rounded-full bg-[#d4af37] px-7 py-3 font-bold text-black">Submit My Request</button>
                <p class="mt-4 text-center text-xs text-gray-400">Registration is by sponsor invitation only. Submitting this form does not guarantee access.</p>
            </form>
        @endif
    </main>
</body>
</html>
