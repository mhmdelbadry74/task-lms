<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Certificate · {{ $certificate->course?->title ?? 'Course' }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-100 font-sans text-gray-900 antialiased">
        <div class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">
            <p class="mb-4 text-center text-sm text-gray-500 print:hidden">
                <a href="{{ route('dashboard') }}" class="font-medium text-indigo-600 hover:text-indigo-500">← Dashboard</a>
                <span class="mx-2">·</span>
                <button type="button" onclick="window.print()" class="font-medium text-indigo-600 hover:text-indigo-500">Print / Save as PDF</button>
            </p>

            <div
                class="overflow-hidden rounded-2xl border-2 border-indigo-200 bg-white p-8 shadow-lg print:border-gray-400 print:shadow-none sm:p-12"
            >
                <p class="text-center text-xs font-semibold uppercase tracking-[0.2em] text-indigo-600">Certificate of completion</p>
                <p class="mt-8 text-center text-2xl font-bold text-gray-900 sm:text-3xl">{{ config('app.name') }}</p>
                <p class="mt-6 text-center text-sm text-gray-600">This certifies that</p>
                <p class="mt-2 text-center text-2xl font-semibold text-gray-900">{{ $certificate->user->name }}</p>
                <p class="mt-6 text-center text-sm text-gray-600">has successfully completed the course</p>
                <p class="mt-2 text-center text-xl font-bold text-indigo-900">{{ $certificate->course?->title }}</p>
                @if ($certificate->course?->instructor)
                    <p class="mt-4 text-center text-sm text-gray-500">
                        Instructor: <span class="font-medium text-gray-700">{{ $certificate->course->instructor->name }}</span>
                    </p>
                @endif
                <p class="mt-10 text-center text-sm text-gray-500">
                    Issued on {{ $certificate->issued_at->timezone(config('app.timezone'))->format('F j, Y') }}
                </p>
                <p class="mt-6 text-center font-mono text-xs text-gray-400">ID: {{ $certificate->uuid }}</p>
            </div>
        </div>
    </body>
</html>
