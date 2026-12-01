@extends('layouts.app')
@section('title', 'Contact Bandspan')
@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Contact</h2>
            <p class="lede">Call (604) 555-6204, WhatsApp, or send a note — Vancouver, BC crews are ready.</p>
            <div class="panel">
                <p><strong>Phone:</strong> (604) 555-6204</p>
                <p><strong>Email:</strong> hello@bandspanielts.example</p>
                <p><strong>Address:</strong> 555 Burrard St, Suite 1200, Vancouver, BC V7X 1M8</p>
                <p><strong>Hours:</strong> Mon-Fri 8am-8pm · Sat mock labs · Advising until 7pm weekdays</p>
            </div>
        </div>
        <div>
            @if(session('success'))
                <div class="flash">{{ session('success') }}</div>
            @endif
            <form class="stack" method="post" action="{{ route('contact.store') }}">
                @csrf
                <div>
                    <label>Name</label>
                    <input name="name" value="{{ old('name') }}" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div>
                    <label>Phone</label>
                    <input name="phone" value="{{ old('phone') }}">
                </div>
                <div>
                    <label>Subject</label>
                    <input name="subject" value="{{ old('subject') }}">
                </div>
                <div>
                    <label>Message</label>
                    <textarea name="message" rows="5" required>{{ old('message') }}</textarea>
                </div>
                <button class="btn btn-primary" type="submit">Send message</button>
            </form>
        </div>
    </div>
</section>
@endsection
