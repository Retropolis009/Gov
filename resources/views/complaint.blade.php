@extends('layouts.app')

@section('title', 'Complaint Centre – Town Municipal Corporation Gulberg')

@section('content')
    <section class="bg-ink-900 py-10 text-white">
        <div class="page-shell">
            <p class="text-xs font-bold tracking-[0.18em] text-brand-400 uppercase">Complaint Centre</p>
            <h1 class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">Register a complaint or check its status</h1>
            <p dir="rtl" class="urdu mt-2 text-base text-brand-200">شکایت درج کریں یا اس کی صورتحال دیکھیں</p>
        </div>
    </section>

    <div class="page-shell mt-8 grid gap-8 lg:grid-cols-2"
         x-data="{ tab: '{{ old() || request()->has('ticket_no') ? 'track' : 'new' }}' }">

        {{-- ============ NEW COMPLAINT ============ --}}
        <section id="new-complaint" class="scroll-mt-24">
            <div class="flex items-baseline justify-between gap-3">
                <h2 class="flex flex-wrap items-baseline gap-3">
                    <span class="section-title text-xl">New complaint</span>
                    <span dir="rtl" class="urdu text-base font-bold text-ink-600">نئی شکایت</span>
                </h2>
            </div>

            @if(session('ticket_success'))
                <div class="mt-4 rounded-xl border border-brand-300 bg-brand-50 p-4 text-sm" role="status">
                    <p class="font-extrabold text-brand-800">Your complaint has been registered.</p>
                    <p class="mt-1 text-brand-900">Ticket number:
                        <strong class="rounded bg-white px-2 py-1 font-mono">{{ session('ticket_success') }}</strong>
                    </p>
                    <p class="mt-1 text-brand-800">Save this number — you will need it with your mobile number to check the status.</p>
                </div>
            @endif

            <form action="{{ route('complaint.store') }}" method="POST" enctype="multipart/form-data"
                  class="mt-4 space-y-4 rounded-2xl border border-ink-200 bg-white p-5 shadow-sm">
                @csrf

                <p class="text-[11px] font-bold tracking-wide text-ink-400 uppercase">Website</p>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="field-label" for="c-name">
                            Your name <span class="text-red-600">*</span>
                            <span dir="rtl" class="urdu font-normal text-ink-400">نام</span>
                        </label>
                        <input id="c-name" type="text" name="name" value="{{ old('name') }}" required class="field-input">
                        @error('name')<p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="field-label" for="c-mobile">
                            Mobile number <span class="text-red-600">*</span>
                            <span dir="rtl" class="urdu font-normal text-ink-400">موبائل نمبر</span>
                        </label>
                        <input id="c-mobile" type="tel" name="mobile" value="{{ old('mobile') }}" placeholder="03XXXXXXXXX" required class="field-input">
                        @error('mobile')<p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="field-label" for="c-type">
                            Type of problem <span class="text-red-600">*</span>
                            <span dir="rtl" class="urdu font-normal text-ink-400">مسئلے کی نوعیت</span>
                        </label>
                        <select id="c-type" name="problem_type" required class="field-input">
                            <option value="" disabled @selected(!old('problem_type'))>Choose…</option>
                            @foreach($problemTypes as $value => $label)
                                <option value="{{ $value }}" @selected(old('problem_type') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('problem_type')<p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="field-label" for="c-block">
                            Block <span class="text-red-600">*</span>
                            <span dir="rtl" class="urdu font-normal text-ink-400">بلاک</span>
                        </label>
                        <select id="c-block" name="block_no" required class="field-input">
                            <option value="" disabled @selected(!old('block_no'))>Choose…</option>
                            @for($i = 1; $i <= 22; $i++)
                                <option value="{{ $i }}" @selected(old('block_no') == $i)>Block {{ $i }}</option>
                            @endfor
                        </select>
                        @error('block_no')<p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label class="field-label" for="c-uc">
                        Union Committee
                        <span dir="rtl" class="urdu font-normal text-ink-400">یونین کمیٹی</span>
                    </label>
                    <select id="c-uc" name="union_committee_id" class="field-input">
                        <option value="">I don't know</option>
                        @foreach($unionCommittees as $uc)
                            <option value="{{ $uc->id }}" @selected(old('union_committee_id') == $uc->id)>UC {{ $uc->uc_no }} {{ $uc->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="field-label" for="c-address">
                        Street, house number or landmark <span class="text-red-600">*</span>
                        <span dir="rtl" class="urdu font-normal text-ink-400">پتہ یا قریبی نشانی</span>
                    </label>
                    <input id="c-address" type="text" name="address" value="{{ old('address') }}" required class="field-input">
                    @error('address')<p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="field-label" for="c-description">
                        Describe the problem <span class="text-red-600">*</span>
                        <span dir="rtl" class="urdu font-normal text-ink-400">مسئلے کی تفصیل</span>
                    </label>
                    <textarea id="c-description" name="description" rows="4" required class="field-input">{{ old('description') }}</textarea>
                    @error('description')<p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="field-label" for="c-photo">
                        Photo (optional, up to 8 MB)
                        <span dir="rtl" class="urdu font-normal text-ink-400">تصویر</span>
                    </label>
                    <input id="c-photo" type="file" name="photo" accept="image/*" class="block w-full text-sm text-ink-600 file:mr-3 file:rounded-lg file:border-0 file:bg-ink-100 file:px-4 file:py-2 file:text-sm file:font-bold file:text-ink-700 hover:file:bg-ink-200">
                    @error('photo')<p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>@enderror
                </div>

                <p class="rounded-lg bg-ink-50 p-3 text-xs leading-relaxed text-ink-500">
                    Your name and number are seen only by town staff and are used only to follow up this complaint.
                </p>

                <button type="submit" class="btn-brand w-full sm:w-auto">
                    Send complaint · <span class="urdu" dir="rtl">شکایت بھیجیں</span>
                </button>
            </form>
        </section>

        {{-- ============ CHECK STATUS ============ --}}
        <section id="gc-track" class="scroll-mt-24">
            <h2 class="flex flex-wrap items-baseline gap-3">
                <span class="section-title text-xl">Check status</span>
                <span dir="rtl" class="urdu text-base font-bold text-ink-600">شکایت کی صورتحال</span>
            </h2>

            <form action="{{ route('complaint.track') }}" method="POST" class="mt-4 space-y-4 rounded-2xl border border-ink-200 bg-white p-5 shadow-sm">
                @csrf
                <div>
                    <label class="field-label" for="t-ticket">
                        Ticket number
                        <span dir="rtl" class="urdu font-normal text-ink-400">ٹکٹ نمبر</span>
                    </label>
                    <input id="t-ticket" type="text" name="ticket_no" value="{{ old('ticket_no') }}" placeholder="TMC-26-00001" required class="field-input">
                </div>
                <div>
                    <label class="field-label" for="t-mobile">
                        Mobile number used
                        <span dir="rtl" class="urdu font-normal text-ink-400">موبائل نمبر</span>
                    </label>
                    <input id="t-mobile" type="tel" name="mobile" value="{{ old('mobile') }}" required class="field-input">
                </div>
                @error('ticket_no')<p class="text-xs font-semibold text-red-600">{{ $message }}</p>@enderror
                <button type="submit" class="btn-brand w-full sm:w-auto">
                    Check status · <span class="urdu" dir="rtl">صورتحال دیکھیں</span>
                </button>
            </form>

            @if(! empty($statusError))
                <p class="mt-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-semibold text-red-700" role="alert">
                    {{ $statusError }}
                </p>
            @endif

            @if(! empty($statusResult))
                <div class="mt-4 rounded-2xl border border-ink-200 bg-white p-5 shadow-sm" x-data>
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <p class="font-mono text-sm font-extrabold text-ink-900">{{ $statusResult->ticket_no }}</p>
                        <span class="rounded-full px-3 py-1 text-xs font-bold
                            @switch($statusResult->status)
                                @case('new') bg-brand-100 text-brand-800 @break
                                @case('in_progress') bg-amber-100 text-amber-800 @break
                                @case('resolved') bg-emerald-100 text-emerald-800 @break
                                @default bg-ink-100 text-ink-600
                            @endswitch">{{ $statusResult->statusLabel() }}</span>
                    </div>
                    <dl class="mt-4 divide-y divide-ink-100 text-sm">
                        <div class="flex justify-between gap-4 py-2"><dt class="font-semibold text-ink-500">Problem</dt><dd class="font-bold text-ink-800">{{ $statusResult->problem_type }}</dd></div>
                        <div class="flex justify-between gap-4 py-2"><dt class="font-semibold text-ink-500">Block</dt><dd class="font-bold text-ink-800">Block {{ $statusResult->block_no }}</dd></div>
                        <div class="flex justify-between gap-4 py-2"><dt class="font-semibold text-ink-500">Address</dt><dd class="text-right font-bold text-ink-800">{{ $statusResult->address }}</dd></div>
                        <div class="flex justify-between gap-4 py-2"><dt class="font-semibold text-ink-500">Filed</dt><dd class="font-bold text-ink-800">{{ $statusResult->created_at->format('j M Y') }}</dd></div>
                        @if($statusResult->resolved_at)
                            <div class="flex justify-between gap-4 py-2"><dt class="font-semibold text-ink-500">Resolved</dt><dd class="font-bold text-ink-800">{{ $statusResult->resolved_at->format('j M Y') }}</dd></div>
                        @endif
                    </dl>
                    <p class="mt-3 text-sm leading-relaxed text-ink-600">{{ $statusResult->description }}</p>
                </div>
            @endif
        </section>
    </div>
@endsection
