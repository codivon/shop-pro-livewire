{{-- پیام تیکت — بابل گفت‌وگوی قالب ویترین (profile-ticket-detail.html: tk-msg)
    own=true  → پیام کاربر (سمت من، tk-msg me)
    own=false → پاسخ پشتیبانی/ادمین (tk-msg them) --}}
<div class="tk-msg {{ $own ? 'me' : 'them' }}">
    @if(!$own && $message->admin_id && $message->admin)
        <span class="who"><svg class="ic"><use href="#i-headset"/></svg> {{ $message->admin->fullname }} — پشتیبانی</span>
    @endif
    <div class="tk-bubble">
        {{ $message->message }}

        {{-- فایل‌های پیوست — همان دیتای قدیمی --}}
        @foreach ($message->files as $file)
            <a class="tk-attach" target="_blank" title="{{ asset($file->file) }}" href="{{ asset($file->file) }}">
                <svg class="ic"><use href="#i-download"/></svg>
                <span><b>فایل {{ vitrin_fa_num($loop->iteration) }}</b><small>مشاهده و دانلود پیوست</small></span>
            </a>
        @endforeach
    </div>
    <time>{{ vitrin_fa_num(jdate($message->created_at)->ago()) }} @if($own)<svg class="ic"><use href="#i-checkc"/></svg>@endif</time>
</div>
