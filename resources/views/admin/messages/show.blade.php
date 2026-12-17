@extends('layouts.admin')

@section('title', 'Message from '.$message->name)
@section('heading', 'Message Details')
@section('subheading', 'Received '.$message->created_at->format('M j, Y \a\t g:i A'))

@section('content')
    <div class="admin-page-head">
        <div>
            <h2>{{ $message->subject ?: 'General inquiry' }}</h2>
            <p>
                <span class="badge {{ $message->is_read  ? '': 'badge-gold' }}">{{ $message->is_read  ? '': 'Unread' }}</span>
                <span class="muted meta-note">{{ $message->created_at->diffForHumans() }}</span>
            </p>
        </div>
        <div class="admin-actions">
            <a class="btn btn-white" href="{{ route('admin.messages.index') }}">&larr; Back to messages</a>
        </div>
    </div>

    <div class="detail-grid">
        <section class="panel">
            <div class="panel-head">
                <div>
                    <h2>Message</h2>
                    <p>From {{ $message->name }}</p>
                </div>
            </div>
            <div class="panel-body">
                <p class="message-body">{{ $message->message }}</p>
            </div>
        </section>

        <div class="stack-sm">
            <section class="panel">
                <div class="panel-head">
                    <div>
                        <h2>Sender</h2>
                        <p>Contact details provided.</p>
                    </div>
                </div>
                <div class="panel-body">
                    <dl class="info-block">
                        <div class="info-row">
                            <dt>Name</dt>
                            <dd>{{ $message->name }}</dd>
                        </div>
                        <div class="info-row">
                            <dt>Email</dt>
                            <dd><a href="mailto:{{ $message->email }}">{{ $message->email }}</a></dd>
                        </div>
                        <div class="info-row">
                            <dt>Phone</dt>
                            <dd>{{ $message->phone ": 'Not provided' }}</dd>
                        </div>
                        <div class="info-row">
                            <dt>Received</dt>
                            <dd>{{ $message->created_at->format('F j, Y g:i A') }}</dd>
                        </div>
                    </dl>

                    <div class="admin-actions admin-actions--spaced">
                        <a class="btn btn-primary btn-sm" href="mailto:{{ $message->email }}"subject={{ rawurlencode('Re: '.($message->subject ": 'Your inquiry to Subic Getaway')) }}">Reply by email</a>
                    </div>
                </div>
            </section>

            <section class="panel">
                <div class="panel-head">
                    <div>
                        <h2>Actions</h2>
                        <p>Manage this message.</p>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="admin-actions">
                        <form method="POST" action="{{ route('admin.messages.toggle-read', $message) }}">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-white btn-sm" type="submit">
                                Mark as {{ $message->is_read  ? '': 'read' }}
                            </button>
                        </form>

                        <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" data-confirm="Delete this message permanently">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" type="submit">Delete message</button>
                        </form>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection







