{{-- ============================================================
    VITRIN Theme — B-16 خبرنامه مینی (Newsletter Mini)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — swidget > stitle + desc + form
    داده:    AJAX فرم عضویت خبرنامه — ذخیره در جدول newsletters
    آپشن‌ها: title, bg_style, bg_custom, mt, mb, form_title,
    form_subtitle, button_text, email_placeholder, success_msg, icon_color
    ============================================================ --}}
@php
    $vitNlId = 'vit-nl-' . ($widget->id ?? uniqid());
    $vitTitle = trim($widget->option('title', '')) ?: 'خبرنامه مجله';
    $vitSubtitle = trim($widget->option('form_subtitle', ''));
    $vitBtn = trim($widget->option('button_text', '')) ?: 'عضویت';
    $vitPh = trim($widget->option('email_placeholder', '')) ?: 'ایمیل شما...';
    $vitSuccess = trim($widget->option('success_msg', '')) ?: 'عضویت شما ثبت شد';
    $vitIconColor = $widget->option('icon_color', 'red');
@endphp
<div class="swidget">
    <div class="stitle"><svg class="ic ic16 {{ $vitIconColor }}"><use href="#i-mail"/></svg> {{ $vitTitle }}</div>
    @if($vitSubtitle) <div class="fs11 sub mb10">{{ $vitSubtitle }}</div> @endif
    <form id="{{ $vitNlId }}" action="{{ route('front.newsletter.subscribe') }}" method="POST" class="col g8">
        @csrf
        <input class="inp" name="contact" type="email" placeholder="{{ $vitPh }}" required>
        <button class="btn btn-red btn-sm btn-block" type="submit">{{ $vitBtn }}</button>
    </form>
    <div class="vit-nl-msg fs11 tc mt8" style="display:none"></div>
    <script>
    (function(){
        var f=document.getElementById('{{ $vitNlId }}');
        if(!f)return;
        f.addEventListener('submit',function(e){
            e.preventDefault();
            var fd=new FormData(f);
            fd.append('X-Requested-With','XMLHttpRequest');
            fetch(f.action,{method:'POST',body:fd,headers:{'X-Requested-With':'XMLHttpRequest','Accept':'application/json'}})
            .then(function(r){return r.json();})
            .then(function(d){
                var m=f.parentElement.querySelector('.vit-nl-msg');
                if(m){m.style.display='block';m.className='fs11 tc mt8 '+(d.success?'green fw8':'red fw7');m.textContent=d.message||'{{ $vitSuccess }}';}
                if(d.success)f.reset();
            }).catch(function(){
                var m=f.parentElement.querySelector('.vit-nl-msg');
                if(m){m.style.display='block';m.className='fs11 tc mt8 red fw7';m.textContent='خطا در ثبت. مجدد تلاش کنید.';}
            });
        });
    })();
    </script>
</div>
