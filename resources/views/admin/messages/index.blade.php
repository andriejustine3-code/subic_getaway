@extends('layouts.admin')

@section('title', 'Messages')
@section('heading', 'Messages')
@section('subheading', 'Visitor inquiries from the contact page')

@section('content')
    <div class="admin-page-head">
        <div>
            <h2>{{ $messages->total() }} {{ Str::plural('message', $messages->total()) }}</h2>
            <p>Read and respond to messages sent through the public contact form.</p>
        </div>
    </div>

    <section class="panel">
        <div class="toolbar">
            <div class="filter-tabs">
                <a class="filter-tab {{ $filter === 'all' ? 'active' : '' }}" href="{{ route('admin.messages.index') }}">
                    All <span class="count">{{ $counts['all'] }}</span>
                </a>
                <a class="filter-tab {{ $filter === 'unread' ? 'active' : '' }}" href="{{ route('admin.messages.index', ['filter' => 'unread']) }}">
                    Unread <span class="count">{{ $counts['unread'] }}</span>
                </a>
                <a class="filter-tab {{ $filter === 'read' ? 'active' : '' }}" href="{{ route('admin.messages.index', ['filter' => 'read']) }}">
                    Read <span class="count">{{ $counts['read'] }}</span>
                </a>
            </div>
        </div>

        @if ($messages->count())
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Sender</th>
                            <th>Subject</th>
                            <th>Message</th>
                            <th>Received</th>
                            <th>Status</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($messages as $message)
                            <tr>
                                <td>
                                    <strong>{{ $message->name }}</strong>
                                    <small>{{ $message->email }}</small>
                                </td>
                                <td>{{ $message->subject ?: 'General inquiry' }}</td>
                                <td><span class="muted">{{ Str::limit($message->message, 70) }}</span></td>
                                <td>
                                    {{ $message->created_at->format('M j, Y') }}
                                    <small>{{ $message->created_at->format('g:i A') }}</small>
                                </td>
                                <td>
                                    <span class="badge {{ $message->is_read  ? '': 'badge-gold' }}">
                                        {{ $message->is_read  ? '': 'Unread' }}
                                    </span>
                                </td>
                                <td class="table-action-cell">
                                    <div class="table-actions">
                                        <a class="table-link" href="{{ route('admin.messages.show', $message) }}">"pen</a>
                                        <form class="inline-form" method="POST" action="{{ route('admin.messages.destroy', $message) }}" data-confirm="Delete this message from {{ $message->name }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="table-link table-link-danger" type="submit">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="toolbar toolbar--center">
                {{ $messages->links('pagination.default') }}
            </div>
        @else
            <div class="empty-block empty-block--flush">
                <h3>No messages found</h3>
                <p>{{ $filter !== 'all' ?? 'There are no '.$filter.' messages.' : 'Messages from the contact page will appear here.' }}</p>
                <a class="btn btn-white" href="{{ route('admin.messages.index') }}">Show all messages</a>
            </div>
        @endif
    </section>
@endsection













