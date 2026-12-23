<ol class="mp-chat">
    @foreach ($entries as $entry)
        @php($own = $entry['author_type'] === $viewer)
        <li @class(['mp-own' => $own])>
            <div>
                <strong>{{ $own ? 'Siz' : ($entry['author_type'] === 'super_admin' ? 'MoonPik destek' : 'Müşteri') }}</strong>
                <small>{{ \App\Models\SupportTicket::formatConversationTimestamp($entry['created_at']) }}</small>
            </div>
            @if ($entry['is_html'])
                <div class="mp-message">{!! \Illuminate\Support\Str::sanitizeHtml($entry['message']) !!}</div>
            @else
                <div class="mp-message mp-plain">{{ $entry['message'] }}</div>
            @endif
        </li>
    @endforeach
</ol>
